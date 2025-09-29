<?php
if (!isset($_SESSION)) {
    session_start();
}
include 'config/dbkoneksi.php';

// Proses penyimpanan data ke database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_mesin = $_POST['nama_mesin'];
    $nomor_seri = $_POST['nomor_seri'];
    $jenis_mesin = $_POST['jenis_mesin'];
    $daya_power = $_POST['daya_power'];
    $bahan_bakar = $_POST['bahan_bakar'];
    $status = 0; // status aktif

    // Validasi keunikan nama_mesin dan nomor_seri
    $check_query = "SELECT COUNT(*) AS count FROM tb_mesin WHERE nama_mesin = ? OR nomor_seri = ?";
    $params = [$nama_mesin, $nomor_seri];
    $stmt = sqlsrv_query($conn, $check_query, $params);
    
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if ($row['count'] > 0) {
        // Jika nama_mesin atau nomor_seri sudah ada
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Nama mesin atau nomor seri sudah ada di database!'
                });
              </script>";
    } else {
        // Proses upload gambar
        $gambar = $_FILES['gambar']['name'];
        $file_extension = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png','jfif'];

        if (!in_array($file_extension, $allowed_extensions)) {
            // Jika ekstensi tidak sesuai
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Hanya file dengan format JPG, JPEG, atau PNG yang diperbolehkan!'
                    });
                  </script>";
        } else {
            $target_dir = "module/cekmesin/uploads/";
            $target_file = $target_dir . basename($gambar);

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                // Jika file berhasil diupload, simpan nama file ke database
                $insert_query = "INSERT INTO tb_mesin (nama_mesin, nomor_seri, jenis_mesin, daya_power, bahan_bakar, gambar, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                $params = [$nama_mesin, $nomor_seri, $jenis_mesin, $daya_power, $bahan_bakar, $gambar, $status];
                $stmt = sqlsrv_query($conn, $insert_query, $params);

                if ($stmt === false) {
                    die(print_r(sqlsrv_errors(), true));
                } else {
                    echo "<script>
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Data mesin berhasil ditambahkan!'
                            }).then(() => {
                                window.location.href='pages.php?p=module/cekmesin/md_mesin.php';
                            });
                        </script>";
                }
            } else {
                echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Upload gambar gagal!'
                        });
                      </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Create Data Mesin</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0;">
    <link rel="icon" type="ico" href="assets/login/images/icon/favicon.ico">
    <link rel="stylesheet" type="text/css" href="assets/login_/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/fonts/font-awesome-4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/css/util.min.css">
    <link rel="stylesheet" type="text/css" href="assets/login_/css/main.min.css">
    <link rel="stylesheet" href="assets/support/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <script src="assets/support/sweetalert2/sweetalert2.min.js"></script>
</head>

<body>
    <div class="container-fluid chart-box mt-4">
        <!-- Main Content -->
        <main role="main" class="col-md-12">
            <h2 class="mt-4">Tambah Data Mesin</h2>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_mesin">Nama Mesin</label>
                    <input type="text" name="nama_mesin" id="nama_mesin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="nomor_seri">Nomor Seri</label>
                    <input type="text" name="nomor_seri" id="nomor_seri" class="form-control" required>
                </div>
                 <div class="form-group">
                    <label for="jenis_mesin">Jenis Mesin</label>
                    <select name="jenis_mesin" id="jenis_mesin" class="form-control" required>
                        <option value="" disabled selected>Pilih Jenis Mesin</option>
                        <option value="1">Listrik</option>
                        <option value="2">Mekanis </option>
                        <option value="3">Hidrolik </option>
                        <option value="4">Pneumatik </option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="daya_power">Daya Power</label>
                    <input type="text" name="daya_power" id="daya_power" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bahan_bakar">Bahan Bakar</label>
                    <input type="text" name="bahan_bakar" id="bahan_bakar" class="form-control" required>
                </div>
                 <div class="form-group">
                    <label for="gambar">Upload Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg, .jpeg, .png, .gif, .jfif" required>
                    <br>
                    <img id="preview" src="#" alt="Pratinjau Gambar" style="display: none; max-width: 100%; height: auto;"/>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="pages.php?p=module/cekmesin/md_mesin.php" class="btn btn-secondary">Kembali</a>
            </form>
        </main>
    </div>

    <footer class="footer mt-auto py-3 bg-light text-center chart-box">
        <div class="container">
            <span class="text-muted">Copyright &copy; 2020 PT. AT Indonesia</span>
        </div>
    </footer>

    <script src="assets/login_/vendor/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/login_/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script>
    const inputGambar = document.getElementById('gambar');
    const preview = document.getElementById('preview');

    inputGambar.addEventListener('change', function (event) {
        const file = event.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block'; // Menampilkan gambar
            };

            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none'; // Sembunyikan pratinjau jika tidak ada file
        }
    });
</script>
</body>

</html>
