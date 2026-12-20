@props([
    'title',
    'subtitle' => null,
    'actionLabel' => null,
    'actionHref' => null,
    'headingTag' => 'h2',
])

<div {{ $attributes->merge(['class' => $actionLabel ? 'grid gap-4 lg:grid-cols-12 lg:items-end' : 'max-w-2xl']) }}>
    <div class="{{ $actionLabel ? 'lg:col-span-8' : '' }}">
        <{{ $headingTag }} class="font-display text-2xl font-bold leading-[1.22] tracking-[-0.015em] text-ink sm:text-[30px]">
            {{ $title }}
        </{{ $headingTag }}>
        @if ($subtitle)
            <p class="mt-3 max-w-[60ch] text-base leading-[1.68] text-ink-muted">
                {{ $subtitle }}
            </p>
        @endif
    </div>
    @if ($actionLabel && $actionHref)
        <div class="lg:col-span-4 lg:text-right">
            <a
                href="{{ $actionHref }}"
                class="inline-flex min-h-[44px] items-center text-sm font-semibold text-ink underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action"
            >
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
