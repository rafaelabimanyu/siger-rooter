<x-layouts.admin title="Dashboard Operasional & SEO">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline pb-5">
        <div>
            <h1 class="font-display text-2xl font-bold text-ink">Dashboard Operasional &amp; Kesehatan SEO</h1>
            <p class="mt-1 text-sm text-ink-muted">Ringkasan lead masuk, klik WhatsApp per halaman/layanan, kesiapan aset Provinsi Lampung, serta checklist pra-rilis.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if ($indexingEnabled)
                <x-status-badge variant="success" label="Indexing Publik: AKTIF (Live)" />
            @else
                <x-status-badge variant="warning" label="Mode Pre-Launch: noindex, nofollow" />
            @endif
        </div>
    </div>

    {{-- Row 1: Operational Leads KPI --}}
    <section class="mt-6">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-base font-bold text-ink">Operasional Lead Tracker</h2>
            <a href="{{ route('admin.leads.index') }}" class="text-xs font-semibold text-accent-deep underline underline-offset-4">Buka Lead Tracker &rarr;</a>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="siger-card p-5">
                <p class="text-xs text-ink-muted">Lead Masuk Hari Ini</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-ink">{{ $leadStats['today'] }}</p>
            </div>
            <div class="siger-card p-5">
                <p class="text-xs text-ink-muted">Menunggu Estimasi</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-status-warning-text">{{ $leadStats['waiting'] }}</p>
            </div>
            <div class="siger-card p-5">
                <p class="text-xs text-ink-muted">Terjadwal Survei/Kerja</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-status-scheduled-text">{{ $leadStats['scheduled'] }}</p>
            </div>
            <div class="siger-card p-5">
                <p class="text-xs text-ink-muted">Total Lead Tercatat</p>
                <p class="mt-1 font-display text-2xl font-bold tabular-nums text-ink">{{ $leadStats['total'] }}</p>
            </div>
        </div>
    </section>

    {{-- Row 2: Internal WhatsApp Click Analytics --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="siger-card p-6 lg:col-span-5">
            <h2 class="font-display text-base font-bold text-ink">Pelacakan Klik WhatsApp Internal</h2>
            <p class="mt-1 text-xs text-ink-muted">Tercatat otomatis dari seluruh CTA WhatsApp tanpa bergantung pada GA4.</p>
            <dl class="mt-4 grid grid-cols-3 gap-3">
                <div class="border border-hairline bg-ground p-3 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">7 Hari</dt>
                    <dd class="mt-1 font-display text-xl font-bold tabular-nums text-accent-deep">{{ $waStats['last_7_days'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">30 Hari</dt>
                    <dd class="mt-1 font-display text-xl font-bold tabular-nums text-ink">{{ $waStats['last_30_days'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Total</dt>
                    <dd class="mt-1 font-display text-xl font-bold tabular-nums text-ink">{{ $waStats['total'] }}</dd>
                </div>
            </dl>
        </div>

        <div class="siger-card p-6 lg:col-span-4">
            <h2 class="font-display text-sm font-bold text-ink">Top Halaman / Area Diklik WA (30 Hari)</h2>
            @if ($waStats['top_pages']->isNotEmpty())
                <ul class="mt-3 divide-y divide-hairline text-xs">
                    @foreach ($waStats['top_pages'] as $row)
                        <li class="flex items-center justify-between gap-2 py-2">
                            <span class="truncate font-medium text-ink">{{ $row->page_path }}</span>
                            <span class="shrink-0 font-semibold tabular-nums text-accent-deep">{{ $row->clicks }} klik</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-3 text-xs text-ink-muted">Belum ada klik WhatsApp tercatat dalam 30 hari terakhir.</p>
            @endif
        </div>

        <div class="siger-card p-6 lg:col-span-3">
            <h2 class="font-display text-sm font-bold text-ink">Top Layanan Diklik WA</h2>
            @if ($waStats['top_services']->isNotEmpty())
                <ul class="mt-3 divide-y divide-hairline text-xs">
                    @foreach ($waStats['top_services'] as $row)
                        <li class="flex items-center justify-between gap-2 py-2">
                            <span class="truncate font-medium text-ink">{{ $row->service_slug }}</span>
                            <span class="shrink-0 font-semibold tabular-nums text-moss">{{ $row->clicks }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-3 text-xs text-ink-muted">Belum ada data layanan tercatat.</p>
            @endif
        </div>
    </section>

    {{-- Row 3: SEO, Area Lampung & Media Readiness --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="siger-card space-y-4 p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-base font-bold text-ink">Kesiapan Area Lampung &amp; Foto Aset</h2>
                <a href="{{ route('admin.areas.index', ['hero' => 'missing']) }}" class="text-xs font-semibold text-accent-deep underline underline-offset-4">
                    Lihat area tanpa foto hero &rarr;
                </a>
            </div>
            <dl class="grid grid-cols-2 gap-4 text-sm sm:grid-cols-3">
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Wilayah Lampung</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-ink">{{ $seoStats['cities'] }} Kab &middot; {{ $seoStats['districts'] }} Kec</dd>
                </div>
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Area Indexable</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-status-success-text">{{ $seoStats['indexable_areas'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Foto Hero Custom</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-accent-deep">{{ $seoStats['areas_with_hero'] }} / {{ $seoStats['cities'] + $seoStats['districts'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Foto Kartu Layanan</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-ink">{{ $seoStats['services_with_photo'] }} / {{ $seoStats['services_total'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Artikel Terbit / Draft</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-ink">{{ $contentStats['articles_published'] }} / {{ $contentStats['articles_draft'] }}</dd>
                </div>
                <div class="border border-hairline bg-ground p-3.5 rounded-[var(--radius-button)]">
                    <dt class="text-xs text-ink-muted">Dokumentasi Berizin</dt>
                    <dd class="mt-1 font-display text-lg font-bold tabular-nums text-ink">{{ $contentStats['docs_published'] }} tayang</dd>
                </div>
            </dl>
        </div>

        <div class="siger-card flex flex-col justify-between space-y-4 p-6 lg:col-span-5">
            <div>
                <h2 class="font-display text-base font-bold text-ink">Endpoint AI Crawl &amp; Reputasi Nyata</h2>
                <ul class="mt-3 space-y-2 text-xs text-ink-muted">
                    <li>
                        Rating nyata publik:
                        <strong class="text-ink">
                            {{ $contentStats['reviews_published'] > 0 ? number_format((float) $contentStats['reviews_avg'], 1).' / 5.0 ('.$contentStats['reviews_published'].' ulasan)' : 'Belum ada ulasan tercatat' }}
                        </strong>
                    </li>
                    <li>
                        IndexNow (Bing/ChatGPT Search):
                        <strong class="text-ink">{{ $indexNowConfigured ? 'Key terpasang' : 'Belum diatur di .env' }}</strong>
                    </li>
                    <li class="flex flex-wrap gap-3 pt-1">
                        <a href="{{ route('sitemap') }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink">/sitemap.xml</a>
                        <a href="{{ route('llms') }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink">/llms.txt</a>
                        <a href="{{ route('ai-catalog.well-known') }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink">/ai-catalog.json</a>
                        <a href="{{ route('robots') }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink">/robots.txt</a>
                    </li>
                </ul>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-hairline pt-4">
                <form method="POST" action="{{ route('admin.seo.refresh-cache') }}">
                    @csrf
                    <x-ui.button type="submit" variant="moss" size="sm">
                        Refresh Cache SEO
                    </x-ui.button>
                </form>
                <form method="POST" action="{{ route('admin.seo.ping-indexnow') }}">
                    @csrf
                    <x-ui.button type="submit" variant="secondary" size="sm">
                        Ping IndexNow
                    </x-ui.button>
                </form>
                <x-ui.button variant="secondary" size="sm" :href="route('admin.account.edit')">
                    Pengaturan Akun
                </x-ui.button>
            </div>
        </div>
    </section>

    {{-- Row 4: Pre-Launch Readiness Checklist --}}
    <section class="siger-card mt-8 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline bg-sand-soft px-5 py-3.5">
            <div>
                <h2 class="font-display text-sm font-bold text-ink">Pre-Launch Readiness Checklist</h2>
                <p class="text-xs text-ink-muted">Pantauan otomatis status konfigurasi produksi, SEO, notifikasi, dan aset nyata sebelum go-live.</p>
            </div>
            <x-ui.badge :variant="$readinessReadyCount === count($readinessChecklist) ? 'success' : 'warning'">
                {{ $readinessReadyCount }} / {{ count($readinessChecklist) }} Siap
            </x-ui.badge>
        </div>
        <div class="grid divide-y divide-hairline sm:grid-cols-2 sm:divide-y-0">
            @foreach ($readinessChecklist as $item)
                <div class="flex items-start justify-between gap-3 border-b border-hairline px-5 py-3.5 sm:odd:border-r">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-ink">{{ $item['label'] }}</p>
                        <p class="mt-0.5 text-xs text-ink-muted">{{ $item['detail'] }}</p>
                    </div>
                    <x-ui.badge :variant="$item['ready'] ? 'success' : 'warning'" class="shrink-0">
                        {{ $item['ready'] ? 'Siap' : 'Perlu Cek' }}
                    </x-ui.badge>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Row 5: Recent Leads --}}
    <section class="siger-card mt-8 overflow-hidden">
        <div class="flex items-center justify-between border-b border-hairline bg-sand-soft px-5 py-3.5">
            <h2 class="font-display text-sm font-bold text-ink">5 Lead Terbaru</h2>
            <a href="{{ route('admin.leads.index') }}" class="text-xs font-semibold text-accent-deep underline">Kelola semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-hairline">
                    @forelse ($recentLeads as $lead)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-ink">{{ $lead->customer_name }}</td>
                            <td class="px-5 py-3 text-xs text-ink-muted">{{ $lead->area }}</td>
                            <td class="px-5 py-3 text-xs text-ink-muted">{{ $lead->problem_type }}</td>
                            <td class="px-5 py-3 text-right">
                                <x-status-badge :variant="$lead->status" :label="config('siger.lead_statuses.'.$lead->status, $lead->status)" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-5 py-6 text-center text-xs text-ink-muted">Belum ada lead masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
