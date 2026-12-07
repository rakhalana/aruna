# System Architecture: ARUNA (SPK Kurasi Produk UMKM)

Dokumen ini mendeskripsikan arsitektur teknis **ARUNA** (SPK Kurasi Produk UMKM Kabupaten Sidoarjo) dengan membedakan secara jelas antara **baseline codebase saat ini** pada branch `revamp/v2` dan **target akhir v2** (Neon PostgreSQL + Neon Object Storage + hardening keamanan).

---

## 1. Infrastructure architecture

Aplikasi berjalan dengan arsitektur **Serverless Monolith** berbasis Laravel 12 di Vercel, memisahkan lapisan komputasi stateless dari lapisan persistensi data dan penyimpanan berkas.

```mermaid
flowchart LR
    U["Browser Pengguna (Admin / Kurator)"] -->|HTTPS| VEdge["Vercel Edge Network & Static CDN"]
    VEdge -->|"/build/* (CSS/JS)"| Static["Static Assets (public/build)"]
    VEdge -->|"Dynamic Routes"| VFunc["Vercel PHP Serverless (api/index.php -> Laravel 12)"]
    VFunc -->|"Tmp Cache & Views"| Tmp["Ephemeral /tmp/storage"]
    VFunc -->|"SQL over TLS (pdo_pgsql)"| NeonDB["Neon PostgreSQL (Database Branching)"]
    VFunc -->|"S3 API (Flysystem S3)"| NeonS3["Neon Object Storage (Foto Produk)"]
    VFunc -->|"SMTP / Mail API"| Mail["Email Service (Reset Password)"]
```

### Karakteristik Infrastruktur

- **Stateless Compute:** Runtime `vercel-php@0.7.4` (PHP 8.3) memiliki filesystem proyek yang bersifat *read-only*. Direktori runtime Laravel diarahkan ke `/tmp/storage` melalui [api/index.php](../api/index.php) dan [bootstrap/app.php](../bootstrap/app.php).
- **Managed Relational DB (Target v2):** Neon PostgreSQL dengan koneksi TLS (`sslmode=require`) dan fitur database branching untuk memisahkan branch *preview* dan *production*.
- **Object Storage (Target v2):** Neon Object Storage (S3-compatible) untuk menyimpan unggahan `foto_produk` secara persisten menggantikan disk `supabase` pada baseline demo lama.

---

## 2. Folder structure

Struktur direktori proyek telah dirapikan untuk memisahkan dokumentasi, logika domain backend, lapisan styling SCSS 4-lapis, serta arsip dump lama.

```text
dss-kurasi-demo/
├── api/
│   └── index.php                  # Entrypoint serverless Vercel (setup /tmp/storage & error guard)
├── app/
│   ├── Http/Controllers/          # Controller per modul (Auth, Kriteria, Bobot, Produk, Periode, Kurator, Hasil, User)
│   ├── Models/                    # Eloquent Models (11 model domain SPK)
│   ├── Providers/                 # AppServiceProvider
│   └── Services/                  # Domain services: AhpService, KurasiScoreService, ProdukExcelService
├── bootstrap/                     # Bootstrap aplikasi & cache provider
├── config/                        # Konfigurasi Laravel (app, auth, database, filesystems, session, view, logging)
├── database/
│   ├── dumps/                     # Arsip dump SQL demo lama (kurasi_demo_mysql.sql)
│   ├── factories/                 # Model factories
│   ├── migrations/                # Skema tabel & seed data kriteria/skala/AHP
│   └── seeders/                   # DatabaseSeeder (akun default Admin & Kurator)
├── docs/                          # Dokumentasi terpusat proyek
│   ├── prd.md                     # Product Requirements Document
│   ├── design.md                  # Design System & UX Guidelines
│   ├── architecture.md            # Dokumen arsitektur teknis ini
│   └── installation.md            # Panduan setup lokal & deployment
├── lang/                          # Pesan lokalisasi (en & id)
├── public/
│   ├── build/                     # Output kompilasi Vite (CSS/JS & manifest.json)
│   └── index.php                  # Front controller Laravel standar
├── resources/
│   ├── js/                        # Entrypoint JS (app.js, bootstrap.js)
│   ├── scss/                      # Arsitektur SCSS 4-layer
│   │   ├── app.scss               # Orchestrator import utama
│   │   ├── base/                  # _tokens.scss (design tokens & breakpoints), _globals.scss
│   │   ├── layouts/               # _sidebar.scss, _navbar.scss
│   │   ├── components/            # _card.scss, _modal.scss, _table.scss
│   │   └── pages/                 # 8 partial spesifik halaman (_dashboard, _bobot, _penilaian-workspace, dll.)
│   └── views/                     # Blade templates (base, layouts, admin, kurator, auth, modal)
├── routes/
│   ├── web.php                    # Seluruh rute halaman web & endpoint JSON internal
│   └── console.php                # Command Artisan
├── storage/                       # Direktori storage lokal (tidak digunakan permanen di Vercel)
├── tests/                         # Kerangka pengujian PHPUnit (Unit & Feature)
├── .env.example                   # Template environment untuk Neon DB & Neon Object Storage
├── composer.json                  # Dependensi PHP (Laravel 12, Flysystem S3, PhpSpreadsheet)
├── package.json                   # Dependensi frontend (Vite 7, sass-embedded, lucide, axios)
├── vercel.json                    # Konfigurasi build & routing Vercel
└── vite.config.js                 # Konfigurasi bundler Vite (SCSS + JS)
```

