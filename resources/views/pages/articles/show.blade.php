<x-layouts.public
    :metadata="$metadata"
    :schemas="$schemas"
    :wa-url="$waUrl"
    :wa-service-slug="$article->related_service_slug"
    :wa-area-slug="$article->related_area_slug"
>
    <article class="bg-ground py-10 lg:py-14">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="underline underline-offset-4 hover:text-ink">Beranda</a>
                <span>/</span>
                <a href="{{ route('articles.index') }}" class="underline underline-offset-4 hover:text-ink">Artikel</a>
                @if ($article->category)
                    <span>/</span>
                    <a href="{{ route('articles.index', ['topik' => $article->category->slug]) }}" class="underline underline-offset-4 hover:text-ink">
                        {{ $article->category->name }}
                    </a>
                @endif
                <span>/</span>
                <span class="text-ink">{{ $article->title }}</span>
            </nav>

            <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-8">
                    <header>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                            @if ($article->category)
                                <a href="{{ route('articles.index', ['topik' => $article->category->slug]) }}" class="font-semibold text-accent-deep hover:underline">
                                    {{ $article->category->name }}
                                </a>
                            @endif
                            @if ($article->subcategory)
                                <span>&middot;</span>
                                <span>{{ $article->subcategory->name }}</span>
                            @endif
                            @if ($article->published_at)
                                <span>&middot;</span>
                                <time datetime="{{ $article->published_at->toDateString() }}">
                                    {{ $article->published_at->locale('id')->translatedFormat('d M Y') }}
                                </time>
                            @endif
                            <span>&middot;</span>
                            <span>Waktu baca {{ $readingMinutes }} menit</span>
                        </div>

                        <h1 data-hero-sentinel class="mt-3 font-display text-3xl font-bold leading-[1.16] tracking-[-0.02em] text-ink sm:text-4xl">
                            {{ $article->title }}
                        </h1>
                    </header>

                    {{-- Answer-First GEO Box (Speakable for Google AI Overviews & AI Search, full 1px border no side-tab) --}}
                    <section
                        aria-label="Jawaban Singkat"
                        data-speakable="true"
                        class="mt-6 border border-hairline bg-sand-soft p-5 sm:p-6 rounded-[var(--radius-card)]"
                    >
                        <x-ui.badge variant="accent">Jawaban Singkat</x-ui.badge>
                        <p class="mt-2.5 max-w-[65ch] text-base leading-[1.72] text-ink">
                            {{ $article->resolvedQuickAnswer() }}
                        </p>
                    </section>

                    {{-- Cover Image --}}
                    @if ($article->cover_image_path)
                        <figure class="siger-card mt-6 overflow-hidden">
                            <img
                                src="{{ asset('storage/'.ltrim($article->cover_image_path, '/')) }}"
                                alt="{{ $article->cover_alt ?: $article->title }}"
                                width="960"
                                height="540"
                                fetchpriority="high"
                                decoding="async"
                                class="w-full object-cover"
                            >
                            @if ($article->is_ai_illustration)
                                <figcaption class="border-t border-hairline bg-sand-soft px-4 py-2 text-xs text-ink-muted">
                                    Ilustrasi edukasi (bukan foto lapangan).
                                </figcaption>
                            @endif
                        </figure>
                    @elseif ($article->is_ai_illustration)
                        <p class="mt-4 text-xs text-ink-muted">
                            Catatan media: Ilustrasi edukasi (bukan foto lapangan).
                        </p>
                    @endif

                    {{-- Auto Table of Contents (TOC) --}}
                    @if (! empty($toc))
                        <nav aria-label="Daftar Isi Artikel" class="siger-card mt-6 p-5">
                            <p class="text-xs font-semibold text-ink">Daftar Isi</p>
                            <ol class="mt-3 space-y-1.5 text-sm">
                                @foreach ($toc as $heading)
                                    <li class="{{ $heading['level'] === 3 ? 'pl-4 text-xs text-ink-muted' : 'font-medium text-ink' }}">
                                        <a href="#{{ $heading['id'] }}" class="underline decoration-hairline underline-offset-4 transition-colors hover:text-accent-deep hover:decoration-action">
                                            {{ $heading['text'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        </nav>
                    @endif

                    {{-- Article Body (Sanitized HTML / Shortcodes) --}}
                    <div class="siger-prose siger-card mt-8 p-6 sm:p-9">
                        {!! $bodyHtml !!}
                    </div>

                    {{-- Optional Article-Specific FAQ (GEO Boost) --}}
                    @if (! empty($articleFaqs))
                        <section class="mt-10">
                            <h2 class="font-display text-2xl font-bold text-ink">Pertanyaan Terkait Topik Ini</h2>
                            <div class="mt-4">
                                <x-faq-accordion :faqs="$articleFaqs" />
                            </div>
                        </section>
                    @endif

                    {{-- Internal Link Matrix (Service & Area Cluster) --}}
                    @if ($relatedService || $relatedCity)
                        <section class="mt-10 grid gap-4 sm:grid-cols-2">
                            @if ($relatedService)
                                <a href="{{ route('services.show', $relatedService->slug) }}" class="siger-card-interactive block p-5">
                                    <p class="text-xs font-semibold text-accent-deep">Layanan Terkait</p>
                                    <h2 class="mt-1.5 font-display text-lg font-bold text-ink">{{ $relatedService->name }}</h2>
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $relatedService->summary }}</p>
                                </a>
                            @endif

                            @if ($relatedCity)
                                <a href="{{ route('areas.city', $relatedCity->city_slug) }}" class="siger-card-interactive block p-5">
                                    <p class="text-xs font-semibold text-accent-deep">Area Layanan Lampung</p>
                                    <h2 class="mt-1.5 font-display text-lg font-bold text-ink">Jasa Saluran Mampet {{ $relatedCity->city_name }}</h2>
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $relatedCity->summary }}</p>
                                </a>
                            @endif
                        </section>
                    @endif
                </div>

                {{-- Sidebar --}}
                <aside class="space-y-6 lg:col-span-4 lg:sticky lg:top-24">
                    <div data-surface="dark" class="border border-border-dark bg-moss p-6 text-ink-inverse shadow-[var(--shadow-card)] rounded-[var(--radius-card)]">
                        <x-ui.badge variant="dark">Bantuan Teknisi 24/7</x-ui.badge>
                        <h2 class="mt-3 font-display text-xl font-bold text-ink-inverse">Saluran Tetap Mampet?</h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-inverse-muted">
                            Dua teknisi Siger Rooter siap survei gratis dan membersihkan sumbatan memakai mesin rooter RIDGID tanpa bongkar keramik di seluruh Lampung.
                        </p>
                        <x-ui.button
                            variant="dark-primary"
                            :href="$waUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            data-wa-cta="article_sidebar"
                            data-service-slug="{{ $article->related_service_slug ?? '' }}"
                            data-area-slug="{{ $article->related_area_slug ?? '' }}"
                            class="mt-5 w-full"
                        >
                            Konsultasi WA 24/7
                        </x-ui.button>
                    </div>

                    @if ($relatedArticles->isNotEmpty())
                        <div class="siger-card p-6">
                            <h2 class="font-display text-base font-bold text-ink">Panduan Lainnya</h2>
                            <ul class="mt-3 divide-y divide-hairline">
                                @foreach ($relatedArticles as $item)
                                    <li class="py-3">
                                        @if ($item->category)
                                            <p class="text-xs font-semibold text-accent-deep">{{ $item->category->name }}</p>
                                        @endif
                                        <a href="{{ route('articles.show', $item->slug) }}" class="mt-0.5 block text-sm font-semibold leading-snug text-ink transition-colors hover:text-accent-deep">
                                            {{ $item->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </article>
</x-layouts.public>
