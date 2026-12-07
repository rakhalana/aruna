<!-- Modal Edit User -->
<div class="modal fade" id="modalEditUser-{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-lucide="pencil" aria-hidden="true"></i>
                    <span>Edit Data Pengguna</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Password (Kosongkan jika tidak diubah)</label>
                        <div class="input-group">
                            <input type="password" name="password" class="form-control"
                                placeholder="Isi untuk mengganti password">
                            <div class="input-group-append">
                                <button class="btn modal-password-toggle btn-toggle-password" type="button" aria-label="Tampilkan atau sembunyikan password">
                                    <i data-lucide="eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label>Role</label>
                        <select name="role" class="form-control" @if(auth()->id() == $user->id) disabled @endif required>
                            <option value="kurator" {{ $user->role === 'kurator' ? 'selected' : '' }}>Kurator</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin Dinas</option>
                        </select>
                        @if(auth()->id() == $user->id)
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <small class="text-muted font-italic d-block mt-1">Role tidak dapat diubah untuk akun sendiri.</small>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px;" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
