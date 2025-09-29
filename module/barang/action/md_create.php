<?php
if (!isset($_SESSION)) {
    session_start();
}
include '../../../config/dbkoneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $stok = $_POST['stok'];
    $daerah = $_POST['daerah'];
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
    $insert_query = "INSERT INTO tb_barang (nama_barang, harga, tanggal, gambar, keterangan, stok, daerah) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = [$nama_barang, $harga, $tanggal, $gambar, $keterangan, $stok, $daerah];
    $stmt = sqlsrv_query($conn, $insert_query, $params);

    if ($stmt) {
        // Tampilkan pesan sukses menggunakan SweetAlert
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: 'Data barang berhasil disimpan.',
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
