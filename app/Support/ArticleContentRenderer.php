<?php

namespace App\Support;

use App\Models\Article;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class ArticleContentRenderer
{
    /**
     * Allowed HTML tags for sanitized TinyMCE content.
     *
     * @var array<int, string>
     */
    private const ALLOWED_TAGS = [
        'p',
        'br',
        'h2',
        'h3',
        'h4',
        'strong',
        'b',
        'em',
        'i',
        'u',
        's',
        'ul',
        'ol',
        'li',
        'blockquote',
        'a',
        'img',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
        'figure',
        'figcaption',
        'hr',
        'code',
        'pre',
        'span',
        'div',
    ];

    /**
     * Allowed attributes per tag.
     *
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading', 'decoding'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan'],
        'h2' => ['id'],
        'h3' => ['id'],
        'h4' => ['id'],
    ];

    public function __construct(
        private readonly MarkdownRenderer $markdown,
        private readonly WhatsAppBuilder $whatsApp,
    ) {}

    /**
     * Render article content (TinyMCE HTML or legacy Markdown) with sanitization, TOC IDs, and shortcodes.
     *
     * @return array{html: string, toc: array<int, array{id: string, text: string, level: int}>, word_count: int, reading_minutes: int}
     */
    public function renderArticle(Article $article): array
    {
        $rawHtml = ($article->body_html !== null && trim($article->body_html) !== '')
            ? $article->body_html
            : $this->markdown->toHtml((string) $article->body_markdown);

        $sanitized = $this->sanitizeHtml($rawHtml);
        [$withAnchors, $toc] = $this->injectHeadingAnchors($sanitized);
        $withShortcodes = $this->expandShortcodes($withAnchors, $article);

        $plain = trim(strip_tags($sanitized));
        $wordCount = $plain === '' ? 0 : str_word_count($plain);
        $readingMinutes = max(1, (int) ceil($wordCount / 200));

        return [
            'html' => $withShortcodes,
            'toc' => $toc,
            'word_count' => $wordCount,
            'reading_minutes' => $readingMinutes,
        ];
    }

    /**
     * Sanitize HTML strictly against XSS using DOMDocument allowlists.
     */
    public function sanitizeHtml(string $html): string
    {
        $trimmed = trim($html);

        if ($trimmed === '') {
            return '';
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);

        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="__siger_root__">'.$trimmed.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__siger_root__');

        if (! $root instanceof DOMElement) {
            return e(strip_tags($trimmed));
        }

        $this->sanitizeNodeChildren($root, $dom);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /**
     * Inject stable slug IDs onto h2/h3 headings and collect TOC items.
     *
     * @return array{0: string, 1: array<int, array{id: string, text: string, level: int}>}
     */
    private function injectHeadingAnchors(string $html): array
    {
        if ($html === '') {
            return ['', []];
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="UTF-8"><div id="__siger_toc__">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__siger_toc__');

        if (! $root instanceof DOMElement) {
            return [$html, []];
        }

        $toc = [];
        $usedIds = [];

        foreach ($root->getElementsByTagName('*') as $node) {
            $tag = strtolower($node->tagName);

            if (! in_array($tag, ['h2', 'h3'], true)) {
                continue;
            }

            $text = trim(preg_replace('/\s+/u', ' ', (string) $node->textContent) ?? '');

            if ($text === '') {
                continue;
            }

            $baseId = Str::slug($text) ?: 'bagian';
            $candidate = $baseId;
            $counter = 2;

            while (isset($usedIds[$candidate])) {
                $candidate = $baseId.'-'.$counter;
                $counter++;
            }

            $usedIds[$candidate] = true;
            $node->setAttribute('id', $candidate);

            $toc[] = [
                'id' => $candidate,
                'text' => $text,
                'level' => $tag === 'h2' ? 2 : 3,
            ];
        }

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return [trim($output), $toc];
    }

    /**
     * Expand safe Siger Rooter editorial shortcodes after HTML sanitization.
     */
    private function expandShortcodes(string $html, Article $article): string
    {
        $waUrl = e($this->whatsApp->url(
            serviceName: $article->related_service_slug ? (string) config("siger.services.{$article->related_service_slug}.name", 'Saluran Air Mampet') : null,
            areaName: $article->related_area_slug ? Str::headline($article->related_area_slug) : 'Lampung',
        ));

        $ctaHtml = '<div class="not-prose my-6 border border-hairline bg-sand-soft p-5 rounded-[var(--radius-card)] flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">'
            .'<div>'
            .'<p class="font-display text-base font-bold text-ink">Butuh Penanganan Tanpa Bongkar di Lampung?</p>'
            .'<p class="mt-1 text-sm text-ink-muted">Survei lokasi gratis · 2 teknisi mesin rooter RIDGID · garansi pengecekan 30 hari.</p>'
            .'</div>'
            .'<a href="'.$waUrl.'" target="_blank" rel="noopener noreferrer" data-wa-cta="article_inline_shortcode" class="inline-flex min-h-[44px] shrink-0 items-center justify-center bg-action px-4 py-2.5 text-sm font-semibold text-paper transition-colors hover:bg-action-hover rounded-[var(--radius-button)] no-underline">Konsultasi WA 24/7</a>'
            .'</div>';

        $html = preg_replace('/(?:<p>\s*)?\[cta-konsultasi\](?:\s*<\/p>)?/i', $ctaHtml, $html) ?? $html;

        $calloutMap = [
            'Info Penting' => ['title' => 'Info Penting', 'class' => 'border-hairline bg-sand-soft text-ink'],
            'Peringatan Bahaya' => ['title' => 'Peringatan Bahaya', 'class' => 'border-status-danger-border bg-status-danger-bg text-status-danger-text'],
            'Tips Hemat' => ['title' => 'Tips Perawatan', 'class' => 'border-status-success-border bg-status-success-bg text-status-success-text'],
        ];

        foreach ($calloutMap as $tag => $style) {
            $pattern = '/(?:<p>\s*)?\['.preg_quote($tag, '/').'\](.*?)\[\/'.preg_quote($tag, '/').'\](?:\s*<\/p>)?/is';
            $html = preg_replace_callback($pattern, static function (array $matches) use ($style): string {
                $inner = trim($matches[1]);

                return '<aside class="not-prose my-5 border p-5 rounded-[var(--radius-card)] '.$style['class'].'">'
                    .'<p class="text-xs font-semibold">'.$style['title'].'</p>'
                    .'<div class="mt-1.5 max-w-[65ch] text-sm leading-relaxed text-ink">'.$inner.'</div>'
                    .'</aside>';
            }, $html) ?? $html;
        }

        $html = preg_replace_callback(
            '/(?:<p>\s*)?\[video:\s*(https?:\/\/[^\s\]]+)\s*\](?:\s*<\/p>)?/i',
            static function (array $matches): string {
                $url = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $videoId = self::extractYoutubeId($url);

                if ($videoId === null) {
                    return '';
                }

                $embed = 'https://www.youtube-nocookie.com/embed/'.rawurlencode($videoId);

                return '<div class="not-prose my-6 overflow-hidden border border-hairline bg-moss-deep rounded-[var(--radius-card)] aspect-video">'
                    .'<iframe src="'.e($embed).'" title="Video edukasi saluran Siger Rooter" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen class="h-full w-full border-0"></iframe>'
                    .'</div>';
            },
            $html
        ) ?? $html;

        return $html;
    }

    private static function extractYoutubeId(string $url): ?string
    {
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    private function sanitizeNodeChildren(DOMNode $parent, DOMDocument $dom): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg'], true)) {
                $parent->removeChild($child);

                continue;
            }

            $this->sanitizeNodeChildren($child, $dom);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);

                continue;
            }

            $allowedAttrs = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
            $attrNames = [];

            foreach ($child->attributes as $attribute) {
                $attrNames[] = $attribute->name;
            }

            foreach ($attrNames as $attrName) {
                $lowerAttr = strtolower($attrName);

                if (! in_array($lowerAttr, $allowedAttrs, true)) {
                    $child->removeAttribute($attrName);

                    continue;
                }

                $value = trim($child->getAttribute($attrName));

                if ($lowerAttr === 'href' && ! $this->isSafeHref($value)) {
                    $child->removeAttribute($attrName);

                    continue;
                }

                if ($lowerAttr === 'src' && ! $this->isSafeSrc($value)) {
                    $child->removeAttribute($attrName);

                    continue;
                }

                if ($lowerAttr === 'target') {
                    if ($value === '_blank') {
                        $child->setAttribute('rel', 'noopener noreferrer');
                    } else {
                        $child->removeAttribute('target');
                    }
                }
            }

            if ($tag === 'img') {
                if (! $child->hasAttribute('src')) {
                    $parent->removeChild($child);

                    continue;
                }
                if (! $child->hasAttribute('loading')) {
                    $child->setAttribute('loading', 'lazy');
                }
                if (! $child->hasAttribute('decoding')) {
                    $child->setAttribute('decoding', 'async');
                }
            }
        }
    }

    private function isSafeHref(string $url): bool
    {
        if ($url === '' || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
    }

    private function isSafeSrc(string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}
