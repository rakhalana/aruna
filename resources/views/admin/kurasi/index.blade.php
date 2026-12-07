@extends('base.app')

@section('title', 'Periode Kurasi')

@section('content')
<div class="container-fluid p-0">
    <div class="row no-gutters">
        @include('layouts.sidebar')

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
            @include('layouts.navbar')

            <div class="dashboard-content">
                <div class="page-header-bar">
                    <div>
                        <h1 class="page-title">Periode Kurasi</h1>
                        <p class="page-subtitle">Manajemen jadwal, penugasan kurator, daftar produk peserta, dan status periode kurasi UMKM.</p>
                    </div>
                    <div class="page-actions">
                        <button type="button" class="btn-institutional btn-institutional--primary"
                            data-toggle="modal"
                            data-target="{{ $activeAHP ? '#addPeriodeModal' : '#warningAHPModal' }}">
                            <i data-lucide="plus" aria-hidden="true"></i>
                            <span>Tambah Periode</span>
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

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if(!$activeAHP)
                    <div class="alert alert-warning mb-4 border-0 shadow-sm">
                        <i data-lucide="alert-triangle" class="mr-2"></i> <strong>Perhatian:</strong> Saat ini tidak ada bobot kriteria yang aktif. Silahkan tentukan bobot kriteria terlebih dahulu.
                    </div>
                @endif

                <div class="card overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tableKurasi">
                                <thead>
                                    <tr>
                                        <th style="width: 64px;">No</th>
                                        <th>Nama Periode</th>
                                        <th>Waktu Pelaksanaan</th>
                                        <th class="text-center">Jumlah Produk</th>
                                        <th>Kurator</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($periode as $index => $p)
                                        <tr>
                                            <td class="text-muted small tabular-nums">{{ $index + 1 }}</td>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $p->nama_periode }}</div>
                                                <div class="small text-muted">{{ $p->penanggung_jawab }}</div>
                                            </td>
                                            <td>
                                                <div>{{ \Carbon\Carbon::parse($p->tanggal_kurasi)->translatedFormat('d F Y') }}</div>
                                                <div class="small text-muted">Bulan: {{ $p->bulan }}, Tahun: {{ $p->tahun }}</div>
                                            </td>
                                            <td class="text-center tabular-nums">
                                                <span class="font-weight-600">{{ $p->periode_alternatif_count }} Produk</span>
                                            </td>
                                            <td>
                                                @if($p->kurator)
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-circle avatar-circle--sm mr-2" aria-hidden="true">
                                                            {{ strtoupper(substr($p->kurator->name, 0, 2)) }}
                                                        </div>
                                                        <span>{{ $p->kurator->name }}</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted font-italic">Belum ditentukan</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($p->status_kurasi == 'belum')
                                                    <span class="status-badge status-badge--info">
                                                        <i data-lucide="clock" aria-hidden="true"></i>
                                                        <span>Belum Mulai</span>
                                                    </span>
                                                @elseif($p->status_kurasi == 'berlangsung')
                                                    <span class="status-badge status-badge--warning">
                                                        <i data-lucide="activity" aria-hidden="true"></i>
                                                        <span>Berlangsung</span>
                                                    </span>
                                                @else
                                                    <span class="status-badge status-badge--success">
                                                        <i data-lucide="check-circle" aria-hidden="true"></i>
                                                        <span>Selesai</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <div class="table-actions">
                                                    <a href="{{ route('admin.kurasi.produk', $p->id_periode_kurasi) }}" class="btn-table-action" title="{{ $p->status_kurasi == 'belum' ? 'Kelola Produk' : 'Lihat Produk' }}">
                                                        <i data-lucide="{{ $p->status_kurasi == 'belum' ? 'package' : 'eye' }}" class="text-primary" aria-hidden="true"></i>
                                                        <span>{{ $p->status_kurasi == 'belum' ? 'Kelola' : 'Lihat' }}</span>
                                                    </a>
                                                    @if($p->status_kurasi == 'belum')
                                                        <button type="button" class="btn-table-action btn-table-action--icon" data-toggle="modal" data-target="#editPeriodeModal{{ $p->id_periode_kurasi }}" title="Edit Periode" aria-label="Edit {{ $p->nama_periode }}">
                                                            <i data-lucide="pencil" aria-hidden="true"></i>
                                                        </button>
                                                        <button type="button" class="btn-table-action btn-table-action--icon btn-table-action--danger" data-toggle="modal" data-target="#deletePeriodeModal{{ $p->id_periode_kurasi }}" title="Hapus Periode" aria-label="Hapus {{ $p->nama_periode }}">
                                                            <i data-lucide="trash-2" aria-hidden="true"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <div class="d-flex flex-column align-items-center">
                                                    <i data-lucide="calendar" class="mb-2" style="width: 32px; height: 32px; opacity: 0.5;"></i>
                                                    <p class="mb-0">Belum ada data periode kurasi.</p>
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

<!-- Modals -->
@include('modal.kurasi.add')
@include('modal.kurasi.warning_ahp')
@foreach($periode as $p)
    @include('modal.kurasi.edit')
    @if($p->status_kurasi == 'belum')
        @include('modal.kurasi.delete')
    @endif
@endforeach

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tableKurasi').DataTable({
            "language": {
                "search": "Cari periode:",
                "lengthMenu": "Tampilkan _MENU_ data",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "emptyTable": "Belum ada data periode kurasi.",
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

        $(document).on('shown.bs.modal', function() {
            if (window.lucide && window.lucide.icons) {
                lucide.createIcons({ icons: lucide.icons });
            }
        });
    });
</script>
@endpush
