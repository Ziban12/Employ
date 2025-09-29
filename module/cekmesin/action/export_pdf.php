<?php
require '../../../vendor/autoload.php'; // Pastikan autoloader Composer dimuat

use Dompdf\Dompdf;
use Dompdf\Options;

// Koneksi ke database
$serverName = "ATINB166\SQLEXPRESS";
$connectionOptions = array(
    "Database" => "ATI",
    "Uid" => "sa",
    "PWD" => "atiprod"
);
$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
}

// Query untuk mengambil data mesin
$query = "SELECT * FROM tb_mesin WHERE status = 0";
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
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #6495ed;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        img {
            width: 70px;
            height: auto;
        }
    </style>
</head>
<body>
    <h1>Daftar Mesin (Inventory)</h1>
    <table>
        <thead>
            <tr>
                <th>Nama Mesin</th>
                <th>Nomor Seri</th>
                <th>Jenis Mesin</th>
                <th>Daya Power</th>
                <th>Bahan Bakar</th>
                <th>Gambar</th>
            </tr>
        </thead>
        <tbody>";

// Loop data dari database untuk ditampilkan dalam tabel
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    // Periksa apakah gambar tersedia dan dapat diakses
    $imagePath = realpath('../../../module/cekmesin/uploads/' . $row['gambar']);

    // Periksa apakah gambar ada dan jalurnya valid
    if (!empty($row['gambar']) && $imagePath && file_exists($imagePath)) {
        // Membaca gambar dan mengonversinya ke Base64
        $imageData = base64_encode(file_get_contents($imagePath));
        // Membuat URL data Base64 untuk gambar
        $imageUrl = 'data:image/jpeg;base64,' . $imageData; // Gunakan format yang sesuai dengan gambar (jpeg, png, dll.)
        // Membuat tag <img> untuk menampilkan gambar di dalam PDF
        $imageTag = "<img src='$imageUrl' alt='Gambar Mesin' style='display: block; margin: auto; width: 70px; height: auto;'>";
    } else {
        // Jika tidak ada gambar, tampilkan teks
        $imageTag = "Tidak ada gambar";
    }

    // Tambahkan data ke tabel
    $content .= "
        <tr>
            <td>{$row['nama_mesin']}</td>
            <td>{$row['nomor_seri']}</td>
            <td>{$row['jenis_mesin']}</td>
            <td>{$row['daya_power']}</td>
            <td>{$row['bahan_bakar']}</td>
            <td style='text-align: center;'>$imageTag</td>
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
$options->set('isRemoteEnabled', true); // Pastikan ini diaktifkan agar DOMPDF bisa mengakses file gambar lokal

$dompdf = new Dompdf($options);
$dompdf->loadHtml($content);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Buat direktori jika belum ada
$directory = 'C:/Data_PDF';
if (!is_dir($directory)) {
    mkdir($directory, 0777, true); // Buat folder dengan izin penuh jika belum ada
}

// Tentukan lokasi penyimpanan file
$filePath = $directory . '/Data_Mesin.pdf'; // Nama file unik berdasarkan timestamp

// Simpan file PDF ke direktori yang ditentukan
$pdfOutput = $dompdf->output();
file_put_contents($filePath, $pdfOutput);

// Output PDF ke browser
$dompdf->stream("Data_Mesin.pdf", ["Attachment" => 1]); // Ubah "Attachment" ke 0 untuk pratinjau
exit();

?>
