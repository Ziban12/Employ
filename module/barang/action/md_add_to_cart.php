<?php
session_start();
include '../../../config/dbkoneksi.php';  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
               $nama_barang = $_POST['nama_barang'] ?? null;
        $stok = $_POST['stok'] ?? null;
        $harga = $_POST['harga'] ?? null;
        $gambar = $_POST['gambar'] ?? null;

         if (empty($nama_barang) || empty($stok) || empty($harga) || empty($gambar)) {
            throw new Exception("Data tidak valid atau belum lengkap!");
        }

       
        $sqlGetLastId = "SELECT MAX(id_barang) AS last_id FROM tb_barang";
        $stmtGetLastId = sqlsrv_query($conn, $sqlGetLastId);
        
        if ($stmtGetLastId === false) {
            throw new Exception("Gagal mengambil ID terakhir! " . print_r(sqlsrv_errors(), true));
        }

        $row = sqlsrv_fetch_array($stmtGetLastId, SQLSRV_FETCH_ASSOC);
        $last_id = $row['last_id'] ?? 0; 
        $id_barang = $last_id + 1; 

        
        $sqlTransaksi = "INSERT INTO tb_keranjang (id_barang, nama_barang, stok, harga, gambar) VALUES (?, ?, ?, ?, ?)";
        $paramsTransaksi = [$id_barang, $nama_barang, $stok, $harga, $gambar];

        $stmtTransaksi = sqlsrv_query($conn, $sqlTransaksi, $paramsTransaksi);
        if ($stmtTransaksi === false) {
            throw new Exception("Gagal menyimpan data ke keranjang! " . print_r(sqlsrv_errors(), true));
        }

        ssage**
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Barang berhasil ditambahkan ke keranjang!';

        **
        header("Location: /employee/application");
        exit();
    } catch (Exception $e) {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = $e->getMessage();
        header("Location: /employee/application");
        exit();
    }
}
?>
