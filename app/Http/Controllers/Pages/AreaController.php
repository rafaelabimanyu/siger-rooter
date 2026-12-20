<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\ReviewSummaryBuilder;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\View\View;

class AreaController extends Controller
{
    public function index(
        CoverageAreaCatalog $areaCatalog,
        ServiceCatalog $serviceCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $cities = $areaCatalog->cities();
        $finderCities = $areaCatalog->finderPayload();
        $districtCounts = collect($finderCities)->mapWithKeys(
            static fn (array $item): array => [$item['slug'] => count($item['districts'])]
        );

        $url = route('areas.index');

        $metadata = PageMetadata::make(
            title: 'Area Jasa Pelancaran Pipa Lampung | Siger Rooter',
            description: 'Cakupan jasa pelancaran pipa dan saluran mampet mekanis RIDGID 24/7 untuk seluruh 15 kabupaten/kota dan 229 kecamatan Provinsi Lampung. Survei gratis.',
            canonical: $url,
            geo: [
                'region' => 'ID-LA',
                'placename' => 'Provinsi Lampung',
                'lat' => (float) config('siger.contact.latitude', -5.1436),
                'lng' => (float) config('siger.contact.longitude', 105.3075),
                'locality' => 'Metro Selatan',
                'city' => 'Kota Metro',
            ],
            keywords: 'area jasa pelancaran pipa lampung, jasa pipa mampet seluruh lampung, jasa saluran mampet 15 kabupaten kota lampung, 229 kecamatan lampung',
        );

        $cityListItems = $cities->map(static fn (CoverageArea $c): array => [
            'name' => 'Jasa Pelancaran Pipa '.$c->city_name,
            'url' => route('areas.city', ['city' => $c->city_slug]),
        ])->values()->all();

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, now()->toIso8601String(), true),
                $schemaBuilder->plumber(),
                $schemaBuilder->itemList($url, 'Daftar 15 Kabupaten & Kota Layanan Pelancaran Pipa Lampung', $cityListItems),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Area Layanan Lampung', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.areas.index', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'cities' => $cities,
            'finderCities' => $finderCities,
            'districtCounts' => $districtCounts,
            'services' => $serviceCatalog->services(),
            'etaZones' => config('siger.eta_zones', []),
            'waUrl' => $whatsApp->url(null, 'Lampung'),
        ]);
    }

    public function city(
        string $city,
        CoverageAreaCatalog $areaCatalog,
        ServiceCatalog $serviceCatalog,
        ReviewSummaryBuilder $reviewSummaryBuilder,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $area = $areaCatalog->findCity($city);

        if ($area === null) {
            abort(404);
        }

        $districts = $areaCatalog->districtsForCity($area->city_slug);
        $otherCities = $areaCatalog->cities()->where('city_slug', '!=', $area->city_slug)->values();
        $services = $serviceCatalog->services();
        $equipments = $serviceCatalog->equipments();
        $reviewSummary = $reviewSummaryBuilder->forArea($area->city_slug, null, $area->city_name);

        $documentations = Documentation::publiclyVisible()
            ->where('area_slug', $area->city_slug)
            ->orderByDesc('worked_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $documentationFallback = false;
        if ($documentations->isEmpty()) {
            $documentations = Documentation::publiclyVisible()
                ->orderByDesc('worked_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get();
            $documentationFallback = $documentations->isNotEmpty();
        }

        $relatedArticles = Article::published()
            ->with(['category'])
            ->where(function ($query) use ($area): void {
                $query->where('related_area_slug', $area->city_slug)
                    ->orWhereNull('related_area_slug');
            })
            ->orderByRaw('CASE WHEN related_area_slug = ? THEN 0 ELSE 1 END', [$area->city_slug])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $faqs = $this->resolveAreaFaqs($area);
        $url = route('areas.city', ['city' => $area->city_slug]);
        $heroImageUrl = $area->resolvedHeroImageUrl();
        $shortName = str_replace(['Kabupaten ', 'Kota '], '', $area->city_name);

        $metadata = PageMetadata::make(
            title: $area->meta_title ?: "Jasa Pelancaran Pipa {$shortName} | Siger Rooter",
            description: $area->meta_description ?: ("Jasa pelancaran pipa & saluran mampet {$shortName}. {$area->summary} Survei gratis, 2 teknisi mesin RIDGID tanpa bongkar, garansi 30 hari."),
            canonical: $url,
            robots: $area->is_indexable ? 'index, follow' : 'noindex, follow',
            ogImage: $heroImageUrl,
            geo: $this->buildGeoMeta($area),
            keywords: $area->focus_keyword ?: "jasa pelancaran pipa {$shortName}, jasa saluran mampet {$shortName}, pipa mampet {$shortName} lampung, jasa rooter {$shortName}",
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, $area->updated_at?->toIso8601String(), true),
                $schemaBuilder->plumber($reviewSummary),
                $schemaBuilder->service([
                    'name' => 'Jasa Pelancaran Pipa & Saluran Mampet '.$area->city_name,
                    'summary' => (string) ($area->summary ?: $area->intro),
                ], $url, $area->city_name, $area),
                $schemaBuilder->howToSop($url, $area->city_name),
                $schemaBuilder->faqPage($faqs),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Area Lampung', 'url' => route('areas.index')],
                    ['name' => $area->city_name, 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.areas.city', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'area' => $area,
            'heroImageUrl' => $heroImageUrl,
            'districts' => $districts,
            'otherCities' => $otherCities,
            'services' => $services,
            'equipments' => $equipments,
            'documentations' => $documentations,
            'documentationFallback' => $documentationFallback,
            'reviewSummary' => $reviewSummary,
            'relatedArticles' => $relatedArticles,
            'sopPillars' => config('siger.sop_pillars', []),
            'comparisonRows' => config('siger.comparison_rows', []),
            'faqs' => $faqs,
            'activeCity' => $area->city_slug,
            'waUrl' => $whatsApp->url(null, $shortName),
        ]);
    }

    public function district(
        string $city,
        string $district,
        CoverageAreaCatalog $areaCatalog,
        ServiceCatalog $serviceCatalog,
        ReviewSummaryBuilder $reviewSummaryBuilder,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $cityArea = $areaCatalog->findCity($city);
        $area = $areaCatalog->findDistrict($city, $district);

        if ($cityArea === null || $area === null) {
            abort(404);
        }

        $siblingDistricts = $areaCatalog->districtsForCity($cityArea->city_slug)
            ->where('district_slug', '!=', $area->district_slug)
            ->values();
        $otherCities = $areaCatalog->cities()
            ->where('city_slug', '!=', $cityArea->city_slug)
            ->values();

        $services = $serviceCatalog->services();
        $equipments = $serviceCatalog->equipments();
        $reviewSummary = $reviewSummaryBuilder->forArea($area->city_slug, $area->district_slug, $area->displayName());

        $documentations = Documentation::publiclyVisible()
            ->where('area_slug', $area->city_slug)
            ->orderByDesc('worked_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $documentationFallback = false;
        if ($documentations->isEmpty()) {
            $documentations = Documentation::publiclyVisible()
                ->orderByDesc('worked_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get();
            $documentationFallback = $documentations->isNotEmpty();
        }

        $relatedArticles = Article::published()
            ->with(['category'])
            ->orderByRaw('CASE WHEN related_area_slug = ? THEN 0 ELSE 1 END', [$area->city_slug])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $faqs = $this->resolveAreaFaqs($area);
        $url = route('areas.district', ['city' => $area->city_slug, 'district' => $area->district_slug]);
        $heroImageUrl = $area->resolvedHeroImageUrl($cityArea);
        $shortCity = str_replace(['Kabupaten ', 'Kota '], '', $area->city_name);

        $metadata = PageMetadata::make(
            title: $area->meta_title ?: "Pelancaran Pipa {$area->district_name} {$shortCity}",
            description: $area->meta_description ?: ("Jasa pelancaran pipa & saluran mampet Kec. {$area->district_name}, {$shortCity}. {$area->summary} Survei gratis 24/7, mesin RIDGID tanpa bongkar."),
            canonical: $url,
            robots: $area->is_indexable ? 'index, follow' : 'noindex, follow',
            ogImage: $heroImageUrl,
            geo: $this->buildGeoMeta($area),
            keywords: $area->focus_keyword ?: "jasa pelancaran pipa {$area->district_name}, saluran mampet {$area->district_name} {$shortCity}, jasa pipa mampet {$shortCity}",
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->webPage($url, $metadata->title, $metadata->description, $area->updated_at?->toIso8601String(), true),
                $schemaBuilder->plumber($reviewSummary),
                $schemaBuilder->service([
                    'name' => 'Jasa Pelancaran Pipa & Saluran Mampet '.$area->displayName(),
                    'summary' => (string) ($area->summary ?: $area->intro),
                ], $url, $area->displayName(), $area),
                $schemaBuilder->howToSop($url, $area->displayName()),
                $schemaBuilder->faqPage($faqs),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Area Lampung', 'url' => route('areas.index')],
                    ['name' => $cityArea->city_name, 'url' => route('areas.city', ['city' => $cityArea->city_slug])],
                    ['name' => (string) $area->district_name, 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.areas.district', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'cityArea' => $cityArea,
            'area' => $area,
            'heroImageUrl' => $heroImageUrl,
            'siblingDistricts' => $siblingDistricts,
            'otherCities' => $otherCities,
            'services' => $services,
            'equipments' => $equipments,
            'documentations' => $documentations,
            'documentationFallback' => $documentationFallback,
            'reviewSummary' => $reviewSummary,
            'relatedArticles' => $relatedArticles,
            'sopPillars' => config('siger.sop_pillars', []),
            'comparisonRows' => config('siger.comparison_rows', []),
            'faqs' => $faqs,
            'activeCity' => $cityArea->city_slug,
            'waUrl' => $whatsApp->url(null, $area->district_name.', '.$shortCity),
        ]);
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    private function resolveAreaFaqs(CoverageArea $area): array
    {
        if (is_array($area->faqs) && $area->faqs !== []) {
            $filtered = array_values(array_filter(
                $area->faqs,
                static fn ($faq): bool => is_array($faq) && ! empty($faq['question']) && ! empty($faq['answer'])
            ));

            if ($filtered !== []) {
                return $filtered;
            }
        }

        $location = $area->displayName();
        $eta = $area->resolvedEta();

        return [
            [
                'question' => "Berapa lama estimasi kedatangan teknisi ke {$location}?",
                'answer' => "Untuk wilayah {$location}, estimasi layanan kami adalah {$eta}. Siger Rooter melayani setiap hari 24/7 melalui WhatsApp +62 813-7011-973.",
            ],
            [
                'question' => "Apakah survei lokasi ke {$location} benar-benar gratis?",
                'answer' => "Ya. Survei lokasi 100% gratis, dan estimasi harga yang disepakati sebelum pengerjaan sudah all-in mencakup jasa 2 orang teknisi serta transportasi ke {$location}.",
            ],
            [
                'question' => "Apakah pembersihan saluran mampet di {$location} aman tanpa bongkar keramik?",
                'answer' => 'Ya. Penanganan memakai mesin rooter spiral baja RIDGID secara mekanis tanpa membongkar lantai keramik dan tanpa cairan kimia keras yang merusak pipa PVC.',
            ],
            [
                'question' => "Apakah ada garansi setelah pengerjaan di {$location} selesai?",
                'answer' => 'Ya. Aliran air diuji langsung bersama pelanggan sebelum pekerjaan selesai, disertai garansi pengecekan selama 30 hari.',
            ],
        ];
    }

    /**
     * @return array<string, string|float>
     */
    private function buildGeoMeta(CoverageArea $area): array
    {
        return [
            'region' => 'ID-LA',
            'placename' => $area->displayName().', Lampung',
            'lat' => $area->latitude ?? (float) config('siger.contact.latitude', -5.1436),
            'lng' => $area->longitude ?? (float) config('siger.contact.longitude', 105.3075),
            'locality' => $area->shortLocationName(),
            'city' => $area->city_name,
        ];
    }
}
