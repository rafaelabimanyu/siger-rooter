@props([
    'title' => 'Panel Operasional',
])

@php
    $moduleGroups = [
        [
            'heading' => 'Operasional',
            'items' => [
                [
                    'label' => '00 Dashboard',
                    'route' => 'admin.dashboard',
                    'pattern' => 'admin.dashboard',
                ],
                [
                    'label' => '01 Lead Tracker',
                    'route' => 'admin.leads.index',
                    'pattern' => 'admin.leads.*',
                ],
            ],
        ],
        [
            'heading' => 'Konten & Layanan',
            'items' => [
                [
                    'label' => '02 Area Lampung',
                    'route' => 'admin.areas.index',
                    'pattern' => 'admin.areas.*',
                ],
                [
                    'label' => '03 Layanan & Foto',
                    'route' => 'admin.services.index',
                    'pattern' => 'admin.services.*',
                ],
                [
                    'label' => '04 Peralatan RIDGID',
                    'route' => 'admin.equipments.index',
                    'pattern' => 'admin.equipments.*',
                ],
                [
                    'label' => '05 Artikel (TinyMCE)',
                    'route' => 'admin.articles.index',
                    'pattern' => 'admin.articles.*',
                ],
                [
                    'label' => '06 Topik & Subtopik',
                    'route' => 'admin.article-categories.index',
                    'pattern' => 'admin.article-categories.*',
                ],
                [
                    'label' => '07 Dokumentasi Berizin',
                    'route' => 'admin.documentations.index',
                    'pattern' => 'admin.documentations.*',
                ],
                [
                    'label' => '08 Rating & Ulasan',
                    'route' => 'admin.reviews.index',
                    'pattern' => 'admin.reviews.*',
                ],
            ],
        ],
        [
            'heading' => 'Sistem',
            'items' => [
                [
                    'label' => '09 Akun Operator',
                    'route' => 'admin.account.edit',
                    'pattern' => 'admin.account.*',
                ],
                [
                    'label' => '10 Pengaturan Situs',
                    'route' => 'admin.settings.edit',
                    'pattern' => 'admin.settings.*',
                ],
            ],
        ],
    ];
    $brandLogoUrl = app(\App\Support\SiteSettingsManager::class)->logoUrl();
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | {{ config('siger.brand.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-ground text-ink antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[272px_1fr]">
        <header data-surface="dark" class="flex items-center justify-between border-b border-border-dark bg-moss-deep px-4 py-3 text-ink-inverse lg:hidden">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-[44px] items-center gap-2.5 text-ink-inverse no-underline">
                <span class="inline-flex h-8 w-8 items-center justify-center border border-border-dark-strong bg-moss text-xs font-semibold rounded-[var(--radius-button)]" aria-hidden="true">
                    <span class="mr-0.5 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                </span>
                <span class="font-display text-sm font-bold">Panel Operasional</span>
            </a>

            <button
                type="button"
                data-drawer-open="admin-drawer"
                aria-expanded="false"
                aria-controls="admin-drawer"
                aria-label="Buka menu panel admin"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-2 border border-border-dark-strong px-3.5 py-2 text-sm font-semibold text-ink-inverse transition-colors hover:bg-moss-elevated rounded-[var(--radius-button)]"
            >
                <span>Menu</span>
            </button>
        </header>

        <div
            id="admin-drawer"
            data-surface="dark"
            class="fixed inset-0 z-50 hidden bg-moss-deep/80 lg:hidden"
            role="dialog"
            aria-modal="true"
            aria-labelledby="admin-drawer-title"
        >
            <div class="flex h-full w-full max-w-xs flex-col justify-between border-r border-border-dark bg-moss-deep p-5 text-ink-inverse shadow-[var(--shadow-floating)] overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between border-b border-border-dark pb-4">
                        <span id="admin-drawer-title" class="font-display text-base font-bold">Modul Admin</span>
                        <button
                            type="button"
                            data-drawer-close="admin-drawer"
                            aria-label="Tutup menu panel admin"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center border border-border-dark-strong text-ink-inverse transition-colors hover:bg-moss-elevated rounded-[var(--radius-button)]"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M5 5l10 10M15 5L5 15"/>
                            </svg>
                        </button>
                    </div>

                    <nav class="mt-4 space-y-5" aria-label="Navigasi Modul Admin Mobile">
                        @foreach ($moduleGroups as $group)
                            <div>
                                <p class="px-2 text-xs font-semibold text-ink-inverse-muted">{{ $group['heading'] }}</p>
                                <div class="mt-1.5 space-y-1">
                                    @foreach ($group['items'] as $module)
                                        @php
                                            $active = request()->routeIs($module['pattern']);
                                        @endphp
                                        <a
                                            href="{{ route($module['route']) }}"
                                            @if ($active) aria-current="page" @endif
                                            class="flex min-h-[44px] items-center gap-2.5 border px-3 py-2 text-sm transition-colors rounded-[var(--radius-button)] {{ $active ? 'border-border-dark-strong bg-moss-elevated font-semibold text-ink-inverse' : 'border-transparent text-ink-inverse-muted hover:bg-moss-elevated/60 hover:text-ink-inverse' }}"
                                        >
                                            <span class="inline-block h-2 w-2 rounded-full {{ $active ? 'bg-terracotta' : 'bg-transparent' }}" aria-hidden="true"></span>
                                            <span>{{ $module['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </nav>
                </div>

                <div class="mt-6 border-t border-border-dark pt-4 space-y-2.5">
                    <form method="POST" action="{{ route('admin.seo.refresh-cache') }}">
                        @csrf
                        <x-ui.button type="submit" variant="dark-outline" size="sm" class="w-full">
                            Refresh Cache SEO/AI
                        </x-ui.button>
                    </form>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button type="submit" variant="dark-outline" size="sm" class="w-full">
                            Keluar
                        </x-ui.button>
                    </form>
                </div>
            </div>
        </div>

        <aside data-surface="dark" class="hidden lg:flex lg:flex-col lg:justify-between border-r border-border-dark bg-moss-deep px-5 py-6 text-ink-inverse">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 pb-5 border-b border-border-dark text-ink-inverse no-underline">
                    @if ($brandLogoUrl)
                        <img src="{{ $brandLogoUrl }}" width="36" height="36" alt="{{ config('siger.brand.name') }}" class="h-9 w-9 shrink-0 bg-paper/95 p-0.5 object-contain rounded-[var(--radius-button)]">
                    @else
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center border border-border-dark-strong bg-moss text-xs font-semibold tracking-wider text-ink-inverse rounded-[var(--radius-button)]" aria-hidden="true">
                            <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                        </span>
                    @endif
                    <div>
                        <p class="font-display text-base font-bold leading-tight text-ink-inverse">{{ config('siger.brand.name') }}</p>
                        <p class="text-xs text-ink-inverse-muted">CMS &amp; Operasional</p>
                    </div>
                </a>

                <nav class="mt-5 space-y-5" aria-label="Navigasi Panel Operasional">
                    @foreach ($moduleGroups as $group)
                        <div>
                            <p class="px-2 text-xs font-semibold text-ink-inverse-muted">{{ $group['heading'] }}</p>
                            <div class="mt-1.5 space-y-1">
                                @foreach ($group['items'] as $module)
                                    @php
                                        $active = request()->routeIs($module['pattern']);
                                    @endphp
                                    <a
                                        href="{{ route($module['route']) }}"
                                        @if ($active) aria-current="page" @endif
                                        class="flex min-h-[44px] items-center gap-2.5 border px-3 py-2 text-sm transition-colors rounded-[var(--radius-button)] {{ $active ? 'border-border-dark-strong bg-moss-elevated font-semibold text-ink-inverse' : 'border-transparent text-ink-inverse-muted hover:bg-moss-elevated/60 hover:text-ink-inverse' }}"
                                    >
                                        <span class="inline-block h-2 w-2 rounded-full {{ $active ? 'bg-terracotta' : 'bg-transparent' }}" aria-hidden="true"></span>
                                        <span>{{ $module['label'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </nav>

                <div class="mt-6 border-t border-border-dark pt-4 space-y-2">
                    <p class="px-2 text-xs font-semibold text-ink-inverse-muted">SEO &amp; AI Crawl</p>
                    <form method="POST" action="{{ route('admin.seo.refresh-cache') }}">
                        @csrf
                        <x-ui.button type="submit" variant="dark-outline" size="sm" class="w-full">
                            Refresh Cache SEO/AI
                        </x-ui.button>
                    </form>
                    <form method="POST" action="{{ route('admin.seo.ping-indexnow') }}">
                        @csrf
                        <x-ui.button type="submit" variant="dark-outline" size="sm" class="w-full text-ink-inverse-muted hover:text-ink-inverse">
                            Ping IndexNow (Bing/AI)
                        </x-ui.button>
                    </form>
                </div>
            </div>

            <div class="mt-6 border-t border-border-dark pt-4 space-y-3">
                <div>
                    <p class="text-xs text-ink-inverse-muted">Operator aktif</p>
                    <p class="text-sm font-semibold text-ink-inverse">{{ auth()->user()->name }}</p>
                </div>

                <div class="flex flex-col gap-2">
                    <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center text-sm text-ink-inverse-muted underline underline-offset-4 transition-colors hover:text-ink-inverse">
                        Buka situs publik
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-ui.button type="submit" variant="dark-outline" class="w-full">
                            Keluar
                        </x-ui.button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="px-4 py-6 sm:px-8 lg:px-10 lg:py-8">
            <div class="mx-auto max-w-6xl">
                @if (session('status'))
                    <div class="mb-6 border border-status-success-border bg-status-success-bg px-4 py-3 text-sm font-medium text-status-success-text rounded-[var(--radius-card)]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-6 border border-status-warning-border bg-status-warning-bg px-4 py-3 text-sm font-medium text-status-warning-text rounded-[var(--radius-card)]" role="status">
                        {{ session('warning') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 border border-status-danger-border bg-status-danger-bg px-4 py-3 text-sm font-medium text-status-danger-text rounded-[var(--radius-card)]" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 border border-status-danger-border bg-status-danger-bg px-4 py-3.5 text-sm text-status-danger-text rounded-[var(--radius-card)]" role="alert">
                        <p class="font-semibold">Periksa kembali isian formulir berikut:</p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    <dialog id="confirm-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md border border-hairline bg-paper p-6 text-ink shadow-[var(--shadow-floating)] backdrop:bg-moss-deep/70 rounded-[var(--radius-card)]">
        <h2 class="font-display text-lg font-bold text-ink">Konfirmasi Tindakan</h2>
        <p id="confirm-dialog-message" class="mt-2 text-sm leading-relaxed text-ink-muted">
            Apakah Anda yakin ingin melanjutkan tindakan ini?
        </p>
        <div class="mt-6 flex justify-end gap-3">
            <x-ui.button variant="secondary" id="confirm-dialog-cancel">
                Batal
            </x-ui.button>
            <x-ui.button variant="danger" id="confirm-dialog-accept">
                Ya, Lanjutkan
            </x-ui.button>
        </div>
    </dialog>

    @stack('scripts')
</body>

</html>
