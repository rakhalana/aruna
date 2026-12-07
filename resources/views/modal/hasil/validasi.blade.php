{{-- Modal Validasi Hasil Kurasi (Layak Retail Bersyarat -> Layak Retail / Tetap) --}}
<div class="modal fade" id="modalValidasi-{{ $res->alternatif->id_alternatif }}" tabindex="-1" role="dialog" aria-labelledby="modalValidasiLabel-{{ $res->alternatif->id_alternatif }}" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalValidasiLabel-{{ $res->alternatif->id_alternatif }}">
                    <i data-lucide="check-square" aria-hidden="true"></i>
                    <span>Validasi Hasil Kurasi</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('hasil.validate_override', ['id_periode' => $periode->id_periode_kurasi, 'id_alternatif' => $res->alternatif->id_alternatif]) }}" method="POST" id="formValidasi-{{ $res->alternatif->id_alternatif }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info mb-4">
                        <i data-lucide="info" class="mr-2" style="width: 16px; vertical-align: middle;" aria-hidden="true"></i>
                        Rekomendasi awal sistem SPK untuk produk <strong>{{ $res->alternatif->nama_produk }}</strong> adalah <strong>Layak Retail Bersyarat</strong>. Tentukan status kelayakan akhir produk ini.
                    </div>

                    <div class="form-group mb-4">
                        <label>Keputusan Kelayakan Akhir</label>
                        <div class="custom-control custom-radio mb-3">
                            <input type="radio" id="status_layak_retail-{{ $res->alternatif->id_alternatif }}" name="status_override" value="layak_retail" class="custom-control-input status-override-radio" checked>
                            <label class="custom-control-label text-dark font-weight-600" for="status_layak_retail-{{ $res->alternatif->id_alternatif }}">
                                Layak Retail
                            </label>
                            <small class="text-muted d-block">Meningkatkan status rekomendasi menjadi Layak Retail (Catatan komentar wajib diisi).</small>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="status_bersyarat-{{ $res->alternatif->id_alternatif }}" name="status_override" value="layak_retail_bersyarat" class="custom-control-input status-override-radio">
                            <label class="custom-control-label text-dark font-weight-600" for="status_bersyarat-{{ $res->alternatif->id_alternatif }}">
                                Layak Retail Bersyarat (Tetap)
                            </label>
                            <small class="text-muted d-block">Menetapkan keputusan kelayakan produk tetap Bersyarat (Catatan komentar opsional).</small>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="textarea-komentar-{{ $res->alternatif->id_alternatif }}">
                            Catatan Komentar Validasi <span class="komentar-required-label text-danger font-weight-bold" id="req-label-{{ $res->alternatif->id_alternatif }}">(Wajib)</span>
                        </label>
                        <textarea class="form-control"
                            id="textarea-komentar-{{ $res->alternatif->id_alternatif }}"
                            name="komentar_override"
                            rows="3"
                            placeholder="Tulis alasan atau komentar validasi tambahan..."
                            required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i data-lucide="check" style="width: 16px;" aria-hidden="true"></i>
                        <span>Simpan Validasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const idAlt = "{{ $res->alternatif->id_alternatif }}";
        const form = document.getElementById('formValidasi-' + idAlt);
        if (!form) return;

        const radios = form.querySelectorAll('.status-override-radio');
        const textarea = form.querySelector('#textarea-komentar-' + idAlt);
        const reqLabel = form.querySelector('#req-label-' + idAlt);

        radios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked && this.value === 'layak_retail') {
                    textarea.required = true;
                    reqLabel.textContent = '(Wajib)';
                    reqLabel.className = 'komentar-required-label text-danger font-weight-bold';
                } else {
                    textarea.required = false;
                    reqLabel.textContent = '(Opsional)';
                    reqLabel.className = 'komentar-required-label text-muted font-weight-normal';
                }
            });
        });
    })();
</script>
