# Product Requirements Document (PRD): ARUNA (SPK Kurasi Produk UMKM)

## 1. Product overview

**ARUNA** (*Asesmen, Ranking UMKM, & Nilai Akurat*) adalah aplikasi web Sistem Pendukung Keputusan (DSS) untuk Dinas terkait di Kabupaten Sidoarjo dalam menyaring dan memeringkat kelayakan produk pangan UMKM menuju pasar retail modern.

Sistem menggabungkan dua metode komputasi secara berurutan:

1. **Analytical Hierarchy Process (AHP)** untuk menghitung bobot prioritas setiap kriteria penilaian secara objektif dan teruji konsistensinya.
2. **Profile Matching** untuk menghitung selisih (*gap*) antara nilai aktual produk hasil kurasi dan profil target ideal, lalu menghasilkan peringkat serta status kelayakan retail.

Revamp versi 2 (`revamp/v2`) memodernisasi antarmuka agar ramah bagi pengguna PNS usia 30-50 tahun, menyatukan fitur validasi terbaru dari cabang pengembangan, dan memindahkan fondasi data ke Neon PostgreSQL serta Neon Object Storage pada deployment Vercel.

---

## 2. Problem / goal

### Masalah yang Diselesaikan

- **Subjektivitas penilaian manual:** Kurasi menggunakan lembar kerja terpisah rentan terhadap bias personal dan inkonsistensi bobot antar periode.
- **Akuntabilitas keputusan rendah:** Pelaku UMKM dan pimpinan dinas kesulitan menelusuri alasan logis mengapa sebuah produk lolos atau gugur.
- **Proses rekapitulasi lambat:** Pengecekan legalitas, rekap skor banyak produk, dan pembuatan berita acara cetak memakan waktu lama saat jumlah peserta kurasi meningkat.
- **Hambatan kegunaan antarmuka lama:** Tampilan visual dan keterbacaan tabel/formulir belum dioptimalkan untuk pengguna operasional PNS usia 30-50 tahun di monitor kantor.

### Tujuan Produk

- **Objektivitas terukur:** Menjamin seluruh bobot kriteria tervalidasi secara matematis (`CR <= 0.1`) sebelum dipakai pada periode kurasi.
- **Transparansi evaluasi:** Menyediakan rincian skor per kriteria, daftar kekurangan legalitas, serta catatan perbaikan konkret bagi setiap produk.
- **Efisiensi kerja operasional:** Mempercepat input data produk (satuan dan massal via Excel), proses penilaian kurator di lapangan/meja kurasi, dan pencetakan laporan resmi.
- **Kenyamanan adopsi PNS 30-50 tahun:** Menghadirkan navigasi berlabel jelas, kontras baca tinggi, dan validasi konfirmasi yang mencegah salah klik.

---

## 3. Target user

Pengguna utama sistem adalah aparatur sipil negara (PNS/ASN) dan tim teknis kurasi di lingkungan Pemerintah Kabupaten Sidoarjo dengan rentang usia **30-50 tahun**.

### Profil Persona & Karakteristik Kerja

- **Karakteristik ergonomis dan visual:** Mulai mengalami kelelahan mata pada teks kecil (`< 14px`) atau warna abu-abu kontras rendah, terutama saat bekerja lama di monitor kantor (resolusi 1366x768 hingga 1920x1080, scaling 125%).
- **Pola interaksi:** Terbiasa dengan alur kerja administratif yang eksplisit (label teks lengkap pada menu, struktur tabel jelas, panduan singkat sebelum menyimpan keputusan penting). Tidak nyaman menebak arti ikon tanpa label.
- **Perangkat utama:** PC/laptop kantor untuk Admin; laptop atau tablet meja untuk Kurator saat memeriksa sampel fisik produk UMKM.

### Pembagian Peran Pengguna

| Peran | Tanggung Jawab Utama | Tujuan Harian di Sistem |
| :--- | :--- | :--- |
| **Admin Dinas** | Mengelola akun pengguna, data master produk & legalitas, kriteria & rubrik skala, bobot AHP, periode kurasi, serta memantau hasil dan laporan. | Memastikan periode kurasi siap berjalan dengan data legalitas valid, bobot AHP konsisten, dan laporan hasil siap cetak. |
| **Kurator** | Melakukan penilaian faktual pada produk lolos legalitas di periode yang ditugaskan, memberi catatan evaluasi, dan memvalidasi hasil bersyarat (v2). | Menyelesaikan penilaian seluruh antrean produk secara akurat sesuai rubrik tanpa kehilangan progres. |

