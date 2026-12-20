@props([
    'service',
    'areaName' => null,
    'areaSlug' => null,
    'index' => 1,
    'headingTag' => 'h3',
])

@php
    $imageUrl = $service->imageUrl();
    $waUrl = app(\App\Support\WhatsAppBuilder::class)->url($service->name, $areaName);
    $numberLabel = str_pad((string) $index, 2, '0', STR_PAD_LEFT);
    $methodTag = match ($service->slug) {
        'jasa-instalasi-plumbing' => 'Cek Kemiringan & Sambungan',
        'jasa-grease-trap' => 'Kuras Lemak & Uji Aliran',
        default => 'Kabel Spiral RIDGID · Tanpa Bongkar',
    };
@endphp

<article class="group siger-card-interactive flex flex-col overflow-hidden">
    @if ($imageUrl !== null)
        <a
            href="{{ route('services.show', $service->slug) }}"
            class="relative block aspect-[16/10] w-full overflow-hidden border-b border-hairline bg-sand-soft/75"
        >
            <img
                src="{{ $imageUrl }}"
                alt="{{ $service->image_alt ?: $service->name }}"
                width="640"
                height="400"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03] motion-reduce:transition-none motion-reduce:group-hover:scale-100"
            >
        </a>
    @else
        <div class="flex items-center gap-3.5 border-b border-hairline bg-sand-soft/65 px-5 py-3.5">
            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center border border-hairline bg-paper text-moss rounded-[var(--radius-button)]" aria-hidden="true">
                <svg class="h-7 w-9" viewBox="0 0 120 84" fill="none" stroke="currentColor" stroke-width="2.2">
                    @switch($service->slug)
                        @case('jasa-wc-mampet')
                            <rect x="26" y="14" width="22" height="34" rx="2" stroke-opacity="0.7" />
                            <path d="M48 38h36a6 6 0 0 1 6 6v4a20 20 0 0 1-20 20H54a6 6 0 0 1-6-6V38Z" />
                            <path class="siger-pipe-flow" d="M22 68h76" stroke="var(--color-action)" stroke-dasharray="4 4" />
                            @break
                        @case('jasa-kitchen-sink-mampet')
                            <rect x="22" y="20" width="76" height="22" rx="2" />
                            <path d="M56 42v14a8 8 0 0 0 16 0v-6h18" />
                            <path class="siger-pipe-flow" d="M36 12v8m10-6v6" stroke="var(--color-action)" stroke-dasharray="3 3" />
                            @break
                        @case('jasa-floor-drain-mampet')
                            <circle cx="60" cy="40" r="24" />
                            <circle class="siger-pipe-flow" cx="60" cy="40" r="14" stroke-dasharray="4 3" />
                            <path d="M52 40h16M60 32v16" stroke="var(--color-action)" />
                            @break
                        @case('jasa-grease-trap')
                            <rect x="20" y="22" width="80" height="42" rx="2" />
                            <path d="M46 22v24M74 40v24" />
                            <path class="siger-pipe-flow" d="M20 34h80" stroke="var(--color-action)" stroke-dasharray="5 3" />
                            @break
                        @case('jasa-instalasi-plumbing')
                            <path class="siger-pipe-flow" d="M20 28h36v28h44" stroke-dasharray="10 4" />
                            <circle cx="56" cy="28" r="5" fill="var(--color-paper)" stroke="var(--color-action)" />
                            <circle cx="56" cy="56" r="5" fill="var(--color-paper)" stroke="var(--color-action)" />
                            @break
                        @default
                            <path d="M18 32h32a10 10 0 0 1 10 10v0a10 10 0 0 0 10 10h32" />
                            <path d="M18 46h28a10 10 0 0 1 10 10v4" stroke-opacity="0.55" />
                            <path class="siger-pipe-flow" d="M34 32c6-4 12 4 18 0s12 4 18 0" stroke="var(--color-action)" stroke-dasharray="6 3" />
                    @endswitch
                </svg>
            </span>
            <div class="min-w-0">
                <p class="text-xs font-semibold tabular-nums text-ink-muted">Layanan {{ $numberLabel }}</p>
                <p class="text-xs font-semibold text-accent-deep">{{ $methodTag }}</p>
            </div>
        </div>
    @endif

    <div class="flex flex-1 flex-col justify-between p-5 sm:p-6">
        <div>
            <{{ $headingTag }} class="font-display text-lg font-bold leading-[1.32] text-ink">
                <a href="{{ route('services.show', $service->slug) }}" class="inline-flex min-h-[44px] sm:min-h-0 items-center transition-colors hover:text-accent-deep">
                    {{ $service->name }}
                </a>
            </{{ $headingTag }}>
            <p class="mt-2 text-sm leading-[1.68] text-ink-muted">
                {{ $service->summary }}
            </p>
            <p class="mt-3 text-xs leading-relaxed text-ink-muted">
                <span class="font-semibold text-ink">Cocok untuk:</span> {{ $service->ideal_for }}
            </p>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-hairline pt-3 text-sm">
            <a
                href="{{ route('services.show', $service->slug) }}"
                class="siger-arrow-link inline-flex min-h-[44px] items-center gap-1 font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
            >
                <span>Detail layanan</span>
                <span class="siger-arrow" aria-hidden="true">&rarr;</span>
            </a>
            <a
                href="{{ $waUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                data-wa-cta="service_card"
                data-service-slug="{{ $service->slug }}"
                data-area-slug="{{ $areaSlug ?? '' }}"
                class="inline-flex min-h-[44px] items-center font-semibold text-accent-deep underline decoration-action/40 underline-offset-4 transition-colors hover:text-action-hover hover:decoration-action"
            >
                Tanya Estimasi WA
                <span class="sr-only"> untuk {{ $service->name }} (buka di tab baru)</span>
            </a>
        </div>
    </div>
</article>
