<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi3.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan semua field yang dibutuhkan ada
    $requiredFields = ['target', 'bulan', 'id_cutomer', 'NamaPelanggan'];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            echo "<script>
                    alert('$field wajib diisi!');
                    window.history.back();
                  </script>";
            exit;
        }
    }

    // Ambil data dari form
    $data = [
        'target' => $_POST['target'],
        'bulan' => $_POST['bulan'],
        'id_cutomer' => $_POST['id_cutomer'], // Pastikan ada di form
        'NamaPelanggan' => $_POST['NamaPelanggan'] // Pastikan ada di form
    ];

    // Debugging: Pastikan data sudah terkirim dengan benar
    // var_dump($data); exit();

    // Buat kolom dan placeholder secara dinamis
    $columns = implode(', ', array_keys($data));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));

    // Query Insert
    $query = "INSERT INTO tb_target ($columns) VALUES ($placeholders)";
    
    $stmt = sqlsrv_prepare($conn, $query, array_values($data));

    if ($stmt === false) {
        die("Query preparation error: " . print_r(sqlsrv_errors(), true));
    }

    if (sqlsrv_execute($stmt)) {
        $_SESSION['success_message'] = "Data berhasil ditambahkan!";
        header("Location: /employee/application");
        exit();
    } else {
        die("Gagal menyimpan data: " . print_r(sqlsrv_errors(), true));
    }
}
?>
