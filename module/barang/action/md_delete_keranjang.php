<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id_keranjang = $_POST['delete_id'];

    $delete_query = "DELETE FROM tb_keranjang WHERE id_keranjang = ?";
    $params = array($id_keranjang);
    $stmt = sqlsrv_query($conn, $delete_query, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Status mesin berhasil diubah menjadi tidak aktif!'
                }).then(() => {
                    window.location.href = 'pages.php?p=module/barang/md_shopee.php';
                });
            </script>";
    }
}
?>