---

## 3. Frontend/backend separation

Aplikasi memakai pola **Server-Rendered Monolith (MVC + Service Layer)** dengan pemisahan tanggung jawab internal yang tegas:

- **Lapisan Presentasi (Frontend):**
  - Blade template di `resources/views/` merender HTML terstruktur di server dengan pewarisan layout dari [resources/views/base/app.blade.php](../resources/views/base/app.blade.php).
  - Styling dikelola melalui 4 lapisan SCSS modular di `resources/scss/` dan dikompilasi oleh Vite menjadi satu bundel produksi di `public/build/`.
  - Interaksi dinamis (toggle sidebar, simpan penilaian AJAX, slider matriks AHP, grafik Chart.js, tabel DataTables) dijalankan oleh JavaScript terisolasi tanpa framework SPA berat.
- **Lapisan Aplikasi & Domain (Backend):**
  - Controller di `app/Http/Controllers/` hanya menangani validasi request HTTP, pemeriksaan akses, pemanggilan service, dan pengembalian view/redirect/JSON.
  - Logika komputasi berat dan aturan bisnis kompleks diisolasi di `app/Services/`:
    - [AhpService.php](../app/Services/AhpService.php): Rekonstruksi matriks, normalisasi, eigenvector, uji konsistensi `CR <= 0.1`.
    - [KurasiScoreService.php](../app/Services/KurasiScoreService.php): Konversi gap Profile Matching, filter legalitas, klasifikasi status kelayakan, ranking, dan tren.
    - [ProdukExcelService.php](../app/Services/ProdukExcelService.php): Generasi template `.xlsx` 2 sheet dan import data produk, legalitas, serta ekstraksi gambar tertanam.
- **Lapisan Data:** Eloquent ORM (`app/Models/`) memetakan 11 entitas domain terhadap tabel PostgreSQL.

---

## 4. Data flow

### A. Alur Perhitungan & Persistensi Domain DSS

```mermaid
flowchart TD
    M1["Admin Input Perbandingan AHP"] --> S1["AhpService::calculateAndSave()"]
    S1 --> DB1[("ahp_sesi, ahp_perbandingan, ahp_bobot")]

    M2["Admin Input / Import Produk + Foto"] --> S2["ProdukController / ProdukExcelService"]
    S2 --> Obj["Neon Object Storage (produk/*)"]
    S2 --> DB2[("alternatif, alternatif_legalitas")]

    M3["Admin Buat Periode & Pilih Produk"] --> DB3[("periode_kurasi, periode_alternatif")]
    DB1 -->|"Bind id_ahp_sesi aktif"| DB3
    DB2 -->|"Sync status_lolos_legalitas saat status=belum"| DB3

    M4["Kurator Input Nilai (1-5) & Catatan via AJAX"] --> DB4[("penilaian_kurasi, periode_alternatif")]
    DB3 --> M4

    DB1 --> S3["KurasiScoreService::calculateResults()"]
    DB2 --> S3
    DB3 --> S3
    DB4 --> S3
    S3 --> Out["Dashboard KPI, Leaderboard Hasil, Validasi Override, Laporan Cetak"]
```

