# Design System & UX Specification: ARUNA (SPK Kurasi Produk UMKM)

## 1. Design concept

Konsep desain **ARUNA** (SPK Kurasi Produk UMKM) adalah **Calm Institutional Bento** dengan mode permukaan **Operate** (fokus penyelesaian tugas operasional secara cepat, akurat, dan bebas ambiguitas).

Konsep ini mengadaptasi dua referensi visual (tata letak bento hangat ala Fenco dan nuansa terang biru layanan publik ala Nadia), lalu mengkalibrasi ulang seluruh elemen untuk **persona PNS usia 30-50 tahun** di lingkungan Pemda Kabupaten Sidoarjo:

- **Jelas tanpa menebak:** Seluruh navigasi, tombol aksi, dan status kelayakan memakai label teks eksplisit bersama ikon. Pola sidebar *icon-only* dari kedua referensi tidak dipakai sebagai tampilan bawaan.
- **Nyaman di mata seharian:** Kanvas memakai abu-abu hangat netral (`#F4F5F2`) untuk meredam silau monitor kantor, sementara kartu memakai putih bersih (`#FFFFFF`) dengan garis tepi nyata (`#DDE2E5`) agar batas panel tetap terbaca pada monitor kontras rendah.
- **Berwibawa dan anti-slop:** Menolak hiasan dekoratif tanpa fungsi (gambar abstrak 3D, kartu bank dekoratif, gradasi biru mencolok, warna teks dua nada, atau kartu bertumpuk di dalam kartu).

---

## 2. Visual direction

| Dimensi | Keputusan Desain | Alasan untuk Persona PNS 30-50 Tahun |
| :--- | :--- | :--- |
| **Gaya Layout** | Bento grid terstruktur di halaman dashboard, workspace dua panel untuk penilaian, dan tabel lega untuk data master. | Mengelompokkan informasi secara logis sehingga pimpinan dan kurator dapat memindai KPI serta antrean dalam sekali lihat. |
| **Navigasi Shell** | Sidebar vertikal permanen gelap charcoal (`#1E242B`) lebar `256px` berlabel teks penuh + topbar breadcrumb dan info peran pengguna. | Memberi pemisahan visual yang tegas antara menu navigasi dan area kerja data, tanpa bingung mencari posisi halaman aktif. |
| **Hirarki Visual** | Satu elemen fokus per layar (misalnya kartu tugas aktif charcoal di Dashboard Kurator, atau tombol simpan utama sticky di halaman AHP). | Mengurangi beban kognitif dan mencegah keraguan saat mengambil aksi final. |
| **Identitas Aset** | Memakai logo resmi **ARUNA** (*Aruna Spire*: lengkung Kota Delta Sidoarjo + arus Sungai Brantas + fajar emas) yang dikalibrasi ke palet institutional blue (`#174DB0` / `#1D5FD6`) dan aksen fajar (`#F59E0B`). Aset SVG tersedia di `public/assets/images/aruna-*.svg` (`aruna-mark.svg`, `aruna-mark-dark.svg`, `aruna-mark-inverse.svg`, `aruna-lockup*.svg`, `aruna-mono.svg`) serta `public/favicon.svg`. | Menjaga kepercayaan, identitas lokal Sidoarjo, dan keterbacaan di sidebar gelap, halaman autentikasi, tab browser, serta kop laporan cetak hitam-putih. |

> **Varian Sidebar Alternatif:** Jika instansi menginginkan tampilan serba terang, seluruh token `--sidebar-*` pada [resources/scss/base/_tokens.scss](../resources/scss/base/_tokens.scss) dapat dialihkan ke latar `#FFFFFF` dengan border kanan `#DDE2E5` dan item aktif `#EBF2FE` / `#1D5FD6` tanpa mengubah struktur komponen.

---

## 3. Color palette

Seluruh warna dideklarasikan lewat CSS custom properties di [resources/scss/base/_tokens.scss](../resources/scss/base/_tokens.scss). Tidak boleh menggunakan hex warna langsung (*hardcoded*) di komponen baru.

### Surfaces & Neutrals

| Token | Hex | Peran Penggunaan |
| :--- | :--- | :--- |
| `--color-canvas` | `#F4F5F2` | Latar belakang utama halaman (*warm neutral*) |
| `--color-surface` | `#FFFFFF` | Permukaan kartu utama, tabel, modal, dan form |
| `--color-surface-subtle` | `#F8F9F7` | Header tabel, latar hover baris, kotak informasi ringan |
| `--color-surface-emphasis` | `#1E242B` | Kartu fokus utama (Hero Tugas Aktif Kurator) dan sidebar default |
| `--color-border` | `#DDE2E5` | Garis tepi kartu, tabel, dan pemisah bagian |
| `--color-border-strong` | `#C5CDD3` | Garis tepi input form dan pembatas fokus |

