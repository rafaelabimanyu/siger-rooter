@props([
    'citySlug',
    'class' => '',
])

@php
    $landmarks = [
        'bandar-lampung' => 'Tugu Adipura & Teluk Lampung',
        'metro' => 'Masjid Taqwa & Taman Merdeka',
        'lampung-selatan' => 'Menara Siger & Krakatau',
        'pesawaran' => 'Pulau Pahawang & Teluk',
        'pringsewu' => 'Tugu Bambu Seribu',
        'lampung-tengah' => 'Tugu Kopiah Emas Gunung Sugih',
        'lampung-timur' => 'Gajah Sumatera Way Kambas',
        'lampung-utara' => 'Tugu Payan Mas Kotabumi',
        'tanggamus' => 'Gunung Tanggamus & Kiluan',
        'tulang-bawang' => 'Jembatan Way Tulang Bawang',
        'tulang-bawang-barat' => 'Masjid 99 Cahaya Tubaba',
        'way-kanan' => 'Air Terjun Curup Gangsa',
        'mesuji' => 'Sungai Mesuji & Rumah Panggung',
        'lampung-barat' => 'Gunung Pesagi & Kopi Liwa',
        'pesisir-barat' => 'Ombak Selancar Krui',
    ];
@endphp

<svg
    viewBox="0 0 240 150"
    fill="none"
    xmlns="http://www.w3.org/2000/svg"
    aria-hidden="true"
    {{ $attributes->merge(['class' => $class]) }}
