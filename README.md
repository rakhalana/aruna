# ARUNA - SPK Kurasi Produk UMKM Kabupaten Sidoarjo

**ARUNA** (*Asesmen, Ranking UMKM, & Nilai Akurat*) adalah Sistem Pendukung Keputusan (DSS) berbasis web untuk digitalisasi, pembobotan kriteria, penilaian kurasi, dan pemeringkatan kelayakan produk pangan UMKM Kabupaten Sidoarjo menggunakan metode hybrid **Analytical Hierarchy Process (AHP)** dan **Profile Matching**.

## Ringkasan Fitur Utama

- **Manajemen Kriteria & Rubrik (1-5):** Pengelolaan 9 kriteria penilaian (aspek Kualitas Produk dan Kemasan), profil target nilai ideal, serta rubrik skala aktif.
- **Pembobotan AHP:** Perbandingan berpasangan Skala Saaty, perhitungan eigenvector, dan validasi Consistency Ratio (`CR <= 0.1`) per sesi aktif.
- **Data Master Produk & Filter Legalitas:** CRUD produk UMKM, import/export Excel (`PhpSpreadsheet`), unggah foto produk, serta verifikasi legalitas wajib (NIB, Sertifikat Halal, dan BPOM atau SP-PIRT).
- **Periode Kurasi & Workspace Kurator:** Pengelompokan batch kurasi, mekanisme penguncian periode, dan antarmuka penilaian kurator langkah-demi-langkah dengan pelacakan progres real-time.
- **Hasil Kurasi, Validasi Rekomendasi & Laporan Cetak:** Analisis gap Profile Matching, peringkat kelayakan retail, validasi override bersyarat, dan format laporan cetak dinas.

## Tech Stack (Target v2)

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend & Styling:** Blade Templates, Modular SCSS (`sass-embedded`), Vite 7, Poppins, Lucide Icons, Chart.js
- **Database:** Neon PostgreSQL (`pdo_pgsql`)
- **Object Storage:** Neon Object Storage (S3-compatible via `league/flysystem-aws-s3-v3`)
- **Deployment:** Vercel Serverless (`vercel-php@0.7.4`)

## Dokumentasi Proyek

Seluruh spesifikasi proyek tersimpan di folder `docs/`:

- [Product Requirements Document (PRD)](docs/prd.md)
- [Design System & UX Guidelines](docs/design.md)
- [System Architecture](docs/architecture.md)
- [Panduan Instalasi & Setup Lokal](docs/installation.md)

## Quick Start Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev
```

Lihat [docs/installation.md](docs/installation.md) untuk konfigurasi Neon PostgreSQL, Neon Object Storage, dan troubleshooting lengkap.
