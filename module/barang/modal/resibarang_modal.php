<?php
include 'config/dbkoneksi.php';
$sqlTransaksi = "SELECT * FROM tb_transaksi";
$stmtTransaksi = sqlsrv_query($conn, $sqlTransaksi);

while ($rowTransaksi = sqlsrv_fetch_array($stmtTransaksi, SQLSRV_FETCH_ASSOC)) {
    // Menampilkan modal hanya jika status transaksi adalah 1 (terkirim)
    if ($rowTransaksi['status'] == 1) {
?>
    <!-- Modal untuk melihat resi -->
    <div class="modal fade" id="resiModal-<?php echo $rowTransaksi['id_transaksi']; ?>" tabindex="-1" role="dialog" aria-labelledby="resiModalLabel-<?php echo $rowTransaksi['id_transaksi']; ?>" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resiModalLabel-<?php echo $rowTransaksi['id_transaksi']; ?>">Label Pengiriman - Resi #<?php echo $rowTransaksi['id_transaksi']; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <!-- Simulasi Label Pengiriman -->
                    <div class="border p-3" style="border: 2px solid black; text-align: left;">
                        <h4 style="border-bottom: 1px solid black; padding-bottom: 5px;">MiniMart EXPRESS MAIL</h4>
                        <p><strong>Nomor Resi:</strong> <?php echo htmlspecialchars($rowTransaksi['id_transaksi']); ?></p>
                        <p><strong>Alamat Pengiriman:</strong> <?php echo htmlspecialchars($rowTransaksi['alamat']); ?></p>
                        <p><strong>Penerima:</strong> <?php echo htmlspecialchars($rowTransaksi['nama']); ?></p>
                        <p><strong>Barang:</strong> <?php echo htmlspecialchars($rowTransaksi['nama_barang']); ?></p>
                        <p><strong>Jumlah:</strong> <?php echo htmlspecialchars($rowTransaksi['jumlah']); ?></p>
                        <p><strong>Total Harga:</strong> Rp <?php echo number_format($rowTransaksi['harga_total'], 0, ',', '.'); ?></p>
                        
                        <!-- Barcode (Menggunakan Nomor Resi) -->
                        <div class="text-center">
                            <img src="https://barcode.tec-it.com/barcode.ashx?data=<?php echo urlencode($rowTransaksi['id_transaksi']); ?>&code=Code128" alt="Barcode" />
                        </div>
                    </div>
                    
                    <!-- Menampilkan gambar barang jika ada -->
                   
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="window.print();">Cetak Label</button>
                </div>
            </div>
        </div>
    </div>
<?php 
    }
} 
?>
