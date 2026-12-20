<x-layouts.admin title="Peralatan RIDGID">
    <div class="border-b border-hairline pb-5">
        <h1 class="font-display text-2xl font-bold text-ink">Peralatan Lapangan Terkonfirmasi</h1>
        <p class="mt-1 text-sm text-ink-muted">Hanya tampilkan peralatan nyata yang dimiliki tim Siger Rooter. Foto peralatan dapat diunggah langsung dengan pratinjau instan di sini.</p>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-12">
        <form method="POST" action="{{ route('admin.equipments.store') }}" enctype="multipart/form-data" class="siger-card space-y-4 p-6 lg:col-span-5 h-fit">
            @csrf
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-base font-bold text-ink">+ Tambah Peralatan Nyata</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Jangan mencantumkan peralatan yang belum dimiliki seperti CCTV pipa atau Hydro Jetting.</p>
            </div>

            <div>
                <label for="eq-name" class="siger-label">Nama Alat <span class="text-status-danger-text">*</span></label>
                <input
                    id="eq-name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name') }}"
                    placeholder="Contoh: Mesin Rooter Spiral RIDGID"
                    class="siger-input @error('name') siger-input-error @enderror"
                >
                @error('name')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="eq-cat" class="siger-label">Kategori <span class="text-status-danger-text">*</span></label>
                <input
                    id="eq-cat"
                    name="category"
                    type="text"
                    required
                    value="{{ old('category') }}"
                    placeholder="Contoh: Unit Utama Mekanis"
                    class="siger-input @error('category') siger-input-error @enderror"
                >
                @error('category')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="eq-desc" class="siger-label">Deskripsi Singkat <span class="text-status-danger-text">*</span></label>
                <textarea
                    id="eq-desc"
                    name="short_description"
                    rows="3"
                    required
                    placeholder="Fungsi utama alat di lapangan..."
                    class="siger-input @error('short_description') siger-input-error @enderror"
                >{{ old('short_description') }}</textarea>
                @error('short_description')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="eq-specs" class="siger-label">Poin Spesifikasi (1 baris = 1 poin)</label>
                <textarea
                    id="eq-specs"
                    name="specs_text"
                    rows="3"
                    placeholder="Metode mekanis tanpa kimia&#10;Aman untuk pipa PVC"
                    class="siger-input @error('specs_text') siger-input-error @enderror"
                >{{ old('specs_text') }}</textarea>
                @error('specs_text')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            <x-admin.image-upload
                id="eq-img"
                name="image_file"
                label="Foto Unit (Opsional)"
            />

            <div>
                <label for="eq-alt" class="siger-label">Alt Text Foto (Opsional)</label>
                <input
                    id="eq-alt"
                    name="image_alt"
                    type="text"
                    value="{{ old('image_alt') }}"
                    placeholder="Deskripsi singkat foto unit..."
                    class="siger-input"
                >
            </div>

            <x-ui.button type="submit" size="lg" class="w-full">
                Simpan Peralatan
            </x-ui.button>
        </form>

        <div class="space-y-4 lg:col-span-7">
            @forelse ($equipments as $equipment)
                <article class="siger-card flex flex-col gap-4 p-5 sm:flex-row">
                    <div class="h-32 w-full shrink-0 overflow-hidden border border-hairline bg-sand-soft sm:w-44 rounded-[var(--radius-button)]">
                        @if ($equipment->imageUrl())
                            <img src="{{ $equipment->imageUrl() }}" width="320" height="224" alt="{{ $equipment->image_alt ?: $equipment->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center p-3 text-center text-xs text-ink-muted">Belum ada foto unggahan</div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col justify-between">
                        <div>
                            <p class="text-xs font-semibold text-accent-deep">{{ $equipment->category }}</p>
                            <h2 class="mt-0.5 font-display text-base font-bold text-ink">{{ $equipment->name }}</h2>
                            <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $equipment->short_description }}</p>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-hairline pt-3 text-xs font-semibold">
                            <a href="{{ route('admin.equipments.edit', $equipment) }}" class="inline-flex min-h-[36px] items-center text-accent-deep underline underline-offset-4 hover:text-ink">Edit &amp; Unggah Foto</a>
                            <form method="POST" action="{{ route('admin.equipments.destroy', $equipment) }}" data-confirm-form data-confirm-message="Hapus peralatan '{{ $equipment->name }}'?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex min-h-[36px] items-center text-status-danger-text underline underline-offset-4">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="siger-card p-8 text-center text-sm text-ink-muted">
                    Belum ada peralatan tercatat. Tambahkan unit RIDGID melalui formulir di samping.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.admin>
