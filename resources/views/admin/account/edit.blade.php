<x-layouts.admin title="Pengaturan Akun Operator">
    <div class="border-b border-hairline pb-5">
        <h1 class="font-display text-2xl font-bold text-ink">Pengaturan Akun Operator</h1>
        <p class="mt-1 text-sm text-ink-muted">Perbarui nama, email login, dan kata sandi kuat sebelum website naik ke hosting produksi.</p>
    </div>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.account.profile') }}" class="siger-card space-y-5 p-6 h-fit">
            @csrf
            @method('PUT')
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-lg font-bold text-ink">Profil Operator</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Nama dan email ini digunakan untuk masuk ke panel operasional.</p>
            </div>
            <div>
                <label for="acc-name" class="siger-label">Nama Operator <span class="text-status-danger-text">*</span></label>
                <input
                    id="acc-name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $user->name) }}"
                    class="siger-input @error('name') siger-input-error @enderror"
                >
                @error('name')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="acc-email" class="siger-label">Email Login <span class="text-status-danger-text">*</span></label>
                <input
                    id="acc-email"
                    name="email"
                    type="email"
                    required
                    value="{{ old('email', $user->email) }}"
                    class="siger-input @error('email') siger-input-error @enderror"
                >
                @error('email')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
            <x-ui.button type="submit" variant="moss" size="lg">
                Simpan Profil
            </x-ui.button>
        </form>

        <form method="POST" action="{{ route('admin.account.password') }}" class="siger-card space-y-5 p-6 h-fit">
            @csrf
            @method('PUT')
            <div class="border-b border-hairline pb-3">
                <h2 class="font-display text-lg font-bold text-ink">Ubah Kata Sandi</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
            </div>
            <div>
                <label for="acc-current-pass" class="siger-label">Kata Sandi Saat Ini <span class="text-status-danger-text">*</span></label>
                <input
                    id="acc-current-pass"
                    name="current_password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="siger-input @error('current_password') siger-input-error @enderror"
                >
                @error('current_password')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="acc-new-pass" class="siger-label">Kata Sandi Baru <span class="text-status-danger-text">*</span></label>
                <input
                    id="acc-new-pass"
                    name="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="siger-input @error('password') siger-input-error @enderror"
                >
                @error('password')
                    <p class="siger-field-error">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="acc-confirm-pass" class="siger-label">Ulangi Kata Sandi Baru <span class="text-status-danger-text">*</span></label>
                <input
                    id="acc-confirm-pass"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    class="siger-input"
                >
            </div>
            <x-ui.button type="submit" size="lg">
                Perbarui Kata Sandi
            </x-ui.button>
        </form>
    </div>
</x-layouts.admin>
