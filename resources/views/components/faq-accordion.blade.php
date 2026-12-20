@props([
    'faqs' => [],
])

<div data-faq-accordion {{ $attributes->merge(['class' => 'siger-card divide-y divide-hairline overflow-hidden']) }}>
    @foreach ($faqs as $index => $faq)
        <details class="group px-5 py-4 sm:px-6 sm:py-5" @if ($index === 0) open @endif>
            <summary class="flex min-h-[44px] list-none items-center justify-between gap-4 font-display text-base font-bold leading-snug text-ink transition-colors hover:text-accent-deep">
                <span>{{ $faq['question'] }}</span>
                <svg class="h-5 w-5 shrink-0 text-ink-muted transition-transform duration-200 ease-out group-open:rotate-180 group-open:text-accent-deep motion-reduce:transition-none" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M5 7.5 10 12.5 15 7.5"/>
                </svg>
            </summary>
            <div data-faq-body class="overflow-hidden">
                <p class="pt-3 max-w-[68ch] text-base leading-[1.7] text-ink-muted">
                    {{ $faq['answer'] }}
                </p>
            </div>
        </details>
    @endforeach
</div>
