<div class="modal fade" id="modalEditProduk-{{ $item->id_alternatif }}" tabindex="-1" role="dialog" aria-labelledby="modalEditProdukLabel-{{ $item->id_alternatif }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditProdukLabel-{{ $item->id_alternatif }}">
                    <i data-lucide="pencil" aria-hidden="true"></i>
                    <span>Ubah Info Produk</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.produk.update', $item->id_alternatif) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 mb-4 mb-md-0 border-md-right">
                            <div class="form-group mb-0 text-center">
                                <label class="d-block text-left">Foto Produk</label>
                                <div class="modal-photo-frame modal-photo-frame--solid mx-auto mb-3" style="width: 156px; height: 156px;">
                                    @if($item->foto_produk)
                                        <img src="{{ $item->foto_url }}" id="preview-{{ $item->id_alternatif }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->nama_produk }}">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted" id="preview-placeholder-{{ $item->id_alternatif }}">
                                            <i data-lucide="image" style="width: 40px; height: 40px; opacity: 0.5;" aria-hidden="true"></i>
                                        </div>
                                        <img src="" id="preview-{{ $item->id_alternatif }}" class="w-100 h-100 object-fit-cover d-none" alt="{{ $item->nama_produk }}">
                                    @endif
                                </div>
                                <div class="custom-file mb-1">
                                    <input type="file" class="custom-file-input" id="foto_produk_edit-{{ $item->id_alternatif }}" name="foto_produk" accept="image/*" onchange="previewImage(this, '{{ $item->id_alternatif }}')">
                                    <label class="custom-file-label text-truncate text-left" for="foto_produk_edit-{{ $item->id_alternatif }}">Ubah Foto...</label>
                                </div>
                                <small class="text-muted d-block text-left mt-1">Format: JPG, PNG. Maksimal 2 MB.</small>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="form-group mb-3">
                                <label>Nama Produk</label>
                                <input type="text" class="form-control" name="nama_produk" value="{{ $item->nama_produk }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Nama Brand / UMKM</label>
                                <input type="text" class="form-control" name="nama_brand_umkm" value="{{ $item->nama_brand_umkm }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label>Nama Pemilik</label>
                                <input type="text" class="form-control" name="nama_pemilik" value="{{ $item->nama_pemilik }}" required>
                            </div>
                            <div class="form-group mb-0">
                                <label>Deskripsi</label>
                                <textarea class="form-control" name="deskripsi_produk" rows="3">{{ $item->deskripsi_produk }}</textarea>
                            </div>
                        </div>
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

@once
@push('scripts')
<script>
    function previewImage(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-' + id).attr('src', e.target.result).removeClass('d-none');
                $('#preview-placeholder-' + id).addClass('d-none');
            };
            reader.readAsDataURL(input.files[0]);

            var fileName = input.files[0].name;
            $(input).next('.custom-file-label').addClass("selected").text(fileName);
        }
    }
</script>
@endpush
@endonce
