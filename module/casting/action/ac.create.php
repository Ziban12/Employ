<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi2.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $requiredFields = ['AreaCode', 'ProcessCode', 'SubProcessCode', 'ProductCode', 'STOCode', 'PartNumber', 'LineCode'];
    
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
        'AreaCode' => $_POST['AreaCode'],
        'ProcessCode' => $_POST['ProcessCode'],
        'SubProcessCode' => $_POST['SubProcessCode'],
        'ProductCode' => $_POST['ProductCode'],
        'STOCode' => $_POST['STOCode'],
        'CastingSTOCode' => $_POST['CastingSTOCode'] ?? null,
        'PartNumber' => $_POST['PartNumber'],
        'PartName' => $_POST['PartName'] ?? null,
        'AliasName' => $_POST['AliasName'] ?? null,
        'MaterialType' => $_POST['MaterialType'] ?? null,
        'MaterialGrade' => $_POST['MaterialGrade'] ?? null,
        'CycleTime' => !empty($_POST['CycleTime']) ? intval($_POST['CycleTime']) : null,
        'Cavity' => !empty($_POST['Cavity']) ? intval($_POST['Cavity']) : null,
        'Mold' => !empty($_POST['Mold']) ? intval($_POST['Mold']) : null,
        'MoldPerLadle' => !empty($_POST['MoldPerLadle']) ? intval($_POST['MoldPerLadle']) : null,
        'PouringTimePerLaddleSecond' => !empty($_POST['PouringTimePerLadleSecond']) ? intval($_POST['PouringTimePerLadleSecond']) : null,
        'TotalLaddle' => !empty($_POST['TotalLaddle']) ? intval($_POST['TotalLaddle']) : null,
        'Tonasse' => !empty($_POST['Tonasse']) ? floatval($_POST['Tonasse']) : null,
        'ChargingTimePlan' => !empty($_POST['ChargingTimePlan']) ? intval($_POST['ChargingTimePlan']) : null,
        'LineCode' => $_POST['LineCode']
    ];

    // Cek apakah data sudah ada
    $checkQuery = "SELECT COUNT(*) AS count FROM mt_product_casting WHERE AreaCode = ? AND ProcessCode = ? AND SubProcessCode = ?";
$checkStmt = sqlsrv_query($conn, $checkQuery, [$data['AreaCode'], $data['ProcessCode'], $data['SubProcessCode']]);
if ($checkStmt === false) {
    die("Query error: " . print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);
if ($row['count'] > 0) {
    echo "<script>
            alert('Data dengan kombinasi AreaCode, ProcessCode, dan SubProcessCode sudah ada!');
            window.history.back();
          </script>";
    exit;
}


    // Insert ke database
    $columns = implode(', ', array_keys($data));
    $placeholders = implode(', ', array_fill(0, count($data), '?'));
    $query = "INSERT INTO mt_product_casting ($columns) VALUES ($placeholders)";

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
