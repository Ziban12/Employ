<?php
include '../../../config/dbkoneksi3.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id = $_POST['id_cutomer'];
    $connected = $_POST['Connected']; // Tambahkan ini
    $contacted = $_POST['Contacted'];
    $bookingOnCall = $_POST['BookingOnCall'];

    // Pastikan semua nilai tidak kosong
    if ($id !== "" && $connected !== "" && $contacted !== "" && $bookingOnCall !== "") {
        $update_query = "UPDATE CustomerData 
                         SET Connected = ?, Contacted = ?, BookingOnCall = ?
                         WHERE id_cutomer = ?";

        $params = array($connected, $contacted, $bookingOnCall, $id);

        $stmt = sqlsrv_prepare($conn, $update_query, $params);
        if ($stmt && sqlsrv_execute($stmt)) {
            // Berhasil update
            header("Location: /employee/application");
            exit();
        } else {
            die(print_r(sqlsrv_errors(), true));
        }
    } else {
        echo "Error: Data tidak lengkap!";
    }
}

?>
