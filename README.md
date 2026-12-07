# ARUNA - Sistem Pendukung Keputusan Kurasi Produk UMKM

**ARUNA** adalah aplikasi web Sistem Pendukung Keputusan (SPK) untuk membantu Dinas Koperasi dan Usaha Mikro Kabupaten Sidoarjo mengelola pembobotan kriteria, memverifikasi legalitas wajib, menilai mutu produk bersama kurator, serta menyusun peringkat kelayakan produk pangan UMKM menuju pasar retail modern.

Aplikasi ini menggabungkan dua metode komputasi secara berurutan: **Analytical Hierarchy Process (AHP)** untuk menyusun bobot prioritas kriteria yang konsisten dan **Profile Matching** untuk membandingkan nilai aktual produk terhadap profil target ideal.

---

## Ringkasan Fitur Utama

| Modul | Peran | Kemampuan Utama |
| :--- | :--- | :--- |
| **Dashboard Operasional** | Admin & Kurator | Ringkasan KPI kurasi, progres penilaian aktif, tren produk layak retail antar periode, dan papan peringkat 5 besar (Chart.js). |
| **Kriteria & Rubrik Penilaian** | Admin | Pengelolaan 9 kriteria penilaian (aspek Kualitas Produk dan Kemasan), target nilai ideal, serta pengaturan aktif/nonaktif rubrik skala 1 sampai 5. |
| **Pembobotan Kriteria (AHP)** | Admin | Matriks perbandingan berpasangan Skala Saaty (1 sampai 9), perhitungan bobot prioritas (eigenvector), serta uji konsistensi otomatis (`CR <= 0.1`). |
| **Data Master Produk & Legalitas** | Admin | CRUD produk UMKM, unggah foto produk ke Neon Object Storage, pemeriksaan filter legalitas wajib (NIB, Sertifikat Halal, dan BPOM atau SP-PIRT), unduh template `.xlsx`, serta import massal Excel dengan ekstraksi foto paralel. |
| **Manajemen Periode Kurasi** | Admin | Pembuatan periode kurasi terikat sesi AHP aktif, penugasan kurator, pemilihan produk peserta, dan mekanisme kunci perubahan saat kurasi berjalan atau selesai. |
| **Ruang Kerja Penilaian** | Kurator | Alur penilaian produk langkah demi langkah berbasis rubrik skala, penyimpanan nilai dan catatan kurator secara asinkron (AJAX), pelacakan progres, dan finalisasi periode. |
| **Hasil Kurasi & Laporan Cetak** | Admin & Kurator | Papan peringkat otomatis, rincian gap per kriteria, rekomendasi evaluasi, validasi manual bersyarat (*override*) dengan catatan, serta cetak laporan resmi dinas. |
| **Manajemen Pengguna** | Admin | Pengelolaan akun Admin dan Kurator, kontrol peran (*role-based access control*), dan pencatatan aktivitas login terakhir. |
| **Tentang ARUNA** | Admin & Kurator | Panduan ringkas non-teknis mengenai cara kerja AHP, Profile Matching, alur kurasi, dan arti setiap status kelayakan produk. |

---

## Metode Keputusan

### 1. Filter Legalitas Wajib
Sebelum masuk pemeringkatan, setiap produk diperiksa kelengkapan legalitasnya:
- Memiliki **NIB** (Nomor Induk Berusaha),
- Memiliki **Sertifikat Halal**, dan
- Memiliki **BPOM** atau **SP-PIRT** (minimal salah satu).

Produk yang belum memenuhi ketiga syarat ini otomatis berstatus **Belum Layak** (`skor = 0`) dan mencantumkan daftar dokumen yang kurang.

### 2. Pembobotan Kriteria (AHP)
Admin menentukan tingkat kepentingan antar 9 kriteria (C1 sampai C9) menggunakan Skala Saaty (1 sampai 9). Sistem menghitung bobot prioritas dan memeriksa *Consistency Ratio* (`CR`). Sesi bobot hanya dapat disimpan dan diaktifkan jika `CR <= 0.1`.

### 3. Pemeringkatan Kelayakan (Profile Matching)
Setiap nilai aktual kurator dibandingkan terhadap nilai target kriteria (`Gap = Nilai Aktual - Nilai Target`) lalu dikonversi ke bobot gap (`0` -> `5.0`, `+1` -> `4.5`, `-1` -> `4.0`, hingga `-5` -> `0.0`). Skor akhir diperoleh dari penjumlahan `Bobot Gap x Bobot AHP` seluruh kriteria, menghasilkan tiga klasifikasi rekomendasi:

- **Layak Retail:** Lolos legalitas dan tidak memiliki gap negatif pada seluruh kriteria.
- **Layak Retail Bersyarat:** Lolos legalitas, skor akhir `>= 4.5`, dan gap terendah `>= -1` (dapat divalidasi menjadi **Layak Retail** dengan catatan resmi).
- **Belum Layak:** Tidak lolos legalitas, skor akhir `< 4.5`, atau memiliki gap di bawah `-1`.

---

## Arsitektur & Tech Stack

