@props([
    'surface' => 'paper',
    'interactive' => false,
    'padding' => 'md',
    'as' => 'div',
])

@php
    $surfaceClasses = match ($surface) {
        'ground' => 'border border-hairline bg-ground text-ink',
        'sand-soft' => 'border border-hairline bg-sand-soft text-ink',
        'sand' => 'border border-hairline bg-sand text-ink shadow-[var(--shadow-card)]',
        'moss' => 'border border-border-dark bg-moss text-ink-inverse shadow-[var(--shadow-card)]',
        'moss-deep' => 'border border-border-dark bg-moss-deep text-ink-inverse shadow-[var(--shadow-card)]',
        default => $interactive ? 'siger-card-interactive text-ink' : 'siger-card text-ink',
    };

    $paddingClasses = match ($padding) {
        'none' => '',
        'sm' => 'p-4 sm:p-5',
        'lg' => 'p-6 sm:p-8',
        default => 'p-5 sm:p-6',
    };

    $radiusClass = in_array($surface, ['paper'], true) ? '' : 'rounded-[var(--radius-card)]';
    $darkAttr = in_array($surface, ['moss', 'moss-deep'], true);
@endphp

<{{ $as }}
    @if ($darkAttr) data-surface="dark" @endif
    {{ $attributes->merge(['class' => trim("{$surfaceClasses} {$radiusClass} {$paddingClasses}")]) }}
>
    {{ $slot }}
</{{ $as }}>
