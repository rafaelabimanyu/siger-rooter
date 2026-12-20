<x-layouts.admin title="Dokumentasi Berizin">
    <header class="border-b border-hairline pb-5">
        <h1 class="font-display text-2xl font-bold tracking-tight text-ink">Dokumentasi &amp; Consent Gate</h1>
        <p class="mt-1 text-sm text-ink-muted">
            Unggah dokumentasi pekerjaan lapangan. Foto tanpa persetujuan pelanggan wajib disimpan sebagai Arsip Internal dan tidak pernah tayang ke publik.
        </p>
    </header>

    <section class="siger-card mt-6 p-6" aria-labelledby="upload-doc-heading">
        <div class="border-b border-hairline pb-4">
            <h2 id="upload-doc-heading" class="font-display text-lg font-bold text-ink">Unggah Dokumentasi Pekerjaan</h2>
            <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                Aturan privasi lapangan: pastikan foto bebas wajah pelanggan, pelat nomor kendaraan, dan nomor rumah lengkap.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.documentations.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-6 lg:grid-cols-12">
            @csrf

            <div class="space-y-4 lg:col-span-7">
                <div>
                    <label for="doc-title" class="siger-label">Judul Dokumentasi <span class="text-status-danger-text">*</span></label>
                    <input
                        id="doc-title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title') }}"
                        placeholder="Contoh: Pembersihan Kitchen Sink Ruko"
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
                                <option value="{{ $service->slug }}" @selected(old('service_slug') === $service->slug)>{{ $service->name }}</option>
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
                                <option value="{{ $city->city_slug }}" @selected(old('area_slug') === $city->city_slug)>{{ $city->city_name }}</option>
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
                            value="{{ old('district_label') }}"
                            placeholder="Contoh: Kedaton, Bandar Lampung"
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
                            value="{{ old('worked_at', now()->toDateString()) }}"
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
                        placeholder="Contoh: Pembersihan sumbatan kerak lemak dengan kabel spiral mesin rooter RIDGID hingga aliran lancar."
                        class="siger-input @error('caption') siger-input-error @enderror"
                    >{{ old('caption') }}</textarea>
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
                        @checked(old('is_ai_illustration'))
                    >
                    <span>Media ini adalah <strong>Ilustrasi edukasi (bukan foto lapangan)</strong></span>
                </label>

                {{-- Kotak Consent Gate (default unchecked) --}}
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
                            @checked(old('has_customer_consent'))
                            class="mt-0.5 h-5 w-5 shrink-0 border border-border-control accent-action"
                        >
                        <span>
                            Pelanggan sudah menyetujui penayangan foto ini, dan gambar bebas wajah, alamat rumah lengkap, serta pelat nomor kendaraan.
                        </span>
                    </label>
                    <p data-consent-hint class="mt-2 text-xs text-status-warning-text">
                        Kotak izin belum dicentang: tombol Terbitkan ke Publik dikunci oleh validasi sistem; simpan sebagai Arsip Internal terlebih dahulu.
                    </p>
                    @error('has_customer_consent')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3 pt-1">
                    <x-ui.button type="submit" variant="secondary" size="lg" name="publish_action" value="archive">
                        Simpan Arsip Internal
                    </x-ui.button>
                    <x-ui.button type="submit" size="lg" name="publish_action" value="publish" data-consent-publish-btn>
                        Terbitkan ke Publik
                    </x-ui.button>
                </div>
            </div>

            <div class="lg:col-span-5">
                <x-admin.image-upload
                    id="doc-media"
                    name="media"
                    label="Berkas Foto Dokumentasi"
                    :required="true"
                />
            </div>
        </form>
    </section>

    <section class="mt-8" aria-label="Daftar Rekaman Dokumentasi">
        <h2 class="font-display text-xl font-bold text-ink">Daftar Rekaman Dokumentasi</h2>

        @if ($documentations->count() > 0)
            <div class="mt-4 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($documentations as $doc)
                    <article class="siger-card flex flex-col justify-between overflow-hidden">
                        <div>
                            <img
                                src="{{ asset('storage/'.ltrim($doc->media_path, '/')) }}"
                                width="{{ $doc->media_width }}"
                                height="{{ $doc->media_height }}"
                                alt="{{ $doc->title }}"
                                loading="lazy"
                                decoding="async"
                                class="h-48 w-full object-cover bg-sand-soft"
                            >
                            <div class="p-5 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($doc->is_published && $doc->has_customer_consent)
                                        <x-status-badge variant="verified" label="Dokumentasi nyata berizin" />
                                    @elseif ($doc->has_customer_consent)
                                        <x-status-badge variant="new" label="Berizin (Arsip)" />
                                    @else
                                        <x-status-badge variant="warning" label="Arsip Internal (Belum Izin)" />
                                    @endif
                                </div>

                                <h3 class="font-display text-base font-bold text-ink">{{ $doc->title }}</h3>
                                <p class="text-xs font-semibold text-accent-deep">{{ $doc->district_label }}</p>
                                <p class="text-sm leading-relaxed text-ink-muted">{{ $doc->caption }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 border-t border-hairline bg-ground p-4">
                            <x-ui.button variant="secondary" size="sm" :href="route('admin.documentations.edit', $doc)">
                                Edit
                            </x-ui.button>

                            @if ($doc->has_customer_consent && ! $doc->is_published)
                                <form method="POST" action="{{ route('admin.documentations.publish', $doc) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-ui.button type="submit" size="sm">
                                        Terbitkan
                                    </x-ui.button>
                                </form>
                            @endif

                            @if ($doc->has_customer_consent || $doc->is_published)
                                <form
                                    method="POST"
                                    action="{{ route('admin.documentations.revoke', $doc) }}"
                                    data-confirm-form
                                    data-confirm-message="Cabut izin dokumentasi '{{ $doc->title }}'? Foto akan langsung hilang dari halaman publik."
                                >
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="inline-flex min-h-[44px] items-center border border-status-warning-border bg-status-warning-bg px-3.5 py-2 text-xs font-semibold text-status-warning-text transition-colors hover:opacity-90 rounded-[var(--radius-button)]"
                                    >
                                        Cabut Izin
                                    </button>
                                </form>
                            @endif

                            <form
                                method="POST"
                                action="{{ route('admin.documentations.destroy', $doc) }}"
                                data-confirm-form
                                data-confirm-message="Hapus permanen foto '{{ $doc->title }}' dari arsip dan server?"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[44px] items-center border border-status-danger-border bg-status-danger-bg px-3.5 py-2 text-xs font-semibold text-status-danger-text transition-colors hover:opacity-90 rounded-[var(--radius-button)]"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $documentations->links() }}
            </div>
        @else
            <div class="siger-card mt-4 p-8 text-center">
                <p class="text-sm text-ink-muted">Belum ada dokumentasi yang diunggah. Gunakan formulir di atas untuk mengunggah foto lapangan.</p>
            </div>
        @endif
    </section>
</x-layouts.admin>
