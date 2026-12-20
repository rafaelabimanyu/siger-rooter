<x-layouts.admin title="Area Layanan Lampung">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Area Layanan Provinsi Lampung</h1>
            <p class="mt-1 text-sm text-ink-muted">Kelola 15 kabupaten/kota &amp; 229 kecamatan, unggah foto hero per daerah/kecamatan, ubah zona ETA, dan atur status indexable sitemap.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('areas.index')" target="_blank" rel="noopener noreferrer">
            Buka Indeks Area Publik &rarr;
        </x-ui.button>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="border border-hairline bg-paper p-4 rounded-[var(--radius-arch)]">
            <p class="text-xs text-ink-muted">Kabupaten / Kota</p>
            <p class="mt-1 font-display text-2xl font-bold text-ink">{{ $stats['cities'] }}</p>
        </div>
        <div class="border border-hairline bg-paper p-4 rounded-[var(--radius-arch)]">
            <p class="text-xs text-ink-muted">Total Kecamatan</p>
            <p class="mt-1 font-display text-2xl font-bold text-ink">{{ $stats['districts'] }}</p>
        </div>
        <div class="border border-hairline bg-paper p-4 rounded-[var(--radius-arch)]">
            <p class="text-xs text-ink-muted">Indexable (Masuk Sitemap)</p>
            <p class="mt-1 font-display text-2xl font-bold text-status-success-text">{{ $stats['indexable'] }}</p>
        </div>
        <div class="border border-hairline bg-paper p-4 rounded-[var(--radius-arch)]">
            <p class="text-xs text-ink-muted">Sudah Ada Foto Hero Custom</p>
            <p class="mt-1 font-display text-2xl font-bold text-accent-deep">{{ $stats['with_hero'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.areas.index') }}" class="siger-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama kecamatan/kota..." class="siger-input">

        <select name="city" class="siger-input">
            <option value="">Semua 15 Kab/Kota</option>
            @foreach ($cities as $city)
                <option value="{{ $city->city_slug }}" @selected($filters['city'] === $city->city_slug)>{{ $city->city_name }}</option>
            @endforeach
        </select>

        <select name="type" class="siger-input">
            <option value="">Semua Level</option>
            <option value="city" @selected($filters['type'] === 'city')>Kabupaten / Kota</option>
            <option value="district" @selected($filters['type'] === 'district')>Kecamatan</option>
        </select>

        <select name="indexable" class="siger-input">
            <option value="">Semua Status SEO</option>
            <option value="1" @selected($filters['indexable'] === '1')>Indexable (Sitemap)</option>
            <option value="0" @selected($filters['indexable'] === '0')>Noindex (Standby)</option>
        </select>

        <select name="hero" class="siger-input">
            <option value="">Semua Foto Hero</option>
            <option value="missing" @selected(($filters['hero'] ?? '') === 'missing')>Belum Ada Foto Hero</option>
            <option value="custom" @selected(($filters['hero'] ?? '') === 'custom')>Sudah Ada Hero Custom</option>
        </select>

        <div class="flex gap-2">
            <x-ui.button type="submit" variant="moss" class="flex-1 px-4">Filter</x-ui.button>
            <x-ui.button variant="secondary" size="sm" :href="route('admin.areas.index')" class="px-3">Reset</x-ui.button>
        </div>
    </form>

    <div class="siger-card mt-6 overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-hairline bg-sand-soft text-xs uppercase tracking-wider text-ink-muted">
                    <th class="px-4 py-3">Wilayah</th>
                    <th class="px-4 py-3">Zona &amp; ETA</th>
                    <th class="px-4 py-3">Foto Hero</th>
                    <th class="px-4 py-3">SEO Indexing</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @foreach ($areas as $area)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-ink">
                                {{ $area->displayName() }}
                                @if ($area->isCity())
                                    <span class="ml-1.5 border border-hairline bg-sand-soft px-2 py-0.5 text-xs font-semibold text-ink rounded-[var(--radius-tag)]">Kab/Kota</span>
                                @endif
                            </p>
                            <p class="text-xs text-ink-muted">{{ parse_url($area->publicUrl(), PHP_URL_PATH) }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-ink-muted">
                            <p class="font-semibold text-ink">Zona {{ $area->zone }}</p>
                            <p>{{ $area->resolvedEta() }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if ($area->hero_image_path)
                                <x-status-badge variant="success" label="Hero Custom" />
                            @else
                                <span class="text-ink-muted">Default</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.areas.toggle-indexable', $area) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex min-h-[44px] items-center cursor-pointer">
                                    @if ($area->is_indexable)
                                        <x-status-badge variant="success" label="Indexable" />
                                    @else
                                        <x-status-badge variant="contacted" label="Noindex" />
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ $area->publicUrl() }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-ink-muted underline">Lihat</a>
                            <a href="{{ route('admin.areas.edit', $area) }}" class="text-xs font-semibold text-accent-deep underline">Edit &amp; Ganti Hero</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $areas->links() }}</div>
</x-layouts.admin>
