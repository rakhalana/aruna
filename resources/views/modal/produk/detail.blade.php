<div class="modal fade" id="modalDetailProduk-{{ $item->id_alternatif }}" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-lucide="package" aria-hidden="true"></i>
                    <span>Detail Produk</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="row no-gutters">
                    <!-- Left: Image & Quick Stats -->
                    <div class="col-md-5 bg-light p-4 d-flex flex-column align-items-center justify-content-center border-right">
                        <div class="modal-photo-frame modal-photo-frame--solid mb-4" style="width: 210px; height: 210px;">
                            @if($item->foto_produk)
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama_produk }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i data-lucide="package" style="width: 72px; height: 72px; opacity: 0.25;" aria-hidden="true"></i>
                                </div>
                            @endif
                        </div>
                        <div class="w-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small">Data Legalitas</span>
                                @if($item->is_aktif)
                                    <span class="badge badge-success">Sudah Diisi</span>
                                @else
                                    <span class="badge badge-warning">Belum Diisi</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-0">
                                <span class="text-muted small">Verifikasi Legalitas</span>
                                @if($item->legalitas && $item->legalitas->lolos_filter)
                                    <span class="badge badge-success">Lolos</span>
                                @else
                                    <span class="badge badge-danger">Tidak Lolos</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Right: Info Details -->
                    <div class="col-md-7 p-4">
                        <div class="mb-3 pb-3 border-bottom">
                            <h4 class="h5 font-weight-bold text-dark mb-1">{{ $item->nama_produk }}</h4>
                            <p class="text-primary font-weight-600 mb-0">{{ $item->nama_brand_umkm }}</p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3" style="gap: 12px;">
                            <span class="text-muted small font-weight-600">Nama Pemilik</span>
                            <span class="text-dark font-weight-600 text-right">{{ $item->nama_pemilik }}</span>
                        </div>

                        <div class="mb-3">
                            <div class="text-muted small font-weight-600 mb-2">Deskripsi Produk</div>
                            <div class="text-dark bg-light p-3 rounded border small" style="min-height: 76px;">
                                {{ $item->deskripsi_produk ?: 'Tidak ada deskripsi.' }}
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="text-muted small font-weight-600 mb-2">Daftar Dokumen Legalitas</div>
                            <div class="d-flex flex-column" style="gap: 8px;">
                                @if($item->legalitas && ($item->legalitas->is_nib || $item->legalitas->is_sertifikat_halal || $item->legalitas->is_bpom || $item->legalitas->is_sp_pirt))
                                    @if($item->legalitas->is_nib)
                                        <div class="modal-doc-row">
                                            <span class="font-weight-600 text-dark">NIB</span>
                                            <span class="text-primary font-weight-bold tabular-nums">{{ $item->legalitas->no_nib ?: '-' }}</span>
                                        </div>
                                    @endif
                                    @if($item->legalitas->is_sertifikat_halal)
                                        <div class="modal-doc-row">
                                            <span class="font-weight-600 text-dark">Sertifikat Halal</span>
                                            <span class="text-primary font-weight-bold tabular-nums">{{ $item->legalitas->no_sertifikat_halal ?: '-' }}</span>
                                        </div>
                                    @endif
                                    @if($item->legalitas->is_bpom)
                                        <div class="modal-doc-row">
                                            <span class="font-weight-600 text-dark">BPOM</span>
                                            <span class="text-primary font-weight-bold tabular-nums">{{ $item->legalitas->no_bpom ?: '-' }}</span>
                                        </div>
                                    @endif
                                    @if($item->legalitas->is_sp_pirt)
                                        <div class="modal-doc-row">
                                            <span class="font-weight-600 text-dark">SP-PIRT</span>
                                            <span class="text-primary font-weight-bold tabular-nums">{{ $item->legalitas->no_sp_pirt ?: '-' }}</span>
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center p-3 bg-light rounded border">
                                        <span class="text-muted small">Belum ada dokumen yang dicatat.</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-wrap" style="gap: 10px;">
                            <button type="button" class="btn btn-outline-primary"
                                data-toggle="modal" data-target="#modalEditProduk-{{ $item->id_alternatif }}"
                                data-dismiss="modal">
                                <i data-lucide="pencil" style="width: 16px;" aria-hidden="true"></i>
                                <span>Ubah Data</span>
                            </button>
                            <button type="button" class="btn btn-outline-danger"
                                data-toggle="modal" data-target="#modalDeleteProduk-{{ $item->id_alternatif }}"
                                data-dismiss="modal">
                                <i data-lucide="trash-2" style="width: 16px;" aria-hidden="true"></i>
                                <span>Hapus Produk</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
