<?php
// Fungsi untuk menghapus data barang berdasarkan ID
function deleteBarang($conn, $id_barang)
{
    // Query untuk menghapus data berdasarkan ID
    $delete_query = "DELETE FROM tb_barang WHERE id_barang = ?";
    $params = array($id_barang);

    // Eksekusi query
    $stmt = sqlsrv_query($conn, $delete_query, $params);

    // Cek hasil eksekusi query
    if ($stmt === false) {
        return ['success' => false, 'message' => print_r(sqlsrv_errors(), true)];
    }

    return ['success' => true, 'message' => 'Data berhasil dihapus.'];
}

// Handle request delete jika ada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id_barang = $_POST['delete_id'];

    // Panggil fungsi deleteBarang
    $result = deleteBarang($conn, $id_barang);

    if ($result['success']) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '{$result['message']}'
                }).then(() => {
                    window.location.href = 'pages.php?p=module/barang/md_shopee.php';
                });
            </script>";
    } else {
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '{$result['message']}'
                }).then(() => {
                    window.location.href = 'pages.php?p=module/barang/md_shopee.php';
                });
            </script>";
    }
}
?>
