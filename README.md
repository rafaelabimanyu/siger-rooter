# Siger Rooter Lampung

Website resmi dan panel CMS operasional **Siger Rooter**: jasa pelancaran pipa dan saluran air mampet mekanis memakai mesin rooter spiral baja RIDGID tanpa bongkar keramik dan tanpa bahan kimia keras untuk seluruh 15 kabupaten/kota & 229 kecamatan Provinsi Lampung (24/7).

## Stack & Prasyarat

- PHP `8.3+` (diuji di PHP `8.5`) dengan ekstensi `gd`, `fileinfo`, `pdo_mysql` / `pdo_sqlite`
- Composer `2.x`
- Node.js `20+` & npm
- Laravel `13`, Tailwind CSS `v4`, Vite

## Instalasi Cepat

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

### Mode Seeding

1. **Lokal & Staging (`APP_ENV=local` / `staging`):**
   ```bash
   php artisan migrate:fresh --seed
   ```
   `DatabaseSeeder` otomatis memanggil `ClientDemoExampleSeeder`: mengisi akun operator awal (`admin@sigerrooter.local` / `password`), 15 Kabupaten/Kota & 229 Kecamatan Provinsi Lampung, 6 layanan, 3 peralatan RIDGID, 9 artikel pilar, serta aset ilustrasi contoh dari `database/seeders/demo-assets/` ke `storage/app/public/demo/`, 3 contoh dokumentasi, 3 contoh lead, dan 3 ulasan placeholder (`[Placeholder Demo]`).

2. **Produksi (`APP_ENV=production`):**
   ```bash
   php artisan db:seed --force
   ```
   `DatabaseSeeder` otomatis melewati `ClientDemoExampleSeeder` sehingga produksi mulai bersih tanpa foto dummy, lead demo, maupun ulasan placeholder. Jika butuh demo manual kapan saja, jalankan `php artisan db:seed --class=ClientDemoExampleSeeder`.

## Menjalankan Server Lokal

Agar unggahan foto besar tidak terpotong batas default 2 MB milik PHP CLI:

```bash
php -d upload_max_filesize=20M -d post_max_size=25M artisan serve
```

Panel Admin tersedia di `/login` -> `/admin` (termasuk `10 Pengaturan Situs` untuk mengganti Logo, Background Hero, Kontak WA, Alamat, Maps, dan Media Sosial).

## Pengujian & Kualitas Kode

```bash
vendor/bin/pint --dirty --format agent
php artisan test --compact
```

## Checklist Sebelum Go-Live Produksi

- Ganti email & kata sandi operator default lewat `/admin/account`.
- Atur `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda.id`.
- Aktifkan indexing saat konten siap: `SIGER_INDEXING_ENABLED=true`.
- Isi opsional `SIGER_INDEXNOW_KEY`, `SIGER_GA4_ID` / `SIGER_GTM_ID`, dan `SIGER_LEAD_NOTIFY_EMAIL` + kredensial SMTP.
- Pastikan `public/storage` symlink aktif dan jalankan `npm run build`.
