<div class="modal fade" id="addBarangModal" tabindex="-1" aria-labelledby="addBarangModalLabel" aria-hidden="true">
<div class="modal-dialog modal-xl"> <!-- Tambahkan kelas modal-xl untuk memperlebar modal -->
        <form method="POST" enctype="multipart/form-data" action="module/barang/action/md_create.php">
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
                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan Barang</label>
                                <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Masukkan keterangan" required>
                            </div>
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok Barang</label>
                                <input type="text" class="form-control" id="stok" name="stok" placeholder="Masukkan stok" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="daerah" class="form-label">Daerah Barang</label>
                                <input type="text" class="form-control" id="daerah" name="daerah" placeholder="Masukkan daerah" required>
                            </div>
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga Barang</label>
                                <input type="text" class="form-control" id="harga" name="harga" placeholder="Masukkan harga" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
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
                img.style.maxWidth = '150px'; // Perbesar ukuran gambar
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

