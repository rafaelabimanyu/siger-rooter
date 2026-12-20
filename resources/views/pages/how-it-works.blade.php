<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    <section class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Cara Kerja &amp; SOP</span>
            </nav>

            <h1 class="siger-welcome mt-4 font-display text-[28px] font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-[38px]" style="--welcome-delay: 0ms">
                Cara Kerja &amp; Standar Operasional Siger Rooter
            </h1>
            <p class="siger-welcome mt-3 max-w-[64ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                Penanganan saluran air mampet mekanis memakai mesin rooter RIDGID tanpa bongkar keramik, dikerjakan 2 teknisi dengan survei gratis, uji aliran bersama pelanggan, dan garansi pengecekan 30 hari di seluruh Provinsi Lampung.
            </p>
        </div>
    </section>

    <section class="border-b border-hairline bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-header title="4 Tahap Layanan dari Laporan hingga Tuntas" />
            <ol class="mt-8 grid gap-6 md:grid-cols-2" data-reveal-group>
                @foreach ($workflowSteps as $step)
                    <li class="border border-hairline bg-ground p-6 rounded-[var(--radius-card)]">
                        <span class="font-display text-sm font-bold tabular-nums text-accent-deep">{{ $step['number'] }}</span>
                        <h3 class="mt-2 font-display text-lg font-bold text-ink">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-[1.7] text-ink-muted">{{ $step['description'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="border-b border-hairline bg-ground py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-header
                title="Peralatan Mekanis RIDGID Terkonfirmasi"
                subtitle="Seluruh perlengkapan yang ditampilkan di bawah merupakan unit mekanis nyata yang dibawa tim Siger Rooter ke lokasi."
            />
            <div class="mt-8">
                <x-equipment-grid :equipments="$equipments" />
            </div>
        </div>
    </section>

    <section class="border-b border-hairline bg-paper py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-header title="Perbandingan Mekanis RIDGID vs Metode Konvensional" />
            <div class="mt-8" data-reveal="scale">
                <x-comparison-table :rows="$comparisonRows" />
            </div>
        </div>
    </section>

    <section class="border-b border-hairline bg-sand-soft py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <x-ui.section-header title="Zona Estimasi Kedatangan Provinsi Lampung" />
            <div class="mt-8 grid gap-5 md:grid-cols-3" data-reveal-group>
                @foreach ($etaZones as $zoneInfo)
                    <div class="siger-card p-6">
                        <p class="text-xs font-semibold text-accent-deep">{{ $zoneInfo['label'] }}</p>
                        <p class="mt-2 font-display text-lg font-bold text-ink">{{ $zoneInfo['eta'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $zoneInfo['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ground py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <h2 class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">Pertanyaan Umum SOP &amp; Garansi</h2>
            </div>
            <div class="lg:col-span-8">
                <x-faq-accordion :faqs="$faqs" />
            </div>
        </div>
    </section>
</x-layouts.public>
