<x-layouts.admin :title="'Edit Dokumentasi: '.$documentation->title">
    <header class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-ink">Edit Dokumentasi Pekerjaan</h1>
            <p class="mt-1 text-sm text-ink-muted">
                Perbarui judul, lokasi, keterangan, ganti foto, atau aktifkan izin pelanggan agar arsip internal dapat diterbitkan ke publik.
            </p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.documentations.index')">
            &larr; Daftar Dokumentasi
        </x-ui.button>
    </header>

    <section class="siger-card mt-6 p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline pb-4">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">{{ $documentation->title }}</h2>
                <p class="mt-0.5 text-xs text-ink-muted">
                    Aturan privasi lapangan tetap berlaku: bebas wajah pelanggan, pelat nomor kendaraan, dan nomor rumah lengkap.
                </p>
            </div>
            <div>
                @if ($documentation->is_published && $documentation->has_customer_consent)
                    <x-status-badge variant="verified" label="Dokumentasi nyata berizin" />
                @elseif ($documentation->has_customer_consent)
                    <x-status-badge variant="new" label="Berizin (Arsip)" />
                @else
                    <x-status-badge variant="warning" label="Arsip Internal (Belum Izin)" />
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('admin.documentations.update', $documentation) }}" enctype="multipart/form-data" class="mt-5 grid gap-6 lg:grid-cols-12">
            @csrf
            @method('PUT')

            <div class="space-y-4 lg:col-span-7">
                <div>
                    <label for="doc-title" class="siger-label">Judul Dokumentasi <span class="text-status-danger-text">*</span></label>
                    <input
                        id="doc-title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $documentation->title) }}"
                        class="siger-input @error('title') siger-input-error @enderror"
                    >
                    @error('title')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="doc-service" class="siger-label">Kategori Layanan <span class="text-status-danger-text">*</span></label>
                        <select
                            id="doc-service"
                            name="service_slug"
                            class="siger-input @error('service_slug') siger-input-error @enderror"
                        >
                            @foreach ($services as $service)
                                <option value="{{ $service->slug }}" @selected(old('service_slug', $documentation->service_slug) === $service->slug)>{{ $service->name }}</option>
                            @endforeach
                        </select>
                        @error('service_slug')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="doc-area" class="siger-label">Kabupaten / Kota Lampung <span class="text-status-danger-text">*</span></label>
                        <select
                            id="doc-area"
                            name="area_slug"
                            class="siger-input @error('area_slug') siger-input-error @enderror"
                        >
                            @foreach ($cities as $city)
                                <option value="{{ $city->city_slug }}" @selected(old('area_slug', $documentation->area_slug) === $city->city_slug)>{{ $city->city_name }}</option>
                            @endforeach
                        </select>
                        @error('area_slug')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="doc-district" class="siger-label">Label Kecamatan Umum <span class="text-status-danger-text">*</span></label>
                        <input
                            id="doc-district"
                            name="district_label"
                            type="text"
                            required
                            value="{{ old('district_label', $documentation->district_label) }}"
                            class="siger-input @error('district_label') siger-input-error @enderror"
                        >
                        @error('district_label')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="doc-worked-at" class="siger-label">Tanggal Pengerjaan</label>
                        <input
                            id="doc-worked-at"
                            name="worked_at"
                            type="date"
                            value="{{ old('worked_at', $documentation->worked_at?->toDateString()) }}"
                            class="siger-input @error('worked_at') siger-input-error @enderror"
                        >
                        @error('worked_at')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="doc-caption" class="siger-label">Keterangan Pekerjaan <span class="text-status-danger-text">*</span></label>
                    <textarea
                        id="doc-caption"
                        name="caption"
                        rows="3"
                        required
                        class="siger-input @error('caption') siger-input-error @enderror"
                    >{{ old('caption', $documentation->caption) }}</textarea>
                    @error('caption')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label for="doc-ai" class="siger-check-card">
                    <input
                        id="doc-ai"
                        name="is_ai_illustration"
                        type="checkbox"
                        value="1"
                        @checked(old('is_ai_illustration', $documentation->is_ai_illustration))
                    >
                    <span>Media ini adalah <strong>Ilustrasi edukasi (bukan foto lapangan)</strong></span>
                </label>

                {{-- Kotak Consent Gate --}}
                <div class="border border-status-warning-border bg-status-warning-bg p-5 rounded-[var(--radius-card)]">
                    <p class="text-xs font-semibold uppercase tracking-wider text-status-warning-text">
                        Gerbang Persetujuan Pelanggan (Consent Gate)
                    </p>
                    <label for="has_customer_consent" class="mt-2.5 flex min-h-[44px] items-start gap-3 text-sm font-semibold text-ink">
                        <input
                            id="has_customer_consent"
                            name="has_customer_consent"
                            type="checkbox"
                            value="1"
                            data-consent-checkbox
                            @checked(old('has_customer_consent', $documentation->has_customer_consent))
                            class="mt-0.5 h-5 w-5 shrink-0 border border-border-control accent-action"
                        >
                        <span>
                            Pelanggan sudah menyetujui penayangan foto ini, dan gambar bebas wajah, alamat rumah lengkap, serta pelat nomor kendaraan.
                        </span>
                    </label>
                    <p data-consent-hint class="mt-2 text-xs text-status-warning-text">
                        Centang persetujuan pelanggan jika ingin menerbitkan foto arsip ini ke halaman publik.
                    </p>
                    @error('has_customer_consent')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3 pt-1">
                    <x-ui.button type="submit" variant="secondary" size="lg" name="publish_action" value="archive">
                        Simpan sebagai Arsip Internal
                    </x-ui.button>
                    <x-ui.button type="submit" size="lg" name="publish_action" value="publish" data-consent-publish-btn>
                        Simpan &amp; Terbitkan ke Publik
                    </x-ui.button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <x-admin.image-upload
                    id="doc-media"
                    name="media"
                    label="Ganti Foto Dokumentasi (Opsional)"
                    :current-url="asset('storage/'.ltrim($documentation->media_path, '/'))"
                    :current-alt="$documentation->title"
                    current-caption="Kosongkan jika tetap menggunakan foto tersimpan saat ini."
                />
            </div>
        </form>
    </section>
</x-layouts.admin>
