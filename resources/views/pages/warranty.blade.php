<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Garansi Pengecekan 30 Hari</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-[28px] font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-[38px]" style="--welcome-delay: 0ms">
                Uji Aliran Bersama &amp; Garansi Pengecekan 30 Hari
            </h1>
            <p class="siger-welcome mt-3 max-w-[64ch] text-base leading-[1.72] text-ink-muted" style="--welcome-delay: 90ms">
                Setiap pengerjaan saluran mampet Siger Rooter di seluruh Provinsi Lampung diuji langsung aliran airnya bersama pelanggan sebelum selesai, disertai jaminan pengecekan selama 30 hari kalender.
            </p>
        </div>
    </section>

    <section class="border-b border-hairline bg-paper py-14 lg:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 grid gap-6 md:grid-cols-3" data-reveal-group>
            <article class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                <p class="text-xs font-semibold tabular-nums text-accent-deep">01 &middot; Sebelum Selesai</p>
                <h2 class="mt-2 font-display text-lg font-bold text-ink">Uji Debit Aliran Air Bersama</h2>
                <p class="mt-2 text-sm leading-[1.7] text-ink-muted">
                    Teknisi bersama pemilik lokasi menguji saluran yang ditangani memakai aliran air penuh berulang kali untuk memastikan sumbatan benar-benar terurai.
                </p>
            </article>

            <article class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                <p class="text-xs font-semibold tabular-nums text-accent-deep">02 &middot; Masa Berlaku</p>
                <h2 class="mt-2 font-display text-lg font-bold text-ink">Garansi Pengecekan 30 Hari</h2>
                <p class="mt-2 text-sm leading-[1.7] text-ink-muted">
                    Apabila pada titik saluran yang sama muncul kembali gejala aliran melambat dalam 30 hari sejak tanggal pengerjaan, tim siap melakukan pengecekan ulang sesuai kesepakatan layanan.
                </p>
            </article>

            <article class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                <p class="text-xs font-semibold tabular-nums text-accent-deep">03 &middot; Cara Klaim</p>
                <h2 class="mt-2 font-display text-lg font-bold text-ink">Langsung lewat WhatsApp 24/7</h2>
                <p class="mt-2 text-sm leading-[1.7] text-ink-muted">
                    Cukup kirim pesan ke WhatsApp {{ config('siger.contact.phone_display') }} dengan menyebutkan nama, kecamatan lokasi, dan tanggal pengerjaan sebelumnya untuk penjadwalan pengecekan.
                </p>
            </article>
        </div>
    </section>

    <section class="bg-ground py-14 lg:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <h2 class="font-display text-2xl font-bold text-ink">Pertanyaan Seputar Garansi</h2>
                <p class="mt-2 text-sm leading-[1.7] text-ink-muted">
                    Penjelasan transparan mengenai cakupan uji aliran dan pengecekan ulang 30 hari.
                </p>
            </div>
            <div class="lg:col-span-8">
                <x-faq-accordion :faqs="$warrantyFaqs" />
            </div>
        </div>
    </section>
</x-layouts.public>
