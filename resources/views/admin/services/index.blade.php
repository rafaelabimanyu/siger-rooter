<x-layouts.admin title="Layanan & Foto">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">6 Layanan Kanonik &amp; Foto Kartu</h1>
            <p class="mt-1 text-sm text-ink-muted">Unggah atau ganti foto kartu layanan untuk Beranda, halaman /layanan, dan seluruh halaman area Lampung.</p>
        </div>
        <x-ui.button variant="secondary" :href="route('services.index')" target="_blank" rel="noopener noreferrer">
            Buka /layanan &rarr;
        </x-ui.button>
    </div>

    <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service)
            <article class="siger-card flex flex-col overflow-hidden">
                <div class="aspect-[16/10] w-full border-b border-hairline bg-sand-soft overflow-hidden">
                    @if ($service->imageUrl())
                        <img src="{{ $service->imageUrl() }}" width="640" height="400" alt="{{ $service->image_alt ?: $service->name }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center p-4 text-center text-xs text-ink-muted">
                            Belum ada foto unggahan (memakai ilustrasi skematik bersih)
                        </div>
                    @endif
                </div>
                <div class="flex flex-1 flex-col justify-between p-5">
                    <div>
                        <p class="text-xs text-ink-muted">/layanan/{{ $service->slug }}</p>
                        <h2 class="mt-1 font-display text-lg font-bold text-ink">{{ $service->name }}</h2>
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $service->summary }}</p>
                    </div>
                    <div class="mt-4 border-t border-hairline pt-4">
                        <x-ui.button variant="moss" size="sm" :href="route('admin.services.edit', $service)" class="w-full">
                            Edit Detail &amp; Unggah Foto
                        </x-ui.button>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</x-layouts.admin>
