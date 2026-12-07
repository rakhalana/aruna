<!-- Modal Delete User -->
<div class="modal fade" id="modalDeleteUser-{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-start" style="gap: 16px;">
                    <div class="modal-icon-badge modal-icon-badge--danger" aria-hidden="true">
                        <i data-lucide="alert-triangle"></i>
                    </div>
                    <div>
                        <p class="mb-2 text-dark font-weight-600">
                            Hapus pengguna <strong>{{ $user->name }}</strong>?
                        </p>
                        <p class="mb-0 text-muted small">
                            Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i data-lucide="trash-2" style="width: 16px;" aria-hidden="true"></i>
                        <span>Ya, Hapus Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
