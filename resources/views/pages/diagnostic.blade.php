<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section data-hero-sentinel class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Cek Gejala Saluran</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                Cek Gejala &amp; Rekomendasi Penanganan
            </h1>
            <p class="siger-welcome mt-3 max-w-[62ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                Pilih titik saluran, gejala yang sedang terjadi, dan kecamatan Anda di Provinsi Lampung untuk melihat rekomendasi metode RIDGID, zona estimasi kedatangan jujur, dan ringkasan konsultasi WhatsApp siap kirim.
            </p>
        </div>
    </section>

    <section class="bg-paper py-12 lg:py-16">
        <div
            class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-12 lg:items-start"
            data-diagnostic-wizard
            data-wa-number="{{ config('siger.contact.whatsapp_number') }}"
            data-diagnostics='@json($diagnostics)'
            data-cities='@json($finderCities)'
        >
            {{-- Left: 3 Interactive Steps --}}
            <div class="space-y-6 lg:col-span-7" data-reveal="up">
                <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                    <p class="text-xs font-semibold tabular-nums text-accent-deep">Langkah 01</p>
                    <h2 class="mt-1 font-display text-lg font-bold text-ink">Pilih Titik Saluran yang Bermasalah</h2>
                    <div class="mt-4 grid gap-2.5 sm:grid-cols-2" role="group" aria-label="Titik saluran bermasalah">
                        @foreach ($diagnostics as $item)
                            <button
                                type="button"
                                data-diag-service="{{ $item['slug'] }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                                class="flex min-h-[48px] items-center justify-between border px-4 py-2.5 text-left text-sm font-semibold transition-colors duration-150 rounded-[var(--radius-button)] {{ $loop->first ? 'border-moss bg-moss text-ink-inverse' : 'border-hairline bg-paper text-ink hover:border-moss' }}"
                            >
                                <span>{{ $item['title'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                    <p class="text-xs font-semibold tabular-nums text-accent-deep">Langkah 02</p>
                    <h2 class="mt-1 font-display text-lg font-bold text-ink">Pilih Gejala yang Paling Sesuai</h2>
                    <div class="mt-4 space-y-2.5" role="group" aria-label="Gejala saluran" data-diag-symptoms></div>
                </div>

                <div class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                    <p class="text-xs font-semibold tabular-nums text-accent-deep">Langkah 03</p>
                    <h2 class="mt-1 font-display text-lg font-bold text-ink">Pilih Lokasi Kabupaten &amp; Kecamatan di Lampung</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="diag-city" class="block text-xs font-semibold text-ink">Kabupaten / Kota</label>
                            <select id="diag-city" data-diag-city class="siger-input mt-1.5">
                                @foreach ($finderCities as $city)
                                    <option value="{{ $city['slug'] }}">{{ $city['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="diag-district" class="block text-xs font-semibold text-ink">Kecamatan</label>
                            <select id="diag-district" data-diag-district class="siger-input mt-1.5"></select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Live Result Card --}}
            <aside
                aria-live="polite"
                aria-atomic="true"
                class="border border-hairline bg-sand-soft p-6 sm:p-7 shadow-[var(--shadow-card)] lg:col-span-5 lg:sticky lg:top-24 rounded-[var(--radius-card)]"
            >
                <x-ui.badge variant="accent">Ringkasan Diagnosis Awal</x-ui.badge>
                <h2 data-diag-result-title class="mt-3 font-display text-2xl font-bold text-ink">
                    {{ $diagnostics[0]['title'] }}
                </h2>

                <dl class="mt-5 divide-y divide-hairline border-y border-hairline text-sm">
                    <div class="py-3">
                        <dt class="text-xs text-ink-muted">Rekomendasi Penanganan</dt>
                        <dd data-diag-result-rec class="mt-1 leading-relaxed text-ink">{{ $diagnostics[0]['recommendation'] }}</dd>
                    </div>
                    <div class="py-3">
                        <dt class="text-xs text-ink-muted">Catatan Penting</dt>
                        <dd data-diag-result-note class="mt-1 leading-relaxed text-ink-muted">{{ $diagnostics[0]['safety_note'] }}</dd>
                    </div>
                    <div class="py-3 flex justify-between gap-4">
                        <dt class="text-xs text-ink-muted">Zona &amp; Estimasi Lokasi</dt>
                        <dd data-diag-result-eta class="font-semibold text-ink text-right">Zona 1 · 30-60 menit</dd>
                    </div>
                    <div class="py-3 flex justify-between gap-4">
                        <dt class="text-xs text-ink-muted">Skema Survei &amp; Harga</dt>
                        <dd class="font-semibold text-ink text-right">Survei Gratis · All-In via WA</dd>
                    </div>
                </dl>

                <div class="mt-5 space-y-2.5">
                    <x-ui.button
                        size="lg"
                        :href="$waUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-diag-wa-btn
                        data-wa-cta="diagnostic_wizard"
                        class="w-full"
                    >
                        Kirim Diagnosis ke WhatsApp 24/7
                    </x-ui.button>
                    <div class="flex items-center justify-between gap-2 text-xs font-semibold pt-1">
                        <a href="{{ route('services.show', $diagnostics[0]['slug']) }}" data-diag-service-link class="inline-flex min-h-[44px] items-center text-ink underline underline-offset-4 hover:text-accent-deep">
                            Detail layanan &rarr;
                        </a>
                        <a href="{{ route('areas.index') }}" data-diag-area-link class="inline-flex min-h-[44px] items-center text-ink underline underline-offset-4 hover:text-accent-deep">
                            Halaman area &rarr;
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
