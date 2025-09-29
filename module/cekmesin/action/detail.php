<?php
include 'config/dbkoneksi.php';
breadcumb($row_size = '0', $caption_parent='Data Mesin', $caption_child ='Data Mesin Informasion', $dashboard_link = 'pages.php?p=md_mesin.php'); 

// Query untuk mengambil data mesin dengan status aktif
$query = "SELECT * FROM tb_mesin WHERE status = 0";
$stmt = sqlsrv_query($conn, $query);

// Cek apakah query berhasil
if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

// Array jenis mesin
$jenis_mesin = [
    1 => "Listrik",
    2 => "Mekanis",
    3 => "Hidrolik",
    4 => "Pneumatik"
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Peminjaman Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 20px;
        }
        .label-container {
            max-width: 500px;
            border: 2px solid black;
            padding: 20px;
            background-color: white;
            position: relative;
            margin-bottom: 20px;
        }
        .priority-mail {
            font-size: 1.5rem;
            font-weight: bold;
            text-align: center;
            border-bottom: 2px solid black;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .address {
            margin-bottom: 15px;
        }
        .barcode, .qr-code {
            text-align: center;
            margin-top: 10px;
        }
        .barcode img, .qr-code img {
            width: 100%;
            max-width: 200px;
        }
        .postal-info {
            font-size: 0.9rem;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
<a href="pages.php?p=module/cekmesin/md_mesin.php" class="btn btn-outline-primary flex-fill me-4">
    <i class="bi bi-cart"></i> Kembali
</a>
<div class="container d-flex flex-wrap justify-content-center">
    <?php
    // Looping untuk menampilkan data mesin sebagai label peminjaman
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $jenis_mesin_value = $row['jenis_mesin'];
        $jenis_mesin_nama = isset($jenis_mesin[$jenis_mesin_value]) ? $jenis_mesin[$jenis_mesin_value] : "Tidak diketahui";

        // Generate barcode tracking number
        $tracking_number = "420-" . substr($row['nomor_seri'], -6);
        $barcode_url = "https://barcode.tec-it.com/barcode.ashx?data=" . urlencode($tracking_number) . "&code=Code128&dpi=96";

        // Generate QR Code untuk peminjaman
        $qr_data = "Nama Mesin: {$row['nama_mesin']} - Nomor Seri: {$row['nomor_seri']} - Jenis: {$jenis_mesin_nama}";
        $qr_url = "https://quickchart.io/qr?text=" . urlencode($qr_data) . "&size=200";

        echo "
        <div class='label-container'>
            <!-- Header -->
            <div class='priority-mail'>PT AISIN TAKOKA INDONESIA®</div>

            <!-- Informasi Mesin -->
            <div class='address'>
                <strong>Nama Mesin:</strong> {$row['nama_mesin']}<br>
                <strong>Nomor Seri:</strong> {$row['nomor_seri']}<br>
                <strong>Jenis:</strong> {$jenis_mesin_nama}<br>
                <strong>Daya:</strong> {$row['daya_power']} Watt<br>
                <strong>Bahan Bakar:</strong> {$row['bahan_bakar']}
            </div>

            <!-- Gambar Mesin -->
            <div class='text-center'>
                <img src='module/cekmesin/uploads/{$row['gambar']}' alt='Gambar Mesin' class='img-fluid' style='width:100%; max-width:300px; height:auto; object-fit:cover;'>
            </div>

            <!-- Informasi Tambahan -->
            <div class='postal-info'>
                ZIP - e/ USPS DELIVERY CONFIRM
            </div>

            <!-- Barcode -->
            <div class='barcode'>
                <img src='{$barcode_url}' alt='Barcode'>
                <p>{$tracking_number}</p>
            </div>

            <!-- QR Code -->
            <div class='qr-code'>
                <img src='{$qr_url}' alt='QR Code'>
            </div>
        </div>
        ";
    }
    ?>
</div>

</body>
</html>
