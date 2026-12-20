@php
    $telHref = config('siger.contact.tel_href', 'tel:+628137011973');
    $phoneDisplay = config('siger.contact.phone_display');
    $imageUrl = $service->imageUrl();
@endphp

<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl" :wa-service-slug="$service->slug">
    <section data-hero-sentinel class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('services.index') }}" class="underline underline-offset-4 hover:text-ink">Layanan</a>
                <span class="mx-2">/</span>
                <span class="text-ink">{{ $service->name }}</span>
            </nav>

            <div class="mt-5 grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <h1 class="siger-welcome font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                        Jasa Pelancaran {{ $service->name }} Lampung
                    </h1>
                    <p data-speakable="true" class="siger-welcome mt-4 max-w-[58ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                        {{ $service->summary }}
                    </p>
                    <div class="siger-welcome mt-6 flex flex-wrap items-center gap-3" style="--welcome-delay: 170ms">
                        <x-ui.button
                            :href="$waUrl"
                            size="lg"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="service_detail_hero"
                            data-service-slug="{{ $service->slug }}"
                        >
                            Tanya Estimasi WA
                            <span class="sr-only"> untuk {{ $service->short_name }} (buka WhatsApp di tab baru)</span>
                        </x-ui.button>
                        <x-ui.button
                            variant="secondary"
                            size="lg"
                            :href="$telHref"
                        >
                            Telepon {{ $phoneDisplay }}
                        </x-ui.button>
                        <a
                            href="{{ route('contact.index') }}"
                            class="inline-flex min-h-[44px] items-center px-1 text-sm font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
                        >
                            Form Kontak &rarr;
                        </a>
                    </div>
                    <p class="mt-3 text-xs font-medium text-ink-muted">
                        Survei 100% gratis &middot; Estimasi per titik atau borongan disepakati dulu sebelum kerja.
                    </p>
                </div>

                <div class="siger-welcome lg:col-span-5" style="--welcome-delay: 140ms">
                    <div class="siger-card overflow-hidden">
                        @if ($imageUrl !== null)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $service->image_alt ?: $service->name }}"
                                width="640"
                                height="400"
                                fetchpriority="high"
                                decoding="async"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        @else
                            <div class="p-6">
                                <div class="flex items-center gap-3.5 border-b border-hairline pb-4">
                                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center border border-hairline bg-sand-soft text-moss rounded-[var(--radius-button)]" aria-hidden="true">
                                        <svg class="h-7 w-9" viewBox="0 0 120 84" fill="none" stroke="currentColor" stroke-width="2.2">
                                            @switch($service->slug)
                                                @case('jasa-wc-mampet')
                                                    <rect x="26" y="14" width="22" height="34" rx="2" stroke-opacity="0.7" />
                                                    <path d="M48 38h36a6 6 0 0 1 6 6v4a20 20 0 0 1-20 20H54a6 6 0 0 1-6-6V38Z" />
                                                    <path d="M22 68h76" stroke="var(--color-action)" stroke-dasharray="3 3" />
                                                    @break
                                                @case('jasa-kitchen-sink-mampet')
                                                    <rect x="22" y="20" width="76" height="22" rx="2" />
                                                    <path d="M56 42v14a8 8 0 0 0 16 0v-6h18" />
                                                    <path d="M36 12v8m10-6v6" stroke="var(--color-action)" />
                                                    @break
                                                @case('jasa-floor-drain-mampet')
                                                    <circle cx="60" cy="40" r="24" />
                                                    <circle cx="60" cy="40" r="14" stroke-dasharray="3 3" />
                                                    <path d="M52 40h16M60 32v16" stroke="var(--color-action)" />
                                                    @break
                                                @case('jasa-grease-trap')
                                                    <rect x="20" y="22" width="80" height="42" rx="2" />
                                                    <path d="M46 22v24M74 40v24" />
                                                    <path d="M20 34h80" stroke="var(--color-action)" stroke-dasharray="4 3" />
                                                    @break
                                                @case('jasa-instalasi-plumbing')
                                                    <path d="M20 28h36v28h44" />
                                                    <circle cx="56" cy="28" r="5" fill="var(--color-paper)" stroke="var(--color-action)" />
                                                    <circle cx="56" cy="56" r="5" fill="var(--color-paper)" stroke="var(--color-action)" />
                                                    @break
                                                @default
                                                    <path d="M18 32h32a10 10 0 0 1 10 10v0a10 10 0 0 0 10 10h32" />
                                                    <path d="M18 46h28a10 10 0 0 1 10 10v4" stroke-opacity="0.55" />
                                                    <path d="M34 32c6-4 12 4 18 0s12 4 18 0" stroke="var(--color-action)" />
                                            @endswitch
                                        </svg>
                                    </span>
                                    <div>
                                        <x-ui.badge variant="accent">Standar Mekanis RIDGID</x-ui.badge>
                                        <p class="mt-1 font-display text-sm font-bold text-ink">Tanpa Bongkar &middot; Tanpa Soda Api</p>
                                    </div>
                                </div>

                                <dl class="mt-4 space-y-3 text-xs">
                                    <div>
                                        <dt class="font-medium text-ink-muted">Cocok untuk</dt>
                                        <dd class="mt-0.5 text-sm font-medium text-ink">{{ $service->ideal_for }}</dd>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3 border-t border-hairline pt-3">
                                        <div>
                                            <dt class="font-medium text-ink-muted">Survei &amp; Tim</dt>
                                            <dd class="mt-0.5 font-display text-sm font-bold text-ink">Gratis &middot; 2 Teknisi</dd>
                                        </div>
                                        <div>
                                            <dt class="font-medium text-ink-muted">Jaminan</dt>
                                            <dd class="mt-0.5 font-display text-sm font-bold text-ink">Garansi 30 Hari</dd>
                                        </div>
                                    </div>
                                </dl>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-hairline bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12 lg:items-start">
            <div class="space-y-10 lg:col-span-8">
                <div>
                    <h2 class="font-display text-2xl font-bold text-ink">Gejala Umum yang Ditangani</h2>
                    <ul class="mt-4 space-y-3 border-t border-hairline pt-4">
                        @foreach ($service->symptoms ?? [] as $symptom)
                            <li class="flex items-start gap-3 max-w-[65ch] text-base leading-[1.68] text-ink-muted">
                                <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-action" aria-hidden="true"></span>
                                <span>{{ $symptom }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="border border-hairline bg-sand-soft p-6 sm:p-7 rounded-[var(--radius-card)]">
                    <h2 class="font-display text-xl font-bold text-ink">Proses Kerja &amp; Jaminan All-In</h2>
                    <p class="mt-3 max-w-[65ch] text-base leading-[1.7] text-ink-muted">{{ $service->process_summary }}</p>
                    <dl class="mt-5 grid gap-4 border-t border-hairline pt-5 sm:grid-cols-3 text-sm">
                        <div>
                            <dt class="text-xs text-ink-muted">Cocok Untuk</dt>
                            <dd class="mt-1 font-semibold text-ink">{{ $service->ideal_for }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-muted">Skema Harga</dt>
                            <dd class="mt-1 font-semibold text-ink">Survei gratis &middot; All-In 2 teknisi &amp; transport</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-muted">Garansi</dt>
                            <dd class="mt-1 font-semibold text-ink">Uji aliran bersama + 30 hari</dd>
                        </div>
                    </dl>
                </div>

                @if ($relatedDocumentations->isNotEmpty())
                    <div>
                        <h2 class="font-display text-xl font-bold text-ink">Dokumentasi Berizin Terkait</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-3">
                            @foreach ($relatedDocumentations as $doc)
                                <article class="siger-card-interactive overflow-hidden">
                                    <button
                                        type="button"
                                        data-lightbox-trigger
                                        data-lightbox-src="{{ asset('storage/'.ltrim($doc->media_path, '/')) }}"
                                        data-lightbox-title="{{ $doc->title }}"
                                        data-lightbox-caption="{{ $doc->district_label }} · {{ $doc->caption }}"
                                        class="block w-full overflow-hidden border-b border-hairline text-left"
                                        aria-label="Perbesar foto {{ $doc->title }}"
                                    >
                                        <img
                                            src="{{ asset('storage/'.ltrim($doc->media_path, '/')) }}"
                                            alt="{{ $doc->title }}"
                                            width="{{ $doc->media_width }}"
                                            height="{{ $doc->media_height }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="aspect-[16/10] w-full object-cover transition-transform duration-300 hover:scale-[1.03]"
                                        >
                                    </button>
                                    <div class="p-4">
                                        <p class="text-xs font-semibold text-ink">{{ $doc->title }}</p>
                                        <p class="mt-1 text-xs text-ink-muted">{{ $doc->district_label }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($relatedArticles->isNotEmpty())
                    <div>
                        <h2 class="font-display text-xl font-bold text-ink">Panduan Terkait {{ $service->short_name }}</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($relatedArticles as $article)
                                <article class="siger-card-interactive p-5">
                                    <h3 class="font-display text-base font-bold leading-snug text-ink">
                                        <a href="{{ route('articles.show', $article->slug) }}" class="transition-colors hover:text-accent-deep">{{ $article->title }}</a>
                                    </h3>
                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $article->excerpt }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h2 class="font-display text-2xl font-bold text-ink">Pertanyaan Umum</h2>
                    <div class="mt-4">
                        <x-faq-accordion :faqs="$faqs" />
                    </div>
                </div>
            </div>

            <aside class="space-y-6 lg:col-span-4 lg:sticky lg:top-24">
                <div data-surface="dark" class="border border-border-dark bg-moss p-6 text-ink-inverse shadow-[var(--shadow-card)] rounded-[var(--radius-card)]">
                    <x-ui.badge variant="dark">Respon 24/7 Lampung</x-ui.badge>
                    <h2 class="mt-3 font-display text-xl font-bold text-ink-inverse">Butuh Survei Gratis?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-inverse-muted">
                        Kirim keluhan {{ strtolower($service->short_name) }} dan lokasi kecamatan Anda lewat WhatsApp {{ config('siger.contact.phone_display') }}.
                    </p>
                    <x-ui.button
                        variant="dark-primary"
                        :href="$waUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-wa-cta="service_sidebar"
                        data-service-slug="{{ $service->slug }}"
                        class="mt-5 w-full"
                    >
                        Chat WhatsApp 24/7
                    </x-ui.button>
                </div>

                <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                    <h2 class="font-display text-base font-bold text-ink">Cakupan 15 Kab/Kota Lampung</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($cities as $city)
                            <a
                                href="{{ route('areas.city', $city->city_slug) }}"
                                class="inline-flex min-h-[44px] sm:min-h-[34px] items-center border border-hairline bg-paper px-3 py-1.5 sm:py-1 text-xs font-medium text-ink-muted transition-colors hover:border-moss hover:text-ink rounded-[var(--radius-tag)]"
                            >
                                {{ str_replace(['Kabupaten ', 'Kota '], '', $city->city_name) }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if ($relatedServices->isNotEmpty())
                    <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                        <h2 class="font-display text-base font-bold text-ink">Layanan Terkait Lainnya</h2>
                        <ul class="mt-3 divide-y divide-hairline text-sm">
                            @foreach ($relatedServices as $related)
                                <li class="py-1">
                                    <a href="{{ route('services.show', $related->slug) }}" class="inline-flex min-h-[44px] items-center font-semibold text-ink transition-colors hover:text-accent-deep">
                                        {{ $related->name }} &rarr;
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.public>
