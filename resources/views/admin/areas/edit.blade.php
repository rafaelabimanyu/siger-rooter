<x-layouts.admin :title="'Edit Wilayah: '.$area->displayName()">
    @php
        $existingFaqs = is_array($area->faqs) && $area->faqs !== [] ? $area->faqs : [['question' => '', 'answer' => '']];
        $challengesText = is_array($area->local_challenges) ? implode("\n", $area->local_challenges) : '';
        $effectiveHero = $area->resolvedHeroImageUrl($parentCity);
        $heroCaption = $effectiveHero
            ? ($area->hero_image_path
                ? 'Menggunakan foto hero khusus wilayah ini.'
                : 'Mewarisi foto hero dari '.$parentCity?->city_name.'. Unggah foto baru untuk mengganti khusus kecamatan ini.')
            : null;
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Edit Wilayah: {{ $area->displayName() }}</h1>
            <p class="mt-1 text-sm text-ink-muted">Unggah/ganti foto hero khusus wilayah ini, sesuaikan profil saluran lokal, FAQ, zona ETA, dan status indexing.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <x-ui.button variant="secondary" :href="$area->publicUrl()" target="_blank" rel="noopener noreferrer">
                Lihat Halaman Publik
            </x-ui.button>
            <x-ui.button variant="secondary" :href="route('admin.areas.index', ['city' => $area->city_slug])">
                &larr; Daftar Area
            </x-ui.button>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.areas.update', $area) }}" enctype="multipart/form-data" class="mt-6 grid gap-8 lg:grid-cols-12" data-area-seo-form>
        @csrf
        @method('PUT')

        <div class="space-y-6 lg:col-span-8">
            {{-- Foto Hero Khusus Daerah/Kecamatan --}}
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Foto Hero Section Wilayah Ini</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">
                        Untuk kecamatan, jika dikosongkan akan otomatis mewarisi foto hero Kabupaten/Kota induknya.
                    </p>
                </div>

                <x-admin.image-upload
                    id="area-hero-image"
                    name="hero_image"
                    label="Foto Hero Wilayah"
                    aspect="aspect-[16/9]"
                    :current-url="$effectiveHero"
                    :current-alt="$area->hero_image_alt ?: $area->displayName()"
                    :current-caption="$heroCaption"
                    :remove-name="$area->hero_image_path ? 'remove_hero_image' : null"
                    remove-label="Hapus foto hero custom wilayah ini (kembali ke default)"
                />

                <div>
                    <label for="area-hero-alt" class="siger-label">Alt Text Foto Hero</label>
                    <input
                        id="area-hero-alt"
                        name="hero_image_alt"
                        type="text"
                        value="{{ old('hero_image_alt', $area->hero_image_alt) }}"
                        placeholder="Contoh: Penanganan saluran mampet di {{ $area->displayName() }}"
                        class="siger-input @error('hero_image_alt') siger-input-error @enderror"
                    >
                    @error('hero_image_alt')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Konten Lokal & Profil Layanan --}}
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Profil Layanan &amp; Konten Hiperlokal</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">Gunakan bahasa jujur dan spesifik sesuai karakteristik lingkungan setempat.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="area-zone" class="siger-label">Zona Estimasi Kedatangan <span class="text-status-danger-text">*</span></label>
                        <select id="area-zone" name="zone" class="siger-input @error('zone') siger-input-error @enderror">
                            @foreach ($etaZones as $zNum => $zInfo)
                                <option value="{{ $zNum }}" @selected((int) old('zone', $area->zone) === (int) $zNum)>
                                    Zona {{ $zNum }} ({{ $zInfo['eta'] }})
                                </option>
                            @endforeach
                        </select>
                        @error('zone')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="area-eta" class="siger-label">Override Label ETA (Opsional)</label>
                        <input
                            id="area-eta"
                            name="eta_label"
                            type="text"
                            value="{{ old('eta_label', $area->eta_label) }}"
                            placeholder="Kosongkan untuk ikut standar zona"
                            class="siger-input @error('eta_label') siger-input-error @enderror"
                        >
                        @error('eta_label')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="area-summary" class="siger-label">Ringkasan Singkat</label>
                    <textarea id="area-summary" name="summary" rows="2" class="siger-input @error('summary') siger-input-error @enderror">{{ old('summary', $area->summary) }}</textarea>
                    @error('summary')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="area-intro" class="siger-label">Paragraf Hero Lokal</label>
                    <textarea id="area-intro" name="intro" rows="3" class="siger-input @error('intro') siger-input-error @enderror">{{ old('intro', $area->intro) }}</textarea>
                    @error('intro')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="area-profile" class="siger-label">Profil Karakteristik Saluran Lokal</label>
                    <textarea id="area-profile" name="local_profile" rows="3" data-area-profile class="siger-input @error('local_profile') siger-input-error @enderror">{{ old('local_profile', $area->local_profile) }}</textarea>
                    @error('local_profile')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="area-challenges" class="siger-label">Daftar Kendala Khas Setempat (1 baris = 1 poin)</label>
                    <textarea id="area-challenges" name="local_challenges_text" rows="4" class="siger-input @error('local_challenges_text') siger-input-error @enderror">{{ old('local_challenges_text', $challengesText) }}</textarea>
                    <p class="siger-field-hint">Tulis satu poin kendala per baris agar tampil rapi pada blok profil wilayah.</p>
                    @error('local_challenges_text')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- FAQ Lokal --}}
            <div class="siger-card space-y-4 p-6" data-faq-repeater>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-3">
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">FAQ Khusus {{ $area->displayName() }}</h2>
                        <p class="mt-0.5 text-xs text-ink-muted">Otomatis membentuk schema FAQPage bila diisi.</p>
                    </div>
                    <x-ui.button variant="secondary" size="sm" data-faq-add>
                        + Tambah FAQ
                    </x-ui.button>
                </div>

                <div class="space-y-3" data-faq-list>
                    @foreach ($existingFaqs as $faqItem)
                        <div class="grid gap-2.5 border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]" data-faq-row>
                            <input type="text" name="faq_questions[]" value="{{ $faqItem['question'] ?? '' }}" placeholder="Pertanyaan lokal..." class="siger-input">
                            <textarea name="faq_answers[]" rows="2" placeholder="Jawaban singkat dan jujur..." class="siger-input">{{ $faqItem['answer'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Status &amp; SEO Lokal</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">Kontrol penayangan halaman dan indeksasi mesin pencari.</p>
                </div>

                <div class="space-y-2.5">
                    <label class="siger-check-card">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $area->is_active))>
                        <div>
                            <p class="font-semibold text-ink">Halaman Aktif (200 OK)</p>
                            <p class="text-xs text-ink-muted">Dapat diakses pengunjung dan dibagikan via WA.</p>
                        </div>
                    </label>

                    <label class="siger-check-card">
                        <input type="checkbox" name="is_indexable" value="1" @checked(old('is_indexable', $area->is_indexable))>
                        <div>
                            <p class="font-semibold text-ink">Indexable &amp; Masuk Sitemap XML</p>
                            <p class="text-xs text-ink-muted">Aktifkan hanya jika konten hiperlokal sudah matang.</p>
                        </div>
                    </label>
                </div>

                <div class="space-y-4 border-t border-hairline pt-4">
                    <div>
                        <label for="area-keyword" class="siger-label">Focus Keyword Lokal</label>
                        <input id="area-keyword" name="focus_keyword" type="text" value="{{ old('focus_keyword', $area->focus_keyword) }}" placeholder="Contoh: jasa saluran mampet {{ strtolower($area->shortLocationName()) }}" class="siger-input">
                    </div>
                    <div>
                        <label for="area-meta-title" class="siger-label">Meta Title (maks 58 kar)</label>
                        <input id="area-meta-title" name="meta_title" type="text" maxlength="70" value="{{ old('meta_title', $area->meta_title) }}" class="siger-input @error('meta_title') siger-input-error @enderror">
                        @error('meta_title')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="area-meta-desc" class="siger-label">Meta Description (maks 160 kar)</label>
                        <textarea id="area-meta-desc" name="meta_description" rows="3" maxlength="170" class="siger-input @error('meta_description') siger-input-error @enderror">{{ old('meta_description', $area->meta_description) }}</textarea>
                        @error('meta_description')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-ui.button type="submit" size="lg" class="w-full">
                    Simpan Perubahan Wilayah
                </x-ui.button>
            </div>
        </div>
    </form>
</x-layouts.admin>