---

## 4. Core features

1. **Autentikasi & Kontrol Akses Berbasis Peran (RBAC)**
   - Login berbasis email dan kata sandi, opsi *Ingat Saya*, reset kata sandi via email, konfirmasi logout, dan pemisahan dashboard Admin vs Kurator.
2. **Manajemen Kriteria & Rubrik Skala (1-5)**
   - Pengelolaan 9 kriteria bawaan yang terbagi ke 2 aspek:
     - **Kualitas Produk:** Rasa (`C1`, target 4), Harga (`C2`, target 5), Kapasitas produksi (`C3`, target 4), Masa kadaluwarsa (`C4`, target 4), Kode produksi (`C5`, target 5), Uji nutrisi (`C6`, target 5).
     - **Kemasan:** Material (`C7`, target 5), Desain (`C8`, target 4), Informasi label (`C9`, target 5).
   - Pengaturan deskripsi rubrik dan toggle aktif/nonaktif skala 1-5 per kriteria.
3. **Pembobotan Kriteria AHP**
   - Formulir perbandingan berpasangan skala Saaty (`1` hingga `9` beserta nilai kebalikannya) dengan perhitungan matriks normalisasi, eigenvector (bobot prioritas), `lambda_max`, `CI`, dan `CR`.
   - Penguncian simpan bobot permanen hanya jika `CR <= 0.1`.
4. **Manajemen Data Produk & Filter Legalitas**
   - CRUD data master produk UMKM (nama produk, brand UMKM, nama pemilik, deskripsi, foto produk) dan form input terpadu legalitas pada revamp v2.
   - Verifikasi legalitas wajib sebagai *entry barrier*: **NIB (13 digit)** + **Sertifikat Halal (`ID` + 17 digit)** + minimal satu dari **BPOM** atau **SP-PIRT (format 13-2 digit)**.
   - Download template dan import massal Excel (`.xlsx`) dua sheet (`Detail Produk` beserta ekstraksi gambar tertanam, dan `Legalitas`).
5. **Manajemen Periode Kurasi & Penguncian Integritas**
   - Pembuatan batch periode kurasi yang mengikat sesi AHP aktif dan penugasan kurator.
   - Sinkronisasi otomatis perubahan legalitas ke periode berstatus `belum`, serta penguncian perubahan data/daftar produk saat status berubah menjadi `berlangsung` atau `selesai`.
6. **Workspace Penilaian Kurator**
   - Antarmuka *step-by-step* per kriteria yang hanya menampilkan skala aktif dan antrean produk lolos legalitas.
   - Penyimpanan nilai dan catatan kurator asinkron (AJAX), pelacakan progres real-time, serta modal konfirmasi simpan penilaian (target port v2) dan penyelesaian periode.
7. **Hasil Kurasi, Validasi Rekomendasi & Laporan Cetak**
   - Perhitungan skor Profile Matching otomatis, pemeringkatan produk, rincian gap per kriteria, dan saran perbaikan otomatis untuk gap negatif atau berkas legalitas kurang.
   - Validasi manual (*override*) oleh Admin/Kurator untuk produk berstatus rekomendasi `layak_retail_bersyarat` menjadi `layak_retail` dengan komentar wajib, beserta pembatalan validasi (target port v2).
   - Tampilan laporan siap cetak (`print/PDF`) untuk arsip resmi dinas.

---

## 5. User flow

### Alur Utama End-to-End Kurasi

```mermaid
flowchart TD
    A["Login (Admin / Kurator)"] --> B{"Peran Pengguna"}
    B -->|Admin| C["Kelola Kriteria & Rubrik (1-5)"]
    C --> D["Hitung Bobot AHP (CR <= 0.1)"]
    D --> E["Input / Import Produk & Cek Legalitas"]
    E --> F["Buat Periode Kurasi & Pilih Produk"]
    F --> G["Status Periode: Belum"]

    B -->|Kurator| H["Buka Daftar Tugas Kurasi"]
    G --> H
    H --> I["Masuk Workspace Penilaian (Status -> Berlangsung)"]
    I --> J["Nilai Setiap Kriteria Aktif & Catatan Produk"]
    J --> K{"Semua Produk Lolos Legalitas Dinilai?"}
    K -->|Belum| J
    K -->|Sudah| L["Selesaikan Periode Kurasi (Status -> Selesai)"]

    L --> M["Sistem Hitung Ranking Profile Matching"]
    M --> N["Tinjau Hasil & Validasi Override Bersyarat (Opsional)"]
    N --> O["Cetak Laporan Resmi Kurasi"]
```

