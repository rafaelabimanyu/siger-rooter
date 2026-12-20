<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Dokumentasi</span>
            </nav>

            <div class="mt-4 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="siger-welcome font-display text-[28px] font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-[38px]" style="--welcome-delay: 0ms">
                        Dokumentasi Pekerjaan Berizin
                    </h1>
                    <p class="siger-welcome mt-3 max-w-[60ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                        Setiap foto lapangan di halaman ini telah mendapat persetujuan pelanggan dan disaring agar bebas dari wajah, pelat nomor kendaraan, serta alamat rumah lengkap.
                    </p>
                </div>
                <x-status-badge variant="verified" label="Dokumentasi nyata berizin" />
            </div>

            <form method="GET" action="{{ route('documentations.index') }}" class="siger-welcome siger-card mt-8 flex flex-col gap-4 p-4 sm:flex-row sm:items-end sm:justify-between" style="--welcome-delay: 160ms">
                <div class="flex flex-1 flex-col gap-4 sm:flex-row">
                    <div class="flex-1">
                        <label for="doc-area-filter" class="block text-xs font-semibold text-ink">
                            Wilayah Lampung
                        </label>
                        <select id="doc-area-filter" name="area" class="siger-input mt-1.5">
                            <option value="">Seluruh Lampung (15 Kab/Kota)</option>
                            @foreach ($cities as $citySlug => $city)
                                <option value="{{ $citySlug }}" @selected($selectedArea === $citySlug)>
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-1">
                        <label for="doc-service-filter" class="block text-xs font-semibold text-ink">
                            Jenis Layanan
                        </label>
                        <select id="doc-service-filter" name="service" class="siger-input mt-1.5">
                            <option value="">Semua 6 Layanan</option>
                            @foreach ($services as $slug => $service)
                                <option value="{{ $slug }}" @selected($selectedService === $slug)>
                                    {{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <x-ui.button type="submit" class="shrink-0">
                    Terapkan Filter
                </x-ui.button>
            </form>
        </div>
    </section>

    <section class="bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($documentations->count() > 0)
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                    @foreach ($documentations as $doc)
                        <article class="siger-card-interactive overflow-hidden flex flex-col justify-between">
                            <div>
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
                                        width="{{ $doc->media_width }}"
                                        height="{{ $doc->media_height }}"
                                        alt="{{ $doc->title }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[16/10] w-full object-cover bg-sand transition-transform duration-300 hover:scale-[1.03]"
                                    >
                                </button>
                                <div class="p-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <x-status-badge
                                            :variant="$doc->is_ai_illustration ? 'illustration' : 'verified'"
                                            :label="$doc->is_ai_illustration ? 'Ilustrasi edukasi (bukan foto lapangan)' : 'Dokumentasi nyata berizin'"
                                        />
                                        @if ($doc->worked_at)
                                            <span class="text-xs text-ink-muted">{{ $doc->worked_at->locale('id')->translatedFormat('d M Y') }}</span>
                                        @endif
                                    </div>

                                    <h2 class="mt-3 font-display text-lg font-bold text-ink">{{ $doc->title }}</h2>
                                    <p class="mt-1 text-xs font-semibold text-accent-deep">{{ $doc->district_label }}</p>
                                    <p class="mt-2 text-sm leading-[1.68] text-ink-muted">{{ $doc->caption }}</p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $documentations->links() }}
                </div>
            @else
                <div class="border border-hairline bg-ground p-8 text-center rounded-[var(--radius-card)]">
                    <h2 class="font-display text-xl font-bold text-ink">Belum ada dokumentasi yang cocok dengan filter ini</h2>
                    <p class="mt-2 mx-auto max-w-xl text-sm leading-relaxed text-ink-muted">
                        Coba pilih semua area atau semua layanan. Dokumentasi baru ditambahkan secara bertahap hanya jika pelanggan telah memberikan izin publikasi.
                    </p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <x-ui.button variant="secondary" :href="route('documentations.index')">
                            Reset Filter Dokumentasi
                        </x-ui.button>
                        <x-ui.button
                            :href="$waUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="doc_empty_state"
                        >
                            Konsultasi WA 24/7
                        </x-ui.button>
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