- **Backend:** Laravel 12 (`^12.0`), PHP `^8.2` (runtime produksi Vercel PHP 8.3 via `vercel-php@0.7.4`)
- **Frontend & Styling:** Blade Templates, Modular SCSS 4-layer (`sass-embedded ^1.99.0`), Vite 7 (`^7.0.7`), Bootstrap 4.6, Poppins, Lucide Icons (`^1.8.0`), Chart.js, DataTables, Select2
- **Database:** Neon PostgreSQL (`pdo_pgsql`, koneksi TLS `sslmode=require`)
- **Object Storage:** Neon Object Storage kompatibel S3 (`league/flysystem-aws-s3-v3 ^3.34`) dengan URL bertanda tangan sementara (*temporary signed URLs*)
- **Spreadsheet Engine:** PhpSpreadsheet (`phpoffice/phpspreadsheet ^5.7`) untuk generasi template `.xlsx` 2 sheet dan import data beserta gambar tertanam
- **Hosting:** Vercel Serverless (`api/index.php` dan `vercel.json`)

```text
dss-kurasi-demo/
├── api/                 # Entrypoint Vercel Serverless (setup /tmp/storage & error guard)
├── app/
│   ├── Http/
│   │   ├── Controllers/ # Controller per modul domain
│   │   └── Middleware/  # Middleware otorisasi peran (EnsureUserHasRole)
│   ├── Models/          # 11 model Eloquent domain SPK
│   └── Services/        # AhpService, KurasiScoreService, ProdukExcelService
├── config/              # Konfigurasi Laravel (termasuk disk S3 'neon')
├── database/
│   ├── dumps/           # Arsip dump SQL demo lama untuk referensi
│   ├── migrations/      # Skema tabel & data default kriteria, skala, dan AHP
│   └── seeders/         # DatabaseSeeder (akun default Admin & Kurator)
├── docs/                # PRD, Design System, Arsitektur, dan Panduan Instalasi
├── public/              # Aset statis, logo SVG ARUNA, dan output build Vite
├── resources/
│   ├── js/              # Entrypoint JavaScript aplikasi
│   ├── scss/            # Arsitektur SCSS 4-layer (base, layouts, components, pages)
│   └── views/           # Blade templates (base, layouts, admin, kurator, auth, modal)
└── routes/              # Definisi rute web dan endpoint JSON internal
```

---

## Prasyarat & Setup Lokal

### Prasyarat
- PHP `>= 8.2` dengan ekstensi `pdo_pgsql`, `pgsql`, `zip`, `gd`, `mbstring`, `openssl`, dan `fileinfo`
- Composer `>= 2.x`
- Node.js `>= 20.19` (atau `>= 22.12`) dan npm
- Database PostgreSQL (lokal atau Neon PostgreSQL) dan bucket S3-compatible (Neon Object Storage atau disk lokal)

### Langkah Instalasi

```bash
# 1. Pasang dependensi PHP dan frontend
composer install
npm install

# 2. Salin konfigurasi environment dan buat kunci aplikasi
cp .env.example .env
php artisan key:generate

# 3. Sesuaikan kredensial DB PostgreSQL dan Neon Object Storage pada file .env
# 4. Jalankan migrasi skema, data kriteria/AHP awal, dan seeder akun default
php artisan migrate --seed

# 5. Bangun aset produksi (opsional saat dev, wajib sebelum deploy)
npm run build

# 6. Jalankan server lokal Laravel dan Vite secara bersamaan
composer run dev
```

Setelah berjalan, buka aplikasi di `http://127.0.0.1:8000`.

### Akun Default Seeder (`DatabaseSeeder`)

| Peran | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Admin** | `admin@admin.com` | `password` |
| **Kurator** | `kurator@kurator.com` | `password` |

> Segera ubah kata sandi default pada lingkungan produksi.

### Variabel Environment Penting

| Grup | Variabel | Keterangan |
| :--- | :--- | :--- |
| **Aplikasi** | `APP_NAME`, `APP_ENV`, `APP_DEBUG`, `APP_KEY`, `APP_URL`, `APP_LOCALE=id` | Gunakan `APP_DEBUG=false` di produksi. |
| **Database** | `DB_CONNECTION=pgsql`, `DB_URL`, `DB_SSLMODE=require` | Mendukung koneksi pooled Neon PostgreSQL (`ATTR_EMULATE_PREPARES`). |
| **Object Storage** | `FILESYSTEM_DISK=neon`, `NEON_STORAGE_ACCESS_KEY_ID`, `NEON_STORAGE_SECRET_ACCESS_KEY`, `NEON_STORAGE_REGION`, `NEON_STORAGE_BUCKET`, `NEON_STORAGE_ENDPOINT`, `NEON_STORAGE_URL`, `NEON_STORAGE_USE_PATH_STYLE_ENDPOINT=true` | Penyimpanan foto produk di folder `produk/`. |
| **Sesi Serverless** | `SESSION_DRIVER=cookie`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `SESSION_DOMAIN=` | Direkomendasikan untuk Vercel Serverless agar sesi konsisten lintas instance. |

---

## Catatan Deployment Vercel

1. Pastikan aset Vite terbaru sudah dibangun dengan `npm run build` sebelum rilis agar `public/build/manifest.json` sinkron dengan berkas di `public/build/assets/`.
2. Atur seluruh variabel environment produksi melalui **Vercel Project Settings -> Environment Variables** (jangan pernah menyertakan file `.env` ke repository).
3. Batas ukuran payload request Vercel Serverless Function adalah `4.5 MB`; untuk import massal Excel berisi banyak foto beresolusi tinggi, kompres gambar terlebih dahulu atau jalankan import pada server lokal/non-serverless dengan `upload_max_filesize >= 20M`.

---

## Dokumentasi Proyek

Spesifikasi lengkap tersimpan di direktori [docs/](docs/):

- [Product Requirements Document (PRD)](docs/prd.md)
- [Design System & UX Guidelines](docs/design.md)
- [System Architecture](docs/architecture.md)
- [Panduan Instalasi & Setup Lokal](docs/installation.md)
