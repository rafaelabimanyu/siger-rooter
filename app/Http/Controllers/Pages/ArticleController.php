<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleSubcategory;
use App\Support\ArticleContentRenderer;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request, SchemaBuilder $schemaBuilder, WhatsAppBuilder $whatsApp): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategorySlug = trim((string) $request->query('topik', ''));
        $selectedSubcategorySlug = trim((string) $request->query('subtopik', ''));
        $page = $request->integer('page', 1);

        $categories = ArticleCategory::query()
            ->with('subcategories')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = $selectedCategorySlug !== ''
            ? $categories->firstWhere('slug', $selectedCategorySlug)
            : null;

        $activeSubcategory = null;
        if ($activeCategory !== null && $selectedSubcategorySlug !== '') {
            $activeSubcategory = $activeCategory->subcategories->firstWhere('slug', $selectedSubcategorySlug);
        } elseif ($selectedSubcategorySlug !== '') {
            $activeSubcategory = ArticleSubcategory::query()->where('slug', $selectedSubcategorySlug)->first();
        }

        $isFiltered = $search !== '' || $activeCategory !== null || $activeSubcategory !== null || $page >= 2;

        $featuredArticle = null;
        if (! $isFiltered) {
            $featuredArticle = Article::published()
                ->with(['category', 'subcategory'])
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->first();
        }

        $articles = Article::published()
            ->with(['category', 'subcategory'])
            ->when($featuredArticle !== null, fn ($query) => $query->where('id', '!=', $featuredArticle->id))
            ->when($activeCategory !== null, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->when($activeSubcategory !== null, fn ($query) => $query->where('subcategory_id', $activeSubcategory->id))
            ->when($search !== '', function ($query) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($nested) use ($escaped): void {
                    $nested->where('title', 'like', '%'.$escaped.'%')
                        ->orWhere('excerpt', 'like', '%'.$escaped.'%')
                        ->orWhere('focus_keyword', 'like', '%'.$escaped.'%');
                });
            })
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $totalPublishedCount = Article::published()->count();

        $metadata = PageMetadata::make(
            title: 'Artikel & Panduan Saluran Pipa | Siger Rooter',
            description: 'Panduan perawatan pipa, pencegahan saluran mampet dapur, WC, floor drain, teknologi mesin RIDGID, dan solusi drainase seluruh Lampung.',
            canonical: route('articles.index'),
            robots: $isFiltered ? 'noindex, follow' : 'index, follow',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Artikel & Panduan', 'url' => route('articles.index')],
                ]),
            ]),
        ];

        return view('pages.articles.index', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'articles' => $articles,
            'featuredArticle' => $featuredArticle,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'activeSubcategory' => $activeSubcategory,
            'totalPublishedCount' => $totalPublishedCount,
            'search' => $search,
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function show(
        string $slug,
        ArticleContentRenderer $renderer,
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $article = Article::published()
            ->with(['category', 'subcategory'])
            ->where('slug', $slug)
            ->firstOrFail();

        $rendered = $renderer->renderArticle($article);

        $relatedService = $article->related_service_slug
            ? $serviceCatalog->findService($article->related_service_slug)
            : null;
        $relatedCity = $article->related_area_slug
            ? $areaCatalog->findCity($article->related_area_slug)
            : null;

        $relatedArticles = Article::published()
            ->with(['category', 'subcategory'])
            ->where('id', '!=', $article->id)
            ->when($article->category_id !== null, fn ($q) => $q->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$article->category_id]))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $articleFaqs = is_array($article->faqs)
            ? array_values(array_filter($article->faqs, static fn ($faq): bool => is_array($faq) && ! empty($faq['question']) && ! empty($faq['answer'])))
            : [];

        $url = route('articles.show', ['slug' => $article->slug]);
        $ogImage = $article->cover_image_path ? asset('storage/'.ltrim($article->cover_image_path, '/')) : null;

        $metadata = PageMetadata::make(
            title: $article->meta_title ?: $article->title,
            description: $article->meta_description ?: $article->excerpt,
            canonical: $url,
            ogType: 'article',
            ogImage: $ogImage,
            keywords: $article->focus_keyword ?: 'panduan pelancaran pipa lampung, tips saluran mampet, siger rooter',
            articleMeta: array_filter([
                'published_time' => ($article->published_at ?? $article->created_at)?->toIso8601String(),
                'modified_time' => $article->updated_at?->toIso8601String(),
                'section' => $article->category?->name,
            ]),
        );

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('articles.index')],
        ];
        if ($article->category !== null) {
            $breadcrumbs[] = [
                'name' => $article->category->name,
                'url' => route('articles.index', ['topik' => $article->category->slug]),
            ];
        }
        $breadcrumbs[] = ['name' => $article->title, 'url' => $url];

        $graphNodes = [
            $schemaBuilder->website(),
            $schemaBuilder->plumber(),
            $schemaBuilder->article($article, $url, $rendered['word_count'], $rendered['reading_minutes']),
            $schemaBuilder->breadcrumb($breadcrumbs),
        ];

        if ($articleFaqs !== []) {
            $graphNodes[] = $schemaBuilder->faqPage($articleFaqs);
        }

        $schemas = [
            $schemaBuilder->graph($graphNodes),
        ];

        return view('pages.articles.show', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'article' => $article,
            'bodyHtml' => $rendered['html'],
            'toc' => $rendered['toc'],
            'readingMinutes' => $rendered['reading_minutes'],
            'articleFaqs' => $articleFaqs,
            'relatedService' => $relatedService,
            'relatedCity' => $relatedCity,
            'relatedArticles' => $relatedArticles,
            'waUrl' => $whatsApp->url(
                $relatedService?->name,
                $relatedCity ? str_replace(['Kabupaten ', 'Kota '], '', $relatedCity->city_name) : 'Lampung',
            ),
        ]);
    }
}
