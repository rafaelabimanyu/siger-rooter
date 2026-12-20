<?php

namespace App\Support;

use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Review;
use Illuminate\Support\Collection;

class SchemaBuilder
{
    public function organizationId(): string
    {
        return rtrim(url('/'), '/').'#organization';
    }

    public function websiteId(): string
    {
        return rtrim(url('/'), '/').'#website';
    }

    /**
     * Wrap multiple JSON-LD entity nodes inside a single linked @graph document.
     *
     * @param  array<int, array<string, mixed>>  $nodes
     * @return array<string, mixed>
     */
    public function graph(array $nodes): array
    {
        $cleanNodes = array_values(array_map(static function (array $node): array {
            unset($node['@context']);

            return $node;
        }, array_filter($nodes)));

        return [
            '@context' => 'https://schema.org',
            '@graph' => $cleanNodes,
        ];
    }

    /**
     * Build the canonical WebSite entity with SearchAction for /artikel.
     *
     * @return array<string, mixed>
     */
    public function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => $this->websiteId(),
            'name' => config('siger.brand.name'),
            'alternateName' => 'Jasa Pelancaran Pipa & Saluran Mampet Lampung',
            'url' => url('/'),
            'inLanguage' => 'id-ID',
            'publisher' => [
                '@id' => $this->organizationId(),
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('articles.index').'?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * Build the canonical Plumber local business schema covering all of Provinsi Lampung.
     *
     * @param  array{average: float|null, count: int, reviews: Collection<int, Review>}|null  $reviewSummary
     * @return array<string, mixed>
     */
    public function plumber(?array $reviewSummary = null): array
    {
        $lat = (float) config('siger.contact.latitude', -5.1436);
        $lng = (float) config('siger.contact.longitude', 105.3075);

        $areas = [
            [
                '@type' => 'AdministrativeArea',
                'name' => 'Provinsi Lampung',
                'sameAs' => 'https://id.wikipedia.org/wiki/Lampung',
            ],
            [
                '@type' => 'GeoCircle',
                'geoMidpoint' => [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $lat,
                    'longitude' => $lng,
                ],
                'geoRadius' => 220000,
            ],
        ];

        foreach (LampungRegionData::cities() as $city) {
            $areas[] = [
                '@type' => str_starts_with((string) $city['name'], 'Kota ') ? 'City' : 'AdministrativeArea',
                'name' => $city['name'],
                'containedInPlace' => [
                    '@type' => 'AdministrativeArea',
                    'name' => 'Provinsi Lampung',
                ],
            ];
        }

        $offerCatalogItems = [];
        foreach (config('siger.services', []) as $service) {
            $offerCatalogItems[] = [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service['name'],
                    'serviceType' => 'Jasa Pelancaran Pipa',
                    'url' => route('services.show', ['slug' => $service['slug']]),
                ],
            ];
        }

        $ogImage = file_exists(public_path('images/brand/og-siger-rooter.png'))
            ? asset('images/brand/og-siger-rooter.png')
            : asset('images/brand/technician-rooter.webp');

        $logoPath = trim((string) config('siger.brand.logo_path', ''));
        $logoUrl = $logoPath !== ''
            ? asset('storage/'.ltrim($logoPath, '/'))
            : (file_exists(public_path('apple-touch-icon.png')) ? asset('apple-touch-icon.png') : $ogImage);

        $sameAs = array_values(array_unique(array_filter([
            (string) config('siger.contact.maps_url'),
            (string) config('siger.social.instagram', ''),
            (string) config('siger.social.tiktok', ''),
            (string) config('siger.social.facebook', ''),
        ])));

        $telephone = '+'.config('siger.contact.whatsapp_number');
        $addressText = (string) config('siger.contact.address', 'Jl. Pingled, Margodadi, Kec. Metro Selatan, Kota Metro, Lampung 34121');

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Plumber',
            '@id' => $this->organizationId(),
            'name' => config('siger.brand.name'),
            'alternateName' => [
                'Jasa Pelancaran Pipa Lampung',
                'Jasa Pelancaran Pipa Mampet Seluruh Lampung',
                'Jasa Saluran Air Mampet Lampung',
            ],
            'slogan' => (string) config('siger.brand.tagline'),
            'description' => 'Jasa pelancaran pipa dan saluran air mampet mekanis memakai mesin rooter spiral baja RIDGID tanpa bongkar keramik dan tanpa bahan kimia keras untuk seluruh 15 kabupaten/kota dan 229 kecamatan Provinsi Lampung.',
            'url' => url('/'),
            'image' => $ogImage,
            'logo' => $logoUrl,
            'telephone' => $telephone,
            'hasMap' => config('siger.contact.maps_url'),
            'sameAs' => $sameAs,
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => $telephone,
                'url' => config('siger.contact.whatsapp_url'),
                'areaServed' => 'ID-LA',
                'availableLanguage' => ['Indonesian'],
                'hoursAvailable' => [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                    'opens' => '00:00',
                    'closes' => '23:59',
                ],
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => $lat,
                'longitude' => $lng,
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $addressText,
                'addressLocality' => 'Kota Metro',
                'addressRegion' => 'Lampung',
                'postalCode' => '34121',
                'addressCountry' => 'ID',
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                ],
                'opens' => '00:00',
                'closes' => '23:59',
            ],
            'knowsAbout' => [
                'Jasa pelancaran pipa mampet seluruh Lampung',
                'Pelancaran saluran air mampet tanpa bongkar keramik',
                'Mesin rooter kabel spiral mekanis RIDGID',
                'Pembersihan WC dan kloset tersumbat tanpa bahan kimia keras',
                'Pelancaran pipa dapur, kitchen sink, dan grease trap usaha kuliner',
                'Perbaikan floor drain kamar mandi dan instalasi plumbing PVC',
            ],
            'areaServed' => $areas,
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Layanan Jasa Pelancaran Pipa & Saluran Mampet Lampung',
                'itemListElement' => $offerCatalogItems,
            ],
        ];

        if ($reviewSummary !== null && $reviewSummary['count'] > 0 && $reviewSummary['average'] !== null) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($reviewSummary['average'], 1, '.', ''),
                'reviewCount' => $reviewSummary['count'],
                'bestRating' => '5',
                'worstRating' => '1',
            ];

            $reviewNodes = [];
            foreach ($reviewSummary['reviews']->take(5) as $review) {
                $reviewNodes[] = [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => $review->customer_name,
                    ],
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => (string) $review->rating,
                        'bestRating' => '5',
                        'worstRating' => '1',
                    ],
                    'reviewBody' => $review->comment,
                    'datePublished' => ($review->reviewed_at ?? $review->created_at)?->toDateString(),
                ];
            }

            if ($reviewNodes !== []) {
                $schema['review'] = $reviewNodes;
            }
        }

        return $schema;
    }

    /**
     * Build a WebPage schema entry with freshness and optional Speakable signals for GEO.
     *
     * @return array<string, mixed>
     */
    public function webPage(
        string $url,
        string $title,
        string $description,
        ?string $dateModified = null,
        bool $speakable = false,
    ): array {
        $schema = [
            '@type' => 'WebPage',
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title,
            'description' => $description,
            'inLanguage' => 'id-ID',
            'isPartOf' => [
                '@id' => $this->websiteId(),
            ],
            'about' => [
                '@id' => $this->organizationId(),
            ],
        ];

        if ($dateModified !== null && $dateModified !== '') {
            $schema['dateModified'] = $dateModified;
        }

        if ($speakable) {
            $schema['speakable'] = [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '[data-speakable="true"]'],
            ];
        }

        return $schema;
    }

    /**
     * Build an ItemList schema for service catalogs or regional coverage indexes.
     *
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function itemList(string $url, string $name, array $items): array
    {
        $elements = [];
        foreach (array_values($items) as $index => $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'url' => $item['url'],
            ];
        }

        return [
            '@type' => 'ItemList',
            '@id' => $url.'#itemlist',
            'name' => $name,
            'numberOfItems' => count($elements),
            'itemListElement' => $elements,
        ];
    }

    /**
     * Build a Service schema entry linked to the canonical Plumber provider.
     *
     * @param  array<string, mixed>  $service
     * @return array<string, mixed>
     */
    public function service(array $service, string $url, ?string $areaName = null, ?CoverageArea $area = null): array
    {
        if ($area !== null) {
            $areaServed = [
                '@type' => $area->isDistrict() ? 'Place' : (str_starts_with($area->city_name, 'Kota ') ? 'City' : 'AdministrativeArea'),
                'name' => $area->displayName().', Lampung',
                'containedInPlace' => [
                    '@type' => 'AdministrativeArea',
                    'name' => 'Provinsi Lampung',
                ],
            ];

            if ($area->latitude !== null && $area->longitude !== null) {
                $areaServed['geo'] = [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $area->latitude,
                    'longitude' => $area->longitude,
                ];
            }
        } elseif ($areaName !== null) {
            $areaServed = ['@type' => 'Place', 'name' => $areaName];
        } else {
            $areaServed = [
                '@type' => 'AdministrativeArea',
                'name' => 'Provinsi Lampung',
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            '@id' => $url.'#service',
            'name' => $service['name'],
            'serviceType' => 'Jasa Pelancaran Pipa & '.$service['name'],
            'description' => $service['summary'],
            'url' => $url,
            'providerMobility' => 'dynamic',
            'provider' => [
                '@id' => $this->organizationId(),
            ],
            'areaServed' => $areaServed,
            'termsOfService' => route('legal.terms'),
        ];
    }

    /**
     * Build a HowTo schema for the 4-step RIDGID SOP workflow.
     *
     * @return array<string, mixed>
     */
    public function howToSop(string $url, ?string $areaName = null): array
    {
        $steps = [];

        foreach (config('siger.workflow_steps', []) as $index => $step) {
            $steps[] = [
                '@type' => 'HowToStep',
                'position' => $index + 1,
                'name' => $step['title'],
                'text' => $step['description'],
            ];
        }

        $title = $areaName !== null
            ? "Cara Kerja Jasa Pelancaran Pipa & Saluran Mampet Tanpa Bongkar di {$areaName}"
            : 'Cara Kerja Jasa Pelancaran Pipa Mekanis RIDGID Tanpa Bongkar di Lampung';

        return [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            '@id' => $url.'#howto',
            'name' => $title,
            'description' => 'Standar operasional 4 tahap jasa pelancaran pipa Siger Rooter: konsultasi WA 24/7, survei lokasi gratis, pembersihan mekanis mesin rooter RIDGID oleh 2 teknisi, dan uji aliran bersama bergaransi pengecekan 30 hari.',
            'tool' => [
                '@type' => 'HowToTool',
                'name' => 'Mesin Rooter Kabel Spiral Mekanis RIDGID',
            ],
            'step' => $steps,
        ];
    }

    /**
     * Build a TechArticle schema entry with SpeakableSpecification for GEO & AI Overviews.
     *
     * @return array<string, mixed>
     */
    public function article(Article $article, string $url, int $wordCount = 0, int $readingMinutes = 1): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TechArticle',
            '@id' => $url.'#article',
            'headline' => $article->meta_title ?: $article->title,
            'description' => $article->meta_description ?: $article->excerpt,
            'url' => $url,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'inLanguage' => 'id-ID',
            'datePublished' => ($article->published_at ?? $article->created_at)?->toIso8601String(),
            'dateModified' => $article->updated_at?->toIso8601String(),
            'author' => [
                '@id' => $this->organizationId(),
            ],
            'publisher' => [
                '@id' => $this->organizationId(),
            ],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => ['h1', '[data-speakable="true"]'],
            ],
        ];

        if ($wordCount > 0) {
            $schema['wordCount'] = $wordCount;
            $schema['timeRequired'] = "PT{$readingMinutes}M";
        }

        if ($article->category !== null) {
            $schema['articleSection'] = $article->category->name;
        }

        if ($article->focus_keyword !== null && trim($article->focus_keyword) !== '') {
            $schema['keywords'] = trim($article->focus_keyword);
        }

        if ($article->cover_image_path !== null && $article->cover_image_path !== '') {
            $schema['image'] = asset('storage/'.ltrim($article->cover_image_path, '/'));
        } elseif (file_exists(public_path('images/brand/og-siger-rooter.png'))) {
            $schema['image'] = asset('images/brand/og-siger-rooter.png');
        }

        return $schema;
    }

    /**
     * Build an FAQPage schema only when FAQ items are rendered on the page.
     *
     * @param  array<int, array{question: string, answer: string}>  $faqs
     * @return array<string, mixed>
     */
    public function faqPage(array $faqs): array
    {
        $mainEntity = [];

        foreach ($faqs as $faq) {
            if (empty($faq['question']) || empty($faq['answer'])) {
                continue;
            }

            $mainEntity[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $mainEntity,
        ];
    }

    /**
     * Build a single BreadcrumbList schema.
     *
     * @param  array<int, array{name: string, url: string}>  $items
     * @return array<string, mixed>
     */
    public function breadcrumb(array $items): array
    {
        $listItems = [];

        foreach (array_values($items) as $index => $item) {
            $listItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];
    }
}
