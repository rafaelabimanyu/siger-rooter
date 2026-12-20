<x-layouts.admin :title="'Edit Ulasan: '.$review->customer_name">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Edit Ulasan Pelanggan</h1>
            <p class="mt-1 text-sm text-ink-muted">Perbaiki ejaan nama, lokasi, sumber, atau status penayangan ulasan asli pelanggan.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.reviews.index')">
            &larr; Daftar Ulasan
        </x-ui.button>
    </div>

    <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="siger-card mt-6 max-w-2xl space-y-5 p-6">
        @csrf
        @method('PUT')

        <div>
            <label for="rev-name" class="siger-label">Nama Pelanggan (atau Inisial) <span class="text-status-danger-text">*</span></label>
            <input
                id="rev-name"
                name="customer_name"
                type="text"
                required
                value="{{ old('customer_name', $review->customer_name) }}"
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
                        <option value="{{ $city->city_slug }}" @selected(old('area_city_slug', $review->area_city_slug) === $city->city_slug)>{{ $city->city_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="rev-rating" class="siger-label">Rating Bintang <span class="text-status-danger-text">*</span></label>
                <select id="rev-rating" name="rating" required class="siger-input">
                    @for ($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" @selected((int) old('rating', $review->rating) === $r)>{{ $r }} Bintang</option>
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
                value="{{ old('area_label', $review->area_label) }}"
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
                    <option value="google_maps" @selected(old('source', $review->source) === 'google_maps')>Google Maps</option>
                    <option value="whatsapp" @selected(old('source', $review->source) === 'whatsapp')>WhatsApp Terverifikasi</option>
                    <option value="langsung" @selected(old('source', $review->source) === 'langsung')>Ulasan Langsung</option>
                </select>
            </div>
            <div>
                <label for="rev-date" class="siger-label">Tanggal Ulasan</label>
                <input id="rev-date" name="reviewed_at" type="date" value="{{ old('reviewed_at', $review->reviewed_at?->toDateString()) }}" class="siger-input">
            </div>
        </div>

        <div>
            <label for="rev-service" class="siger-label">Layanan Terkait</label>
            <select id="rev-service" name="service_slug" class="siger-input">
                <option value="">Umum</option>
                @foreach ($services as $service)
                    <option value="{{ $service->slug }}" @selected(old('service_slug', $review->service_slug) === $service->slug)>{{ $service->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="rev-comment" class="siger-label">Isi Ulasan Asli <span class="text-status-danger-text">*</span></label>
            <textarea
                id="rev-comment"
                name="comment"
                rows="4"
                required
                class="siger-input @error('comment') siger-input-error @enderror"
            >{{ old('comment', $review->comment) }}</textarea>
            @error('comment')
                <p class="siger-field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="siger-check-card">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $review->is_published))>
            <span>Tayangkan di halaman publik</span>
        </label>

        <div class="flex flex-wrap gap-3">
            <x-ui.button type="submit" size="lg">
                Simpan Perubahan Ulasan
            </x-ui.button>
            <x-ui.button variant="secondary" size="lg" :href="route('admin.reviews.index')">
                Batal
            </x-ui.button>
        </div>
    </form>
</x-layouts.admin>
