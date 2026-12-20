@props([
    'equipments',
    'title' => 'Peralatan Mekanis RIDGID yang Digunakan',
    'subtitle' => 'Setiap kunjungan lapangan menggunakan perlengkapan mekanis nyata untuk mengurai sumbatan secara bersih tanpa membongkar keramik dan tanpa cairan kimia keras.',
])

<div class="grid gap-6 md:grid-cols-3" data-reveal-group>
    @foreach ($equipments as $equipment)
        @php
            $imageUrl = $equipment->imageUrl();
            $visualIndex = $loop->index % 3;
            $numberLabel = str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT);
        @endphp
        <article class="siger-card flex flex-col overflow-hidden">
            @if ($imageUrl !== null)
                <div class="aspect-[16/10] w-full overflow-hidden border-b border-hairline bg-sand-soft/75">
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $equipment->image_alt ?: $equipment->name }}"
                        width="640"
                        height="400"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover"
                    >
                </div>
            @else
                <div class="flex items-center gap-3.5 border-b border-hairline bg-sand-soft/65 px-5 py-3.5">
                    <span class="inline-flex h-12 w-14 shrink-0 items-center justify-center border border-hairline bg-paper text-moss rounded-[var(--radius-button)]" aria-hidden="true">
                        <svg class="h-8 w-11" viewBox="0 0 128 68" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            @if ($visualIndex === 0)
                                {{-- Drum Rooter Machine --}}
                                <rect x="14" y="44" width="54" height="10" rx="2" stroke-opacity="0.6" />
                                <circle cx="42" cy="30" r="18" />
                                <circle cx="42" cy="30" r="7" stroke="var(--color-action)" />
                                <path d="M32 14h20" />
                                <path d="M60 30h34c6 0 10 4 10 10" stroke="var(--color-action)" />
                                <path d="M98 35l6 5-6 5" stroke="var(--color-action)" />
                            @elseif ($visualIndex === 1)
                                {{-- Flexible Spiral Cable & 3 Auger Cutter Heads --}}
                                <path d="M12 34c8-10 16-10 24 0s16 10 24 0 16-10 24 0" />
                                <path d="M84 34h12" stroke="var(--color-action)" />
                                <circle cx="104" cy="20" r="5" stroke="var(--color-action)" />
                                <path d="M98 34l12-5v10l-12-5Z" fill="var(--color-paper)" stroke="var(--color-action)" />
                                <path d="M99 48c4-3 8-3 12 0" stroke="var(--color-action)" />
                                <path d="M88 34l10-14M88 34l10 14" stroke-opacity="0.55" />
                            @else
                                {{-- Flow Test & Clean Workspace Kit --}}
                                <path d="M16 20h48v28H16" stroke-opacity="0.65" />
                                <path d="M24 30c6-4 12 4 18 0s12 4 18 0" stroke="var(--color-action)" />
                                <path d="M24 40c6-4 12 4 18 0s12 4 18 0" stroke-opacity="0.7" />
                                <circle cx="94" cy="34" r="16" />
                                <path d="M86 34l5 5 11-11" stroke="var(--color-action)" stroke-width="2.4" />
                            @endif
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold tabular-nums text-ink-muted">Perangkat {{ $numberLabel }}</p>
                        <p class="text-xs font-semibold text-accent-deep">{{ $equipment->category }}</p>
                    </div>
                </div>
            @endif

            <div class="flex flex-1 flex-col p-5 sm:p-6">
                <h3 class="font-display text-lg font-bold leading-[1.32] text-ink">{{ $equipment->name }}</h3>
                <p class="mt-2.5 text-sm leading-[1.68] text-ink-muted">{{ $equipment->short_description }}</p>

                @if (! empty($equipment->specs))
                    <ul class="mt-4 space-y-2 border-t border-hairline pt-4 text-xs leading-relaxed text-ink-muted">
                        @foreach ($equipment->specs as $spec)
                            <li class="flex items-start gap-2">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-moss" aria-hidden="true"></span>
                                <span>{{ $spec }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </article>
    @endforeach
</div>
