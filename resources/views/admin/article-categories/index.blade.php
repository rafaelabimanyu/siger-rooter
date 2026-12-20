<x-layouts.admin title="Topik & Subtopik Artikel">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Topik &amp; Subtopik Artikel</h1>
            <p class="mt-1 text-sm text-ink-muted">Kelola struktur klaster topik edukasi dan subtopik filter di halaman /artikel.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.articles.index')">
            &larr; Kembali ke Artikel
        </x-ui.button>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-12">
        {{-- Add Category & Subcategory Forms --}}
        <div class="space-y-6 lg:col-span-5">
            <form method="POST" action="{{ route('admin.article-categories.store') }}" class="siger-card space-y-4 p-6">
                @csrf
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Tambah Topik Utama</h2>
                </div>
                <div>
                    <label for="cat-name" class="siger-label">Nama Topik <span class="text-status-danger-text">*</span></label>
                    <input
                        id="cat-name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        placeholder="Contoh: Edukasi Saluran Rumah"
                        class="siger-input @error('name') siger-input-error @enderror"
                    >
                    @error('name')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="cat-desc" class="siger-label">Deskripsi Singkat</label>
                    <textarea
                        id="cat-desc"
                        name="description"
                        rows="2"
                        placeholder="Penjelasan singkat klaster topik ini..."
                        class="siger-input @error('description') siger-input-error @enderror"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <x-ui.button type="submit" class="w-full">
                    Simpan Topik
                </x-ui.button>
            </form>

            <form method="POST" action="{{ route('admin.article-subcategories.store') }}" class="siger-card space-y-4 p-6">
                @csrf
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Tambah Subtopik</h2>
                </div>
                <div>
                    <label for="sub-cat" class="siger-label">Induk Topik <span class="text-status-danger-text">*</span></label>
                    <select id="sub-cat" name="category_id" required class="siger-input @error('category_id') siger-input-error @enderror">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((string) old('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="sub-name" class="siger-label">Nama Subtopik <span class="text-status-danger-text">*</span></label>
                    <input
                        id="sub-name"
                        name="name"
                        type="text"
                        required
                        placeholder="Contoh: Wastafel &amp; Grease Trap"
                        class="siger-input"
                    >
                </div>
                <x-ui.button type="submit" variant="moss" class="w-full">
                    Simpan Subtopik
                </x-ui.button>
            </form>
        </div>

        {{-- Existing Tree --}}
        <div class="space-y-4 lg:col-span-7">
            @foreach ($categories as $cat)
                <div class="siger-card p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-lg font-bold text-ink">{{ $cat->name }}</h2>
                            <p class="text-xs text-ink-muted">/{{ $cat->slug }} &middot; {{ $cat->articles_count }} artikel</p>
                            @if ($cat->description)
                                <p class="mt-1.5 text-xs text-ink-muted">{{ $cat->description }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.article-categories.destroy', $cat) }}" data-confirm-form data-confirm-message="Hapus topik '{{ $cat->name }}' beserta seluruh subtopiknya?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-[36px] items-center text-xs font-semibold text-status-danger-text underline underline-offset-4">Hapus</button>
                        </form>
                    </div>

                    <ul class="mt-4 divide-y divide-hairline border-t border-hairline text-sm">
                        @forelse ($cat->subcategories as $sub)
                            <li class="flex items-center justify-between py-2.5">
                                <span>
                                    <span class="font-medium text-ink">{{ $sub->name }}</span>
                                    <span class="ml-2 text-xs text-ink-muted">({{ $sub->articles_count }} artikel)</span>
                                </span>
                                <form method="POST" action="{{ route('admin.article-subcategories.destroy', $sub) }}" data-confirm-form data-confirm-message="Hapus subtopik '{{ $sub->name }}'?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex min-h-[36px] items-center text-xs text-status-danger-text underline underline-offset-4">Hapus</button>
                                </form>
                            </li>
                        @empty
                            <li class="py-2.5 text-xs text-ink-muted">Belum ada subtopik.</li>
                        @endforelse
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.admin>
