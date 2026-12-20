<x-layouts.admin title="Rating & Ulasan Nyata">
    <div class="border-b border-hairline pb-5">
        <h1 class="font-display text-2xl font-bold text-ink">Rating &amp; Ulasan Pelanggan Nyata</h1>
        <p class="mt-1 text-sm text-ink-muted">Catat hanya ulasan asli pelanggan dari Google Maps atau WhatsApp. Rata-rata bintang dan schema AggregateRating dihitung otomatis dari data nyata di sini.</p>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="siger-card p-5">
            <p class="text-xs text-ink-muted">Total Ulasan</p>
            <p class="mt-1 font-display text-2xl font-bold tabular-nums text-ink">{{ $stats['total'] }}</p>
        </div>
        <div class="siger-card p-5">
            <p class="text-xs text-ink-muted">Tayang di Publik</p>
            <p class="mt-1 font-display text-2xl font-bold tabular-nums text-status-success-text">{{ $stats['published'] }}</p>
        </div>
        <div class="siger-card p-5">
            <p class="text-xs text-ink-muted">Rata-rata Nyata</p>
            <p class="mt-1 font-display text-2xl font-bold tabular-nums text-accent-deep">
                {{ $stats['average'] !== null ? number_format((float) $stats['average'], 1).' / 5.0' : 'Belum ada' }}
            </p>
        </div>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.reviews.store') }}" class="siger-card space-y-4 p-6 lg:col-span-5 h-fit">
            @csrf
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">+ Catat Ulasan Pelanggan Nyata</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Dilarang membuat ulasan atau angka rating fiktif.</p>
            </div>

            <div>
                <label for="rev-name" class="siger-label">Nama Pelanggan (atau Inisial) <span class="text-status-danger-text">*</span></label>
                <input
                    id="rev-name"
                    name="customer_name"
                    type="text"
                    required
                    value="{{ old('customer_name') }}"
                    placeholder="Contoh: Ibu Rina / Pak Hendra"
                    class="siger-input @error('customer_name') siger-input-error @enderror"
                >
                @error('customer_name')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="rev-city" class="siger-label">Kabupaten / Kota</label>
                    <select id="rev-city" name="area_city_slug" class="siger-input">
                        <option value="">Lintas Lampung</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->city_slug }}" @selected(old('area_city_slug') === $city->city_slug)>{{ $city->city_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="rev-rating" class="siger-label">Rating Bintang <span class="text-status-danger-text">*</span></label>
                    <select id="rev-rating" name="rating" required class="siger-input">
                        @for ($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" @selected((int) old('rating', 5) === $r)>{{ $r }} Bintang</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div>
                <label for="rev-area-label" class="siger-label">Label Area Tampil <span class="text-status-danger-text">*</span></label>
                <input
                    id="rev-area-label"
                    name="area_label"
                    type="text"
                    required
                    value="{{ old('area_label') }}"
                    placeholder="Contoh: Kedaton, Bandar Lampung"
                    class="siger-input @error('area_label') siger-input-error @enderror"
                >
                @error('area_label')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="rev-source" class="siger-label">Sumber Ulasan <span class="text-status-danger-text">*</span></label>
                    <select id="rev-source" name="source" required class="siger-input">
                        <option value="google_maps" @selected(old('source', 'google_maps') === 'google_maps')>Google Maps</option>
                        <option value="whatsapp" @selected(old('source') === 'whatsapp')>WhatsApp Terverifikasi</option>
                        <option value="langsung" @selected(old('source') === 'langsung')>Ulasan Langsung</option>
                    </select>
                </div>
                <div>
                    <label for="rev-date" class="siger-label">Tanggal Ulasan</label>
                    <input id="rev-date" name="reviewed_at" type="date" value="{{ old('reviewed_at', now()->toDateString()) }}" class="siger-input">
                </div>
            </div>

            <div>
                <label for="rev-service" class="siger-label">Layanan Terkait</label>
                <select id="rev-service" name="service_slug" class="siger-input">
                    <option value="">Umum</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->slug }}" @selected(old('service_slug') === $service->slug)>{{ $service->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="rev-comment" class="siger-label">Isi Ulasan Asli <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="rev-comment"
                    name="comment"
                    rows="3"
                    required
                    placeholder="Kutipan ulasan asli dari pelanggan..."
                    class="siger-input @error('comment') siger-input-error @enderror"
                >{{ old('comment') }}</textarea>
                @error('comment')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="siger-check-card">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))>
                <span>Langsung tayangkan di halaman publik</span>
            </label>

            <x-ui.button type="submit" size="lg" class="w-full">
                Simpan Ulasan Nyata
            </x-ui.button>
        </form>

        <div class="space-y-4 lg:col-span-7">
            @forelse ($reviews as $review)
                <article class="siger-card p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold text-accent-deep">{{ str_repeat('★', $review->rating) }} &middot; {{ $review->sourceLabel() }}</p>
                            <h2 class="mt-1 font-display text-base font-bold text-ink">{{ $review->customer_name }}</h2>
                            <p class="text-xs text-ink-muted">{{ $review->area_label }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.reviews.toggle-publish', $review) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex min-h-[44px] items-center">
                                @if ($review->is_published)
                                    <x-status-badge variant="success" label="Tayang" />
                                @else
                                    <x-status-badge variant="contacted" label="Disembunyikan" />
                                @endif
                            </button>
                        </form>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-ink">“{{ $review->comment }}”</p>
                    <div class="mt-3 flex items-center justify-end gap-4 border-t border-hairline pt-3">
                        <a href="{{ route('admin.reviews.edit', $review) }}" class="inline-flex min-h-[36px] items-center text-xs font-semibold text-accent-deep underline underline-offset-4 hover:text-ink">Edit</a>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm-form data-confirm-message="Hapus ulasan dari '{{ $review->customer_name }}'?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-[36px] items-center text-xs font-semibold text-status-danger-text underline underline-offset-4">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="siger-card p-6 text-sm text-ink-muted">
                    Belum ada ulasan tercatat. Tambahkan ulasan asli dari pelanggan Google Maps atau WhatsApp untuk menampilkan rating nyata secara otomatis.
                </div>
            @endforelse

            <div>{{ $reviews->links() }}</div>
        </div>
    </div>
</x-layouts.admin>
