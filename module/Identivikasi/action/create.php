<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi4.php'; // Pastikan koneksi ke database SQL Server

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type_product = $_POST['type_product'];
    $status = $_POST['status'];
    $total_product = $_POST['total_product'];
    $product_sesuai = $_POST['product_sesuai'];
    $product_tidak_sesuai = $_POST['product_tidak_sesuai'];
    $waktu_deteksi = date('Y-m-d H:i:s'); // Format waktu saat ini
    $target_dir = "../../../module/barang/uploads/";

    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $gambar_uploaded = [];
    if (!empty($_FILES['gambar']['name'][0])) { // Periksa apakah ada file yang diunggah
        foreach ($_FILES['gambar']['name'] as $key => $name) {
            $name = basename($name); // Pastikan nama file aman
            $target_file = $target_dir . $name;
            $tmp_name = $_FILES['gambar']['tmp_name'][$key];

            // Pindahkan file yang diunggah
            if (move_uploaded_file($tmp_name, $target_file)) {
                $gambar_uploaded[] = $name; // Simpan nama file yang berhasil diunggah
            } else {
                // Gagal mengunggah file
                echo "
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        title: 'Error!',
                        text: 'Gagal mengunggah gambar: {$name}.',
                        icon: 'error'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.history.back();
                        }
                    });
                </script>";
                exit();
            }
        }
    } else {
        // Tidak ada gambar yang diunggah
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: 'Harap unggah gambar sebelum menyimpan data.',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        </script>";
        exit();
    }

    // Ubah array nama file menjadi string yang dipisahkan dengan koma
    $gambar = implode(',', $gambar_uploaded);

    // Masukkan data ke dalam database
    $insert_query = "INSERT INTO tb_DeteksiProduk (TypeProduct, Status, TotalProduct, ProductSesuai, ProductTidakSesuai, WaktuDeteksi, Gambar) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = [$type_product, $status, $total_product, $product_sesuai, $product_tidak_sesuai, $waktu_deteksi, $gambar];
    $stmt = sqlsrv_query($conn, $insert_query, $params);

    if ($stmt) {
        // Tampilkan pesan sukses menggunakan SweetAlert
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data deteksi produk berhasil disimpan.',
                icon: 'success'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'pages.php?p=module/barang/md_shopee.php';
                }
            });
        </script>";
    } else {
        // Tampilkan error jika terjadi kesalahan saat query
        $error = print_r(sqlsrv_errors(), true);
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan saat menyimpan data ke database. {$error}',
                icon: 'error'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.history.back();
                }
            });
        </script>";
    }
}
?>
