<?php
// Pastikan variabel bulanFilter dan tahunFilter memiliki nilai default
$bulanFilter = isset($_POST['bulan']) ? $_POST['bulan'] : date('m');
$tahunFilter = isset($_POST['tahun']) ? $_POST['tahun'] : date('Y');
?>
<div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-custom"> <!-- Tambahkan class custom -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel">Detail Total Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table id="dataTables" class="table table-striped table-bordered" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>No Rangka</th>
                                <th>No Polisi</th>
                                <th>Tahun Kendaraan</th>
                                <th>Tanggal Follow Up</th>
                                <th>Group Kendaraan</th>
                                <th>Dealer Penjual</th>
                                <th>Alamat Pelanggan</th>
                                <th>Kode Pos</th>
                                <th>No Telp Pelanggan</th>
                                <th>No HP Pelanggan</th>
                                <th>Nama Pemakai</th>
                                <th>Alamat Pemakai</th>
                                <th>No Telp Pemakai</th>
                                <th>Nama SA</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $no = 1;
                        $queryCustomer = "SELECT NamaPelanggan, NoRangka, TanggalFollowUp, NoPolisi, TahunKendaraan, 
                                          GroupKendaraan, DealerPenjual, AlamatPelanggan, KodePos, 
                                          NoTelpPelanggan, NoHPPelanggan, NamaPemakai, AlamatPemakai, 
                                          NoTelpPemakai, NamaSA, CallStatus 
                                          FROM CustomerData 
                                          WHERE MONTH(TanggalFollowUp) = ? AND YEAR(TanggalFollowUp) = ?";
                        $stmtCustomer = sqlsrv_prepare($conn, $queryCustomer, [$bulanFilter, $tahunFilter]);
                        sqlsrv_execute($stmtCustomer);
                        
                        while ($row = sqlsrv_fetch_array($stmtCustomer, SQLSRV_FETCH_ASSOC)) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['NamaPelanggan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoRangka'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoPolisi'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['TahunKendaraan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['TanggalFollowUp'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['GroupKendaraan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['DealerPenjual'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['AlamatPelanggan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['KodePos'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoTelpPelanggan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoHPPelanggan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NamaPemakai'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['AlamatPemakai'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoTelpPemakai'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NamaSA'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['CallStatus'] ?? ''); ?></td>
                                   
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <p><em>Menampilkan semua data pelanggan.</em></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan Bootstrap jika belum ada -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Tambahkan DataTables untuk fitur pencarian dan sorting -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#dataTables').DataTable({
            "scrollX": true
        });
    });
</script>
