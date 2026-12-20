<x-layouts.admin :title="'Edit Peralatan: '.$equipment->name">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Edit Peralatan: {{ $equipment->name }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Perbarui detail teknis, spesifikasi, urutan tampil, dan foto asli peralatan.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.equipments.index')">
            &larr; Daftar Peralatan
        </x-ui.button>
    </div>

    <form method="POST" action="{{ route('admin.equipments.update', $equipment) }}" enctype="multipart/form-data" class="mt-6 grid gap-6 lg:grid-cols-12">
        @csrf
        @method('PUT')

        <div class="siger-card space-y-5 p-6 lg:col-span-7">
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">Detail Teknis Peralatan</h2>
            </div>

            <div>
                <label for="eq-name" class="siger-label">Nama Alat <span class="text-status-danger-text">*</span></label>
                <input
                    id="eq-name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $equipment->name) }}"
                    class="siger-input @error('name') siger-input-error @enderror"
                >
                @error('name')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="eq-cat" class="siger-label">Kategori <span class="text-status-danger-text">*</span></label>
                    <input
                        id="eq-cat"
                        name="category"
                        type="text"
                        required
                        value="{{ old('category', $equipment->category) }}"
                        class="siger-input @error('category') siger-input-error @enderror"
                    >
                    @error('category')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="eq-order" class="siger-label">Urutan Tampil</label>
                    <input
                        id="eq-order"
                        name="sort_order"
                        type="number"
                        min="0"
                        max="999"
                        value="{{ old('sort_order', $equipment->sort_order) }}"
                        class="siger-input @error('sort_order') siger-input-error @enderror"
                    >
                    @error('sort_order')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="eq-desc" class="siger-label">Deskripsi Singkat <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="eq-desc"
                    name="short_description"
                    rows="3"
                    required
                    class="siger-input @error('short_description') siger-input-error @enderror"
                >{{ old('short_description', $equipment->short_description) }}</textarea>
                @error('short_description')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="eq-specs" class="siger-label">Poin Spesifikasi (1 baris = 1 poin)</label>
                <textarea
                    id="eq-specs"
                    name="specs_text"
                    rows="4"
                    class="siger-input @error('specs_text') siger-input-error @enderror"
                >{{ old('specs_text', implode("\n", $equipment->specs ?? [])) }}</textarea>
                @error('specs_text')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="siger-card space-y-5 p-6 lg:col-span-5 h-fit">
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">Foto Unit &amp; Status</h2>
            </div>

            <x-admin.image-upload
                id="eq-img"
                name="image_file"
                label="Foto Unit Peralatan"
                :current-url="$equipment->imageUrl()"
                :current-alt="$equipment->image_alt ?: $equipment->name"
                remove-name="remove_image"
                remove-label="Hapus foto unit tersimpan"
            />

            <div>
                <label for="eq-alt" class="siger-label">Alt Text Foto</label>
                <input
                    id="eq-alt"
                    name="image_alt"
                    type="text"
                    value="{{ old('image_alt', $equipment->image_alt) }}"
                    placeholder="Contoh: {{ $equipment->name }} siap pakai"
                    class="siger-input @error('image_alt') siger-input-error @enderror"
                >
                @error('image_alt')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="siger-check-card">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $equipment->is_active))>
                <div>
                    <p class="font-semibold text-ink">Aktif ditampilkan</p>
                    <p class="text-xs text-ink-muted">Tampil di Beranda, /cara-kerja, dan halaman area.</p>
                </div>
            </label>

            <x-ui.button type="submit" size="lg" class="w-full">
                Simpan Perubahan
            </x-ui.button>
        </div>
    </form>
</x-layouts.admin>
