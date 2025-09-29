<div class="modal fade" id="keranjangModal" tabindex="-1" aria-labelledby="keranjangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="text-lg font-semibold">Shopping Cart</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'config/dbkoneksi.php';
                        $sqlCart = "SELECT * FROM tb_keranjang";
                        $stmtCart = sqlsrv_query($conn, $sqlCart);

                        if ($stmtCart === false) {
                            echo "<tr><td colspan='6'>Gagal mengambil data keranjang!</td></tr>";
                        } else {
                            $no = 1;
                            $totalHarga = 0; // Variabel untuk menyimpan total harga

                            while ($row = sqlsrv_fetch_array($stmtCart, SQLSRV_FETCH_ASSOC)) {
                                $totalHarga += $row['harga']; // Menambahkan harga ke total

                                echo "<tr>
                                <td>{$no}</td>
                                <td>{$row['nama_barang']}</td>
                                <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                <td>{$row['stok']}</td>
                                <td><img src='{$row['gambar']}' alt='Gambar' width='50'></td>
                                <td>
                                    <form method='POST' action='module/barang/action/md_delete_keranjang.php'>
                                        <input type='hidden' name='delete_id' value='{$row['id_keranjang']}'>
                                        <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                                    </form>
                                </td>
                              </tr>";
                        $no++;
                        
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><strong>Total Harga: <span style="color: orange;">Rp <?= number_format($totalHarga, 0, ',', '.') ?></span></strong></h5>
                <div>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="window.print();">Cetak Label</button>
                </div>
            </div>
        </div>
    </div>
</div>
