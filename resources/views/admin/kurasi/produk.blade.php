@extends('base.app')

@section('title', 'Kelola Produk')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kurasi.index') }}" style="color: inherit; text-decoration: none;">Periode Kurasi</a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Kelola Produk</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="row no-gutters">
        @include('layouts.sidebar')

        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-0 dashboard-main">
            @include('layouts.navbar')

            <div class="dashboard-content">
                @php $isReadonly = $periode->status_kurasi !== 'belum'; @endphp
                <div class="page-header-bar">
                    <div>
                        <h1 class="page-title">
                            {{ $isReadonly ? 'Daftar' : 'Kelola' }} Produk: {{ $periode->nama_periode }}
                        </h1>
                        <p class="page-subtitle">
                            @if($isReadonly)
                                Daftar produk peserta pada periode kurasi ini terkunci karena status periode sudah <strong>{{ ucfirst($periode->status_kurasi) }}</strong>.
                            @else
                                Centang produk UMKM yang akan diikutsertakan dalam penilaian periode kurasi <strong>{{ $periode->nama_periode }}</strong>.
                            @endif
                        </p>
                    </div>
                    <div class="page-actions">
                        <a href="{{ route('admin.kurasi.index') }}" class="btn-institutional btn-institutional--secondary">
                            <i data-lucide="arrow-left" aria-hidden="true"></i>
                            <span>Kembali</span>
                        </a>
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
                    <form action="{{ route('admin.kurasi.produk.store', $periode->id_periode_kurasi) }}" method="POST">
                        @csrf
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                            <h2 class="h6 m-0 font-weight-bold text-dark d-flex align-items-center">
                                <i data-lucide="list-checks" class="mr-2 text-primary" style="width: 18px;" aria-hidden="true"></i>
                                <span>Daftar Produk (Alternatif)</span>
                            </h2>
                            @if(!$isReadonly)
                            <button type="submit" class="btn-institutional btn-institutional--primary" style="min-height: 42px;">
                                <i data-lucide="save" aria-hidden="true"></i>
                                <span>Simpan Pilihan Produk</span>
                            </button>
                            @endif
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                <table class="table table-hover align-middle mb-0" id="tableProdukKurasi">
                                    <thead class="table-sticky-head">
                                        <tr>
                                            <th style="width: 64px;">
                                                @if(!$isReadonly)
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="checkAll">
                                                    <label class="custom-control-label" for="checkAll" aria-label="Pilih semua produk"></label>
                                                </div>
                                                @endif
                                            </th>
                                            <th>Produk &amp; Brand</th>
                                            <th>Pemilik</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($alternatifs as $alt)
                                            <tr>
                                                <td>
                                                    @if(!$isReadonly)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input checkbox-item" 
                                                            id="check_{{ $alt->id_alternatif }}" 
                                                            name="alternatif_ids[]" 
                                                            value="{{ $alt->id_alternatif }}"
                                                            {{ in_array($alt->id_alternatif, $selectedAlternatifIds) ? 'checked' : '' }}>
                                                        <label class="custom-control-label" for="check_{{ $alt->id_alternatif }}" aria-label="Pilih {{ $alt->nama_produk }}"></label>
                                                    </div>
                                                    @else
                                                        @if(in_array($alt->id_alternatif, $selectedAlternatifIds))
                                                            <i data-lucide="check-circle-2" class="text-success" style="width: 18px; height: 18px;" aria-hidden="true"></i>
                                                        @else
                                                            <i data-lucide="circle" class="text-muted" style="width: 18px; height: 18px; opacity: 0.35;" aria-hidden="true"></i>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="table-img-wrapper mr-3">
                                                            @if($alt->foto_produk)
                                                                <img src="{{ $alt->foto_url }}" alt="{{ $alt->nama_produk }}">
                                                            @else
                                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                                    <i data-lucide="package" style="width: 20px;" aria-hidden="true"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="font-weight-bold text-dark">{{ $alt->nama_produk }}</div>
                                                            <small class="text-primary font-weight-500">{{ $alt->nama_brand_umkm }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $alt->nama_pemilik ?? '-' }}</td>
                                                <td>
                                                    @if(in_array($alt->id_alternatif, $selectedAlternatifIds))
                                                        <span class="status-badge status-badge--success">
                                                            <i data-lucide="check" aria-hidden="true"></i>
                                                            <span>Terpilih</span>
                                                        </span>
                                                    @else
                                                        <span class="badge badge-secondary">Belum Terpilih</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">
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
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize DataTables with pagination disabled
        var table = $('#tableProdukKurasi').DataTable({
            "paging": false,
            "info": false,
            "ordering": false,
            "language": {
                "search": "Cari produk:",
                "emptyTable": "Belum ada data produk di sistem."
            },
            "drawCallback": function() {
                if (window.lucide && window.lucide.icons) {
                    lucide.createIcons({ icons: lucide.icons });
                }
            }
        });

        // Handle form submission to include hidden-by-search checkboxes
        $('#tableProdukKurasi').closest('form').on('submit', function(e) {
            var form = this;
            var checkedCheckboxes = table.$('.checkbox-item:checked');
            $(form).find('input[name="alternatif_ids[]"][type="hidden"]').remove();
            checkedCheckboxes.each(function() {
                if (!$.contains(document, this)) {
                    $(form).append(
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', 'alternatif_ids[]')
                            .val(this.value)
                    );
                }
            });
        });
    });

    // ===== Check All - Pure Vanilla JS (no jQuery, no DataTables) =====
    document.addEventListener('DOMContentLoaded', function() {
        var checkAll = document.getElementById('checkAll');
        if (!checkAll) {
            console.log('[CheckAll] Element #checkAll not found — readonly mode?');
            return;
        }

        console.log('[CheckAll] Handler registered');

        checkAll.addEventListener('change', function(e) {
            e.stopPropagation();
            var isChecked = checkAll.checked;
            var items = document.querySelectorAll('#tableProdukKurasi .checkbox-item');
            console.log('[CheckAll] Clicked, checked=' + isChecked + ', found ' + items.length + ' items');
            
            items.forEach(function(item) {
                item.checked = isChecked;
            });
        });

        // Update checkAll when individual items change
        var tableBody = document.querySelector('#tableProdukKurasi tbody');
        if (tableBody) {
            tableBody.addEventListener('change', function(e) {
                if (e.target.classList.contains('checkbox-item')) {
                    var items = document.querySelectorAll('#tableProdukKurasi .checkbox-item');
                    var allChecked = true;
                    items.forEach(function(item) {
                        if (!item.checked) allChecked = false;
                    });
                    checkAll.checked = allChecked;
                }
            });
        }
    });
</script>
@endpush

