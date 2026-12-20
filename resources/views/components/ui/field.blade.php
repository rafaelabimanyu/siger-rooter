@props([
    'id' => null,
    'label' => null,
    'error' => null,
    'hint' => null,
    'required' => false,
])

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label @if ($id) for="{{ $id }}" @endif class="block text-sm font-semibold text-ink">
            {{ $label }}@if ($required) <span class="text-accent-deep" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <div class="{{ $label ? 'mt-1.5' : '' }}">
        {{ $slot }}
    </div>
    @if ($hint && ! $error)
        <p class="mt-1.5 text-xs text-ink-muted">{{ $hint }}</p>
    @endif
    @if ($error)
        <p @if ($id) id="{{ $id }}-error" @endif class="mt-1.5 text-sm text-status-danger-text">{{ $error }}</p>
    @endif
</div>
