<?php
// Ambil jumlah pelanggan yang telah dihubungi
$queryPelangganContacted = "SELECT COUNT(*) AS total_contacted FROM CustomerData WHERE Contacted = 1";
$stmtPelangganContacted = sqlsrv_query($conn, $queryPelangganContacted);
$totalPelangganContacted = ($stmtPelangganContacted && $rowContacted = sqlsrv_fetch_array($stmtPelangganContacted, SQLSRV_FETCH_ASSOC)) ? $rowContacted['total_contacted'] : 0;
?>

<div class="modal fade" id="PelangganModal" tabindex="-1" aria-labelledby="PelangganModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-custom">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="PelangganModalLabel">Detail Pelanggan yang Dihubungi (<?= $totalPelangganContacted; ?>)</h5>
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
                                <th>Connected</th>
                                <th>Contacted</th>
                                <th>Nama SA</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $no = 1;
                        $queryCustomer = "SELECT NamaPelanggan, NoRangka, TanggalFollowUp, NoPolisi, TahunKendaraan, 
                                          GroupKendaraan, DealerPenjual, AlamatPelanggan, KodePos, 
                                          NoTelpPelanggan, NoHPPelanggan, NamaPemakai, AlamatPemakai, 
                                          NoTelpPemakai, NamaSA 
                                          FROM CustomerData 
                                          WHERE Contacted = 1"; // Filter hanya pelanggan yang sudah dihubungi

                        $stmtCustomer = sqlsrv_query($conn, $queryCustomer);
                        
                        while ($row = sqlsrv_fetch_array($stmtCustomer, SQLSRV_FETCH_ASSOC)) { ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['NamaPelanggan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoRangka'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['NoPolisi'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['TahunKendaraan'] ?? ''); ?></td>
                                    <td><?= htmlspecialchars($row['TanggalFollowUp'] ?? ''); ?></td>
                                    <td><?= '<i class="fa-solid fa-check text-success"></i>'; ?></td>
                            <td><?=  '<i class="fa-solid fa-check text-success"></i>'; ?></td>
                                    <td><?= htmlspecialchars($row['NamaSA'] ?? ''); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <p><em>Menampilkan semua pelanggan yang telah dihubungi.</em></p>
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
