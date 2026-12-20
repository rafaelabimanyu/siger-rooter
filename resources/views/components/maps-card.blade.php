@props([
    'title' => null,
    'headingTag' => 'h2',
])

@php
    $lat = (float) config('siger.contact.latitude', -5.1436);
    $lng = (float) config('siger.contact.longitude', 105.3075);
    $embedUrl = 'https://www.google.com/maps?q='.rawurlencode("{$lat},{$lng}").'&z=15&output=embed';
@endphp

<article {{ $attributes->merge(['class' => 'siger-card overflow-hidden']) }}>
    <div class="border-b border-hairline bg-sand-soft">
        <iframe
            src="{{ $embedUrl }}"
            title="Peta lokasi basis operasional {{ config('siger.brand.name') }}"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            class="aspect-[16/9] w-full border-0"
        ></iframe>
    </div>

    <div class="p-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-accent-deep">
            <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M10 17.5s5.5-4.7 5.5-9.2a5.5 5.5 0 1 0-11 0c0 4.5 5.5 9.2 5.5 9.2Z"/>
                <circle cx="10" cy="8.3" r="1.8"/>
            </svg>
            <span>Basis Operasional {{ config('siger.brand.name') }}</span>
        </div>

        <{{ $headingTag }} class="mt-2 font-display text-lg font-bold text-ink">
            {{ $title ?? config('siger.contact.address') }}
        </{{ $headingTag }}>

        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
            Basis keberangkatan tim untuk Kota Metro dan Kota Bandar Lampung (estimasi tiba {{ config('siger.brand.eta') }}) serta seluruh 15 kabupaten/kota Provinsi Lampung.
        </p>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <x-ui.button
                variant="secondary"
                size="sm"
                :href="config('siger.contact.maps_url')"
                target="_blank"
                rel="noopener noreferrer"
            >
                Buka Rute di Google Maps
            </x-ui.button>
            <span class="text-xs text-ink-muted">{{ config('siger.contact.maps_caption') }}</span>
        </div>
    </div>
</article>
