<?php
// Perbaiki path untuk koneksi database
$dbPath = __DIR__ . '/../../../config/dbkoneksi3.php';
if (file_exists($dbPath)) {
    include $dbPath;
} else {
    die("Error: File konfigurasi database tidak ditemukan di $dbPath");
}
?>
<div class="modal fade" id="addTarget" tabindex="-1" aria-labelledby="addTargetLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <form method="POST" enctype="multipart/form-data" action="module/monitoring/action/ac_create_target.php">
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
                                <label for="target" class="form-label">Target</label>
                                <input type="number" class="form-control" id="target" name="target" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                        <div class="mb-3">
    <label for="bulan" class="form-label">Tanggal</label>
    <input type="date" class="form-control" id="bulan" name="bulan" value="<?php echo date('Y-m-d'); ?>" required>
</div>

                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_cutomer" class="form-label">Nama Pelanggan</label>
                            <select class="form-control" id="id_cutomer" name="id_cutomer" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php
                                if (isset($conn)) {
                                    $query = "SELECT id_cutomer, NamaPelanggan FROM CustomerData"; // ✅ Gunakan `id_cutomer`
                                    $result = sqlsrv_query($conn, $query);

                                    if ($result) {
                                        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                                            echo "<option value='{$row['id_cutomer']}' data-namapelanggan='{$row['NamaPelanggan']}'>{$row['NamaPelanggan']}</option>";
                                        }
                                    } else {
                                        echo "<option value=''>Gagal mengambil data pelanggan</option>";
                                    }
                                } else {
                                    echo "<option value=''>Koneksi database tidak tersedia</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Input Hidden untuk menyimpan Nama Pelanggan -->
                    <input type="hidden" id="NamaPelanggan" name="NamaPelanggan">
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
document.getElementById("id_cutomer").addEventListener("change", function() {
    var selectedOption = this.options[this.selectedIndex];
    var namaPelanggan = selectedOption.getAttribute("data-namapelanggan");
    document.getElementById("NamaPelanggan").value = namaPelanggan;
});
</script>
