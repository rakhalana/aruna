{{-- Modal Konfirmasi Simpan Penilaian --}}
<div class="modal fade" id="modalKonfirmasiSimpan" tabindex="-1" role="dialog" aria-labelledby="modalKonfirmasiSimpanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKonfirmasiSimpanLabel">Simpan Penilaian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <div class="modal-icon-badge modal-icon-badge--success" aria-hidden="true">
                        <i data-lucide="save"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-dark font-weight-600">
                            Simpan penilaian untuk produk <strong>{{ $produkAktif->alternatif->nama_produk }}</strong>?
                        </p>
                        <p class="mb-0 text-muted small">
                            Anda dapat melanjutkan penilaian ke produk berikutnya setelah menyimpan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnKonfirmasiSimpan">
                    <i data-lucide="check" style="width: 16px;" aria-hidden="true"></i>
                    <span>Ya, Simpan</span>
                </button>
            </div>
        </div>
    </div>
</div>
