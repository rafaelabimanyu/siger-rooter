@props([
    'area',
    'heroImageUrl' => null,
    'locationLabel',
    'shortAreaName',
    'services',
    'equipments',
    'documentations',
    'documentationFallback' => false,
    'reviewSummary',
    'relatedArticles',
    'sopPillars',
    'comparisonRows',
    'faqs',
    'waUrl',
    'childLinks' => null,
    'childHeading' => null,
    'otherCities' => null,
])

@php
    $telHref = config('siger.contact.tel_href', 'tel:+628137011973');
    $phoneDisplay = config('siger.contact.phone_display');
    $defaultAreaService = $services->first();
    $defaultAreaServiceName = $defaultAreaService?->name ?? 'Saluran Air Mampet Umum';
    $defaultAreaServiceSlug = $defaultAreaService?->slug ?? 'jasa-saluran-mampet';
    $defaultAreaMessage = "Halo Siger Rooter, saya di {$locationLabel}. Kendala: {$defaultAreaServiceName}. Mohon info survei gratis dan estimasi all-in.";
    $defaultAreaDispatchWa = 'https://wa.me/'.config('siger.contact.whatsapp_number').'?text='.rawurlencode($defaultAreaMessage);
@endphp

{{-- 1. HERO SECTION LOKAL (Foto Hero Dapat Diganti Per Daerah/Kecamatan di Admin) --}}
<section data-hero-sentinel class="relative overflow-hidden border-b border-hairline {{ $heroImageUrl ? 'bg-moss-deep text-ink-inverse' : 'bg-ground text-ink' }} py-12 lg:py-16" @if ($heroImageUrl) data-surface="dark" @endif>
    @if ($heroImageUrl)
        <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
            <img
                src="{{ $heroImageUrl }}"
                alt="{{ $area->hero_image_alt ?: 'Layanan saluran mampet '.$locationLabel }}"
                width="1600"
                height="900"
                fetchpriority="high"
                decoding="async"
                class="h-full w-full object-cover object-center opacity-30"
            >
            <div class="absolute inset-0 bg-moss-deep/85"></div>
        </div>
    @else
        <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            <x-lampung-landmark-svg
                :city-slug="$area->city_slug"
                class="absolute -right-8 -bottom-4 h-72 w-[480px] text-moss opacity-50 sm:h-80 sm:w-[540px]"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-ground via-ground/92 to-ground/30"></div>
        </div>
    @endif

    <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        {{ $breadcrumb ?? '' }}

        <div class="mt-5 grid gap-8 lg:grid-cols-12 lg:items-end">
            <div class="lg:col-span-8">
                <div class="siger-welcome flex flex-wrap items-center gap-2 text-xs font-semibold {{ $heroImageUrl ? 'text-accent-inverse' : 'text-accent-deep' }}" style="--welcome-delay: 0ms">
                    <span>Zona {{ $area->zone }} &middot; {{ $area->resolvedEta() }}</span>
                    @if ($area->is_base)
                        <x-ui.badge :variant="$heroImageUrl ? 'dark' : 'success'">Basis Operasional</x-ui.badge>
                    @endif
                </div>

                <h1 class="siger-welcome mt-3 font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] sm:text-4xl {{ $heroImageUrl ? 'text-ink-inverse' : 'text-ink' }}" style="--welcome-delay: 70ms">
                    Jasa Pelancaran Pipa &amp; Saluran Mampet {{ $locationLabel }}
                </h1>

                <p data-speakable="true" class="siger-welcome mt-4 max-w-[60ch] text-base leading-[1.7] {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}" style="--welcome-delay: 140ms">
                    {{ $area->intro ?: $area->summary }}
                </p>

                <div class="siger-welcome mt-6 flex flex-wrap items-center gap-3" style="--welcome-delay: 210ms">
                    <x-ui.button
                        :variant="$heroImageUrl ? 'dark-primary' : 'primary'"
                        size="lg"
                        :href="$waUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-wa-cta="area_hero"
                        data-area-slug="{{ $area->city_slug }}"
                    >
                        Tanya Estimasi WA
                        <span class="sr-only"> untuk {{ $shortAreaName }} (buka WhatsApp di tab baru)</span>
                    </x-ui.button>
                    <x-ui.button
                        :variant="$heroImageUrl ? 'dark-outline' : 'secondary'"
                        size="lg"
                        :href="$telHref"
                    >
                        Telepon {{ $phoneDisplay }}
                    </x-ui.button>
                    <a
                        href="{{ route('contact.index') }}"
                        class="inline-flex min-h-[44px] items-center px-1 text-sm font-semibold underline underline-offset-4 transition-colors {{ $heroImageUrl ? 'text-ink-inverse decoration-border-dark-strong hover:text-accent-inverse' : 'text-ink decoration-hairline hover:text-accent-deep hover:decoration-action' }}"
                    >
                        Form Kontak &rarr;
                    </a>
                </div>
                <p class="mt-3 text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">
                    Survei 100% gratis ke {{ $shortAreaName }} &middot; Estimasi all-in disepakati sebelum kerja dimulai.
                </p>
            </div>

            <div class="siger-welcome lg:col-span-4" style="--welcome-delay: 160ms">
                <dl class="grid grid-cols-2 gap-3 border p-5 shadow-[var(--shadow-card)] rounded-[var(--radius-card)] {{ $heroImageUrl ? 'border-border-dark bg-moss/95 text-ink-inverse' : 'border-hairline bg-paper text-ink' }}">
                    <div>
                        <dt class="text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">Estimasi Layanan</dt>
                        <dd class="mt-1 font-display text-sm font-bold">{{ $area->resolvedEta() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">Survei &amp; Teknisi</dt>
                        <dd class="mt-1 font-display text-sm font-bold">Gratis &middot; 2 Teknisi</dd>
                    </div>
                    <div class="border-t pt-3 {{ $heroImageUrl ? 'border-border-dark' : 'border-hairline' }}">
                        <dt class="text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">Peralatan Utama</dt>
                        <dd class="mt-1 font-display text-sm font-bold">Mesin RIDGID</dd>
                    </div>
                    <div class="border-t pt-3 {{ $heroImageUrl ? 'border-border-dark' : 'border-hairline' }}">
                        <dt class="text-xs font-medium {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">Jaminan</dt>
                        <dd class="mt-1 font-display text-sm font-bold">Garansi 30 Hari</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Pemilih Masalah Cepat Khusus Area Ini --}}
        <div
            data-area-quick-dispatch
            data-wa-number="{{ config('siger.contact.whatsapp_number') }}"
            data-area-name="{{ $locationLabel }}"
            style="--welcome-delay: 280ms"
            class="siger-welcome mt-8 border p-4 sm:p-5 shadow-[var(--shadow-card)] rounded-[var(--radius-card)] {{ $heroImageUrl ? 'border-border-dark bg-moss/95 text-ink-inverse' : 'border-hairline bg-sand text-ink' }}"
        >
            <div class="grid gap-3 md:grid-cols-12 md:items-end">
                <div class="md:col-span-8">
                    <label for="aqd-service-{{ $area->slug_key ?? $area->city_slug }}" class="block text-xs font-semibold {{ $heroImageUrl ? 'text-ink-inverse' : 'text-ink' }}">
                        Pilih Jenis Masalah di {{ $shortAreaName }} untuk Kirim WA Cepat
                    </label>
                    <select
                        id="aqd-service-{{ $area->slug_key ?? $area->city_slug }}"
                        data-aqd-service
                        class="siger-input mt-1.5"
                    >
                        @foreach ($services as $service)
                            <option value="{{ $service->name }}" data-service-slug="{{ $service->slug }}">
                                {{ $service->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4">
                    <x-ui.button
                        :variant="$heroImageUrl ? 'dark-primary' : 'moss'"
                        :href="$defaultAreaDispatchWa"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-aqd-submit
                        data-wa-cta="area_quick_dispatch"
                        data-service-slug="{{ $defaultAreaServiceSlug }}"
                        data-area-slug="{{ $area->city_slug }}"
                        class="w-full"
                    >
                        Kirim Lokasi via WA
                        <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                    </x-ui.button>
                </div>
            </div>
            <p class="mt-3 text-xs leading-relaxed {{ $heroImageUrl ? 'text-ink-inverse-muted' : 'text-ink-muted' }}">
                <span class="font-semibold {{ $heroImageUrl ? 'text-ink-inverse' : 'text-ink' }}">Pratinjau pesan:</span>
                <span data-aqd-preview>&ldquo;{{ $defaultAreaMessage }}&rdquo;</span>
            </p>
        </div>
    </div>
</section>

{{-- 2. PROFIL LAYANAN & KARAKTERISTIK SALURAN LOKAL --}}
<section id="profil-layanan" class="overflow-x-clip border-b border-hairline bg-paper py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-7" data-reveal="left">
            <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
                Profil Layanan &amp; Kondisi Saluran di {{ $locationLabel }}
            </h2>
            <p class="mt-3 max-w-[62ch] text-base leading-[1.7] text-ink-muted">
                {{ $area->local_profile ?: $area->intro }}
            </p>

            @if (! empty($area->local_challenges))
                <div class="mt-6 border border-hairline bg-sand-soft p-6 rounded-[var(--radius-card)]">
                    <h3 class="font-display text-base font-bold text-ink">Kendala Saluran yang Sering Ditemui di {{ $shortAreaName }}</h3>
                    <ul class="mt-3.5 space-y-2.5 text-sm leading-[1.68] text-ink-muted">
                        @foreach ($area->local_challenges as $challenge)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-action" aria-hidden="true"></span>
                                <span>{{ $challenge }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <aside class="space-y-5 lg:col-span-5" data-reveal="right">
            <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                <h3 class="font-display text-base font-bold text-ink">Informasi Keberangkatan &amp; Biaya</h3>
                <dl class="mt-4 divide-y divide-hairline text-sm">
                    <div class="py-2.5 flex justify-between gap-4">
                        <dt class="text-ink-muted">Zona Layanan</dt>
                        <dd class="font-semibold text-ink text-right">{{ $area->resolvedZoneLabel() }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-4">
                        <dt class="text-ink-muted">Estimasi Kedatangan</dt>
                        <dd class="font-semibold text-ink text-right">{{ $area->resolvedEta() }}</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-4">
                        <dt class="text-ink-muted">Basis Keberangkatan</dt>
                        <dd class="font-semibold text-ink text-right">Margodadi, Metro Selatan</dd>
                    </div>
                    <div class="py-2.5 flex justify-between gap-4">
                        <dt class="text-ink-muted">Skema Harga</dt>
                        <dd class="font-semibold text-ink text-right">All-In via WA (Per Titik / Borongan)</dd>
                    </div>
                    <div class="pt-2.5 flex justify-between gap-4">
                        <dt class="text-ink-muted">Jam Operasional</dt>
                        <dd class="font-semibold text-ink text-right">Setiap Hari 24/7</dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>
</section>

{{-- 3. 6 LAYANAN BERFOTO --}}
<section id="layanan-area" class="border-b border-hairline bg-ground py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header
            :title="'Layanan Tersedia untuk Wilayah '.$locationLabel"
            subtitle="Pilih jenis masalah saluran yang sedang dialami untuk langsung konsultasi estimasi all-in bersama operator kami."
        />

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
            @foreach ($services as $service)
                <x-service-card :service="$service" :area-name="$shortAreaName" :area-slug="$area->city_slug" :index="$loop->iteration" />
            @endforeach
        </div>
    </div>
</section>

{{-- 4. PERALATAN YANG DIGUNAKAN --}}
<section id="peralatan-area" class="border-b border-hairline bg-paper py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header
            :title="'Peralatan yang Digunakan Tim di '.$shortAreaName"
            :subtitle="'Seluruh penanganan saluran di '.$locationLabel.' menggunakan peralatan mekanis RIDGID terkonfirmasi agar lantai tetap utuh dan pipa PVC tidak rusak.'"
        />

        <div class="mt-8">
            <x-equipment-grid :equipments="$equipments" />
        </div>
    </div>
</section>

{{-- 5. STANDAR OPERASIONAL (SOP) --}}
<section id="sop-area" class="border-b border-hairline bg-sand-soft py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header
            :title="'Standar Operasional (SOP) Pengerjaan di '.$shortAreaName"
            subtitle="Lima standar wajib yang dijalankan setiap tim Siger Rooter dari kedatangan hingga penyerahan pekerjaan."
        />

        <ol class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
            @foreach ($sopPillars as $pillar)
                <li class="siger-card p-6">
                    <span class="font-display text-sm font-bold tabular-nums text-accent-deep">{{ $pillar['number'] }}</span>
                    <h3 class="mt-2 font-display text-base font-bold text-ink">{{ $pillar['title'] }}</h3>
                    <p class="mt-2 text-sm leading-[1.68] text-ink-muted">{{ $pillar['description'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 6. DOKUMENTASI PEKERJAAN NYATA BERIZIN --}}
<section id="dokumentasi-area" class="border-b border-hairline bg-ground py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header
            title="Dokumentasi Pekerjaan Berizin"
            :subtitle="$documentationFallback
                ? 'Menampilkan arsip pekerjaan nyata berizin dari wilayah Lampung sekitarnya sementara dokumentasi khusus '.$shortAreaName.' sedang diperbarui.'
                : 'Arsip pengerjaan nyata yang telah mendapat persetujuan pemilik lokasi tanpa menampilkan wajah atau alamat rumah.'"
            action-label="Buka galeri dokumentasi →"
            :action-href="route('documentations.index', ['area' => $area->city_slug])"
        />

        @if ($documentations->isNotEmpty())
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($documentations as $doc)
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
                        <div class="p-5">
                            <x-ui.badge variant="success">Dokumentasi berizin</x-ui.badge>
                            <h3 class="mt-2 font-display text-base font-bold text-ink">{{ $doc->title }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">{{ $doc->caption }}</p>
                            <p class="mt-3 text-xs font-medium text-ink-muted">{{ $doc->district_label }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="siger-card mt-8 p-6">
                <p class="max-w-[65ch] text-sm leading-relaxed text-ink-muted">
                    Foto pekerjaan berizin untuk wilayah {{ $locationLabel }} ditayangkan setelah mendapat persetujuan pemilik lokasi tanpa wajah maupun alamat rumah. Anda dapat meminta contoh dokumentasi penanganan serupa melalui WhatsApp operator kami.
                </p>
            </div>
        @endif
    </div>
</section>

{{-- 7. RATING & ULASAN PELANGGAN NYATA --}}
<section id="rating-ulasan" class="border-b border-hairline bg-paper py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header :title="'Rating & Ulasan Pelanggan '.$shortAreaName" class="mb-8" />

        <x-review-section :review-summary="$reviewSummary" :location-name="$locationLabel" :wa-url="$waUrl" />
    </div>
</section>

{{-- 8. PERBANDINGAN DENGAN ROOTER / METODE LAINNYA --}}
<section id="perbandingan-metode" class="border-b border-hairline bg-ground py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <x-ui.section-header
            title="Perbandingan Siger Rooter vs Cara Lainnya"
            subtitle="Ringkasan objektif keunggulan penanganan mekanis RIDGID dibandingkan penggunaan bahan kimia korosif, bongkar lantai, atau layanan tanpa standar garansi."
        />

        <div class="mt-8" data-reveal="scale">
            <x-comparison-table :rows="$comparisonRows" />
        </div>
    </div>
</section>

{{-- 9. FAQ LOKAL --}}
<section id="faq-area" class="overflow-x-clip border-b border-hairline bg-paper py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-4" data-reveal="left">
            <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
                Pertanyaan Umum Area {{ $shortAreaName }}
            </h2>
            <p class="mt-3 text-sm leading-[1.7] text-ink-muted">
                Detail estimasi kedatangan, survei gratis, keamanan pipa, dan garansi pengecekan 30 hari untuk wilayah {{ $locationLabel }}.
            </p>
        </div>
        <div class="lg:col-span-8" data-reveal="right">
            <x-faq-accordion :faqs="$faqs" />
        </div>
    </div>
</section>

{{-- 10. ARTIKEL PANDUAN TERKAIT & JARINGAN WILAYAH LAMPUNG --}}
<section class="border-b border-hairline bg-sand-soft py-14 lg:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-12">
        @if ($childLinks !== null && $childLinks->isNotEmpty())
            <div>
                <h2 class="font-display text-xl font-bold text-ink">{{ $childHeading }}</h2>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($childLinks as $item)
                        <a
                            href="{{ route('areas.district', ['city' => $item->city_slug, 'district' => $item->district_slug]) }}"
                            class="inline-flex min-h-[44px] sm:min-h-[38px] items-center border border-hairline bg-paper px-3.5 py-1.5 text-xs font-medium text-ink transition-colors hover:border-moss hover:bg-ground rounded-[var(--radius-button)]"
                        >
                            {{ $item->district_name }}@if ($item->is_base) <span class="ml-1.5 font-semibold text-accent-deep">(Basis)</span>@endif
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($relatedArticles->isNotEmpty())
            <div>
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 class="font-display text-xl font-bold text-ink">Panduan Perawatan Pipa Terkait</h2>
                    <a href="{{ route('articles.index') }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-ink underline underline-offset-4 hover:text-accent-deep">Semua artikel &rarr;</a>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-3" data-reveal-group>
                    @foreach ($relatedArticles as $article)
                        <article class="siger-card-interactive p-5">
                            @if ($article->category)
                                <p class="text-xs font-semibold text-accent-deep">{{ $article->category->name }}</p>
                            @endif
                            <h3 class="mt-1.5 font-display text-base font-bold leading-snug text-ink">
                                <a href="{{ route('articles.show', $article->slug) }}" class="transition-colors hover:text-accent-deep">{{ $article->title }}</a>
                            </h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $article->excerpt }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($otherCities !== null && $otherCities->isNotEmpty())
            <div class="border-t border-hairline pt-8">
                <h2 class="font-display text-base font-bold text-ink">Cakupan Kabupaten &amp; Kota Lampung Lainnya</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($otherCities as $otherCity)
                        <a
                            href="{{ route('areas.city', $otherCity->city_slug) }}"
                            class="inline-flex min-h-[44px] sm:min-h-[38px] items-center border border-hairline bg-paper px-3.5 py-1.5 text-xs font-medium text-ink-muted transition-colors hover:border-moss hover:text-ink rounded-[var(--radius-button)]"
                        >
                            {{ $otherCity->city_name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

{{-- 11. CLOSING CTA --}}
<section data-surface="dark" class="bg-moss py-12 text-ink-inverse">
    <div class="mx-auto flex max-w-6xl flex-col gap-5 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8" data-reveal="up">
        <div>
            <h2 class="font-display text-2xl font-bold text-ink-inverse">
                Butuh Teknisi Saluran Mampet di {{ $locationLabel }}?
            </h2>
            <p class="mt-2 max-w-[58ch] text-sm leading-relaxed text-ink-inverse-muted">
                Hubungi WhatsApp {{ config('siger.contact.phone_display') }} (24/7). Survei lokasi gratis, estimasi all-in 2 teknisi, garansi pengecekan 30 hari.
            </p>
        </div>
        <x-ui.button
            variant="dark-primary"
            size="lg"
            :href="$waUrl"
            target="_blank"
            rel="noopener noreferrer"
            data-wa-cta="area_closing_cta"
            data-area-slug="{{ $area->city_slug }}"
            class="shrink-0"
        >
            Chat WhatsApp Sekarang
        </x-ui.button>
    </div>
</section>
