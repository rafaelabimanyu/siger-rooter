<x-layouts.admin title="Lead Tracker">
    @php
        $waHelper = app(\App\Support\WhatsAppBuilder::class);
        $hasStoreErrors = $errors->hasAny([
            'customer_name',
            'customer_phone',
            'area',
            'problem_type',
            'lead_source',
            'status',
        ]);
    @endphp

    <header class="flex flex-col gap-4 border-b border-hairline pb-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-ink">Lead Tracker</h1>
            <p class="mt-1 text-sm text-ink-muted">
                Pantau permintaan masuk dari WhatsApp dan Formulir Kontak, lalu perbarui progres penjadwalan tim.
            </p>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <x-ui.button variant="secondary" :href="route('admin.leads.export', request()->only(['q', 'status', 'source', 'area']))">
                Ekspor CSV
            </x-ui.button>
        </div>
    </header>

    {{-- 3 Metrik Real Data --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-3" aria-label="Ringkasan Lead Aktif">
        <article class="siger-card p-5">
            <p class="text-xs font-medium text-ink-muted">Lead Baru Hari Ini</p>
            <p class="mt-1.5 font-display text-3xl font-bold tabular-nums text-ink">{{ $metrics['new_today'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">Menunggu respon awal tim</p>
        </article>

        <article class="siger-card p-5">
            <p class="text-xs font-medium text-ink-muted">Menunggu Estimasi</p>
            <p class="mt-1.5 font-display text-3xl font-bold tabular-nums text-ink">{{ $metrics['waiting_estimate'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">Sedang konfirmasi jarak &amp; kondisi</p>
        </article>

        <article class="siger-card p-5">
            <p class="text-xs font-medium text-ink-muted">Terjadwal</p>
            <p class="mt-1.5 font-display text-3xl font-bold tabular-nums text-ink">{{ $metrics['scheduled'] }}</p>
            <p class="mt-1 text-xs text-ink-muted">Siap keberangkatan teknisi lapangan</p>
        </article>
    </section>

    {{-- Form Tambah Lead Manual --}}
    <details class="siger-card mt-6 overflow-hidden" @if ($hasStoreErrors) open @endif>
        <summary class="flex min-h-[48px] list-none items-center justify-between px-5 py-3.5 font-display text-sm font-bold text-ink transition-colors hover:bg-sand-soft/50">
            <span>+ Tambah Lead Manual (WhatsApp / Telepon / Sosial Media)</span>
            <span class="text-xs font-semibold text-accent-deep">Buka / Tutup</span>
        </summary>

        <form method="POST" action="{{ route('admin.leads.store') }}" class="border-t border-hairline p-6 space-y-4">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label for="manual-name" class="siger-label">Nama Pelanggan <span class="text-status-danger-text">*</span></label>
                    <input
                        id="manual-name"
                        name="customer_name"
                        type="text"
                        required
                        value="{{ old('customer_name') }}"
                        placeholder="Nama pelanggan"
                        class="siger-input @error('customer_name') siger-input-error @enderror"
                    >
                    @error('customer_name')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="manual-phone" class="siger-label">Nomor WhatsApp <span class="text-status-danger-text">*</span></label>
                    <input
                        id="manual-phone"
                        name="customer_phone"
                        type="text"
                        required
                        value="{{ old('customer_phone') }}"
                        placeholder="08xx xxxx xxxx"
                        class="siger-input @error('customer_phone') siger-input-error @enderror"
                    >
                    @error('customer_phone')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="manual-area" class="siger-label">Area / Kecamatan <span class="text-status-danger-text">*</span></label>
                    <input
                        id="manual-area"
                        name="area"
                        type="text"
                        required
                        value="{{ old('area') }}"
                        placeholder="Contoh: Kedaton, Bandar Lampung"
                        class="siger-input @error('area') siger-input-error @enderror"
                    >
                    @error('area')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="manual-problem" class="siger-label">Jenis Kendala <span class="text-status-danger-text">*</span></label>
                    <select id="manual-problem" name="problem_type" required class="siger-input">
                        @foreach ($services as $service)
                            <option value="{{ $service['name'] }}" @selected(old('problem_type') === $service['name'])>
                                {{ $service['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="manual-source" class="siger-label">Sumber Lead</label>
                    <select id="manual-source" name="lead_source" class="siger-input">
                        @foreach ($sources as $key => $label)
                            <option value="{{ $key }}" @selected(old('lead_source', 'manual') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="manual-status" class="siger-label">Status Awal</label>
                    <select id="manual-status" name="status" class="siger-input">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', 'baru') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="manual-notes" class="siger-label">Catatan Kondisi</label>
                    <input
                        id="manual-notes"
                        name="problem_notes"
                        type="text"
                        value="{{ old('problem_notes') }}"
                        placeholder="Ringkasan keluhan saluran..."
                        class="siger-input"
                    >
                </div>
            </div>

            <div class="pt-1">
                <x-ui.button type="submit">
                    Simpan Lead Manual
                </x-ui.button>
            </div>
        </form>
    </details>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('admin.leads.index') }}" class="siger-card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="lg:col-span-2">
            <label for="filter-q" class="sr-only">Cari nama, nomor WA, atau area</label>
            <input
                id="filter-q"
                name="q"
                type="search"
                value="{{ $filters['q'] }}"
                placeholder="Cari nama, nomor WA, atau kecamatan..."
                class="siger-input"
            >
        </div>

        <div>
            <label for="filter-status" class="sr-only">Filter Status</label>
            <select id="filter-status" name="status" class="siger-input">
                <option value="">Status: Semua (6 Tahap)</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-source" class="sr-only">Filter Sumber</label>
            <select id="filter-source" name="source" class="siger-input">
                <option value="">Sumber: Semua</option>
                @foreach ($sources as $key => $label)
                    <option value="{{ $key }}" @selected($filters['source'] === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2">
            <x-ui.button type="submit" variant="moss" class="flex-1">
                Filter
            </x-ui.button>
            @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['source'] !== '' || $filters['area'] !== '')
                <x-ui.button variant="secondary" :href="route('admin.leads.index')" class="px-3">
                    Reset
                </x-ui.button>
            @endif
        </div>
    </form>

    @if ($leads->count() > 0)
        {{-- Desktop Table --}}
        <div class="siger-card mt-6 hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-hairline bg-sand-soft text-xs font-semibold text-ink-muted">
                    <tr>
                        <th class="px-5 py-3.5">ID &amp; Masuk</th>
                        <th class="px-5 py-3.5">Pelanggan &amp; WA</th>
                        <th class="px-5 py-3.5">Layanan &amp; Area</th>
                        <th class="px-5 py-3.5">Sumber</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Aksi &amp; Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @foreach ($leads as $lead)
                        @php
                            $leadCode = '#LD-'.str_pad((string) $lead->id, 3, '0', STR_PAD_LEFT);
                            $digits = preg_replace('/[^0-9]/', '', $lead->customer_phone);
                            $waPhone = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
                            $replyWaUrl = 'https://wa.me/'.$waPhone.'?text='.rawurlencode("Halo {$lead->customer_name}, kami dari tim Siger Rooter menindaklanjuti permintaan Anda untuk kendala {$lead->problem_type} di {$lead->area}.");
                        @endphp
                        <tr class="align-top transition-colors hover:bg-ground/60">
                            <td class="px-5 py-4 tabular-nums">
                                <p class="font-semibold text-accent-deep">{{ $leadCode }}</p>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ $lead->received_at?->locale('id')->translatedFormat('d M H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-ink">{{ $lead->customer_name }}</p>
                                <p class="mt-0.5 text-xs tabular-nums text-ink-muted">{{ $lead->customer_phone }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-ink">{{ $lead->problem_type }}</p>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ $lead->area }}</p>
                                @if ($lead->problem_notes)
                                    <p class="mt-1 max-w-xs text-xs leading-relaxed text-ink-muted">{{ $lead->problem_notes }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-ink-muted">
                                {{ config("siger.lead_sources.{$lead->lead_source}", $lead->lead_source) }}
                            </td>
                            <td class="px-5 py-4">
                                <x-status-badge :variant="$lead->status" />
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-ui.button variant="moss" size="sm" :href="$replyWaUrl" target="_blank" rel="noopener noreferrer">
                                        WA
                                    </x-ui.button>

                                    <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <label for="status-desk-{{ $lead->id }}" class="sr-only">Ubah status {{ $leadCode }}</label>
                                        <select
                                            id="status-desk-{{ $lead->id }}"
                                            name="status"
                                            class="siger-input w-auto min-w-[140px] py-1.5 text-xs"
                                        >
                                            @foreach ($statuses as $key => $label)
                                                <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <x-ui.button type="submit" variant="secondary" size="sm">
                                            Simpan
                                        </x-ui.button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.leads.destroy', $lead) }}"
                                        data-confirm-form
                                        data-confirm-message="Hapus data lead {{ $leadCode }} ({{ $lead->customer_name }})?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex min-h-[44px] items-center border border-status-danger-border bg-status-danger-bg px-3 py-1.5 text-xs font-semibold text-status-danger-text transition-colors hover:opacity-85 rounded-[var(--radius-button)]"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Structured Cards --}}
        <div class="mt-6 space-y-4 md:hidden">
            @foreach ($leads as $lead)
                @php
                    $leadCode = '#LD-'.str_pad((string) $lead->id, 3, '0', STR_PAD_LEFT);
                    $digits = preg_replace('/[^0-9]/', '', $lead->customer_phone);
                    $waPhone = str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
                    $replyWaUrl = 'https://wa.me/'.$waPhone.'?text='.rawurlencode("Halo {$lead->customer_name}, kami dari tim Siger Rooter menindaklanjuti permintaan Anda untuk kendala {$lead->problem_type} di {$lead->area}.");
                @endphp
                <article class="siger-card p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-accent-deep">{{ $leadCode }} &middot; {{ $lead->received_at?->format('d/m H:i') }}</span>
                        <x-status-badge :variant="$lead->status" />
                    </div>
                    <div>
                        <h2 class="font-display text-base font-bold text-ink">{{ $lead->customer_name }}</h2>
                        <p class="text-xs text-ink-muted">{{ $lead->customer_phone }} &middot; {{ config("siger.lead_sources.{$lead->lead_source}", $lead->lead_source) }}</p>
                    </div>
                    <p class="text-sm text-ink">{{ $lead->problem_type }} <span class="text-ink-muted">({{ $lead->area }})</span></p>
                    @if ($lead->problem_notes)
                        <p class="text-xs text-ink-muted">{{ $lead->problem_notes }}</p>
                    @endif

                    <div class="pt-3 border-t border-hairline space-y-2.5">
                        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <label for="status-mob-{{ $lead->id }}" class="sr-only">Ubah status {{ $leadCode }}</label>
                            <select id="status-mob-{{ $lead->id }}" name="status" class="siger-input flex-1">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-ui.button type="submit" variant="secondary">
                                Simpan
                            </x-ui.button>
                        </form>

                        <div class="grid grid-cols-2 gap-2">
                            <x-ui.button variant="moss" :href="$replyWaUrl" target="_blank" rel="noopener noreferrer">
                                Chat WA
                            </x-ui.button>
                            <form
                                method="POST"
                                action="{{ route('admin.leads.destroy', $lead) }}"
                                data-confirm-form
                                data-confirm-message="Hapus data lead {{ $leadCode }} ({{ $lead->customer_name }})?"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[44px] w-full items-center justify-center border border-status-danger-border bg-status-danger-bg px-3 py-2 text-sm font-semibold text-status-danger-text rounded-[var(--radius-button)]"
                                >
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $leads->links() }}
        </div>
    @else
        <div class="siger-card mt-6 p-8 text-center">
            <h2 class="font-display text-lg font-bold text-ink">Belum ada lead yang cocok dengan filter aktif</h2>
            <p class="mt-2 text-sm text-ink-muted">
                Coba reset filter pencarian, atau tambahkan permintaan baru secara manual melalui tombol di atas.
            </p>
            @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['source'] !== '' || $filters['area'] !== '')
                <div class="mt-4">
                    <x-ui.button variant="secondary" :href="route('admin.leads.index')">
                        Reset Semua Filter
                    </x-ui.button>
                </div>
            @endif
        </div>
    @endif
</x-layouts.admin>
