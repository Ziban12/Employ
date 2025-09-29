<?php
include 'config/dbkoneksi.php';
include 'module/barang/modal/ketegori_modal.php';
include 'module/barang/modal/Kategori/otomotif.php';
include 'module/barang/modal/Kategori/fashion.php';
include 'module/barang/modal/Kategori/hendphone.php';
include 'module/barang/modal/Kategori/hobi.php';
include 'module/barang/modal/Kategori/sepatu.php';
include 'module/barang/modal/Kategori/tas.php';
include 'module/barang/modal/keranjang.php';

$read_query = "SELECT * FROM tb_barang WHERE status = 0";

breadcumb($row_size = '0', $caption_parent='', $caption_child ='Employee Information', $dashboard_link = 'pages.php?p=dashboard.php'); 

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
$sqlCount = "SELECT COUNT(*) AS jumlah FROM tb_keranjang";
$stmtCount = sqlsrv_query($conn, $sqlCount);
$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$jumlah_keranjang = $rowCount['jumlah']; 

?>
<img src="assets/login/images/familyMart.png" style="width:250px; margin-left:20px;">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }
        .metric-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            padding: 20px;
        }
        .metric-card h5 {
            font-size: 20px;
        }
        .metric-card .icon {
            font-size: 30px;
        }
        .chart-container {
            height: 200px;
        }
        .progress-bar {
            background-color: #007bff;
        }
          
        body {
            font-family: Arial, sans-serif;
           
            background-color: #f0f0f0;
            margin: 0;
        }
        .calendar-container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .nav-btn {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
        }

        .month-year {
            font-size: 18px;
            font-weight: bold;
        }

        .calendar-body {
            padding: 10px;
        }

        .weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .weekdays div {
            padding: 5px;
        }

        .days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            gap: 5px;
        }

        .day {
            padding: 10px;
            cursor: pointer;
        }

        .day:hover {
            background-color: #f0f0f0;
            border-radius: 4px;
        }

        .day.current-day {
            background-color: #007bff;
            color: white;
            border-radius: 50%;
        }
        .menu-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 20px;
            flex-wrap: wrap;
        }
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 100px;
        }
        .menu-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            border: 1px solid #ddd;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 8px;
        }
        .menu-text {
            font-size: 14px;
            color: #333;
        }
        body {
            font-family: Arial, sans-serif;
        }
        .kategori-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 11fr));
            gap: 20px;
            padding: 20px;
            text-align: center;
        }
        .kategori-item {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .kategori-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body>


<div class="container-fluid mt-4 mx-2 ">
    <!-- Card Container -->
    <?php
$images = ['bg8.jfif'];
$file_path_base = "module/barang/uploads/";
$random_image = $file_path_base . $images[array_rand($images)];
?>

<div class="card " style=" background: url('<?php echo $random_image; ?>') no-repeat center center/cover;">
        <div class="card-body  mx-2 p-10">
            <!-- Bootstrap Carousel untuk Gambar dengan otomatis berganti setiap 3 detik -->
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
  <div class="carousel-indicators">
    <?php
        $images = ['bg6.jfif', 'poster4.jpg','poster5.jfif'];
        $file_path_base = "module/barang/uploads/";
        foreach ($images as $index => $image) {
            $file_path = $file_path_base . htmlspecialchars($image);
            if (file_exists($file_path)) {
                echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="' . $index . '"' . ($index === 0 ? ' class="active" aria-current="true"' : '') . ' aria-label="Slide ' . ($index + 1) . '"></button>';
            }
        }
    ?>
  </div>
  <div class="carousel-inner">
    <?php
        $isFirst = true;
        foreach ($images as $image) {
            $file_path = $file_path_base . htmlspecialchars($image);
            if (file_exists($file_path)) {
                echo '<div class="carousel-item ' . ($isFirst ? 'active' : '') . '">';
                echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 500px; width: auto; object-fit: contain;">';
                echo '<div class="carousel-caption d-none d-md-block">';
              
                echo '</div>';
                echo '</div>';
                $isFirst = false;
            }
        }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
            <!-- Menu Items (inside the card) -->
            <div class="container mt-4">
                <div class="menu-container">
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="menu-text">MiniMart Pilih Lokal</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="menu-text">Pulsa, Tagihan, dan Tiket</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <div class="menu-text">inFashion</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="menu-text">MiniMart Supermarket</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="menu-text">Dikelola MiniMart</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="menu-text">Termurah di MiniMart</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="menu-text">Gratis Ongkir dan Voucher</div>
                    </div>
                    <div class="menu-item">
                        <div class="menu-icon">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <div class="menu-text">MiniMart Barokah</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid custom-container mt-9 mx-99 mb-4  ms-3">
    <a href="pages.php?p=module/barang/modal/detail_modal.php" class="btn btn-outline-primary flex-fill me-2">
    <i class="fa fa-shopping-cart"></i> 
    </a>
    <a href="#" class="btn btn-success btn-sm" id="keranjangButton" data-toggle="modal" data-target="#keranjangModal">
    <i class="bi bi-basket-fill"></i>
    <span id="jumlahKeranjangBadge" class="badge bg-danger">
        <?php echo ($jumlah_keranjang > 0) ? $jumlah_keranjang : ''; ?>
    </span>
</a>
</div>



    <!-- Header Metrics -->
    <div class="row g-3  ms-3"> <!-- Tambahkan gap yang lebih kecil (g-2) untuk jarak antar card -->
        <div class="col-md-3 ">
        <div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #00C0EF;"> <!-- Perbesar max-width -->
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <?php
                        // Query untuk menghitung total mesin
                        $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_barang";
                        $stmtTotal = sqlsrv_query($conn, $queryTotal);
                        $totalMesin = 0;

                        if ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) {
                            $totalMesin = $rowTotal['total_mesin'];
                        }
                        ?>
                        <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalMesin; ?></h5>
                        <p class="card-text" style="font-size: 20px; margin: 0;">Total Barang Tersedia</p>
                    </div>
                    <div  class="ml-auto">
                        <i class="fa fa-shopping-cart" style="font-size: 64px; opacity: 0.5;"></i>
                    </div>
                </div>
                <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                    <a href="pages.php?p=module/cekmesin/md_mesin.php"style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>

    <div class="col-md-3">
    <div class="card text-white mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #FFA500 !important;"> <!-- Warna diubah ke #228B22 dan menambahkan !important -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                <?php
                    // Query untuk menghitung total mesin
                    $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_transaksi";
                    $stmtTotal = sqlsrv_query($conn, $queryTotal);
                    $totalMesin = 0;

                    if ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) {
                        $totalMesin = $rowTotal['total_mesin'];
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalMesin; ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Total Barang Terjual</p>
                </div>
                <div class="ml-auto">
                <i class="fa fa-box" style="font-size: 64px; opacity: 0.5;"></i>
            </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="#" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>



    <div class="col-md-3">
    <div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #3CB371 !important;">
         <!-- Perbesar max-width -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                <?php
                    // Query untuk menghitung total harga dari tb_transaksi
                    $queryHargaTotal = "SELECT SUM(harga_total) AS total_harga FROM tb_transaksi";
                    $stmtHargaTotal = sqlsrv_query($conn, $queryHargaTotal);
                    $totalHarga = 0;

                    // Periksa hasil query
                    if ($stmtHargaTotal && $rowHargaTotal = sqlsrv_fetch_array($stmtHargaTotal, SQLSRV_FETCH_ASSOC)) {
                        $totalHarga = $rowHargaTotal['total_harga'] ?? 0;
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;">RP. <?php echo number_format($totalHarga, 0, ',', '.'); ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Total Harga Transaksi</p>
                </div>
                <div class="ml-auto">
                    <i class="fa fa-dollar-sign" style="font-size: 64px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="#" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
    <?php
$foto = [ 'bac.jfif'];
$file_foto = "module/barang/uploads/";
$random_image = $file_foto . $foto[array_rand($foto)];
?>

<div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background: url('<?php echo $random_image; ?>') no-repeat center center/cover;">
         <!-- Perbesar max-width -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                <div style="margin-top: 9px; font-size: 36px; font-weight: bold;" id="clock"></div>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Jam</p>
                </div>
                <div  class="ml-auto">
                <i class="fa fa-clock" style="font-size: 64px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="#" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
        <!-- Graphs Section -->
        <div class="row">
            <!-- Line Chart -->
            <div class="col-md-6">
                <div class="card p-3  ms-3">
                    <h6>Maps</h6>
                    <div id="googleMap"  width="1000" height="200" class="chart-container">
                        <iframe 
                        src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=Pt Aisin Takaoka Indonesia&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" 
                            width="100%" 
                            height="200" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        
        

            <!-- Pie Chart -->
            <div class="col-md-6">
    <div class="card p-3">
        <div class="row">
            <!-- Barang Terjual -->
            <div class="col-md-6">
    <h6>Barang Terjual</h6>
    <div>
        <?php
            // Query untuk mendapatkan gambar mesin yang terjual
            $queryImages = "SELECT id_transaksi, gambar, nama_barang, harga_total FROM tb_transaksi"; 
            $stmtImages = sqlsrv_query($conn, $queryImages);
        ?>

        <!-- Bootstrap Carousel dengan efek fade -->
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                <?php
                    $isFirst = true;
                    // Loop untuk menampilkan gambar mesin yang terjual dalam carousel
                    while ($rowImage = sqlsrv_fetch_array($stmtImages, SQLSRV_FETCH_ASSOC)) {
                        $file_path = "module/barang/uploads/" . htmlspecialchars($rowImage['gambar']);
                        if (!empty($rowImage['gambar']) && file_exists($file_path)) {
                            echo '<div class="carousel-item' . ($isFirst ? ' active' : '') . '">';
                            echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 150px; width: auto; object-fit: contain;">';
                            echo '<center><h5>' . htmlspecialchars($rowImage['nama_barang']) . '</h5></center>';
                            echo '<div style="display: flex; justify-content: space-between; align-items: center;">';
                            echo '<h6 style="margin: 0;"> Rp.' . htmlspecialchars($rowImage['harga_total']) . '</h6>';
                            echo '</div>';
                            echo '</div>';
                            $isFirst = false;
                        }
                    }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>

            <!-- Barang Tersedia -->
            <div class="col-md-6">
                <h6>Barang Tersedia</h6>
                <div>
                    <?php
                        // Query untuk mendapatkan gambar mesin yang tersedia
                        $queryImages = "SELECT id_barang, gambar, nama_barang, stok FROM tb_barang"; 
                        $stmtImages = sqlsrv_query($conn, $queryImages);
                    ?>

                    <!-- Bootstrap Carousel untuk Gambar dengan otomatis berganti setiap 3 detik -->
                    <div id="machineImagesCarouselActive" class="carousel slide" data-ride="carousel" data-interval="3000">
                        <div class="carousel-inner">
                            <?php
                                $isFirst = true;
                                // Loop untuk menampilkan gambar mesin yang tersedia dalam carousel
                                while ($rowImage = sqlsrv_fetch_array($stmtImages, SQLSRV_FETCH_ASSOC)) {
                                    $file_path = "module/barang/uploads/" . htmlspecialchars($rowImage['gambar']);
                                    if (!empty($rowImage['gambar']) && file_exists($file_path)) {
                                        echo '<div class="carousel-item' . ($isFirst ? ' active' : '') . '">';
                                        echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 150px; width: auto; object-fit: contain;">';
                                        echo '<center><h5>' . htmlspecialchars($rowImage['nama_barang']) . '</h5></center>';
                                        echo '<div style="display: flex; justify-content: space-between; align-items: center;">';
                                        echo '<h5 style="margin: 0;">Stok: ' . htmlspecialchars($rowImage['stok']) . '</h5>';
                                        echo '</div>';
                                        echo '</div>';
                                        $isFirst = false;
                                    }
                                }
                            ?>
                        </div>

                        <a class="carousel-control-prev" href="#machineImagesCarouselActive" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Sebelumnya</span>
                        </a>
                        <a class="carousel-control-next" href="#machineImagesCarouselActive" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Selanjutnya</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar -->
        
    </div>
</div>
<div class="row">
            <!-- Line Chart -->
            <div class="col-md-12">
            <div class="card p-3">
                <h6>KATEGORI</h6>
                <div class="kategori-container">
        <a href="#" class="menu-item" data-toggle="modal" data-target="#hobiModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/dram.jfif" alt="Elektronik">
            <p class="text-dark m-0" style="pointer-events: none;">Hobi & Koleksi</p>
            </div>
        </a>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#hendphoneModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/hpK.jfif" alt="Elektronik">
            <p class="text-dark m-0" style="pointer-events: none;">Hanphone & Aksesoris</p>
            </div>
        </a>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#tasModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/tas.jfif"alt="Elektronik">
            <p class="text-dark m-0" style="pointer-events: none;">Tas Pria</p>
            </div>
        </a>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#fahionModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/kacamata.jfif" alt="Elektronik">
            <p class="text-dark m-0" style="pointer-events: none;">Aksesoris Fashion</p>
            </div>
        </a>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#sepatuModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/sepatu.jfif" alt="Elektronik">
            <p class="text-dark m-0" style="pointer-events: none;">Sepatu Pria</p>
            </div>
        </a>
        <div class="kategori-item">
        <img src="module/barang/uploads/wajah.jfif" alt="Elektronik">
            <p>Perawatan & Kecantikan</p>
        </div>
        <div class="kategori-item">
        <img src="module/barang/uploads/wajan.jfif" alt="Elektronik">
           
            <p>Perlengkapan Rumah</p>
        </div>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#addkategoriModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
                <img src="module/barang/uploads/baju.jfif" alt="Elektronik">
                <p class="text-dark m-0" style="pointer-events: none;">Pakaian Pria</p>
            </div>
        </a>
        <div class="kategori-item">
            <img src="module/barang/uploads/bayi.jfif" alt="Elektronik">
            <p>Ibu & Bayi</p>
        </div>
        <a href="#" class="menu-item" data-toggle="modal" data-target="#otomotifModal" style="text-decoration: none; outline: none;">
            <div class="kategori-item text-center">
            <img src="module/barang/uploads/helm.jfif" alt="Elektronik">
                <p class="text-dark m-0" style="pointer-events: none;">Otomotif</p>
            </div>
        </a>

        
        <div class="kategori-item">
            <img src="module/barang/uploads/tas.jfif" alt="Elektronik" style="max-height: 150px; width: auto; object-fit: contain;">
            <p>Tas Pria</p>
        </div>
        <!-- Tambahkan kategori lainnya di sini -->
    </div>
          </div>
            </div>
                 <div class="row">
                    <div class="col-md-12">
                    <div class="card p-3">
                        <h6>FLASH SALE</h6>
                        <div class="kategori-container">
                        <div class="kategori-item">
                            <img src="module/barang/uploads/dram.jfif" alt="Elektronik">
                            <p>Hobi & Koleksi</p>
                        </div>
                        <div class="kategori-item">
                            <img src="module/barang/uploads/hpK.jfif" alt="Elektronik">
                            <p>Hanphone & Aksesoris</p>
                        </div>
                        <div class="kategori-item">
                            <img src="module/barang/uploads/dram.jfif" alt="Elektronik">
                            <p>Hobi & Koleksi</p>
                        </div>
                        <div class="kategori-item">
                            <img src="module/barang/uploads/hpK.jfif" alt="Elektronik">
                            <p>Hanphone & Aksesoris</p>
                        </div>
                    </div>
                </div>
            </div>
<div  class="container-fluid custom-container mt-4 mx-2  ms-3 " style="max-height: 550px; width: auto; object-fit: contain;">
           
            <div class="calendar-container" style="max-height: 650px; width: auto; object-fit: contain;">
                <div class="calendar-header">
                    <button id="prev-month" class="nav-btn">&lt;</button>
                    <div id="month-year" class="month-year"></div>
                    <button id="next-month" class="nav-btn">&gt;</button>
                </div>
                <div class="calendar-body">
                    <div class="weekdays">
                        <div>Sun</div>
                        <div>Mon</div>
                        <div>Tue</div>
                        <div>Wed</div>
                        <div>Thu</div>
                        <div>Fri</div>
                        <div>Sat</div>
                    </div>
                    <div id="days" class="days"></div>
                </div>
            </div>
        </div>

<script>
        // JavaScript code for dynamic calendar functionality
        const prevMonthBtn = document.getElementById('prev-month');
        const nextMonthBtn = document.getElementById('next-month');
        const monthYearDisplay = document.getElementById('month-year');
        const daysContainer = document.getElementById('days');

        let currentDate = new Date();

        function renderCalendar(date) {
            const year = date.getFullYear();
            const month = date.getMonth();

            // Set the month and year display
            monthYearDisplay.textContent = `${date.toLocaleString('default', { month: 'long' })} ${year}`;

            // Clear the previous days
            daysContainer.innerHTML = '';

            // Get the first day of the month and the number of days in the month
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const firstDayIndex = firstDay.getDay();
            const totalDaysInMonth = lastDay.getDate();

            // Add empty days for the start of the month
            for (let i = 0; i < firstDayIndex; i++) {
                const emptyCell = document.createElement('div');
                daysContainer.appendChild(emptyCell);
            }

            // Add the days of the month
            for (let day = 1; day <= totalDaysInMonth; day++) {
                const dayCell = document.createElement('div');
                dayCell.textContent = day;
                dayCell.classList.add('day');

                // Highlight the current day
                if (
                    day === currentDate.getDate() &&
                    month === currentDate.getMonth() &&
                    year === currentDate.getFullYear()
                ) {
                    dayCell.classList.add('current-day');
                }

                daysContainer.appendChild(dayCell);
            }
        }

        function changeMonth(offset) {
            currentDate.setMonth(currentDate.getMonth() + offset);
            renderCalendar(currentDate);
        }

        // Event listeners for navigation buttons
        prevMonthBtn.addEventListener('click', () => changeMonth(-1));
        nextMonthBtn.addEventListener('click', () => changeMonth(1));

        // Initial render
        renderCalendar(currentDate);
    </script>
<script>
    function updateClock() {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
</body>

</html>