### Aturan Transisi Status Periode

1. **Belum:** Admin dapat mengedit metadata periode, mengubah daftar produk peserta, dan menghapus periode. Perubahan legalitas di master produk ikut tersinkronisasi.
2. **Berlangsung:** Terpicu otomatis saat Kurator membuka workspace periode. Daftar produk dan metadata periode terkunci untuk menjaga konsistensi penilaian.
3. **Selesai:** Terpicu saat Kurator menekan konfirmasi selesai. Periode muncul pada modul Hasil Kurasi, Dashboard Admin, tren 5 periode terakhir, dan siap dicetak.

---

## 6. Functional requirements

| Kode | Modul | Kebutuhan Fungsional |
| :--- | :--- | :--- |
| **FR-01** | Autentikasi | Sistem memverifikasi login email/kata sandi, meregenerasi session ID, mendukung *Ingat Saya*, dan menyediakan alur reset kata sandi bertoken. |
| **FR-02** | Otorisasi | Sistem menegakkan pembatasan rute Admin vs Kurator pada lapisan middleware dan controller agar pengguna hanya mengakses modul dan periode miliknya. |
| **FR-03** | Dashboard | Dashboard Admin menampilkan 4 KPI utama, distribusi bobot AHP aktif, Top 5 produk per periode selesai, dan tren 5 periode terakhir. Dashboard Kurator menampilkan kartu tugas aktif, progres penilaian, dan ringkasan angka tugas. |
| **FR-04** | Kriteria | Admin dapat mengubah nama, aspek (`kualitas_produk` / `kemasan`), deskripsi, target nilai (1-5), deskripsi rubrik skala, serta status aktif skala. |
| **FR-05** | Bobot AHP | Sistem menghitung matriks perbandingan `n x n`, normalisasi kolom, eigenvector, `lambda_max`, `CI`, dan `CR`. Jika `CR > 0.1`, sistem menolak penyimpanan bobot permanen dan menampilkan panduan perbaikan. |
| **FR-06** | Produk & Legalitas | Admin dapat menambah, mengubah, menghapus produk, mengunggah foto ke Neon Object Storage (maks. 2 MB, `jpg/jpeg/png`), memvalidasi format nomor NIB/BPOM/SP-PIRT/Halal, dan menandai `lolos_filter` otomatis. |
| **FR-07** | Import Excel | Sistem menyediakan unduhan template `.xlsx` 2 sheet dan mengimpor data produk, gambar tertanam di kolom `E`, serta data legalitas dalam transaksi database atomik. |
| **FR-08** | Periode Kurasi | Pembuatan periode mewajibkan keberadaan sesi AHP aktif. Sistem mengunci edit/hapus periode dan perubahan peserta setelah status bukan `belum`. |
| **FR-09** | Penilaian Kurator | Workspace menampilkan hanya produk dengan `status_lolos_legalitas = true` dan skala kriteria `is_aktif = true`. Nilai (1-5) dan komentar tersimpan via request AJAX dengan konfirmasi simpan (v2). |
| **FR-10** | Profile Matching | Sistem menghitung `Gap = Nilai Aktual - Nilai Target`, memetakan gap ke bobot standar (`0 -> 5`, `+1 -> 4.5`, `-1 -> 4`, `+2 -> 3.5`, `-2 -> 3`, `+3 -> 2.5`, `-3 -> 2`, `+4 -> 1.5`, `-4 -> 1`, `+5 -> 0.5`, `-5 -> 0`), lalu menghitung `Total Score = Sigma(Bobot Gap * Bobot AHP)`. |
| **FR-11** | Klasifikasi & Override | Produk tidak lolos legalitas bernilai `0` (`belum_layak`). Produk tanpa gap negatif berstatus `layak_retail`. Produk dengan `total_score >= 4.5` dan `min_gap >= -1` berstatus `layak_retail_bersyarat` dan dapat divalidasi manual ke `layak_retail` dengan komentar wajib (v2). |
| **FR-12** | Laporan Cetak | Sistem merender halaman cetak hasil kurasi per periode mencakup identitas periode, peringkat, skor, status akhir (termasuk status validasi override), serta evaluasi perbaikan. |

