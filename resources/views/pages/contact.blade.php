<x-layouts.public :metadata="$metadata" :schemas="$schemas" :hide-mobile-sticky-bar="true" :wa-url="$waUrl">
    {{-- Kontak Hero Split --}}
    <section class="border-b border-hairline bg-ground pt-8 pb-8 lg:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Kontak &amp; Konsultasi</span>
            </nav>

            <div class="mt-4 grid items-end gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7 lg:pb-6">
                    <h1 class="siger-welcome font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                        Hubungi Tim {{ config('siger.brand.name') }}
                    </h1>
                    <p data-speakable="true" class="siger-welcome mt-3 max-w-[54ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                        Pilih WhatsApp untuk respon paling cepat, atau isi formulir singkat agar kendala Anda langsung tercatat di daftar operasional kami.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3 lg:hidden">
                        <x-ui.button
                            :href="$waUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="contact_mobile_hero"
                            class="w-full sm:w-auto"
                        >
                            Chat WhatsApp 24/7 ({{ config('siger.contact.phone_display') }})
                        </x-ui.button>
                    </div>
                </div>

                <div class="hidden lg:block lg:col-span-5">
                    <x-technician-popout
                        pose="survey"
                        priority="high"
                        surface="paper"
                        variant="desktop"
                        badge-label="Survei Gratis · 24/7"
                        caption="Estimasi All-In · Tanpa biaya tersembunyi"
                    >
                        <p class="font-display text-sm font-bold leading-snug text-ink">
                            Catat jadwal survei &amp; estimasi all-in 2 teknisi.
                        </p>
                    </x-technician-popout>
                </div>
            </div>

            <div class="lg:hidden">
                <x-technician-popout
                    pose="survey"
                    priority="high"
                    surface="paper"
                    variant="mobile-strip"
                    badge-label="Survei Gratis · 24/7"
                >
                    <p class="text-sm font-semibold text-ink">Catat jadwal &amp; estimasi all-in</p>
                </x-technician-popout>
            </div>
        </div>
    </section>

    <section class="overflow-x-clip bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12 lg:items-start">
            {{-- Form prioritized first on mobile so visitors do not scroll 1600px --}}
            <div class="order-1 lg:order-2 lg:col-span-7" data-reveal="up">
                <section class="siger-card p-6 sm:p-9" aria-labelledby="contact-form-heading">
                    <h2 id="contact-form-heading" class="font-display text-2xl font-bold text-ink">
                        Form Konsultasi Singkat
                    </h2>
                    <p class="mt-2 max-w-[58ch] text-sm leading-[1.68] text-ink-muted sm:text-base">
                        Kolom bertanda (*) wajib diisi agar tim dapat menyiapkan estimasi dan jadwal awal secara akurat.
                    </p>

                    @if (session('contact_success'))
                        @php
                            $successData = session('contact_success');
                        @endphp
                        <div
                            data-form-submit-event="true"
                            class="mt-5 border border-status-success-border bg-status-success-bg p-4 text-sm text-status-success-text rounded-[var(--radius-card)]"
                            role="status"
                        >
                            <p class="font-semibold">
                                Permintaan tercatat ({{ $successData['code'] }}). Tim Siger Rooter akan menghubungi nomor WhatsApp Anda.
                            </p>
                            <x-ui.button
                                size="sm"
                                :href="$successData['wa_url']"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-wa-cta="contact_success_followup"
                                class="mt-3"
                            >
                                Lanjutkan Chat ke WhatsApp Sekarang
                            </x-ui.button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 border border-status-danger-border bg-status-danger-bg p-4 text-sm text-status-danger-text rounded-[var(--radius-card)]" role="alert">
                            Mohon periksa kolom yang ditandai merah di bawah ini sebelum mengirim ulang.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5" data-contact-form novalidate>
                        @csrf

                        {{-- Anti-spam honeypot --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website_hp">Jangan isi kolom ini</label>
                            <input id="website_hp" name="website_hp" type="text" tabindex="-1" autocomplete="off" value="">
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="customer_name" class="block text-sm font-semibold text-ink">
                                    Nama Lengkap <span class="text-accent-deep" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="customer_name"
                                    name="customer_name"
                                    type="text"
                                    required
                                    value="{{ old('customer_name') }}"
                                    @error('customer_name') aria-invalid="true" aria-describedby="customer_name-error" @enderror
                                    class="siger-input mt-1.5 {{ $errors->has('customer_name') ? '!border-status-danger-text' : '' }}"
                                    placeholder="Nama Anda"
                                >
                                @error('customer_name')
                                    <p id="customer_name-error" class="mt-1.5 text-sm text-status-danger-text">{{ $message }}</p>
                                @enderror
                                <p id="customer_name-client-error" class="mt-1.5 hidden text-sm text-status-danger-text"></p>
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-sm font-semibold text-ink">
                                    Nomor WhatsApp <span class="text-accent-deep" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="customer_phone"
                                    name="customer_phone"
                                    type="tel"
                                    required
                                    value="{{ old('customer_phone') }}"
                                    @error('customer_phone') aria-invalid="true" aria-describedby="customer_phone-error" @enderror
                                    class="siger-input mt-1.5 {{ $errors->has('customer_phone') ? '!border-status-danger-text' : '' }}"
                                    placeholder="08xxxxxxxxxx"
                                >
                                @error('customer_phone')
                                    <p id="customer_phone-error" class="mt-1.5 text-sm text-status-danger-text">{{ $message }}</p>
                                @enderror
                                <p id="customer_phone-client-error" class="mt-1.5 hidden text-sm text-status-danger-text"></p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="problem_type" class="block text-sm font-semibold text-ink">
                                    Jenis Masalah Saluran <span class="text-accent-deep" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="problem_type"
                                    name="problem_type"
                                    required
                                    @error('problem_type') aria-invalid="true" aria-describedby="problem_type-error" @enderror
                                    class="siger-input mt-1.5 {{ $errors->has('problem_type') ? '!border-status-danger-text' : '' }}"
                                >
                                    <option value="">Pilih jenis kendala</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->name }}" @selected(old('problem_type') === $service->name)>
                                            {{ $service->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('problem_type')
                                    <p id="problem_type-error" class="mt-1.5 text-sm text-status-danger-text">{{ $message }}</p>
                                @enderror
                                <p id="problem_type-client-error" class="mt-1.5 hidden text-sm text-status-danger-text"></p>
                            </div>

                            <div>
                                <label for="area" class="block text-sm font-semibold text-ink">
                                    Kabupaten / Kota &amp; Kecamatan <span class="text-accent-deep" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="area"
                                    name="area"
                                    type="text"
                                    list="lampung-cities-list"
                                    required
                                    value="{{ old('area') }}"
                                    @error('area') aria-invalid="true" aria-describedby="area-error" @enderror
                                    class="siger-input mt-1.5 {{ $errors->has('area') ? '!border-status-danger-text' : '' }}"
                                    placeholder="Misal: Kedaton / Metro Selatan"
                                >
                                <datalist id="lampung-cities-list">
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->city_name }}"></option>
                                    @endforeach
                                </datalist>
                                @error('area')
                                    <p id="area-error" class="mt-1.5 text-sm text-status-danger-text">{{ $message }}</p>
                                @enderror
                                <p id="area-client-error" class="mt-1.5 hidden text-sm text-status-danger-text"></p>
                            </div>
                        </div>

                        <div>
                            <label for="problem_notes" class="block text-sm font-semibold text-ink">
                                Ceritakan Kondisi Singkat (Opsional)
                            </label>
                            <textarea
                                id="problem_notes"
                                name="problem_notes"
                                rows="4"
                                class="siger-input mt-1.5"
                                placeholder="Misal: WC lantai 1 lambat surut sejak kemarin sore, belum pernah dibongkar"
                            >{{ old('problem_notes') }}</textarea>
                            @error('problem_notes')
                                <p class="mt-1.5 text-sm text-status-danger-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-4 pt-1">
                            <x-ui.button type="submit" size="lg" data-contact-submit>
                                Kirim Permintaan Konsultasi
                            </x-ui.button>
                            <span class="text-xs text-ink-muted">Data hanya dipakai untuk penjadwalan layanan.</span>
                        </div>
                    </form>
                </section>
            </div>

            <div class="order-2 space-y-6 lg:order-1 lg:col-span-5" data-reveal="left">
                <article data-surface="dark" class="border border-border-dark bg-moss p-6 text-ink-inverse shadow-[var(--shadow-card)] rounded-[var(--radius-card)]">
                    <x-ui.badge variant="dark">Jalur Tercepat</x-ui.badge>
                    <h2 class="mt-3 font-display text-2xl font-bold text-ink-inverse">WhatsApp Langsung ke Tim</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-inverse-muted">
                        Tersedia 24 jam setiap hari untuk seluruh 15 kabupaten/kota Provinsi Lampung. Survei lokasi gratis dengan estimasi tiba mulai {{ config('siger.brand.eta') }} di Bandar Lampung &amp; Metro.
                    </p>
                    <div class="mt-4 border-t border-border-dark pt-4 text-sm">
                        <p class="font-semibold text-ink-inverse">WhatsApp 24/7: {{ config('siger.contact.phone_display') }}</p>
                        <p class="mt-1 text-xs text-ink-inverse-muted">{{ config('siger.brand.hours') }} &middot; {{ config('siger.contact.address') }}</p>
                    </div>
                    <x-ui.button
                        variant="dark-primary"
                        size="lg"
                        :href="$waUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-wa-cta="contact_page_card"
                        class="mt-5 w-full"
                    >
                        Buka Chat WhatsApp Langsung
                    </x-ui.button>
                </article>

                <article class="border border-hairline bg-sand-soft p-6 rounded-[var(--radius-card)]">
                    <h2 class="font-display text-base font-bold text-ink">Alur Setelah Formulir Dikirim</h2>
                    <ol class="mt-4 divide-y divide-hairline">
                        <li class="py-3">
                            <p class="text-sm font-semibold text-ink"><span class="tabular-nums text-accent-deep mr-1.5">01</span>Tercatat otomatis di antrean tim</p>
                            <p class="mt-1 text-xs leading-relaxed text-ink-muted">Nama, nomor WhatsApp, jenis kendala, dan area masuk ke daftar operasional kami.</p>
                        </li>
                        <li class="py-3">
                            <p class="text-sm font-semibold text-ink"><span class="tabular-nums text-accent-deep mr-1.5">02</span>Survei gratis &amp; estimasi all-in</p>
                            <p class="mt-1 text-xs leading-relaxed text-ink-muted">Estimasi per titik atau borongan via WA sudah termasuk jasa 2 teknisi dan transportasi.</p>
                        </li>
                        <li class="pt-3">
                            <p class="text-sm font-semibold text-ink"><span class="tabular-nums text-accent-deep mr-1.5">03</span>Mesin RIDGID, uji aliran &amp; garansi 30 hari</p>
                            <p class="mt-1 text-xs leading-relaxed text-ink-muted">Dua teknisi menangani saluran memakai mesin RIDGID, uji aliran bersama Anda, plus garansi 30 hari.</p>
                        </li>
                    </ol>
                </article>

                <x-maps-card heading-tag="h2" />
            </div>
        </div>
    </section>
</x-layouts.public>