### B. Entitas Database Utama

1. **Pengguna & Sistem:** `users` (`role`: `admin` | `kurator`), `password_reset_tokens`, `sessions`, `cache`, `jobs`.
2. **Kriteria & AHP:** `kriteria`, `kriteria_skala`, `ahp_sesi`, `ahp_perbandingan`, `ahp_bobot`.
3. **Produk & Legalitas:** `alternatif` (termasuk `nama_pemilik`, `foto_produk`), `alternatif_legalitas` (`is_nib`, `no_nib`, `is_bpom`, `no_bpom`, `is_sp_pirt`, `no_sp_pirt`, `is_sertifikat_halal`, `no_sertifikat_halal`, `lolos_filter`).
4. **Periode & Penilaian:** `periode_kurasi` (`status_kurasi`: `belum` | `berlangsung` | `selesai`), `periode_alternatif` (termasuk `catatan_kurator`, dan pada target port v2: `status_override`, `komentar_override`), `penilaian_kurasi`.

### C. Catatan Optimasi Data Flow untuk v2

- Pada baseline [KurasiScoreService.php](../app/Services/KurasiScoreService.php), query `PenilaianKurasi` masih dipanggil di dalam loop per produk dan per kriteria (pola N+1). Pada implementasi v2, seluruh `penilaian_kurasi` dalam satu periode harus di-eager-load sekali lalu diindeks di memori.
- Pada [UserController.php](../app/Http/Controllers/UserController.php), query `index()` masih melakukan `leftJoin('sessions', ...)`. Karena deployment Vercel memakai `SESSION_DRIVER=cookie`, tabel `sessions` tidak terisi otomatis sehingga indikator aktivitas terakhir perlu disesuaikan (misal kolom `last_login_at` pada tabel `users`).

---

## 5. API architecture

Aplikasi tidak membuka public REST API eksternal. Seluruh endpoint didefinisikan di [routes/web.php](../routes/web.php) menggunakan autentikasi sesi web dan proteksi CSRF.

### Pola Endpoint

1. **Server-Rendered Web Routes (HTML / Redirect):** Menangani navigasi halaman dan operasi CRUD standar dengan pola **PRG (*Post-Redirect-Get*)** serta flash session (`success`, `error`, validation errors).
2. **Internal JSON AJAX Endpoints:** Dipakai untuk interaksi cepat tanpa muat ulang halaman:
   - `POST /admin/kriteria/skala/toggle` -> `{ success, is_aktif, message }`
   - `POST /kurator/penilaian/{id_periode}/workspace/{id_alternatif}/kriteria/{id_kriteria}` -> `{ success, message, data }`
   - `POST /kurator/penilaian/{id_periode}/workspace/{id_alternatif}/komentar` -> `{ success, message }`
3. **File Streaming Endpoint:**
   - `GET /admin/produk/template` -> `streamDownload` berkas `.xlsx` langsung dari memori (`php://output`) tanpa menulis file permanen ke disk serverless.
4. **Target Penambahan Route v2 (Port dari `kurasi-mysql/master`):**
   - `POST /hasil-kurasi/{id_periode}/validate/{id_alternatif}` (`HasilKurasiController@validateOverride`)
   - `POST /hasil-kurasi/{id_periode}/validate/{id_alternatif}/cancel` (`HasilKurasiController@cancelOverride`)

---

## 6. State management

