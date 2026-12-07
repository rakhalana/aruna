@extends('base.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    {{-- Sapaan Editorial Langsung di Atas Kanvas --}}
                    <div class="dashboard-header">
                        <div>
                            <h1 class="dashboard-title">Halo, {{ auth()->user()->name }}</h1>
                            <p class="dashboard-subtitle">
                                Pantau progres kurasi aktif dan selesaikan penilaian produk UMKM sesuai rubrik.
                            </p>
                        </div>
                        <div class="dashboard-header-actions">
                            <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--secondary">
                                <i data-lucide="clipboard-list" aria-hidden="true"></i>
                                <span>Daftar Tugas Kurasi</span>
                            </a>
                        </div>
                    </div>

                    @php
                        $pct = max(0, min(100, (int) ($progress['percentage'] ?? 0)));
                        $assessedCount = (int) ($progress['assessed'] ?? 0);
                        $totalCount = (int) ($progress['total'] ?? 0);
                        $remainingCount = max(0, $totalCount - $assessedCount);
                        // Semi-circle arc length for radius 80: pi * 80 = 251.33
                        $arcTotal = 251.33;
                        $arcDone = round(($pct / 100) * $arcTotal, 2);
                    @endphp

                    {{-- Baris 1: Obsidian Focus Tile + Semi-Donut Gauge (Fenco DNA) --}}
                    <section aria-label="Tugas kurasi aktif dan progres" class="kurator-bento-hero">
                        @if($recentActiveTask)
                            <div class="kurator-focus-card">
                                <div>
                                    <span class="status-badge status-badge--dark-inverse">
                                        <i data-lucide="activity" aria-hidden="true"></i>
                                        <span>{{ $recentActiveTask->status_kurasi === 'berlangsung' ? 'Sedang Berlangsung' : 'Siap Dinilai' }}</span>
                                    </span>

                                    <h2 class="kurator-focus-title">{{ $recentActiveTask->nama_periode }}</h2>
                                    <p class="kurator-focus-desc">
                                        Lanjutkan penilaian produk UMKM lolos legalitas pada periode ini. Setiap jawaban rubrik tersimpan otomatis.
                                    </p>
                                </div>

                                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap: 16px;">
                                    <a href="{{ route('kurator.penilaian.detail', $recentActiveTask->id_periode_kurasi) }}" class="btn-institutional btn-institutional--light-on-dark">
                                        <span>Lanjutkan Penilaian</span>
                                        <i data-lucide="arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <span class="tabular-nums" style="font-size: var(--font-size-sm); color: var(--color-ink-inverse-muted);">
                                        {{ $assessedCount }} dari {{ $totalCount }} produk dinilai
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="kurator-focus-card">
                                <div>
                                    <span class="status-badge status-badge--dark-inverse">
                                        <i data-lucide="check-circle" aria-hidden="true"></i>
                                        <span>Semua Tugas Selesai</span>
                                    </span>
                                    <h2 class="kurator-focus-title">Tidak Ada Periode Aktif</h2>
                                    <p class="kurator-focus-desc">
                                        Seluruh periode kurasi yang ditugaskan kepada Anda telah selesai. Anda dapat meninjau riwayat tugas atau hasil kurasi.
                                    </p>
                                </div>

                                <div class="d-flex flex-wrap" style="gap: 12px;">
                                    <a href="{{ route('kurator.penilaian.index') }}" class="btn-institutional btn-institutional--light-on-dark">
                                        <span>Lihat Riwayat Tugas</span>
                                    </a>
                                    <a href="{{ route('hasil.index') }}" class="btn-institutional btn-institutional--primary">
                                        <span>Buka Hasil Kurasi</span>
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- Semi-Donut Progress Gauge Card (Ref 2 Analytics Silhouette) --}}
                        <div class="gauge-card">
                            <div>
                                <h2 class="bento-card-title">Progres Penilaian</h2>
                                <p class="bento-card-subtitle">
                                    {{ $recentActiveTask ? $recentActiveTask->nama_periode : 'Status penyelesaian keseluruhan' }}
                                </p>
                            </div>

                            <div class="gauge-svg-wrap" role="img" aria-label="Progres penilaian {{ $recentActiveTask ? $pct : 100 }} persen selesai">
                                <svg class="gauge-svg" viewBox="0 0 200 112">
                                    {{-- Background Track Arc --}}
                                    <path
                                        d="M 20 100 A 80 80 0 0 1 180 100"
                                        fill="none"
                                        stroke="#EFECE4"
                                        stroke-width="18"
                                        stroke-linecap="round" />
                                    @if($recentActiveTask && $remainingCount > 0)
                                        {{-- Remaining Sand Accent Arc --}}
                                        <path
                                            d="M 20 100 A 80 80 0 0 1 180 100"
                                            fill="none"
                                            stroke="#E2BE68"
                                            stroke-width="18"
                                            stroke-linecap="round"
                                            opacity="0.65" />
                                    @endif
                                    {{-- Completed Dusty-Blue Arc --}}
                                    <path
                                        d="M 20 100 A 80 80 0 0 1 180 100"
                                        fill="none"
                                        stroke="#6E8EC9"
                                        stroke-width="18"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ $recentActiveTask ? $arcDone : $arcTotal }} {{ $arcTotal }}" />
                                </svg>
                                <div class="gauge-center-label">
                                    <div class="gauge-pct">{{ $recentActiveTask ? $pct : 100 }}%</div>
                                    <div class="gauge-sub">Selesai</div>
                                </div>
                            </div>

                            <div class="gauge-legend">
                                <span class="gauge-legend-item tabular-nums">
                                    <span class="gauge-dot gauge-dot--done" aria-hidden="true"></span>
                                    <span>Selesai ({{ $recentActiveTask ? $assessedCount : $totalProductsCount }})</span>
                                </span>
                                <span class="gauge-legend-item tabular-nums">
                                    <span class="gauge-dot gauge-dot--remaining" aria-hidden="true"></span>
                                    <span>Sisa ({{ $recentActiveTask ? $remainingCount : 0 }})</span>
                                </span>
                            </div>
                        </div>
                    </section>

                    {{-- Baris 2: 3 Kartu KPI Monokrom Tenang --}}
                    <section aria-label="Ringkasan statistik kurator" class="kpi-grid-3">
                        <a href="{{ route('kurator.penilaian.index') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Tugas Aktif</span>
                                <span class="kpi-card-icon" aria-hidden="true">
                                    <i data-lucide="clipboard-list"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $activeTasksCount }}</div>
                                <div class="kpi-card-meta">
                                    <span>Periode perlu dinilai</span>
                                    <span class="kpi-card-link-hint">Buka <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>

                        <div class="kpi-card">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Produk Telah Dinilai</span>
                                <span class="kpi-card-icon" aria-hidden="true">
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
                                <span class="kpi-card-icon" aria-hidden="true">
                                    <i data-lucide="check-circle"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $completedTasksCount }}</div>
                                <div class="kpi-card-meta">
                                    <span>Laporan hasil tersedia</span>
                                    <span class="kpi-card-link-hint">Lihat <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>
                    </section>

                    {{-- Catatan Metode Penilaian --}}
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
