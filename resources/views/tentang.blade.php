@extends('base.app')

@section('title', 'Tentang ARUNA')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Tentang ARUNA</h1>
                            <p class="page-subtitle">
                                Pengenalan sistem pendukung keputusan evaluasi UMKM Pangan dan panduan cara kerjanya untuk Admin dan Kurator.
                            </p>
                        </div>
                        <div class="page-actions">
                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--primary">
                                    <i data-lucide="calendar" aria-hidden="true"></i>
                                    <span>Buka Periode Kurasi</span>
                                </a>
                            @else
                                <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--primary">
                                    <i data-lucide="clipboard-list" aria-hidden="true"></i>
                                    <span>Buka Tugas Kurasi</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Ringkasan Sistem & Pembagian Peran --}}
                    <section aria-label="Gambaran umum ARUNA" class="tentang-hero-grid">
                        <div class="focal-cobalt-card tentang-hero-card">
                            <div>
                                <h2 class="tentang-hero-title">Apa itu ARUNA?</h2>
                                <p class="tentang-hero-copy">
                                    <strong>ARUNA</strong> adalah aplikasi Sistem Pendukung Keputusan (SPK) yang membantu Dinas di Kabupaten Sidoarjo mengevaluasi, menyaring, dan memeringkat kelayakan produk makanan UMKM Pangan sebelum masuk ke pasar ritel modern.
                                </p>
                                <p class="tentang-hero-copy">
                                    Evaluasi UMKM Pangan di ARUNA memadukan pemeriksaan dokumen izin usaha dan pangan dengan perhitungan skor terstandar. Hasil akhirnya transparan karena setiap skor, peringkat, dan kekurangan produk makanan dapat dilihat langsung oleh Admin maupun Kurator.
                                </p>
                            </div>

                            <div class="tentang-pill-row">
                                <span class="tentang-hero-pill">
                                    <i data-lucide="shield-check" class="lucide-xs" aria-hidden="true"></i>
                                    <span>Penyaringan Legalitas Wajib</span>
                                </span>
                                <span class="tentang-hero-pill">
                                    <i data-lucide="scale" class="lucide-xs" aria-hidden="true"></i>
                                    <span>Metode AHP</span>
                                </span>
                                <span class="tentang-hero-pill">
                                    <i data-lucide="target" class="lucide-xs" aria-hidden="true"></i>
                                    <span>Metode Profile Matching</span>
                                </span>
                            </div>
                        </div>

                        <div class="bento-card">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">Peran Pengguna di ARUNA</h2>
                                    <p class="bento-card-subtitle">Pembagian tugas agar proses kurasi berjalan tertib.</p>
                                </div>
                            </div>
                            <div class="bento-card-body">
                                <div class="tentang-role-list">
                                    <div class="tentang-role-item">
                                        <div class="tentang-role-head">
                                            <span class="status-badge status-badge--info">
                                                <span>Admin Dinas</span>
                                            </span>
                                        </div>
                                        <p class="tentang-role-desc">
                                            Mengelola data produk UMKM Pangan beserta kelengkapan legalitasnya, menyusun kriteria dan bobot prioritas antar kriteria, membuat jadwal periode kurasi, serta menugaskan kurator.
                                        </p>
                                    </div>

                                    <div class="tentang-role-item">
                                        <div class="tentang-role-head">
                                            <span class="status-badge status-badge--success">
                                                <span>Kurator</span>
                                            </span>
                                        </div>
                                        <p class="tentang-role-desc">
                                            Mengevaluasi produk makanan UMKM Pangan yang telah lolos syarat legalitas sesuai kondisi nyata di lapangan, menuliskan catatan perbaikan untuk pelaku usaha, dan memvalidasi produk berstatus bersyarat.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Penjelasan Dua Metode dengan Bahasa Sederhana --}}
                    <section aria-label="Metode perhitungan di ARUNA" class="tentang-methods-grid">
                        <article class="bento-card">
                            <div class="bento-card-header">
                                <div class="tentang-method-header">
                                    <span class="tentang-method-icon tentang-method-icon--primary" aria-hidden="true">
                                        <i data-lucide="scale"></i>
                                    </span>
                                    <div>
                                        <h2 class="bento-card-title">1. Metode AHP (Analytical Hierarchy Process)</h2>
                                        <p class="bento-card-subtitle">Menentukan kriteria mana yang lebih diprioritaskan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bento-card-body">
                                <p class="tentang-method-lead">
                                    Tidak semua aspek produk punya tingkat pengaruh yang sama. Lewat metode <strong>AHP</strong> pada menu <strong>Bobot Kriteria</strong>, Admin cukup membandingkan dua kriteria secara berpasangan (misalnya <em>Rasa</em> dibandingkan dengan <em>Desain kemasan</em>) memakai pilihan skala 1 sampai 9.
                                </p>
                                <ul class="tentang-point-list">
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>ARUNA menghitung otomatis persentase bobot tiap kriteria hingga total seluruhnya mencapai 100%.</span>
                                    </li>
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>Sistem memeriksa rasio konsistensi pilihan Admin (batas aman maksimal 0,10) agar susunan prioritas tidak saling bertentangan.</span>
                                    </li>
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>Jika statusnya sudah konsisten, bobot dapat disimpan untuk dipakai sebagai acuan perhitungan periode kurasi.</span>
                                    </li>
                                </ul>
                            </div>
                        </article>

                        <article class="bento-card">
                            <div class="bento-card-header">
                                <div class="tentang-method-header">
                                    <span class="tentang-method-icon tentang-method-icon--success" aria-hidden="true">
                                        <i data-lucide="target"></i>
                                    </span>
                                    <div>
                                        <h2 class="bento-card-title">2. Metode Profile Matching</h2>
                                        <p class="bento-card-subtitle">Mengukur seberapa dekat produk dengan standar ideal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bento-card-body">
                                <p class="tentang-method-lead">
                                    Setiap kriteria penilaian memiliki <strong>nilai target ideal</strong> (misalnya standar <em>Rasa</em> target skala 4 dan <em>Kode Produksi</em> target skala 5). Metode <strong>Profile Matching</strong> berjalan otomatis untuk mencocokkan nilai yang diberikan Kurator dengan standar ideal tersebut.
                                </p>
                                <ul class="tentang-point-list">
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>Sistem menghitung selisih (<em>gap</em>) antara nilai aktual produk dan target ideal pada setiap kriteria.</span>
                                    </li>
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>Nilai yang tepat memenuhi target mendapat poin konversi tertinggi (5,0), sedangkan nilai di bawah target mendapat poin lebih kecil sesuai jarak selisihnya.</span>
                                    </li>
                                    <li class="tentang-point-item">
                                        <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                        <span>Poin konversi setiap kriteria lalu dikalikan bobot prioritas dari AHP menjadi Skor Akhir dan peringkat produk.</span>
                                    </li>
                                </ul>
                            </div>
                        </article>
                    </section>

                    {{-- Cara Kerja Langkah demi Langkah --}}
                    <section aria-label="Alur kerja kurasi di ARUNA" class="bento-card tentang-section-gap">
                        <div class="bento-card-header">
                            <div>
                                <h2 class="bento-card-title">Bagaimana Cara Kerja ARUNA?</h2>
                                <p class="bento-card-subtitle">
                                    Lima tahap berurutan mulai dari pendataan produk hingga terbitnya laporan kelayakan ritel.
                                </p>
                            </div>
                        </div>
                        <div class="bento-card-body">
                            <ol class="tentang-steps-grid">
                                <li class="tentang-step-cell">
                                    <div class="tentang-step-top">
                                        <span class="tentang-step-num" aria-hidden="true">1</span>
                                        <span class="tentang-step-actor">Admin Dinas</span>
                                    </div>
                                    <h3 class="tentang-step-title">Pendataan Produk dan Penyaringan Legalitas</h3>
                                    <p class="tentang-step-desc">
                                        Admin menginput data produk UMKM Pangan (satuan atau impor Excel) beserta dokumen wajib: <strong>NIB</strong>, <strong>Sertifikat Halal</strong>, dan minimal satu izin edar (<strong>BPOM</strong> atau <strong>SP-PIRT</strong>). Produk makanan yang izinnya belum lengkap otomatis tertahan di penyaringan awal.
                                    </p>
                                </li>

                                <li class="tentang-step-cell">
                                    <div class="tentang-step-top">
                                        <span class="tentang-step-num" aria-hidden="true">2</span>
                                        <span class="tentang-step-actor">Admin Dinas</span>
                                    </div>
                                    <h3 class="tentang-step-title">Penyiapan Kriteria dan Bobot (AHP)</h3>
                                    <p class="tentang-step-desc">
                                        Admin meninjau 9 kriteria penilaian (6 aspek Kualitas Produk dan 3 aspek Kemasan) beserta rubrik skala 1 sampai 5, lalu menyusun perbandingan pada menu <strong>Bobot Kriteria</strong> hingga rasio konsistensinya aman dan tersimpan.
                                    </p>
                                </li>

                                <li class="tentang-step-cell">
                                    <div class="tentang-step-top">
                                        <span class="tentang-step-num" aria-hidden="true">3</span>
                                        <span class="tentang-step-actor">Admin Dinas</span>
                                    </div>
                                    <h3 class="tentang-step-title">Pembuatan Periode dan Peserta Kurasi</h3>
                                    <p class="tentang-step-desc">
                                        Admin membuat jadwal pada menu <strong>Periode Kurasi</strong>, memilih produk UMKM Pangan peserta, dan menugaskan Kurator. Saat Kurator mulai menilai, daftar peserta periode otomatis terkunci agar proses evaluasi tetap adil.
                                    </p>
                                </li>

                                <li class="tentang-step-cell tentang-step-cell--wide">
                                    <div class="tentang-step-top">
                                        <span class="tentang-step-num" aria-hidden="true">4</span>
                                        <span class="tentang-step-actor">Kurator</span>
                                    </div>
                                    <h3 class="tentang-step-title">Pemeriksaan dan Pemberian Nilai Produk</h3>
                                    <p class="tentang-step-desc">
                                        Kurator membuka menu <strong>Proses Kurasi</strong>, lalu memberi nilai skala 1 sampai 5 pada seluruh kriteria untuk setiap produk yang lolos legalitas sesuai kondisi fisik produk serta menuliskan catatan masukan sebelum menyelesaikan periode.
                                    </p>
                                </li>

                                <li class="tentang-step-cell tentang-step-cell--wide">
                                    <div class="tentang-step-top">
                                        <span class="tentang-step-num" aria-hidden="true">5</span>
                                        <span class="tentang-step-actor">Otomatis Sistem &amp; Tim</span>
                                    </div>
                                    <h3 class="tentang-step-title">Peringkat Otomatis, Validasi, dan Laporan Cetak</h3>
                                    <p class="tentang-step-desc">
                                        Setelah periode selesai, ARUNA otomatis menghitung skor Profile Matching, mengurutkan peringkat di menu <strong>Hasil Kurasi</strong>, menampilkan saran perbaikan, mendukung validasi produk bersyarat, dan menyiapkan laporan resmi siap cetak.
                                    </p>
                                </li>
                            </ol>
                        </div>
                    </section>

                    {{-- Panduan Membaca Status Hasil --}}
                    <section aria-label="Arti status kelayakan produk" class="bento-card">
                        <div class="bento-card-header">
                            <div>
                                <h2 class="bento-card-title">Arti Status Kelayakan Produk</h2>
                                <p class="bento-card-subtitle">
                                    Penjelasan tiga kategori keputusan yang muncul di halaman Hasil Kurasi.
                                </p>
                            </div>
                        </div>
                        <div class="bento-card-body">
                            <div class="tentang-status-grid">
                                <div class="tentang-status-cell">
                                    <span class="status-badge status-badge--success">
                                        <i data-lucide="check-circle" aria-hidden="true"></i>
                                        <span>Layak Retail</span>
                                    </span>
                                    <p class="tentang-status-desc">
                                        Dokumen legalitas wajib lengkap dan seluruh kriteria telah memenuhi atau melampaui nilai target ideal, atau produk bersyarat yang telah divalidasi oleh Admin atau Kurator.
                                    </p>
                                </div>

                                <div class="tentang-status-cell">
                                    <span class="status-badge status-badge--warning">
                                        <i data-lucide="alert-circle" aria-hidden="true"></i>
                                        <span>Layak Retail Bersyarat</span>
                                    </span>
                                    <p class="tentang-status-desc">
                                        Legalitas wajib lengkap, skor akhir minimal 4,50, dan kekurangan tertinggi hanya terpaut 1 poin di bawah target. Tim dapat memvalidasi produk menjadi Layak Retail disertai catatan perbaikan.
                                    </p>
                                </div>

                                <div class="tentang-status-cell">
                                    <span class="status-badge status-badge--danger">
                                        <i data-lucide="x-circle" aria-hidden="true"></i>
                                        <span>Belum Layak</span>
                                    </span>
                                    <p class="tentang-status-desc">
                                        Dokumen legalitas wajib belum terpenuhi (skor otomatis 0), atau masih ada kriteria yang terpaut lebih dari 1 poin di bawah target maupun skor akhir di bawah 4,50. Produk perlu dibenahi sebelum kurasi ulang.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
@endsection
