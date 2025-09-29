<?php
// Handle request delete jika ada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id_mesin = $_POST['delete_id'];

    // Debug: Tampilkan ID yang diterima
    echo "ID yang ingin diubah statusnya: " . htmlspecialchars($id_mesin);

    // Query untuk mengubah status mesin menjadi 1 (tidak aktif)
    $update_query = "UPDATE tb_mesin SET status = 1 WHERE id_mesin = ?";
    $params = array($id_mesin);

    $stmt = sqlsrv_query($conn, $update_query, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Status mesin berhasil diubah menjadi tidak aktif!'
                }).then(() => {
                    window.location.href = 'pages.php?p=module/cekmesin/md_mesin.php';
                });
            </script>";
    }
}
?>