- **Server Session State:** Status login pengguna, CSRF token, flash message (`success`/`error`/`status`), dan old form input dikelola oleh Laravel Session. Pada Vercel, sesi disimpan dalam **encrypted cookie** (`SESSION_DRIVER=cookie`) agar konsisten lintas instance serverless.
- **Persistent Domain State:** Seluruh status kurasi (`belum`/`berlangsung`/`selesai`), skor kriteria, bobot AHP aktif, dan status legalitas disimpan di PostgreSQL.
- **Client UI State:**
  - Preferensi minimize sidebar desktop disimpan di `localStorage` (`sidebar-minimized`) dan dibaca lebih awal di `<head>` [base/app.blade.php](../resources/views/base/app.blade.php) untuk mencegah kedipan layout.
  - State sementara pada wizard penilaian kurator (step kriteria aktif, status simpan) dan matriks perbandingan AHP dikelola di DOM/JavaScript lokal halaman terkait.

---

## 7. Authentication

- **Mekanisme Login:** Session-based authentication standar Laravel (`Auth::attempt`) di [AuthController.php](../app/Http/Controllers/AuthController.php) menggunakan `email` dan `password` (hash `bcrypt` 12 rounds).
- **Proteksi Sesi:** Regenerasi session ID saat login (`$request->session()->regenerate()`) untuk mencegah *session fixation*, serta invalidasi sesi dan regenerasi CSRF token saat logout.
- **Fitur Pendukung:** Opsi *Ingat Saya* (`remember_token` + cookie `remember_email` 30 hari) dan alur lupa/reset kata sandi berbasis token di [PasswordResetController.php](../app/Http/Controllers/PasswordResetController.php).
- **Otorisasi (RBAC):**
  - **Kondisi baseline saat ini:** Rute di [routes/web.php](../routes/web.php) baru diproteksi `middleware('auth')`. Pengecekan peran baru dilakukan manual pada sebagian controller (`AuthController`, `HasilKurasiController`, `PenilaianKuratorController`), sedangkan `KriteriaController`, `BobotKriteriaController`, `ProdukController`, `PeriodeKurasiController`, dan `UserController` belum dilindungi middleware khusus peran `admin`.
  - **Target wajib v2:** Menambahkan middleware peran eksplisit (`role:admin` untuk seluruh prefix `/admin/*` dan `role:kurator` untuk prefix `/kurator/*`) agar proteksi akses tidak bergantung pada penyembunyian menu sidebar saja.

---

## 8. External services

| Layanan | Peran | Status Integrasi |
| :--- | :--- | :--- |
| **Neon PostgreSQL** | Database relasional utama dengan TLS dan branching (`preview` vs `production`). | Target v2 (menggantikan MySQL / Supabase DB). |
| **Neon Object Storage** | Penyimpanan berkas foto produk (`produk/*`) melalui protokol S3-compatible (`league/flysystem-aws-s3-v3`). | Target v2 (menggantikan disk `supabase` di [config/filesystems.php](../config/filesystems.php)). |
| **Vercel Platform** | Hosting serverless PHP (`vercel-php@0.7.4`) dan distribusi aset statis `public/build`. | Aktif pada repository `origin` (`dss-kurasi-demo`). |
| **Google Fonts (`Poppins`)** | Penyedia berkas font web `Poppins` (bobot 400, 500, 600, 700). | Aktif di [base/app.blade.php](../resources/views/base/app.blade.php). |
| **SMTP / Mail Provider** | Pengiriman tautan reset kata sandi. | Opsional via konfigurasi `MAIL_*` di `.env` (lokal memakai driver `log`). |
| **CDN Frontend Libraries** | Bootstrap 4.6, jQuery, DataTables, Select2, Chart.js (pada baseline saat ini). | Aktif; pada v2 library tidak terpakai (seperti AOS dan Swiper) direncanakan dipangkas. |

---

## 9. Deployment architecture

Deployment berjalan otomatis melalui integrasi Git repository `origin` (`dss-kurasi-demo`) ke **Vercel** berdasarkan [vercel.json](../vercel.json):

1. **Routing Statis vs Dinamis:**
   - `/build/(.*)` -> dilayani langsung dari `/public/build/$1` melalui `@vercel/static`.
   - `/(assets|css|js|images)/(.*)` -> dilayani langsung dari `/public/$1/$2` (termasuk logo SVG ARUNA di `public/assets/images/`).
   - `/(favicon.svg|favicon.ico|robots.txt)` -> dilayani langsung dari `/public/$1`.
   - `/(.*)` -> diteruskan ke serverless function [api/index.php](../api/index.php) (`vercel-php@0.7.4`).
