@php
    $defaultService = $services->first();
    $defaultCity = $finderCities[0] ?? null;
    $defaultDistrict = $defaultCity['districts'][0] ?? null;
    $defaultAreaLabel = $defaultDistrict && $defaultCity
        ? $defaultDistrict['name'].', '.$defaultCity['short_name']
        : 'Provinsi Lampung';
    $defaultServiceName = $defaultService?->name ?? 'Saluran Air Mampet Umum';
    $defaultQcMessage = "Halo Siger Rooter, saya di {$defaultAreaLabel}. Kendala: {$defaultServiceName}. Mohon info survei gratis dan estimasi all-in.";
    $defaultEtaSummary = $defaultCity
        ? 'Zona '.$defaultCity['zone'].' · Estimasi tiba '.$defaultCity['eta'].(! empty($defaultCity['is_base']) ? ' (basis operasional Metro Selatan)' : '')
        : 'Zona 1 · Estimasi tiba 30-60 menit';
    $defaultQcWaUrl = 'https://wa.me/'.config('siger.contact.whatsapp_number').'?text='.rawurlencode($defaultQcMessage);
    $telHref = config('siger.contact.tel_href', 'tel:+628137011973');
    $phoneDisplay = config('siger.contact.phone_display');
    $heroBgUrl = app(\App\Support\SiteSettingsManager::class)->heroBgUrl();
@endphp

