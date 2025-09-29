<?php
include 'config/dbkoneksi.php';
include 'module/barang/modal/create_modal.php';
include 'module/barang/modal/resibarang_modal.php';
include 'module/barang/modal/edit_modal.php';
include 'module/barang/action/md_delete.php';
breadcumb($row_size = '0', $caption_parent='Data Chekout Barang', $caption_child ='Data Mesin Informasion', $dashboard_link = 'pages.php?p=md_mesin.php'); 

// Query untuk membaca data dari database tb_transaksi
$sqlTransaksi = "SELECT * FROM tb_transaksi";
$stmtTransaksi = sqlsrv_query($conn, $sqlTransaksi);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Data Transaksi</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0;">
    <link rel="icon" type="ico" href="assets/login/images/icon/favicon.ico">
    <link rel="stylesheet" href="assets/support/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" type="text/css" href="assets/custom-style.css">
    <link href="DataTables/datatables.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/support/sweetalert2/sweetalert2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid chart-box mt-1 mx-2" style="margin-right: 10px;">
    <main role="main" class="col-md-12"> 
        <h1 class="mt-4">Data Transaksi</h1>
       
        <!-- Tabel untuk menampilkan data transaksi -->
        <table id="dataTables" class="table table-striped table-bordered mt-4 display">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pembeli</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Stok</th>
                    <th>Alamat</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Total Harga</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            while ($rowTransaksi = sqlsrv_fetch_array($stmtTransaksi, SQLSRV_FETCH_ASSOC)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($rowTransaksi['nama']); ?></td>
                    <td><?php echo htmlspecialchars($rowTransaksi['nama_barang']); ?></td>
                    <td><?php echo htmlspecialchars($rowTransaksi['jumlah']); ?></td>
                    <td><?php echo htmlspecialchars($rowTransaksi['stok']); ?></td>
                    <td><?php echo htmlspecialchars($rowTransaksi['alamat']); ?></td>
                    <td><?php echo 'Rp ' . number_format($rowTransaksi['harga'], 0, ',', '.') . ',00'; ?></td>
                    <td>
                    <?php
                    $images = explode(',', htmlspecialchars($rowTransaksi['gambar']));
                    if (count($images) > 0 && !empty($images[0])) { ?>
                        <div id="carousel-<?php echo $rowTransaksi['id_barang']; ?>" class="carousel slide" data-ride="carousel" data-interval="false">
                            <div class="carousel-inner">
                                <?php foreach ($images as $index => $image) {
                                    $file_path = "module/barang/uploads/" . trim($image);
                                    ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <?php if (file_exists($file_path)) { ?>
                                            <img src="<?php echo $file_path; ?>" class="d-block w-100" alt="Gambar Barang" style="max-height: 100px; object-fit: contain;">
                                        <?php } else { ?>
                                            <span>Gambar tidak ditemukan</span>
                                        <?php } ?>
                                    </div>
                                <?php } ?>
                            </div>
                            <a class="carousel-control-prev" href="#carousel-<?php echo $rowTransaksi['id_barang']; ?>" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carousel-<?php echo $rowTransaksi['id_barang']; ?>" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    <?php } else { ?>
                        <span>Tidak ada gambar</span>
                    <?php } ?>
                    </td>
                    <td><?php echo 'Rp ' . number_format($rowTransaksi['harga_total'], 0, ',', '.') . ',00'; ?></td>
                    <td>
                        <?php 
                        $statusText = ($rowTransaksi['status'] == 0) ? 'Belum Terkirim' : 'Terkirim ✔️';
                        $buttonClass = ($rowTransaksi['status'] == 0) ? 'btn-danger' : 'btn-success';
                        $newStatus = ($rowTransaksi['status'] == 0) ? 1 : 0;
                        $isDisabled = ($rowTransaksi['status'] == 1) ? 'disabled' : ''; 
                        ?>

                        <button id="statusBtn-<?php echo $rowTransaksi['id_transaksi']; ?>" 
                                class="btn <?php echo $buttonClass; ?>" 
                                onclick="updateStatus(<?php echo $rowTransaksi['id_transaksi']; ?>, <?php echo $newStatus; ?>)"
                                <?php echo $isDisabled; ?>>
                            <?php echo $statusText; ?>
                        </button>

                        <button id="resiBtn-<?php echo $rowTransaksi['id_transaksi']; ?>" 
                                class="btn btn-info btn-sm" 
                                data-toggle="modal" 
                                data-target="#resiModal-<?php echo $rowTransaksi['id_transaksi']; ?>" 
                                style="display: <?php echo ($rowTransaksi['status'] == 1) ? 'inline-block' : 'none'; ?>;">
                            Lihat Resi
                        </button>
                    </td>
                </tr>
            <?php
            }
            ?>
            </tbody>
        </table>
        <a href="pages.php?p=module/barang/md_shopee.php" class="btn btn-outline-primary flex-fill me-2">
            Kembali
        </a>
        
    </main>
</div>

<!-- Tambahkan script DataTables -->
<script>
    $(document).ready(function() {
        $('#dataTables').DataTable();
    });
</script>


<!-- Modal untuk setiap transaksi -->


<!-- Tambahkan Script untuk Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script>
    function updateStatus(id_transaksi, newStatus) {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'module/barang/action/md_update_status.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (xhr.status == 200) {
            var button = document.getElementById('statusBtn-' + id_transaksi);
            var resiButton = document.getElementById('resiBtn-' + id_transaksi);

            if (newStatus == 0) {
                button.classList.remove('btn-success');
                button.classList.add('btn-danger');
                button.textContent = 'Belum Terkirim';
                button.disabled = false; // Aktifkan kembali jika status diubah ke "Belum Terkirim"
                resiButton.style.display = 'none';
            } else {
                button.classList.remove('btn-danger');
                button.classList.add('btn-success');
                button.textContent = 'Terkirim ✔️';
                button.disabled = true; // Nonaktifkan tombol status setelah terkirim
                resiButton.style.display = 'inline-block';

                // Memastikan modal bisa dibuka langsung setelah tombol muncul
                resiButton.setAttribute('data-toggle', 'modal');
                resiButton.setAttribute('data-target', '#resiModal-' + id_transaksi);
            }
        } else {
            alert('Gagal memperbarui status.');
        }
    };
    xhr.send('id_transaksi=' + id_transaksi + '&status=' + newStatus);
}

    
</script>


<footer class="footer mt-auto py-3 bg-light text-center chart-box">
    <div class="container">
        <span class="text-muted">Copyright &copy; 2025 PT. AT Indonesia</span>
    </div>
</footer>
</body>
</html>
