<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section data-hero-sentinel class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Layanan</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                Enam Layanan Saluran Mampet &amp; Plumbing
            </h1>
            <p class="siger-welcome mt-3 max-w-[62ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                Ditangani secara mekanis memakai mesin rooter RIDGID oleh 2 teknisi tanpa bongkar keramik untuk seluruh 15 kabupaten/kota Provinsi Lampung. Survei lokasi gratis, estimasi all-in disepakati di muka, dan garansi pengecekan 30 hari.
            </p>
        </div>
    </section>

    <section class="border-b border-hairline bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                @foreach ($services as $service)
                    <x-service-card :service="$service" :index="$loop->iteration" heading-tag="h2" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-b border-hairline bg-ground py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-header
                title="Peralatan Mekanis RIDGID yang Dibawa Tim"
                subtitle="Seluruh layanan di atas mengutamakan metode mekanis tanpa bahan kimia keras agar dinding dan lem pipa PVC tetap awet."
            />
            <div class="mt-8">
                <x-equipment-grid :equipments="$equipments" />
            </div>
        </div>
    </section>

    <section data-surface="dark" class="bg-moss py-12 text-ink-inverse">
        <div class="mx-auto flex max-w-6xl flex-col gap-5 px-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div>
                <h2 class="font-display text-2xl font-bold text-ink-inverse">Belum Yakin Jenis Layanan yang Tepat?</h2>
                <p class="mt-2 max-w-[56ch] text-sm text-ink-inverse-muted">
                    Ceritakan gejala saluran dan kecamatan Anda di Lampung lewat WhatsApp 24/7. Survei lokasi 100% gratis.
                </p>
            </div>
            <x-ui.button
                variant="dark-primary"
                size="lg"
                :href="$waUrl"
                target="_blank"
                rel="noopener noreferrer"
                data-wa-cta="services_index_cta"
                class="shrink-0"
            >
                Tanya Estimasi WA
                <span class="sr-only"> (buka WhatsApp di tab baru)</span>
            </x-ui.button>
        </div>
    </section>
</x-layouts.public>
