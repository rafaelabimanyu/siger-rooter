<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $services = $serviceCatalog->services();
        $equipments = $serviceCatalog->equipments();
        $cities = $areaCatalog->cities();

        $url = route('services.index');

        $metadata = PageMetadata::make(
            title: 'Layanan Pelancaran Pipa Lampung | Siger Rooter',
            description: 'Enam layanan jasa pelancaran pipa dan saluran mampet Siger Rooter: saluran umum, WC, kitchen sink, floor drain, grease trap, dan plumbing seluruh Lampung.',
            canonical: $url,
            keywords: 'layanan jasa pelancaran pipa lampung, pelancaran wc mampet lampung, pelancaran kitchen sink lampung, jasa plumbing seluruh lampung',
        );

        $serviceListItems = $services->map(static fn ($svc): array => [
            'name' => $svc->name,
            'url' => route('services.show', ['slug' => $svc->slug]),
        ])->values()->all();

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, now()->toIso8601String(), true),
                $schemaBuilder->plumber(),
                $schemaBuilder->itemList($url, '6 Layanan Jasa Pelancaran Pipa & Plumbing Siger Rooter Lampung', $serviceListItems),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Layanan', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.services.index', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'services' => $services,
            'equipments' => $equipments,
            'cities' => $cities,
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function show(
        string $slug,
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $service = $serviceCatalog->findService($slug);

        if ($service === null) {
            abort(404);
        }

        $allServices = $serviceCatalog->services()->keyBy('slug');
        $relatedServices = collect($service->related_slugs ?? [])
            ->map(static fn (string $relatedSlug) => $allServices->get($relatedSlug))
            ->filter()
            ->values();

        $relatedArticles = Article::published()
            ->with(['category'])
            ->where('related_service_slug', $service->slug)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $relatedDocumentations = Documentation::publiclyVisible()
            ->where('service_slug', $service->slug)
            ->orderByDesc('worked_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $cities = $areaCatalog->cities();
        $equipments = $serviceCatalog->equipments();
        $faqs = config('siger.faqs', []);
        $url = route('services.show', ['slug' => $service->slug]);

        $metadata = PageMetadata::make(
            title: "Pelancaran {$service->short_name} Lampung",
            description: "Jasa pelancaran pipa {$service->name} seluruh Lampung. {$service->summary} Survei gratis 24/7, 2 teknisi mesin RIDGID, garansi 30 hari.",
            canonical: $url,
            ogImage: $service->imageUrl(),
            keywords: "jasa pelancaran pipa {$service->short_name} lampung, {$service->name} seluruh lampung, jasa rooter ridgid lampung",
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, $service->updated_at?->toIso8601String(), true),
                $schemaBuilder->plumber(),
                $schemaBuilder->service([
                    'name' => $service->name,
                    'summary' => $service->summary,
                ], $url),
                $schemaBuilder->howToSop($url),
                $schemaBuilder->faqPage($faqs),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Layanan', 'url' => route('services.index')],
                    ['name' => $service->name, 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.services.show', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'service' => $service,
            'relatedServices' => $relatedServices,
            'relatedArticles' => $relatedArticles,
            'relatedDocumentations' => $relatedDocumentations,
            'equipments' => $equipments,
            'faqs' => $faqs,
            'cities' => $cities,
            'waUrl' => $whatsApp->url($service->name, 'Lampung'),
        ]);
    }
}