### Ink / Text (Target WCAG AA `>= 4.5:1`)

| Token | Hex | Kontras di `#FFFFFF` | Peran Penggunaan |
| :--- | :--- | :--- | :--- |
| `--color-ink-primary` | `#182026` | `16.2:1` | Judul halaman, isi tabel utama, angka KPI |
| `--color-ink-secondary` | `#4A5560` | `7.5:1` | Paragraf pendukung, deskripsi rubrik, subjudul |
| `--color-ink-muted` | `#5C6873` | `5.6:1` | Metadata, breadcrumb, teks placeholder yang tetap terbaca |
| `--color-ink-inverse` | `#F8FAFC` | `14.8:1` (di `#1E242B`) | Teks utama pada sidebar gelap dan kartu fokus |
| `--color-ink-inverse-muted` | `#CBD5E1` | `10.9:1` (di `#1E242B`) | Label grup menu dan keterangan pada permukaan gelap |

### Brand & Visualisasi Data

| Token | Hex | Peran Penggunaan |
| :--- | :--- | :--- |
| `--color-primary` | `#1D5FD6` | Tombol aksi utama, menu sidebar aktif, indikator progres utama |
| `--color-primary-hover` | `#174DB0` | Status hover tombol utama dan tautan |
| `--color-primary-soft` | `#EBF2FE` | Latar highlight pilihan rubrik aktif, seleksi teks, tag netral |
| `--color-primary-border` | `#B8D0FA` | Border halus untuk kartu terpilih |
| `--color-accent-slate` | `#4F73B8` | Warna utama grafik batang horizontal bobot AHP dan tren periode |

### Semantic Status (Kelayakan Retail, Periode & AHP)

| Status Domain | Teks (`>= 4.5:1`) | Latar Tint | Border | Contoh Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| **Success** | `#157347` | `#E8F6EE` | `#B7E4CA` | `Layak Retail`, `Lolos Legalitas`, `CR <= 0.1 Valid`, `Selesai` |
| **Warning** | `#925400` | `#FEF6E4` | `#F5D99B` | `Layak Bersyarat`, `Berlangsung`, `Perlu Validasi` |
| **Danger** | `#B42318` | `#FEECEC` | `#F7C2BF` | `Belum Layak`, `Gugur Legalitas`, `CR > 0.1 Tidak Konsisten` |
| **Info** | `#1849A9` | `#EDF3FF` | `#C4D8FE` | `Status Belum`, catatan panduan AHP/kurasi |

---

## 4. Typography

Aplikasi **tetap menggunakan `Poppins`** sebagai satu-satunya keluarga huruf utama agar menjaga konsistensi merek existing, dengan kalibrasi ukuran dan proporsi khusus untuk keterbacaan PNS usia 30-50 tahun.

- **Font Stack:** `'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif`
- **Bobot yang Dimuat:** `400` (Regular), `500` (Medium), `600` (SemiBold), `700` (Bold). Hindari `300` (Light) karena terlalu tipis pada layar kantor.
- **Angka Tabular:** Wajib menerapkan `font-variant-numeric: tabular-nums` (class `.tabular-nums`) pada skor AHP, persentase bobot, angka KPI, nomor legalitas, dan kolom peringkat.
- **Aturan Keterbacaan:** Dilarang menggunakan teks `< 13px` atau label huruf kapital berjarak renggang (*tracked uppercase*) untuk teks penting. Panjang baris paragraf dibatasi `65-75ch`.

### Skala Tipografi

| Token | Ukuran | Line Height | Bobot | Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| `--font-size-kpi` | `2.25rem` (`36px`) | `1.15` | `700` | Angka utama kartu KPI dashboard |
| `--font-size-2xl` | `1.75rem` (`28px`) | `1.25` | `700` | Judul utama login dan sapaan dashboard |
| `--font-size-xl` | `1.375rem` (`22px`) | `1.30` | `700` | Judul halaman modul (`Data Produk`, `Bobot Kriteria`) |
| `--font-size-lg` | `1.125rem` (`18px`) | `1.35` | `600` | Judul kartu, judul modal, nama kriteria di workspace |
| `--font-size-base` | `1rem` (`16px`) | `1.55` | `400-500` | Isi paragraf, teks pilihan rubrik penilaian |
| `--font-size-md` | `0.9375rem` (`15px`) | `1.50` | `400-500` | Item menu sidebar, input form, tombol utama |
| `--font-size-sm` | `0.875rem` (`14px`) | `1.50` | `400-500` | Sel tabel data, badge status, pesan bantuan input |
| `--font-size-xs` | `0.8125rem` (`13px`) | `1.45` | `500-600` | Batas minimum label metadata, breadcrumb, keterangan tabel |

