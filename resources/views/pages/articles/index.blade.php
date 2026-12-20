<x-layouts.public :metadata="$metadata" :schemas="$schemas" :wa-url="$waUrl">
    {{-- Header & Search --}}
    <section data-hero-sentinel class="border-b border-hairline bg-ground py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span class="mx-2">/</span>
                <span class="text-ink">Artikel &amp; Panduan</span>
            </nav>

            <div class="mt-4 max-w-3xl">
                <h1 class="siger-welcome font-display text-3xl font-bold leading-[1.15] tracking-[-0.02em] text-ink sm:text-4xl" style="--welcome-delay: 0ms">
                    Panduan Perawatan &amp; Solusi Saluran Pipa
                </h1>
                <p class="siger-welcome mt-3 max-w-[60ch] text-base leading-[1.7] text-ink-muted" style="--welcome-delay: 90ms">
                    Pelajari penyebab sumbatan dapur, WC, dan floor drain, risiko bahan kimia korosif pada pipa PVC, serta cara kerja mesin rooter mekanis RIDGID di seluruh Lampung.
                </p>
            </div>

            {{-- Search Form --}}
            <form action="{{ route('articles.index') }}" method="GET" class="siger-welcome mt-7 flex flex-col gap-3 sm:flex-row sm:max-w-2xl" style="--welcome-delay: 160ms">
                @if ($activeCategory)
                    <input type="hidden" name="topik" value="{{ $activeCategory->slug }}">
                @endif
                @if ($activeSubcategory)
                    <input type="hidden" name="subtopik" value="{{ $activeSubcategory->slug }}">
                @endif
                <label for="article-search" class="sr-only">Cari artikel panduan pipa</label>
                <input
                    id="article-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari topik: lemak dapur, WC mampet, floor drain, soda api, RIDGID"
                    class="siger-input flex-1"
                >
                <x-ui.button type="submit" variant="moss" class="shrink-0">
                    Cari Panduan
                </x-ui.button>
                @if ($search !== '' || $activeCategory || $activeSubcategory)
                    <x-ui.button variant="secondary" :href="route('articles.index')" class="shrink-0">
                        Reset
                    </x-ui.button>
                @endif
            </form>
        </div>
    </section>

    <section class="bg-paper py-12 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            {{-- Unified Topic & Subtopic Filter Bar (no duplicated cards above search) --}}
            @if ($categories->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 border-b border-hairline pb-4">
                    <a
                        href="{{ route('articles.index', $search !== '' ? ['q' => $search] : []) }}"
                        class="inline-flex min-h-[44px] items-center border px-4 py-2 text-xs font-semibold transition-colors rounded-[var(--radius-button)] {{ $activeCategory === null ? 'border-moss bg-moss text-ink-inverse' : 'border-hairline bg-ground text-ink hover:border-moss' }}"
                    >
                        Semua Topik ({{ $totalPublishedCount }})
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('articles.index', array_filter(['topik' => $category->slug, 'q' => $search ?: null])) }}"
                            class="inline-flex min-h-[44px] items-center border px-4 py-2 text-xs font-semibold transition-colors rounded-[var(--radius-button)] {{ $activeCategory?->id === $category->id ? 'border-moss bg-moss text-ink-inverse' : 'border-hairline bg-ground text-ink hover:border-moss' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                @if ($activeCategory)
                    <p class="mt-3 max-w-[65ch] text-sm text-ink-muted">{{ $activeCategory->description }}</p>
                @endif

                {{-- Pil Subtopik Dinamis (muncul saat Topik dipilih) --}}
                @if ($activeCategory && $activeCategory->subcategories->isNotEmpty())
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-ink-muted mr-1">Subtopik:</span>
                        <a
                            href="{{ route('articles.index', array_filter(['topik' => $activeCategory->slug, 'q' => $search ?: null])) }}"
                            class="inline-flex min-h-[44px] sm:min-h-[36px] items-center border px-3.5 py-1.5 text-xs font-medium transition-colors rounded-[var(--radius-button)] {{ $activeSubcategory === null ? 'border-action bg-sand text-ink font-semibold' : 'border-hairline bg-paper text-ink-muted hover:border-moss hover:text-ink' }}"
                        >
                            Semua Subtopik
                        </a>
                        @foreach ($activeCategory->subcategories as $sub)
                            <a
                                href="{{ route('articles.index', array_filter(['topik' => $activeCategory->slug, 'subtopik' => $sub->slug, 'q' => $search ?: null])) }}"
                                class="inline-flex min-h-[44px] sm:min-h-[36px] items-center border px-3.5 py-1.5 text-xs font-medium transition-colors rounded-[var(--radius-button)] {{ $activeSubcategory?->id === $sub->id ? 'border-action bg-action text-paper font-semibold' : 'border-hairline bg-paper text-ink-muted hover:border-moss hover:text-ink' }}"
                            >
                                {{ $sub->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            @endif

            {{-- Featured Article Showcase --}}
            @if ($featuredArticle)
                <article class="siger-card mt-8 grid overflow-hidden lg:grid-cols-12" data-reveal="up">
                    <div class="lg:col-span-5 bg-sand-soft border-b border-hairline lg:border-b-0 lg:border-r">
                        @if ($featuredArticle->cover_image_path)
                            <img
                                src="{{ asset('storage/'.ltrim($featuredArticle->cover_image_path, '/')) }}"
                                alt="{{ $featuredArticle->cover_alt ?: $featuredArticle->title }}"
                                width="640"
                                height="400"
                                fetchpriority="high"
                                decoding="async"
                                class="h-full min-h-[240px] w-full object-cover"
                            >
                        @else
                            <div class="flex h-full min-h-[220px] flex-col justify-between p-6">
                                <x-ui.badge variant="accent" class="w-fit">Panduan Pilihan</x-ui.badge>
                                <svg class="mx-auto h-16 w-24 text-moss/80" viewBox="0 0 120 84" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <rect x="20" y="16" width="80" height="52" rx="3" />
                                    <path d="M32 32h56M32 44h42M32 56h30" stroke="var(--color-action)" />
                                </svg>
                                <p class="text-xs text-ink-muted">{{ $featuredArticle->category?->name ?? 'Edukasi Saluran' }} &middot; Referensi Teknis Siger Rooter</p>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-7">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                                <span class="font-semibold text-accent-deep">
                                    {{ $featuredArticle->category?->name ?? 'Panduan Utama' }}
                                </span>
                                @if ($featuredArticle->subcategory)
                                    <span>&middot;</span>
                                    <span>{{ $featuredArticle->subcategory->name }}</span>
                                @endif
                                @if ($featuredArticle->published_at)
                                    <span>&middot;</span>
                                    <time datetime="{{ $featuredArticle->published_at->toDateString() }}">
                                        {{ $featuredArticle->published_at->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                @endif
                            </div>
                            <h2 class="mt-2.5 font-display text-2xl font-bold leading-snug text-ink">
                                <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="transition-colors hover:text-accent-deep">
                                    {{ $featuredArticle->title }}
                                </a>
                            </h2>
                            <p class="mt-3 max-w-[60ch] text-sm leading-[1.7] text-ink-muted">
                                {{ $featuredArticle->resolvedQuickAnswer() }}
                            </p>
                        </div>
                        <div class="mt-5 border-t border-hairline pt-4">
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-ink underline decoration-action underline-offset-4 transition-colors hover:text-accent-deep">
                                Baca panduan lengkap &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            {{-- Article Grid --}}
            @if ($articles->isNotEmpty())
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                    @foreach ($articles as $article)
                        <article class="siger-card-interactive flex flex-col overflow-hidden">
                            @if ($article->cover_image_path)
                                <a href="{{ route('articles.show', $article->slug) }}" class="block aspect-[16/10] w-full overflow-hidden border-b border-hairline bg-sand-soft">
                                    <img
                                        src="{{ asset('storage/'.ltrim($article->cover_image_path, '/')) }}"
                                        alt="{{ $article->cover_alt ?: $article->title }}"
                                        width="640"
                                        height="400"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover"
                                    >
                                </a>
                            @endif

                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <div class="flex flex-wrap items-center gap-1.5 text-xs text-ink-muted">
                                        @if ($article->category)
                                            <span class="font-semibold text-accent-deep">{{ $article->category->name }}</span>
                                        @endif
                                        @if ($article->subcategory)
                                            <span>&middot;</span>
                                            <span>{{ $article->subcategory->name }}</span>
                                        @endif
                                    </div>
                                    <h2 class="mt-2 font-display text-lg font-bold leading-snug text-ink">
                                        <a href="{{ route('articles.show', $article->slug) }}" class="transition-colors hover:text-accent-deep">
                                            {{ $article->title }}
                                        </a>
                                    </h2>
                                    <p class="mt-2.5 text-sm leading-[1.68] text-ink-muted">{{ $article->excerpt }}</p>
                                </div>

                                <div class="mt-5 flex items-center justify-between border-t border-hairline pt-3 text-xs text-ink-muted">
                                    @if ($article->published_at)
                                        <time datetime="{{ $article->published_at->toDateString() }}">
                                            {{ $article->published_at->locale('id')->translatedFormat('d M Y') }}
                                        </time>
                                    @else
                                        <span>Panduan</span>
                                    @endif
                                    <a href="{{ route('articles.show', $article->slug) }}" class="inline-flex min-h-[44px] items-center font-semibold text-ink underline underline-offset-4 transition-colors hover:text-accent-deep">
                                        Baca &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="mt-10">
                        {{ $articles->links() }}
                    </div>
                @endif
            @elseif (! $featuredArticle)
                <div class="mt-8 border border-hairline bg-ground p-8 text-center rounded-[var(--radius-card)]">
                    <p class="font-display text-lg font-bold text-ink">Belum ada panduan yang cocok dengan filter ini</p>
                    <p class="mt-2 text-sm text-ink-muted">Coba kata kunci lebih umum atau reset filter topik.</p>
                    <x-ui.button variant="secondary" :href="route('articles.index')" class="mt-4">
                        Lihat Semua Artikel
                    </x-ui.button>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
