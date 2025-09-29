<?php
include '../../../config/dbkoneksi.php'; // Koneksi database

// Konfigurasi koneksi database SQL Server
$serverName = "ATINB166\SQLEXPRESS"; // Ganti dengan nama server
$connectionOptions = array(
    "Database" => "ATI",
    "Uid" => "sa",
    "PWD" => "atiprod"
);
$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true)); // Tampilkan error jika koneksi gagal
}

// Ambil data barang dari database
$query = "SELECT * FROM tb_barang";
$stmt = sqlsrv_query($conn, $query);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true)); // Tampilkan error jika query gagal
}

// Simpan data untuk pengolahan lebih lanjut
$dataBarang = [];
while ($rowData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $dataBarang[] = $rowData; // Simpan data untuk debugging
}

// Atur header agar browser mendownload file sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_barang.xls");
header("Cache-Control: max-age=0");

// Mulai output HTML untuk Excel
echo "<table border='1' style='border-collapse: collapse; width: 100%; font-size: 14pt;'>"; // Font lebih besar untuk seluruh tabel
echo "<thead>
        <tr style='height: 60px; background-color: #f2f2f2; text-align: center; font-weight: bold;'>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Keterangan</th>
            <th>Stok</th>
            <th>Daerah</th>
            <th>Tanggal</th>
            <th>Gambar</th>
        </tr>
      </thead>";
echo "<tbody>";

$no = 1;
foreach ($dataBarang as $rowData) {
    echo "<tr style='height: 60px;'>"; 
    echo "<td style='text-align: center;'>" . $no++ . "</td>";
    echo "<td style='text-align: left; padding: 10px;'>" . htmlspecialchars($rowData['nama_barang']) . "</td>";
    echo "<td style='text-align: left; padding: 10px;'>Rp " . number_format($rowData['harga'], 0, ',', '.') . ",00</td>";
    echo "<td style='text-align: center; padding: 10px;'>" . htmlspecialchars($rowData['keterangan']) . "</td>";
    echo "<td style='text-align: center; padding: 10px;'>" . htmlspecialchars($rowData['stok']) . "</td>";
    echo "<td style='text-align: center; padding: 10px;'>" . htmlspecialchars($rowData['daerah']) . "</td>";
    echo "<td style='text-align: center; padding: 10px;'>". htmlspecialchars($rowData['tanggal']->format('Y-m-d')) . "</td>";

    // Jalur gambar
    $gambarPath = '../../../module/barang/uploads/' . $rowData['gambar'];
    if (!empty($rowData['gambar']) && file_exists($gambarPath)) {
        $imageUrl = 'file://' . realpath($gambarPath);
        echo "<td style='text-align: center; vertical-align: middle; padding: 55px; display: flex; justify-content: center; align-items: center;'>
        <img src='" . $imageUrl . "' alt='Gambar' style='display: block; margin: auto;  width='50' height='50';' />
      </td>";
    } else {
        echo "<td style='text-align: center;'>Tidak Ada Gambar</td>";
    }

    echo "</tr>";
}

echo "</tbody>";
echo "</table>";


// Menghentikan eksekusi skrip setelah output
exit();
?>
