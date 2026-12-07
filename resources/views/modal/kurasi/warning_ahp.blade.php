<!-- Modal Warning AHP Belum Aktif -->
<div class="modal fade" id="warningAHPModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Perhatian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <div class="modal-icon-badge modal-icon-badge--warning" aria-hidden="true">
                        <i data-lucide="alert-triangle"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-dark font-weight-bold">Bobot Kriteria Belum Ditentukan</p>
                        <p class="mb-0 text-muted small">
                            Saat ini tidak ada bobot kriteria yang aktif di sistem. Silakan tentukan bobot kriteria terlebih dahulu sebelum menambahkan periode kurasi baru.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <a href="{{ route('admin.bobot.index') }}" class="btn btn-primary">
                    <i data-lucide="scale" style="width: 16px;" aria-hidden="true"></i>
                    <span>Tentukan Bobot Sekarang</span>
                </a>
            </div>
        </div>
    </div>
</div>