---

## 5. Spacing

Sistem spasi memakai kelipatan basis **`4px`** untuk menjaga keteraturan antar komponen dan mencegah tampilan sesak di layar 1366x768.

| Token | Nilai | Penggunaan Utama |
| :--- | :--- | :--- |
| `--space-1` | `4px` | Jarak mikro antara ikon kecil dan label badge |
| `--space-2` | `8px` | Jarak antar elemen rapat (label ke input, margin bawah judul kartu) |
| `--space-3` | `12px` | Padding vertikal baris menu sidebar, jarak antar tombol aksi sejajar |
| `--space-4` | `16px` | Padding sel tabel lega, jarak antar field form |
| `--space-5` | `20px` | Padding dalam kartu standar di layar tablet/kecil |
| `--space-6` | `24px` | Padding kartu desktop, gap antar kartu bento, margin antar bagian |
| `--space-8` | `32px` | Padding horizontal kontainer konten utama desktop |
| `--space-10` | `40px` | Pemisah vertikal blok utama di halaman login atau ringkasan selesai |
| `--space-12` | `48px` | Padding empty state terpusat |

**Aturan Ritme Spasi:** Spasi di atas judul bagian selalu lebih besar daripada spasi di bawah judul bagian (`margin-top >= 1.5x margin-bottom`). Lebar maksimum konten utama dibatasi `1440px` pada layar ultra-lebar agar mata tidak menyapu terlalu jauh ke samping.

---

## 6. Border radius

Radius membulat lembut untuk memberi kesan modern seperti referensi, namun tetap rapi untuk antarmuka kerja resmi.

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--radius-xs` | `6px` | Thumbnail foto kecil di tabel, tag ringkas |
| `--radius-sm` | `8px` | Tombol aksi, kolom input, dropdown select, pagination |
| `--radius-md` | `12px` | Item navigasi sidebar, banner notifikasi, kartu opsi rubrik penilaian |
| `--radius-lg` | `16px` | Kartu bento utama, kontainer tabel, dialog modal |
| `--radius-pill` | `9999px` | Badge status kelayakan, indikator progres langkah, tombol chip filter |

**Aturan Proporsi Nesting:** Jika elemen berada di dalam kontainer membulat, gunakan radius satu tingkat lebih kecil (`inner radius <= outer radius - padding`).

---

## 7. Shadows / blur

Elevasi dibuat minimalis dan fungsional karena pemisahan kartu utamanya ditopang oleh kontras warna kanvas (`#F4F5F2`) terhadap kartu putih (`#FFFFFF`) serta border `#DDE2E5`.

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--shadow-xs` | `0 1px 2px rgba(24, 32, 38, 0.05)` | Kartu statis default dan tombol sekunder |
| `--shadow-sm` | `0 2px 6px rgba(24, 32, 38, 0.06)` | Sticky bar AHP, kartu interaktif saat hover |
| `--shadow-md` | `0 8px 20px rgba(24, 32, 38, 0.08)` | Dropdown menu profil, popover, tooltip |
| `--shadow-modal` | `0 16px 36px rgba(24, 32, 38, 0.16)` | Modal konfirmasi, form tambah/edit |
| `--backdrop-blur` | `blur(4px)` | **Hanya** pada backdrop modal dan overlay sidebar mobile. Dilarang memakai efek *glassmorphism* dekoratif pada kartu konten. |

---

## 8. Components

Seluruh komponen disusun terpusat pada `resources/scss/components/` dan `resources/scss/layouts/`:

1. **Sidebar & Topbar Shell (`layouts/_sidebar.scss`, `layouts/_navbar.scss`)**
   - Sidebar desktop terbuka default (`256px`) dengan pengelompokan menu jelas (`Utama`, `Manajemen Kurasi`, `Pengaturan SPK`, `Laporan`), tinggi tiap link minimal `44px`, dan tombol collapse opsional di bagian bawah.
   - Topbar memuat breadcrumb lokasi halaman, identitas pengguna (nama lengkap + badge peran `Admin` / `Kurator`), dan tombol keluar yang mudah dijangkau.
2. **Bento KPI & Focus Card (`components/_card.scss`)**
   - Kartu KPI menampilkan label deskriptif, ikon dalam kotak tint halus, dan angka besar `tabular-nums`.
   - Kartu fokus gelap (`--color-surface-emphasis`) dipakai khusus 1 unit pada Dashboard Kurator untuk menampilkan tugas aktif, progress bar kontras tinggi, dan tombol CTA `Lanjutkan Penilaian`.
3. **Data Visualization (Dashboard Admin)**
   - **Bobot Kriteria AHP:** Menggunakan **horizontal bar chart** terurut dari bobot terbesar lengkap dengan label nama kriteria dan persentase langsung di samping batang (menggantikan doughnut 10 warna yang sulit dibedakan).
   - **Tren 5 Periode:** Line/bar chart bersih dengan warna `--color-accent-slate` (`#4F73B8`), garis grid halus, dan tooltip angka bulat.
