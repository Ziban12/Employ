<?php
include '../../../config/dbkoneksi.php'; // Pastikan koneksi database sudah benar

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_transaksi = $_POST['id_transaksi'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($id_transaksi && $status !== null) {
        // Update status di tabel tb_transaksi
        $sqlUpdate = "UPDATE tb_transaksi SET status = ? WHERE id_transaksi = ?";
        $params = [$status, $id_transaksi];
        $stmtUpdate = sqlsrv_prepare($conn, $sqlUpdate, $params);

        if ($stmtUpdate && sqlsrv_execute($stmtUpdate)) {
            echo "Status berhasil diperbarui";
        } else {
            echo "Gagal memperbarui status";
        }
    }
}
?>
