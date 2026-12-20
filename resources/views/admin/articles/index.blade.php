<x-layouts.admin title="Artikel & Panduan">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Artikel &amp; Panduan (TinyMCE)</h1>
            <p class="mt-1 text-sm text-ink-muted">Kelola artikel edukasi, topik/subtopik, Jawaban Singkat GEO, dan FAQ per artikel.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <x-ui.button variant="secondary" :href="route('admin.article-categories.index')">
                Kelola Topik &amp; Subtopik
            </x-ui.button>
            <x-ui.button :href="route('admin.articles.create')">
                + Tulis Artikel Baru
            </x-ui.button>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.articles.index') }}" class="siger-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <label for="art-filter-q" class="sr-only">Cari judul, slug, atau focus keyword</label>
            <input
                id="art-filter-q"
                type="search"
                name="q"
                value="{{ $filters['q'] ?? '' }}"
                placeholder="Cari judul, slug, atau keyword..."
                class="siger-input"
            >
        </div>

        <div class="lg:col-span-3">
            <label for="art-filter-cat" class="sr-only">Filter Topik</label>
            <select id="art-filter-cat" name="category" class="siger-input">
                <option value="">Semua Topik</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) ($filters['category'] ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="lg:col-span-2">
            <label for="art-filter-status" class="sr-only">Filter Status</label>
            <select id="art-filter-status" name="status" class="siger-input">
                <option value="">Semua Status</option>
                <option value="published" @selected(($filters['status'] ?? '') === 'published')>Terbit</option>
                <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
            </select>
        </div>

        <div class="flex gap-2 lg:col-span-2">
            <x-ui.button type="submit" variant="moss" class="flex-1">Filter</x-ui.button>
            @if (($filters['q'] ?? '') !== '' || ($filters['category'] ?? '') !== '' || ($filters['status'] ?? '') !== '')
                <x-ui.button variant="secondary" :href="route('admin.articles.index')" class="px-3">Reset</x-ui.button>
            @endif
        </div>
    </form>

    <div class="siger-card mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-hairline bg-sand-soft text-xs uppercase tracking-wider text-ink-muted">
                    <th class="px-4 py-3">Judul &amp; Slug</th>
                    <th class="px-4 py-3">Topik / Subtopik</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @forelse ($articles as $article)
                    <tr>
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-ink">
                                {{ $article->title }}
                                @if ($article->is_featured)
                                    <span class="ml-1.5 border border-status-warning-border bg-status-warning-bg px-2 py-0.5 text-xs font-medium text-status-warning-text rounded-[var(--radius-tag)]">Unggulan</span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-xs text-ink-muted">/artikel/{{ $article->slug }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-ink-muted">
                            <p class="font-medium text-ink">{{ $article->category?->name ?? 'Belum dipilih' }}</p>
                            @if ($article->subcategory)
                                <p>{{ $article->subcategory->name }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($article->is_published)
                                <x-status-badge variant="success" label="Terbit" />
                            @else
                                <x-status-badge variant="contacted" label="Draft" />
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                            @if ($article->is_published)
                                <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-ink-muted underline underline-offset-4 hover:text-ink">Lihat</a>
                            @endif
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-semibold text-accent-deep underline underline-offset-4 hover:text-ink">Edit</a>
                            <form
                                method="POST"
                                action="{{ route('admin.articles.destroy', $article) }}"
                                class="inline"
                                data-confirm-form
                                data-confirm-message="Hapus artikel '{{ $article->title }}' beserta cover-nya?"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-status-danger-text underline underline-offset-4">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-sm text-ink-muted">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $articles->links() }}</div>
</x-layouts.admin>