4. **Tabel Operasional (`components/_table.scss`)**
   - Header latar `--color-surface-subtle` teks sentence case tebal (`13px-14px`), padding sel vertikal minimal `14px`, baris hover lembut, dan kolom pencarian DataTables tampil terbuka di atas tabel (bukan disembunyikan di ikon).
   - Kolom aksi memakai tombol teks ringkas atau tombol ikon dengan label/tooltip jelas, tidak menumpuk lebih dari 3 tombol tanpa menu sekunder.
5. **Tombol & Formulir**
   - Satu gaya tombol primer (`--color-primary`, teks putih, tinggi minimal `44px`). Tombol destruktif (`Hapus`, `Batalkan Validasi`) selalu memakai warna `--color-danger` dan mewajibkan modal konfirmasi.
   - Setiap input memiliki `<label>` eksplisit di atas kolom (bukan menggantungkan arti pada placeholder), pesan bantuan format (misal: `13 digit angka NIB`), dan pesan error spesifik tepat di bawah field.
6. **Komponen Khusus Domain DSS**
   - **Slider & Matriks AHP (`pages/_bobot.scss`):** Sticky bar di atas menampilkan status konsistensi (`CR <= 0.1 Konsisten` / `CR > 0.1 Perlu Penyesuaian`) dalam bahasa non-matematis dan tombol `Simpan Bobot AHP`.
   - **Kartu Pilihan Rubrik Kurator (`pages/_penilaian-workspace.scss`):** Skala 1-5 disajikan sebagai kartu radio lebar penuh (tinggi minimal `56px`), menampilkan angka skala dalam lencana tegas, deskripsi rubrik penuh `15px`, dan border `2px` `--color-primary` saat dipilih.
   - **Modal Konfirmasi & Validasi (`components/_modal.scss`):** Digunakan untuk tindakan berisiko tinggi (logout, hapus data, simpan konfirmasi penilaian, selesaikan kurasi, validasi override bersyarat) dengan tombol konfirmasi bernama aksi spesifik (`Ya, Selesaikan Kurasi`, bukan sekadar `OK`).
   - **Laporan Cetak (`pages/_hasil-kurasi-cetak.scss`):** Format formal hitam-putih/netral siap cetak A4 dengan kop resmi dinas, bebas warna latar boros tinta.

---

## 9. Interaction principles

1. **Eksplisit lebih utama daripada ringkas:** Tombol selalu menyebutkan objek aksinya (`Simpan Bobot AHP`, `Tambah Produk`, `Unduh Template Excel`), bukan kata generik (`Submit`, `Simpan`).
2. **Cegah kesalahan sebelum terjadi (*Error Prevention*):**
   - Nonaktifkan aksi edit/hapus periode saat status bukan `belum` disertai penjelasan singkat alasan terkunci.
   - Sediakan modal konfirmasi sebelum mengubah status final (`Selesaikan Kurasi`, `Validasi Layak Retail`, `Hapus`).
3. **Umpan balik instan dan persisten:**
   - Saat Kurator memilih nilai skala di workspace, tampilkan status simpan langsung (`Menyimpan...` -> `Tersimpan`) tanpa mengganggu posisi scroll.
   - Tampilkan notifikasi hasil aksi (banner sukses/error) yang terbaca jelas di bagian atas konten dan dapat ditutup manual.
