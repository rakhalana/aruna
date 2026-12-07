@extends('base.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    {{-- Header Sapaan Kurator --}}
                    <div class="dashboard-header">
                        <div>
                            <h1 class="dashboard-title">Selamat datang, {{ auth()->user()->name }}</h1>
                            <p class="dashboard-subtitle">
                                Pantau progres kurasi aktif dan selesaikan penilaian produk UMKM sesuai rubrik kriteria.
                            </p>
                        </div>
                        <div class="dashboard-header-actions">
                            <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--secondary">
                                <i data-lucide="clipboard-pen" aria-hidden="true"></i>
                                <span>Daftar Tugas Kurasi</span>
                            </a>
                        </div>
                    </div>

                    {{-- Kartu Fokus Utama (Deep Charcoal Emphasis) --}}
                    @if($recentActiveTask)
                        <section aria-label="Tugas kurasi aktif" class="kurator-focus-card">
                            <div>
                                <span class="status-badge status-badge--dark-inverse">
                                    <i data-lucide="activity" aria-hidden="true"></i>
                                    <span>{{ $recentActiveTask->status_kurasi === 'berlangsung' ? 'Sedang Berlangsung' : 'Siap Dinilai' }}</span>
                                </span>

                                <h2 class="kurator-focus-title">{{ $recentActiveTask->nama_periode }}</h2>
                                <p class="kurator-focus-desc">
                                    Lanjutkan penilaian produk UMKM yang lolos legalitas pada periode ini. Nilai tersimpan otomatis setiap langkah.
                                </p>

                                <div class="kurator-progress-wrap">
                                    <div class="kurator-progress-meta">
                                        <span>Progres penilaian produk</span>
                                        <strong class="tabular-nums">{{ $progress['assessed'] }} dari {{ $progress['total'] }} produk</strong>
                                    </div>
                                    <div class="kurator-progress-track" role="progressbar" aria-label="Progres penilaian kurasi" aria-valuenow="{{ $progress['percentage'] }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="kurator-progress-fill" style="width: {{ $progress['percentage'] }}%;"></div>
                                    </div>
                                </div>

                                <a href="{{ route('kurator.penilaian.detail', $recentActiveTask->id_periode_kurasi) }}" class="btn-institutional btn-institutional--light-on-dark">
                                    <span>Lanjutkan Penilaian</span>
                                    <i data-lucide="arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>

                            <div class="kurator-focus-stat">
                                <div class="kurator-focus-pct">{{ $progress['percentage'] }}%</div>
                                <div class="kurator-focus-stat-label">
                                    Selesai dinilai ({{ $progress['assessed'] }}/{{ $progress['total'] }} produk)
                                </div>
                            </div>
                        </section>
                    @else
                        <section aria-label="Status tugas kurasi" class="kurator-focus-card kurator-focus-card--done">
                            <div>
                                <span class="status-badge status-badge--dark-inverse">
                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                    <span>Semua Tugas Selesai</span>
                                </span>
                                <h2 class="kurator-focus-title">Tidak Ada Periode Kurasi Aktif</h2>
                                <p class="kurator-focus-desc">
                                    Seluruh periode kurasi yang ditugaskan kepada Anda telah selesai. Anda dapat meninjau riwayat penilaian atau laporan hasil kurasi.
                                </p>
                                <div class="d-flex flex-wrap" style="gap: 12px;">
                                    <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--light-on-dark">
                                        <i data-lucide="history" aria-hidden="true"></i>
                                        <span>Lihat Riwayat Tugas</span>
                                    </a>
                                    <a href="{{ route('hasil.index') }}" class="btn-institutional btn-institutional--primary">
                                        <i data-lucide="bar-chart-3" aria-hidden="true"></i>
                                        <span>Buka Hasil Kurasi</span>
                                    </a>
                                </div>
                            </div>
                        </section>
                    @endif

                    {{-- Ringkasan 3 Kartu KPI --}}
                    <section aria-label="Ringkasan statistik kurator" class="kpi-grid-3">
                        <a href="{{ route('kurator.penilaian.index') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Tugas Aktif</span>
                                <span class="kpi-card-icon kpi-card-icon--primary" aria-hidden="true">
                                    <i data-lucide="clipboard-pen"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value kpi-card-value--primary">{{ $activeTasksCount }}</div>
                                <div class="kpi-card-meta">
                                    <span>Periode perlu dinilai</span>
                                    <span class="kpi-card-link-hint">Buka <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>

                        <div class="kpi-card">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Produk Telah Dinilai</span>
                                <span class="kpi-card-icon kpi-card-icon--warning" aria-hidden="true">
                                    <i data-lucide="package"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $totalProductsCount }}</div>
                                <div class="kpi-card-meta">
                                    <span>Akumulasi produk yang Anda kurasi</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('hasil.index') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Periode Selesai</span>
                                <span class="kpi-card-icon kpi-card-icon--success" aria-hidden="true">
                                    <i data-lucide="check-circle"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value kpi-card-value--success">{{ $completedTasksCount }}</div>
                                <div class="kpi-card-meta">
                                    <span>Laporan hasil tersedia</span>
                                    <span class="kpi-card-link-hint">Lihat <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>
                    </section>

                    {{-- Informasi Metode Penilaian --}}
                    <div class="alert-institutional alert-institutional--info" role="note">
                        <i data-lucide="info" aria-hidden="true"></i>
                        <span>
                            Sistem menghitung skor kelayakan secara otomatis menggunakan bobot <strong>AHP (Analytical Hierarchy Process)</strong> dan analisis selisih <strong>Profile Matching</strong> berdasarkan nilai yang Anda input.
                        </span>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection
