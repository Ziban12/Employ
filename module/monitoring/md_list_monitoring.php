<?php
if (!isset($_SESSION)) {
    session_start();
}
include 'config/dbkoneksi3.php';
include 'module/monitoring/modal/modal_create.php';
include 'module/monitoring/modal/modal_create_target.php';
include 'module/monitoring/modal/modal_edit.php';

breadcumb($row_size = '0', $caption_parent = 'Data Customer', $caption_child = 'Data Mesin Informasion', $dashboard_link = 'pages.php?p=md_mesin.php');

$query = "SELECT * FROM CustomerData";
$stmtCustomer = sqlsrv_query($conn, $query);
if ($stmtCustomer === false) {
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Data</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <style>
        .table-responsive {
            overflow-x: auto;
            white-space: nowrap;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th:nth-child(-n+6), td:nth-child(-n+6) {
            position: sticky;
            left: 0;
            background: white;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="container-fluid chart-box mt-1 mx-2">
        <main role="main" class="col-md-12">
            <div class="d-flex justify-content-end align-items-center gap-2 mb-3">
                <a href="#" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addCustumer">
                    <i class="fa fa-plus"></i> Tambah
                </a>
                <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#addTarget">
                    <i class="fa fa-plus"></i> Target
                </a>
                <div id="export-buttons"></div> <!-- Tempat untuk tombol Export -->
            </div>
            <div class="table-responsive">
                <table id="dataTables" class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>No Rangka</th>
                            <th>No Polisi</th>
                            <th>Tahun Kendaraan</th>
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
                            <th>Tanggal Follow Up</th>
                            <th>Call Status</th>
                            <th>Connected</th>
                            <th>Contacted</th>
                            <th>Booking On Call</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = sqlsrv_fetch_array($stmtCustomer, SQLSRV_FETCH_ASSOC)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['NamaPelanggan'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['NoRangka'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['NoPolisi'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['TahunKendaraan'] ?? ''); ?></td>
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
                            <td><?= htmlspecialchars($row['TanggalFollowUp'] ?? ''); ?></td>
                            <td><?= htmlspecialchars($row['CallStatus'] ?? ''); ?></td>
                            <td><?= $row['Connected'] ? '<i class="fa-solid fa-check text-success"></i>' : '<i class="fa-solid fa-xmark text-danger"></i>'; ?></td>
                            <td><?= $row['Contacted'] ? '<i class="fa-solid fa-check text-success"></i>' : '<i class="fa-solid fa-xmark text-danger"></i>'; ?></td>
                            <td><?= $row['BookingOnCall'] ? '<i class="fa-solid fa-check text-success"></i>' : '<i class="fa-solid fa-xmark text-danger"></i>'; ?></td>
                            <td>
                            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editMonitoring"
    data-id_cutomer="<?php echo $row['id_cutomer']; ?>"
    data-connected="<?php echo htmlspecialchars($row['Connected']); ?>"
    data-contacted="<?php echo htmlspecialchars($row['Contacted']); ?>"
    data-bookingoncall="<?php echo htmlspecialchars($row['BookingOnCall']); ?>">
    Edit
</button>



    <a href="#" class="btn btn-danger btn-sm">Delete</a>
</td>

                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script>
        $(document).ready(function() {
    var table = $('#dataTables').DataTable({
        dom: 'Bfrtip',
        scrollX: true, // Memastikan tabel tidak bergeser saat di-scroll
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel"></i> Export Excel',
                className: 'btn btn-success btn-sm',
                title: 'Data Customer',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ]
    });

    // Menempatkan tombol export di atas tabel
    table.buttons().container().appendTo('.d-flex.justify-content-end');
});

          $(document).ready(function() {
            $('#editMonitoring').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget); // Tombol yang diklik
    var id = button.data('id_cutomer');
    var connected = button.data('connected');
    var contacted = button.data('contacted');
    var bookingOnCall = button.data('bookingoncall');

    // Isi data ke hidden input
    $('#editIdCustomer').val(id);

    // Atur radio button sesuai dengan data yang diterima
    $('#editConnectedNo').prop("checked", connected == 0);
    $('#editConnectedYes').prop("checked", connected == 1);

    $('#editContactedNo').prop("checked", contacted == 0);
    $('#editContactedYes').prop("checked", contacted == 1);

    $('#editBookingOnCallNo').prop("checked", bookingOnCall == 0);
    $('#editBookingOnCallYes').prop("checked", bookingOnCall == 1);
});

});


    </script>

</body>
</html>
