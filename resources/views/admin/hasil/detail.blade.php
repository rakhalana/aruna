@extends('base.app')

@section('title', $periode->nama_periode)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('hasil.index') }}" style="color: inherit; text-decoration: none;">Hasil Kurasi</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">{{ $periode->nama_periode }}</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row no-gutters">
        @include('layouts.sidebar')

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
            @include('layouts.navbar')

            <div class="dashboard-content">
                @php
                    $pendingValidationCount = collect($results)
                        ->where('status_rekomendasi', 'layak_retail_bersyarat')
                        ->where('is_validated', false)
                        ->count();
                @endphp

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i data-lucide="check-circle" class="mr-2" style="vertical-align: middle;"></i> <span style="vertical-align: middle;">{{ session('success') }}</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <i data-lucide="alert-circle" class="mr-2" style="vertical-align: middle;"></i> <span style="vertical-align: middle;">{{ session('error') }}</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if($pendingValidationCount > 0)
                    <div class="alert alert-warning border-0 shadow-sm mb-4" role="alert">
                        <i data-lucide="alert-triangle" class="mr-2" style="vertical-align: middle; width: 18px; height: 18px;"></i> 
                        <span style="vertical-align: middle;"><strong>Perhatian:</strong> Terdapat <strong>{{ $pendingValidationCount }} produk</strong> dengan status rekomendasi Layak Retail Bersyarat yang belum divalidasi oleh kurator. Laporan penilaian tidak dapat dicetak sebelum semua produk tersebut divalidasi.</span>
                    </div>
                @endif

                {{-- Header Section --}}
                <div class="page-header-bar">
                    <div>
                        <h1 class="page-title">Hasil Penilaian: {{ $periode->nama_periode }}</h1>
                        <p class="page-subtitle">Hasil akhir penilaian kesesuaian standar, bobot prioritas kriteria, dan validasi rekomendasi kelayakan.</p>
                    </div>
                    <div class="page-actions">
                        @if($pendingValidationCount > 0)
                            <button type="button" class="btn-institutional btn-institutional--secondary" disabled title="Laporan tidak dapat dicetak sebelum semua produk Layak Retail Bersyarat divalidasi">
                                <i data-lucide="printer" aria-hidden="true"></i>
                                <span>Cetak Laporan Penilaian</span>
                            </button>
                        @else
                            <a href="{{ route('hasil.cetak', $periode->id_periode_kurasi) }}" target="_blank" class="btn-institutional btn-institutional--primary">
                                <i data-lucide="printer" aria-hidden="true"></i>
                                <span>Cetak Laporan Penilaian</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="row">
                    {{-- Leaderboard Table --}}
                    <div class="col-lg-9 mb-4 order-1">
                        <div class="card overflow-hidden">
                            <div class="card-header border-bottom-0 d-flex justify-content-between align-items-center">
                                <h2 class="h6 font-weight-bold text-dark mb-0">Peringkat Produk</h2>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 80px;">Rank</th>
                                                <th>Produk &amp; Brand</th>
                                                <th class="text-center">Skor Akhir</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($results as $index => $res)
                                                <tr class="{{ $index < 3 ? 'bg-rank-' . ($index + 1) : '' }}">
                                                    <td class="text-center">
                                                        @if($index == 0)
                                                            <div class="rank-badge gold"><i data-lucide="trophy" aria-hidden="true"></i></div>
                                                        @elseif($index == 1)
                                                            <div class="rank-badge silver">2</div>
                                                        @elseif($index == 2)
                                                            <div class="rank-badge bronze">3</div>
                                                        @else
                                                            <span class="font-weight-bold text-muted tabular-nums">#{{ $index + 1 }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="table-img-wrapper mr-3">
                                                                @if($res->alternatif->foto_produk)
                                                                    <img src="{{ $res->alternatif->foto_url }}" alt="{{ $res->alternatif->nama_produk }}">
                                                                @else
                                                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                        <i data-lucide="image" style="width: 16px;" aria-hidden="true"></i>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <div class="font-weight-bold text-dark">{{ $res->alternatif->nama_produk }}</div>
                                                                <div class="small" style="color: var(--color-ink-secondary);">{{ $res->alternatif->nama_brand_umkm }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="h6 font-weight-bold text-primary mb-0 tabular-nums">{{ number_format($res->total_score, 3) }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        @if($res->status_layak === 'layak_retail')
                                                            <span class="status-badge status-badge--success">
                                                                <i data-lucide="check-circle" aria-hidden="true"></i>
                                                                <span>Layak Retail</span>
                                                            </span>
                                                            @if($res->is_validated)
                                                                <div class="table-validation-note">
                                                                    <i data-lucide="check-square" aria-hidden="true"></i>
                                                                    <span>Divalidasi Kurator</span>
                                                                </div>
                                                            @endif
                                                        @elseif($res->status_layak === 'layak_retail_bersyarat')
                                                            <span class="status-badge status-badge--warning">
                                                                <i data-lucide="alert-circle" aria-hidden="true"></i>
                                                                <span>Layak Retail Bersyarat</span>
                                                            </span>
                                                            @if($res->is_validated)
                                                                <div class="table-validation-note">
                                                                    <i data-lucide="check-square" aria-hidden="true"></i>
                                                                    <span>Divalidasi Kurator</span>
                                                                </div>
                                                            @endif
                                                        @else
                                                            <span class="status-badge status-badge--danger">
                                                                <i data-lucide="x-circle" aria-hidden="true"></i>
                                                                <span>Belum Layak</span>
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-right">
                                                        <div class="table-actions">
                                                            @if($res->status_rekomendasi === 'layak_retail_bersyarat' && !$res->is_validated)
                                                                <button type="button" class="btn-table-action btn-table-action--success" data-toggle="modal" data-target="#modalValidasi-{{ $res->alternatif->id_alternatif }}">
                                                                    <i data-lucide="check-square" aria-hidden="true"></i>
                                                                    <span>Validasi</span>
                                                                </button>
                                                            @elseif($res->is_validated)
                                                                <form action="{{ route('hasil.cancel_override', ['id_periode' => $periode->id_periode_kurasi, 'id_alternatif' => $res->alternatif->id_alternatif]) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan keputusan validasi produk ini?')">
                                                                    @csrf
                                                                    <button type="submit" class="btn-table-action btn-table-action--danger">
                                                                        <i data-lucide="rotate-ccw" aria-hidden="true"></i>
                                                                        <span>Reset</span>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            <button type="button" class="btn-table-action" data-toggle="collapse" data-target="#detail-{{ $res->alternatif->id_alternatif }}">
                                                                <span>Detail</span>
                                                                <i data-lucide="chevron-down" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                {{-- Detail Breakdown Section --}}
                                                <tr class="detail-row" id="row-detail-{{ $res->alternatif->id_alternatif }}" style="display: none;">
                                                    <td colspan="5" class="p-0 border-0">
                                                        <div class="collapse" id="detail-{{ $res->alternatif->id_alternatif }}">
                                                            <div class="bg-light px-4 py-4 border-bottom">
                                                            <div class="row">
                                                                {{-- CASE 1: GAGAL LEGALITAS (Prioritas Utama) --}}
                                                                @if(!$res->is_lolos_legalitas)
                                                                    <div class="col-12">
                                                                        <div class="evaluation-report p-4 rounded-lg border border-danger bg-danger-light text-center">
                                                                            <i data-lucide="shield-alert" class="text-danger mb-3" style="width: 48px; height: 48px;"></i>
                                                                            <h5 class="font-weight-bold text-dark mb-2">Gagal Verifikasi Legalitas</h5>
                                                                            <p class="text-muted mb-4">Produk ini tidak dapat diproses lebih lanjut dalam penilaian kriteria karena dokumen legalitas belum lengkap.</p>
                                                                            
                                                                            <div class="d-inline-block text-left bg-white p-4 rounded shadow-sm border border-danger" style="max-width: 500px; width: 100%;">
                                                                                <h6 class="small font-weight-bold text-danger mb-3"><i data-lucide="file-warning" class="mr-1" style="width: 14px;"></i> Dokumen yang wajib dilengkapi:</h6>
                                                                                <div class="d-flex flex-wrap mb-3">
                                                                                    @foreach($res->missing_docs as $doc)
                                                                                        <span class="badge badge-danger px-3 py-2 mr-2 mb-2" style="font-size: 0.8rem;">{{ $doc }}</span>
                                                                                    @endforeach
                                                                                </div>
                                                                                <p class="small text-muted mb-0 font-italic"><strong>Rekomendasi:</strong> Demi memenuhi standar regulasi dan keamanan pangan, silakan lengkapi dokumen yang diperlukan. Produk dapat kembali mengajukan produk ini pada periode kurasi mendatang setelah persyaratan dokumen terpenuhi.</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    {{-- CASE 2: LOLOS LEGALITAS, TAMPILKAN BREAKDOWN PM --}}
                                                                    {{-- Evaluasi --}}
                                                                    <div class="col-md-5 mb-3 mb-md-0">
                                                                        <div class="evaluation-report p-3 rounded-lg border {{ count($res->evaluations) > 0 ? 'border-warning bg-warning-light' : 'border-success bg-success-light' }}">
                                                                            <h6 class="font-weight-bold text-dark mb-3 d-flex align-items-center">
                                                                                <i data-lucide="{{ count($res->evaluations) > 0 ? 'alert-triangle' : 'check-circle' }}" class="mr-2 {{ count($res->evaluations) > 0 ? 'text-warning' : 'text-success' }}" aria-hidden="true"></i> 
                                                                                Evaluasi & Saran Perbaikan
                                                                            </h6>
                                                                            
                                                                            @if(count($res->evaluations) > 0)
                                                                                <div class="mb-3">
                                                                                    <p class="small text-muted mb-2">Aspek penilaian yang perlu ditingkatkan:</p>
                                                                                    <div class="eval-list">
                                                                                        @foreach($res->evaluations as $eval)
                                                                                            <div class="d-flex align-items-start mb-2 bg-white p-3 rounded border border-danger">
                                                                                                <i data-lucide="alert-circle" class="text-danger lucide-xs mr-2 mt-1" aria-hidden="true"></i>
                                                                                                <div class="small text-muted">
                                                                                                    Lakukan perbaikan pada kriteria <strong class="text-dark">{{ $eval['kriteria'] }}</strong> dengan memastikan {{ lcfirst($eval['target_desc']) }}
                                                                                                </div>
                                                                                            </div>
                                                                                        @endforeach
                                                                                    </div>
                                                                                </div>
                                                                                
                                                                                @if(!empty($res->pa->catatan_kurator))
                                                                                     <div class="mb-3 p-3 bg-white rounded border border-info">
                                                                                         <div class="small font-weight-bold text-info mb-1"><i data-lucide="message-square" class="lucide-xs mr-1" aria-hidden="true"></i> Catatan Kurator:</div>
                                                                                         <p class="small text-muted mb-0 font-italic">{{ $res->pa->catatan_kurator }}</p>
                                                                                     </div>
                                                                                 @endif

                                                                                 @if($res->is_validated)
                                                                                     <div class="mb-3 p-3 bg-white rounded border">
                                                                                         <div class="small font-weight-bold text-dark mb-1">
                                                                                             <i data-lucide="check-square" class="mr-1" style="width: 14px; height: 14px; vertical-align: middle;" aria-hidden="true"></i> Keputusan Validasi Kurator:
                                                                                             @if($res->status_override === 'layak_retail')
                                                                                                 <span class="badge badge-success ml-1">Layak Retail</span>
                                                                                             @else
                                                                                                 <span class="badge badge-warning ml-1">Layak Retail Bersyarat (Tetap)</span>
                                                                                             @endif
                                                                                         </div>
                                                                                         <p class="small text-muted mb-0 mt-2"><strong>Catatan Komentar:</strong> <em>{{ $res->komentar_override ?? 'Tidak ada catatan komentar validasi.' }}</em></p>
                                                                                     </div>
                                                                                 @endif

                                                                                @if($res->status_layak === 'layak_retail_bersyarat')
                                                                                    <div class="saran-box p-2 bg-white rounded border border-warning">
                                                                                        <div class="small font-weight-bold text-warning mb-1"><i data-lucide="lightbulb" class="lucide-xs mr-1" aria-hidden="true"></i> Rekomendasi:</div>
                                                                                        <p class="small text-muted mb-0 font-italic">Produk ini memiliki potensi besar dan layak dipasarkan secara retail dengan beberapa penyesuaian. Kami menyarankan untuk melakukan peningkatan kualitas/perbaikan pada kriteria di atas agar memenuhi standar retail sepenuhnya.</p>
                                                                                    </div>
                                                                                @else
                                                                                    <div class="saran-box p-2 bg-white rounded border border-danger">
                                                                                        <div class="small font-weight-bold text-danger mb-1"><i data-lucide="alert-circle" class="lucide-xs mr-1" aria-hidden="true"></i> Rekomendasi:</div>
                                                                                        <p class="small text-muted mb-0 font-italic">Produk belum memenuhi kriteria kelayakan retail. Kami menyarankan untuk melakukan perbaikan menyeluruh pada kriteria yang belum mencapai target nilai agar siap untuk mengikuti kurasi periode berikutnya.</p>
                                                                                    </div>
                                                                                @endif
                                                                            @else
                                                                                <div class="text-center py-3">
                                                                                    <i data-lucide="award" class="text-success mb-2" style="width: 32px; height: 32px;"></i>
                                                                                    <p class="small text-dark font-weight-bold mb-1">Performa Sempurna!</p>
                                                                                    <p class="small text-muted mb-0">Produk ini telah memenuhi seluruh kriteria target nilai yang ditetapkan.</p>
                                                                                </div>
                                                                                
                                                                                @if(!empty($res->pa->catatan_kurator))
                                                                                    <div class="mt-3 p-3 bg-white rounded border border-info text-left">
                                                                                        <div class="small font-weight-bold text-info mb-1"><i data-lucide="message-square" class="lucide-xs mr-1" aria-hidden="true"></i> Catatan Kurator:</div>
                                                                                        <p class="small text-muted mb-0 font-italic">{{ $res->pa->catatan_kurator }}</p>
                                                                                    </div>
                                                                                @endif
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    {{-- Breakdown Perhitungan --}}
                                                                    <div class="col-md-7">
                                                                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap: 8px;">
                                                                            <h6 class="font-weight-bold text-dark mb-0">Rincian Skor Penilaian</h6>
                                                                            <span class="text-muted small"><i data-lucide="info" class="mr-1" style="width: 14px;" aria-hidden="true"></i> Skor = Nilai Selisih &times; Bobot Prioritas</span>
                                                                        </div>
                                                                        <div class="table-responsive rounded border bg-white">
                                                                            <table class="table table-compact table-borderless small mb-0 tabular-nums">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th>Kriteria</th>
                                                                                        <th class="text-center">Aktual</th>
                                                                                        <th class="text-center">Target</th>
                                                                                        <th class="text-center" style="width: 80px;">Selisih</th>
                                                                                        <th class="text-center">Nilai Selisih</th>
                                                                                        <th class="text-right">Kontribusi</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @foreach($kriterias as $k)
                                                                                        @php $b = $res->breakdown[$k->id_kriteria]; @endphp
                                                                                        <tr class="border-bottom-faint">
                                                                                            <td class="font-weight-500">{{ $k->nama_kriteria }}</td>
                                                                                            <td class="text-center font-weight-bold {{ $b['gap'] < 0 ? 'text-danger' : 'text-dark' }}">
                                                                                                {{ $b['aktual'] }}
                                                                                            </td>
                                                                                            <td class="text-center text-muted">{{ $b['target'] }}</td>
                                                                                            <td class="text-center">
                                                                                                <span class="gap-indicator {{ $b['gap'] < 0 ? 'neg' : ($b['gap'] > 0 ? 'pos' : 'zero') }}">
                                                                                                    {{ $b['gap'] > 0 ? '+' . $b['gap'] : $b['gap'] }}
                                                                                                </span>
                                                                                            </td>
                                                                                            <td class="text-center text-muted">{{ $b['bobot_gap'] }}</td>
                                                                                            <td class="text-right font-weight-bold text-dark">{{ number_format($b['skor'], 3) }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    <tr class="bg-primary-light">
                                                                                        <td colspan="5" class="text-right font-weight-bold">Total Skor Akhir:</td>
                                                                                        <td class="text-right font-weight-bold text-primary" style="font-size: 1rem;">{{ number_format($res->total_score, 3) }}</td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-5 text-muted">
                                                        <div class="d-flex flex-column align-items-center">
                                                            <i data-lucide="bar-chart-3" class="mb-2" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                                            <p class="mb-0">Belum ada hasil pemeringkatan produk.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Info Periode & Bobot AHP (Secondary Sidebar) --}}
                    <div class="col-lg-3 mb-4 order-2">
                        <div class="card mb-4">
                            <div class="card-header border-bottom-0">
                                <h2 class="h6 font-weight-bold text-dark mb-0">Info Periode</h2>
                            </div>
                            <div class="card-body pt-0">
                                <div class="d-flex justify-content-between mb-2" style="gap: 8px;">
                                    <span class="text-muted small">Kurator:</span>
                                    <span class="font-weight-bold small text-dark text-right">{{ $periode->kurator->name ?? 'Belum ditentukan' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2" style="gap: 8px;">
                                    <span class="text-muted small">Waktu Pelaksanaan:</span>
                                    <span class="font-weight-bold small text-dark text-right">{{ \Carbon\Carbon::parse($periode->tanggal_kurasi)->translatedFormat('d F Y') }}</span>
                                </div>
                                <div class="d-flex justify-content-between" style="gap: 8px;">
                                    <span class="text-muted small">Total Produk:</span>
                                    <span class="font-weight-bold small text-dark tabular-nums">{{ count($results) }} Produk</span>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header border-bottom-0">
                                <h2 class="h6 font-weight-bold text-dark mb-0">Bobot Kriteria</h2>
                            </div>
                            <div class="card-body pt-0">
                                <p class="text-muted small mb-3">Bobot prioritas yang digunakan pada periode ini.</p>
                                @foreach($periode->ahpSesi->bobot as $bobot)
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between mb-1" style="gap: 8px;">
                                            <span class="small text-dark font-weight-500">{{ $bobot->kriteria->nama_kriteria }}</span>
                                            <span class="small font-weight-bold text-primary tabular-nums">{{ number_format($bobot->bobot_prioritas * 100, 2) }}%</span>
                                        </div>
                                        <div class="progress" style="height: 6px; border-radius: 999px; background-color: var(--color-surface-subtle);">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $bobot->bobot_prioritas * 100 }}%; border-radius: 999px;"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Legenda Status --}}
                        <div class="card mt-4">
                            <div class="card-header border-bottom-0">
                                <h2 class="h6 font-weight-bold text-dark mb-0">Keterangan Status</h2>
                            </div>
                            <div class="card-body pt-0">
                                <div class="mb-3">
                                    <span class="badge badge-success mb-1">Layak Retail</span>
                                    <p class="small text-muted mb-0">Produk direkomendasikan sebagai siap masuk retail.</p>
                                </div>
                                <div class="mb-3">
                                    <span class="badge badge-warning mb-1">Layak Retail Bersyarat</span>
                                    <ul class="pl-3 mb-0 small text-muted">
                                        <li>UMKM melakukan perbaikan produk pada kriteria tersebut.</li>
                                        <li>Kurator melakukan verifikasi perbaikan secara terbatas.</li>
                                    </ul>
                                </div>
                                <div>
                                    <span class="badge badge-danger mb-1">Belum Layak</span>
                                    <ul class="pl-3 mb-0 small text-muted">
                                        <li>UMKM melakukan perbaikan menyeluruh.</li>
                                        <li>Produk mengikuti kurasi ulang penuh.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

{{-- Modals Stack --}}
@foreach($results as $res)
    @if($res->status_rekomendasi === 'layak_retail_bersyarat' && !$res->is_validated)
        @include('modal.hasil.validasi', ['res' => $res, 'periode' => $periode])
    @endif
@endforeach
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Sync collapse row display with inner collapse div
        $('.collapse').on('show.bs.collapse', function () {
            $(this).closest('tr.detail-row').show();
        });
        $('.collapse').on('hidden.bs.collapse', function () {
            $(this).closest('tr.detail-row').hide();
        });

        // Handle icon rotation on collapse
        $('[data-toggle="collapse"]').on('click', function() {
            $(this).find('.lucide, svg, i').toggleClass('rotate-180');
        });
    });
</script>
@endpush