2. **Alur Branching & Rilis:**
   - Pengembangan dilakukan di branch `revamp/v2` dan diverifikasi pada **Vercel Preview Deployment** yang tersambung ke branch **Neon Preview DB**.
   - Merge ke `main` memicu deployment **Production** setelah seluruh migrasi PostgreSQL, upload Neon Object Storage, dan pengujian alur selesai diverifikasi.
3. **Asset & Bootstrap Cache:**
   - Karena builder `vercel-php` hanya menjalankan runtime PHP, aset Vite (`public/build/`) dan `bootstrap/cache/` non-dev perlu dipastikan sinkron sebelum rilis produksi.
4. **Reverse Proxy Trust:**
   - [bootstrap/app.php](../bootstrap/app.php) menerapkan `$middleware->trustProxies(at: '*')` agar URL HTTPS dan cookie aman terdeteksi benar di balik edge proxy Vercel.

---

## 10. Tech Stack (Frontend, Styling, Backend, API, Database dll)

| Lapisan | Teknologi | Versi / Catatan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel | `^12.0` (PHP `^8.2`, runtime Vercel PHP 8.3) |
| **Frontend Templating** | Blade Templates | Server-rendered HTML |
| **Styling** | Modular SCSS (`sass-embedded`) + Bootstrap 4.6 | `sass-embedded ^1.99.0`; 4-layer SCSS dengan CSS custom properties |
| **Asset Bundler** | Vite + `laravel-vite-plugin` | Vite `^7.0.7` |
| **JavaScript & UI Libs** | Vanilla JS, Axios, Lucide Icons, Chart.js, jQuery + DataTables + Select2 | `lucide ^1.8.0`, `axios ^1.11.0`; hapus `AOS` & `Swiper` jika tidak dipakai |
| **API / Transport** | Web Routes (HTML PRG) + Internal JSON AJAX | Proteksi CSRF + session cookie |
| **Database** | Neon PostgreSQL | Driver `pdo_pgsql`, `sslmode=require` (migrasi dari MySQL/Supabase) |
| **Object Storage** | Neon Object Storage (S3) | `league/flysystem-aws-s3-v3 ^3.34` |
| **Spreadsheet Engine** | PhpSpreadsheet | `phpoffice/phpspreadsheet ^5.7` (template & import gambar Excel) |
| **Testing & Quality** | PHPUnit & Laravel Pint | `phpunit ^11.5.50`, `laravel/pint ^1.24` |
| **Hosting** | Vercel Serverless | `vercel-php@0.7.4` |

---

## 11. Environment & config management

Seluruh rahasia dan konfigurasi per lingkungan dipisahkan dari kode sumber menggunakan variabel environment (template terstandar di [.env.example](../.env.example)):

