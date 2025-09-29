<?php
session_start(); // Mulai sesi

include '../../../config/dbkoneksi.php'; // File koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Ambil data dari form
        $id_barang = $_POST['id_barang'] ?? null;
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $alamat = trim($_POST['alamat'] ?? '');

        // Validasi input
        if (empty($id_barang) || $jumlah <= 0 || empty($nama) || empty($alamat)) {
            throw new Exception("Data tidak valid atau belum lengkap!");
        }

        // Ambil data barang berdasarkan id_barang
        $sqlBarang = "SELECT nama_barang, stok, harga, gambar FROM tb_barang WHERE id_barang = ?";
        $paramsBarang = [$id_barang];
        $stmtBarang = sqlsrv_prepare($conn, $sqlBarang, $paramsBarang);

        if (!$stmtBarang || !sqlsrv_execute($stmtBarang)) {
            throw new Exception("Gagal mengambil data barang! " . print_r(sqlsrv_errors(), true));
        }

        $barang = sqlsrv_fetch_array($stmtBarang, SQLSRV_FETCH_ASSOC);

        if (!$barang) {
            throw new Exception("Barang dengan ID tersebut tidak ditemukan!");
        }

        // Validasi stok
        if ($barang['stok'] < $jumlah) {
            throw new Exception("Stok barang tidak mencukupi!");
        }

        // Ambil data barang
        $nama_barang = $barang['nama_barang'];
        $stok = $barang['stok'];
        $harga = $barang['harga'];
        $gambar = $barang['gambar'];

        // Hitung total harga
        $harga_total = $harga * $jumlah;

        // Kurangi stok barang
        $stokBaru = $stok - $jumlah;
        $sqlUpdateStok = "UPDATE tb_barang SET stok = ? WHERE id_barang = ?";
        $paramsUpdateStok = [$stokBaru, $id_barang];
        $stmtUpdateStok = sqlsrv_prepare($conn, $sqlUpdateStok, $paramsUpdateStok);

        if (!$stmtUpdateStok || !sqlsrv_execute($stmtUpdateStok)) {
            throw new Exception("Gagal mengurangi stok barang! " . print_r(sqlsrv_errors(), true));
        }

        // Simpan transaksi
        $sqlTransaksi = "INSERT INTO tb_transaksi (id_barang, nama_barang, jumlah, stok, harga, gambar, harga_total, nama, alamat, status)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
        $paramsTransaksi = [$id_barang, $nama_barang, $jumlah, $stokBaru, $harga, $gambar, $harga_total, $nama, $alamat];
        $stmtTransaksi = sqlsrv_prepare($conn, $sqlTransaksi, $paramsTransaksi);

        if (!$stmtTransaksi || !sqlsrv_execute($stmtTransaksi)) {
            throw new Exception("Gagal menyimpan data transaksi! " . print_r(sqlsrv_errors(), true));
        }

        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Transaksi berhasil disimpan!';
        header("Location: /employee/application"); // Redirect setelah berhasil
        exit();
    } catch (Exception $e) {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = $e->getMessage();
        header("Location: /employee/application");
        exit();
    }
}
?>