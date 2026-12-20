@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variantClasses = match ($variant) {
        'secondary' => 'border border-border-control bg-paper text-ink hover:border-moss hover:bg-sand-soft',
        'dark-primary' => 'bg-action-dark text-ink-dark hover:bg-action-dark-hover',
        'dark-outline' => 'border border-border-dark-strong bg-transparent text-ink-inverse hover:bg-moss-elevated',
        'moss' => 'bg-moss text-ink-inverse hover:bg-moss-deep',
        'ghost' => 'border border-transparent bg-transparent text-ink hover:bg-sand-soft',
        'danger' => 'bg-status-danger-text text-paper hover:opacity-90',
        default => 'bg-action text-paper hover:bg-action-hover',
    };

    $sizeClasses = match ($size) {
        'sm' => 'min-h-[44px] px-4 py-2 text-xs',
        'lg' => 'min-h-[48px] px-6 py-3 text-sm',
        default => 'min-h-[44px] px-5 py-2.5 text-sm',
    };

    $baseClasses = 'inline-flex items-center justify-center gap-2 font-semibold transition-[color,background-color,border-color,transform] duration-150 ease-out active:scale-[0.985] motion-reduce:active:scale-100 rounded-[var(--radius-button)] disabled:opacity-50';
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "{$baseClasses} {$sizeClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "{$baseClasses} {$sizeClasses} {$variantClasses}"]) }}>
        {{ $slot }}
    </button>
@endif
