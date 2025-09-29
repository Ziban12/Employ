<div class="modal fade" id="addCustumer" tabindex="-1" aria-labelledby="addCustumerLabel" aria-hidden="true">
<div class="modal-dialog modal-xl"> <!-- Tambahkan kelas modal-xl untuk memperlebar modal -->
        <form method="POST" enctype="multipart/form-data" action="module/monitoring/action/ac_create.php">
            <div class="modal-content">
                <div class="modal-header">
                    <img class="banner-image" src="https://cf.shopee.co.id/file/id-11134258-7rasi-m4srdxq8cp0841" alt="Banner" style="width: 100%; height: auto;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
            </div>
            <div class="mb-3">
                <label for="no_rangka" class="form-label">No Rangka</label>
                <input type="text" class="form-control" id="no_rangka" name="no_rangka" required>
            </div>
            <div class="mb-3">
                <label for="no_polisi" class="form-label">No Polisi</label>
                <input type="text" class="form-control" id="no_polisi" name="no_polisi" required>
            </div>
            <div class="mb-3">
                <label for="tahun_kendaraan" class="form-label">Tahun Kendaraan</label>
                <input type="number" class="form-control" id="tahun_kendaraan" name="tahun_kendaraan" required>
            </div>
            <div class="mb-3">
                <label for="group_kendaraan" class="form-label">Group Kendaraan</label>
                <input type="text" class="form-control" id="group_kendaraan" name="group_kendaraan" required>
            </div>
            <div class="mb-3">
                <label for="dealer_penjual" class="form-label">Dealer Penjual</label>
                <input type="text" class="form-control" id="dealer_penjual" name="dealer_penjual" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="alamat_pelanggan" class="form-label">Alamat Pelanggan</label>
                <textarea class="form-control" id="alamat_pelanggan" name="alamat_pelanggan" required></textarea>
            </div>
            <div class="mb-3">
                <label for="kode_pos" class="form-label">Kode Pos</label>
                <input type="text" class="form-control" id="kode_pos" name="kode_pos" required>
            </div>
            <div class="mb-3">
                <label for="no_telp_pelanggan" class="form-label">No Telp Pelanggan</label>
                <input type="text" class="form-control" id="no_telp_pelanggan" name="no_telp_pelanggan" required>
            </div>
            <div class="mb-3">
                <label for="no_hp_pelanggan" class="form-label">No HP Pelanggan</label>
                <input type="text" class="form-control" id="no_hp_pelanggan" name="no_hp_pelanggan" required>
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label for="nama_pemakai" class="form-label">Nama Pemakai</label>
        <input type="text" class="form-control" id="nama_pemakai" name="nama_pemakai" required>
    </div>
    <div class="mb-3">
        <label for="alamat_pemakai" class="form-label">Alamat Pemakai</label>
        <textarea class="form-control" id="alamat_pemakai" name="alamat_pemakai" required></textarea>
    </div>
    <div class="mb-3">
        <label for="no_telp_pemakai" class="form-label">No Telp Pemakai</label>
        <input type="text" class="form-control" id="no_telp_pemakai" name="no_telp_pemakai" required>
    </div>
    <div class="mb-3">
        <label for="tgl_service_sebelumnya" class="form-label">Tanggal Service Sebelumnya</label>
        <input type="date" class="form-control" id="tgl_service_sebelumnya" name="tgl_service_sebelumnya" required>
    </div>
    <div class="mb-3">
        <label for="km_service_sebelumnya" class="form-label">KM Service Sebelumnya</label>
        <input type="number" class="form-control" id="km_service_sebelumnya" name="km_service_sebelumnya" required>
    </div>
    <div class="mb-3">
        <label for="tgl_next_service" class="form-label">Tanggal Next Service</label>
        <input type="date" class="form-control" id="tgl_next_service" name="tgl_next_service" required>
    </div>
    <div class="mb-3">
        <label for="km_next_service" class="form-label">KM Next Service</label>
        <input type="number" class="form-control" id="km_next_service" name="km_next_service" required>
    </div>
    <div class="mb-3">
        <label for="kategori_data" class="form-label">Kategori Data</label>
        <input type="text" class="form-control" id="kategori_data" name="kategori_data" required>
    </div>
   
   
</div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>