<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    {{-- 1. Full-Viewport Hero (100svh) + Background Image + Siaga 24/7 Dispatch Bar --}}
    <section
        data-hero-sentinel
        class="relative overflow-hidden border-b border-hairline bg-ground pt-7 pb-10 sm:pt-10 sm:pb-12 lg:min-h-[calc(100svh-69px)] lg:flex lg:flex-col lg:justify-center lg:py-10"
    >
        @if ($heroBgUrl)
            <div class="pointer-events-none absolute inset-0 z-0" aria-hidden="true">
                <img
                    src="{{ $heroBgUrl }}"
                    alt=""
                    width="1920"
                    height="1080"
                    fetchpriority="high"
                    decoding="async"
                    class="h-full w-full object-cover object-center opacity-55"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-ground/96 via-ground/88 to-ground/68"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-ground/92 via-transparent to-ground/40"></div>
            </div>
        @endif

        <div class="relative z-10 mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-end gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7 lg:pb-2">
                    <h1 class="siger-welcome font-display text-[32px] font-bold leading-[1.1] tracking-[-0.025em] text-ink sm:text-[42px] lg:text-[46px]" style="--welcome-delay: 0ms">
                        Jasa Pelancaran Pipa &amp; Saluran Mampet Seluruh Lampung.
                    </h1>
                    <p data-speakable="true" class="siger-welcome mt-3.5 max-w-[56ch] text-base leading-[1.68] text-ink-muted" style="--welcome-delay: 90ms">
                        Dua teknisi Siger Rooter siap siaga 24/7 melancarkan pipa mampet tanpa bongkar keramik untuk seluruh 15 kabupaten/kota Provinsi Lampung memakai mesin kabel spiral baja RIDGID. Aman bagi pipa PVC tanpa cairan kimia korosif.
                    </p>

                    <div class="siger-welcome mt-5 flex flex-wrap items-center gap-3" style="--welcome-delay: 170ms">
                        <x-ui.button
                            :href="$waUrl"
                            size="lg"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="hero_primary"
                        >
                            Tanya Estimasi WA
                            <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                        </x-ui.button>
                        <x-ui.button
                            variant="secondary"
                            size="lg"
                            :href="$telHref"
                        >
                            Telepon {{ $phoneDisplay }}
                        </x-ui.button>
                        <a
                            href="{{ route('diagnostic.index') }}"
                            class="inline-flex min-h-[44px] items-center px-1 text-sm font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
                        >
                            Cek gejala &amp; rekomendasi &rarr;
                        </a>
                    </div>

                    <p class="siger-welcome mt-3 text-xs font-medium text-ink-muted" style="--welcome-delay: 220ms">
                        Survei 100% gratis &middot; Estimasi per titik atau borongan disepakati dulu sebelum kerja dimulai.
                    </p>

                    <div class="siger-welcome lg:hidden" style="--welcome-delay: 240ms">
                        <x-technician-popout
                            pose="rooter"
                            priority="high"
                            surface="paper"
                            variant="mobile-strip"
                            badge-label="Siaga 24/7 · 2 Teknisi"
                        >
                            <p class="text-sm font-semibold text-ink">Kabel spiral baja RIDGID &middot; Aman untuk pipa PVC</p>
                        </x-technician-popout>
                    </div>

                    {{-- Ringkasan Transparansi All-In --}}
                    <dl class="siger-welcome mt-6 grid grid-cols-1 gap-3.5 border-t border-hairline pt-5 sm:grid-cols-3" style="--welcome-delay: 260ms">
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Cakupan Lampung</dt>
                            <dd class="mt-1 font-display text-sm font-bold text-ink">15 Kab/Kota &middot; 229 Kecamatan</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Termasuk Estimasi All-In</dt>
                            <dd class="mt-1 font-display text-sm font-bold text-ink">Survei Gratis &middot; 2 Teknisi &middot; Transport</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-ink-muted">Jaminan Pengerjaan</dt>
                            <dd class="mt-1 font-display text-sm font-bold text-ink">Uji Aliran Bersama &middot; Garansi 30 Hari</dd>
                        </div>
                    </dl>
                </div>

                <div class="siger-welcome hidden lg:block lg:col-span-5" style="--welcome-delay: 120ms">
                    <x-technician-popout
                        pose="rooter"
                        priority="high"
                        surface="sand"
                        variant="desktop"
                        badge-label="Mesin RIDGID · 2 Teknisi"
                    >
                        <p class="font-display text-sm font-bold leading-snug text-ink">
                            Kabel spiral baja fleksibel, aman untuk pipa PVC tanpa soda api.
                        </p>
                    </x-technician-popout>
                </div>
            </div>

            {{-- Tier 2: Dispatch Cepat + Live Zona & ETA Lampung --}}
            <div
                class="siger-welcome mt-7 border border-hairline bg-sand/95 p-5 sm:p-6 shadow-[var(--shadow-card)] backdrop-blur-xs rounded-[var(--radius-card)]"
                style="--welcome-delay: 320ms"
                data-quick-consult
                data-wa-number="{{ config('siger.contact.whatsapp_number') }}"
                data-cities-json='@json($finderCities)'
            >
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-ui.badge variant="success" class="gap-1.5">
                            <span class="siger-live-dot" data-live-dot aria-hidden="true"></span>
                            <span>Siaga 24/7</span>
                        </x-ui.badge>
                        <p data-qc-eta aria-live="polite" class="px-1.5 py-0.5 text-xs font-semibold text-ink">
                            {{ $defaultEtaSummary }}
                        </p>
                    </div>
                    <p class="text-xs text-ink-muted">Pilih kabupaten/kota Anda untuk cek estimasi tiba</p>
                </div>

                <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-3">
                        <label for="qc-service" class="block text-xs font-semibold text-ink">
                            01 &middot; Jenis Masalah
                        </label>
                        <select
                            id="qc-service"
                            data-qc-service
                            class="siger-input mt-1.5"
                        >
                            @foreach ($services as $service)
                                <option value="{{ $service->name }}">{{ $service->short_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="qc-city" class="block text-xs font-semibold text-ink">
                            02 &middot; Kabupaten / Kota Lampung
                        </label>
                        <select
                            id="qc-city"
                            data-qc-city
                            class="siger-input mt-1.5"
                        >
                            @foreach ($finderCities as $cityItem)
                                <option value="{{ $cityItem['slug'] }}">{{ $cityItem['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="qc-district" class="block text-xs font-semibold text-ink">
                            03 &middot; Kecamatan
                        </label>
                        <select
                            id="qc-district"
                            data-qc-district
                            class="siger-input mt-1.5"
                        >
                            @foreach ($finderCities[0]['districts'] ?? [] as $districtItem)
                                <option value="{{ $districtItem['name'] }}, {{ $finderCities[0]['short_name'] }}" data-url="{{ $districtItem['url'] }}">
                                    {{ $districtItem['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <x-ui.button
                            variant="moss"
                            :href="$defaultQcWaUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-qc-submit
                            data-wa-cta="quick_consultation_bar"
                            class="w-full"
                        >
                            Kirim Lokasi via WA
                            <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                        </x-ui.button>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-2 border-t border-hairline/90 pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-relaxed text-ink-muted">
                        <span class="font-semibold text-ink">Pratinjau pesan:</span>
                        <span data-qc-preview>&ldquo;{{ $defaultQcMessage }}&rdquo;</span>
                    </p>
                    <a
                        href="{{ $defaultDistrict['url'] ?? route('areas.city', $finderCities[0]['slug'] ?? 'bandar-lampung') }}"
                        data-qc-area-link
                        class="inline-flex min-h-[44px] sm:min-h-0 shrink-0 items-center text-xs font-semibold text-accent-deep underline underline-offset-4 transition-colors hover:text-ink"
                    >
                        Lihat detail layanan {{ $defaultDistrict['name'] ?? 'area' }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Katalog 6 Layanan --}}
    <section class="border-b border-hairline bg-paper py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div data-reveal="up">
                <x-ui.section-header
                    title="Enam Layanan Saluran Mampet & Plumbing"
                    subtitle="Pilih titik saluran yang bermasalah di rumah, kos, ruko, atau dapur usaha Anda untuk melihat ruang lingkup penanganan dan gejala umum."
                    action-label="Buka daftar lengkap layanan →"
                    :action-href="route('services.index')"
                />
            </div>

            <div class="mt-9 grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                @foreach ($services as $service)
                    <x-service-card :service="$service" :index="$loop->iteration" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Asymmetric Editorial: Alur Kerja Lapangan + Komitmen Transparansi --}}
    <section id="cara-kerja" class="overflow-x-clip border-b border-hairline bg-ground py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="lg:col-span-7">
                    <div data-reveal="up">
                        <x-ui.section-header
                            title="Standar Kerja di Lapangan"
                            subtitle="Alur terukur dari laporan WhatsApp sampai aliran air diuji langsung bersama pemilik rumah atau pengelola usaha."
                        />
                    </div>

                    <div class="relative mt-8 pl-6 sm:pl-8" data-sop-progress>
                        <div class="pointer-events-none absolute top-4 bottom-4 left-2 w-px bg-hairline sm:left-3" aria-hidden="true">
                            <div data-sop-track-fill class="siger-sop-track-fill h-full w-full bg-action"></div>
                        </div>
                        <ol class="divide-y divide-hairline border-y border-hairline" data-reveal-group>
                            @foreach ($workflowSteps as $step)
                                <li
                                    class="siger-sop-step grid gap-2.5 py-5 sm:grid-cols-12 sm:gap-4"
                                    data-sop-step
                                    data-sop-active="{{ $loop->first ? 'true' : 'false' }}"
                                >
                                    <div class="sm:col-span-2">
                                        <span class="siger-sop-num inline-flex h-8 w-10 items-center justify-center font-display text-xs font-bold tabular-nums rounded-[var(--radius-tag)]">
                                            {{ $step['number'] }}
                                        </span>
                                    </div>
                                    <div class="sm:col-span-10">
                                        <h3 class="font-display text-base font-bold text-ink">{{ $step['title'] }}</h3>
                                        <p class="mt-1.5 max-w-[58ch] text-sm leading-[1.68] text-ink-muted">{{ $step['description'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <aside data-surface="dark" data-reveal="right" class="border border-border-dark bg-moss p-6 sm:p-8 text-ink-inverse shadow-[var(--shadow-card)] lg:col-span-5 lg:sticky lg:top-24 rounded-[var(--radius-card)]">
                    <x-ui.badge variant="dark">Komitmen Transparansi</x-ui.badge>
                    <h3 class="mt-3 font-display text-2xl font-bold leading-snug text-ink-inverse">
                        Jelas Sebelum Dikerjakan, Diuji Sebelum Selesai
                    </h3>
                    <ul class="mt-5 space-y-3.5 border-t border-border-dark pt-5 text-sm leading-[1.68] text-ink-inverse-muted">
                        @foreach ($commitments as $commitment)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-accent-inverse" aria-hidden="true"></span>
                                <span>{{ $commitment }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 flex flex-col gap-2.5 border-t border-border-dark pt-5">
                        <x-ui.button
                            variant="dark-primary"
                            :href="$waUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="home_commitment_card"
                            class="w-full"
                        >
                            Tanya Estimasi WA
                            <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                        </x-ui.button>
                        <x-ui.button
                            variant="dark-outline"
                            :href="route('how-it-works')"
                            class="w-full"
                        >
                            Lihat Detail SOP &amp; Peralatan
                        </x-ui.button>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 4. Peralatan RIDGID & Perbandingan Metode --}}
    <section class="border-b border-hairline bg-paper py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-14">
            <div>
                <div data-reveal="up">
                    <x-ui.section-header
                        title="Peralatan Mekanis RIDGID yang Digunakan"
                        subtitle="Perlengkapan mekanis nyata yang dibawa teknisi ke lokasi untuk menembus belokan pipa PVC tanpa cairan korosif."
                    />
                </div>

                <div class="mt-8">
                    <x-equipment-grid :equipments="$equipments" />
                </div>
            </div>

            <div>
                <div data-reveal="up">
                    <x-ui.section-header
                        title="Perbandingan Metode Mekanis vs Cara Konvensional"
                        subtitle="Pertimbangan objektif antara pembersihan kabel spiral mekanis dibandingkan penggunaan soda api atau pembongkaran lantai."
                    />
                </div>

                <div class="mt-8" data-reveal="scale">
                    <x-comparison-table :rows="$comparisonRows" />
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Cakupan Seluruh 15 Kabupaten/Kota Provinsi Lampung (Zona 1 Featured + Zona 2/3 Tabs) --}}
    <section class="border-b border-hairline bg-sand-soft py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal="up">
                <div class="lg:col-span-8">
                    <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
                        Melayani Seluruh 15 Kabupaten &amp; Kota di Lampung
                    </h2>
                    <p class="mt-3 max-w-[60ch] text-base leading-[1.68] text-ink-muted">
                        Berangkat dari basis Margodadi, Metro Selatan, Siger Rooter melayani seluruh 229 kecamatan di Provinsi Lampung dengan 3 zona estimasi kedatangan yang jujur.
                    </p>
                </div>
                <div class="lg:col-span-4 lg:text-right">
                    <x-ui.button variant="secondary" :href="route('areas.index')">
                        Cari dari 229 Kecamatan &rarr;
                    </x-ui.button>
                </div>
            </div>

            @php
                $zoneOneCities = $cities->where('zone', 1)->values();
                $zoneTwoCities = $cities->where('zone', 2)->values();
                $zoneThreeCities = $cities->where('zone', 3)->values();
            @endphp

            {{-- Zona 1: 2 Kota Prioritas (selalu tampil penuh) --}}
            @if ($zoneOneCities->isNotEmpty())
                <div class="mt-8">
                    <p class="text-xs font-semibold text-accent-deep" data-reveal="up">Zona 1 · Prioritas Cepat 30-60 Menit</p>
                    <div class="mt-3 grid gap-5 lg:grid-cols-2" data-reveal-group>
                        @foreach ($zoneOneCities as $city)
                            <x-lampung-city-card
                                :city="$city"
                                :district-count="$districtCounts[$city->city_slug] ?? 0"
                                :featured="true"
                                :priority-districts="$priorityDistrictsByCity[$city->city_slug] ?? []"
                            />
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Zona 2 & Zona 3 dalam Tab Kompak (semua 13 kabupaten tetap ada di DOM) --}}
            @if ($zoneTwoCities->isNotEmpty() || $zoneThreeCities->isNotEmpty())
                <div class="mt-8" data-zone-tabs>
                    <div role="tablist" aria-label="Zona layanan kabupaten Provinsi Lampung" class="relative inline-flex max-w-full flex-wrap gap-2" data-zone-tablist>
                        <span data-zone-indicator class="siger-zone-tab-indicator hidden sm:block" aria-hidden="true"></span>
                        <button
                            type="button"
                            role="tab"
                            id="tab-zone-2"
                            aria-controls="panel-zone-2"
                            aria-selected="true"
                            tabindex="0"
                            data-zone-tab="zone-2"
                            class="relative z-10 inline-flex min-h-[44px] items-center border border-moss bg-moss px-4 py-2 text-xs font-semibold text-ink-inverse transition-colors duration-200 rounded-[var(--radius-button)]"
                        >
                            Zona 2 · Same-Day 1-2 Jam ({{ $zoneTwoCities->count() }} Kabupaten)
                        </button>
                        <button
                            type="button"
                            role="tab"
                            id="tab-zone-3"
                            aria-controls="panel-zone-3"
                            aria-selected="false"
                            tabindex="-1"
                            data-zone-tab="zone-3"
                            class="relative z-10 inline-flex min-h-[44px] items-center border border-hairline bg-paper px-4 py-2 text-xs font-semibold text-ink transition-colors duration-200 hover:border-moss rounded-[var(--radius-button)]"
                        >
                            Zona 3 · Penjadwalan via WA ({{ $zoneThreeCities->count() }} Kabupaten)
                        </button>
                    </div>

                    @if ($zoneTwoCities->isNotEmpty())
                        <div
                            role="tabpanel"
                            id="panel-zone-2"
                            aria-labelledby="tab-zone-2"
                            data-zone-panel="zone-2"
                            class="mt-4"
                        >
                            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-6" data-reveal-group>
                                @foreach ($zoneTwoCities as $city)
                                    <x-lampung-city-card
                                        :city="$city"
                                        :district-count="$districtCounts[$city->city_slug] ?? 0"
                                        class="{{ $loop->index < 2 ? 'lg:col-span-3' : 'lg:col-span-2' }}"
                                    />
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($zoneThreeCities->isNotEmpty())
                        <div
                            role="tabpanel"
                            id="panel-zone-3"
                            aria-labelledby="tab-zone-3"
                            data-zone-panel="zone-3"
                            class="mt-4 hidden"
                        >
                            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                @foreach ($zoneThreeCities as $city)
                                    <x-lampung-city-card
                                        :city="$city"
                                        :district-count="$districtCounts[$city->city_slug] ?? 0"
                                        :compact="true"
                                    />
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- 6. Verifikasi Operasional, Dokumentasi Berizin & Ulasan Pelanggan --}}
    @php
        $hasReviews = ($reviewSummary['count'] ?? 0) > 0;
        $bothEmpty = $documentations->isEmpty() && ! $hasReviews;
    @endphp
    <section class="border-b border-hairline bg-ground py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($bothEmpty)
                <div data-reveal="up">
                    <x-ui.section-header
                        title="Verifikasi Lokasi, Privasi & Kebijakan Ulasan Jujur"
                        subtitle="Bukti operasional nyata yang bisa Anda periksa langsung hari ini, tanpa testimoni buatan atau foto tanpa izin."
                        action-label="Buka halaman dokumentasi →"
                        :action-href="route('documentations.index')"
                    />
                </div>

                <div class="siger-card mt-8 grid overflow-hidden lg:grid-cols-12" data-reveal="scale">
                    <div class="p-6 sm:p-8 lg:col-span-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge variant="success">Basis Fisik Terverifikasi</x-ui.badge>
                            <x-ui.badge variant="accent">Kebijakan Ulasan Jujur</x-ui.badge>
                        </div>

                        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-semibold text-ink">Alamat Basis Operasional</dt>
                                <dd class="mt-1.5 text-sm leading-[1.68] text-ink-muted">
                                    {{ config('siger.contact.address') }}. Lokasi dapat diverifikasi langsung di Google Maps.
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold text-ink">Privasi &amp; Dokumentasi Lapangan</dt>
                                <dd class="mt-1.5 text-sm leading-[1.68] text-ink-muted">
                                    Foto pengerjaan hanya tayang atas persetujuan pemilik lokasi tanpa wajah, pelat nomor, maupun alamat lengkap. Contoh penanganan serupa dapat diminta via WhatsApp.
                                </dd>
                            </div>
                            <div class="sm:col-span-2 border-t border-hairline pt-4">
                                <dt class="text-xs font-semibold text-ink">Tanpa Skor Bintang atau Testimoni Palsu</dt>
                                <dd class="mt-1.5 max-w-[64ch] text-sm leading-[1.68] text-ink-muted">
                                    Siger Rooter tidak memasang rating buatan. Setiap ulasan pelanggan nyata di Provinsi Lampung tampil otomatis setelah uji aliran bersama selesai dan diverifikasi tim.
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-col justify-between gap-4 border-t border-hairline bg-sand-soft/55 p-6 sm:p-8 lg:col-span-4 lg:border-t-0 lg:border-l">
                        <div>
                            <p class="font-display text-base font-bold text-ink">Ingin Cek Lokasi atau Minta Contoh Kasus?</p>
                            <p class="mt-2 text-sm leading-[1.68] text-ink-muted">
                                Hubungi operator kami untuk mengecek jadwal teknisi terdekat atau melihat profil Google Maps resmi.
                            </p>
                        </div>
                        <div class="flex flex-col gap-2.5">
                            <x-ui.button
                                :href="$waUrl"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-wa-cta="review_empty_wa"
                                class="w-full"
                            >
                                Tanya Estimasi WA
                                <span class="sr-only"> (buka WhatsApp di tab baru)</span>
                            </x-ui.button>
                            <x-ui.button
                                variant="secondary"
                                :href="config('siger.contact.maps_url')"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full"
                            >
                                Cek Profil Google Maps
                                <span class="sr-only"> (buka di tab baru)</span>
                            </x-ui.button>
                            <a
                                href="{{ route('how-it-works') }}"
                                class="inline-flex min-h-[44px] items-center justify-center text-xs font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
                            >
                                Lihat alur uji aliran &amp; SOP &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="space-y-16">
                    <div>
                        <x-ui.section-header
                            title="Dokumentasi Pekerjaan Nyata Berizin"
                            subtitle="Hanya menampilkan dokumentasi yang telah mendapat persetujuan pemilik lokasi tanpa wajah, pelat nomor, maupun alamat lengkap."
                            action-label="Lihat semua dokumentasi →"
                            :action-href="route('documentations.index')"
                        />

                        @if ($documentations->isNotEmpty())
                            <div class="mt-8 grid gap-6 md:grid-cols-3" data-reveal-group>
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
                                    Dokumentasi pengerjaan nyata akan ditayangkan setelah mendapat persetujuan pemilik lokasi tanpa wajah, pelat nomor, maupun alamat lengkap.
                                </p>
                            </div>
                        @endif
                    </div>

                    <div>
                        <x-ui.section-header title="Rating & Ulasan Pelanggan Lampung" class="mb-8" />
                        <x-review-section :review-summary="$reviewSummary" location-name="Provinsi Lampung" :wa-url="$waUrl" />
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 7. Panduan & Edukasi Pipa Terbaru --}}
    <section class="border-b border-hairline bg-paper py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div data-reveal="up">
                <x-ui.section-header
                    title="Panduan & Edukasi Perawatan Pipa"
                    subtitle="Referensi praktis menangani gejala awal saluran mampet, risiko bahan kimia, dan perawatan dapur usaha."
                    action-label="Jelajahi semua topik →"
                    :action-href="route('articles.index')"
                />
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2" data-reveal-group>
                @foreach ($articles as $article)
                    @php
                        $wordCount = str_word_count(strip_tags((string) $article->content));
                        $readMinutes = max(2, (int) ceil($wordCount / 200));
                    @endphp
                    <article class="siger-card-interactive flex flex-col justify-between p-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                                @if ($article->category)
                                    <span class="font-semibold text-accent-deep">{{ $article->category->name }}</span>
                                    <span>&middot;</span>
                                @endif
                                @if ($article->published_at)
                                    <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->locale('id')->translatedFormat('d M Y') }}</time>
                                    <span>&middot;</span>
                                @endif
                                <span class="tabular-nums">{{ $readMinutes }} mnt baca</span>
                            </div>
                            <h3 class="mt-2 font-display text-lg font-bold leading-snug text-ink">
                                <a href="{{ route('articles.show', $article->slug) }}" class="transition-colors hover:text-accent-deep">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="mt-2 max-w-[58ch] text-sm leading-[1.68] text-ink-muted">{{ $article->excerpt }}</p>
                        </div>
                        <div class="mt-4 border-t border-hairline pt-3">
                            <a
                                href="{{ route('articles.show', $article->slug) }}"
                                class="inline-flex min-h-[44px] items-center text-sm font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
                            >
                                Baca panduan &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. FAQ --}}
    <section class="overflow-x-clip border-b border-hairline bg-ground py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4" data-reveal="left">
                <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
                    Pertanyaan Umum Sebelum Memesan
                </h2>
                <p class="mt-3 max-w-[40ch] text-sm leading-[1.7] text-ink-muted">
                    Jawaban langsung mengenai survei gratis, skema biaya all-in, mesin RIDGID, dan garansi pengecekan 30 hari.
                </p>
            </div>
            <div class="lg:col-span-8" data-reveal="right">
                <x-faq-accordion :faqs="$faqs" />
            </div>
        </div>
    </section>

    {{-- 9. Closing Consultation Band with Pose 2 --}}
    <section class="overflow-x-clip bg-sand py-12 lg:pt-14 lg:pb-0">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-end gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7 lg:pb-14" data-reveal="up">
                    <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
                        Saluran Mampet Butuh Penanganan Hari Ini?
                    </h2>
                    <p class="mt-3 max-w-[54ch] text-base leading-[1.7] text-ink-muted">
                        Sampaikan jenis saluran dan lokasi kecamatan Anda di Provinsi Lampung lewat WhatsApp atau telepon {{ $phoneDisplay }}. Survei 100% gratis, 2 teknisi siap membantu 24/7.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <x-ui.button
                            :href="$waUrl"
                            size="lg"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="closing_band"
                        >
                            Tanya Estimasi WA
                            <span class="sr-only"> (buka WhatsApp di tab baru)</span>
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
                            atau buka Form Kontak &rarr;
                        </a>
                    </div>

                    <div class="lg:hidden">
                        <x-technician-popout
                            pose="survey"
                            priority="lazy"
                            surface="paper"
                            variant="mobile-strip"
                            badge-label="Survei Gratis · 24/7"
                        >
                            <p class="text-sm font-semibold text-ink">Estimasi transparan sebelum pekerjaan dimulai</p>
                        </x-technician-popout>
                    </div>
                </div>

                <div class="hidden lg:block lg:col-span-5" data-reveal="scale">
                    <x-technician-popout
                        pose="survey"
                        priority="lazy"
                        surface="paper"
                        variant="desktop"
                        :flush-bottom="true"
                        badge-label="Survei Gratis · 24/7"
                        caption="All-In 2 Teknisi · Garansi 30 Hari"
                    >
                        <p class="font-display text-sm font-bold leading-snug text-ink">
                            Estimasi transparan sebelum pekerjaan dimulai.
                        </p>
                    </x-technician-popout>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
