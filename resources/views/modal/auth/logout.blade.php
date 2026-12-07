{{-- Modal Konfirmasi Logout --}}
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Keluar dari Sistem?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup dialog">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <span class="modal-logout-icon" aria-hidden="true">
                        <i data-lucide="log-out"></i>
                    </span>
                    <div>
                        <p class="mb-2 text-dark font-weight-600">Sesi login Anda akan segera diakhiri.</p>
                        <p class="mb-0" style="font-size: var(--font-size-sm); color: var(--color-ink-secondary);">
                            Pastikan seluruh perubahan data produk, bobot kriteria, atau penilaian kurasi telah tersimpan sebelum keluar.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <form action="{{ route('logout') }}" method="POST" data-submit-loading>
                    @csrf
                    <button type="submit" class="btn btn-danger" data-loading-text="Mengakhiri sesi...">
                        <i data-lucide="log-out" aria-hidden="true"></i>
                        <span>Ya, Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
