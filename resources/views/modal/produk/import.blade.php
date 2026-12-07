<!-- Modal Import -->
<div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i data-lucide="file-up" aria-hidden="true"></i>
                    <span>Import Data Produk</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formImportProduk" action="{{ route('admin.produk.import') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-0">
                        <label for="file_excel">File Excel (.xlsx, .xls)</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="file_excel" name="file_excel"
                                accept=".xlsx, .xls" required
                                onchange="$(this).next('.custom-file-label').text(this.files[0] ? this.files[0].name : 'Pilih file...')">
                            <label class="custom-file-label text-truncate" for="file_excel">Pilih file...</label>
                        </div>

                        <!-- Progress Bar Container -->
                        <div id="importProgressContainer" class="mt-3" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small font-weight-bold text-primary">Proses Upload...</span>
                                <span id="importProgressText" class="small text-muted tabular-nums">0% (0 / 0 MB)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px; background-color: var(--color-surface-subtle);">
                                <div id="importProgressBar"
                                    class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                    role="progressbar" style="width: 0%"></div>
                            </div>
                        </div>

                        <div id="importErrorAlert" class="alert alert-danger mt-3 mb-0 d-none" role="alert"></div>

                        <div class="modal-legalitas-card modal-legalitas-card--featured mt-3 mb-0">
                            <div class="modal-legalitas-card__title mb-2">Instruksi Import</div>
                            <ul class="small text-muted mb-0 pl-3">
                                <li>Pastikan file memiliki 2 sheet: <strong>Detail Produk</strong> dan <strong>Legalitas</strong>.</li>
                                <li>Kolom <strong>Foto Produk (E)</strong> dapat diisi gambar langsung di Excel.</li>
                                <li>Sistem akan memperbarui data jika produk dan brand sudah terdaftar.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" id="btnStartImport" class="btn btn-primary">
                        <i data-lucide="upload" style="width: 16px;" aria-hidden="true"></i>
                        <span>Mulai Import</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $('#formImportProduk').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            let $form = $(this);
            let $btn = $('#btnStartImport');
            let $progressBar = $('#importProgressBar');
            let $progressContainer = $('#importProgressContainer');
            let $progressText = $('#importProgressText');
            let $errorAlert = $('#importErrorAlert');

            $errorAlert.addClass('d-none').text('');
            $progressBar.css('width', '0%');
            $progressText.text('0% (0 / 0 MB)');
            $progressContainer.fadeIn();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Memproses...</span>');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                timeout: 180000,
                xhr: function () {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function (evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = Math.round((evt.loaded / evt.total) * 100);
                            $progressBar.css('width', percentComplete + '%');

                            let loadedMB = (evt.loaded / (1024 * 1024)).toFixed(2);
                            let totalMB = (evt.total / (1024 * 1024)).toFixed(2);
                            $progressText.text(percentComplete + '% (' + loadedMB + ' / ' + totalMB + ' MB)');

                            if (percentComplete === 100) {
                                $progressText.text('Menyimpan ke Database...');
                            }
                        }
                    }, false);
                    return xhr;
                },
                success: function () {
                    location.reload();
                },
                error: function (xhr) {
                    let errorMsg = "Terjadi kesalahan saat import.";
                    if (xhr.status === 413) {
                        errorMsg = "Ukuran file terlalu besar untuk diupload ke server.";
                    } else if (xhr.status === 419) {
                        errorMsg = "Sesi halaman sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.";
                    } else if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors && xhr.responseJSON.errors.file_excel && xhr.responseJSON.errors.file_excel.length) {
                            errorMsg = xhr.responseJSON.errors.file_excel[0];
                        } else if (xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                    }
                    $errorAlert.text(errorMsg).removeClass('d-none');
                    $btn.prop('disabled', false).html('<i data-lucide="upload" style="width: 16px;" aria-hidden="true"></i><span>Mulai Import</span>');
                    if (window.lucide && window.lucide.icons) {
                        lucide.createIcons({ icons: lucide.icons });
                    }
                    $progressContainer.hide();
                }
            });
        });

        $('#modalImport').on('hidden.bs.modal', function () {
            $('#importErrorAlert').addClass('d-none').text('');
            $('#importProgressContainer').hide();
        });
    });
</script>
@endpush
