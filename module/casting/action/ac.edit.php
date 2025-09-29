<?php
// Mulai session
session_start();

// Sertakan file konfigurasi koneksi database
include '../../../config/dbkoneksi2.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $area_code = $_POST['AreaCode'];
    $process_code = $_POST['ProcessCode'];
    $sub_process_code = $_POST['SubProcessCode'];
    $product_code = $_POST['ProductCode'];
    $sto_code = $_POST['STOCode'];
    $casting_sto_code = $_POST['CastingSTOCode'];
    $part_number = $_POST['PartNumber'];
    $part_name = $_POST['PartName'];
    $alias_name = $_POST['AliasName'];
    $material_type = $_POST['MaterialType'];
    $material_grade = $_POST['MaterialGrade'];

    // Pastikan nilai numerik tetap NULL jika kosong
    $cycle_time = $_POST['CycleTime'] !== "" ? $_POST['CycleTime'] : null;
    $cavity = $_POST['Cavity'] !== "" ? $_POST['Cavity'] : null;
    $mold = $_POST['Mold'] !== "" ? $_POST['Mold'] : null;
    $mold_per_ladle = $_POST['MoldPerLadle'] !== "" ? $_POST['MoldPerLadle'] : null;
    $pouring_time_per_ladle = $_POST['PouringTimePerLaddleSecond'] !== "" ? $_POST['PouringTimePerLaddleSecond'] : null;
    $total_laddle = $_POST['TotalLaddle'] !== "" ? $_POST['TotalLaddle'] : null;
    $tonasse = $_POST['Tonasse'] !== "" ? $_POST['Tonasse'] : null;
    $charging_time_plan = $_POST['ChargingTimePlan'] !== "" ? $_POST['ChargingTimePlan'] : null;

    // Pastikan koneksi database tersedia
    if (!$conn) {
        $_SESSION['error_message'] = "Koneksi ke database gagal.";
        header("Location: /employee/application");
        exit();
    }

    // Cek apakah data dengan Primary Key ada di database
    $check_query = "SELECT COUNT(*) AS count FROM mt_product_casting 
                    WHERE AreaCode = ? AND ProcessCode = ? AND SubProcessCode = ? 
                    AND ProductCode = ? AND PartNumber = ? AND STOCode = ? 
                    AND CastingSTOCode = ? AND PartName = ?";

    $check_params = [$area_code, $process_code, $sub_process_code, $product_code, 
                     $part_number, $sto_code, $casting_sto_code, $part_name];

    $check_stmt = sqlsrv_query($conn, $check_query, $check_params);
    if ($check_stmt === false) {
        $_SESSION['error_message'] = "Terjadi kesalahan saat mengecek data.";
        header("Location: /employee/application");
        exit();
    }

    $row = sqlsrv_fetch_array($check_stmt);
    if ($row['count'] == 0) {
        $_SESSION['error_message'] = "Data tidak bisa diperbarui karena tidak ditemukan.";
        header("Location: /employee/application");
        exit();
    }

    // Query UPDATE dengan COALESCE agar nilai NULL tetap mempertahankan data lama
    $update_query = "UPDATE mt_product_casting 
                     SET AliasName = ?, MaterialType = ?, MaterialGrade = ?, 
                         CycleTime = COALESCE(?, CycleTime), Cavity = COALESCE(?, Cavity), 
                         Mold = COALESCE(?, Mold), MoldPerLadle = COALESCE(?, MoldPerLadle), 
                         PouringTimePerLaddleSecond = COALESCE(?, PouringTimePerLaddleSecond), 
                         TotalLaddle = COALESCE(?, TotalLaddle), Tonasse = COALESCE(?, Tonasse), 
                         ChargingTimePlan = COALESCE(?, ChargingTimePlan)
                     WHERE AreaCode = ? AND ProcessCode = ? AND SubProcessCode = ? 
                     AND ProductCode = ? AND PartNumber = ? AND STOCode = ? 
                     AND CastingSTOCode = ? AND PartName = ?";

    $update_params = [
        $alias_name, $material_type, $material_grade, 
        $cycle_time, $cavity, $mold, $mold_per_ladle, 
        $pouring_time_per_ladle, $total_laddle, $tonasse, $charging_time_plan,
        $area_code, $process_code, $sub_process_code, 
        $product_code, $part_number, $sto_code, 
        $casting_sto_code, $part_name
    ];

    // Persiapkan dan jalankan query UPDATE
    $stmt = sqlsrv_prepare($conn, $update_query, $update_params);
    if ($stmt === false) {
        $_SESSION['error_message'] = "Kesalahan saat menyiapkan query.";
        header("Location: /employee/application");
        exit();
    }

    if (sqlsrv_execute($stmt)) {
        $_SESSION['success_message'] = "Data berhasil diperbarui!";
        header("Location: /employee/application");
        exit();
    } else {
        $_SESSION['error_message'] = "Gagal memperbarui data.";
        header("Location: /employee/application");
        exit();
    }
}
?>
