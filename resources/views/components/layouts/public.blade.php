@props([
    'metadata',
    'schemas' => [],
    'hideMobileStickyBar' => false,
    'activeCity' => null,
    'waUrl' => null,
    'waServiceSlug' => null,
    'waAreaSlug' => null,
])

@php
    $siteSettings = app(\App\Support\SiteSettingsManager::class);
    $brandLogoUrl = $siteSettings->logoUrl();
    $socialLinks = $siteSettings->socialLinks();
    $resolvedWaUrl = $waUrl ?? app(\App\Support\WhatsAppBuilder::class)->url();
    $navigation = config('siger.navigation', []);
    $ga4Id = config('siger.analytics.ga4_id');
    $gtmId = config('siger.analytics.gtm_id');
    $quickSearchServices = collect(config('siger.services', []))
        ->map(static fn (array $s): array => [
            'name' => $s['name'],
            'url' => route('services.show', ['slug' => $s['slug']]),
        ])
        ->values()
        ->all();
    $navIsActive = static function (array $item) use ($activeCity): bool {
        if (isset($item['match_city'])) {
            return request()->routeIs('areas.*') && $activeCity === $item['match_city'];
        }

        foreach ($item['patterns'] ?? [] as $pattern) {
            if (request()->routeIs($pattern)) {
                return true;
            }
        }

        return false;
    };
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metadata->title }}</title>
    <meta name="description" content="{{ $metadata->description }}">
    @if (! empty($metadata->keywords))
        <meta name="keywords" content="{{ $metadata->keywords }}">
    @endif
    <meta name="robots" content="{{ $metadata->robots }}">
    <link rel="canonical" href="{{ $metadata->canonical }}">
    <link rel="alternate" hreflang="id-ID" href="{{ $metadata->canonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $metadata->canonical }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="alternate" type="text/plain" href="{{ route('llms') }}" title="Siger Rooter LLMs Knowledge Base">

    @if (! empty($metadata->geo))
        <meta name="geo.region" content="{{ $metadata->geo['region'] ?? 'ID-LA' }}">
        <meta name="geo.placename" content="{{ $metadata->geo['placename'] ?? 'Provinsi Lampung' }}">
        @if (isset($metadata->geo['lat'], $metadata->geo['lng']))
            <meta name="geo.position" content="{{ $metadata->geo['lat'] }};{{ $metadata->geo['lng'] }}">
            <meta name="ICBM" content="{{ $metadata->geo['lat'] }}, {{ $metadata->geo['lng'] }}">
            <meta property="og:latitude" content="{{ $metadata->geo['lat'] }}">
            <meta property="og:longitude" content="{{ $metadata->geo['lng'] }}">
        @endif
        @if (! empty($metadata->geo['locality']))
            <meta property="og:locality" content="{{ $metadata->geo['locality'] }}">
        @endif
        @if (! empty($metadata->geo['city']))
            <meta property="og:region" content="{{ $metadata->geo['city'] }}">
        @endif
        <meta property="og:country-name" content="Indonesia">
    @endif

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $metadata->ogType }}">
    <meta property="og:title" content="{{ $metadata->title }}">
    <meta property="og:description" content="{{ $metadata->description }}">
    <meta property="og:url" content="{{ $metadata->canonical }}">
    <meta property="og:site_name" content="{{ config('siger.brand.name') }}">
    <meta property="og:image" content="{{ $metadata->ogImage }}">
    <meta property="og:image:width" content="{{ $metadata->ogImageWidth }}">
    <meta property="og:image:height" content="{{ $metadata->ogImageHeight }}">
    <meta property="og:image:alt" content="{{ $metadata->ogImageAlt }}">
    @if ($metadata->ogType === 'article' && ! empty($metadata->articleMeta))
        @if (! empty($metadata->articleMeta['published_time']))
            <meta property="article:published_time" content="{{ $metadata->articleMeta['published_time'] }}">
        @endif
        @if (! empty($metadata->articleMeta['modified_time']))
            <meta property="article:modified_time" content="{{ $metadata->articleMeta['modified_time'] }}">
        @endif
        @if (! empty($metadata->articleMeta['section']))
            <meta property="article:section" content="{{ $metadata->articleMeta['section'] }}">
        @endif
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metadata->title }}">
    <meta name="twitter:description" content="{{ $metadata->description }}">
    <meta name="twitter:image" content="{{ $metadata->ogImage }}">
    <meta name="twitter:image:alt" content="{{ $metadata->ogImageAlt }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (! empty($schemas))
        @foreach ($schemas as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endif

    @if (! empty($gtmId))
        <script async src="https://www.googletagmanager.com/gtm.js?id={{ urlencode($gtmId) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
        </script>
    @elseif (! empty($ga4Id))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga4Id) }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($ga4Id));
        </script>
    @endif
