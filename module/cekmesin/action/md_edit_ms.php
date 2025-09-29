<?php
include '../../../config/dbkoneksi.php'; // Pastikan path ini sesuai

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_mesin = $_POST['id_mesin'];
    $nama_mesin = $_POST['nama_mesin'];
    $nomor_seri = $_POST['nomor_seri'];
    $jenis_mesin = $_POST['jenis_mesin'];
    $daya_power = $_POST['daya_power'];
    $bahan_bakar = $_POST['bahan_bakar'];
    $current_gambar = $_POST['current_gambar'];

    // Validasi keunikan nama_mesin dan nomor_seri
    $check_query = "SELECT COUNT(*) AS count FROM tb_mesin WHERE (nama_mesin = ? OR nomor_seri = ?) AND id_mesin != ?";
    $params_check = [$nama_mesin, $nomor_seri, $id_mesin];
    $stmt_check = sqlsrv_query($conn, $check_query, $params_check);

    if ($stmt_check === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $row_check = sqlsrv_fetch_array($stmt_check, SQLSRV_FETCH_ASSOC);
    if ($row_check['count'] > 0) {
        // Jika nama_mesin atau nomor_seri sudah ada
        echo "<script>
                alert('Nama mesin atau nomor seri sudah ada di database!');
                window.history.back();
              </script>";
        exit;
    }

    // Proses upload gambar baru jika ada
    $gambar = $current_gambar;
    if (!empty($_FILES['gambar']['name'])) {
        $upload_dir = '../../../module/cekmesin/uploads/';
        $gambar = basename($_FILES['gambar']['name']);
        $file_extension = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'jfif'];

        // Validasi ekstensi file
        if (!in_array($file_extension, $allowed_extensions)) {
            echo "<script>
                    alert('Hanya file dengan format JPG, JPEG, atau PNG yang diperbolehkan!');
                    window.history.back();
                  </script>";
            exit;
        }

        $target_file = $upload_dir . $gambar;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
            // Hapus file gambar lama jika berbeda
            if ($current_gambar && file_exists($upload_dir . $current_gambar)) {
                unlink($upload_dir . $current_gambar);
            }
        } else {
            die('Gagal mengupload gambar.');
        }
    }

    // Query untuk memperbarui data
    $update_query = "UPDATE tb_mesin SET 
        nama_mesin = ?, 
        nomor_seri = ?, 
        jenis_mesin = ?, 
        daya_power = ?, 
        bahan_bakar = ?, 
        gambar = ? 
        WHERE id_mesin = ?";
    
    $params_update = [$nama_mesin, $nomor_seri, $jenis_mesin, $daya_power, $bahan_bakar, $gambar, $id_mesin];
    $stmt_update = sqlsrv_query($conn, $update_query, $params_update);

    // Cek apakah query berhasil dieksekusi
    if ($stmt_update === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    // Jika pengiriman email diperlukan, pastikan library email sudah di-include dan objek $mail sudah didefinisikan sebelumnya
    // Contoh untuk PHPMailer, pastikan PHPMailer sudah diinstal:
    // $mail = new PHPMailer\PHPMailer\PHPMailer();
    // $mail->send();

    $_SESSION['status'] = 'success';
    $_SESSION['message'] = 'Data berhasil diperbarui.';
     header("Location: /employee/application"); // Redirect ke halaman sukses
    exit;
}
?>
