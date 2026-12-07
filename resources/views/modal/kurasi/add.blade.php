<div class="modal fade" id="addPeriodeModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-lucide="calendar-plus" aria-hidden="true"></i>
                    <span>Tambah Periode Kurasi</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.kurasi.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    @if(!$activeAHP)
                        <div class="alert alert-warning mb-4 d-flex align-items-start" style="gap: 12px;">
                            <i data-lucide="alert-triangle" style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" aria-hidden="true"></i>
                            <div class="small">
                                <strong>Perhatian:</strong> Bobot prioritas kriteria belum ditentukan atau belum aktif. Silakan atur bobot kriteria terlebih dahulu.
                            </div>
                        </div>
                    @endif
                    <div class="form-group">
                        <label>Nama Periode</label>
                        <input type="text" name="nama_periode" class="form-control" placeholder="Contoh: Kurasi Tahap I 2026" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kurasi</label>
                        <input type="date" name="tanggal_kurasi" class="form-control" value="{{ date('Y-m-d') }}" required>
                        <small class="text-muted mt-1 d-block">Bulan dan Tahun akan diisi otomatis berdasarkan tanggal ini.</small>
                    </div>
                    <div class="form-group">
                        <label>Penanggung Jawab</label>
                        <input type="text" name="penanggung_jawab" class="form-control" placeholder="Nama instansi atau panitia" required>
                    </div>
                    <div class="form-group">
                        <label>Kurator (Opsional)</label>
                        <select name="id_kurator" class="form-control">
                            <option value="">-- Pilih Kurator (Kosongkan jika belum ada) --</option>
                            @foreach($kurators as $kur)
                                <option value="{{ $kur->id }}">{{ $kur->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label>Catatan Umum</label>
                        <textarea name="catatan_umum" rows="2" class="form-control" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"
                        @if(!$activeAHP)
                            onclick="event.preventDefault(); $('#addPeriodeModal').modal('hide'); $('#warningAHPModal').modal('show');"
                        @endif
                    >
                        <i data-lucide="save" style="width: 16px;" aria-hidden="true"></i>
                        <span>Simpan Periode</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