</head>

<body class="min-h-screen bg-ground text-ink flex flex-col antialiased">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:bg-moss focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-ink-inverse focus:rounded-[var(--radius-button)]"
    >
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-40 border-b border-hairline bg-paper/95 shadow-[0_1px_2px_rgba(37,48,38,0.04)] backdrop-blur-xs">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] shrink-0 items-center gap-2.5 text-ink no-underline">
                @if ($brandLogoUrl)
                    <img src="{{ $brandLogoUrl }}" width="36" height="36" alt="{{ config('siger.brand.name') }}" class="h-9 w-9 shrink-0 object-contain rounded-[var(--radius-button)]">
                @else
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center bg-moss text-xs font-semibold tracking-wider text-ink-inverse rounded-[var(--radius-button)]" aria-hidden="true">
                        <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                    </span>
                @endif
                <span class="whitespace-nowrap">
                    <span class="block font-display text-base font-bold leading-tight text-ink">{{ config('siger.brand.name') }}</span>
                    <span class="block text-xs text-ink-muted">Seluruh Lampung &middot; 24/7</span>
                </span>
            </a>

            <nav class="hidden lg:flex lg:items-center lg:gap-0.5 xl:gap-1" aria-label="Navigasi Utama">
                @foreach ($navigation as $item)
                    @php
                        $isActive = $navIsActive($item);
                    @endphp
                    <a
                        href="{{ route($item['route'], $item['params'] ?? []) }}"
                        @if ($isActive) aria-current="page" @endif
                        class="inline-flex min-h-[44px] items-center whitespace-nowrap px-2.5 py-2 text-sm transition-colors duration-150 rounded-[var(--radius-button)] xl:px-3 {{ $isActive ? 'font-semibold text-ink bg-ground underline decoration-action decoration-2 underline-offset-8' : 'font-medium text-ink-muted hover:text-ink hover:bg-ground/70' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 lg:flex lg:items-center lg:gap-1.5 xl:gap-2">
                <button
                    type="button"
                    data-quick-search-open
                    title="Cari kecamatan Lampung atau layanan (Ctrl+K)"
                    aria-label="Cari kecamatan Lampung atau layanan (Ctrl+K)"
                    class="inline-flex min-h-[44px] items-center justify-center gap-2 border border-hairline bg-ground px-3 py-2 text-xs font-semibold text-ink transition-colors duration-150 hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
                >
                    <svg class="h-4 w-4 shrink-0 text-ink-muted" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="9" cy="9" r="6"/>
                        <path d="m14 14 4 4"/>
                    </svg>
                    <span class="whitespace-nowrap">Cari<span class="hidden xl:inline"> Area</span></span>
                    <kbd class="hidden xl:inline-flex items-center border border-hairline bg-paper px-1.5 py-0.5 font-sans text-xs font-medium text-ink-muted rounded-[var(--radius-tag)]">Ctrl+K</kbd>
                </button>
                <a
                    href="{{ route('contact.index') }}"
                    @if (request()->routeIs('contact.*')) aria-current="page" @endif
                    class="inline-flex min-h-[44px] items-center whitespace-nowrap px-2.5 py-2 text-sm transition-colors duration-150 rounded-[var(--radius-button)] xl:px-3 {{ request()->routeIs('contact.*') ? 'font-semibold text-ink bg-ground underline decoration-action decoration-2 underline-offset-8' : 'font-medium text-ink-muted hover:text-ink hover:bg-ground/70' }}"
                >
                    Kontak
                </a>
                <x-ui.button
                    :href="$resolvedWaUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-wa-cta="header_desktop"
                    data-service-slug="{{ $waServiceSlug ?? '' }}"
                    data-area-slug="{{ $waAreaSlug ?? '' }}"
                    class="whitespace-nowrap px-3.5 xl:px-4"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path d="M10 2.5a7.5 7.5 0 0 0-6.4 11.4L2.5 17.5l3.7-1.1A7.5 7.5 0 1 0 10 2.5Z"/>
                    </svg>
                    <span>Tanya Estimasi WA</span>
                    <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                </x-ui.button>
            </div>

            <div class="flex items-center gap-2 lg:hidden">
                <button
                    type="button"
                    data-quick-search-open
                    aria-label="Cari kecamatan Lampung atau layanan"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 border border-hairline bg-ground px-3 py-2 text-xs font-semibold text-ink transition-colors duration-150 hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="9" cy="9" r="6"/>
                        <path d="m14 14 4 4"/>
                    </svg>
                    <span>Cari</span>
                </button>
                <button
                    type="button"
                    id="mobile-drawer-open"
                    data-drawer-open="mobile-drawer"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    aria-label="Buka menu navigasi"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-2 border border-border-control bg-paper px-3.5 py-2 text-sm font-semibold text-ink transition-colors duration-150 hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M3 5h14M3 10h14M3 15h14"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </header>

    <div
        id="mobile-drawer"
        class="siger-drawer-root fixed inset-0 z-50 hidden lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-labelledby="mobile-drawer-title"
    >
        <div data-drawer-scrim class="siger-drawer-scrim fixed inset-0 bg-moss-deep/75" aria-hidden="true"></div>
        <div class="siger-drawer-panel relative z-10 ml-auto flex h-full w-full max-w-sm flex-col justify-between border-l border-hairline bg-paper p-5 shadow-[var(--shadow-floating)] overflow-y-auto">
            <div>
                <div class="flex items-center justify-between border-b border-hairline pb-4">
                    <span id="mobile-drawer-title" class="font-display text-base font-bold text-ink">Menu {{ config('siger.brand.name') }}</span>
                    <button
                        type="button"
                        data-drawer-close="mobile-drawer"
                        aria-label="Tutup menu navigasi"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-border-control bg-paper text-ink transition-colors duration-150 hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M5 5l10 10M15 5L5 15"/>
                        </svg>
                    </button>
                </div>

                <nav class="mt-4 flex flex-col gap-2" aria-label="Menu Mobile">
                    @foreach ($navigation as $item)
                        @php
                            $isActive = $navIsActive($item);
                        @endphp
                        <a
                            href="{{ route($item['route'], $item['params'] ?? []) }}"
                            @if ($isActive) aria-current="page" @endif
                            class="flex min-h-[44px] items-center justify-between border px-3.5 py-2.5 text-base font-medium transition-colors duration-150 rounded-[var(--radius-button)] {{ $isActive ? 'border-moss bg-sand-soft font-semibold text-ink' : 'border-hairline bg-paper text-ink hover:border-moss hover:bg-ground' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            @if ($isActive)
                                <span class="h-2 w-2 rounded-full bg-action" aria-hidden="true"></span>
                            @endif
                        </a>
                    @endforeach
                    <a
                        href="{{ route('contact.index') }}"
                        @if (request()->routeIs('contact.*')) aria-current="page" @endif
                        class="flex min-h-[44px] items-center justify-between border px-3.5 py-2.5 text-base font-medium transition-colors duration-150 rounded-[var(--radius-button)] {{ request()->routeIs('contact.*') ? 'border-moss bg-sand-soft font-semibold text-ink' : 'border-hairline bg-paper text-ink hover:border-moss hover:bg-ground' }}"
                    >
                        <span>Kontak &amp; Formulir</span>
                        @if (request()->routeIs('contact.*'))
                            <span class="h-2 w-2 rounded-full bg-action" aria-hidden="true"></span>
                        @endif
                    </a>
                </nav>
            </div>

            <div class="mt-6 border-t border-hairline pt-4 space-y-2.5">
                <p class="text-xs text-ink-muted">{{ config('siger.brand.hours') }} &middot; Survei Gratis</p>
                <x-ui.button
                    :href="$resolvedWaUrl"
                    size="lg"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-wa-cta="mobile_drawer"
                    data-service-slug="{{ $waServiceSlug ?? '' }}"
                    data-area-slug="{{ $waAreaSlug ?? '' }}"
                    class="w-full"
                >
                    Tanya Estimasi WA
                    <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                </x-ui.button>
                <x-ui.button
                    variant="secondary"
                    :href="config('siger.contact.tel_href', 'tel:+628137011973')"
                    class="w-full"
                >
                    Telepon {{ config('siger.contact.phone_display') }}
                </x-ui.button>
            </div>
        </div>
    </div>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer data-surface="dark" class="border-t border-border-dark bg-moss-deep text-ink-inverse {{ $hideMobileStickyBar ? '' : 'pb-24 lg:pb-0' }}">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3">
                        @if ($brandLogoUrl)
                            <img src="{{ $brandLogoUrl }}" width="36" height="36" alt="{{ config('siger.brand.name') }}" class="h-9 w-9 shrink-0 bg-paper/95 p-0.5 object-contain rounded-[var(--radius-button)]">
                        @else
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center border border-border-dark-strong bg-moss text-xs font-semibold tracking-wider text-ink-inverse rounded-[var(--radius-button)]" aria-hidden="true">
                                <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                            </span>
                        @endif
                        <div>
                            <p class="font-display text-base font-bold text-ink-inverse">{{ config('siger.brand.name') }}</p>
                            <p class="text-xs text-ink-inverse-muted">{{ config('siger.brand.tagline') }}</p>
                        </div>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-ink-inverse-muted">
                        Jasa pelancaran pipa dan saluran air mampet mekanis memakai mesin rooter RIDGID tanpa bongkar keramik dan tanpa bahan kimia keras untuk seluruh 15 kabupaten/kota Provinsi Lampung.
                    </p>
                    <p class="mt-3 text-xs leading-relaxed text-ink-inverse-muted">
                        Basis: {{ config('siger.contact.address') }}
                    </p>
                    @if ($socialLinks !== [])
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach ($socialLinks as $social)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[38px] items-center border border-border-dark-strong px-3 py-1.5 text-xs font-semibold text-ink-inverse transition-colors hover:bg-moss-elevated rounded-[var(--radius-button)]"
                                >
                                    {{ $social['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="md:col-span-3">
                    <p class="font-display text-sm font-semibold uppercase tracking-wider text-ink-inverse">Layanan &amp; Wilayah</p>
                    <ul class="mt-3 flex flex-col gap-0.5 text-sm text-ink-inverse-muted">
                        <li><a href="{{ route('services.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Semua 6 Layanan</a></li>
                        <li><a href="{{ route('areas.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">15 Kab/Kota Lampung</a></li>
                        <li><a href="{{ route('areas.city', 'bandar-lampung') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Kota Bandar Lampung</a></li>
                        <li><a href="{{ route('areas.city', 'metro') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Kota Metro (Basis)</a></li>
                        <li><a href="{{ route('areas.city', 'lampung-selatan') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Lampung Selatan &amp; Kalianda</a></li>
                        <li><a href="{{ route('documentations.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Dokumentasi Berizin</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4">
                    <p class="font-display text-sm font-semibold uppercase tracking-wider text-ink-inverse">Informasi &amp; Kontak</p>
                    <ul class="mt-3 grid grid-cols-1 gap-0.5 text-sm text-ink-inverse-muted sm:grid-cols-2 sm:gap-x-4">
                        <li class="sm:col-span-2">
                            <a href="{{ $resolvedWaUrl }}" target="_blank" rel="noopener noreferrer" data-wa-cta="footer" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center text-ink-inverse underline underline-offset-4 hover:text-accent-inverse">
                                WhatsApp 24/7: {{ config('siger.contact.phone_display') }}
                                <span class="sr-only"> (buka di tab baru)</span>
                            </a>
                        </li>
                        <li class="sm:col-span-2">
                            <a href="{{ config('siger.contact.tel_href', 'tel:+628137011973') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">
                                Telepon Langsung: {{ config('siger.contact.phone_display') }}
                            </a>
                        </li>
                        <li><a href="{{ route('how-it-works') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Cara Kerja &amp; SOP</a></li>
                        <li><a href="{{ route('diagnostic.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Cek Gejala</a></li>
                        <li><a href="{{ route('warranty') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Garansi 30 Hari</a></li>
                        <li><a href="{{ route('articles.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Artikel &amp; Panduan</a></li>
                        <li><a href="{{ route('about.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Tentang Siger Rooter</a></li>
                        <li><a href="{{ route('contact.index') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Form Kontak &amp; Lokasi</a></li>
                        <li><a href="{{ route('sitemap.html') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Peta Situs</a></li>
                        <li><a href="{{ route('legal.privacy') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('legal.terms') }}" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center hover:text-ink-inverse underline-offset-4 hover:underline">Syarat &amp; Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-border-dark pt-6 text-xs text-ink-inverse-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} {{ config('siger.brand.name') }} &middot; {{ config('siger.contact.maps_caption') }}</p>
                <a href="{{ config('siger.contact.maps_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] sm:min-h-[32px] items-center text-ink-inverse-muted underline underline-offset-4 hover:text-ink-inverse">
                    Lokasi Google Maps Basis Metro Selatan
                    <span class="sr-only"> (buka di tab baru)</span>
                </a>
            </div>
        </div>
    </footer>

    @unless ($hideMobileStickyBar)
        <div
            data-surface="dark"
            data-mobile-sticky-bar
            class="fixed inset-x-0 bottom-0 z-40 border-t border-border-dark bg-moss-deep px-4 pt-2.5 pb-[max(0.75rem,env(safe-area-inset-bottom))] shadow-[var(--shadow-floating)] transition-[transform,opacity] duration-200 motion-reduce:transition-opacity lg:hidden"
            role="region"
            aria-label="Akses cepat konsultasi"
        >
            <div class="mx-auto grid max-w-md grid-cols-2 gap-2.5">
                <x-ui.button
                    variant="dark-primary"
                    :href="$resolvedWaUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-wa-cta="mobile_sticky_bar"
                    data-service-slug="{{ $waServiceSlug ?? '' }}"
                    data-area-slug="{{ $waAreaSlug ?? '' }}"
                    class="w-full px-3"
                >
                    Tanya Estimasi WA
                    <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                </x-ui.button>
                <x-ui.button
                    variant="dark-outline"
                    :href="config('siger.contact.tel_href', 'tel:+628137011973')"
                    class="w-full px-3"
                >
                    Telepon 24/7
                </x-ui.button>
            </div>
        </div>
    @endunless

    {{-- Quick Search Modal (229 Kecamatan Lampung + 6 Layanan) --}}
    <dialog
        id="quick-search-dialog"
        data-areas-endpoint="{{ route('data.areas-index') }}"
        data-services-json='@json($quickSearchServices)'
        data-wa-url="{{ $resolvedWaUrl }}"
        data-phone-display="{{ config('siger.contact.phone_display') }}"
        class="siger-dialog m-auto w-[calc(100%-2rem)] max-w-xl border border-hairline bg-paper p-0 text-ink shadow-[var(--shadow-floating)] backdrop:bg-moss-deep/75 rounded-[var(--radius-card)]"
    >
        <div class="flex items-center justify-between gap-3 border-b border-hairline px-5 py-3.5">
            <label for="quick-search-input" class="font-display text-sm font-bold text-ink">Cari Kecamatan Lampung atau Layanan</label>
            <button
                type="button"
                data-quick-search-close
                aria-label="Tutup pencarian cepat"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-hairline bg-ground px-3 text-xs font-semibold text-ink transition-colors duration-150 hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
            >
                Esc
            </button>
        </div>
        <div class="p-5">
            <input
                id="quick-search-input"
                type="search"
                data-quick-search-input
                placeholder="Ketik kecamatan, kabupaten, atau layanan (misal: Kedaton, Natar, WC)"
                class="siger-input"
            >
            <div data-quick-search-results aria-live="polite" class="mt-4 max-h-80 space-y-2 overflow-y-auto"></div>
            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-hairline pt-3 text-xs text-ink-muted">
                <span>15 Kabupaten/Kota &middot; 229 Kecamatan Lampung</span>
                <a href="{{ route('diagnostic.index') }}" class="inline-flex min-h-[44px] items-center font-semibold text-accent-deep underline underline-offset-4 hover:text-ink">Cek Gejala Saluran &rarr;</a>
            </div>
        </div>
    </dialog>

    {{-- Accessible Lightbox Dialog for Consented Field Photos --}}
    <dialog
        id="siger-lightbox"
        class="siger-dialog m-auto w-[calc(100%-2rem)] max-w-4xl border border-border-dark bg-moss-deep p-0 text-ink-inverse shadow-[var(--shadow-floating)] backdrop:bg-moss-deep/85 rounded-[var(--radius-card)]"
    >
        <div class="flex items-center justify-between gap-4 border-b border-border-dark px-5 py-3.5">
            <p data-lightbox-heading class="font-display text-sm font-bold text-ink-inverse"></p>
            <button
                type="button"
                data-lightbox-close
                aria-label="Tutup pratinjau foto"
                class="inline-flex min-h-[44px] items-center justify-center border border-border-dark-strong px-3.5 text-xs font-semibold text-ink-inverse transition-colors duration-150 hover:bg-moss-elevated rounded-[var(--radius-button)]"
            >
                Tutup (Esc)
            </button>
        </div>
        <div data-lightbox-stage class="bg-moss-deep p-4 flex items-center justify-center"></div>
        <div class="flex items-center justify-between gap-4 border-t border-border-dark px-5 py-3 text-xs text-ink-inverse-muted">
            <p data-lightbox-text></p>
            <div class="flex shrink-0 gap-2">
                <button
                    type="button"
                    data-lightbox-prev
                    aria-label="Foto sebelumnya"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-border-dark-strong px-3 font-semibold text-ink-inverse transition-colors duration-150 hover:bg-moss-elevated rounded-[var(--radius-button)]"
                >&larr;</button>
                <button
                    type="button"
                    data-lightbox-next
                    aria-label="Foto berikutnya"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-border-dark-strong px-3 font-semibold text-ink-inverse transition-colors duration-150 hover:bg-moss-elevated rounded-[var(--radius-button)]"
                >&rarr;</button>
            </div>
        </div>
    </dialog>
</body>

</html>
