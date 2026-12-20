@props([
    'variant' => 'neutral',
])

@php
    $variantClasses = match ($variant) {
        'accent' => 'border-action/25 bg-action/10 text-accent-deep',
        'success' => 'border-status-success-border bg-status-success-bg text-status-success-text',
        'warning' => 'border-status-warning-border bg-status-warning-bg text-status-warning-text',
        'danger' => 'border-status-danger-border bg-status-danger-bg text-status-danger-text',
        'dark' => 'border-border-dark-strong bg-moss-elevated text-ink-inverse',
        default => 'border-hairline bg-ground text-ink-muted',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold rounded-[var(--radius-tag)] {$variantClasses}"]) }}>
    {{ $slot }}
</span>
