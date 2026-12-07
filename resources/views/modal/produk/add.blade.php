<div class="modal fade" id="modalAddProduk" tabindex="-1" role="dialog" aria-labelledby="modalAddProdukLabel"
    aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAddProdukLabel">
                    <i data-lucide="plus-circle" aria-hidden="true"></i>
                    <span>Tambah Produk Baru</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" id="formAddProduk">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <!-- Kolom 1: Informasi Produk -->
                        <div class="col-lg-6 mb-4 mb-lg-0 border-lg-right">
                            <div class="form-group mb-3 text-center">
                                <label class="d-block text-left">Foto Produk</label>
                                <div class="modal-photo-frame mx-auto mb-3" style="width: 132px; height: 132px;">
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"
                                        id="add-preview-placeholder">
                                        <i data-lucide="image-plus" style="width: 36px; height: 36px; opacity: 0.55;" aria-hidden="true"></i>
                                    </div>
                                    <img src="" id="add-preview-img" class="w-100 h-100 object-fit-cover d-none" alt="Pratinjau foto produk">
                                </div>
                                <div class="custom-file mb-1">
                                    <input type="file" class="custom-file-input @error('foto_produk') is-invalid @enderror"
                                        id="foto_produk_add" name="foto_produk" accept="image/*">
                                    <label class="custom-file-label text-truncate text-left"
                                        for="foto_produk_add">Pilih Foto...</label>
                                    @error('foto_produk')
                                        <div class="invalid-feedback text-left d-block">
                                            @if(str_contains($message, 'must not be greater than 2048 kilobytes'))
                                                Ukuran foto produk tidak boleh lebih dari 2 MB.
                                            @else
                                                {{ $message }}
                                            @endif
                                        </div>
                                    @enderror
                                </div>
                                <small class="text-muted d-block text-left mt-1">Format: JPG, PNG. Maksimal 2 MB.</small>
                            </div>

                            <div class="form-group mb-3">
                                <label>Nama Produk</label>
                                <input type="text"
                                    class="form-control @error('nama_produk') is-invalid @enderror"
                                    name="nama_produk" value="{{ old('nama_produk') }}"
                                    placeholder="Contoh: Kripik Tempe Renyah" required>
                                @error('nama_produk')
                                    <div class="invalid-feedback text-left d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Nama Brand / UMKM</label>
                                <input type="text"
                                    class="form-control @error('nama_brand_umkm') is-invalid @enderror"
                                    name="nama_brand_umkm" value="{{ old('nama_brand_umkm') }}"
                                    placeholder="Contoh: UMKM Berkah Jaya" required>
                                @error('nama_brand_umkm')
                                    <div class="invalid-feedback text-left d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label>Nama Pemilik</label>
                                <input type="text"
                                    class="form-control @error('nama_pemilik') is-invalid @enderror"
                                    name="nama_pemilik" value="{{ old('nama_pemilik') }}"
                                    placeholder="Nama lengkap pemilik" required>
                                @error('nama_pemilik')
                                    <div class="invalid-feedback text-left d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-0">
                                <label>Deskripsi Produk</label>
                                <textarea class="form-control @error('deskripsi_produk') is-invalid @enderror"
                                    name="deskripsi_produk" rows="3"
                                    placeholder="Jelaskan secara singkat mengenai produk ini...">{{ old('deskripsi_produk') }}</textarea>
                                @error('deskripsi_produk')
                                    <div class="invalid-feedback text-left d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom 2: Legalitas Produk -->
                        <div class="col-lg-6">
                            <div class="form-group mb-2">
                                <label>Nomor Dokumen Legalitas</label>
                            </div>
                            <div class="alert alert-info small mb-3">
                                <i data-lucide="info" class="mr-2" style="width: 16px; vertical-align: middle;" aria-hidden="true"></i>
                                <strong>Syarat Lolos Kurasi:</strong> Wajib memiliki NIB, Sertifikat Halal, dan salah satu dari BPOM atau SP-PIRT.
                            </div>

                            {{-- NIB --}}
                            <div class="legalitas-item modal-legalitas-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="modal-legalitas-card__title">1. NIB (Nomor Induk Berusaha)</span>
                                    <div class="custom-control custom-switch">
                                        <input type="hidden" name="is_nib" value="0">
                                        <input type="checkbox" class="custom-control-input" id="is_nib_add" name="is_nib" value="1" {{ old('is_nib') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_nib_add">Ada</label>
                                    </div>
                                </div>
                                <input type="text" class="form-control form-control-sm @error('no_nib') is-invalid @enderror"
                                    id="input-no_nib_add"
                                    name="no_nib" value="{{ old('no_nib') }}" placeholder="Contoh: 1234567890123"
                                    inputmode="numeric" maxlength="13">
                                @error('no_nib')
                                    <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                                @enderror
                                <small class="modal-legalitas-card__hint">Wajib 13 digit angka.</small>
                            </div>

                            {{-- Sertifikat Halal --}}
                            <div class="legalitas-item modal-legalitas-card">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="modal-legalitas-card__title">2. Sertifikat Halal</span>
                                    <div class="custom-control custom-switch">
                                        <input type="hidden" name="is_sertifikat_halal" value="0">
                                        <input type="checkbox" class="custom-control-input" id="is_sertifikat_halal_add" name="is_sertifikat_halal" value="1" {{ old('is_sertifikat_halal') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_sertifikat_halal_add">Ada</label>
                                    </div>
                                </div>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white text-muted font-weight-bold">ID</span>
                                    </div>
                                    <input type="text" class="form-control form-control-sm @error('no_sertifikat_halal') is-invalid @enderror"
                                        id="input-no_sertifikat_halal_add"
                                        name="no_sertifikat_halal" value="{{ old('no_sertifikat_halal') }}"
                                        placeholder="17 digit angka" inputmode="numeric" maxlength="17">
                                </div>
                                @error('no_sertifikat_halal')
                                    <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                                @enderror
                                <small class="modal-legalitas-card__hint">Masukkan 17 digit angka saja.</small>
                            </div>

                            {{-- BPOM & PIRT (One of) --}}
                            <div class="legalitas-item modal-legalitas-card modal-legalitas-card--featured">
                                <div class="modal-legalitas-card__title mb-2">3. Izin Edar (BPOM / SP-PIRT)</div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted small font-weight-600">BPOM (MD / ML)</span>
                                        <div class="custom-control custom-switch">
                                            <input type="hidden" name="is_bpom" value="0">
                                            <input type="checkbox" class="custom-control-input" id="is_bpom_add" name="is_bpom" value="1" {{ old('is_bpom') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_bpom_add" aria-label="Tersedia BPOM"></label>
                                        </div>
                                    </div>
                                    <input type="text" class="form-control form-control-sm @error('no_bpom') is-invalid @enderror"
                                        id="input-no_bpom_add"
                                        name="no_bpom" value="{{ old('no_bpom') }}"
                                        placeholder="Nomor BPOM">
                                    @error('no_bpom')
                                        <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted small font-weight-600">SP-PIRT</span>
                                        <div class="custom-control custom-switch">
                                            <input type="hidden" name="is_sp_pirt" value="0">
                                            <input type="checkbox" class="custom-control-input" id="is_sp_pirt_add" name="is_sp_pirt" value="1" {{ old('is_sp_pirt') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="is_sp_pirt_add" aria-label="Tersedia SP-PIRT"></label>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <input type="text" class="form-control form-control-sm flex-grow-1 @error('no_sp_pirt_1') is-invalid @enderror"
                                            id="input-no_sp_pirt_1_add"
                                            name="no_sp_pirt_1" value="{{ old('no_sp_pirt_1') }}"
                                            placeholder="13 digit" inputmode="numeric" maxlength="13">
                                        <span class="text-muted font-weight-bold">-</span>
                                        <input type="text" class="form-control form-control-sm @error('no_sp_pirt_2') is-invalid @enderror"
                                            id="input-no_sp_pirt_2_add"
                                            name="no_sp_pirt_2" value="{{ old('no_sp_pirt_2') }}"
                                            placeholder="2 digit" inputmode="numeric" maxlength="2" style="width: 84px; flex-shrink: 0;">
                                    </div>
                                    @error('no_sp_pirt_1')
                                        <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                                    @enderror
                                    @error('no_sp_pirt_2')
                                        <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="modal-legalitas-card__hint">Wajib 15 digit angka (Format: 13-2).</small>
                                </div>
                            </div>

                            <div class="form-group mb-0">
                                <label>Catatan / Keterangan</label>
                                <textarea class="form-control" name="keterangan" rows="2" placeholder="Tambahkan catatan jika diperlukan...">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 16px;" aria-hidden="true"></i>
                        <span>Simpan Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#foto_produk_add').on('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#add-preview-img').attr('src', e.target.result).removeClass('d-none');
                    $('#add-preview-placeholder').addClass('d-none');
                };
                reader.readAsDataURL(this.files[0]);

                var fileName = this.files[0].name;
                $(this).next('.custom-file-label').addClass("selected").text(fileName);
            }
        });

        // Form submission client-side validation
        (function() {
            const form = document.getElementById('formAddProduk');
            if (!form) return;

            form.addEventListener('submit', function(e) {
                try {
                    let isValid = true;

                    form.querySelectorAll('.invalid-feedback-custom').forEach(el => el.remove());
                    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

                    const checkField = (toggleId, inputNames, expectedDigits, label) => {
                        const toggle = document.getElementById(toggleId);
                        if (!toggle || !toggle.checked) return;

                        inputNames.forEach((name, index) => {
                            const input = form.querySelector(`[name="${name}"]`);
                            if (!input) return;

                            const val = input.value.trim().replace(/[^0-9]/g, '');
                            const expected = Array.isArray(expectedDigits) ? expectedDigits[index] : expectedDigits;

                            if (val.length !== expected) {
                                isValid = false;
                                input.classList.add('is-invalid');

                                const parent = input.closest('.legalitas-item') || input.parentElement;
                                if (!parent.querySelector(`.err-${name}`)) {
                                    const err = document.createElement('div');
                                    err.className = `text-danger small mt-1 invalid-feedback-custom err-${name}`;
                                    err.innerHTML = `<i data-lucide="alert-circle" style="width:14px; height:14px; vertical-align: middle;"></i> <span style="vertical-align: middle;">${label} harus ${expected} digit angka.</span>`;
                                    parent.appendChild(err);
                                    if (window.lucide && window.lucide.icons) {
                                        lucide.createIcons({ icons: lucide.icons });
                                    }
                                }
                            }
                        });
                    };

                    checkField('is_nib_add', ['no_nib'], 13, 'NIB');
                    checkField('is_sertifikat_halal_add', ['no_sertifikat_halal'], 17, 'Sertifikat Halal');
                    checkField('is_sp_pirt_add', ['no_sp_pirt_1', 'no_sp_pirt_2'], [13, 2], 'SP-PIRT');

                    if (!isValid) {
                        e.preventDefault();
                        e.stopPropagation();
                        return false;
                    }
                } catch (err) {
                    console.error('Validation Error:', err);
                    e.preventDefault();
                    return false;
                }
            });
        })();

        @if($errors->any() && old('nama_produk'))
            $(document).ready(function () {
                $('#modalAddProduk').modal('show');
            });
        @endif
    </script>
@endpush
