<div class="modal fade" id="editPeriodeModal{{ $p->id_periode_kurasi }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-lucide="pencil" aria-hidden="true"></i>
                    <span>Edit Periode Kurasi</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.kurasi.update', $p->id_periode_kurasi) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control" value="{{ $p->nama_periode }}" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kurasi</label>
                        <input type="date" name="tanggal_kurasi" class="form-control" value="{{ $p->tanggal_kurasi->format('Y-m-d') }}" required>
                        <small class="text-muted mt-1 d-block">Bulan dan Tahun akan diisi otomatis berdasarkan tanggal ini.</small>
                    </div>
                    <div class="form-group">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control" value="{{ $p->penanggung_jawab }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kurator (Opsional)</label>
                        <select name="id_kurator" class="form-control">
                            <option value="">-- Pilih Kurator (Kosongkan jika belum ada) --</option>
                            @foreach($kurators as $kur)
                                <option value="{{ $kur->id }}" {{ $p->id_kurator == $kur->id ? 'selected' : '' }}>{{ $kur->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-0">
                        <label>Catatan Umum</label>
                        <textarea name="catatan_umum" rows="2" class="form-control">{{ $p->catatan_umum }}</textarea>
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
