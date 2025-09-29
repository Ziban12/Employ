<?php
breadcumb($row_size = '0', $caption_parent = 'Data Casting', $caption_child = 'Data Mesin Informasi', $dashboard_link = 'pages.php?p=md_mesin.php');
include 'config/dbkoneksi4.php';
include 'module/identivikasi/modal/modal_create.php';

// Cek jika ada pesan dari session dan tampilkan SweetAlert
if (isset($_SESSION['status']) && isset($_SESSION['message'])) {
    $status = $_SESSION['status'];
    $message = $_SESSION['message'];

    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '" . ($status == 'success' ? 'Berhasil!' : 'Gagal!') . "',
                text: '$message',
                icon: '" . ($status == 'success' ? 'success' : 'error') . "',
                confirmButtonText: 'OK'
            });
        });
    </script>";

    unset($_SESSION['status']);
    unset($_SESSION['message']);
}
?>
<body>
    <div class="container-fluid chart-box mt-1 mx-2">
        <main role="main" class="col-md-12">

        <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
        <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addditektorModal">
                    <i class="fa fa-plus"></i> Tambah
                </a>
        </div>
        
        <div class="table-responsive">
            <table id="dataTables" class="table table-striped table-bordered mt-5">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Type Product</th>
                        <th>Status</th>
                        <th>Total Product</th>
                        <th>Product Sesuai</th>
                        <th>Product Tidak Sesuai</th>
                        <th>Waktu Deteksi</th>
                        <th>Gambar</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query untuk mengambil data dari tabel tb_DeteksiProduk
                    $query = "SELECT TOP (1000) ID, TypeProduct, Status, TotalProduct, ProductSesuai, ProductTidakSesuai, WaktuDeteksi, Gambar 
                              FROM tb_DeteksiProduk ORDER BY ID DESC";
                    $stmtBarang = sqlsrv_query($conn, $query);

                    if ($stmtBarang === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }

                    $no = 1;
                    while ($row = sqlsrv_fetch_array($stmtBarang, SQLSRV_FETCH_ASSOC)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['TypeProduct']); ?></td>
                            <td><?php echo htmlspecialchars($row['Status']); ?></td>
                            <td><?php echo htmlspecialchars($row['TotalProduct']); ?></td>
                            <td><?php echo htmlspecialchars($row['ProductSesuai']); ?></td>
                            <td><?php echo htmlspecialchars($row['ProductTidakSesuai']); ?></td>
                            <td><?php echo htmlspecialchars($row['WaktuDeteksi']); ?></td>
                            <td>
    <?php if (!empty($row['Gambar'])): ?>
        <?php
        $gambar_files = explode(',', $row['Gambar']); // Jika ada lebih dari satu gambar
        foreach ($gambar_files as $gambar) {
            $gambar_path = "module/barang/uploads/" . trim($gambar); // Pastikan path benar
            echo "<img src='$gambar_path' width='100' style='margin-right: 5px;'>";
        }
        ?>
    <?php endif; ?>
</td>

                            <td>
                                <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editcasting"
                                    data-id="<?php echo htmlspecialchars($row['ID']); ?>"
                                    data-typeproduct="<?php echo htmlspecialchars($row['TypeProduct']); ?>"
                                    data-status="<?php echo htmlspecialchars($row['Status']); ?>"
                                    data-totalproduct="<?php echo htmlspecialchars($row['TotalProduct']); ?>"
                                    data-productsesuai="<?php echo htmlspecialchars($row['ProductSesuai']); ?>"
                                    data-producttidaksesui="<?php echo htmlspecialchars($row['ProductTidakSesuai']); ?>"
                                    data-waktudeteksi="<?php echo htmlspecialchars($row['WaktuDeteksi']); ?>"
                                    data-gambar="<?php echo htmlspecialchars($row['Gambar']); ?>">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

<script>
    $(document).ready(function () {
        $('#editcasting').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var modal = $(this);

            function setInputValue(inputId, data) {
                modal.find(inputId).val(data ? data : ''); 
            }

            setInputValue('#editTypeProduct', button.data('typeproduct'));
            setInputValue('#editStatus', button.data('status'));
            setInputValue('#editTotalProduct', button.data('totalproduct'));
            setInputValue('#editProductSesuai', button.data('productsesuai'));
            setInputValue('#editProductTidakSesuai', button.data('producttidaksesui'));
            setInputValue('#editWaktuDeteksi', button.data('waktudeteksi'));
            setInputValue('#editGambar', button.data('gambar'));
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#dataTables').DataTable();
    });
</script>
</body>
</html>