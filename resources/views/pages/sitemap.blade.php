<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Peta Situs</span>
            </nav>

            <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink sm:text-[40px]">
                Peta Situs Lengkap Siger Rooter
            </h1>
            <p class="mt-3 max-w-[62ch] text-sm leading-[1.7] text-ink-muted sm:text-base">
                Indeks navigasi seluruh halaman utama, 6 layanan, 15 kabupaten/kota dan 229 kecamatan Provinsi Lampung, serta panduan perawatan saluran.
            </p>
        </div>
    </section>

    <section class="bg-paper py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 space-y-12">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <h2 class="font-display text-lg font-bold text-ink">Halaman Utama</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-muted">
                        <li><a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" class="underline underline-offset-4 hover:text-ink">Layanan</a></li>
                        <li><a href="{{ route('areas.index') }}" class="underline underline-offset-4 hover:text-ink">Area Layanan Provinsi Lampung</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="underline underline-offset-4 hover:text-ink">Cara Kerja &amp; SOP RIDGID</a></li>
                        <li><a href="{{ route('documentations.index') }}" class="underline underline-offset-4 hover:text-ink">Dokumentasi Pekerjaan Berizin</a></li>
                        <li><a href="{{ route('articles.index') }}" class="underline underline-offset-4 hover:text-ink">Artikel &amp; Panduan Pipa</a></li>
                        <li><a href="{{ route('about.index') }}" class="underline underline-offset-4 hover:text-ink">Tentang Kami</a></li>
                        <li><a href="{{ route('contact.index') }}" class="underline underline-offset-4 hover:text-ink">Kontak &amp; Formulir</a></li>
                        <li><a href="{{ route('legal.privacy') }}" class="underline underline-offset-4 hover:text-ink">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-lg font-bold text-ink">6 Layanan Kanonik</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-muted">
                        @foreach ($services as $service)
                            <li>
                                <a href="{{ route('services.show', $service->slug) }}" class="underline underline-offset-4 hover:text-ink">
                                    {{ $service->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-lg font-bold text-ink">Artikel &amp; Panduan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-ink-muted">
                        @foreach ($articles as $article)
                            <li>
                                <a href="{{ route('articles.show', $article->slug) }}" class="underline underline-offset-4 hover:text-ink">
                                    {{ $article->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="border-t border-hairline pt-10">
                <h2 class="font-display text-xl font-bold text-ink">15 Kabupaten/Kota &amp; 229 Kecamatan Lampung</h2>
                <div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($cities as $city)
                        @php
                            $cityDistricts = $districtsByCity->get($city->city_slug, collect());
                        @endphp
                        <div class="border border-hairline bg-ground p-5 rounded-[var(--radius-card)]">
                            <h3 class="font-display text-base font-bold text-ink">
                                <a href="{{ route('areas.city', $city->city_slug) }}" class="hover:text-accent-deep">
                                    {{ $city->city_name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-xs text-accent-deep">Zona {{ $city->zone }} &middot; {{ $city->resolvedEta() }}</p>
                            @if ($cityDistricts->isNotEmpty())
                                <div class="mt-3 flex flex-wrap gap-x-2.5 gap-y-1 text-xs text-ink-muted">
                                    @foreach ($cityDistricts as $district)
                                        <a href="{{ route('areas.district', ['city' => $city->city_slug, 'district' => $district->district_slug]) }}" class="hover:text-ink hover:underline">
                                            {{ $district->district_name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
