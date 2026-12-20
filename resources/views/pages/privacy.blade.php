<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-14 lg:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-[40px]">
                Kebijakan Privasi
            </h1>
            <p class="mt-3 text-base leading-[1.7] text-ink-muted sm:text-[17px]">
                Ringkasan cara Siger Rooter menjaga kerahasiaan data konsultasi dan aturan persetujuan foto dokumentasi lapangan.
            </p>

            <div class="siger-card mt-8 space-y-7 p-6 sm:p-9">
                <section>
                    <h2 class="font-display text-xl font-bold text-ink">1. Data Formulir Konsultasi</h2>
                    <p class="mt-2.5 text-[15px] leading-[1.75] text-ink-muted sm:text-base">
                        Nama, nomor WhatsApp, area kecamatan, dan keluhan saluran yang Anda kirim lewat Form Kontak hanya digunakan oleh tim operasional Siger Rooter untuk menghubungi balik, melakukan survei gratis, dan menjadwalkan pengerjaan. Nomor telepon Anda tidak pernah ditampilkan di halaman publik mana pun.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-bold text-ink">2. Izin Foto Dokumentasi Lapangan</h2>
                    <p class="mt-2.5 text-[15px] leading-[1.75] text-ink-muted sm:text-base">
                        Dokumentasi pekerjaan lapangan hanya boleh dipublikasikan apabila pelanggan memberikan persetujuan eksplisit. Seluruh foto yang tayang dijaga agar bebas dari wajah, pelat nomor kendaraan, maupun alamat rumah lengkap pelanggan.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-bold text-ink">3. Permintaan Penghapusan Data</h2>
                    <p class="mt-2.5 text-[15px] leading-[1.75] text-ink-muted sm:text-base">
                        Pelanggan dapat meminta pencabutan izin foto dokumentasi atau penghapusan data konsultasi kapan saja dengan menghubungi WhatsApp {{ config('siger.contact.phone_display') }}.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layouts.public>
