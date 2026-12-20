<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Syarat &amp; Ketentuan Layanan</span>
            </nav>
            <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink sm:text-[38px]">
                Syarat &amp; Ketentuan Layanan Siger Rooter
            </h1>
            <p class="mt-3 text-sm leading-[1.7] text-ink-muted sm:text-base">
                Ketentuan operasional yang berlaku untuk konsultasi, survei lokasi gratis, pengerjaan mekanis RIDGID, dan garansi pengecekan 30 hari di seluruh Provinsi Lampung.
            </p>
        </div>
    </section>

    <section class="bg-paper py-12 lg:py-14">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="siger-prose border border-hairline bg-ground p-6 sm:p-9 rounded-[var(--radius-card)]">
                <h2>1. Survei Lokasi &amp; Kesepakatan Estimasi</h2>
                <p>Survei pengecekan kondisi saluran di lokasi tidak dipungut biaya (100% gratis). Pengerjaan hanya dilakukan setelah pelanggan menyetujui estimasi harga all-in (per titik atau borongan) yang sudah mencakup jasa 2 orang teknisi dan transportasi.</p>

                <h2>2. Metode Pengerjaan Mekanis</h2>
                <p>Siger Rooter mengutamakan metode mekanis memakai mesin rooter kabel spiral RIDGID tanpa membongkar lantai keramik dan tanpa menggunakan cairan kimia keras yang merusak sambungan PVC. Bila ditemukan kerusakan struktur pipa atau kemiringan saluran yang memerlukan perbaikan plumbing, teknisi akan menginformasikannya terlebih dahulu sebelum tindakan tambahan dilakukan.</p>

                <h2>3. Pengujian Aliran &amp; Garansi Pengecekan 30 Hari</h2>
                <p>Sebelum pekerjaan dinyatakan selesai, aliran air diuji langsung bersama pelanggan atau perwakilan pemilik lokasi. Garansi pengecekan berlaku selama 30 hari kalender untuk titik saluran yang sama yang telah dikerjakan.</p>

                <h2>4. Privasi &amp; Dokumentasi Lapangan</h2>
                <p>Foto atau dokumentasi pekerjaan hanya boleh ditayangkan di website apabila pelanggan telah memberikan persetujuan eksplisit, serta wajib bebas dari wajah penghuni, pelat nomor kendaraan, maupun alamat rumah lengkap.</p>

                <h2>5. Kontak Resmi</h2>
                <p>Seluruh koordinasi jadwal, pertanyaan layanan, dan permintaan pengecekan garansi dilayani 24/7 melalui WhatsApp resmi {{ config('siger.contact.phone_display') }}.</p>
            </div>
        </div>
    </section>
</x-layouts.public>
