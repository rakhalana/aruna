@extends('base.app')

@section('title', 'Bobot Kriteria')

@section('content')
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content -->
            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
                @include('layouts.navbar')

                <div class="dashboard-content">
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Bobot Kriteria AHP</h1>
                            <p class="page-subtitle">Penentuan tingkat kepentingan antar kriteria menggunakan Analytical Hierarchy Process (batas konsistensi CR &le; 0,10).</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i data-lucide="check-circle" class="mr-2" aria-hidden="true"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i data-lucide="alert-circle" class="mr-2" aria-hidden="true"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <!-- Tabs Nav -->
                    <ul class="nav nav-tabs mb-4" id="ahpTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="form-tab" data-toggle="tab" href="#form-ahp"
                                role="tab" aria-controls="form-ahp" aria-selected="true">
                                <i data-lucide="sliders" class="mr-2" style="width: 16px;" aria-hidden="true"></i>Form Perbandingan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="hasil-tab" data-toggle="tab" href="#hasil-ahp"
                                role="tab" aria-controls="hasil-ahp" aria-selected="false">
                                <i data-lucide="bar-chart-3" class="mr-2" style="width: 16px;" aria-hidden="true"></i>Matriks Perbandingan
                            </a>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content" id="ahpTabContent">

                        <!-- Tab 1: Form Perbandingan -->
                        <div class="tab-pane fade show active" id="form-ahp" role="tabpanel" aria-labelledby="form-tab">

                            <form id="ahp-form" action="{{ route('admin.bobot.calculate') }}" method="POST">
                                @csrf

                                <div class="ahp-guide-banner">
                                    <div class="ahp-guide-banner__content">
                                        <div class="ahp-guide-icon" aria-hidden="true">
                                            <i data-lucide="help-circle"></i>
                                        </div>
                                        <div>
                                            <div class="ahp-guide-banner__title">Panduan Pengisian Perbandingan Kriteria</div>
                                            <p class="ahp-guide-banner__desc">
                                                Pilih angka ke arah kriteria yang <strong>lebih penting</strong>. Semakin besar angkanya, semakin dominan kepentingannya. Pilih angka <strong>1</strong> (tengah) jika keduanya sama penting.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="ahp-guide-banner__legend" aria-label="Keterangan warna pilihan">
                                        <span class="ahp-legend-chip">
                                            <span class="ahp-legend-chip__dot ahp-legend-chip__dot--left" aria-hidden="true"></span>
                                            Kriteria kiri dominan
                                        </span>
                                        <span class="ahp-legend-chip">
                                            <span class="ahp-legend-chip__dot ahp-legend-chip__dot--center" aria-hidden="true"></span>
                                            Sama penting
                                        </span>
                                        <span class="ahp-legend-chip">
                                            <span class="ahp-legend-chip__dot ahp-legend-chip__dot--right" aria-hidden="true"></span>
                                            Kriteria kanan dominan
                                        </span>
                                    </div>
                                </div>

                                @php
                                    $groupedPairs = [];
                                    foreach ($pairs as $pair) {
                                        $groupedPairs[$pair['k1']->nama_kriteria][] = $pair;
                                    }
                                @endphp

                                <div class="row align-items-start">
                                    <!-- Accordion Kiri -->
                                    <div class="col-lg-8">
                                        <div class="accordion mb-4" id="ahpAccordion">
                                            @foreach($groupedPairs as $k1Name => $group)
                                                @php
                                                    $slug = Str::slug($k1Name);
                                                @endphp
                                                <div class="card ahp-accordion-card">
                                                    <div class="card-header" id="heading-{{ $slug }}">
                                                        <h2 class="mb-0">
                                                            <button
                                                                class="btn btn-link ahp-accordion-trigger"
                                                                type="button" data-toggle="collapse"
                                                                data-target="#collapse-{{ $slug }}"
                                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                                aria-controls="collapse-{{ $slug }}">
                                                                <span class="ahp-accordion-trigger__label">
                                                                    <i data-lucide="target" class="text-primary" style="width: 18px;" aria-hidden="true"></i>
                                                                    <span>Perbandingan Kriteria:</span>
                                                                    <span class="text-primary">{{ $k1Name }}</span>
                                                                </span>
                                                                <span class="ahp-accordion-trigger__meta">
                                                                    <span class="badge badge-secondary">{{ count($group) }} pasang</span>
                                                                    <i data-lucide="chevron-down" class="ahp-accordion-trigger__chevron" aria-hidden="true"></i>
                                                                </span>
                                                            </button>
                                                        </h2>
                                                    </div>

                                                    <div id="collapse-{{ $slug }}"
                                                        class="collapse {{ $loop->first ? 'show' : '' }}"
                                                        aria-labelledby="heading-{{ $slug }}"
                                                        data-parent="#ahpAccordion">
                                                        <div class="card-body">
                                                            <div class="ahp-pair-list">
                                                                @foreach($group as $pair)
                                                                    <div class="ahp-pair-card">
                                                                        <div class="ahp-pair-card__mobile-header">
                                                                            <span class="ahp-pair-card__side ahp-pair-card__side--left">{{ $pair['k1']->nama_kriteria }}</span>
                                                                            <span class="ahp-pair-vs">vs</span>
                                                                            <span class="ahp-pair-card__side ahp-pair-card__side--right">{{ $pair['k2']->nama_kriteria }}</span>
                                                                        </div>

                                                                        <span class="ahp-pair-card__side ahp-pair-card__side--left">{{ $pair['k1']->nama_kriteria }}</span>

                                                                        <div class="ahp-radio-group" role="radiogroup" aria-label="Perbandingan {{ $pair['k1']->nama_kriteria }} dengan {{ $pair['k2']->nama_kriteria }}">
                                                                            <!-- K1 lebih dominan -->
                                                                            <label title="{{ $pair['k1']->nama_kriteria }} Mutlak lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="9" {{ $pair['value'] == '9' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-left">9</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k1']->nama_kriteria }} Sangat penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="7" {{ $pair['value'] == '7' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-left">7</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k1']->nama_kriteria }} Lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="5" {{ $pair['value'] == '5' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-left">5</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k1']->nama_kriteria }} Sedikit lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="3" {{ $pair['value'] == '3' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-left">3</span>
                                                                            </label>

                                                                            <!-- Sama Penting -->
                                                                            <label title="Kedua kriteria sama penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="1" {{ $pair['value'] == '1' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-center">1</span>
                                                                            </label>

                                                                            <!-- K2 lebih dominan -->
                                                                            <label title="{{ $pair['k2']->nama_kriteria }} Sedikit lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="1/3" {{ $pair['value'] == '1/3' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-right">3</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k2']->nama_kriteria }} Lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="1/5" {{ $pair['value'] == '1/5' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-right">5</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k2']->nama_kriteria }} Sangat penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="1/7" {{ $pair['value'] == '1/7' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-right">7</span>
                                                                            </label>
                                                                            <label title="{{ $pair['k2']->nama_kriteria }} Mutlak lebih penting">
                                                                                <input type="radio" class="sr-only"
                                                                                    name="pair[{{ $pair['k1']->id_kriteria }}][{{ $pair['k2']->id_kriteria }}]"
                                                                                    value="1/9" {{ $pair['value'] == '1/9' ? 'checked' : '' }}>
                                                                                <span class="ahp-radio-btn ahp-btn-right">9</span>
                                                                            </label>
                                                                        </div>

                                                                        <span class="ahp-pair-card__side ahp-pair-card__side--right">{{ $pair['k2']->nama_kriteria }}</span>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Rail Kanan Tunggal (Live Bobot + Tombol Simpan + Keterangan Skala) -->
                                    <div class="col-lg-4">
                                        <div class="ahp-right-rail">
                                            <!-- Live Result Card -->
                                            <div class="card ahp-live-card">
                                                <div class="ahp-live-card__header">
                                                    <h2 class="ahp-live-card__title">
                                                        <i data-lucide="activity" class="text-primary" style="width: 18px;" aria-hidden="true"></i>
                                                        <span>Live Bobot AHP</span>
                                                    </h2>
                                                    <span id="live-status-badge" class="status-badge status-badge--success">Konsisten</span>
                                                </div>
                                                <div class="ahp-live-card__body">
                                                    <div class="ahp-cr-summary">
                                                        <span class="ahp-cr-summary__label">Consistency Ratio (CR)</span>
                                                        <div id="live-cr" class="ahp-cr-summary__value text-success">0.0000</div>
                                                        <span id="live-cr-msg" class="ahp-cr-summary__msg text-success">CR &le; 0,10 (Konsisten)</span>
                                                    </div>

                                                    <div class="ahp-weights-title">Bobot Prioritas Kriteria</div>
                                                    <div id="live-bobot-list" class="ahp-weights-list">
                                                        @foreach($kriterias as $k)
                                                            <div class="ahp-weight-row">
                                                                <span class="ahp-weight-row__name">{{ $k->nama_kriteria }}</span>
                                                                <strong class="ahp-weight-row__value" id="live-bobot-{{ $k->id_kriteria }}">0.00%</strong>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <button type="submit" id="btn-simpan-ahp"
                                                        class="btn-institutional btn-institutional--primary w-100"
                                                        style="min-height: 46px;">
                                                        <span id="btn-content-simpan" class="d-inline-flex align-items-center" style="gap: 8px;">
                                                            <i data-lucide="save" aria-hidden="true"></i>
                                                            <span>Simpan Bobot AHP</span>
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Keterangan Skala Saaty -->
                                            <div class="card ahp-live-card">
                                                <div class="ahp-live-card__header">
                                                    <h2 class="ahp-live-card__title">
                                                        <i data-lucide="help-circle" class="text-primary" style="width: 18px;" aria-hidden="true"></i>
                                                        <span>Keterangan Skala</span>
                                                    </h2>
                                                </div>
                                                <div class="card-body p-0">
                                                    <table class="table table-compact table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center" style="width: 22%;">Skala</th>
                                                                <th>Keterangan AHP</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-center align-middle"><span class="ahp-scale-num">1</span></td>
                                                                <td class="align-middle">
                                                                    <strong>Sama penting</strong><br>
                                                                    <span class="text-muted small">Kedua kriteria sama tingkat kepentingannya.</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center align-middle"><span class="ahp-scale-num">3</span></td>
                                                                <td class="align-middle">
                                                                    <strong>Sedikit lebih penting</strong><br>
                                                                    <span class="text-muted small">Satu kriteria sedikit menyokong kriteria lainnya.</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center align-middle"><span class="ahp-scale-num">5</span></td>
                                                                <td class="align-middle">
                                                                    <strong>Lebih penting</strong><br>
                                                                    <span class="text-muted small">Kepentingan satu kriteria cukup kuat di atas yang lain.</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center align-middle"><span class="ahp-scale-num">7</span></td>
                                                                <td class="align-middle">
                                                                    <strong>Sangat penting</strong><br>
                                                                    <span class="text-muted small">Satu kriteria sangat mendominasi kriteria lainnya.</span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-center align-middle"><span class="ahp-scale-num">9</span></td>
                                                                <td class="align-middle">
                                                                    <strong>Mutlak penting</strong><br>
                                                                    <span class="text-muted small">Satu kriteria secara mutlak melebihi kriteria lainnya.</span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Tab 2: Hasil AHP -->
                        <div class="tab-pane fade" id="hasil-ahp" role="tabpanel" aria-labelledby="hasil-tab">
                            @if(!$hasilAhp)
                                <div class="alert alert-info text-center">
                                    <i data-lucide="info" class="mr-2" aria-hidden="true"></i>Belum ada data perhitungan. Silakan isi form
                                    perbandingan dan klik <strong>Simpan Bobot AHP</strong>.
                                </div>
                            @else
                                <!-- Matriks Perbandingan -->
                                <div class="card mb-4 overflow-hidden">
                                    <div class="card-header d-flex align-items-center" style="gap: 12px;">
                                        <div class="ahp-section-icon ahp-section-icon--primary" aria-hidden="true">
                                            <i data-lucide="grid" style="width: 20px; height: 20px;"></i>
                                        </div>
                                        <div>
                                            <h2 class="h6 m-0 font-weight-bold text-dark">Matriks Perbandingan Berpasangan</h2>
                                            <small class="text-muted">Nilai rasio kepentingan antar kriteria hasil pengisian form.</small>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-compact table-hover text-center align-middle mb-0 ahp-matrix-table">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left">Kriteria</th>
                                                        @foreach($kriterias as $k2)
                                                            <th>{{ $k2->nama_kriteria }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($kriterias as $k1)
                                                        <tr>
                                                            <td class="ahp-matrix-row-head">{{ $k1->nama_kriteria }}</td>
                                                            @foreach($kriterias as $k2)
                                                                @php
                                                                    $val = $hasilAhp['matrix'][$k1->id_kriteria][$k2->id_kriteria];
                                                                    $isDiagonal = $k1->id_kriteria == $k2->id_kriteria;
                                                                @endphp
                                                                <td class="{{ $isDiagonal ? 'ahp-matrix-diagonal' : '' }}">
                                                                    {{ number_format($val, 4) }}
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="text-left border-right text-dark">Jumlah Kolom</td>
                                                        @foreach($kriterias as $k2)
                                                            <td class="text-primary">
                                                                {{ number_format($hasilAhp['colSum'][$k2->id_kriteria], 4) }}
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Normalisasi & Bobot -->
                                <div class="card mb-4 overflow-hidden">
                                    <div class="card-header d-flex align-items-center" style="gap: 12px;">
                                        <div class="ahp-section-icon ahp-section-icon--success" aria-hidden="true">
                                            <i data-lucide="percent" style="width: 20px; height: 20px;"></i>
                                        </div>
                                        <div>
                                            <h2 class="h6 m-0 font-weight-bold text-dark">Matriks Normalisasi &amp; Bobot Prioritas</h2>
                                            <small class="text-muted">Normalisasi kolom dan rata-rata bobot prioritas tiap kriteria.</small>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-compact table-hover text-center align-middle mb-0 ahp-matrix-table">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left">Kriteria</th>
                                                        @foreach($kriterias as $k2)
                                                            <th>{{ $k2->nama_kriteria }}</th>
                                                        @endforeach
                                                        <th class="ahp-matrix-weight-head">Bobot (%)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($kriterias as $k1)
                                                        <tr>
                                                            <td class="ahp-matrix-row-head">{{ $k1->nama_kriteria }}</td>
                                                            @foreach($kriterias as $k2)
                                                                <td class="text-muted">
                                                                    {{ number_format($hasilAhp['normalized'][$k1->id_kriteria][$k2->id_kriteria], 4) }}
                                                                </td>
                                                            @endforeach
                                                            <td class="ahp-matrix-weight-cell">
                                                                {{ number_format($hasilAhp['bobot'][$k1->id_kriteria] * 100, 2) }}%
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rasio Konsistensi -->
                                <div class="row mb-4">
                                    <div class="col-lg-6 mb-4 mb-lg-0">
                                        <div class="card overflow-hidden h-100">
                                            <div class="card-header d-flex align-items-center" style="gap: 12px;">
                                                <div class="ahp-section-icon ahp-section-icon--info" aria-hidden="true">
                                                    <i data-lucide="activity" style="width: 20px; height: 20px;"></i>
                                                </div>
                                                <h2 class="h6 m-0 font-weight-bold text-dark">Parameter Konsistensi</h2>
                                            </div>
                                            <div class="card-body p-4">
                                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                                    <div class="text-muted d-flex align-items-center">
                                                        <i data-lucide="hash" class="mr-2" style="width: 16px;" aria-hidden="true"></i> Lambda Max (&lambda; max)
                                                    </div>
                                                    <div class="font-weight-bold text-dark h5 mb-0" style="font-variant-numeric: tabular-nums;">
                                                        {{ number_format($hasilAhp['sesi']->lambda_max, 4) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                                    <div class="text-muted d-flex align-items-center">
                                                        <i data-lucide="bar-chart-3" class="mr-2" style="width: 16px;" aria-hidden="true"></i> Consistency Index (CI)
                                                    </div>
                                                    <div class="font-weight-bold text-dark h5 mb-0" style="font-variant-numeric: tabular-nums;">
                                                        {{ number_format($hasilAhp['sesi']->ci, 4) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="text-muted d-flex align-items-center">
                                                        <i data-lucide="check-square" class="mr-2" style="width: 16px;" aria-hidden="true"></i> Consistency Ratio (CR)
                                                    </div>
                                                    <div class="font-weight-bold {{ $hasilAhp['sesi']->cr > 0.1 ? 'text-danger' : 'text-success' }} h4 mb-0" style="font-variant-numeric: tabular-nums;">
                                                        {{ number_format($hasilAhp['sesi']->cr, 4) }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ahp-consistency-banner {{ $hasilAhp['sesi']->cr > 0.1 ? 'ahp-consistency-banner--invalid' : 'ahp-consistency-banner--valid' }}">
                                                @if($hasilAhp['sesi']->cr > 0.1)
                                                    <i data-lucide="alert-triangle" aria-hidden="true"></i>
                                                    <span>Tidak Konsisten (CR &gt; 0,10)</span>
                                                @else
                                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                                    <span>Konsisten (CR &le; 0,10) dan Valid</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="card overflow-hidden h-100">
                                            <div class="card-body p-4 d-flex flex-column justify-content-center">
                                                <h2 class="h6 font-weight-bold text-dark mb-3 d-flex align-items-center">
                                                    <i data-lucide="info" class="mr-2 text-primary" style="width: 18px;" aria-hidden="true"></i>Penjelasan Hasil
                                                </h2>
                                                <p class="text-muted mb-3" style="line-height: 1.6; font-size: var(--font-size-sm);">
                                                    Bobot prioritas yang dihasilkan digunakan sebagai
                                                    <strong>pengali</strong> pada nilai kriteria masing-masing alternatif produk
                                                    untuk menentukan skor akhir.
                                                </p>
                                                <div class="text-dark font-weight-bold mb-2" style="font-size: var(--font-size-sm);">Asal Usul Parameter:</div>
                                                <ul class="text-muted pl-3 mb-0" style="line-height: 1.6; font-size: var(--font-size-sm);">
                                                    <li class="mb-2"><strong>Lambda Max (&lambda; max)</strong>: Total jumlahan dari
                                                        perkalian antara <em>Jumlah Kolom</em> dengan <em>Bobot (%)</em>.
                                                        Semakin dekat nilainya dengan jumlah kriteria
                                                        (n={{ count($kriterias) }}), semakin sempurna konsistensinya.</li>
                                                    <li class="mb-2"><strong>CI (Consistency Index)</strong>: Indeks
                                                        penyimpangan pengisian dengan rumus <code>(&lambda; max - n) / (n - 1)</code>.
                                                    </li>
                                                    <li class="mb-2"><strong>RI (Random Index)</strong>: Ketetapan indeks acak
                                                        standar Saaty. Untuk n={{ count($kriterias) }}, nilai RI baku adalah
                                                        <strong>1.45</strong>.</li>
                                                    <li><strong>CR (Consistency Ratio)</strong>: Rasio konsistensi akhir
                                                        dengan rumus <code>CI / RI</code>. Toleransi batas maksimal agar data
                                                        dianggap valid adalah <strong>0,10 (10%)</strong>.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {

            @if(session('error'))
                $('#form-tab').tab('show');
            @endif

            @if(session('success'))
                $('#hasil-tab').tab('show');
            @endif

            // Live AHP
            let rawKriteriaData = @json($kriterias->map(function ($k) {
                return ['id_kriteria' => $k->id_kriteria, 'nama_kriteria' => $k->nama_kriteria];
            })->values());
            const kriteriaData = Array.isArray(rawKriteriaData) ? rawKriteriaData : Object.values(rawKriteriaData);

            const riArray = [0, 0, 0, 0.58, 0.9, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49, 1.51, 1.48, 1.56, 1.57];

            function liveAHP() {
                try {
                    const n = kriteriaData.length;
                    if (!n || n === 0) return;

                    let matrix = {};

                    kriteriaData.forEach(k1 => {
                        matrix[k1.id_kriteria] = {};
                        kriteriaData.forEach(k2 => {
                            matrix[k1.id_kriteria][k2.id_kriteria] = k1.id_kriteria === k2.id_kriteria ? 1.0 : 0;
                        });
                    });

                    $('#ahp-form input[type="radio"]:checked').each(function () {
                        const name = $(this).attr('name');
                        if (!name) return;

                        const matches = name.match(/pair\[(\d+)\]\[(\d+)\]/);
                        if (matches) {
                            const k1 = parseInt(matches[1]);
                            const k2 = parseInt(matches[2]);
                            const valStr = $(this).val();
                            let val = 1.0;
                            if (valStr && valStr.includes('/')) {
                                const parts = valStr.split('/');
                                val = parseFloat(parts[0]) / parseFloat(parts[1]);
                            } else if (valStr) {
                                val = parseFloat(valStr);
                            }

                            if (!isNaN(val)) {
                                if (matrix[k1] && typeof matrix[k1][k2] !== 'undefined') {
                                    matrix[k1][k2] = val;
                                }
                                if (matrix[k2] && typeof matrix[k2][k1] !== 'undefined') {
                                    matrix[k2][k1] = 1.0 / val;
                                }
                            }
                        }
                    });

                    let colSums = {};
                    kriteriaData.forEach(k2 => {
                        let sum = 0;
                        kriteriaData.forEach(k1 => {
                            sum += matrix[k1.id_kriteria][k2.id_kriteria] || 0;
                        });
                        colSums[k2.id_kriteria] = sum;
                    });

                    let weights = {};
                    kriteriaData.forEach(k1 => {
                        let rowSum = 0;
                        kriteriaData.forEach(k2 => {
                            let cSum = colSums[k2.id_kriteria] > 0 ? colSums[k2.id_kriteria] : 1;
                            rowSum += (matrix[k1.id_kriteria][k2.id_kriteria] || 0) / cSum;
                        });
                        weights[k1.id_kriteria] = rowSum / n;
                    });

                    let lambdaMax = 0;
                    kriteriaData.forEach(k1 => {
                        let cSum = colSums[k1.id_kriteria] > 0 ? colSums[k1.id_kriteria] : 1;
                        let w = weights[k1.id_kriteria] || 0;
                        lambdaMax += cSum * w;
                    });

                    const ci = (lambdaMax - n) / (n - 1);
                    const ri = riArray[n] || 1.45;
                    const cr = ri === 0 ? 0 : ci / ri;

                    if (isNaN(cr)) {
                        $('#live-cr').text('NaN').removeClass('text-success').addClass('text-danger');
                        return;
                    }

                    $('#live-cr').text(Math.abs(cr).toFixed(4));

                    if (cr <= 0.1 && cr >= 0) {
                        $('#live-cr').removeClass('text-danger').addClass('text-success');
                        $('#live-status-badge').removeClass('status-badge--danger').addClass('status-badge--success').text('Konsisten');
                        $('#live-cr-msg').removeClass('text-danger').addClass('text-success').text('CR ≤ 0,10 (Konsisten)');
                        $('#btn-simpan-ahp')
                            .prop('disabled', false)
                            .removeClass('btn-institutional--danger btn-danger')
                            .addClass('btn-institutional--primary');
                        $('#btn-content-simpan').html('<i data-lucide="save" aria-hidden="true"></i><span>Simpan Bobot AHP</span>');
                    } else {
                        $('#live-cr').removeClass('text-success').addClass('text-danger');
                        $('#live-status-badge').removeClass('status-badge--success').addClass('status-badge--danger').text('Tidak Konsisten');
                        $('#live-cr-msg').removeClass('text-success').addClass('text-danger').text('CR > 0,10 (Tidak Konsisten)');
                        $('#btn-simpan-ahp')
                            .prop('disabled', true)
                            .removeClass('btn-institutional--primary btn-primary')
                            .addClass('btn-institutional--danger');
                        $('#btn-content-simpan').html('<i data-lucide="alert-circle" aria-hidden="true"></i><span>CR Tidak Konsisten</span>');
                    }

                    if (window.lucide && window.lucide.icons) {
                        window.lucide.createIcons({ icons: window.lucide.icons });
                    }

                    kriteriaData.forEach(k => {
                        let wPct = ((weights[k.id_kriteria] || 0) * 100).toFixed(2);
                        $('#live-bobot-' + k.id_kriteria).text(wPct + '%');
                    });
                } catch (e) {
                    $('#live-cr').text('ERR').removeClass('text-success').addClass('text-danger');
                    $('#live-cr-msg').text(e.message).removeClass('text-success').addClass('text-danger');
                    console.error("AHP Live Error: ", e);
                }
            }

            $('#ahp-form input[type="radio"]').on('change', liveAHP);
            liveAHP();

            // AJAX Form Submission (scoped to #ahp-form so modal forms remain unaffected)
            $('#ahp-form').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                const btn = $('#btn-simpan-ahp');
                const btnContent = $('#btn-content-simpan');
                const originalHtml = btnContent.html();

                btn.prop('disabled', true);
                btnContent.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Menyimpan...</span>');

                $('.dynamic-alert').remove();

                $.ajax({
                    url: form.attr('action'),
                    method: form.attr('method'),
                    data: form.serialize(),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function (response) {
                        btn.prop('disabled', false);
                        btnContent.html(originalHtml);

                        const alertClass = response.status === 'success' ? 'alert-success' : 'alert-danger';
                        const icon = response.status === 'success' ? 'check-circle' : 'alert-circle';

                        const alertHtml = `
                            <div class="alert ${alertClass} alert-dismissible fade show dynamic-alert" role="alert">
                                <i data-lucide="${icon}" class="mr-2" aria-hidden="true"></i>${response.message}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;

                        form.prepend(alertHtml);

                        if (window.lucide && window.lucide.icons) {
                            window.lucide.createIcons({ icons: window.lucide.icons });
                        }

                        $('html, body').animate({
                            scrollTop: form.offset().top - 100
                        }, 400);
                    },
                    error: function () {
                        btn.prop('disabled', false);
                        btnContent.html(originalHtml);

                        const alertHtml = `
                            <div class="alert alert-danger alert-dismissible fade show dynamic-alert" role="alert">
                                <i data-lucide="x-circle" class="mr-2" aria-hidden="true"></i>Terjadi kesalahan saat menghubungi server.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        `;
                        form.prepend(alertHtml);

                        if (window.lucide && window.lucide.icons) {
                            window.lucide.createIcons({ icons: window.lucide.icons });
                        }
                    }
                });
            });
        });
    </script>
@endpush
