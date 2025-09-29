<?php
include 'config/dbkoneksi.php';
include 'module/barang/md_pembelian.php';
$read_query = "SELECT * FROM tb_barang WHERE status = 0";
breadcumb($row_size = '0', $caption_parent='Pembelian Barang', $caption_child ='Employee Information', $dashboard_link = 'pages.php?p=detail.php'); 
if (isset($_SESSION['status'])) {
    $status = $_SESSION['status'];
    $message = $_SESSION['message'];

    // Display SweetAlert based on the session status
    if ($status == 'success') {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js'></script>
        <script>
            Swal.fire({
                title: 'Berhasil Di Chekout!',
                text: '$message',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>";
    } elseif ($status == 'error') {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js'></script>
        <script>
            Swal.fire({
                title: 'Gagal!',
                text: '$message',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    }

    // Clear the status and message after displaying
    unset($_SESSION['status']);
    unset($_SESSION['message']);
}

?>
<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet">

<a  href="pages.php?p=module/barang/md_shopee.php" class="btn btn-outline-primary flex-fill me-2">
<i class="bi bi-arrow-undo"></i>
Kembali
    </a>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 20px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .card img {
            width: 100%;
            height: auto;
        }
        .card-body {
            padding: 15px;
        }
        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
        }
        .card-text {
            margin: 10px 0;
            font-size: 0.9rem;
            color: #555;
        }
        .price {
            font-size: 1.2rem;
            color: #e63946;
            font-weight: bold;
        }
        .discount {
            font-size: 0.8rem;
            color: #555;
            text-decoration: line-through;
        }
        .badge {
            font-size: 0.8rem;
            background-color: #f8d7da;
            color: #721c24;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .custom-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .badge-success {
    background-color: #28a745; /* Warna hijau */
    color: white; /* Warna teks */
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 0.8rem;
}
.qr-code {
    width: 100px; /* Atur ukuran lebar sesuai kebutuhan */
    height: auto; /* Agar proporsi tetap terjaga */
}


.card {
    position: relative;
    border: 2px solid orange; /* Border list oranye */
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.hover-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background-color: rgba(255, 165, 0, 0.7); /* Warna oranye lebih transparan */
    color: white;
    text-align: center;
    padding: 10px;
    font-size: 0.9rem;
    transform: translateY(100%);
    transition: transform 0.3s ease-in-out;
}

.card:hover .hover-content {
    transform: translateY(0);
}

.card-title {
    font-size: 1.rem;
    font-weight: bold;
    color: black; /* Judul kartu berwarna oranye */
}

.card-text {
    color: #555; /* Warna teks biasa */
}

.price {
    color: #e63946; /* Harga tetap merah */
    font-weight: bold;
}

.discount {
    text-decoration: line-through;
    color: #999; /* Diskon abu-abu */
}

    </style>
</head>
<body>
<div class="container-fluid custom-container mt-4 mx-8">
    <img class="banner-image" src="https://cf.shopee.co.id/file/id-11134258-7rasi-m4srdxq8cp0841" alt="Banner" style="width: 100%; height: auto;">

    <!-- Dropdown Filter -->
    <div class="row mt-3">
        <div class="col-md-3">
            <select id="filterharga" class="form-select">
                <option value="default">Pilih Harga</option>
                <option value="harga_desc">Harga Tertinggi</option>
                <option value="harga_asc">Harga Terendah</option>
            </select>
        </div>
        <div class="col-md-3">
            <select id="filterstok" class="form-select">
                <option value="default">Pilih Stok</option>
                <option value="stok_desc">Stok Terbanyak</option>
                <option value="stok_asc">Stok Paling Sedikit</option>
            </select>
        </div>
    </div>

    <div class="row mt-3" id="productList">
        <?php
        include 'config/dbkoneksi.php';

        // Default Query (Tanpa Filter)
        $orderBy = "id_barang"; 

        // Cek apakah ada filter dari GET
        if (isset($_GET['filter'])) {
            if ($_GET['filter'] == "harga_desc") {
                $orderBy = "harga DESC";
            } elseif ($_GET['filter'] == "harga_asc") {
                $orderBy = "harga ASC"; // Tambahkan filter harga terendah
            } elseif ($_GET['filter'] == "stok_desc") {
                $orderBy = "stok DESC";
            } elseif ($_GET['filter'] == "stok_asc") {
                $orderBy = "stok ASC";
            }
        }

        // Query untuk mendapatkan data produk dengan filter
        $query = "SELECT * FROM tb_barang ORDER BY $orderBy";
        $stmt = sqlsrv_query($conn, $query);

        // Cek apakah query berhasil
        if ($stmt === false) {
            die(print_r(sqlsrv_errors(), true));
        }

        // Fungsi untuk format Rupiah
        function formatRupiah($angka) {
            return 'Rp ' . number_format($angka, 0, ',', '.');
        }

        // Looping untuk menampilkan data produk
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Ambil gambar dari database, yang dipisahkan koma
            $gambar_list = explode(',', $row['gambar']); 
            $file_path_base = 'module/barang/uploads/';
            
            // Mulai div card
            echo "<div class='col-md-2 mt-4'>";
            echo "<div class='card'>";

            // Mulai carousel (untuk gambar-gambar)
            echo "<div id='carousel{$row['id_barang']}' class='carousel slide' data-bs-ride='carousel'>";
            echo "<div class='carousel-inner'>";

            // Menampilkan gambar-gambar dalam carousel
            $isActive = 'active'; // Gambar pertama akan memiliki class 'active'
            foreach ($gambar_list as $gambar) {
                $gambar = trim($gambar); // Menghapus spasi di sekitar nama file gambar
                $file_path = $file_path_base . htmlspecialchars($gambar);

                // Periksa apakah file gambar ada
                if (file_exists($file_path)) {
                    echo "<div class='carousel-item {$isActive}'>";
                    echo "<img src='{$file_path}' alt='Gambar Produk' class='d-block w-100' style='height:200px; object-fit: cover; margin-top: 20px;'>";
                    echo "</div>";
                    $isActive = ''; // Setelah gambar pertama, hilangkan class 'active'
                }
            }

            echo "</div>"; // end .carousel-inner

            // Tambahkan kontrol untuk carousel
            echo "<button class='carousel-control-prev' type='button' data-bs-target='#carousel{$row['id_barang']}' data-bs-slide='prev'>";
            echo "<span class='carousel-control-prev-icon' aria-hidden='true'></span>";
            echo "<span class='visually-hidden'>Previous</span>";
            echo "</button>";
            echo "<button class='carousel-control-next' type='button' data-bs-target='#carousel{$row['id_barang']}' data-bs-slide='next'>";
            echo "<span class='carousel-control-next-icon' aria-hidden='true'></span>";
            echo "<span class='visually-hidden'>Next</span>";
            echo "</button>";

            echo "</div>"; // end carousel

            // Format harga dengan format Rupiah
            $harga = formatRupiah($row['harga']);

            // Cetak data dalam bentuk card
            echo "<div class='card-body'>
                    <h5 class='card-title'>{$row['nama_barang']}</h5>
                    <p class='card-text'>{$row['keterangan']}</p>
                    <p class='card-text'><strong>Stok: {$row['stok']}</strong></p>
                    <p class='price'>{$harga}</p>
                    
                    <p class='card-text'>
                        <i class='fas fa-map-marker-alt'></i> {$row['daerah']}
                    </p>
                    <a href='#' class='btn btn-outline-primary btn-pilih-produk' 
                       data-id_barang='{$row['id_barang']}' 
                       data-nama='{$row['nama_barang']}' 
                       data-keterangan='{$row['keterangan']}' 
                       data-stok='{$row['stok']}' 
                       data-daerah='{$row['daerah']}' 
                       data-harga='{$row['harga']}' 
                       data-tanggal='{$row['tanggal']}' 
                       data-gambar='{$row['gambar']}' 
                       data-toggle='modal' 
                       data-target='#addpembelian'>
                       Pilih Produk
                    </a>
                </div>
            </div>
          </div>";
        }
        ?>
    </div>
</div>

<!-- Tambahkan Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tambahkan JavaScript untuk Filter -->
<script>
document.getElementById("filterharga").addEventListener("change", function() {
    var selectedFilter = this.value;
    if (selectedFilter !== "default") {
        window.location.href = "?filter=" + selectedFilter;
    }
});
</script>
<script>
document.getElementById("filterstok").addEventListener("change", function() {
    var selectedFilter = this.value;
    if (selectedFilter !== "default") {
        window.location.href = "?filter=" + selectedFilter;
    }
});
</script>
</body>

<!-- Pastikan hanya ada satu referensi jQuery dan Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    
    // Variabel untuk menghitung jumlah klik
    var jumlahKlik = 0;

    // Fungsi format Rupiah
    function formatRupiah(angka) {
        return 'Rp. ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Event ketika tombol "Pilih Produk" diklik
    $(document).on('click', '.btn-pilih-produk', function () {
        var idBarang = $(this).data('id_barang');
        var namaBarang = $(this).data('nama_barang');
        var keterangan = $(this).data('keterangan');
        var stok = $(this).data('stok');
        var daerah = $(this).data('daerah');
        var harga = $(this).data('harga');
        var gambar = $(this).data('gambar').split(',');

        // Isi modal dengan data produk
        $('#editIdBarang').text(idBarang);
        $('#editNamaBarang').text(namaBarang);
        $('#editketerangan').text(keterangan);
        $('#editstok').text(stok);
        $('#editdaerah').text(daerah);
        $('#editHargaBarang').text(formatRupiah(harga));

        // Tampilkan gambar di preview atau carousel
        if (gambar.length === 1) {
            $('#editGambarPreview')
                .attr('src', `module/barang/uploads/${gambar[0].trim()}`)
                .show();
            $('#editGambarCarousel').hide();
        } else if (gambar.length > 1) {
            var carouselHtml = '';
            gambar.forEach(function (src, index) {
                carouselHtml += `
                    <div class="carousel-item ${index === 0 ? 'active' : ''}">
                       <img src="module/barang/uploads/${src.trim()}" class="img-fluid rounded-start" style="width: 100%; height: auto; object-fit: cover; margin-top: 20px;">

                    </div>`;
            });
            $('#carouselImages').html(carouselHtml);
            $('#editGambarCarousel').show();
            $('#editGambarPreview').hide();
        } else {
            $('#editGambarPreview').hide();
            $('#editGambarCarousel').hide();
        }

        // Reset jumlah klik
        jumlahKlik = 0;
    });

    // Event ketika tombol "Beli Dengan Voucher" diklik
    $(document).on('click', '#btnBeliVoucher', function () {
        var stokTersedia = parseInt($('#editstok').text());
        var hargaAsli = parseInt($('#editHargaBarang').text().replace(/[^\d]/g, ''));

        if (jumlahKlik < stokTersedia) {
            jumlahKlik++;
            var totalHarga = hargaAsli * jumlahKlik;

            $('#jumlahBarang').text(jumlahKlik);
            $('#editHargapembelian').text(formatRupiah(totalHarga));

            if (jumlahKlik === stokTersedia) {
                $(this).prop('disabled', true);
                alert("Stok maksimal telah dipilih.");
            }

            $('#btnCheckout').show();
        }
    });
</script>



</html>
