<x-layouts.admin :title="'Edit Layanan: '.$service->name">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Edit Layanan: {{ $service->name }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Slug URL tetap dikunci di /layanan/{{ $service->slug }} agar konsisten dengan struktur SEO permanen.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.services.index')">
            &larr; Daftar Layanan
        </x-ui.button>
    </div>

    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-12">
        @csrf
        @method('PUT')

        <div class="siger-card space-y-5 p-6 lg:col-span-8">
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">Informasi &amp; Deskripsi Layanan</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Ditampilkan di Beranda, /layanan, dan seluruh halaman wilayah Lampung.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="svc-name" class="siger-label">Nama Layanan <span class="text-status-danger-text">*</span></label>
                    <input
                        id="svc-name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name', $service->name) }}"
                        @error('name') aria-invalid="true" @enderror
                        class="siger-input @error('name') siger-input-error @enderror"
                    >
                    @error('name')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="svc-short" class="siger-label">Nama Ringkas <span class="text-status-danger-text">*</span></label>
                    <input
                        id="svc-short"
                        name="short_name"
                        type="text"
                        required
                        value="{{ old('short_name', $service->short_name) }}"
                        @error('short_name') aria-invalid="true" @enderror
                        class="siger-input @error('short_name') siger-input-error @enderror"
                    >
                    @error('short_name')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="svc-summary" class="siger-label">Ringkasan Layanan <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="svc-summary"
                    name="summary"
                    rows="3"
                    required
                    @error('summary') aria-invalid="true" @enderror
                    class="siger-input @error('summary') siger-input-error @enderror"
                >{{ old('summary', $service->summary) }}</textarea>
                @error('summary')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="svc-ideal" class="siger-label">Cocok Untuk <span class="text-status-danger-text">*</span></label>
                <input
                    id="svc-ideal"
                    name="ideal_for"
                    type="text"
                    required
                    value="{{ old('ideal_for', $service->ideal_for) }}"
                    @error('ideal_for') aria-invalid="true" @enderror
                    class="siger-input @error('ideal_for') siger-input-error @enderror"
                >
                @error('ideal_for')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="svc-process" class="siger-label">Proses Penanganan <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="svc-process"
                    name="process_summary"
                    rows="3"
                    required
                    @error('process_summary') aria-invalid="true" @enderror
                    class="siger-input @error('process_summary') siger-input-error @enderror"
                >{{ old('process_summary', $service->process_summary) }}</textarea>
                @error('process_summary')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="svc-symptoms" class="siger-label">Gejala Umum (1 baris = 1 poin) <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="svc-symptoms"
                    name="symptoms_text"
                    rows="5"
                    required
                    @error('symptoms_text') aria-invalid="true" @enderror
                    class="siger-input @error('symptoms_text') siger-input-error @enderror"
                >{{ old('symptoms_text', implode("\n", $service->symptoms ?? [])) }}</textarea>
                <p class="siger-field-hint">Tulis satu gejala per baris agar tampil rapi sebagai daftar bullet di halaman detail layanan.</p>
                @error('symptoms_text')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="siger-card space-y-5 p-6 lg:col-span-4 h-fit">
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">Foto Kartu &amp; Status</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Gunakan foto pengerjaan mekanis atau ilustrasi bersih tanpa logo pihak lain.</p>
            </div>

            <x-admin.image-upload
                id="svc-image"
                name="image_file"
                label="Foto Kartu Layanan"
                :current-url="$service->imageUrl()"
                :current-alt="$service->image_alt ?: $service->name"
                remove-name="remove_image"
                remove-label="Hapus foto unggahan (kembali ke ikon skematik)"
            />

            <div>
                <label for="svc-alt" class="siger-label">Alt Text Foto (SEO &amp; Aksesibilitas)</label>
                <input
                    id="svc-alt"
                    name="image_alt"
                    type="text"
                    value="{{ old('image_alt', $service->image_alt) }}"
                    placeholder="Contoh: Penanganan {{ strtolower($service->short_name) }} mekanis RIDGID"
                    class="siger-input @error('image_alt') siger-input-error @enderror"
                >
                @error('image_alt')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2.5 border-t border-hairline pt-4">
                <label class="siger-check-card">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
                    <div>
                        <p class="font-semibold text-ink">Aktif ditampilkan</p>
                        <p class="text-xs text-ink-muted">Layanan muncul di beranda, indeks layanan, dan seluruh area.</p>
                    </div>
                </label>

                <label class="siger-check-card">
                    <input type="checkbox" name="is_ai_illustration" value="1" @checked(old('is_ai_illustration', $service->is_ai_illustration))>
                    <div>
                        <p class="font-semibold text-ink">Labeli sebagai ilustrasi</p>
                        <p class="text-xs text-ink-muted">Centang bila foto bukan dokumentasi lapangan langsung.</p>
                    </div>
                </label>
            </div>

            <x-ui.button type="submit" size="lg" class="w-full">
                Simpan Layanan
            </x-ui.button>
        </div>
    </form>
</x-layouts.admin>
