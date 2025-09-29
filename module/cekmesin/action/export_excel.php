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

// Ambil data mesin dari database
$query = "SELECT * FROM tb_mesin";
$stmt = sqlsrv_query($conn, $query);

if (!$stmt) {
    die(print_r(sqlsrv_errors(), true)); // Tampilkan error jika query gagal
}

// Simpan data untuk pengolahan lebih lanjut
$dataMesin = [];
while ($rowData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $dataMesin[] = $rowData; // Simpan data untuk debugging
}

// Atur header agar browser mendownload file sebagai Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=data_mesin.xls");
header("Cache-Control: max-age=0");

// Mulai output HTML untuk Excel
echo "<table border='1' style='border-collapse: collapse; width: 100%; font-size: 14pt;'>"; // Font lebih besar untuk seluruh tabel
echo "<thead>
        <tr style='height: 60px; background-color: #f2f2f2; text-align: center; font-weight: bold;'>
            <th>No</th>
            <th>Nama Mesin</th>
            <th>Nomor Seri</th>
            <th>Jenis Mesin</th>
            <th>Daya Power</th>
            <th>Bahan Bakar</th>
            <th>Gambar</th>
        </tr>
      </thead>";
echo "<tbody>";

$no = 1;
$jenis_mesin = [
    1 => "Listrik",
    2 => "Mekanis",
    3 => "Hidrolik",
    4 => "Pneumatik",
];

foreach ($dataMesin as $rowData) {
    echo "<tr style='height: 60px;'>"; // Tinggi baris lebih besar
    echo "<td style='text-align: center;'>" . $no++ . "</td>";
    echo "<td style='text-align: left; padding: 10px;'>" . htmlspecialchars($rowData['nama_mesin']) . "</td>";
    echo "<td style='text-align: left; padding: 10px;'>" . htmlspecialchars($rowData['nomor_seri']) . "</td>";
    echo "<td style='text-align: center; padding: 10px;'>" . ($jenis_mesin[$rowData['jenis_mesin']] ?? 'Tidak diketahui') . "</td>";
    echo "<td style='text-align: right; padding: 10px;'>" . htmlspecialchars($rowData['daya_power']) . "</td>";
    echo "<td style='text-align: center; padding: 10px;'>" . htmlspecialchars($rowData['bahan_bakar']) . "</td>";

    // Jalur gambar
    $gambarPath = '../../../module/cekmesin/uploads/' . $rowData['gambar'];
   if (!empty($rowData['gambar']) && file_exists($gambarPath)) {
    $imageUrl = 'file://' . realpath($gambarPath);
    echo "<td style='text-align: center; vertical-align: middle; padding: 55px;'>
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
