@props([
    'id',
    'name',
    'label' => 'Unggah Foto',
    'hint' => 'Format JPG, PNG, atau WebP (maks 20 MB). Foto besar dioptimasi otomatis sebelum dikirim.',
    'currentUrl' => null,
    'currentAlt' => '',
    'currentCaption' => null,
    'removeName' => null,
    'removeLabel' => 'Hapus foto tersimpan',
    'required' => false,
    'aspect' => 'aspect-[16/10]',
])

@php
    $hasError = $errors->has($name);
    $hasCurrent = is_string($currentUrl) && trim($currentUrl) !== '';
@endphp

<div
    data-image-uploader
    data-current-url="{{ $hasCurrent ? $currentUrl : '' }}"
    data-current-caption="{{ $currentCaption ?? '' }}"
    data-remove-name="{{ $removeName ?? '' }}"
    class="space-y-2.5"
>
    <label for="{{ $id }}" class="siger-label mb-0">
        {{ $label }}
        @if ($required)
            <span class="text-status-danger-text" aria-hidden="true">*</span>
        @endif
    </label>

    <div
        data-upload-dropzone
        data-has-error="{{ $hasError ? 'true' : 'false' }}"
        class="siger-dropzone relative space-y-3"
    >
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            @if ($required) required @endif
            data-upload-input
            class="sr-only"
        >

        {{-- Live Preview Stage --}}
        <label for="{{ $id }}" class="relative block overflow-hidden border border-hairline bg-paper rounded-[var(--radius-button)] {{ $aspect }}">
            <img
                src="{{ $hasCurrent ? $currentUrl : '' }}"
                alt="{{ $currentAlt ?: $label }}"
                data-upload-preview
                class="{{ $hasCurrent ? '' : 'hidden' }} h-full w-full object-cover"
            >

            <div
                data-upload-empty
                class="{{ $hasCurrent ? 'hidden' : 'flex' }} h-full w-full flex-col items-center justify-center gap-2 px-4 py-6 text-center"
            >
                <span class="inline-flex h-11 w-11 items-center justify-center border border-hairline bg-sand-soft text-moss rounded-[var(--radius-button)]" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8.5" cy="10" r="1.5" />
                        <path d="m21 15-4.5-4.5a1.5 1.5 0 0 0-2.1 0L7 18" />
                    </svg>
                </span>
                <p class="text-xs font-semibold text-ink">Klik pilih foto atau tarik berkas ke sini</p>
                <p class="max-w-[34ch] text-xs text-ink-muted">Pratinjau langsung muncul sebelum Anda menekan Simpan.</p>
            </div>

            <span
                data-upload-badge
                class="{{ $hasCurrent ? 'inline-flex' : 'hidden' }} absolute left-2.5 top-2.5 items-center border border-border-dark-strong bg-moss-deep/90 px-2.5 py-1 text-xs font-semibold text-ink-inverse rounded-[var(--radius-tag)]"
            >
                {{ $hasCurrent ? 'Foto Tersimpan' : '' }}
            </span>
        </label>

        {{-- File Metadata & Status --}}
        <p data-upload-meta class="{{ $currentCaption ? '' : 'hidden' }} text-xs leading-relaxed text-ink-muted">
            {{ $currentCaption }}
        </p>

        {{-- Action Bar --}}
        <div class="flex flex-wrap items-center gap-2">
            <label
                for="{{ $id }}"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 border border-border-control bg-paper px-4 py-2 text-xs font-semibold text-ink transition-colors hover:border-moss hover:bg-sand-soft rounded-[var(--radius-button)]"
            >
                <svg class="h-4 w-4 text-accent-deep" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13V4m0 0L6.5 7.5M10 4l3.5 3.5" />
                    <path d="M3.5 13.5v1a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1" />
                </svg>
                <span data-upload-trigger-label>{{ $hasCurrent ? 'Ganti Foto' : 'Pilih Foto' }}</span>
            </label>

            <button
                type="button"
                data-upload-reset
                class="hidden min-h-[44px] items-center justify-center border border-hairline bg-paper px-3.5 py-2 text-xs font-semibold text-ink-muted transition-colors hover:border-border-control hover:text-ink rounded-[var(--radius-button)]"
            >
                Batal Pilihan
            </button>
        </div>

        <p data-upload-client-error class="hidden siger-field-error" role="alert"></p>
    </div>

    @if ($hint)
        <p class="siger-field-hint">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="siger-field-error" role="alert">{{ $message }}</p>
    @enderror

    @if ($hasCurrent && is_string($removeName) && $removeName !== '')
        <label class="siger-check-card siger-check-card-danger text-xs text-status-danger-text">
            <input
                type="checkbox"
                name="{{ $removeName }}"
                value="1"
                data-upload-remove
            >
            <span class="font-medium">{{ $removeLabel }}</span>
        </label>
    @endif
</div>
