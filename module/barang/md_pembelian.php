
<?php
include 'module/barang/modal/chat.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modal dalam Modal</title>

    <!-- Bootstrap & jQuery -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Pastikan modal chat muncul di atas modal pertama */
        .modal {
            z-index: 1050;
        }
        #chatModal1 {
            z-index: 1060;
        }
    </style>
</head>
<div class="modal fade" id="addpembelian" tabindex="-1" role="dialog" aria-labelledby="addpembelianLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addpembelianLabel">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card">
                    <div class="row g-0">
                        <!-- Kolom untuk gambar -->
                        <div class="col-md-4">
                            <!-- Carousel untuk lebih dari satu gambar -->
                            <div id="editGambarCarousel" class="carousel slide" data-bs-ride="carousel" style="display: none;">
                                <div class="carousel-inner" id="carouselImages">
                                    <!-- Gambar akan ditambahkan di sini secara dinamis -->
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#editGambarCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#editGambarCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>

                            <!-- Gambar preview jika hanya ada satu gambar -->
                            <img id="editGambarPreview" src="" alt="Gambar Produk" class="img-fluid rounded-start" style="width: 100%; height: auto; margin-top: 25px;" name="gambar">
                        </div>

                        <!-- Kolom untuk teks -->
                        <div class="col-md-8">
                            <div class="card-body">
                                <p class="card-text">
                                    <small class="text-muted">Pengiriman: <span id="editdaerah">Kota Jakarta Pusat</span></small>
                                </p>
                                <p class="card-text">
                                    <small class="text-muted"> 
                                        <input type="hidden" id="editIdBarang" name="id_barang" value="-">
                                    </small>
                                </p>
                                <h5 class="card-title" id="editNamaBarang" name="nama_barang">Nama Produk</h5>
                                <p class="card-text" id="editketerangan">Deskripsi produk akan muncul di sini.</p>
                                <p class="card-text">
                                    <small class="text-muted">Stok: <span id="editstok" name="stok">0</span></small>
                                </p>
                                <p class="card-text">
                                    <small class="text-muted">Pengiriman: <span id="editdaerah" name="daerah">Kota Jakarta Pusat</span></small>
                                </p>
                                <p class="card-text">
                                    <small class="text-muted">Tanggal: <span id="editTanggal" name="tanggal">-</span></small>
                                </p>
                               <p class="card-text price">
    Harga: <span id="editHargaBarang" name="harga"><?php echo 'Rp ' . number_format($row['harga'], 0, ',', '.') . ',00'; ?></span>