- **Lokal:** Menggunakan file `.env` (diabaikan oleh `.gitignore`) yang tersambung ke branch Neon development atau PostgreSQL lokal.
- **Vercel Preview & Production:** Dikelola melalui **Vercel Project Environment Variables** terpisah antar *Preview* dan *Production*:
  - **Inti Aplikasi:** `APP_NAME`, `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, `APP_LOCALE=id`.
  - **Database Neon:** `DB_CONNECTION=pgsql`, `DB_URL`, `DB_SSLMODE=require`.
  - **Storage Neon:** `FILESYSTEM_DISK=neon`, `NEON_STORAGE_ACCESS_KEY_ID`, `NEON_STORAGE_SECRET_ACCESS_KEY`, `NEON_STORAGE_REGION`, `NEON_STORAGE_BUCKET`, `NEON_STORAGE_ENDPOINT`, `NEON_STORAGE_URL`, `NEON_STORAGE_USE_PATH_STYLE_ENDPOINT=true`.
  - **Sesi Serverless:** `SESSION_DRIVER=cookie`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `SESSION_DOMAIN=` (kosong agar mengikuti host aktif).
- **Sinkronisasi Disk Storage (Target v2):** Menambahkan konfigurasi disk `'neon'` di [config/filesystems.php](../config/filesystems.php) dan mengganti referensi `Storage::disk('supabase')` pada controller, service, dan Blade view menjadi disk terkonfigurasi (`config('filesystems.default')` atau `'neon'`).

---

## 12. Error handling & logging strategy

- **Entrypoint Serverless ([api/index.php](../api/index.php)):**
  - `display_errors` dan tampilan stack trace hanya aktif jika `APP_DEBUG=true`. Pada produksi (`APP_DEBUG=false`), exception fatal dicatat ke `error_log` (ditangkap oleh Vercel Runtime Logs) dan pengguna hanya menerima halaman error HTTP 500 berbahasa Indonesia yang ramah.
- **Exception & Validasi Aplikasi:**
  - Validasi form standar menggunakan `$request->validate(...)` atau `Validator::make(...)` dengan pesan berbahasa Indonesia yang spesifik.
  - Operasi multi-tabel (`AhpService::calculateAndSave`, `ProdukController::store`, `ProdukExcelService::importData`, `PeriodeKurasiController::storeProduk`) dibungkus transaksi database dengan `rollBack()` otomatis saat terjadi kegagalan.
  - Endpoint AJAX mengembalikan status HTTP sesuai standar (`422` untuk validasi gagal, `403` untuk akses ditolak, `500` untuk gangguan server) agar UI menampilkan error state yang tepat.
- **Logging Strategy:**
  - Lokal menggunakan channel `single` (`storage/logs/laravel.log`).
  - Di Vercel Serverless, filesystem `/tmp/storage/logs` bersifat sementara; oleh karena itu produksi disarankan mengatur `LOG_CHANNEL=stderr` dengan `LOG_LEVEL=warning` agar seluruh error dan exception terekam permanen di Vercel Function Logs.

---

## 13. Security considerations

1. **Penegakan RBAC di Server (Prioritas Tinggi v2):**
   - Tambahkan middleware otorisasi peran pada seluruh rute `/admin/*` dan `/kurator/*` di [routes/web.php](../routes/web.php) untuk mencegah eskalasi hak akses (IDOR/broken access control) oleh akun Kurator ke endpoint Admin.
2. **Keamanan Runtime Produksi:**
   - [api/index.php](../api/index.php) telah diperbaiki agar tidak memaksa `APP_DEBUG=true`. Pastikan variabel `APP_DEBUG=false` di Vercel Production agar kredensial environment tidak pernah bocor pada halaman error.
3. **Kredensial & Kebersihan Repository:**
   - Token Expose lama yang sebelumnya tertulis di `README.md` telah dihapus. Jangan pernah menyimpan token, password DB, atau akses key S3 di file dokumentasi maupun kode sumber.
4. **Proteksi Form, Input & Upload:**
   - Pertahankan CSRF token (`@csrf` dan header `X-CSRF-TOKEN`) pada seluruh request mutasi.
   - Validasi ketat tipe MIME dan ukuran unggahan (`foto_produk` maks 2 MB `jpeg/png/jpg`; `file_excel` khusus `xlsx/xls`), serta gunakan nama file acak/tersanitasi saat menyimpan ke Neon Object Storage agar terhindar dari *path traversal* atau tabrakan nama.
   - Hindari `request->all()` langsung pada mass assignment (contoh di `KriteriaController::update`); gunakan `$request->validated()` pada revamp v2.
5. **Keamanan Sesi & Koneksi:**
   - Wajibkan HTTPS (`SESSION_SECURE_COOKIE=true`), enkripsi payload cookie sesi (`SESSION_ENCRYPT=true`), `HttpOnly`, `SameSite=Lax`, serta koneksi TLS (`DB_SSLMODE=require`) ke Neon PostgreSQL.
6. **Integritas Data Kurasi:**
   - Pertahankan *locking mechanism* periode (`status_kurasi !== 'belum'`) pada sisi server (bukan hanya menonaktifkan tombol UI) dan catat siapa yang melakukan perubahan/validasi override pada target v2.
