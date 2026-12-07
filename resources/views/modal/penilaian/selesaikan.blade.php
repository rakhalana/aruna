{{-- Modal Konfirmasi Selesaikan Kurasi --}}
<div class="modal fade" id="modalSelesaikanKurasi" tabindex="-1" role="dialog" aria-labelledby="modalSelesaikanKurasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSelesaikanKurasiLabel">Selesaikan Kurasi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <div class="modal-icon-badge modal-icon-badge--primary" aria-hidden="true">
                        <i data-lucide="clipboard-check"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-dark font-weight-600">
                            Selesaikan periode <strong>{{ $periode->nama_periode }}</strong>?
                        </p>
                        <p class="mb-0 text-muted small">
                            Status periode akan diubah menjadi <span class="badge badge-success">Selesai</span>. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form action="{{ route('kurator.penilaian.selesaikan', $periode->id_periode_kurasi) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="check" style="width: 16px;" aria-hidden="true"></i>
                        <span>Ya, Selesaikan</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
