@extends('base.app')

@section('title', 'Daftar Produk - ' . $periode->nama_periode)

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('kurator.penilaian.index') }}" style="color: inherit; text-decoration: none;">Tugas Kurasi</a>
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
                    <div class="page-header-bar">
                        <div>
                            <h1 class="page-title">Daftar Produk: {{ $periode->nama_periode }}</h1>
                            <p class="page-subtitle">Antrean produk peserta pada periode ini beserta status kelayakan legalitas dan progres penilaian.</p>
                        </div>
                        <div class="page-actions">
                            @if($periode->status_kurasi == 'berlangsung' || $periode->status_kurasi == 'belum')
                                @php
                                    $hasEligible = $produkList->where('status_lolos_legalitas', true)->count() > 0;
                                @endphp
                                @if($hasEligible)
                                    <a href="{{ route('kurator.penilaian.workspace', $periode->id_periode_kurasi) }}" class="btn-institutional btn-institutional--primary">
                                        @if($periode->status_kurasi == 'berlangsung')
                                            <i data-lucide="play" aria-hidden="true"></i>
                                            <span>Lanjutkan Penilaian</span>
                                        @else
                                            <i data-lucide="play-circle" aria-hidden="true"></i>
                                            <span>Mulai Penilaian</span>
                                        @endif
                                    </a>
                                @else
                                    <button type="button" class="btn-institutional btn-institutional--secondary" disabled>
                                        <i data-lucide="slash" aria-hidden="true"></i>
                                        <span>Tidak Ada Produk Eligible</span>
                                    </button>
                                @endif
                            @elseif($periode->status_kurasi == 'selesai')
                                <span class="status-badge status-badge--success">
                                    <i data-lucide="check-circle" aria-hidden="true"></i>
                                    <span>Periode Telah Selesai</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card overflow-hidden mb-4">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 64px;">No</th>
                                            <th>Produk &amp; Brand</th>
                                            <th>Pemilik</th>
                                            <th>Syarat Wajib (Legalitas)</th>
                                            <th>Status Penilaian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($produkList as $index => $item)
                                            @php
                                                $isEligible = $item->status_lolos_legalitas;
                                            @endphp
                                            <tr class="{{ !$isEligible ? 'table-row-muted' : '' }}">
                                                <td class="text-muted small tabular-nums">{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="table-img-wrapper mr-3">
                                                            @if($item->alternatif->foto_produk)
                                                                <img src="{{ $item->alternatif->foto_url }}" alt="{{ $item->alternatif->nama_produk }}">
                                                            @else
                                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                    <i data-lucide="package" style="width: 20px;" aria-hidden="true"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark">{{ $item->alternatif->nama_produk }}</div>
                                                            <small class="text-primary font-weight-500">{{ $item->alternatif->nama_brand_umkm }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-muted">{{ $item->alternatif->nama_pemilik ?? '-' }}</td>
                                                <td>
                                                    @if($isEligible)
                                                        <span class="status-badge status-badge--success">
                                                            <i data-lucide="check-circle" aria-hidden="true"></i>
                                                            <span>Lolos</span>
                                                        </span>
                                                    @else
                                                        <span class="status-badge status-badge--danger">
                                                            <i data-lucide="x-circle" aria-hidden="true"></i>
                                                            <span>Tidak Lolos</span>
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(!$isEligible)
                                                        <span class="text-muted small">-</span>
                                                    @elseif($item->is_dinilai)
                                                        <span class="status-badge status-badge--info">
                                                            <i data-lucide="check-circle-2" aria-hidden="true"></i>
                                                            <span>Sudah Dinilai</span>
                                                        </span>
                                                    @else
                                                        <span class="status-badge status-badge--warning">
                                                            <i data-lucide="clock" aria-hidden="true"></i>
                                                            <span>Belum Dinilai</span>
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i data-lucide="package" class="mb-2" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                                        <p class="mb-0">Belum ada data produk di periode ini.</p>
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
            </main>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "search": "Cari produk:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "emptyTable": "Belum ada data produk di periode ini.",
                "paginate": {
                    "previous": "<i data-lucide='chevron-left'></i>",
                    "next": "<i data-lucide='chevron-right'></i>"
                }
            },
            pageLength: 25,
            ordering: false,
            "drawCallback": function() {
                if (window.lucide) {
                    lucide.createIcons({ icons: lucide.icons });
                }
            }
        });
    });
</script>
@endpush
