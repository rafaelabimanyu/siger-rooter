<?php

namespace App\Support;

readonly class PageMetadata
{
    /**
     * @param  array<string, string|float>|null  $geo
     * @param  array<string, string>|null  $articleMeta
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $canonical,
        public string $robots = 'index, follow',
        public string $ogType = 'website',
        public string $ogImage = '',
        public string $ogImageAlt = '',
        public int $ogImageWidth = 1200,
        public int $ogImageHeight = 630,
        public ?array $geo = null,
        public ?string $keywords = null,
        public ?array $articleMeta = null,
    ) {}

    /**
     * @param  array<string, string|float>|null  $geo
     * @param  array<string, string>|null  $articleMeta
     */
    public static function make(
        string $title,
        string $description,
        string $canonical,
        string $robots = 'index, follow',
        string $ogType = 'website',
        ?string $ogImage = null,
        ?string $ogImageAlt = null,
        ?array $geo = null,
        ?string $keywords = null,
        ?array $articleMeta = null,
    ): self {
        $brand = (string) config('siger.brand.name', 'Siger Rooter');
        $cleanTitle = self::normalizeWhitespace($title);

        if (! str_contains(mb_strtolower($cleanTitle), mb_strtolower($brand))) {
            $withBrand = $cleanTitle.' | '.$brand;

            if (mb_strlen($withBrand) <= 58) {
                $cleanTitle = $withBrand;
            }
        }

        if (mb_strlen($cleanTitle) > 58) {
            $cleanTitle = self::truncateAtWord($cleanTitle, 58);
        }

        $cleanDescription = self::truncateAtWord(self::normalizeWhitespace($description), 160);
        $effectiveRobots = config('siger.indexing_enabled') ? $robots : 'noindex, nofollow';

        $defaultOg = file_exists(public_path('images/brand/og-siger-rooter.png'))
            ? asset('images/brand/og-siger-rooter.png')
            : asset('images/brand/technician-rooter.webp');

        $resolvedGeo = $geo ?? [
            'region' => 'ID-LA',
            'placename' => 'Provinsi Lampung',
            'lat' => (float) config('siger.contact.latitude', -5.1436),
            'lng' => (float) config('siger.contact.longitude', 105.3075),
            'locality' => 'Metro Selatan',
            'city' => 'Kota Metro',
        ];

        $cleanKeywords = $keywords !== null && trim($keywords) !== ''
            ? self::normalizeWhitespace($keywords)
            : 'jasa pelancaran pipa lampung, jasa saluran mampet lampung, pelancaran pipa mampet tanpa bongkar, jasa rooter ridgid lampung';

        return new self(
            title: $cleanTitle,
            description: $cleanDescription,
            canonical: $canonical,
            robots: $effectiveRobots,
            ogType: $ogType,
            ogImage: $ogImage !== null && $ogImage !== '' ? $ogImage : $defaultOg,
            ogImageAlt: $ogImageAlt !== null && trim($ogImageAlt) !== '' ? self::normalizeWhitespace($ogImageAlt) : $cleanTitle,
            ogImageWidth: 1200,
            ogImageHeight: 630,
            geo: $resolvedGeo,
            keywords: $cleanKeywords,
            articleMeta: $articleMeta,
        );
    }

    private static function normalizeWhitespace(string $value): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', str_replace('—', '-', $value)));
    }

    private static function truncateAtWord(string $value, int $limit): string
    {
        if (mb_strlen($value) <= $limit) {
            return $value;
        }

        $slice = mb_substr($value, 0, $limit);
        $lastSpace = mb_strrpos($slice, ' ');

        if ($lastSpace !== false && $lastSpace >= (int) floor($limit * 0.5)) {
            $slice = mb_substr($slice, 0, $lastSpace);
        }

        return rtrim($slice, " \t\n\r\0\x0B|:-,.");
    }
}
