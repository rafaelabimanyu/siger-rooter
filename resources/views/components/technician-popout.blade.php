@props([
    'pose' => 'rooter',
    'priority' => 'lazy',
    'surface' => 'sand',
    'variant' => 'desktop',
    'badgeLabel' => null,
    'caption' => null,
    'isRealPhoto' => false,
    'flushBottom' => false,
])

@php
    $isRooter = $pose === 'rooter';
    $imageSrc = $isRooter ? asset('images/brand/technician-rooter.webp') : asset('images/brand/technician-survey.webp');
    $imageWidth = $isRooter ? 439 : 539;
    $imageHeight = 800;
    $imageAlt = $isRooter
        ? 'Visual karakter teknisi Siger Rooter membawa mesin rooter drum mekanis'
        : 'Visual karakter teknisi Siger Rooter membawa clipboard survei gratis 24/7';
    $surfaceClass = match ($surface) {
        'paper' => 'bg-paper',
        'sand-soft' => 'bg-sand-soft',
        default => 'bg-sand',
    };
    $isHighPriority = $priority === 'high';
    $honestDisclaimer = $isRealPhoto
        ? $caption
        : 'Visual karakter teknisi · Seragam Siger Rooter';
    $frameEdgeClass = $flushBottom
        ? 'rounded-t-[var(--radius-card)] rounded-b-none border-b-0'
        : 'rounded-[var(--radius-card)]';
@endphp

@if ($variant === 'mobile-strip')
    <div {{ $attributes->merge(['class' => "relative mt-5 max-w-lg border border-hairline {$surfaceClass} px-4 py-3 shadow-[var(--shadow-card)] rounded-[var(--radius-card)] overflow-visible"]) }}>
        <div class="grid grid-cols-[1fr_92px] items-end gap-3">
            <div class="space-y-1 pb-0.5">
                @if ($badgeLabel)
                    <p class="text-xs font-semibold text-accent-deep">{{ $badgeLabel }}</p>
                @endif
                {{ $slot }}
                @if ($honestDisclaimer)
                    <p class="text-xs leading-snug text-ink-muted">{{ $honestDisclaimer }}</p>
                @endif
            </div>

            <div class="relative -mb-3 -mt-4 flex justify-end pointer-events-none">
                <img
                    src="{{ $imageSrc }}"
                    width="{{ $imageWidth }}"
                    height="{{ $imageHeight }}"
                    alt="{{ $imageAlt }}"
                    decoding="async"
                    @if ($isHighPriority) fetchpriority="high" @else loading="lazy" @endif
                    class="h-28 w-auto max-w-none object-contain object-bottom {{ $isHighPriority ? 'siger-welcome-visual' : '' }}"
                >
            </div>
        </div>
    </div>
@else
    <div {{ $attributes->merge(['class' => "relative mt-10 border border-hairline {$surfaceClass} shadow-[var(--shadow-card)] {$frameEdgeClass} overflow-visible"]) }}>
        <div class="grid grid-cols-[minmax(0,195px)_1fr] items-stretch gap-3 px-6 pt-5">
            <div class="flex flex-col justify-between pb-5">
                <div>
                    @if ($badgeLabel)
                        <p class="text-xs font-semibold leading-snug text-accent-deep">{{ $badgeLabel }}</p>
                    @endif
                    @if ($slot->isNotEmpty())
                        <div class="mt-2 text-sm leading-relaxed text-ink">
                            {{ $slot }}
                        </div>
                    @endif
                </div>

                <div class="mt-4 space-y-1">
                    @if ($caption && ! $isRealPhoto && $caption !== $honestDisclaimer)
                        <p class="text-xs font-medium leading-snug text-ink">{{ $caption }}</p>
                    @endif
                    @if ($honestDisclaimer)
                        <p class="text-xs leading-relaxed text-ink-muted">{{ $honestDisclaimer }}</p>
                    @endif
                </div>
            </div>

            <div class="relative -mt-14 flex items-end justify-end pointer-events-none">
                <img
                    src="{{ $imageSrc }}"
                    width="{{ $imageWidth }}"
                    height="{{ $imageHeight }}"
                    alt="{{ $imageAlt }}"
                    decoding="async"
                    @if ($isHighPriority) fetchpriority="high" style="--welcome-delay: 190ms" @else loading="lazy" @endif
                    class="h-[320px] lg:h-[348px] w-auto max-w-none object-contain object-bottom {{ $isHighPriority ? 'siger-welcome-visual' : '' }}"
                >
            </div>
        </div>
    </div>
@endif