4. **Orientasi selalu terjaga:** Breadcrumb, menu sidebar aktif, dan penghitung langkah (`Kriteria 3 dari 9` serta antrean produk di panel kanan workspace) selalu terlihat agar pengguna tidak kehilangan konteks di tengah penilaian.

---

## 10. Animation / transition

Gerakan UI dirancang tenang, cepat, dan fungsional agar tidak memicu pusing atau rasa lamban pada pengguna usia 30-50 tahun.

- **Properti Aman:** Dilarang menulis `transition: all` atau menganimasikan properti layout (`width`, `height`, `top`, `left`). Hanya animasikan `transform`, `opacity`, `background-color`, `border-color`, dan `box-shadow`.
- **Durasi Standar:**
  - Interaksi mikro (hover tombol, fokus input, pilih rubrik): `--duration-fast` (`150ms`).
  - Transisi modal, dropdown, dan tab: `--duration-base` (`200ms`).
  - Buka/tutup drawer sidebar mobile: `--duration-slow` (`280ms`, `transform: translateX`).
- **Pengurangan AOS:** Hapus penggunaan `data-aos="fade-up"` berulang pada halaman kerja (Dashboard, Produk, AHP, Workspace, Hasil) agar konten operasional tampil seketika saat halaman terbuka.
- **Reduced Motion:** Wajib mematikan seluruh animasi dan transisi ketika pengguna mengaktifkan preferensi sistem `prefers-reduced-motion: reduce` (sudah ditetapkan di [resources/scss/base/_globals.scss](../resources/scss/base/_globals.scss)).

---

## 11. Responsive behavior

Breakpoin SCSS terpusat di [resources/scss/base/_tokens.scss](../resources/scss/base/_tokens.scss):

| Breakpoint | Rentang Layar | Perilaku Layout |
| :--- | :--- | :--- |
| **Mobile** (`< 576px`) | `< 576px` | Sidebar berubah menjadi off-canvas drawer dari kiri dengan backdrop blur `4px`. Grid KPI menjadi 1 kolom. Panel antrean workspace kurator menjadi drawer/collapse di atas form. |
| **Tablet** (`576px-991px`) | `576px-991px` | Sidebar tetap dapat dibuka penuh sebagai drawer agar label teks tetap terbaca (hindari memaksa *icon-only* tanpa label pada tablet). Grid KPI 2 kolom. |
| **Desktop Kantor** (`992px-1499px`) | `992px-1499px` | Target resolusi utama (`1366x768`, `1440x900`). Sidebar terbuka default `256px`, bento dashboard 2-3 kolom proporsional, workspace kurator split 2 kolom (form utama `~70%`, antrean produk `~30%`). |
| **Layar Lebar** (`>= 1500px`) | `>= 1500px` | Kontainer utama dibatasi `max-width: 1440px` di tengah area kerja agar baris tabel dan paragraf tidak melar ekstrem. |

Seluruh tabel lebar dibungkus kontainer scroll horizontal yang jelas (`overflow-x: auto`) dengan `html, body { overflow-x: clip; }` agar halaman utama tidak pernah memiliki scrollbar horizontal tidak sengaja.

---

## 12. Accessibility

Target kepatuhan minimum adalah **WCAG 2.2 Level AA** dengan penekanan pada keterbacaan pengguna 30-50 tahun:

- **Kontras Warna:** Teks normal minimal `4.5:1`, teks besar (`>= 18px` bold atau `>= 24px`) dan batas input/kartu minimal `3:1`.
- **Target Sentuh & Klik:** Seluruh tombol, menu navigasi, checkbox legalitas, dan kartu pilihan skala memiliki area klik minimal `44px x 44px` (`--touch-target-min`).
- **Indikator Fokus Keyboard:** Seluruh elemen interaktif memiliki `:focus-visible` yang tegas (`outline: 2px solid #1D5FD6` dengan `outline-offset: 2px` dan ring fokus lembut).
- **Semantik HTML & ARIA:**
  - Gunakan elemen asli `<button>`, `<a href>`, `<label for>`, `<nav>`, `<main>`, dan `<table>` dengan `<thead>` serta `<th scope="col">`.
  - Badge status dan ikon dekoratif diberi `aria-hidden="true"`, sedangkan tombol ikon wajib memiliki `aria-label` berbahasa Indonesia.
  - Status error form terhubung dengan `aria-invalid="true"` dan `role="alert"`.
