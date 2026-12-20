<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Panel Operasional | {{ config('siger.brand.name') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-ground text-ink flex flex-col antialiased">
    <header class="border-b border-hairline bg-paper">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">
            @php
                $brandLogoUrl = app(\App\Support\SiteSettingsManager::class)->logoUrl();
            @endphp
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-3 text-ink no-underline">
                @if ($brandLogoUrl)
                    <img src="{{ $brandLogoUrl }}" width="32" height="32" alt="{{ config('siger.brand.name') }}" class="h-8 w-8 shrink-0 object-contain rounded-[var(--radius-button)]">
                @else
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-[var(--radius-button)] bg-moss text-xs font-semibold tracking-wider text-ink-inverse" aria-hidden="true">
                        <span class="mr-1 inline-block h-1.5 w-1.5 rounded-full bg-terracotta"></span>SR
                    </span>
                @endif
                <span class="font-display text-base font-bold tracking-tight">{{ config('siger.brand.name') }}</span>
            </a>

            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center px-2 text-sm font-medium text-ink underline underline-offset-4 hover:text-accent-deep">
                Kembali ke Beranda
            </a>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-12 sm:px-6">
        <section class="siger-card w-full max-w-md p-7 sm:p-9" aria-labelledby="login-heading">
            <h1 id="login-heading" class="font-display text-2xl font-bold tracking-tight text-ink">
                Masuk Panel Operasional
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                Akses khusus tim operasional {{ config('siger.brand.name') }} untuk mengelola leads, artikel panduan, dan dokumentasi berizin.
            </p>

            @if ($errors->any())
                <div class="mt-5 border border-status-danger-border bg-status-danger-bg px-4 py-3 text-sm text-status-danger-text rounded-[var(--radius-button)]" role="alert">
                    Periksa kembali alamat email dan kata sandi Anda sebelum mencoba masuk lagi.
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <div>
                    <label for="email" class="siger-label">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="siger-input @error('email') siger-input-error @enderror"
                        placeholder="operator@sigerrooter.id"
                    >
                    @error('email')
                        <p id="email-error" class="siger-field-error">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="siger-label">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="siger-input @error('password') siger-input-error @enderror"
                        placeholder="Masukkan kata sandi"
                    >
                    @error('password')
                        <p id="password-error" class="siger-field-error">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <label for="remember" class="siger-check-card">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                    >
                    <span>Ingat sesi masuk di perangkat ini</span>
                </label>

                <x-ui.button type="submit" size="lg" class="w-full">
                    Masuk ke Panel Admin
                </x-ui.button>
            </form>
        </section>
    </main>

    <footer class="border-t border-hairline bg-sand-soft px-4 py-4 text-center text-xs text-ink-muted">
        {{ config('siger.brand.name') }} &middot; {{ config('siger.contact.maps_caption') }}
    </footer>
</body>

</html>
