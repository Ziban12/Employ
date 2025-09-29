<?php
if (!isset($_SESSION)) {
    session_start();
}

include 'config/dbkoneksi.php';
include 'module/barang/modal/create_modal.php';
include 'module/barang/modal/edit_modal.php';
include 'module/barang/modal/keranjang.php';
include 'module/barang/action/md_delete.php';

breadcumb($row_size = '0', $caption_parent = 'Data Barang', $caption_child = 'Data Mesin Informasion', $dashboard_link = 'pages.php?p=md_mesin.php'); 

// Query untuk menghitung jumlah transaksi dengan status 'belum terkirim' (status = 0)
$queryTransaksi = "SELECT COUNT(*) AS jumlah_baru FROM tb_transaksi WHERE status = 0";
$stmtTransaksi = sqlsrv_query($conn, $queryTransaksi);

// Pastikan query berhasil
if ($stmtTransaksi === false) {
    die(print_r(sqlsrv_errors(), true)); // Tampilkan error jika query gagal
}

// Ambil jumlah transaksi baru
$rowTransaksi = sqlsrv_fetch_array($stmtTransaksi, SQLSRV_FETCH_ASSOC);
$jumlah_baru = $rowTransaksi['jumlah_baru'];

// Query untuk mengambil semua data dari tabel tb_barang
$read_query = "SELECT * FROM tb_barang";
$stmtBarang = sqlsrv_query($conn, $read_query);

// Pastikan query berhasil
if ($stmtBarang === false) {
    die(print_r(sqlsrv_errors(), true)); // Tampilkan error jika query gagal
}

// Ambil jumlah item di keranjang dari session
if (!isset($_SESSION['jumlah_keranjang'])) {
    $_SESSION['jumlah_keranjang'] = 0; // Inisialisasi jumlah keranjang jika belum ada
}
$jumlah_keranjang = $_SESSION['jumlah_keranjang'];

?>

<!-- Tambahkan library SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
// Tampilkan notifikasi jika ada transaksi baru
if ($jumlah_baru > 0) {
    echo "<script>
            Swal.fire({
                title: 'Pemberitahuan!',
                text: 'Ada {$jumlah_baru} transaksi baru yang belum dikirim.',
                icon: 'info',
                timer: 3000,
                showConfirmButton: false
            });
          </script>";
}

// Tampilkan notifikasi jumlah item di keranjang
if ($jumlah_keranjang > 0) {
    echo "<script>
            Swal.fire({
                title: 'Keranjang Belanja!',
                text: 'Ada {$jumlah_keranjang} item di keranjang Anda.',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            });
          </script>";
}

