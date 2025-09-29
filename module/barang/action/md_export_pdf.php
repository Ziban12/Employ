<?php
require '../../../vendor/autoload.php'; // Pastikan autoloader Composer dimuat

use Dompdf\Dompdf;
use Dompdf\Options;

// Koneksi ke database
$serverName = "ATINB166\SQLEXPRESS"; // Ganti dengan server yang sesuai
$connectionOptions = array(
    "Database" => "ATI",
    "Uid" => "sa",
    "PWD" => "atiprod"
);
$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}

// Query untuk mengambil data barang
$query = "SELECT * FROM tb_barang";
$stmt = sqlsrv_query($conn, $query);

if ($stmt === false) {
    die("<strong>Error:</strong> " . print_r(sqlsrv_errors(), true));
}

// Mulai isi HTML untuk PDF
$content = "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table, th, td { border: 1px solid #ddd; }
        th, td { text-align: left; padding: 8px; }
        th { background-color: #6495ed; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        img { width: 70px; height: auto; }
    </style>
</head>
<body>
   <img src='/module/barang/uploads/ATInewTR.png' style='width:60px; vertical-align: middle; margin-right: 10px;'>
   <h1 style='display: inline-block; vertical-align: middle;'>Daftar Barang</h1>

    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Keterangan</th>
                <th>Stok</th>
                <th>Daerah</th>
                <th>Tanggal</th>
                <th>Gambar</th>
            </tr>
        </thead>
        <tbody>";

// Loop data dari database untuk ditampilkan dalam tabel
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $imageTags = "";
    
    // Jika gambar dipisahkan dengan koma, pecah menjadi array
    $images = explode(',', htmlspecialchars($row['gambar'] ?? ''));
    
    foreach ($images as $image) {
        $file_path = realpath("../../../module/barang/uploads/" . trim($image));
        if ($file_path && file_exists($file_path)) {
            $imageData = base64_encode(file_get_contents($file_path));
            $imageUrl = 'data:image/jpeg;base64,' . $imageData;
            $imageTags .= "<img src='$imageUrl' alt='Gambar Barang' style='display: block; margin: auto; width: 70px; height: auto;'><br>";
        } else {
            $imageTags .= "<span>Gambar tidak ditemukan</span>";
        }
    }

    // Tambahkan data ke tabel
    $content .= "
        <tr>
            <td>" . htmlspecialchars($row['nama_barang']) . "</td>
            <td>Rp " . number_format($row['harga'], 0, ',', '.') . ",00</td>
            <td>" . htmlspecialchars($row['keterangan']) . "</td>
            <td>" . htmlspecialchars($row['stok']) . "</td>
            <td>" . htmlspecialchars($row['daerah']) . "</td>
            <td>" . htmlspecialchars($row['tanggal']->format('Y-m-d')) . "</td>
            <td style='text-align: center;'>$imageTags</td>
        </tr>";
}

$content .= "
        </tbody>
    </table>
</body>
</html>";

// Konfigurasi DOMPDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($content);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Output PDF ke browser
$dompdf->stream("Data_Barang.pdf", ["Attachment" => 1]);
exit();
?>