>
    @switch($citySlug)
        @case('bandar-lampung')
            {{-- Tugu Adipura Bandar Lampung + Teluk & Bukit --}}
            <path d="M0 134 C46 112, 92 114, 138 130 C178 142, 212 126, 240 120 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.22" />
            <path d="M108 132 L114 78 L122 54 L132 54 L140 78 L146 132 Z" fill="currentColor" fill-opacity="0.46" />
            <path d="M96 132 L106 86 L116 86 L112 132 Z M142 132 L138 86 L148 86 L158 132 Z" fill="currentColor" fill-opacity="0.34" />
            <path d="M127 24 C112 40, 112 54, 127 65 C142 54, 142 40, 127 24 Z" fill="var(--color-action)" fill-opacity="0.58" />
            <path d="M100 132 L154 132 L162 142 L92 142 Z" fill="currentColor" fill-opacity="0.48" />
            <path d="M18 140 Q62 132 104 140 T192 140 T240 138" stroke="currentColor" stroke-opacity="0.38" stroke-width="2" />
            @break

        @case('metro')
            {{-- Masjid Taqwa Kota Metro (Kubah + Menara Kembar + Taman Merdeka) --}}
            <path d="M0 138 L240 138 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.22" />
            <rect x="64" y="42" width="12" height="96" fill="currentColor" fill-opacity="0.38" />
            <path d="M62 42 L70 22 L78 42 Z" fill="var(--color-action)" fill-opacity="0.56" />
            <rect x="184" y="42" width="12" height="96" fill="currentColor" fill-opacity="0.38" />
            <path d="M182 42 L190 22 L198 42 Z" fill="var(--color-action)" fill-opacity="0.56" />
            <path d="M84 96 C84 60, 176 60, 176 96 Z" fill="currentColor" fill-opacity="0.46" />
            <path d="M128 50 L130 66 L132 50 Z" fill="var(--color-action)" fill-opacity="0.62" />
            <rect x="78" y="96" width="104" height="42" fill="currentColor" fill-opacity="0.36" />
            <path d="M98 138 L98 112 A10 10 0 0 1 118 112 L118 138 M142 138 L142 112 A10 10 0 0 1 162 112 L162 138" stroke="var(--color-paper)" stroke-opacity="0.6" stroke-width="2" />
            @break

        @case('lampung-selatan')
            {{-- Menara Siger Bakauheni + Siluet Gunung Krakatau --}}
            <path d="M0 144 L44 96 L72 114 L92 144 Z" fill="currentColor" fill-opacity="0.26" />
            <path d="M82 144 C112 116, 174 114, 240 136 L240 150 L82 150 Z" fill="currentColor" fill-opacity="0.26" />
            {{-- Mahkota Siger 9 pucuk --}}
            <path d="M104 106 L112 72 L124 90 L134 56 L146 84 L160 40 L174 84 L186 56 L196 90 L208 72 L216 106 Z" fill="var(--color-action)" fill-opacity="0.56" />
            <rect x="112" y="106" width="96" height="28" fill="currentColor" fill-opacity="0.42" />
            <path d="M148 134 L148 116 A12 12 0 0 1 172 116 L172 134 Z" fill="var(--color-paper)" fill-opacity="0.5" />
            @break

        @case('pesawaran')
            {{-- Pulau Pahawang + Perahu Wisata + Pohon Kelapa --}}
            <path d="M36 122 C74 84, 134 82, 186 122 Z" fill="currentColor" fill-opacity="0.24" />
            <path d="M148 122 C178 96, 214 96, 240 122 Z" fill="currentColor" fill-opacity="0.18" />
            <path d="M158 110 C156 82, 166 64, 178 48" stroke="currentColor" stroke-opacity="0.38" stroke-width="4" stroke-linecap="round" />
            <path d="M178 48 C162 42, 150 48, 144 58 M178 48 C186 34, 202 36, 212 48 M178 48 C194 48, 204 58, 206 70 M178 48 C164 56, 156 66, 156 76" stroke="currentColor" stroke-opacity="0.34" stroke-width="3" stroke-linecap="round" />
            <path d="M52 132 L114 132 L104 142 L60 142 Z" fill="var(--color-action)" fill-opacity="0.42" />
            <path d="M84 132 L84 102 L106 124 Z" fill="var(--color-action)" fill-opacity="0.32" />
            <path d="M0 144 Q40 136 80 144 T160 144 T240 142 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.2" />
            @break

        @case('pringsewu')
            {{-- Tugu Bambu Seribu Pringsewu --}}
            <path d="M98 144 L98 34 M124 144 L124 20 M150 144 L150 38 M174 144 L174 52" stroke="currentColor" stroke-opacity="0.32" stroke-width="7" stroke-linecap="round" />
            <path d="M93 62 L103 62 M93 96 L103 96 M119 52 L129 52 M119 88 L129 88 M145 72 L155 72 M145 106 L155 106 M169 86 L179 86" stroke="var(--color-paper)" stroke-opacity="0.65" stroke-width="2" />
            <path d="M124 38 C142 26, 160 28, 170 40 C154 44, 138 44, 124 38 Z" fill="var(--color-action)" fill-opacity="0.42" />
            <path d="M98 60 C78 48, 62 52, 54 64 C70 66, 84 66, 98 60 Z" fill="currentColor" fill-opacity="0.26" />
            <path d="M150 64 C172 52, 192 56, 202 68 C184 70, 166 70, 150 64 Z" fill="currentColor" fill-opacity="0.24" />
            <path d="M64 144 L212 144 L220 150 L56 150 Z" fill="currentColor" fill-opacity="0.22" />
            @break

        @case('lampung-tengah')
            {{-- Tugu Kopiah Emas / Tugu Canang Gunung Sugih --}}
            <path d="M0 140 L240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.16" />
            <path d="M96 140 L108 82 L164 82 L176 140 Z" fill="currentColor" fill-opacity="0.24" />
            <path d="M104 82 C104 44, 168 44, 168 82 Z" fill="var(--color-action)" fill-opacity="0.42" />
            <path d="M116 48 L136 24 L156 48 Z" fill="var(--color-action)" fill-opacity="0.34" />
            <path d="M84 140 L188 140 L182 126 L90 126 Z" fill="currentColor" fill-opacity="0.32" />
            <path d="M24 140 C52 124, 72 124, 96 140 M176 140 C198 124, 218 124, 240 140" stroke="currentColor" stroke-opacity="0.22" stroke-width="2" />
            @break

        @case('lampung-timur')
            {{-- Siluet Gajah Sumatera Way Kambas + Pohon Sabana --}}
            <path d="M0 140 L240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.18" />
            {{-- Pohon sabana --}}
            <path d="M196 140 L196 76" stroke="currentColor" stroke-opacity="0.28" stroke-width="5" />
            <ellipse cx="196" cy="64" rx="34" ry="14" fill="currentColor" fill-opacity="0.2" />
            {{-- Siluet Gajah Sumatera --}}
            <path d="M76 140 L76 108 C76 88, 92 74, 114 74 L144 74 C158 74, 168 84, 168 98 L168 140 L154 140 L154 114 L136 114 L136 140 L122 140 L122 114 L104 114 L104 140 L90 140 L90 112 C84 112, 82 122, 82 140 Z" fill="currentColor" fill-opacity="0.32" />
            <path d="M164 84 C178 86, 184 96, 182 116 C181 124, 187 128, 192 124" stroke="currentColor" stroke-opacity="0.34" stroke-width="7" stroke-linecap="round" />
            <path d="M164 102 C174 108, 182 108, 188 102" stroke="var(--color-action)" stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
            @break

        @case('lampung-utara')
            {{-- Tugu Payan Mas Kotabumi (9 Tombak Pusaka) --}}
            <path d="M0 140 C60 124, 160 124, 240 138 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.16" />
            <path d="M132 138 L132 30 M116 138 L112 46 M148 138 L152 46 M100 138 L92 64 M164 138 L172 64" stroke="currentColor" stroke-opacity="0.3" stroke-width="4" stroke-linecap="round" />
            <path d="M132 18 L126 36 L138 36 Z M112 36 L106 50 L118 50 Z M152 36 L146 50 L158 50 Z" fill="var(--color-action)" fill-opacity="0.46" />
            <path d="M92 138 L172 138 L164 114 L100 114 Z" fill="currentColor" fill-opacity="0.28" />
            @break

        @case('tanggamus')
            {{-- Gunung Tanggamus + Gelombang Teluk Kiluan + Siluet Lumba-lumba --}}
            <path d="M16 138 L116 32 L214 138 Z" fill="currentColor" fill-opacity="0.24" />
            <path d="M88 62 L116 32 L144 62 L128 56 L116 66 L104 56 Z" fill="var(--color-action)" fill-opacity="0.36" />
            <path d="M124 138 L176 78 L240 138 Z" fill="currentColor" fill-opacity="0.16" />
            {{-- Busur lumba-lumba Teluk Kiluan --}}
            <path d="M150 126 C162 104, 188 104, 198 124" stroke="var(--color-action)" stroke-opacity="0.52" stroke-width="4" stroke-linecap="round" />
            <path d="M0 142 Q40 134 80 142 T160 142 T240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.22" />
            @break

        @case('tulang-bawang')
            {{-- Jembatan Lengkung Way Tulang Bawang --}}
            <path d="M14 114 L236 114" stroke="currentColor" stroke-opacity="0.36" stroke-width="5" />
            <path d="M36 114 C68 50, 176 50, 208 114" stroke="var(--color-action)" stroke-opacity="0.46" stroke-width="5" />
            <path d="M74 114 L74 74 M104 114 L104 62 M138 114 L138 62 M168 114 L168 74" stroke="currentColor" stroke-opacity="0.28" stroke-width="2.5" />
            <rect x="44" y="114" width="10" height="28" fill="currentColor" fill-opacity="0.3" />
            <rect x="190" y="114" width="10" height="28" fill="currentColor" fill-opacity="0.3" />
            <path d="M0 140 Q48 132 96 140 T192 140 T240 138 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.2" />
            @break

        @case('tulang-bawang-barat')
            {{-- Masjid 99 Cahaya (Baitus Shobur) & Sesat Agung Tubaba --}}
            <path d="M0 140 L240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.16" />
            <path d="M92 140 L106 34 L122 140 Z" fill="currentColor" fill-opacity="0.3" />
            <path d="M118 140 L136 22 L154 140 Z" fill="var(--color-action)" fill-opacity="0.42" />
            <path d="M148 140 L166 42 L182 140 Z" fill="currentColor" fill-opacity="0.26" />
            <path d="M74 114 L198 114 L206 140 L66 140 Z" fill="currentColor" fill-opacity="0.2" />
            <line x1="136" y1="36" x2="136" y2="112" stroke="var(--color-paper)" stroke-opacity="0.55" stroke-width="2" />
            @break

        @case('way-kanan')
            {{-- Air Terjun Curup Gangsa & Tebing Perbukitan --}}
            <path d="M0 78 L78 78 L92 144 L0 144 Z" fill="currentColor" fill-opacity="0.22" />
            <path d="M174 72 L240 72 L240 144 L160 144 Z" fill="currentColor" fill-opacity="0.22" />
            <path d="M92 74 L92 138 M108 74 L108 138 M124 74 L124 138 M140 74 L140 138 M156 74 L156 138" stroke="var(--color-action)" stroke-opacity="0.42" stroke-width="4" stroke-dasharray="14 6" stroke-linecap="round" />
            <path d="M68 140 Q124 128 180 140 T240 140 L240 150 L0 150 L0 142 Z" fill="currentColor" fill-opacity="0.24" />
            @break

        @case('mesuji')
            {{-- Sungai Mesuji & Rumah Panggung / Perahu Klotok --}}
            <path d="M84 86 L132 52 L180 86 Z" fill="var(--color-action)" fill-opacity="0.42" />
            <rect x="96" y="86" width="72" height="30" fill="currentColor" fill-opacity="0.28" />
            <path d="M104 116 L104 138 M126 116 L126 138 M148 116 L148 138 M162 116 L162 138" stroke="currentColor" stroke-opacity="0.34" stroke-width="3" />
            <path d="M18 136 L74 136 L66 144 L24 144 Z" fill="currentColor" fill-opacity="0.32" />
            <path d="M0 142 Q44 136 88 142 T176 142 T240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.2" />
            @break

        @case('lampung-barat')
            {{-- Gunung Pesagi, Danau Ranau & Terasering Kopi Liwa --}}
            <path d="M18 138 L92 40 L152 138 Z" fill="currentColor" fill-opacity="0.24" />
            <path d="M108 138 L168 54 L232 138 Z" fill="currentColor" fill-opacity="0.2" />
            <path d="M0 124 C56 112, 114 116, 168 134" stroke="var(--color-action)" stroke-opacity="0.42" stroke-width="3" />
            <path d="M0 136 C64 124, 128 128, 240 138 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.2" />
            <circle cx="192" cy="44" r="14" fill="var(--color-action)" fill-opacity="0.28" />
            @break

        @case('pesisir-barat')
            {{-- Ombak Selancar Krui & Pohon Kelapa Pesisir --}}
            <path d="M36 140 C58 84, 126 60, 174 86 C154 90, 144 102, 150 116 C126 106, 98 116, 94 140 Z" fill="currentColor" fill-opacity="0.28" />
            <path d="M58 140 C78 102, 126 84, 162 96" stroke="var(--color-action)" stroke-opacity="0.46" stroke-width="3.5" stroke-linecap="round" />
            <path d="M196 140 C190 104, 198 76, 212 52" stroke="currentColor" stroke-opacity="0.34" stroke-width="4" stroke-linecap="round" />
            <path d="M212 52 C194 46, 182 52, 176 62 M212 52 C222 40, 232 42, 238 52 M212 52 C226 54, 234 64, 236 74" stroke="currentColor" stroke-opacity="0.3" stroke-width="3" stroke-linecap="round" />
            <path d="M0 142 Q48 134 96 142 T192 142 T240 140 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.2" />
            @break

        @default
            <path d="M0 136 C64 98, 152 96, 240 130 L240 150 L0 150 Z" fill="currentColor" fill-opacity="0.22" />
    @endswitch
</svg>
