<?php
session_start();
include '../../../config/   .php'; // Pastikan koneksi database benar

if (!isset($conn) || !$conn instanceof mysqli) {
    die(json_encode(["status" => "error", "message" => "Koneksi database tidak valid."]));
}

// Periksa apakah ada barang dalam keranjang
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode([]);
    exit;
}

// Ambil daftar ID barang dari session
$id_list = array_keys($_SESSION['cart']);
if (empty($id_list)) {
    echo json_encode([]);
    exit;
}

// Gunakan prepared statement untuk keamanan
$id_placeholders = implode(',', array_fill(0, count($id_list), '?'));
$query = "SELECT id_barang, nama_barang, harga, keterangan, stok, daerah, tanggal, gambar 
          FROM barang 
          WHERE id_barang IN ($id_placeholders)";

$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat('i', count($id_list)), ...$id_list);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $id_barang = $row['id_barang'];
    $row['quantity'] = $_SESSION['cart'][$id_barang] ?? 1; // Pastikan ada quantity
    $data[] = $row;
}

// Debug output untuk memeriksa hasil query
error_log(json_encode($data));

echo json_encode($data);
?>