</p>
                                <p class="card-text">
                                    <span class="badge bg-danger">Potongan 99%</span> <span class="badge bg-warning">Rp8RB OFF</span>
                                </p>
                                <p class="card-text">
                                    <span class="badge bg-success" name="jumlah">Jumlah:</span>
                                    <span id="jumlahBarang" class="badge bg-secondary">0</span> <!-- Jumlah Barang -->
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="mb-3 w-100">
                    <label for="inputNama" class="form-label">Nama</label>
                    <input type="text" id="inputNama" name="nama" class="form-control" placeholder="Masukkan nama" required>
                </div>
                <div class="mb-3 w-100">
                    <label for="inputAlamat" class="form-label">Alamat</label>
                    <textarea id="inputAlamat" name="alamat" class="form-control" placeholder="Masukkan alamat" rows="3" required></textarea>
                </div>
                <div class="d-flex w-100">
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
                    
                    <button type="button" class="btn btn-outline-success flex-fill me-2" data-toggle="modal" data-target="#chatModal1">
                        <i class="bi bi-chat-dots"></i> Chat
                    </button>      
                   <form id="formSaveKeranjang" action="module/barang/action/md_add_to_cart.php" method="POST">
                            <input type="hidden" id="tambahIdBarang" name="id_barang">
                            <input type="hidden" id="tambahNamaBarang" name="nama_barang">
                            <input type="hidden" id="tambahStok" name="stok">
                            <input type="hidden" id="tambahHarga" name="harga">
                            <input type="hidden" id="tambahGambar" name="gambar">
                            
                            <button type="button" id="btnkeranjang" class="btn btn-warning me-2 mb-2">
                                <i class="bi bi-cart-plus-fill"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    <a href="#" class="btn btn-danger flex-fill text-white" id="btnBeliVoucher" style="background-color: #FF4500; margin-right: 10px;">
                    <i class="bi bi-basket-fill"></i> Beli Barang<span id="editHargapembelian">Rp0</span>
                    </a>
                    <form id="formSave" action="module/barang/action/md_create_pesanan.php" method="POST">
                        <!-- Input nama dan alamat -->
                        <input type="hidden" id="saveNama" name="nama">
                        <input type="hidden" id="saveAlamat" name="alamat">
                        <!-- Hidden inputs lainnya -->
                        <input type="hidden" id="saveIdBarang" name="id_barang">
                        <input type="hidden" id="saveNamaBarang" name="nama_barang">
                        <input type="hidden" id="saveJumlah" name="jumlah">
                        <input type="hidden" id="saveStok" name="stok">
                        <input type="hidden" id="saveHarga" name="harga">
                        <input type="hidden" id="saveGambar" name="gambar">
                        <button type="submit" id="btnSaveData" class="btn btn-success">
                        <i class="bi bi-credit-card-fill"></i> Checkout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  document.getElementById("btnSaveData").addEventListener("click", function () {
    // Ambil data dari modal
    const idBarang = document.getElementById("editIdBarang").textContent.trim();
    const namaBarang = document.getElementById("editNamaBarang").textContent.trim();
    const jumlah = parseInt(document.getElementById("jumlahBarang").textContent.trim(), 10);
    const stok = parseInt(document.getElementById("editstok").textContent.trim(), 10);
    const harga = parseInt(document.getElementById("editHargaBarang").textContent.replace(/[^0-9]/g, ''), 10);
    const gambar = document.getElementById("editGambarPreview").src;

    // Ambil nama dan alamat dari input
    const nama = document.getElementById("inputNama").value.trim();
    const alamat = document.getElementById("inputAlamat").value.trim();

    // Validasi data
    if (!idBarang || !namaBarang || jumlah <= 0 || stok < jumlah || harga <= 0 || !nama || !alamat) {
        alert("Data tidak valid atau belum lengkap!");
        return;
    }

    // Isi input hidden
    document.getElementById("saveIdBarang").value = idBarang;
    document.getElementById("saveNamaBarang").value = namaBarang;
    document.getElementById("saveJumlah").value = jumlah;
    document.getElementById("saveStok").value = stok;
    document.getElementById("saveHarga").value = harga;
    document.getElementById("saveGambar").value = gambar;
    document.getElementById("saveNama").value = nama;
    document.getElementById("saveAlamat").value = alamat;

    // Kirim form untuk disimpan di database
    document.getElementById("formSave").submit();
});
</script>
<script>
  document.getElementById("btnkeranjang").addEventListener("click", function (event) {
    event.preventDefault(); // Mencegah form langsung dikirim

    // Ambil data dari modal
    const idBarang = document.getElementById("editIdBarang").value.trim();
    const namaBarang = document.getElementById("editketerangan").textContent.trim(); // Pastikan ID sesuai dengan yang ada di HTML
    const stok = parseInt(document.getElementById("editstok").textContent.trim(), 10);
    const harga = parseInt(document.getElementById("editHargaBarang").textContent.replace(/[^0-9]/g, ''), 10);
    const gambar = document.getElementById("editGambarPreview").src;

    // Validasi data sebelum memasukkan ke input hidden
    if (!idBarang || !namaBarang || stok <= 0 || harga <= 0 || !gambar) {
        alert("Data tidak valid atau belum lengkap!");
        return;
    }

    // Isi input hidden pada form sebelum submit
    document.getElementById("tambahIdBarang").value = idBarang;
    document.getElementById("tambahNamaBarang").value = namaBarang;
    document.getElementById("tambahStok").value = stok;
    document.getElementById("tambahHarga").value = harga;
    document.getElementById("tambahGambar").value = gambar;

    // Submit form setelah data terisi
    document.getElementById("formSaveKeranjang").submit();
});

</script>