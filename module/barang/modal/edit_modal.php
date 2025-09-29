<!-- Modal Edit Barang -->
<div class="modal fade" id="editBarangModal" tabindex="-1" role="dialog" aria-labelledby="editBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="module/barang/action/md_edit.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editBarangModalLabel">Edit Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="editIdBarang" name="id_barang">
                    <div class="form-group">
                        <label for="editNamaBarang">Nama Barang</label>
                        <input type="text" class="form-control" id="editNamaBarang" name="nama_barang" required>
                    </div>
                    <div class="form-group">
                        <label for="editketerangan">Keterangan</label>
                        <input type="text" class="form-control" id="editketerangan" name="keterangan" required>
                    </div>
                    <div class="form-group">
                        <label for="editstok">Stok</label>
                        <input type="number" class="form-control" id="editstok" name="stok" required>
                    </div>
                    <div class="form-group">
                        <label for="editdaerah">Daerah</label>
                        <input type="text" class="form-control" id="editdaerah" name="daerah" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editHargaBarang">Harga Barang</label>
                        <input type="number" class="form-control" id="editHargaBarang" name="harga" required>
                    </div>
                    <div class="form-group">
                        <label for="editTanggal">Tanggal</label>
                        <input type="date" class="form-control" id="editTanggal" name="tanggal" required>
                    </div>
                    <div class="form-group">
    <label for="editGambar">Upload Gambar</label>
    <input type="file" class="form-control" id="editGambar" name="gambar[]" multiple>
    
    <!-- Preview Gambar -->
    <div id="editGambarPreviewContainer"></div>
    
    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
</div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
