@props([
    'rows' => [],
])

<div class="siger-card overflow-hidden">
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-hairline bg-sand-soft/90">
                    <th class="w-1/4 px-5 py-3.5 font-display text-xs font-bold uppercase tracking-wider text-ink">Aspek Penanganan</th>
                    <th class="w-3/8 px-5 py-3.5 font-display text-xs font-bold uppercase tracking-wider text-moss">Siger Rooter (Mekanis RIDGID)</th>
                    <th class="w-3/8 px-5 py-3.5 font-display text-xs font-bold uppercase tracking-wider text-ink-muted">Cara Konvensional / Rooter Tidak Terstandar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-hairline">
                @foreach ($rows as $row)
                    <tr class="align-top transition-colors hover:bg-ground/50">
                        <th scope="row" class="px-5 py-4 font-semibold text-ink">{{ $row['aspect'] }}</th>
                        <td class="bg-status-success-bg/35 px-5 py-4 leading-[1.65] text-ink">
                            <span class="mr-1.5 font-bold text-status-success-text" aria-hidden="true">&#10003;</span>
                            {{ $row['siger'] }}
                        </td>
                        <td class="px-5 py-4 leading-[1.65] text-ink-muted">{{ $row['conventional'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="divide-y divide-hairline md:hidden">
        @foreach ($rows as $row)
            <div class="divide-y divide-hairline/75">
                <div class="bg-sand-soft/55 px-5 py-3">
                    <h3 class="font-display text-base font-bold text-ink">{{ $row['aspect'] }}</h3>
                </div>
                <div class="bg-status-success-bg/30 px-5 py-3.5">
                    <p class="text-xs font-semibold text-status-success-text">&#10003; Siger Rooter (Mekanis RIDGID)</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink">{{ $row['siger'] }}</p>
                </div>
                <div class="bg-paper px-5 py-3.5">
                    <p class="text-xs font-semibold text-ink-muted">Cara Konvensional / Lainnya</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink-muted">{{ $row['conventional'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
