<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi3.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $requiredFields = ['nama_pelanggan', 'no_rangka', 'no_polisi', 'tahun_kendaraan', 'group_kendaraan', 'dealer_penjual', 'alamat_pelanggan', 'kode_pos', 'no_telp_pelanggan'];
    
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            echo "<script>
                    alert('$field wajib diisi!');
                    window.history.back();
                  </script>";
            exit;
        }
    }

    // Ambil data dari form
    $data = [
        'NamaPelanggan' => $_POST['nama_pelanggan'],
        'NoRangka' => $_POST['no_rangka'],
        'NoPolisi' => $_POST['no_polisi'],
        'TahunKendaraan' => intval($_POST['tahun_kendaraan']),
        'GroupKendaraan' => $_POST['group_kendaraan'],
        'DealerPenjual' => $_POST['dealer_penjual'],
        'AlamatPelanggan' => $_POST['alamat_pelanggan'],
        'KodePos' => $_POST['kode_pos'],
        'NoTelpPelanggan' => $_POST['no_telp_pelanggan'],
        'NoHPPelanggan' => $_POST['no_hp_pelanggan'] ?? null,
        'NamaPemakai' => $_POST['nama_pemakai'] ?? null,
        'AlamatPemakai' => $_POST['alamat_pemakai'] ?? null,
        'NoTelpPemakai' => $_POST['no_telp_pemakai'] ?? null,
        'TglServiceSebelumnya' => $_POST['tgl_service_sebelumnya'] ?? null,
        'KMServiceSebelumnya' => !empty($_POST['km_service_sebelumnya']) ? intval($_POST['km_service_sebelumnya']) : null,
        'TglNextService' => $_POST['tgl_next_service'] ?? null,
        'KMNextService' => !empty($_POST['km_next_service']) ? intval($_POST['km_next_service']) : null,
        'KategoriData' => $_POST['kategori_data'] ?? null,

        // Tambahkan nilai default 0
        'Connected' => 0,
        'Contacted' => 0,
        'BookingOnCall' => 0
    ];

    // Insert ke database
    $columns = implode(', ', array_keys($data));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));
    $query = "INSERT INTO CustomerData ($columns) VALUES ($placeholders)";

    $stmt = sqlsrv_prepare($conn, $query, array_values($data));
    if ($stmt === false) {
        die("Query preparation error: " . print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_execute($stmt)) {
        $_SESSION['success_message'] = "Data berhasil Ditambah!";
        header("Location: /employee/application"); // Redirect ke index
        exit();
    } else {
        die("Gagal menyimpan data: " . print_r(sqlsrv_errors(), true));
    }
}

?>
