<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Gangguan Sementara (500) | {{ config('siger.brand.name', 'Siger Rooter') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-ground text-ink flex flex-col justify-between antialiased">
    <main class="mx-auto flex w-full max-w-2xl flex-1 flex-col justify-center px-4 py-16 sm:px-6">
        <p class="text-xs font-semibold uppercase tracking-wider text-accent-deep">Kesalahan Server 500</p>
        <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-ink sm:text-[38px]">
            Terjadi Gangguan Sementara di Sisi Server
        </h1>
        <p class="mt-3 text-base leading-[1.7] text-ink-muted">
            Silakan muat ulang halaman beberapa saat lagi. Jika Anda membutuhkan teknisi saluran mampet darurat 24/7 di Lampung, hubungi kami langsung lewat WhatsApp.
        </p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ config('siger.contact.whatsapp_url', 'https://wa.me/628137011973') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[46px] items-center justify-center bg-action px-5 py-2.5 text-sm font-semibold text-paper hover:bg-action-hover rounded-[var(--radius-arch)]">
                Hubungi WhatsApp 24/7
            </a>
            <a href="{{ url('/') }}" class="inline-flex min-h-[46px] items-center justify-center border border-border-strong bg-paper px-5 py-2.5 text-sm font-semibold text-ink hover:bg-sand-soft rounded-[var(--radius-arch)]">
                Kembali ke Beranda
            </a>
        </div>
    </main>
</body>

</html>
