<x-layouts.admin :title="$isEdit ? 'Edit Artikel' : 'Tulis Artikel Baru'">
    @php
        $initialHtml = old('body_html', $article->body_html);
        if (($initialHtml === null || trim((string) $initialHtml) === '') && trim((string) $article->body_markdown) !== '') {
            $initialHtml = app(\App\Support\MarkdownRenderer::class)->toHtml((string) $article->body_markdown);
        }
        $existingFaqs = is_array($article->faqs) && $article->faqs !== [] ? $article->faqs : [['question' => '', 'answer' => '']];
        $subcategoriesMap = $categories->mapWithKeys(static fn ($cat): array => [
            $cat->id => $cat->subcategories->map(static fn ($sub): array => [
                'id' => $sub->id,
                'name' => $sub->name,
            ])->values()->all(),
        ]);
        $coverUrl = $article->cover_image_path
            ? asset('storage/'.ltrim($article->cover_image_path, '/'))
            : null;
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">
                {{ $isEdit ? 'Edit Artikel (TinyMCE 7)' : 'Tulis Artikel Baru (TinyMCE 7)' }}
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Editor WYSIWYG TinyMCE 7 + sanitasi HTML server ketat + Jawaban Singkat GEO + Checklist Skor SEO real-time.
            </p>
        </div>
        <x-ui.button variant="secondary" :href="route('admin.articles.index')">
            &larr; Daftar Artikel
        </x-ui.button>
    </div>

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
        enctype="multipart/form-data"
        class="mt-6 grid gap-8 lg:grid-cols-12"
        data-article-editor
        data-subcategories-map='@json($subcategoriesMap)'
        data-upload-url="{{ route('admin.articles.upload-image') }}"
        data-csrf="{{ csrf_token() }}"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="space-y-6 lg:col-span-8">
            {{-- 1. Judul, Slug & Topik/Subtopik --}}
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Identitas &amp; Taksonomi Artikel</h2>
                </div>

                <div>
                    <label for="article-title" class="siger-label">Judul Artikel (H1) <span class="text-status-danger-text">*</span></label>
                    <input
                        id="article-title"
                        name="title"
                        type="text"
                        required
                        value="{{ old('title', $article->title) }}"
                        data-editor-title
                        class="siger-input @error('title') siger-input-error @enderror"
                    >
                    @error('title')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="article-slug" class="siger-label">Slug URL Kanonik</label>
                        <input
                            id="article-slug"
                            name="slug"
                            type="text"
                            value="{{ old('slug', $article->slug) }}"
                            data-editor-slug
                            placeholder="Otomatis dibersihkan dari akhiran -copy/-salin"
                            class="siger-input @error('slug') siger-input-error @enderror"
                        >
                        @error('slug')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="article-focus-keyword" class="siger-label">Focus Keyword SEO</label>
                        <input
                            id="article-focus-keyword"
                            name="focus_keyword"
                            type="text"
                            value="{{ old('focus_keyword', $article->focus_keyword) }}"
                            data-editor-keyword
                            placeholder="Contoh: cara mengatasi wastafel mampet lemak"
                            class="siger-input @error('focus_keyword') siger-input-error @enderror"
                        >
                        @error('focus_keyword')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="article-category" class="siger-label">Topik Utama</label>
                        <select
                            id="article-category"
                            name="category_id"
                            data-editor-category
                            class="siger-input @error('category_id') siger-input-error @enderror"
                        >
                            <option value="">Pilih Topik</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id', $article->category_id) === (string) $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="article-subcategory" class="siger-label">Subtopik</label>
                        <select
                            id="article-subcategory"
                            name="subcategory_id"
                            data-editor-subcategory
                            data-selected="{{ old('subcategory_id', $article->subcategory_id) }}"
                            class="siger-input @error('subcategory_id') siger-input-error @enderror"
                        >
                            <option value="">Pilih Subtopik</option>
                        </select>
                        @error('subcategory_id')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="article-service" class="siger-label">Layanan Terkait (Internal Link)</label>
                        <select
                            id="article-service"
                            name="related_service_slug"
                            data-editor-service
                            class="siger-input @error('related_service_slug') siger-input-error @enderror"
                        >
                            <option value="">Tidak dikaitkan</option>
                            @foreach ($services as $svc)
                                <option value="{{ $svc->slug }}" @selected(old('related_service_slug', $article->related_service_slug) === $svc->slug)>
                                    {{ $svc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="article-area" class="siger-label">Kabupaten / Kota Lampung Terkait</label>
                        <select
                            id="article-area"
                            name="related_area_slug"
                            data-editor-area
                            class="siger-input @error('related_area_slug') siger-input-error @enderror"
                        >
                            <option value="">Seluruh Lampung</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->city_slug }}" @selected(old('related_area_slug', $article->related_area_slug) === $city->city_slug)>
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- 2. Jawaban Singkat (GEO) & Ringkasan --}}
            <div class="siger-card space-y-4 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Ringkasan &amp; Jawaban Singkat GEO</h2>
                </div>

                <div>
                    <label for="article-quick-answer" class="siger-label">Jawaban Singkat (Kotak GEO / AI Overviews)</label>
                    <textarea
                        id="article-quick-answer"
                        name="quick_answer"
                        rows="3"
                        data-editor-quick-answer
                        placeholder="Ringkasan jawaban langsung 2-3 kalimat agar mudah dikutip Google AI Overviews dan Featured Snippets..."
                        class="siger-input @error('quick_answer') siger-input-error @enderror"
                    >{{ old('quick_answer', $article->quick_answer) }}</textarea>
                    @error('quick_answer')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="article-excerpt" class="siger-label">Ringkasan Kartu (Excerpt) <span class="text-status-danger-text">*</span></label>
                    <textarea
                        id="article-excerpt"
                        name="excerpt"
                        rows="2"
                        required
                        class="siger-input @error('excerpt') siger-input-error @enderror"
                    >{{ old('excerpt', $article->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- 3. TinyMCE 7 Studio --}}
            <div class="siger-card space-y-3 p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-3">
                    <label for="tinymce-body" class="siger-label mb-0">Konten Artikel (TinyMCE 7 WYSIWYG) <span class="text-status-danger-text">*</span></label>
                    <span class="text-xs text-ink-muted">Shortcode: [cta-konsultasi], [Info Penting]...[/Info Penting], [video: URL]</span>
                </div>
                <textarea
                    id="tinymce-body"
                    name="body_html"
                    rows="16"
                    data-editor-body
                    class="siger-input @error('body_html') siger-input-error @enderror"
                >{{ $initialHtml }}</textarea>
                @error('body_html')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- 4. FAQ Artikel (Optional FAQPage Schema) --}}
            <div class="siger-card space-y-4 p-6" data-faq-repeater>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline pb-3">
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">FAQ Khusus Artikel (Opsional)</h2>
                        <p class="text-xs text-ink-muted">Otomatis membentuk schema FAQPage jika diisi untuk memperkuat GEO.</p>
                    </div>
                    <x-ui.button variant="secondary" size="sm" data-faq-add>
                        + Tambah FAQ
                    </x-ui.button>
                </div>

                <div class="space-y-3" data-faq-list>
                    @foreach ($existingFaqs as $faqItem)
                        <div class="grid gap-2.5 border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]" data-faq-row>
                            <input
                                type="text"
                                name="faq_questions[]"
                                value="{{ $faqItem['question'] ?? '' }}"
                                placeholder="Pertanyaan..."
                                class="siger-input"
                            >
                            <textarea
                                name="faq_answers[]"
                                rows="2"
                                placeholder="Jawaban singkat dan jujur..."
                                class="siger-input"
                            >{{ $faqItem['answer'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Sidebar: Publikasi, Cover, Meta SERP & Checklist Skor SEO/GEO --}}
        <div class="space-y-6 lg:col-span-4">
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Publikasi &amp; Cover</h2>
                </div>

                <div class="space-y-2.5">
                    <label class="siger-check-card">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
                        <span class="font-semibold">Terbitkan ke Publik</span>
                    </label>

                    <label class="siger-check-card">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))>
                        <span>Jadikan Artikel Unggulan (Featured)</span>
                    </label>

                    <label class="siger-check-card">
                        <input type="checkbox" name="is_ai_illustration" value="1" @checked(old('is_ai_illustration', $article->is_ai_illustration))>
                        <span>Labeli sebagai Ilustrasi Edukasi</span>
                    </label>
                </div>

                <div class="space-y-4 border-t border-hairline pt-4">
                    <x-admin.image-upload
                        id="cover-image"
                        name="cover_image"
                        label="Cover Artikel"
                        :current-url="$coverUrl"
                        :current-alt="$article->cover_alt ?: $article->title"
                        :remove-name="$isEdit && $article->cover_image_path ? 'remove_cover_image' : null"
                        remove-label="Hapus cover artikel tersimpan"
                    />

                    <div>
                        <label for="article-cover-alt" class="siger-label">Alt Text Cover</label>
                        <input
                            id="article-cover-alt"
                            name="cover_alt"
                            type="text"
                            value="{{ old('cover_alt', $article->cover_alt) }}"
                            data-editor-cover-alt
                            placeholder="Alt text deskriptif untuk gambar cover..."
                            class="siger-input @error('cover_alt') siger-input-error @enderror"
                        >
                        @error('cover_alt')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-ui.button type="submit" size="lg" class="w-full">
                    {{ $isEdit ? 'Simpan Perubahan Artikel' : 'Simpan Artikel' }}
                </x-ui.button>
            </div>

            {{-- SERP & Meta Fields --}}
            <div class="siger-card space-y-4 p-6">
                <h2 class="font-display text-base font-bold text-ink">Meta SEO &amp; Pratinjau SERP</h2>

                <div>
                    <div class="mb-1.5 flex items-center justify-between text-xs">
                        <label for="meta-title" class="font-semibold text-ink">Meta Title</label>
                        <span data-title-count class="tabular-nums text-ink-muted">0/58</span>
                    </div>
                    <input
                        id="meta-title"
                        name="meta_title"
                        type="text"
                        maxlength="70"
                        value="{{ old('meta_title', $article->meta_title) }}"
                        data-editor-meta-title
                        class="siger-input @error('meta_title') siger-input-error @enderror"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between text-xs">
                        <label for="meta-desc" class="font-semibold text-ink">Meta Description</label>
                        <span data-desc-count class="tabular-nums text-ink-muted">0/155</span>
                    </div>
                    <textarea
                        id="meta-desc"
                        name="meta_description"
                        rows="3"
                        maxlength="170"
                        data-editor-meta-desc
                        class="siger-input @error('meta_description') siger-input-error @enderror"
                    >{{ old('meta_description', $article->meta_description) }}</textarea>
                </div>

                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <p class="text-xs text-ink-muted">{{ url('/artikel') }}/<span data-serp-slug>{{ $article->slug ?: 'slug-artikel' }}</span></p>
                    <p data-serp-title class="mt-1 font-display text-sm font-bold text-moss">{{ $article->meta_title ?: ($article->title ?: 'Judul Artikel | Siger Rooter') }}</p>
                    <p data-serp-desc class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $article->meta_description ?: ($article->excerpt ?: 'Pratinjau deskripsi di hasil pencarian Google.') }}</p>
                </div>
            </div>

            {{-- Checklist Skor SEO & GEO Real-Time --}}
            <div class="siger-card p-6" data-seo-checklist>
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-ink">Checklist Skor SEO &amp; GEO</h2>
                    <span data-seo-score class="border border-hairline bg-sand-soft px-2.5 py-0.5 text-xs font-bold tabular-nums text-ink rounded-[var(--radius-tag)]">0/7</span>
                </div>
                <ul class="mt-3 space-y-2 text-xs text-ink-muted" data-seo-items>
                    <li data-check="title">Meta Title ideal (30-58 karakter)</li>
                    <li data-check="desc">Meta Description ideal (110-160 karakter)</li>
                    <li data-check="keyword">Focus Keyword muncul di judul / slug</li>
                    <li data-check="quick_answer">Kotak Jawaban Singkat (GEO) terisi</li>
                    <li data-check="headings">Konten memiliki heading H2 terstruktur</li>
                    <li data-check="internal_link">Terkait ke layanan atau area Lampung</li>
                    <li data-check="alt">Alt text cover terisi (jika ada cover)</li>
                </ul>
            </div>
        </div>
    </form>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js" referrerpolicy="origin"></script>
    @endpush
</x-layouts.admin>
