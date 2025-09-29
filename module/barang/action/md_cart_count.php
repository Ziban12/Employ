<?php
include 'config/dbkoneksi.php';


$sqlCount = "SELECT COUNT(*) AS jumlah FROM tb_keranjang";
$stmtCount = sqlsrv_query($conn, $sqlCount);
$rowCount = sqlsrv_fetch_array($stmtCount, SQLSRV_FETCH_ASSOC);
$jumlah_keranjang = $rowCount['jumlah']; 
?>
