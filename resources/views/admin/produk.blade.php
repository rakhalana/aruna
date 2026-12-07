@extends('base.app')

@section('title', 'Manajemen Produk UMKM')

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
                            <h1 class="page-title">Manajemen Produk UMKM</h1>
                            <p class="page-subtitle">Kelola data produk UMKM, identitas merek, dan pemeriksaan kelengkapan dokumen legalitas sebelum masuk periode kurasi.</p>
                        </div>
                        <div class="page-actions">
                            <a href="{{ route('admin.produk.template') }}" class="btn-institutional btn-institutional--secondary">
                                <i data-lucide="download" aria-hidden="true"></i>
                                <span>Unduh Template</span>
                            </a>
                            <button type="button" class="btn-institutional btn-institutional--secondary" data-toggle="modal" data-target="#modalImport">
                                <i data-lucide="file-up" aria-hidden="true"></i>
                                <span>Import Excel</span>
                            </button>
                            <button type="button" class="btn-institutional btn-institutional--primary" data-toggle="modal" data-target="#modalAddProduk">
                                <i data-lucide="plus-circle" aria-hidden="true"></i>
                                <span>Tambah Produk</span>
                            </button>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                            <i data-lucide="check-circle" class="mr-2"></i> {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                            <i data-lucide="alert-circle" class="mr-2"></i> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="card overflow-hidden">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tableProduk">
                                    <thead>
                                        <tr>
                                            <th style="width: 64px;">No</th>
                                            <th>Produk &amp; Brand</th>
                                            <th>Pemilik</th>
                                            <th class="text-center">Dokumen</th>
                                            <th class="text-center">Data Legalitas</th>
                                            <th class="text-center">Verifikasi Legalitas</th>
                                            <th class="text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($produk as $index => $item)
                                            <tr>
                                                <td class="text-muted small tabular-nums">{{ $index + 1 }}</td>
                                                <td class="cursor-pointer" data-toggle="modal" data-target="#modalDetailProduk-{{ $item->id_alternatif }}">
                                                    <div class="d-flex align-items-center">
                                                        <div class="table-img-wrapper mr-3">
                                                            @if($item->foto_produk)
                                                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama_produk }}">
                                                            @else
                                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                    <i data-lucide="package" style="width: 20px;" aria-hidden="true"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark">{{ $item->nama_produk }}</div>
                                                            <small class="text-primary font-weight-500">{{ $item->nama_brand_umkm }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="font-weight-500 text-dark">{{ $item->nama_pemilik }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center flex-wrap" style="gap: 6px;">
                                                        @if($item->legalitas)
                                                            @if($item->legalitas->is_nib)
                                                                <span class="doc-chip">NIB</span>
                                                            @endif
                                                            @if($item->legalitas->is_sertifikat_halal)
                                                                <span class="doc-chip">Halal</span>
                                                            @endif
                                                            @if($item->legalitas->is_bpom)
                                                                <span class="doc-chip">BPOM</span>
                                                            @endif
                                                            @if($item->legalitas->is_sp_pirt)
                                                                <span class="doc-chip">SP-PIRT</span>
                                                            @endif
                                                            @if(!$item->legalitas->is_nib && !$item->legalitas->is_sertifikat_halal && !$item->legalitas->is_bpom && !$item->legalitas->is_sp_pirt)
                                                                <span class="text-muted small">-</span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted small">-</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    @if($item->is_aktif)
                                                        <span class="status-badge status-badge--success">
                                                            <i data-lucide="check" aria-hidden="true"></i>
                                                            <span>Sudah Diisi</span>
                                                        </span>
                                                    @else
                                                        <span class="status-badge status-badge--warning">
                                                            <i data-lucide="clock" aria-hidden="true"></i>
                                                            <span>Belum Diisi</span>
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if($item->legalitas && $item->legalitas->lolos_filter)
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
                                                <td class="text-right">
                                                    <div class="table-actions">
                                                        <button type="button" class="btn-table-action" data-toggle="modal" data-target="#modalLegalitas-{{ $item->id_alternatif }}" title="Kelola Legalitas">
                                                            <i data-lucide="shield-check" class="text-primary" aria-hidden="true"></i>
                                                            <span>Legalitas</span>
                                                        </button>
                                                        <button type="button" class="btn-table-action btn-table-action--icon" data-toggle="modal" data-target="#modalDetailProduk-{{ $item->id_alternatif }}" title="Detail Produk" aria-label="Detail {{ $item->nama_produk }}">
                                                            <i data-lucide="eye" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5 text-muted">
                                                    <div class="d-flex flex-column align-items-center">
                                                        <i data-lucide="package" class="mb-2" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                                        <p class="mb-0">Belum ada data produk di sistem.</p>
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

                <!-- Modals Stack -->
                @include('modal.produk.add')
                @foreach($produk as $item)
                    @include('modal.produk.detail', ['item' => $item])
                    @include('modal.produk.edit', ['item' => $item])
                    @include('modal.produk.legalitas', ['item' => $item])
                    @include('modal.produk.delete', ['item' => $item])
                @endforeach

                @include('modal.produk.import')

            </main>
        </div>
    </div>
@endsection



@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableProduk').DataTable({
            "language": {
                "search": "Cari produk:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "emptyTable": "Belum ada data produk di sistem.",
                "paginate": {
                    "previous": "<i data-lucide='chevron-left'></i>",
                    "next": "<i data-lucide='chevron-right'></i>"
                }
            },
            "drawCallback": function() {
                if (window.lucide) {
                    lucide.createIcons({
                        icons: lucide.icons
                    });
                }
            }
        });

        // Re-initialize Lucide icons after modals are shown
        $(document).on('shown.bs.modal', function() {
            if (window.lucide && window.lucide.icons) {
                lucide.createIcons({ icons: lucide.icons });
            }
        });

        // Auto-reopen legalitas modal if there's a validation error
        @if(session('error_id'))
            $('#modalLegalitas-{{ session('error_id') }}').modal('show');
        @endif
    });
</script>
@endpush
