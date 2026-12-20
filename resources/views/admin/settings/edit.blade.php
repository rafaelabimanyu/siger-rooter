<x-layouts.admin title="Pengaturan Situs & Branding">
    <header class="border-b border-hairline pb-5">
        <h1 class="font-display text-2xl font-bold text-ink">Pengaturan Situs, Logo &amp; Kontak</h1>
        <p class="mt-1 text-sm text-ink-muted">
            Ubah logo resmi, background image Hero Beranda, nomor WhatsApp, alamat basis, link Google Maps, serta media sosial tanpa menyentuh kode.
        </p>
    </header>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-8 lg:grid-cols-12">
        @csrf
        @method('PUT')

        <div class="space-y-6 lg:col-span-7">
            {{-- 1. Identitas & Kontak Operasional --}}
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Identitas Brand &amp; Kontak 24/7</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">Otomatis memperbarui header, footer, semua tombol WhatsApp, dan schema JSON-LD Plumber.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="set-brand-name" class="siger-label">Nama Brand <span class="text-status-danger-text">*</span></label>
                        <input id="set-brand-name" name="brand_name" type="text" required value="{{ old('brand_name', $values['brand_name']) }}" class="siger-input @error('brand_name') siger-input-error @enderror">
                        @error('brand_name')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="set-hours" class="siger-label">Jam Operasional <span class="text-status-danger-text">*</span></label>
                        <input id="set-hours" name="brand_hours" type="text" required value="{{ old('brand_hours', $values['brand_hours']) }}" class="siger-input @error('brand_hours') siger-input-error @enderror">
                        @error('brand_hours')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="set-tagline" class="siger-label">Tagline Brand <span class="text-status-danger-text">*</span></label>
                    <input id="set-tagline" name="brand_tagline" type="text" required value="{{ old('brand_tagline', $values['brand_tagline']) }}" class="siger-input @error('brand_tagline') siger-input-error @enderror">
                    @error('brand_tagline')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="set-phone" class="siger-label">Nomor Telepon Tampil <span class="text-status-danger-text">*</span></label>
                        <input id="set-phone" name="phone_display" type="text" required value="{{ old('phone_display', $values['phone_display']) }}" placeholder="+62 813-7011-973" class="siger-input @error('phone_display') siger-input-error @enderror">
                        @error('phone_display')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="set-wa" class="siger-label">Nomor WhatsApp (Format 62...) <span class="text-status-danger-text">*</span></label>
                        <input id="set-wa" name="whatsapp_number" type="text" required value="{{ old('whatsapp_number', $values['whatsapp_number']) }}" placeholder="628137011973" class="siger-input @error('whatsapp_number') siger-input-error @enderror">
                        <p class="siger-field-hint">Hanya angka kode negara 62 tanpa spasi/tanda plus.</p>
                        @error('whatsapp_number')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="set-address" class="siger-label">Alamat Basis Operasional <span class="text-status-danger-text">*</span></label>
                    <textarea id="set-address" name="address" rows="2" required class="siger-input @error('address') siger-input-error @enderror">{{ old('address', $values['address']) }}</textarea>
                    @error('address')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="set-maps-url" class="siger-label">URL Google Maps Resmi <span class="text-status-danger-text">*</span></label>
                        <input id="set-maps-url" name="maps_url" type="url" required value="{{ old('maps_url', $values['maps_url']) }}" class="siger-input @error('maps_url') siger-input-error @enderror">
                        @error('maps_url')
                            <p class="siger-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="set-maps-caption" class="siger-label">Caption Lokasi Singkat</label>
                        <input id="set-maps-caption" name="maps_caption" type="text" value="{{ old('maps_caption', $values['maps_caption']) }}" placeholder="Margodadi, Metro Selatan · Buka 24/7" class="siger-input">
                    </div>
                </div>
            </div>

            {{-- 2. Media Sosial --}}
            <div class="siger-card space-y-4 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Link Media Sosial (Opsional)</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">Link yang diisi otomatis tampil di Footer publik dan masuk properti sameAs pada schema JSON-LD.</p>
                </div>

                <div>
                    <label for="set-ig" class="siger-label">Instagram URL</label>
                    <input id="set-ig" name="social_instagram" type="url" value="{{ old('social_instagram', $values['social_instagram']) }}" placeholder="https://instagram.com/sigerrooter" class="siger-input @error('social_instagram') siger-input-error @enderror">
                    @error('social_instagram')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="set-tiktok" class="siger-label">TikTok URL</label>
                    <input id="set-tiktok" name="social_tiktok" type="url" value="{{ old('social_tiktok', $values['social_tiktok']) }}" placeholder="https://www.tiktok.com/@sigerrooter" class="siger-input @error('social_tiktok') siger-input-error @enderror">
                    @error('social_tiktok')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="set-fb" class="siger-label">Facebook URL</label>
                    <input id="set-fb" name="social_facebook" type="url" value="{{ old('social_facebook', $values['social_facebook']) }}" placeholder="https://www.facebook.com/sigerrooter" class="siger-input @error('social_facebook') siger-input-error @enderror">
                    @error('social_facebook')
                        <p class="siger-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Right Column: Logo & Hero BG --}}
        <div class="space-y-6 lg:col-span-5">
            <div class="siger-card space-y-5 p-6">
                <div class="border-b border-hairline pb-3">
                    <h2 class="font-display text-base font-bold text-ink">Logo &amp; Background Hero Beranda</h2>
                    <p class="mt-0.5 text-xs text-ink-muted">Gunakan PNG transparan atau WebP rapi untuk logo, dan foto horizontal 16:9 untuk latar Hero.</p>
                </div>

                <x-admin.image-upload
                    id="set-logo"
                    name="brand_logo"
                    label="Logo Brand Resmi (Opsional)"
                    aspect="aspect-[16/9]"
                    :current-url="$logoUrl"
                    :current-alt="$values['brand_name']"
                    :current-caption="$hasCustomLogo ? 'Menggunakan logo resmi unggahan Anda.' : 'Kosongkan untuk tetap memakai monogram SR.'"
                    :remove-name="$hasCustomLogo ? 'remove_brand_logo' : null"
                    remove-label="Hapus logo custom (kembali ke monogram SR)"
                />

                <div class="border-t border-hairline pt-5">
                    <x-admin.image-upload
                        id="set-hero-bg"
                        name="hero_bg_image"
                        label="Background Image Hero Beranda (16:9)"
                        aspect="aspect-[16/9]"
                        :current-url="$heroBgUrl"
                        current-alt="Latar Hero Beranda"
                        :current-caption="$hasCustomHeroBg ? 'Menggunakan background hero custom Anda.' : 'Saat ini memakai background editorial default bawaan.'"
                        :remove-name="$hasCustomHeroBg ? 'remove_hero_bg_image' : null"
                        remove-label="Hapus background custom (kembali ke default)"
                    />
                </div>

                <x-ui.button type="submit" size="lg" class="w-full">
                    Simpan Pengaturan Situs
                </x-ui.button>
            </div>
        </div>
    </form>
</x-layouts.admin>
