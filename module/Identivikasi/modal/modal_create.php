<div class="modal fade" id="addditektorModal" tabindex="-1" aria-labelledby="addditektorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form method="POST" enctype="multipart/form-data" action="module/identivikasi/action/create.php">
            <div class="modal-content">
                <div class="modal-header">
                    <img class="banner-image" src="https://cf.shopee.co.id/file/id-11134258-7rasi-m4srdxq8cp0841" alt="Banner" style="width: 100%; height: auto;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="type_product" class="form-label">Type Product</label>
                                <input type="text" class="form-control" id="type_product" name="type_product" required>
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <input type="text" class="form-control" id="status" name="status" placeholder="Masukkan status" required>
                            </div>
                            <div class="mb-3">
                                <label for="total_product" class="form-label">Total Product</label>
                                <input type="number" class="form-control" id="total_product" name="total_product" placeholder="Masukkan total produk" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_sesuai" class="form-label">Product Sesuai</label>
                                <input type="number" class="form-control" id="product_sesuai" name="product_sesuai" placeholder="Jumlah produk sesuai" required>
                            </div>
                            <div class="mb-3">
                                <label for="product_tidak_sesuai" class="form-label">Product Tidak Sesuai</label>
                                <input type="number" class="form-control" id="product_tidak_sesuai" name="product_tidak_sesuai" placeholder="Jumlah produk tidak sesuai" required>
                            </div>
                            <div class="mb-3">
                                <label for="waktu_deteksi" class="form-label">Waktu Deteksi</label>
                                <input type="datetime-local" class="form-control" id="waktu_deteksi" name="waktu_deteksi" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar[]" accept="image/*" multiple>
                        <small class="form-text text-muted">Anda dapat mengunggah lebih dari satu gambar.</small>
                    </div>
                    <div class="mb-3">
                        <label for="preview" class="form-label">Preview Gambar</label>
                        <div id="preview" style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('gambar').addEventListener('change', function(event) {
        const previewContainer = document.getElementById('preview');
        previewContainer.innerHTML = ''; // Bersihkan preview sebelumnya
        const files = event.target.files;

        Array.from(files).forEach(file => {
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Preview';
                img.style.maxWidth = '150px';
                img.style.height = 'auto';
                img.style.border = '1px solid #ddd';
                img.style.borderRadius = '10px';
                img.style.padding = '5px';
                previewContainer.appendChild(img);
            };

            reader.readAsDataURL(file);
        });
    });
</script>
