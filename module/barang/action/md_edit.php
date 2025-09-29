<?php
// Sertakan file konfigurasi koneksi database
include '../../../config/dbkoneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_barang = $_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $stok = $_POST['stok'];
    $daerah = $_POST['daerah'];

    // Ambil nama gambar lama dari database
    $query = "SELECT gambar FROM tb_barang WHERE id_barang = ?";
    $stmt = sqlsrv_prepare($conn, $query, array($id_barang));
    sqlsrv_execute($stmt);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $current_gambar = $row['gambar'];

    // Cek apakah ada file gambar yang diunggah
    $gambar = $current_gambar; // Default gambar lama

    // Jika ada gambar baru yang diunggah
    if (!empty($_FILES['gambar']['name'][0])) {
        $upload_dir = '../../../module/barang/uploads/';
        $uploaded_files = []; // Array untuk menyimpan nama file gambar yang di-upload

        // Proses setiap file yang di-upload
        foreach ($_FILES['gambar']['name'] as $key => $file_name) {
            if ($_FILES['gambar']['error'][$key] === UPLOAD_ERR_OK) {
                $gambar_baru = uniqid() . '_' . basename($file_name); // Tambahkan prefix unik
                $file_extension = strtolower(pathinfo($gambar_baru, PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'jfif'];

                // Validasi ekstensi file
                if (!in_array($file_extension, $allowed_extensions)) {
                    echo "<script>
                            alert('Hanya file dengan format JPG, JPEG, atau PNG yang diperbolehkan!');
                            window.history.back();
                          </script>";
                    exit;
                }

                $target_file = $upload_dir . $gambar_baru;

                // Pindahkan file ke folder tujuan
                if (move_uploaded_file($_FILES['gambar']['tmp_name'][$key], $target_file)) {
                    $uploaded_files[] = $gambar_baru; // Simpan nama file yang berhasil di-upload
                } else {
                    echo "<script>
                            alert('Gagal mengunggah gambar!');
                            window.history.back();
                          </script>";
                    exit;
                }
            }
        }

        // Gabungkan nama file gambar yang di-upload menjadi satu string yang dipisah koma
        $gambar = implode(',', $uploaded_files);

        // Hapus file gambar lama jika ada dan tidak sama dengan gambar baru
        if ($current_gambar) {
            $gambar_lama = explode(',', $current_gambar);
            foreach ($gambar_lama as $gambar_file) {
                if (file_exists($upload_dir . $gambar_file)) {
                    unlink($upload_dir . $gambar_file); // Hapus gambar lama
                }
            }
        }
    }

    // Perbarui database dengan data baru, termasuk keterangan, stok, dan daerah
    $update_query = "UPDATE tb_barang 
                     SET nama_barang = ?, harga = ?, tanggal = ?, gambar = ?, keterangan = ?, stok = ?, daerah = ? 
                     WHERE id_barang = ?";
    $params = array($nama_barang, $harga, $tanggal, $gambar, $keterangan, $stok, $daerah, $id_barang);

    // Eksekusi query
    $stmt = sqlsrv_prepare($conn, $update_query, $params);
    if (sqlsrv_execute($stmt)) {
        // Berhasil, arahkan kembali ke halaman index
        header("Location: /employee/application");
        exit();
    } else {
        // Gagal, tampilkan pesan error
        die(print_r(sqlsrv_errors(), true));
    }
}
?>
