<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use App\Models\ArticleSubcategory;
use App\Support\SeoCacheManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ArticleCategory::query()
            ->withCount('articles')
            ->with(['subcategories' => fn ($q) => $q->withCount('articles')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.article-categories.index', [
            'categories' => $categories,
        ]);
    }

    public function storeCategory(Request $request, SeoCacheManager $seoCache): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:400'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug(($data['slug'] ?? '') !== '' ? $data['slug'] : $data['name']);
        if (ArticleCategory::query()->where('slug', $slug)->exists()) {
            return back()->withInput()->withErrors(['name' => 'Topik dengan slug tersebut sudah ada.']);
        }

        ArticleCategory::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => ($data['description'] ?? null) ?: null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $seoCache->clearAll();

        return redirect()->route('admin.article-categories.index')->with('status', 'Topik artikel berhasil ditambahkan.');
    }

    public function destroyCategory(ArticleCategory $articleCategory, SeoCacheManager $seoCache): RedirectResponse
    {
        $articleCategory->delete();
        $seoCache->clearAll();

        return redirect()->route('admin.article-categories.index')->with('status', 'Topik artikel dihapus.');
    }

    public function storeSubcategory(Request $request, SeoCacheManager $seoCache): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = Str::slug($data['name']);
        $exists = ArticleSubcategory::query()
            ->where('category_id', $data['category_id'])
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['sub_name' => 'Subtopik sudah ada di topik ini.']);
        }

        ArticleSubcategory::create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $seoCache->clearAll();

        return redirect()->route('admin.article-categories.index')->with('status', 'Subtopik berhasil ditambahkan.');
    }

    public function destroySubcategory(ArticleSubcategory $articleSubcategory, SeoCacheManager $seoCache): RedirectResponse
    {
        $articleSubcategory->delete();
        $seoCache->clearAll();

        return redirect()->route('admin.article-categories.index')->with('status', 'Subtopik dihapus.');
    }

    public function subcategories(ArticleCategory $articleCategory): JsonResponse
    {
        return response()->json(
            $articleCategory->subcategories()->get(['id', 'name', 'slug'])
        );
    }
}
