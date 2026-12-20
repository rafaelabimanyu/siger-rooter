@props([
    'variant' => 'baru',
    'label' => null,
])

@php
    $styles = match ($variant) {
        'baru', 'new' => 'border-status-new-border bg-status-new-bg text-status-new-text',
        'dihubungi', 'contacted' => 'border-status-contacted-border bg-status-contacted-bg text-status-contacted-text',
        'menunggu_estimasi', 'warning', 'illustration' => 'border-status-warning-border bg-status-warning-bg text-status-warning-text',
        'terjadwal', 'scheduled' => 'border-status-scheduled-border bg-status-scheduled-bg text-status-scheduled-text',
        'selesai', 'success', 'verified', 'published' => 'border-status-success-border bg-status-success-bg text-status-success-text',
        'tidak_jadi', 'danger' => 'border-status-danger-border bg-status-danger-bg text-status-danger-text',
        default => 'border-status-contacted-border bg-status-contacted-bg text-status-contacted-text',
    };

    $text = $label ?? config("siger.lead_statuses.{$variant}", ucfirst(str_replace('_', ' ', (string) $variant)));
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center border px-2.5 py-0.5 text-xs font-semibold rounded-[var(--radius-tag)] {$styles}"]) }}>
    {{ $text }}
</span>
