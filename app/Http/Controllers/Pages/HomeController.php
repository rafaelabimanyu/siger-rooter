<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\LampungRegionData;
use App\Support\PageMetadata;
use App\Support\ReviewSummaryBuilder;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        ReviewSummaryBuilder $reviewSummaryBuilder,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $services = $serviceCatalog->services();
        $equipments = $serviceCatalog->equipments();
        $cities = $areaCatalog->cities();
        $finderCities = $areaCatalog->finderPayload();
        $districtCounts = collect($finderCities)->mapWithKeys(
            static fn (array $item): array => [$item['slug'] => count($item['districts'])]
        );
        $regionMaster = LampungRegionData::cities();
        $priorityDistrictsByCity = collect($finderCities)->mapWithKeys(
            static function (array $item) use ($regionMaster): array {
                $priorityOrder = array_flip($regionMaster[$item['slug']]['priority_districts'] ?? []);

                return [
                    $item['slug'] => collect($item['districts'])
                        ->sortBy(static function (array $d) use ($priorityOrder): array {
                            $rank = $priorityOrder[$d['slug']] ?? 999;

                            return [
                                $d['is_base'] ? 0 : 1,
                                $rank,
                                $d['name'],
                            ];
                        })
                        ->take(4)
                        ->values()
                        ->all(),
                ];
            }
        );
        $reviewSummary = $reviewSummaryBuilder->forArea(null, null, 'Provinsi Lampung', 3);

        $articles = Article::published()
            ->with(['category', 'subcategory'])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $documentations = Documentation::publiclyVisible()
            ->orderByDesc('worked_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $faqs = config('siger.faqs', []);
        $url = route('home');

        $metadata = PageMetadata::make(
            title: 'Jasa Pelancaran Pipa Lampung 24/7 | Siger Rooter',
            description: 'Jasa pelancaran pipa dan saluran air mampet mekanis mesin rooter RIDGID tanpa bongkar 24/7 untuk seluruh 15 kabupaten/kota Lampung. Survei gratis & garansi 30 hari.',
            canonical: $url,
            geo: [
                'region' => 'ID-LA',
                'placename' => 'Provinsi Lampung',
                'lat' => (float) config('siger.contact.latitude', -5.1436),
                'lng' => (float) config('siger.contact.longitude', 105.3075),
                'locality' => 'Metro Selatan',
                'city' => 'Kota Metro',
            ],
            keywords: 'jasa pelancaran pipa seluruh lampung, jasa pelancaran pipa lampung, jasa saluran mampet lampung, pelancaran pipa mampet tanpa bongkar, jasa rooter ridgid lampung',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, now()->toIso8601String(), true),
                $schemaBuilder->plumber($reviewSummary),
                $schemaBuilder->howToSop($url),
                $schemaBuilder->faqPage($faqs),
            ]),
        ];

        return view('pages.home', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'services' => $services,
            'equipments' => $equipments,
            'cities' => $cities,
            'finderCities' => $finderCities,
            'districtCounts' => $districtCounts,
            'priorityDistrictsByCity' => $priorityDistrictsByCity,
            'reviewSummary' => $reviewSummary,
            'workflowSteps' => config('siger.workflow_steps', []),
            'commitments' => config('siger.commitments', []),
            'comparisonRows' => config('siger.comparison_rows', []),
            'faqs' => $faqs,
            'articles' => $articles,
            'documentations' => $documentations,
            'waUrl' => $whatsApp->url(),
        ]);
    }
}
