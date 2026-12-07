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
                                Ringkasan kelayakan produk UMKM, tren periode kurasi, dan bobot prioritas kriteria yang aktif.
                            </p>
                        </div>
                        <div class="dashboard-header-actions">
                            <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--primary">
                                <i data-lucide="calendar-plus" aria-hidden="true"></i>
                                <span>Kelola Periode</span>
                            </a>
                            <a href="{{ route('admin.produk') }}" class="btn-institutional btn-institutional--secondary">
                                <i data-lucide="package" aria-hidden="true"></i>
                                <span>Data Produk</span>
                            </a>
                        </div>
                    </div>

                    {{-- Baris 1: Asymmetric Bento Hero (Focal Dusty-Cobalt + Stacked Master KPIs + Pill Bar Trend) --}}
                    <section aria-label="Statistik utama dan tren kurasi" class="bento-hero-grid">
                        {{-- Tile 1: Focal Dusty-Cobalt Hero Card --}}
                        <div class="focal-cobalt-card">
                            <div class="focal-cobalt-top">
                                <span class="focal-cobalt-label">Produk Layak Retail</span>
                                <span class="focal-cobalt-chip">
                                    <i data-lucide="check-circle" class="lucide-xs" aria-hidden="true"></i>
                                    <span>Terverifikasi</span>
                                </span>
                            </div>

                            <div>
                                <div class="focal-cobalt-figure">{{ $totalLayakRetail }}</div>
                                <div class="focal-cobalt-caption tabular-nums">
                                    Akumulasi produk layak dari {{ $totalProduk }} produk UMKM terdaftar
                                </div>
                            </div>

                            <div class="focal-cobalt-footer">
                                <a href="{{ route('hasil.index') }}" class="btn-institutional btn-institutional--light-on-dark">
                                    <span>Lihat Hasil Kurasi</span>
                                    <i data-lucide="arrow-right" class="lucide-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>

                        {{-- Tile 2: Stacked Clean Master Metrics --}}
                        <div class="bento-stack-col">
                            <a href="{{ route('admin.produk') }}" class="kpi-card kpi-card--interactive">
                                <div class="kpi-card-top">
                                    <span class="kpi-card-label">Total Produk UMKM</span>
                                    <span class="kpi-card-icon" aria-hidden="true">
                                        <i data-lucide="package"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="kpi-card-value">{{ $totalProduk }}</div>
                                    <div class="kpi-card-meta">
                                        <span>Produk terdaftar</span>
                                        <span class="kpi-card-link-hint">Kelola <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                    </div>
                                </div>
                            </a>

                            <a href="{{ route('admin.kurasi.index') }}" class="kpi-card kpi-card--interactive">
                                <div class="kpi-card-top">
                                    <span class="kpi-card-label">Periode Kurasi</span>
                                    <span class="kpi-card-icon" aria-hidden="true">
                                        <i data-lucide="calendar"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="kpi-card-value">{{ $totalPeriodeKurasi }}</div>
                                    <div class="kpi-card-meta">
                                        <span>Total periode terdaftar</span>
                                        <span class="kpi-card-link-hint">Lihat <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        {{-- Tile 3: Tren 5 Periode Terakhir (Fenco Capsule Pill Bar Chart) --}}
                        <div class="bento-card bento-trend-hero">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">Tren Layak Retail</h2>
                                    <p class="bento-card-subtitle">5 periode kurasi selesai terakhir</p>
                                </div>
                                <a href="{{ route('admin.kriteria') }}" class="bento-pill-tag tabular-nums" title="Lihat kriteria penilaian">
                                    {{ $totalKriteria }} Kriteria
                                </a>
                            </div>

                            <div class="bento-card-body">
                                @if(count($trendData) > 0)
                                    <div class="trend-chart-wrap">
                                        <canvas id="trendBarChart" aria-label="Grafik tren produk layak retail 5 periode terakhir"></canvas>
                                    </div>
                                @else
                                    <div class="empty-state-box" style="padding: 20px 12px;">
                                        <span class="empty-state-icon" aria-hidden="true">
                                            <i data-lucide="bar-chart-3"></i>
                                        </span>
                                        <p class="empty-state-desc">Grafik muncul setelah ada periode selesai.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>

                    {{-- Baris 2: Top 5 Produk Kurasi & Bobot Kriteria AHP --}}
                    <section aria-label="Peringkat produk dan bobot kriteria" class="bento-analytics-grid">
                        {{-- Kolom Kiri: Top 5 Produk Kurasi --}}
                        <div class="bento-card">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">5 Produk Terbaik</h2>
                                    <p class="bento-card-subtitle">Peringkat skor penilaian tertinggi</p>
                                </div>
                                @if(count($periodeSelesaiList) > 0)
                                    <form method="GET" action="{{ route('dashboard') }}" id="formPeriodeDropdown" class="m-0">
                                        <label for="periodeDropdown" class="sr-only">Pilih periode kurasi</label>
                                        <select
                                            name="periode"
                                            id="periodeDropdown"
                                            class="periode-select"
                                            onchange="document.getElementById('formPeriodeDropdown').submit()">
                                            @foreach($periodeSelesaiList as $p)
                                                <option value="{{ $p->id_periode_kurasi }}" {{ ($latestPeriode && $latestPeriode->id_periode_kurasi == $p->id_periode_kurasi) ? 'selected' : '' }}>
                                                    {{ $p->nama_periode }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </div>

                            @if(count($periodeSelesaiList) > 0 && count($top5Produk) > 0)
                                <ul class="top5-list" id="top5TableBody">
                                    @foreach($top5Produk as $index => $item)
                                        @php $rank = $index + 1; @endphp
                                        <li class="top5-item">
                                            <span class="top5-rank {{ $rank <= 3 ? 'top5-rank--' . $rank : '' }}" aria-label="Peringkat {{ $rank }}">
                                                {{ $rank }}
                                            </span>

                                            <span class="top5-thumb">
                                                @if($item->alternatif->foto_produk)
                                                    <img src="{{ $item->alternatif->foto_url }}" alt="{{ $item->alternatif->nama_produk }}">
                                                @else
                                                    <i data-lucide="package" aria-hidden="true"></i>
                                                @endif
                                            </span>

                                            <div class="top5-info">
                                                <div class="top5-name" title="{{ $item->alternatif->nama_produk }}">
                                                    {{ $item->alternatif->nama_produk }}
                                                </div>
                                                <div class="top5-brand" title="{{ $item->alternatif->nama_brand_umkm }}">
                                                    {{ $item->alternatif->nama_brand_umkm }}
                                                </div>
                                            </div>

                                            <div class="top5-score-col">
                                                <span class="top5-score" title="Skor akhir penilaian">
                                                    {{ number_format($item->total_score, 3) }}
                                                </span>

                                                @if($item->status_layak === 'layak_retail')
                                                    <span class="status-badge status-badge--success">
                                                        <i data-lucide="check-circle" aria-hidden="true"></i>
                                                        <span>Layak Retail</span>
                                                    </span>
                                                @elseif($item->status_layak === 'layak_retail_bersyarat')
                                                    <span class="status-badge status-badge--warning">
                                                        <i data-lucide="alert-circle" aria-hidden="true"></i>
                                                        <span>Layak Bersyarat</span>
                                                    </span>
                                                @else
                                                    <span class="status-badge status-badge--danger">
                                                        <i data-lucide="x-circle" aria-hidden="true"></i>
                                                        <span>Belum Layak</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                                @if($latestPeriode)
                                    <div class="bento-card-footer">
                                        <span style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                                            Menampilkan 5 skor tertinggi
                                        </span>
                                        <a href="{{ route('hasil.detail', $latestPeriode->id_periode_kurasi) }}" class="bento-footer-link">
                                            <span>Lihat Rincian Lengkap</span>
                                            <i data-lucide="arrow-right" class="lucide-sm" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                @endif
                            @else
                                <div class="empty-state-box">
                                    <span class="empty-state-icon" aria-hidden="true">
                                        <i data-lucide="inbox"></i>
                                    </span>
                                    <h3 class="empty-state-title">Belum Ada Periode Selesai</h3>
                                    <p class="empty-state-desc">
                                        Peringkat produk terbaik akan tampil otomatis setelah kurator menyelesaikan penilaian pada suatu periode.
                                    </p>
                                    <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--secondary mt-1">
                                        <span>Buka Periode Kurasi</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Kolom Kanan: Bobot Kriteria AHP Aktif --}}
                        <div class="bento-card">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">Bobot Prioritas Kriteria</h2>
                                    <p class="bento-card-subtitle">Prioritas tertinggi ke terendah</p>
                                </div>
                                <a href="{{ route('admin.bobot.index') }}" class="bento-pill-tag">
                                    Atur Bobot
                                </a>
                            </div>

                            @php
                                $sortedBobots = collect($kriteriaBobots)
                                    ->map(function ($k) {
                                        return (object) [
                                            'nama' => $k->nama_kriteria,
                                            'persen' => $k->bobot_prioritas ? round((float) $k->bobot_prioritas * 100, 1) : 0,
                                        ];
                                    })
                                    ->sortByDesc('persen')
                                    ->values();
                                $maxPersen = max($sortedBobots->max('persen') ?? 0, 1);
                                $hasBobotValue = ($sortedBobots->sum('persen') ?? 0) > 0;
                            @endphp

                            <div class="bento-card-body">
                                @if($sortedBobots->count() > 0 && $hasBobotValue)
                                    <ul class="ahp-bar-list">
                                        @foreach($sortedBobots as $idx => $item)
                                            @php $barWidth = min(100, round(($item->persen / $maxPersen) * 100, 1)); @endphp
                                            <li class="ahp-bar-item">
                                                <div class="ahp-bar-header">
                                                    <span class="ahp-bar-name">{{ $item->nama }}</span>
                                                    <span class="ahp-bar-pct">{{ number_format($item->persen, 1) }}%</span>
                                                </div>
                                                <div class="ahp-bar-track" role="progressbar" aria-label="Bobot {{ $item->nama }}" aria-valuenow="{{ $item->persen }}" aria-valuemin="0" aria-valuemax="100">
                                                    <div class="ahp-bar-fill {{ $idx < 2 ? 'ahp-bar-fill--top' : '' }}" style="width: {{ $barWidth }}%;"></div>
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="empty-state-box">
                                        <span class="empty-state-icon" aria-hidden="true">
                                            <i data-lucide="scale"></i>
                                        </span>
                                        <h3 class="empty-state-title">Bobot Kriteria Belum Ditetapkan</h3>
                                        <p class="empty-state-desc">
                                            Bandingkan tingkat kepentingan antar kriteria hingga penilaian dinyatakan konsisten.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(count($trendData) > 0)
                const trendLabels = {!! json_encode($trendData->pluck('nama_periode')) !!};
                const trendValues = {!! json_encode($trendData->pluck('jumlah_layak')) !!};

                const ctxTrend = document.getElementById('trendBarChart');
                if (ctxTrend && typeof Chart !== 'undefined') {
                    new Chart(ctxTrend, {
                        type: 'bar',
                        data: {
                            labels: trendLabels,
                            datasets: [{
                                label: 'Produk Layak Retail',
                                data: trendValues,
                                backgroundColor: '#6E8EC9',
                                hoverBackgroundColor: '#2E60C2',
                                borderRadius: 999,
                                borderSkipped: false,
                                maxBarThickness: 28
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    grid: { display: false },
                                    border: { display: false },
                                    ticks: {
                                        color: '#4E535C',
                                        font: {
                                            family: "'Poppins', sans-serif",
                                            size: 12,
                                            weight: '500'
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    border: { display: false },
                                    grid: {
                                        color: 'rgba(28, 32, 38, 0.06)'
                                    },
                                    ticks: {
                                        stepSize: 1,
                                        precision: 0,
                                        color: '#5D626B',
                                        font: {
                                            family: "'Poppins', sans-serif",
                                            size: 12
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#222427',
                                    titleFont: {
                                        family: "'Poppins', sans-serif",
                                        size: 13,
                                        weight: '600'
                                    },
                                    bodyFont: {
                                        family: "'Poppins', sans-serif",
                                        size: 13
                                    },
                                    padding: 12,
                                    cornerRadius: 12,
                                    callbacks: {
                                        label: function (context) {
                                            return context.raw + ' Produk Layak Retail';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }
            @endif
        });
    </script>
@endpush
