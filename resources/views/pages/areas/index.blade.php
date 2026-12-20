<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section data-hero-sentinel class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Area Layanan Provinsi Lampung</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                Cakupan Layanan Seluruh Provinsi Lampung
            </h1>
            <p class="siger-welcome mt-3 max-w-[64ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                Siger Rooter melayani seluruh 15 kabupaten/kota dan 229 kecamatan di Provinsi Lampung dengan keberangkatan dari basis Jl. Pingled, Margodadi, Metro Selatan.
            </p>

            {{-- Instant District Search across all 229 Lampung districts --}}
            <div class="siger-welcome mt-8 border border-hairline bg-sand p-5 sm:p-6 shadow-[var(--shadow-card)] rounded-[var(--radius-card)]" style="--welcome-delay: 170ms" data-area-directory='@json($finderCities)'>
                <label for="lampung-area-search" class="block text-sm font-semibold text-ink">
                    Cari Kecamatan atau Kabupaten / Kota di Lampung
                </label>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row">
                    <input
                        id="lampung-area-search"
                        type="search"
                        data-area-search-input
                        placeholder="Ketik kecamatan atau kota (misal: Kedaton, Natar, Pringsewu, Kotabumi, Krui)"
                        class="siger-input flex-1"
                    >
                </div>
                <div data-area-search-results class="mt-4 hidden grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3"></div>
                <p data-area-search-empty class="mt-3 hidden text-xs text-ink-muted">
                    Tidak ditemukan kecocokan nama kecamatan. Hubungi WhatsApp kami langsung untuk memastikan jadwal ke lokasi Anda.
                </p>
            </div>

            {{-- 3 Honest ETA Zones --}}
            <div class="mt-8 grid gap-4 md:grid-cols-3">
                @foreach ($etaZones as $zoneNumber => $zoneInfo)
                    <div class="siger-card p-5">
                        <p class="text-xs font-semibold text-accent-deep">{{ $zoneInfo['label'] }}</p>
                        <p class="mt-1.5 font-display text-lg font-bold text-ink">{{ $zoneInfo['eta'] }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-ink-muted">{{ $zoneInfo['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-12">
            @foreach ([1, 2, 3] as $zoneNumber)
                @php
                    $zoneCities = $cities->where('zone', $zoneNumber);
                @endphp
                @if ($zoneCities->isNotEmpty())
                    <div>
                        <div class="border-b border-hairline pb-3">
                            <h2 class="font-display text-xl font-bold text-ink">
                                {{ $etaZones[$zoneNumber]['label'] ?? 'Zona '.$zoneNumber }} &middot; {{ $etaZones[$zoneNumber]['eta'] ?? '' }}
                            </h2>
                        </div>

                        <div class="mt-5 grid gap-5 {{ $zoneNumber === 1 ? 'lg:grid-cols-2' : 'md:grid-cols-2 lg:grid-cols-3' }}" data-reveal-group>
                            @foreach ($zoneCities as $city)
                                <x-lampung-city-card
                                    :city="$city"
                                    :district-count="$districtCounts[$city->city_slug] ?? 0"
                                    :featured="$zoneNumber === 1"
                                />
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
</x-layouts.public>