// Tampilkan notifikasi sukses/error dari session (misalnya setelah penghapusan item)
if (isset($_SESSION['success'])) {
    echo "<script>
            Swal.fire({
                title: 'Berhasil!',
                text: '{$_SESSION['success']}',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
          </script>";
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo "<script>
            Swal.fire({
                title: 'Error!',
                text: '{$_SESSION['error']}',
                icon: 'error'
            });
          </script>";
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0;">
    <title>Read Data</title>
    
    <!-- External CSS -->
    <link rel="icon" type="ico" href="assets/login/images/icon/favicon.ico">
    <link rel="stylesheet" href="assets/support/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" type="text/css" href="assets/custom-style.css">
    <link href="DataTables/datatables.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/7.33.1/sweetalert2.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
</head>

<body>
    <div class="container-fluid chart-box mt-1 mx-2">
        <main role="main" class="col-md-12">
            <!-- Filter Status Mesin -->
            <label for="statusFilter">Filter Status Mesin:</label>
            <div class="d-flex align-items-center gap-3 mb-3">
                <!-- Radio Buttons -->
                <div class="d-flex align-items-center gap-2">
                    <input type="radio" id="all" name="status" value="all" onchange="filterStatus()" 
                        <?php echo (isset($_GET['status']) && $_GET['status'] == 'all') ? 'checked' : ''; ?>>
                    <label for="all" class="me-3">All</label>

                    <input type="radio" id="statusAktif" name="status" value="aktif" onchange="filterStatus()" 
                        <?php echo (isset($_GET['status']) && $_GET['status'] == 'aktif') ? 'checked' : ''; ?>>
                    <label for="statusAktif" class="me-3">AKTIF</label>

                    <input type="radio" id="statusTidakAktif" name="status" value="tidak_aktif" onchange="filterStatus()" 
                        <?php echo (isset($_GET['status']) && $_GET['status'] == 'tidak_aktif') ? 'checked' : ''; ?>>
                    <label for="statusTidakAktif" class="me-3">TIDAK AKTIF</label>
                </div>
            </div>

                            <div class="d-flex justify-content-end align-items-center gap-2 mb-7">
                                <!-- Tombol Tambah -->
                                <a href="pages.php?p=module/barang/chekout.php" class="btn btn-outline-primary flex-fill me-2">
                    <i class="bi bi-cart"></i> Chekout
                    <?php if ($jumlah_baru > 0): ?>
                        <span class="badge bg-danger"><?php echo $jumlah_baru; ?></span>
                    <?php endif; ?>
                </a>

                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addBarangModal">
                    <i class="fa fa-plus"></i> Tambah
                </a>
                    <!-- Tombol Export Excel -->
                    <form id="exportForm" action="module/barang/action/md_export_pdf.php" method="POST">
                <button type="submit" id="exportPdf" class="btn btn-danger btn-sm">
                    <i class="fa fa-file-pdf"></i> Export PDF
                </button>
            </form>


                <form id="exportForm" action="module/barang/action/md_export_excel.php" method="POST">
                    <button type="submit" id="exportExcel" class="btn btn-primary btn-sm">
                        <i class="fa fa-file-excel"></i> Export Excel
                    </button>
                </form>
                <a href="pages.php?p=module/barang/modal/detail_modal.php" class="btn btn-success btn-sm">
                    <i class="fa fa-shopping-cart"></i> Order
                </a>
                <?php


// Hitung jumlah item dalam keranjang
$sqlCount = "SELECT COUNT(*) AS jumlah FROM tb_keranjang";
$stmtCount = sqlsrv_query($conn, $sqlCount);
$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$jumlah_keranjang = $rowCount['jumlah']; 
?>

<a href="#" class="btn btn-warning btn-sm" id="keranjangButton" data-toggle="modal" data-target="#keranjangModal">
    <i class="bi bi-basket-fill"></i>
    <span id="jumlahKeranjangBadge" class="badge bg-danger">
        <?php echo ($jumlah_keranjang > 0) ? $jumlah_keranjang : ''; ?>
    </span>
</a>


            </div>

            <table id="dataTables" class="table table-striped table-bordered mt-4">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Barang</th>
                        <th>Keterangan</th>
                        <th>Stok</th>
                        <th>Daerah</th>
                        <th>Tanggal</th>
                        <th>Gambar</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = sqlsrv_fetch_array($stmtBarang, SQLSRV_FETCH_ASSOC)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td><?php echo 'Rp ' . number_format($row['harga'], 0, ',', '.') . ',00'; ?></td>
                        <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                        <td><?php echo htmlspecialchars($row['stok']); ?></td>
                        <td><?php echo htmlspecialchars($row['daerah']); ?></td>
                        <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                        <td>
                            <?php
                            // Misalkan gambar disimpan sebagai string dipisahkan oleh koma
                            $images = explode(',', htmlspecialchars($row['gambar']));
                            if (!empty($images[0])) { ?>
                                <div id="carousel-<?php echo $row['id_barang']; ?>" class="carousel slide" data-ride="carousel" data-interval="false">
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
                                    <a class="carousel-control-prev" href="#carousel-<?php echo $row['id_barang']; ?>" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="carousel-control-next" href="#carousel-<?php echo $row['id_barang']; ?>" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                            <?php } else { ?>
                                <span>Tidak ada gambar</span>
                            <?php } ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editBarangModal"
                                data-id_barang="<?php echo $row['id_barang']; ?>"
                                data-nama_barang="<?php echo htmlspecialchars($row['nama_barang']); ?>"
                                data-keterangan="<?php echo htmlspecialchars($row['keterangan']); ?>"
                                data-stok="<?php echo htmlspecialchars($row['stok']); ?>"
                                data-daerah="<?php echo htmlspecialchars($row['daerah']); ?>"
                                data-harga="<?php echo htmlspecialchars($row['harga']); ?>"
                                data-tanggal="<?php echo htmlspecialchars($row['tanggal']); ?>"
                                data-gambar="<?php echo htmlspecialchars($row['gambar']); ?>">
                                Edit
                            </button>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="delete_id" value="<?php echo $row['id_barang']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light text-center chart-box">
        <div class="container">
            <span class="text-muted">Copyright &copy; 2025 PT. AT Indonesia</span>
        </div>
    </footer>

    <!-- External JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

    <script>
        // Mengisi data ke modal edit
        $('#editBarangModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Tombol yang diklik
            var id = button.data('id_barang');
            var nama = button.data('nama_barang');
            var keterangan = button.data('keterangan');
            var stok = button.data('stok');
            var daerah = button.data('daerah');
            var harga = button.data('harga');
            var tanggal = button.data('tanggal');
            var gambar = button.data('gambar');

            // Isi data ke form di modal
            $('#editIdBarang').val(id);
            $('#editNamaBarang').val(nama);
            $('#editketerangan').val(keterangan);
            $('#editstok').val(stok);
            $('#editdaerah').val(daerah);
            $('#editHargaBarang').val(harga);
            $('#editTanggal').val(tanggal);

            // (Opsional) Tambahkan preview gambar
            if (gambar) {
                $('#editGambarPreview').attr('src', 'module/barang/uploads/' + gambar).show();
            } else {
                $('#editGambarPreview').hide();
            }
        });
        document.getElementById("btnSaveData").addEventListener("click", function () {
    const gambar = document.getElementById("editGambarPreview").src;

    // Split gambar jika ada lebih dari satu
    const gambarList = gambar.includes(",") ? gambar.split(",") : [gambar];

    // Hapus isi carousel sebelumnya
    const carouselInner = document.querySelector(".carousel-inner");
    const carouselIndicators = document.querySelector(".carousel-indicators");
    carouselInner.innerHTML = "";
    carouselIndicators.innerHTML = "";

    gambarList.forEach((src, index) => {
        // Tambahkan indikator
        const indicator = document.createElement("li");
        indicator.setAttribute("data-bs-target", "#carouselExample");
        indicator.setAttribute("data-bs-slide-to", index);
        if (index === 0) indicator.classList.add("active");
        carouselIndicators.appendChild(indicator);

        // Tambahkan gambar ke carousel
        const item = document.createElement("div");
        item.classList.add("carousel-item");
        if (index === 0) item.classList.add("active");

        const img = document.createElement("img");
        img.src = src.trim();
        img.className = "d-block w-100";
        img.style.maxHeight = "100px";
        img.style.objectFit = "contain";

        item.appendChild(img);
        carouselInner.appendChild(item);
    });

    // Buka modal
    $("#addpembelian").modal("show");
});

    </script>
  
</body>

</html>