- **Tidak Bergantung Warna Tunggal:** Status kelayakan retail, lolos/gugur legalitas, dan validitas CR AHP selalu menggabungkan **warna + ikon + teks eksplisit**.

---

## 13. Empty state / loading state / error state

Setiap modul wajib mendefinisikan tiga state berikut secara konsisten (tidak boleh menyisakan kotak kosong atau pesan teknis mentah):

### Empty State

- **Struktur:** Ikon kontekstual netral (`40px`, `--color-ink-muted`) + judul singkat (`16px` SemiBold) + 1 kalimat penjelasan status + 1 tombol aksi lanjutan jika pengguna berhak bertindak.
- **Contoh Penerapan:**
  - Belum ada produk: *"Belum ada data produk UMKM. Tambahkan produk secara manual atau unggah lewat template Excel."* + tombol `Tambah Produk`.
  - Belum ada periode selesai di Dashboard Admin: *"Belum ada periode kurasi yang selesai. Grafik tren dan peringkat akan muncul otomatis setelah kurator menyelesaikan periode aktif."*
  - Tidak ada tugas kurator: *"Semua tugas kurasi selesai. Tidak ada periode aktif yang ditugaskan kepada Anda saat ini."* + tautan `Lihat Riwayat Kurasi`.

### Loading State

- **Submit Form & Tombol Aksi:** Tombol langsung berstatus `disabled`, menampilkan spinner kecil `16px` dan teks proses (`Menyimpan...`, `Mengimpor Excel...`, `Menghitung AHP...`) untuk mencegah klik ganda (*double submit*).
- **Simpan AJAX Workspace Penilaian:** Menampilkan indikator status halus di header kriteria (`Menyimpan nilai...` -> `Tersimpan pukul HH:MM`) tanpa memblokir seluruh layar.
- **Muat Grafik/Tabel Berat:** Menyediakan tinggi kontainer tetap (`min-height`) agar tidak terjadi lonjakan layout (*layout shift*).

### Error State

- **Validasi Input Form:** Sorot kolom bermasalah dengan border `--color-danger`, tampilkan teks penyebab dan contoh perbaikan tepat di bawah kolom (misal: *"Nomor NIB harus terdiri dari tepat 13 digit angka."*).
- **Error Bisnis Domain (AHP / Legalitas / Kunci Periode):** Tampilkan banner peringatan `--color-danger-bg` di bagian atas form yang menjelaskan **penyebab** dan **langkah perbaikan** (misal: *"Nilai konsistensi CR = 0.142 melebihi batas 0.10. Sesuaikan kembali pasangan kriteria yang saling bertentangan, lalu klik Simpan Bobot AHP."*).
- **Error Jaringan / Server (AJAX atau HTTP 500):** Jangan tampilkan stack trace PHP kepada pengguna. Tampilkan pesan berbahasa Indonesia yang jelas beserta tombol `Coba Lagi` tanpa menghapus input yang sudah diketik pengguna.

---

## 14. Iconography

- **Set Ikon Tunggal:** Seluruh aplikasi memakai **Lucide Icons** (sudah terpasang pada `package.json` dan diinisialisasi di [resources/js/app.js](../resources/js/app.js)). Dilarang mencampur ikon emoji Unicode atau set ikon lain.
- **Spesifikasi Garis:** `stroke-width: 2`, ujung membulat standar Lucide, sehingga tetap tajam di layar 1080p dan 768p.
- **Skala Ukuran Baku:**
  - `14px`: Ikon dalam badge status (`check-circle`, `alert-circle`, `x-circle`) dan breadcrumb.
  - `18px`: Ikon standar tombol, navigasi sidebar, dan aksi baris tabel.
  - `20px-24px`: Ikon header kartu, banner panduan, dan kotak ikon KPI.
  - `40px`: Ikon empty state dan konfirmasi halaman selesai.
- **Pemetaan Ikon Konsisten (1 Konsep = 1 Ikon):**
  - Dashboard: `layout-dashboard` / `home`
  - Data Produk: `package`
  - Periode Kurasi: `calendar`
  - Kriteria & Rubrik: `list-checks` / `list`
  - Bobot AHP: `scale`
  - Kelola Pengguna: `users`
  - Proses Penilaian Kurator: `clipboard-pen` / `square-pen`
  - Hasil & Laporan: `bar-chart-3`
  - Cetak Laporan: `printer`
  - Validasi / Lolos: `check-circle`
  - Peringatan / Bersyarat: `alert-triangle` / `alert-circle`
  - Ditolak / Gagal: `x-circle`
