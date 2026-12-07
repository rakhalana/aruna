@extends('base.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            @include('layouts.sidebar')

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    {{-- Header Sapaan --}}
                    <div class="dashboard-header">
                        <div>
                            <h1 class="dashboard-title">Selamat datang, {{ auth()->user()->name }}</h1>
                            <p class="dashboard-subtitle">
                                Pantau data produk UMKM, bobot prioritas AHP aktif, dan hasil kelayakan retail per periode kurasi.
                            </p>
                        </div>
                        <div class="dashboard-header-actions">
                            <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--primary">
                                <i data-lucide="calendar-plus" aria-hidden="true"></i>
                                <span>Kelola Periode Kurasi</span>
                            </a>
                            <a href="{{ route('hasil.index') }}" class="btn-institutional btn-institutional--secondary">
                                <i data-lucide="bar-chart-3" aria-hidden="true"></i>
                                <span>Hasil Kurasi</span>
                            </a>
                        </div>
                    </div>

                    {{-- Baris 1: 4 Kartu KPI --}}
                    <section aria-label="Ringkasan statistik utama" class="kpi-grid-4">
                        <a href="{{ route('admin.produk') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Total Produk UMKM</span>
                                <span class="kpi-card-icon kpi-card-icon--primary" aria-hidden="true">
                                    <i data-lucide="package"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $totalProduk }}</div>
                                <div class="kpi-card-meta">
                                    <span>Data master terdaftar</span>
                                    <span class="kpi-card-link-hint">Lihat <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('hasil.index') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Produk Layak Retail</span>
                                <span class="kpi-card-icon kpi-card-icon--success" aria-hidden="true">
                                    <i data-lucide="check-circle"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value kpi-card-value--success">{{ $totalLayakRetail }}</div>
                                <div class="kpi-card-meta">
                                    <span>Akumulasi periode selesai</span>
                                    <span class="kpi-card-link-hint">Hasil <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('admin.kurasi.index') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Periode Kurasi</span>
                                <span class="kpi-card-icon kpi-card-icon--info" aria-hidden="true">
                                    <i data-lucide="calendar"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $totalPeriodeKurasi }}</div>
                                <div class="kpi-card-meta">
                                    <span>Seluruh batch kurasi</span>
                                    <span class="kpi-card-link-hint">Kelola <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('admin.kriteria') }}" class="kpi-card kpi-card--interactive">
                            <div class="kpi-card-top">
                                <span class="kpi-card-label">Kriteria Penilaian</span>
                                <span class="kpi-card-icon kpi-card-icon--warning" aria-hidden="true">
                                    <i data-lucide="list-checks"></i>
                                </span>
                            </div>
                            <div>
                                <div class="kpi-card-value">{{ $totalKriteria }}</div>
                                <div class="kpi-card-meta">
                                    <span>Parameter & rubrik aktif</span>
                                    <span class="kpi-card-link-hint">Atur <i data-lucide="chevron-right" class="lucide-xs" aria-hidden="true"></i></span>
                                </div>
                            </div>
                        </a>
                    </section>

                    {{-- Baris 2: Top 5 Produk & Bobot Kriteria AHP Aktif --}}
                    <section aria-label="Peringkat produk dan bobot kriteria" class="bento-analytics-grid">
                        {{-- Kolom Kiri: Top 5 Produk Kurasi --}}
                        <div class="bento-card">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">
                                        <i data-lucide="trophy" style="color: var(--color-warning);" aria-hidden="true"></i>
                                        <span>Top 5 Produk Kurasi</span>
                                    </h2>
                                    <p class="bento-card-subtitle">
                                        Peringkat skor Profile Matching tertinggi pada periode terpilih.
                                    </p>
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
                                                <span class="top5-score" title="Skor akhir Profile Matching">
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
                                        Daftar peringkat 5 produk terbaik akan muncul otomatis setelah kurator menyelesaikan penilaian pada suatu periode.
                                    </p>
                                    <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--secondary mt-1">
                                        <i data-lucide="calendar" aria-hidden="true"></i>
                                        <span>Buka Periode Kurasi</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- Kolom Kanan: Bobot Kriteria AHP Aktif (Horizontal Bar Terurut) --}}
                        <div class="bento-card">
                            <div class="bento-card-header">
                                <div>
                                    <h2 class="bento-card-title">
                                        <i data-lucide="scale" style="color: var(--color-primary);" aria-hidden="true"></i>
                                        <span>Bobot Kriteria AHP Aktif</span>
                                    </h2>
                                    <p class="bento-card-subtitle">
                                        Diurutkan dari prioritas tertinggi ke terendah.
                                    </p>
                                </div>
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
                                        <h3 class="empty-state-title">Bobot AHP Belum Ditetapkan</h3>
                                        <p class="empty-state-desc">
                                            Lakukan perbandingan berpasangan antar kriteria hingga konsisten (CR &le; 0,10) agar bobot prioritas aktif.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="bento-card-footer">
                                <span style="font-size: var(--font-size-xs); color: var(--color-ink-muted);">
                                    Total {{ $sortedBobots->count() }} kriteria
                                </span>
                                <a href="{{ route('admin.bobot.index') }}" class="bento-footer-link">
                                    <span>Atur Bobot AHP</span>
                                    <i data-lucide="arrow-right" class="lucide-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </section>

                    {{-- Baris 3: Tren 5 Periode Terakhir --}}
                    <section aria-label="Tren kelayakan 5 periode terakhir" class="bento-card">
                        <div class="bento-card-header">
                            <div>
                                <h2 class="bento-card-title">
                                    <i data-lucide="bar-chart-3" style="color: var(--color-accent-slate);" aria-hidden="true"></i>
                                    <span>Tren 5 Periode Terakhir (Produk Layak Retail)</span>
                                </h2>
                                <p class="bento-card-subtitle">
                                    Jumlah produk yang memenuhi kategori Layak Retail dan Layak Bersyarat pada tiap periode selesai.
                                </p>
                            </div>
                        </div>

                        <div class="bento-card-body">
                            @if(count($trendData) > 0)
                                <div class="trend-chart-wrap">
                                    <canvas id="trendBarChart" aria-label="Grafik tren produk layak retail 5 periode terakhir"></canvas>
                                </div>
                            @else
                                <div class="empty-state-box">
                                    <span class="empty-state-icon" aria-hidden="true">
                                        <i data-lucide="bar-chart-3"></i>
                                    </span>
                                    <h3 class="empty-state-title">Belum Ada Data Tren Periode</h3>
                                    <p class="empty-state-desc">
                                        Grafik perkembangan jumlah produk layak retail akan tampil setelah minimal satu periode kurasi berstatus selesai.
                                    </p>
                                </div>
                            @endif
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
                                backgroundColor: '#4F73B8',
                                hoverBackgroundColor: '#1D5FD6',
                                borderRadius: 10,
                                borderSkipped: false,
                                maxBarThickness: 56
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: {
                                    grid: { display: false },
                                    ticks: {
                                        color: '#4A5560',
                                        font: {
                                            family: "'Poppins', sans-serif",
                                            size: 13,
                                            weight: '500'
                                        }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: '#DDE2E5',
                                        drawBorder: false
                                    },
                                    ticks: {
                                        stepSize: 1,
                                        precision: 0,
                                        color: '#5C6873',
                                        font: {
                                            family: "'Poppins', sans-serif",
                                            size: 13
                                        }
                                    }
                                }
                            },
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#1E242B',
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
                                    cornerRadius: 8,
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