---

## 7. Non-functional requirements

- **Usability (Persona PNS 30-50 tahun):**
  - Ukuran teks body `15px-16px`, teks pendukung minimal `13px-14px`, serta label menu teks permanen pada sidebar desktop.
  - Kontras warna teks memenuhi standar minimal **WCAG 2.2 AA** (`>= 4.5:1` untuk teks normal, `>= 3:1` untuk teks besar dan batas komponen).
  - Target klik tombol, tab, dan opsi rubrik minimal tinggi `44px`.
- **Performa:**
  - Waktu muat halaman dashboard dan daftar data `< 2.5 detik` pada koneksi kantor standar setelah warm boot serverless.
  - Simpan nilai kriteria AJAX di workspace merespons `< 800 ms` dengan indikator status tersimpan yang jelas.
  - Menghilangkan query berulang (N+1) pada perhitungan skor periode dan progres dashboard.
- **Keamanan & Integritas Data:**
  - Proteksi CSRF aktif pada seluruh form dan request AJAX, hashing kata sandi menggunakan `bcrypt` (12 rounds), dan cookie sesi terenkripsi (`HttpOnly`, `Secure` di HTTPS).
  - Seluruh operasi multi-tabel (simpan bobot AHP, import Excel, sinkronisasi produk periode) berjalan dalam transaksi database (`DB::transaction`).
  - `APP_DEBUG` wajib `false` di environment produksi Vercel.
- **Kompatibilitas & Ketersediaan:**
  - Mendukung browser desktop modern (Chrome, Edge, Firefox 2 versi terakhir) pada layar 1366x768, 1440x900, 1920x1080, serta tablet/mobile untuk kurator.
  - Kompatibel penuh dengan PostgreSQL (Neon) dan deployment stateless serverless (Vercel).

---

## 8. Success criteria

| Indikator Keberhasilan | Target Pengukuran |
| :--- | :--- |
| **Konsistensi Pembobotan AHP** | 100% sesi bobot aktif yang dipakai periode kurasi memiliki nilai `CR <= 0.1`. |
| **Akurasi Perhitungan DSS** | 100% kesesuaian hasil skor AHP, konversi gap Profile Matching, dan status kelayakan terhadap perhitungan manual acuan. |
| **Kegunaan bagi PNS 30-50 Tahun** | Pengguna baru dapat menemukan menu utama dan menyelesaikan penilaian 1 produk tanpa panduan teknis lisan dan tanpa salah klik kritis. |
| **Stabilitas Migrasi v2** | Seluruh alur CRUD, upload foto ke Neon Object Storage, import Excel, penilaian, validasi override, dan cetak laporan berjalan tanpa error 500 di Vercel Preview dan Production. |
| **Kepatuhan Aksesibilitas Dasar** | Seluruh halaman utama lolos pemeriksaan kontras warna `>= 4.5:1`, navigasi keyboard `:focus-visible`, dan responsif di viewport 1366x768 serta 390px. |

---

## 9. Scope & out of scope

### In Scope (Revamp v2)

- Pembersihan struktur repository, konsolidasi dokumentasi di `docs/`, dan tokenisasi SCSS modular.
- Porting 5 commit fitur dari `kurasi-mysql/master` (validasi rekomendasi override, revamp tambah produk, konfirmasi simpan penilaian, perbaikan minor dashboard/hasil).
- Migrasi database ke **Neon PostgreSQL** dan penyimpanan foto produk ke **Neon Object Storage (S3-compatible)**.
- Penegakan middleware RBAC penuh untuk seluruh rute Admin dan Kurator.
- Revamp UI/UX seluruh modul berbasis **Calm Institutional Bento** dengan tipografi **Poppins** untuk persona PNS 30-50 tahun.
- Verifikasi dan deployment ke Vercel menggunakan repo `dss-kurasi-demo`.

### Out of Scope (Tidak Termasuk Fase v2)

- Portal pendaftaran mandiri (self-service) untuk pelaku UMKM eksternal.
- Integrasi API real-time ke sistem eksternal OSS (NIB), BPJPH (Halal), atau BPOM untuk pengecekan nomor sertifikat otomatis.
- Aplikasi mobile native (Android/iOS).
- Multi-tenancy lintas kabupaten/kota selain konteks Dinas UMKM Kabupaten Sidoarjo.
- Rewrite framework ke SPA/Next.js (stack tetap Laravel 12 + Blade + SCSS).
