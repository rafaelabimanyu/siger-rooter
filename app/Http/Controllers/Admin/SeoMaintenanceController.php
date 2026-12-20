<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CoverageArea;
use App\Support\SeoCacheManager;
use App\Support\ServiceCatalog;
use Illuminate\Http\RedirectResponse;

class SeoMaintenanceController extends Controller
{
    public function refreshCache(SeoCacheManager $seoCache): RedirectResponse
    {
        $seoCache->clearAll();

        return back()->with('status', 'Cache SEO & AI Discovery (sitemap.xml, llms.txt, ai-catalog.json, areas-index.json) berhasil dibersihkan.');
    }

    public function pingIndexNow(SeoCacheManager $seoCache, ServiceCatalog $serviceCatalog): RedirectResponse
    {
        $urls = [
            route('home'),
            route('services.index'),
            route('areas.index'),
            route('how-it-works'),
            route('documentations.index'),
            route('articles.index'),
            route('about.index'),
            route('contact.index'),
        ];

        foreach ($serviceCatalog->services() as $service) {
            $urls[] = route('services.show', ['slug' => $service->slug]);
        }

        CoverageArea::query()
            ->indexable()
            ->limit(60)
            ->get()
            ->each(function (CoverageArea $area) use (&$urls): void {
                $urls[] = $area->publicUrl();
            });

        Article::published()
            ->latest('updated_at')
            ->limit(25)
            ->pluck('slug')
            ->each(function (string $slug) use (&$urls): void {
                $urls[] = route('articles.show', ['slug' => $slug]);
            });

        $result = $seoCache->pingIndexNow($urls);

        return back()->with($result['ok'] ? 'status' : 'warning', $result['message']);
    }
}
