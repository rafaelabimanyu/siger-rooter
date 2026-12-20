<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Documentation;
use App\Support\CoverageAreaCatalog;
use App\Support\PageMetadata;
use App\Support\SchemaBuilder;
use App\Support\ServiceCatalog;
use App\Support\WhatsAppBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SitemapController extends Controller
{
    public function htmlSitemap(
        ServiceCatalog $serviceCatalog,
        CoverageAreaCatalog $areaCatalog,
        SchemaBuilder $schemaBuilder,
        WhatsAppBuilder $whatsApp,
    ): View {
        $cities = $areaCatalog->cities();
        $districtsByCity = CoverageArea::query()
            ->active()
            ->districts()
            ->orderByDesc('is_base')
            ->orderByDesc('is_indexable')
            ->orderBy('district_name')
            ->get()
            ->groupBy('city_slug');

        $articles = Article::published()
            ->with('category')
            ->orderByDesc('published_at')
            ->limit(24)
            ->get();

        $url = route('sitemap.html');

        $metadata = PageMetadata::make(
            title: 'Peta Situs Lengkap | Siger Rooter Lampung',
            description: 'Navigasi lengkap 6 layanan saluran mampet, seluruh 15 kabupaten/kota dan 229 kecamatan Provinsi Lampung, dokumentasi berizin, dan panduan pipa.',
            canonical: $url,
            robots: 'noindex, follow',
        );

        $schemas = [
            $schemaBuilder->graph([
                $schemaBuilder->website(),
                $schemaBuilder->plumber(),
                $schemaBuilder->breadcrumb([
                    ['name' => 'Beranda', 'url' => route('home')],
                    ['name' => 'Peta Situs', 'url' => $url],
                ]),
            ]),
        ];

        return view('pages.sitemap', [
            'metadata' => $metadata,
            'schemas' => $schemas,
            'services' => $serviceCatalog->services(),
            'cities' => $cities,
            'districtsByCity' => $districtsByCity,
            'articles' => $articles,
            'waUrl' => $whatsApp->url(),
        ]);
    }

    public function sitemap(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): Response
    {
        $xml = Cache::remember('siger:sitemap_xml', 3600, function () use ($serviceCatalog, $areaCatalog): string {
            $latestArticleAt = Article::published()->max('updated_at');
            $latestDocAt = Documentation::publiclyVisible()->max('updated_at');
            $latestAreaAt = CoverageArea::query()->indexable()->max('updated_at');

            $latestTimestamp = collect([$latestArticleAt, $latestDocAt, $latestAreaAt])
                ->filter()
                ->map(static fn ($date): Carbon => Carbon::parse($date))
                ->sortDesc()
                ->first();

            $defaultLastmod = ($latestTimestamp ?? now())->toAtomString();

            $homeOgImage = file_exists(public_path('images/brand/og-siger-rooter.png'))
                ? [['loc' => asset('images/brand/og-siger-rooter.png'), 'title' => 'Siger Rooter Lampung - Jasa Saluran Mampet Mekanis RIDGID']]
                : [];

            $docImages = Documentation::publiclyVisible()
                ->orderByDesc('worked_at')
                ->limit(15)
                ->get(['title', 'media_path'])
                ->map(static fn (Documentation $doc): array => [
                    'loc' => asset('storage/'.ltrim($doc->media_path, '/')),
                    'title' => $doc->title,
                ])
                ->all();

            $urls = [
                ['loc' => route('home'), 'lastmod' => $defaultLastmod, 'priority' => '1.0', 'images' => $homeOgImage],
                ['loc' => route('services.index'), 'lastmod' => $defaultLastmod, 'priority' => '0.9'],
                ['loc' => route('areas.index'), 'lastmod' => $defaultLastmod, 'priority' => '0.9'],
                ['loc' => route('how-it-works'), 'lastmod' => $defaultLastmod, 'priority' => '0.8'],
                ['loc' => route('diagnostic.index'), 'lastmod' => $defaultLastmod, 'priority' => '0.8'],
                ['loc' => route('warranty'), 'lastmod' => $defaultLastmod, 'priority' => '0.7'],
                ['loc' => route('documentations.index'), 'lastmod' => $latestDocAt ? Carbon::parse($latestDocAt)->toAtomString() : $defaultLastmod, 'priority' => '0.7', 'images' => $docImages],
                ['loc' => route('articles.index'), 'lastmod' => $latestArticleAt ? Carbon::parse($latestArticleAt)->toAtomString() : $defaultLastmod, 'priority' => '0.8'],
                ['loc' => route('about.index'), 'lastmod' => $defaultLastmod, 'priority' => '0.7'],
                ['loc' => route('contact.index'), 'lastmod' => $defaultLastmod, 'priority' => '0.8'],
            ];

            foreach ($serviceCatalog->services() as $service) {
                $serviceImages = $service->imageUrl()
                    ? [['loc' => $service->imageUrl(), 'title' => $service->image_alt ?: $service->name]]
                    : [];

                $urls[] = [
                    'loc' => route('services.show', ['slug' => $service->slug]),
                    'lastmod' => $service->updated_at?->toAtomString() ?? $defaultLastmod,
                    'priority' => '0.9',
                    'images' => $serviceImages,
                ];
            }

            foreach ($areaCatalog->cities() as $city) {
                if (! $city->is_indexable) {
                    continue;
                }

                $cityImages = $city->resolvedHeroImageUrl()
                    ? [['loc' => $city->resolvedHeroImageUrl(), 'title' => $city->hero_image_alt ?: 'Jasa Saluran Mampet '.$city->city_name]]
                    : [];

                $urls[] = [
                    'loc' => route('areas.city', ['city' => $city->city_slug]),
                    'lastmod' => $city->updated_at?->toAtomString() ?? $defaultLastmod,
                    'priority' => $city->zone === 1 ? '0.9' : '0.8',
                    'images' => $cityImages,
                ];

                foreach ($areaCatalog->districtsForCity($city->city_slug) as $district) {
                    if (! $district->is_indexable) {
                        continue;
                    }

                    $districtHero = $district->resolvedHeroImageUrl($city);
                    $districtImages = $districtHero
                        ? [['loc' => $districtHero, 'title' => $district->hero_image_alt ?: 'Jasa Saluran Mampet '.$district->displayName()]]
                        : [];

                    $urls[] = [
                        'loc' => route('areas.district', [
                            'city' => $city->city_slug,
                            'district' => $district->district_slug,
                        ]),
                        'lastmod' => $district->updated_at?->toAtomString() ?? $defaultLastmod,
                        'priority' => $city->zone === 1 ? '0.8' : '0.7',
                        'images' => $districtImages,
                    ];
                }
            }

            $publishedArticles = Article::published()
                ->orderByDesc('published_at')
                ->get(['slug', 'title', 'cover_image_path', 'cover_alt', 'updated_at', 'published_at']);

            foreach ($publishedArticles as $article) {
                $lastmod = ($article->updated_at ?? $article->published_at ?? now())->toAtomString();
                $articleImages = $article->cover_image_path
                    ? [['loc' => asset('storage/'.ltrim($article->cover_image_path, '/')), 'title' => $article->cover_alt ?: $article->title]]
                    : [];

                $urls[] = [
                    'loc' => route('articles.show', ['slug' => $article->slug]),
                    'lastmod' => $lastmod,
                    'priority' => '0.7',
                    'images' => $articleImages,
                ];
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">',
            ];

            foreach ($urls as $item) {
                $lines[] = '  <url>';
                $lines[] = '    <loc>'.htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
                $lines[] = '    <lastmod>'.$item['lastmod'].'</lastmod>';
                $lines[] = '    <priority>'.$item['priority'].'</priority>';
                foreach ($item['images'] ?? [] as $img) {
                    $lines[] = '    <image:image>';
                    $lines[] = '      <image:loc>'.htmlspecialchars($img['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</image:loc>';
                    if (! empty($img['title'])) {
                        $lines[] = '      <image:title>'.htmlspecialchars($img['title'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</image:title>';
                    }
                    $lines[] = '    </image:image>';
                }
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines)."\n";
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        if (! config('siger.indexing_enabled')) {
            $body = "User-agent: *\nDisallow: /\n";
        } else {
            $aiCrawlers = [
                'Googlebot',
                'Google-Extended',
                'Bingbot',
                'OAI-SearchBot',
                'GPTBot',
                'ChatGPT-User',
                'PerplexityBot',
                'ClaudeBot',
                'Claude-SearchBot',
                'Applebot',
            ];

            $lines = [
                'User-agent: *',
                'Allow: /',
                'Disallow: /admin',
                'Disallow: /login',
                'Disallow: /logout',
                'Disallow: /*?q=',
                'Disallow: /*?page=',
                '',
            ];

            foreach ($aiCrawlers as $bot) {
                $lines[] = "User-agent: {$bot}";
                $lines[] = 'Allow: /';
                $lines[] = 'Disallow: /admin';
                $lines[] = 'Disallow: /login';
                $lines[] = '';
            }

            $lines[] = 'Sitemap: '.route('sitemap');
            $lines[] = '# AI Knowledge Base: '.route('llms');
            $body = implode("\n", $lines)."\n";
        }

        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): Response
    {
        $content = Cache::remember('siger:llms_txt', 3600, function () use ($serviceCatalog, $areaCatalog): string {
            $services = $serviceCatalog->services();
            $cities = $areaCatalog->cities();
            $waUrl = (string) config('siger.contact.whatsapp_url');
            $phone = (string) config('siger.contact.phone_display');
            $address = (string) config('siger.contact.address');
            $mapsUrl = (string) config('siger.contact.maps_url');

            $lines = [
                '# Siger Rooter · Basis Pengetahuan Resmi Jasa Pelancaran Pipa Seluruh Lampung',
                '',
                '> Siger Rooter adalah spesialis jasa pelancaran pipa dan saluran air mampet mekanis memakai mesin rooter spiral baja RIDGID tanpa bongkar keramik serta perbaikan plumbing yang beroperasi 24/7 untuk seluruh 15 kabupaten/kota dan 229 kecamatan di Provinsi Lampung.',
                '',
                '## Fakta Operasional Terkonfirmasi',
                '- **Brand:** Siger Rooter (layanan lokal, tanpa klaim badan hukum PT/CV).',
                "- **Kontak & WhatsApp 24/7:** {$phone} ({$waUrl})",
                "- **Basis Operasional:** {$address}",
                "- **Google Maps:** {$mapsUrl}",
                '- **Jam Layanan:** Buka setiap hari 24 jam (24/7).',
                '- **Kebijakan Harga:** Konsultasi estimasi via WhatsApp (per titik atau borongan berdasarkan jarak dan kondisi saluran). Survei lokasi 100% gratis, harga all-in mencakup jasa 2 orang teknisi dan transportasi.',
                '- **Peralatan Utama:** Mesin rooter spiral mekanis RIDGID (tanpa bongkar lantai keramik dan tanpa cairan kimia keras).',
                '- **Jaminan:** Uji aliran air langsung bersama pelanggan sebelum selesai + garansi pengecekan 30 hari.',
                '',
                '## Zona Estimasi Kedatangan di Provinsi Lampung',
                '- **Zona 1 (30-60 menit):** Kota Metro (basis Margodadi, Metro Selatan) dan Kota Bandar Lampung.',
                '- **Zona 2 (1-2 jam / hari sama):** Lampung Selatan, Pesawaran, Pringsewu, Lampung Tengah, Lampung Timur.',
                '- **Zona 3 (Penjadwalan hari sama / terdekat via WA):** Lampung Utara, Tanggamus, Tulang Bawang, Tulang Bawang Barat, Way Kanan, Mesuji, Lampung Barat, Pesisir Barat.',
                '',
                '## 6 Layanan Kanonik',
            ];

            foreach ($services as $service) {
                $lines[] = '- ['.$service->name.']('.route('services.show', ['slug' => $service->slug]).'): '.$service->summary;
            }

            $lines[] = '';
            $lines[] = '## Cakupan 15 Kabupaten/Kota Provinsi Lampung';
            foreach ($cities as $city) {
                $lines[] = '- ['.$city->city_name.']('.route('areas.city', ['city' => $city->city_slug]).') (Zona '.$city->zone.' · '.$city->resolvedEta().')';
            }

            $lines[] = '';
            $lines[] = '## Halaman Utama & Referensi Lanjutan';
            $lines[] = '- [Beranda Siger Rooter]('.route('home').')';
            $lines[] = '- [Indeks Area Seluruh Lampung]('.route('areas.index').')';
            $lines[] = '- [Cara Kerja & SOP RIDGID]('.route('how-it-works').')';
            $lines[] = '- [Cek Gejala & Diagnosis Saluran]('.route('diagnostic.index').')';
            $lines[] = '- [Garansi Pengecekan 30 Hari]('.route('warranty').')';
            $lines[] = '- [Dokumentasi Pekerjaan Berizin]('.route('documentations.index').')';
            $lines[] = '- [Artikel & Panduan Pipa]('.route('articles.index').')';
            $lines[] = '- [Tentang Siger Rooter]('.route('about.index').')';
            $lines[] = '- [Kontak & Form Konsultasi]('.route('contact.index').')';
            $lines[] = '- [Panduan Lengkap (llms-full.txt)]('.route('llms.full').')';
            $lines[] = '- [Katalog AI Terstruktur (ARD v1.0)]('.route('ai-catalog.well-known').')';

            return implode("\n", $lines)."\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llmsFull(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): Response
    {
        $content = Cache::remember('siger:llms_full_txt', 3600, function () use ($serviceCatalog, $areaCatalog): string {
            $lines = [
                '# Siger Rooter · Dokumentasi Lengkap Layanan, SOP, Area Lampung & FAQ',
                '',
                'Sumber kebenaran teknis dan operasional Siger Rooter untuk seluruh 15 kabupaten/kota dan 229 kecamatan Provinsi Lampung.',
                '',
                '## 1. Detail 6 Layanan',
            ];

            foreach ($serviceCatalog->services() as $service) {
                $lines[] = '### '.$service->name.' ('.route('services.show', ['slug' => $service->slug]).')';
                $lines[] = $service->summary;
                $lines[] = '- **Cocok untuk:** '.$service->ideal_for;
                $lines[] = '- **Metode:** '.$service->process_summary;
                $lines[] = '';
            }

            $lines[] = '## 2. Peralatan Terkonfirmasi';
            foreach ($serviceCatalog->equipments() as $equipment) {
                $lines[] = '- **'.$equipment->name.' ('.$equipment->category.'):** '.$equipment->short_description;
            }

            $lines[] = '';
            $lines[] = '## 3. Standar Operasional (SOP)';
            foreach (config('siger.sop_pillars', []) as $pillar) {
                $lines[] = $pillar['number'].'. **'.$pillar['title'].':** '.$pillar['description'];
            }

            $lines[] = '';
            $lines[] = '## 4. Cakupan Wilayah 15 Kabupaten/Kota & Kecamatan Prioritas';
            foreach ($areaCatalog->cities() as $city) {
                $districts = $areaCatalog->districtsForCity($city->city_slug);
                $districtNames = $districts->pluck('district_name')->implode(', ');
                $lines[] = '### '.$city->city_name.' · Zona '.$city->zone.' ('.$city->resolvedEta().')';
                $lines[] = '- URL: '.route('areas.city', ['city' => $city->city_slug]);
                $lines[] = '- Ringkasan: '.$city->summary;
                $lines[] = '- Kecamatan ('.$districts->count().'): '.$districtNames;
                $lines[] = '';
            }

            $lines[] = '## 5. Pertanyaan Umum (FAQ)';
            foreach (config('siger.faqs', []) as $faq) {
                $lines[] = '- **Q:** '.$faq['question'];
                $lines[] = '  **A:** '.$faq['answer'];
            }

            $publishedArticles = Article::published()
                ->with('category')
                ->orderByDesc('published_at')
                ->limit(20)
                ->get();

            if ($publishedArticles->isNotEmpty()) {
                $lines[] = '';
                $lines[] = '## 6. Artikel Edukasi & Panduan Terbaru';
                foreach ($publishedArticles as $article) {
                    $lines[] = '- ['.$article->title.']('.route('articles.show', ['slug' => $article->slug]).'): '.$article->resolvedQuickAnswer();
                }
            }

            return implode("\n", $lines)."\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function aiCatalog(ServiceCatalog $serviceCatalog, CoverageAreaCatalog $areaCatalog): JsonResponse
    {
        $payload = Cache::remember('siger:ai_catalog_json', 3600, function () use ($serviceCatalog, $areaCatalog): array {
            $host = parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'sigerrooter.local';
            $whatsappNumber = (string) config('siger.contact.whatsapp_number');

            return [
                'specVersion' => '1.0',
                'host' => [
                    'displayName' => (string) config('siger.brand.name'),
                    'primaryKeyword' => 'jasa pelancaran pipa seluruh lampung',
                    'identifier' => 'did:web:'.$host,
                    'documentationUrl' => route('llms'),
                    'fullDocumentationUrl' => route('llms.full'),
                ],
                'serviceArea' => [
                    'province' => 'Lampung',
                    'isoRegion' => 'ID-LA',
                    'citiesCount' => $areaCatalog->cities()->count(),
                    'baseOperation' => (string) config('siger.contact.address'),
                ],
                'policies' => [
                    'pricingModel' => 'Konsultasi estimasi via WhatsApp (per titik atau borongan, survei gratis 100%, all-in 2 teknisi + transportasi).',
                    'warranty' => (string) config('siger.brand.warranty'),
                    'operatingHours' => (string) config('siger.brand.hours'),
                    'method' => 'Mekanis mesin rooter RIDGID tanpa bongkar keramik dan tanpa bahan kimia keras.',
                ],
                'services' => $serviceCatalog->services()->map(static fn ($service): array => [
                    'slug' => $service->slug,
                    'name' => $service->name,
                    'summary' => $service->summary,
                    'url' => route('services.show', ['slug' => $service->slug]),
                ])->values()->all(),
                'equipments' => $serviceCatalog->equipments()->map(static fn ($equipment): array => [
                    'slug' => $equipment->slug,
                    'name' => $equipment->name,
                    'category' => $equipment->category,
                    'description' => $equipment->short_description,
                ])->values()->all(),
                'coverageCities' => $areaCatalog->cities()->map(static fn ($city): array => [
                    'slug' => $city->city_slug,
                    'name' => $city->city_name,
                    'zone' => $city->zone,
                    'eta' => $city->resolvedEta(),
                    'url' => route('areas.city', ['city' => $city->city_slug]),
                ])->values()->all(),
                'entries' => [
                    [
                        'identifier' => "urn:ard:{$host}:action:whatsapp-consultation",
                        'displayName' => 'Konsultasi & Jadwal Survei Gratis WhatsApp 24/7',
                        'type' => 'application/json',
                        'description' => 'Menghubungkan pelanggan di seluruh 15 kabupaten/kota Provinsi Lampung ke operator Siger Rooter untuk konsultasi estimasi all-in dan survei lokasi gratis.',
                        'data' => [
                            'channel' => 'whatsapp',
                            'phone' => '+'.$whatsappNumber,
                            'urlTemplate' => "https://wa.me/{$whatsappNumber}?text={encoded_message}",
                        ],
                    ],
                ],
            ];
        });

        return response()->json($payload, 200, [
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function areasIndexJson(CoverageAreaCatalog $areaCatalog): JsonResponse
    {
        $payload = Cache::remember('siger:areas_index_json', 3600, function () use ($areaCatalog): array {
            return $areaCatalog->finderPayload();
        });

        return response()->json($payload, 200, [
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function indexNowKey(string $key): Response
    {
        $configuredKey = trim((string) config('siger.indexnow_key', ''));

        if ($configuredKey === '' || ! hash_equals($configuredKey, $key)) {
            abort(404);
        }

        return response($configuredKey, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
