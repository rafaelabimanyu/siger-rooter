@props([
    'city',
    'districtCount' => 0,
    'featured' => false,
    'compact' => false,
    'priorityDistricts' => [],
])

@php
    $landmarkLabels = [
        'bandar-lampung' => 'Tugu Adipura & Teluk Lampung',
        'metro' => 'Masjid Taqwa & Taman Merdeka',
        'lampung-selatan' => 'Menara Siger & Krakatau',
        'pesawaran' => 'Pulau Pahawang',
        'pringsewu' => 'Tugu Bambu Seribu',
        'lampung-tengah' => 'Tugu Kopiah Emas',
        'lampung-timur' => 'Way Kambas',
        'lampung-utara' => 'Tugu Payan Mas',
        'tanggamus' => 'Gunung Tanggamus & Kiluan',
        'tulang-bawang' => 'Way Tulang Bawang',
        'tulang-bawang-barat' => 'Masjid 99 Cahaya Tubaba',
        'way-kanan' => 'Curup Gangsa',
        'mesuji' => 'Sungai Mesuji',
        'lampung-barat' => 'Gunung Pesagi & Liwa',
        'pesisir-barat' => 'Ombak Krui',
    ];

    $landmarkName = $landmarkLabels[$city->city_slug] ?? 'Provinsi Lampung';
    $heroImageUrl = $city->resolvedHeroImageUrl();
    $cityUrl = route('areas.city', $city->city_slug);
    $compactEta = match ($city->zone) {
        1 => '30-60 menit',
        2 => '1-2 jam / hari sama',
        default => 'Via WA',
    };
    $cardSummary = $featured
        ? $city->summary
        : "Melayani seluruh {$districtCount} kecamatan {$city->city_name} dengan estimasi tiba {$compactEta} dari basis Metro.";
@endphp

<article {{ $attributes->merge([
    'class' => 'group siger-card-interactive relative flex flex-col justify-between overflow-hidden '
        .($featured ? 'p-6 sm:p-7 min-h-[256px]' : ($compact ? 'p-4 sm:p-5 min-h-[164px]' : 'p-5 sm:p-6 min-h-[212px]')),
]) }}>
    {{-- Background regional photo tint + unmistakable regional landmark silhouette --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        @if ($heroImageUrl)
            <img
                src="{{ $heroImageUrl }}"
                alt=""
                width="640"
                height="400"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover object-center opacity-[0.15] transition-transform duration-300 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-paper via-paper/92 to-paper/60"></div>
        @endif

        <x-lampung-landmark-svg
            :city-slug="$city->city_slug"
            class="absolute -right-2 -bottom-1 {{ $featured ? 'h-44 w-72 sm:h-48 sm:w-80' : ($compact ? 'h-28 w-44' : 'h-36 w-60') }} text-moss opacity-90 transition-transform duration-300 group-hover:-translate-x-1 group-hover:opacity-100 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0"
        />
        <div class="absolute inset-0 bg-gradient-to-r from-paper via-paper/75 to-transparent"></div>
    </div>

    <div class="relative z-10">
        <div class="flex {{ $compact ? 'flex-nowrap' : 'flex-wrap' }} items-center justify-between gap-2 text-xs">
            <span class="truncate font-semibold text-accent-deep">
                Zona {{ $city->zone }} &middot; {{ $compactEta }}
            </span>
            <div class="flex shrink-0 items-center gap-1.5">
                @if ($city->is_base)
                    <x-ui.badge variant="success">Basis Operasional</x-ui.badge>
                @endif
                @if ($districtCount > 0)
                    <x-ui.badge class="whitespace-nowrap">{{ $districtCount }} kec.</x-ui.badge>
                @endif
            </div>
        </div>

        <h3 class="mt-3 font-display {{ $featured ? 'text-xl sm:text-2xl' : ($compact ? 'text-base' : 'text-lg') }} font-bold leading-snug text-ink">
            <a href="{{ $cityUrl }}" class="inline-flex min-h-[44px] sm:min-h-0 items-center transition-colors hover:text-accent-deep">
                {{ $city->city_name }}
            </a>
        </h3>

        <p class="mt-1 text-xs font-medium text-ink-muted">
            {{ $landmarkName }}
        </p>

        @unless ($compact)
            <p class="mt-2.5 max-w-[44ch] {{ $featured ? 'text-sm' : 'text-xs' }} leading-[1.68] text-ink-muted">
                {{ $cardSummary }}
            </p>
        @endunless

        @if ($featured && ! empty($priorityDistricts))
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (array_slice($priorityDistricts, 0, 4) as $district)
                    <a
                        href="{{ $district['url'] }}"
                        class="relative z-20 inline-flex min-h-[44px] sm:min-h-[34px] items-center border border-hairline bg-ground/95 px-3 py-1.5 sm:py-1 text-xs font-medium text-ink transition-colors hover:border-moss hover:bg-sand-soft rounded-[var(--radius-tag)]"
                    >
                        {{ $district['name'] }}@if (! empty($district['is_base'])) <span class="ml-1 font-semibold text-accent-deep">(Basis)</span>@endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div class="relative z-10 mt-4 flex items-center justify-between gap-3 border-t border-hairline/80 pt-3 text-xs font-semibold">
        <a
            href="{{ $cityUrl }}"
            class="inline-flex min-h-[44px] sm:min-h-[32px] items-center text-ink underline decoration-hairline underline-offset-4 transition-colors group-hover:text-accent-deep group-hover:decoration-action"
        >
            {{ $compact ? 'Lihat '.$districtCount.' kecamatan' : 'Lihat layanan & '.$districtCount.' kecamatan' }} &rarr;
        </a>
    </div>
</article>
