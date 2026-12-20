<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Tentang Kami</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-[28px] font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-[38px]" style="--welcome-delay: 0ms">
                Tentang {{ config('siger.brand.name') }}
            </h1>
            <p data-speakable="true" class="siger-welcome mt-3 max-w-[62ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                Layanan jasa pelancaran pipa dan saluran air mampet mekanis serta perbaikan plumbing lokal untuk warga dan pelaku usaha di seluruh {{ $citiesCount ?? 15 }} kabupaten dan kota Provinsi Lampung.
            </p>
        </div>
    </section>

    <section class="overflow-x-clip bg-ground py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-8 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-6" data-reveal="left">
                <article class="siger-card p-6 sm:p-7">
                    <h2 class="font-display text-xl font-bold text-ink">Peralatan &amp; Cara Penanganan</h2>
                    <p class="mt-3 max-w-[62ch] text-base leading-[1.7] text-ink-muted">
                        Setiap tim lapangan membawa mesin rooter kabel spiral merek RIDGID untuk membersihkan sumbatan di dalam pipa PVC maupun jalur pembuangan tanpa membongkar keramik lantai dan tanpa menuangkan bahan kimia keras.
                    </p>
                    <p class="mt-3.5 max-w-[62ch] text-base leading-[1.7] text-ink-muted">
                        Sebelum bekerja, tim melakukan survei lokasi gratis dan menyampaikan kesepakatan harga all-in (mencakup jasa 2 teknisi dan transportasi). Aliran diuji langsung bersama pelanggan dan disertai garansi pengecekan 30 hari.
                    </p>
                </article>

                <article class="border border-hairline bg-sand-soft p-6 sm:p-7 rounded-[var(--radius-card)]">
                    <h2 class="font-display text-xl font-bold text-ink">4 Prinsip Kerja Lapangan</h2>
                    <ul class="mt-4 space-y-3.5">
                        @foreach ($commitments as $commitment)
                            <li class="flex items-start gap-3 text-base leading-[1.68] text-ink-muted">
                                <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-action" aria-hidden="true"></span>
                                <span>{{ $commitment }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>

            <div class="space-y-6 lg:col-span-6" data-reveal="right">
                <article class="border border-hairline bg-sand-soft p-6 rounded-[var(--radius-card)]">
                    <x-ui.badge variant="accent">Kebijakan Dokumentasi Asli</x-ui.badge>
                    <h2 class="mt-3 font-display text-lg font-bold text-ink">Dokumentasi Tim &amp; Peralatan RIDGID</h2>
                    <p class="mt-2 max-w-[58ch] text-sm leading-relaxed text-ink-muted">
                        Siger Rooter hanya menayangkan foto asli tim lapangan dan unit mesin rooter RIDGID yang telah terverifikasi tanpa menggantinya dengan foto stok pihak ketiga.
                    </p>
                </article>

                <x-maps-card heading-tag="h2" />

                <div data-surface="dark" class="border border-border-dark bg-moss-deep p-6 text-ink-inverse shadow-[var(--shadow-card)] rounded-[var(--radius-card)]">
                    <h2 class="font-display text-xl font-bold text-ink-inverse">Diskusikan Masalah Pipa Anda</h2>
                    <p class="mt-2 text-sm text-ink-inverse-muted">
                        Buka setiap hari 24 jam melalui WhatsApp {{ config('siger.contact.phone_display') }} atau kirim formulir konsultasi singkat.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <x-ui.button
                            variant="dark-primary"
                            :href="$waUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="about_cta"
                        >
                            Chat WhatsApp 24/7
                        </x-ui.button>
                        <x-ui.button variant="dark-outline" :href="route('contact.index')">
                            Buka Form Kontak
                        </x-ui.button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
