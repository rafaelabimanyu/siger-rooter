<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Http\Requests\Admin\UpdateArticleRequest;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Support\ArticleContentRenderer;
use App\Support\CoverageAreaCatalog;
use App\Support\MediaOptimizer;
use App\Support\SeoCacheManager;
use App\Support\ServiceCatalog;
use App\Support\SlugSanitizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $articles = Article::query()
            ->with(['category', 'subcategory'])
            ->when($search !== '', function ($query) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($nested) use ($escaped): void {
                    $nested->where('title', 'like', '%'.$escaped.'%')
                        ->orWhere('slug', 'like', '%'.$escaped.'%')
                        ->orWhere('focus_keyword', 'like', '%'.$escaped.'%');
                });
            })
            ->when($categoryId !== '', fn ($query) => $query->where('category_id', (int) $categoryId))
            ->when($status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($status === 'draft', fn ($query) => $query->where('is_published', false))
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'categories' => ArticleCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'category' => $categoryId,
                'status' => $status,
            ],
        ]);
    }

    public function create(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): View
    {
        return view('admin.articles.form', [
            'article' => new Article(['is_ai_illustration' => true]),
            'isEdit' => false,
            'categories' => ArticleCategory::query()->with('subcategories')->orderBy('sort_order')->orderBy('name')->get(),
            'topicGoals' => config('siger.article_topic_goals', []),
            'services' => $serviceCatalog->services(),
            'cities' => $areaCatalog->cities(),
        ]);
    }

    public function store(
        StoreArticleRequest $request,
        SlugSanitizer $slugs,
        MediaOptimizer $media,
        ArticleContentRenderer $renderer,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validated();
        $uploadedPath = null;

        if ($request->hasFile('cover_image')) {
            try {
                $stored = $media->storeImage($request->file('cover_image'), 'articles');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['cover_image' => $exception->getMessage()]);
            }
        }

        $sanitizedHtml = isset($data['body_html']) && trim((string) $data['body_html']) !== ''
            ? $renderer->sanitizeHtml((string) $data['body_html'])
            : null;
        $bodyMarkdown = ($data['body_markdown'] ?? '') !== ''
            ? (string) $data['body_markdown']
            : trim(strip_tags((string) $sanitizedHtml));

        try {
            $article = DB::transaction(function () use ($data, $request, $slugs, $uploadedPath, $sanitizedHtml, $bodyMarkdown): Article {
                $isPublished = $request->boolean('is_published');
                $rawSlug = ($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'];

                return Article::create([
                    'title' => $data['title'],
                    'slug' => $slugs->uniqueForArticle($rawSlug),
                    'excerpt' => $data['excerpt'],
                    'quick_answer' => ($data['quick_answer'] ?? null) ?: null,
                    'body_markdown' => $bodyMarkdown,
                    'body_html' => $sanitizedHtml,
                    'topic_goal' => ($data['topic_goal'] ?? null) ?: 'edukasi',
                    'category_id' => ($data['category_id'] ?? null) ?: null,
                    'subcategory_id' => ($data['subcategory_id'] ?? null) ?: null,
                    'related_service_slug' => ($data['related_service_slug'] ?? null) ?: null,
                    'related_area_slug' => ($data['related_area_slug'] ?? null) ?: null,
                    'cover_image_path' => $uploadedPath,
                    'cover_alt' => ($data['cover_alt'] ?? null) ?: null,
                    'is_ai_illustration' => $request->boolean('is_ai_illustration'),
                    'meta_title' => ($data['meta_title'] ?? null) ?: null,
                    'meta_description' => ($data['meta_description'] ?? null) ?: null,
                    'focus_keyword' => ($data['focus_keyword'] ?? null) ?: null,
                    'faqs' => $this->extractFaqs($request),
                    'is_published' => $isPublished,
                    'is_featured' => $request->boolean('is_featured'),
                    'published_at' => $isPublished ? now() : null,
                ]);
            });
        } catch (Throwable $exception) {
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }

        $seoCache->clearAll();

        if ($article->is_published) {
            $seoCache->pingIfLive([
                route('articles.show', $article->slug),
                route('articles.index'),
            ]);
        }

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('status', 'Artikel berhasil disimpan.');
    }

    public function edit(Article $article, ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'isEdit' => true,
            'categories' => ArticleCategory::query()->with('subcategories')->orderBy('sort_order')->orderBy('name')->get(),
            'topicGoals' => config('siger.article_topic_goals', []),
            'services' => $serviceCatalog->services(),
            'cities' => $areaCatalog->cities(),
        ]);
    }

    public function update(
        UpdateArticleRequest $request,
        Article $article,
        SlugSanitizer $slugs,
        MediaOptimizer $media,
        ArticleContentRenderer $renderer,
        SeoCacheManager $seoCache,
    ): RedirectResponse {
        $data = $request->validated();
        $oldCoverPath = $article->cover_image_path;
        $uploadedPath = null;

        if ($request->hasFile('cover_image')) {
            try {
                $stored = $media->storeImage($request->file('cover_image'), 'articles');
                $uploadedPath = $stored['path'];
            } catch (InvalidArgumentException $exception) {
                return back()->withInput()->withErrors(['cover_image' => $exception->getMessage()]);
            }
        }

        $sanitizedHtml = isset($data['body_html']) && trim((string) $data['body_html']) !== ''
            ? $renderer->sanitizeHtml((string) $data['body_html'])
            : $article->body_html;

        $bodyMarkdown = ($data['body_markdown'] ?? '') !== ''
            ? (string) $data['body_markdown']
            : ($sanitizedHtml !== null ? trim(strip_tags($sanitizedHtml)) : (string) $article->body_markdown);

        $removeCover = $request->boolean('remove_cover_image');

        try {
            DB::transaction(function () use ($data, $request, $article, $slugs, $uploadedPath, $oldCoverPath, $removeCover, $media, $sanitizedHtml, $bodyMarkdown): void {
                $isPublished = $request->boolean('is_published');
                $rawSlug = ($data['slug'] ?? '') !== '' ? $data['slug'] : $data['title'];
                $finalCoverPath = $uploadedPath ?? ($removeCover ? null : $oldCoverPath);

                $publishedAt = $article->published_at;
                if ($isPublished && $publishedAt === null) {
                    $publishedAt = now();
                } elseif (! $isPublished) {
                    $publishedAt = null;
                }

                $article->update([
                    'title' => $data['title'],
                    'slug' => $slugs->uniqueForArticle($rawSlug, $article->id),
                    'excerpt' => $data['excerpt'],
                    'quick_answer' => ($data['quick_answer'] ?? null) ?: null,
                    'body_markdown' => $bodyMarkdown,
                    'body_html' => $sanitizedHtml,
                    'topic_goal' => ($data['topic_goal'] ?? null) ?: ($article->topic_goal ?: 'edukasi'),
                    'category_id' => ($data['category_id'] ?? null) ?: null,
                    'subcategory_id' => ($data['subcategory_id'] ?? null) ?: null,
                    'related_service_slug' => ($data['related_service_slug'] ?? null) ?: null,
                    'related_area_slug' => ($data['related_area_slug'] ?? null) ?: null,
                    'cover_image_path' => $finalCoverPath,
                    'cover_alt' => ($data['cover_alt'] ?? null) ?: null,
                    'is_ai_illustration' => $request->boolean('is_ai_illustration'),
                    'meta_title' => ($data['meta_title'] ?? null) ?: null,
                    'meta_description' => ($data['meta_description'] ?? null) ?: null,
                    'focus_keyword' => ($data['focus_keyword'] ?? null) ?: null,
                    'faqs' => $this->extractFaqs($request),
                    'is_published' => $isPublished,
                    'is_featured' => $request->boolean('is_featured'),
                    'published_at' => $publishedAt,
                ]);

                if ($oldCoverPath !== null && ($uploadedPath !== null || $removeCover) && $oldCoverPath !== $finalCoverPath) {
                    $media->deleteAfterCommit($oldCoverPath);
                }
            });
        } catch (Throwable $exception) {
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }
            throw $exception;
        }

        $seoCache->clearAll();

        if ($article->is_published) {
            $seoCache->pingIfLive([
                route('articles.show', $article->slug),
                route('articles.index'),
            ]);
        }

        return redirect()
            ->route('admin.articles.edit', $article)
            ->with('status', 'Perubahan artikel disimpan.');
    }

    public function uploadImage(Request $request, MediaOptimizer $media): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        try {
            $stored = $media->storeImage($request->file('file'), 'articles/inline');
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }

        return response()->json([
            'location' => asset('storage/'.ltrim($stored['path'], '/')),
        ]);
    }

    public function destroy(Article $article, MediaOptimizer $media, SeoCacheManager $seoCache): RedirectResponse
    {
        $coverPath = $article->cover_image_path;

        DB::transaction(function () use ($article, $coverPath, $media): void {
            $article->delete();
            $media->deleteAfterCommit($coverPath);
        });

        $seoCache->clearAll();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<int, array{question: string, answer: string}>|null
     */
    private function extractFaqs(Request $request): ?array
    {
        $questions = $request->input('faq_questions', []);
        $answers = $request->input('faq_answers', []);

        if (! is_array($questions) || ! is_array($answers)) {
            return null;
        }

        $faqs = [];
        foreach ($questions as $index => $question) {
            $q = trim((string) $question);
            $a = trim((string) ($answers[$index] ?? ''));
            if ($q !== '' && $a !== '') {
                $faqs[] = ['question' => $q, 'answer' => $a];
            }
        }

        return $faqs !== [] ? $faqs : null;
    }
}
