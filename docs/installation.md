# Panduan Instalasi & Setup Proyek (ARUNA - SPK Kurasi UMKM)

Dokumen ini menjelaskan langkah setup lokal **ARUNA** (SPK Kurasi Produk UMKM) untuk stack **Laravel 12 + SCSS + Neon PostgreSQL + Neon Object Storage**.

## 1. Prasyarat Sistem

Pastikan perangkat lokal memiliki perangkat lunak berikut:

1. **PHP >= 8.2** dengan ekstensi aktif: `pdo_pgsql`, `pgsql`, `zip`, `gd`, `mbstring`, `openssl`, `fileinfo`.
2. **Composer >= 2.x** untuk manajemen dependensi PHP.
3. **Node.js >= 20.19** (atau >= 22.12) untuk Vite 7 dan `sass-embedded`.
4. **Akun & Branch Neon** (PostgreSQL + Neon Object Storage) atau PostgreSQL lokal untuk pengembangan.

## 2. Konfigurasi Environment (`.env`)

1. Salin berkas template environment:

   ```bash
   cp .env.example .env
   ```

2. Isi konfigurasi **Neon PostgreSQL** pada `.env`:

   ```ini
   DB_CONNECTION=pgsql
   DB_URL="postgresql://<user>:<password>@<neon-host>/<dbname>?sslmode=require"
   DB_SSLMODE=require
   ```

3. Isi konfigurasi **Neon Object Storage (S3-compatible)** untuk penyimpanan foto produk:

   ```ini
   FILESYSTEM_DISK=neon
   NEON_STORAGE_ACCESS_KEY_ID=<access-key>
   NEON_STORAGE_SECRET_ACCESS_KEY=<secret-key>
   NEON_STORAGE_REGION=auto
   NEON_STORAGE_BUCKET=<bucket-name>
   NEON_STORAGE_ENDPOINT=<neon-s3-endpoint>
   NEON_STORAGE_URL=<public-bucket-url>
   NEON_STORAGE_USE_PATH_STYLE_ENDPOINT=true
   ```

> Jangan pernah commit berkas `.env` ke repository Git.

## 3. Instalasi Dependensi & Migrasi Database

Jalankan perintah berikut secara berurutan di root proyek:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
```

Untuk data demo lokal tambahan, arsip dump MySQL lama tersedia di `database/dumps/kurasi_demo_mysql.sql` sebagai referensi struktur data awal.

## 4. Menjalankan Server Pengembangan

Jalankan server Laravel dan compiler Vite SCSS secara bersamaan:

```bash
composer run dev
```

Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

## 5. Catatan Deployment Vercel

- Build aset produksi terlebih dahulu dengan `npm run build` sebelum deploy jika `public/build` di-commit ke branch target.
- Atur seluruh variabel environment (`APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_URL`, `NEON_STORAGE_*`, `SESSION_DRIVER=cookie`, `SESSION_SECURE_COOKIE=true`) di Dashboard Vercel, bukan di kode sumber.

## 6. Troubleshooting Umum

- **`could not find driver` saat migrasi:** Aktifkan ekstensi `pdo_pgsql` dan `pgsql` di `php.ini`, lalu restart terminal/web server.
- **Error import/export Excel:** Pastikan ekstensi PHP `zip` dan `gd` aktif.
- **Perintah `npm` diblokir di PowerShell Windows:** Jalankan `Set-ExecutionPolicy RemoteSigned -Scope CurrentUser` lalu buka ulang terminal.
