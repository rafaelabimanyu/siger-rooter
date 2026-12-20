<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Halaman Tidak Ditemukan (404) | {{ config('siger.brand.name', 'Siger Rooter') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-ground text-ink flex flex-col justify-between antialiased">
    <header class="border-b border-hairline bg-paper">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 text-ink no-underline">
                <span class="inline-flex h-9 w-9 items-center justify-center bg-moss text-xs font-semibold tracking-wider text-ink-inverse rounded-[var(--radius-arch)]">
                    <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                </span>
                <span class="font-display text-base font-bold">{{ config('siger.brand.name', 'Siger Rooter') }}</span>
            </a>
            <a href="{{ config('siger.contact.whatsapp_url', 'https://wa.me/628137011973') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[42px] items-center bg-action px-4 py-2 text-sm font-semibold text-paper hover:bg-action-hover rounded-[var(--radius-arch)]">
                WhatsApp 24/7
            </a>
        </div>
    </header>

    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col justify-center px-4 py-16 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-accent-deep">Kesalahan 404</p>
        <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-ink sm:text-[42px]">
            Halaman Tidak Ditemukan
        </h1>
        <p class="mt-3 max-w-[56ch] text-base leading-[1.7] text-ink-muted">
            Tautan yang Anda tuju mungkin sudah dipindahkan atau salah ketik. Anda tetap dapat menemukan layanan saluran mampet dan area kecamatan Lampung lewat menu di bawah.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ url('/') }}" class="inline-flex min-h-[46px] items-center justify-center bg-action px-5 py-2.5 text-sm font-semibold text-paper hover:bg-action-hover rounded-[var(--radius-arch)]">
                Kembali ke Beranda
            </a>
            <a href="{{ url('/layanan') }}" class="inline-flex min-h-[46px] items-center justify-center border border-border-strong bg-paper px-5 py-2.5 text-sm font-semibold text-ink hover:bg-sand-soft rounded-[var(--radius-arch)]">
                Lihat 6 Layanan
            </a>
            <a href="{{ url('/area') }}" class="inline-flex min-h-[46px] items-center justify-center border border-border-strong bg-paper px-5 py-2.5 text-sm font-semibold text-ink hover:bg-sand-soft rounded-[var(--radius-arch)]">
                Cari Area Lampung
            </a>
            <a href="{{ url('/artikel') }}" class="inline-flex min-h-[46px] items-center justify-center border border-border-strong bg-paper px-5 py-2.5 text-sm font-semibold text-ink hover:bg-sand-soft rounded-[var(--radius-arch)]">
                Artikel &amp; Panduan
            </a>
        </div>
    </main>

    <footer class="border-t border-hairline bg-paper py-5 text-center text-xs text-ink-muted">
        {{ config('siger.brand.name', 'Siger Rooter') }} &middot; Seluruh Provinsi Lampung &middot; WhatsApp {{ config('siger.contact.phone_display', '+62 813-7011-973') }}
    </footer>
</body>

</html>
