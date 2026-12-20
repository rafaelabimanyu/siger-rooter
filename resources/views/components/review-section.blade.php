@props([
    'reviewSummary',
    'locationName' => 'Provinsi Lampung',
    'waUrl' => null,
    'compact' => false,
])

@php
    $hasReviews = ($reviewSummary['count'] ?? 0) > 0;
    $resolvedWaUrl = $waUrl ?? app(\App\Support\WhatsAppBuilder::class)->url(null, $locationName);
@endphp

@if ($hasReviews)
    <div class="space-y-8">
        <div class="siger-card grid gap-6 p-6 sm:p-8 lg:grid-cols-12">
            <div class="lg:col-span-4 lg:border-r lg:border-hairline lg:pr-6">
                <x-ui.badge variant="accent">Rating Pelanggan Nyata</x-ui.badge>
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="font-display text-4xl font-bold tabular-nums text-ink">{{ number_format((float) $reviewSummary['average'], 1) }}</span>
                    <span class="text-sm font-medium text-ink-muted">/ 5.0</span>
                </div>
                <div class="mt-2 flex items-center gap-1 text-accent-deep" aria-label="Rata-rata {{ number_format((float) $reviewSummary['average'], 1) }} dari 5 bintang">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="h-4 w-4 {{ $i <= round((float) $reviewSummary['average']) ? 'fill-current' : 'fill-none stroke-current' }}" viewBox="0 0 20 20" aria-hidden="true">
                            <path d="M10 2.5l2.3 4.7 5.2.8-3.8 3.6.9 5.2L10 14.3l-4.6 2.5.9-5.2-3.8-3.6 5.2-.8L10 2.5Z"/>
                        </svg>
                    @endfor
                </div>
                <p class="mt-2.5 text-xs leading-relaxed text-ink-muted">
                    Dihitung dari <strong>{{ $reviewSummary['count'] }} ulasan terverifikasi</strong> di {{ $reviewSummary['scope_label'] }}.
                </p>
            </div>

            <div class="space-y-2.5 lg:col-span-5 lg:border-r lg:border-hairline lg:pr-6">
                <p class="text-xs font-semibold text-ink-muted">Distribusi Bintang</p>
                @foreach ($reviewSummary['distribution'] as $row)
                    <div class="flex items-center gap-3 text-xs text-ink-muted">
                        <span class="w-16 shrink-0 font-medium text-ink">{{ $row['stars'] }} bintang</span>
                        <div class="h-2 flex-1 overflow-hidden bg-sand-soft rounded-[var(--radius-tag)]">
                            <div class="h-full bg-moss" style="width: {{ $row['percent'] }}%"></div>
                        </div>
                        <span class="w-10 shrink-0 text-right font-semibold tabular-nums text-ink">{{ $row['percent'] }}%</span>
                    </div>
                @endforeach
            </div>

            <div class="flex flex-col justify-between gap-4 lg:col-span-3">
                <p class="text-xs leading-relaxed text-ink-muted">
                    Seluruh ulasan berasal dari pelanggan nyata setelah uji aliran selesai tanpa manipulasi rating.
                </p>
                <x-ui.button
                    variant="secondary"
                    size="sm"
                    :href="config('siger.contact.maps_url')"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Lihat Profil Google Maps
                </x-ui.button>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($reviewSummary['reviews'] as $review)
                <article class="siger-card flex flex-col justify-between p-6">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs text-ink-muted">
                            <span class="font-semibold text-accent-deep">{{ str_repeat('★', $review->rating) }}</span>
                            <span>{{ $review->sourceLabel() }}</span>
                        </div>
                        <p class="mt-3 text-sm leading-[1.7] text-ink">&ldquo;{{ $review->comment }}&rdquo;</p>
                    </div>
                    <div class="mt-4 border-t border-hairline pt-3 text-xs text-ink-muted">
                        <p class="font-semibold text-ink">{{ $review->customer_name }}</p>
                        <p class="mt-0.5">
                            {{ $review->area_label }}
                            @if ($review->reviewed_at)
                                &middot; {{ $review->reviewed_at->locale('id')->translatedFormat('d M Y') }}
                            @endif
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@elseif ($compact)
    <div class="siger-card flex h-full flex-col justify-between p-6 sm:p-7">
        <div>
            <x-ui.badge variant="accent">Kebijakan Ulasan Jujur</x-ui.badge>
            <h3 class="mt-3 font-display text-xl font-bold leading-snug text-ink">
                Ulasan Pelanggan {{ $locationName }} Tanpa Rating Buatan
            </h3>
            <p class="mt-2.5 max-w-[58ch] text-sm leading-[1.7] text-ink-muted">
                Siger Rooter tidak memasang skor bintang palsu maupun testimoni fiktif. Setiap ulasan pelanggan nyata di {{ $locationName }} tampil otomatis setelah uji aliran selesai dan diverifikasi tim.
            </p>
        </div>
        <div class="mt-6 flex flex-wrap gap-3 border-t border-hairline pt-5">
            <x-ui.button
                variant="secondary"
                size="sm"
                :href="config('siger.contact.maps_url')"
                target="_blank"
                rel="noopener noreferrer"
            >
                Cek Profil Google Maps
                <span class="sr-only"> (buka di tab baru)</span>
            </x-ui.button>
            <x-ui.button
                size="sm"
                :href="$resolvedWaUrl"
                target="_blank"
                rel="noopener noreferrer"
                data-wa-cta="review_empty_wa"
            >
                Tanya Estimasi WA
                <span class="sr-only"> (buka WhatsApp di tab baru)</span>
            </x-ui.button>
        </div>
    </div>
@else
    <div class="siger-card grid gap-6 p-6 sm:p-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-8">
            <x-ui.badge variant="accent">Kebijakan Ulasan Jujur</x-ui.badge>
            <h3 class="mt-3 font-display text-xl font-bold text-ink">
                Ulasan Pelanggan {{ $locationName }} Ditampilkan Hanya dari Pengalaman Nyata
            </h3>
            <p class="mt-2.5 max-w-[64ch] text-sm leading-[1.7] text-ink-muted">
                Siger Rooter tidak memasang skor bintang buatan atau testimoni fiktif. Ulasan terverifikasi yang masuk dari pelanggan di {{ $locationName }} maupun wilayah Lampung lainnya akan muncul otomatis di bagian ini setelah diverifikasi operator.
            </p>
        </div>
        <div class="flex flex-col gap-2.5 sm:flex-row lg:col-span-4 lg:flex-col">
            <x-ui.button
                variant="secondary"
                :href="config('siger.contact.maps_url')"
                target="_blank"
                rel="noopener noreferrer"
                class="w-full"
            >
                Cek Google Maps Siger Rooter
                <span class="sr-only"> (buka di tab baru)</span>
            </x-ui.button>
            <x-ui.button
                :href="$resolvedWaUrl"
                target="_blank"
                rel="noopener noreferrer"
                data-wa-cta="review_empty_wa"
                class="w-full"
            >
                Tanya Estimasi WA
                <span class="sr-only"> (buka WhatsApp di tab baru)</span>
            </x-ui.button>
        </div>
    </div>
@endif
