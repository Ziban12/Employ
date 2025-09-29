<?php
breadcumb($row_size = '0', $caption_parent = 'Data Casting', $caption_child = 'Data Mesin Informasi', $dashboard_link = 'pages.php?p=md_mesin.php');
include 'config/dbkoneksi2.php';
include 'module/casting/modal/modal_edit.php';
// Cek jika ada pesan dari session dan tampilkan SweetAlert
if (isset($_SESSION['status']) && isset($_SESSION['message'])) {
    $status = $_SESSION['status'];
    $message = $_SESSION['message'];

    echo "
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '" . ($status == 'success' ? 'Berhasil!' : 'Gagal!') . "',
                text: '$message',
                icon: '" . ($status == 'success' ? 'success' : 'error') . "',
                confirmButtonText: 'OK'
            });
        });
    </script>";

    // Hapus session setelah ditampilkan
    unset($_SESSION['status']);
    unset($_SESSION['message']);
}
?>
<body>
    <div class="container-fluid chart-box mt-1 mx-2">
        <main role="main" class="col-md-12">
    
        <!-- Form Tambah Data (Awalnya Tersembunyi) -->
        <div id="formTambah" class="card shadow-sm p-4 mb-4 container-fluid" style="display: none;">
            <h5 class="mb-3 font-weight-bold">Form Tambah Data</h5>
            <form id="tambahDataForm" method="post" action="module/casting/action/ac.create.php">
                
                
                <!-- Baris 1 -->
                <div class="row">
                    <div class="col-md-4">
                    <div class="form-group">
                <label for="AreaCode">Area Code <span class="text-danger">*</span></label>
                <select class="form-control" id="AreaCode" name="AreaCode" required onchange="updateOptions()">
                    <option value="ACE01">ACE01</option>
                    <option value="ACE02">ACE02</option>
                    <option value="DISA02">DISA02</option>
                    <option value="DISA03">DISA03</option>
                </select>
            </div>
            <div class="form-group">
                <label for="ProcessCode">Process Code <span class="text-danger">*</span></label>
                <select class="form-control" id="ProcessCode" name="ProcessCode" required>
                    <!-- Options will be dynamically added here -->
                </select>
            </div>
            <div class="form-group">
                <label for="SubProcessCode">Sub Process Code <span class="text-danger">*</span></label>
                <select class="form-control" id="SubProcessCode" name="SubProcessCode" required>
                    <!-- Options will be dynamically added here -->
                </select>
            </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="ProductCode">Product Code</label>
                            <input type="text" class="form-control" id="ProductCode" name="ProductCode" required>
                        </div>
                        <div class="form-group">
                            <label for="STOCode">STO Code</label>
                            <input type="text" class="form-control" id="STOCode" name="STOCode" required>
                        </div>
                        <div class="form-group">
                            <label for="LineCode">Line Code</label>
                            <input type="text" class="form-control" id="LineCode" name="LineCode" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="CastingSTOCode">Casting STO Code</label>
                            <input type="text" class="form-control" id="CastingSTOCode" name="CastingSTOCode">
                        </div>
                        <div class="form-group">
                            <label for="PartNumber">Part Number</label>
                            <input type="text" class="form-control" id="PartNumber" name="PartNumber" required>
                        </div>
                        <div class="form-group">
                            <label for="PartName">Part Name</label>
                            <input type="text" class="form-control" id="PartName" name="PartName">
                        </div>
                    </div>
                </div>

                <!-- Baris 2 -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="AliasName">Alias Name</label>
                            <input type="text" class="form-control" id="AliasName" name="AliasName">
                        </div>
                        <div class="form-group">
                            <label for="MaterialType">Material Type</label>
                            <input type="text" class="form-control" id="MaterialType" name="MaterialType">
                        </div>
                        <div class="form-group">
                            <label for="MaterialGrade">Material Grade</label>
                            <input type="text" class="form-control" id="MaterialGrade" name="MaterialGrade">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="CycleTime">Cycle Time</label>
                            <input type="number" class="form-control" id="CycleTime" name="CycleTime">
                        </div>
                        <div class="form-group">
                            <label for="Cavity">Cavity</label>
                            <input type="number" class="form-control" id="Cavity" name="Cavity">
                        </div>
                        <div class="form-group">
                            <label for="Mold">Mold</label>
                            <input type="number" class="form-control" id="Mold" name="Mold">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="MoldPerLadle">Mold Per Ladle</label>
                            <input type="number" class="form-control" id="MoldPerLadle" name="MoldPerLadle">
                        </div>
                        <div class="form-group">
                            <label for="PouringTimePerLadleSecond">Pouring Time Per Ladle Second</label>
                            <input type="number" class="form-control" id="PouringTimePerLadleSecond" name="PouringTimePerLadleSecond">
                        </div>
                        <div class="form-group">
                            <label for="TotalLaddle">Total Ladle</label>
                            <input type="number" class="form-control" id="TotalLaddle" name="TotalLaddle">
                        </div>
                    </div>
                </div>
                <!-- Baris 3 -->
                <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="Tonasse">Tonasse</label>
                    <input type="number" step="0.01" class="form-control" id="Tonasse" name="Tonasse">
                </div>
                <div class="form-group">
                    <label for="ChargingTimePlan">Charging Time Plan</label>
                    <input type="number" class="form-control" id="ChargingTimePlan" name="ChargingTimePlan">
                </div>
            </div>
        </div>
        
        <div class="text-right">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>
            <button type="button" id="btnBatal" class="btn btn-danger">
                <i class="fas fa-times"></i> Batal
            </button>
        </div>
    </form>
</div>
<script>
    $(document).ready(function () {
        $('#btnTambah').click(function () {
            $('#formTambah').slideToggle();
        });
        $('#btnBatal').click(function () {
            $('#formTambah').slideUp();
        });
    });
</script>
<script>
    // Data for AreaCode, ProcessCode, and SubProcessCode
    const data = {
        ACE01: [
            { process: "MLD", subprocess: "MLD" },
            { process: "MLT", subprocess: "MLT" },
            { process: "TPG", subprocess: "TPG" }
        ],
        ACE02: [
            { process: "MLD", subprocess: "MLD" },
            { process: "MLT", subprocess: "MLT" },
            { process: "TPG", subprocess: "TPG" }
        ],
        DISA02: [
            { process: "MLD", subprocess: "MLD" },
            { process: "MLT", subprocess: "MLT" },
            { process: "TPG", subprocess: "TPG" }
        ],
        DISA03: [
            { process: "MLD", subprocess: "MLD" },
            { process: "MLT", subprocess: "MLT" },
            { process: "TPG", subprocess: "TPG" }
        ]
    };

    // Function to update the ProcessCode and SubProcessCode dropdowns
    function updateOptions() {
        const areaCode = document.getElementById('AreaCode').value;
        const processCodeSelect = document.getElementById('ProcessCode');
        const subProcessCodeSelect = document.getElementById('SubProcessCode');

        // Clear previous options
        processCodeSelect.innerHTML = '';
        subProcessCodeSelect.innerHTML = '';

        // Get the relevant data based on AreaCode
        const options = data[areaCode] || [];

        // Add new options to ProcessCode dropdown
        options.forEach(option => {
            const processOption = document.createElement('option');
            processOption.value = option.process;
            processOption.textContent = option.process;
            processCodeSelect.appendChild(processOption);

            const subProcessOption = document.createElement('option');
            subProcessOption.value = option.subprocess;
            subProcessOption.textContent = option.subprocess;
            subProcessCodeSelect.appendChild(subProcessOption);
        });
    }

    // Initial update when the page loads
    window.onload = updateOptions;
</script>
<div class="d-flex justify-content-end align-items-center gap-2 mb-3">
        <button id="btnTambah" class="btn btn-primary btn-sm">
    <i class="fa fa-plus"></i> Tambah
</button>
        </div>
        <div class="table-responsive">
            <table id="dataTables" class="table table-striped table-bordered mt-5">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Area Code</th>
                        <th>Process Code</th>
                        <th>Sub Process Code</th>
                        <th>Product Code</th>
                        <th>STO Code</th>
                        <th>Casting STO Code</th>
                        <th>Part Number</th>
                        <th>Part Name</th>
                        <th>Alias Name</th>
                        <th>Material Type</th>
                        <th>Material Grade</th>
                        <th>Cycle Time</th>
                        <th>Cavity</th>
                        <th>Mold</th>
                        <th>Mold Per Ladle</th>
                        <th>Pouring Time Per Ladle Second</th>
                        <th>Total Ladle</th>
                        <th>Tonasse</th>
                        <th>Charging Time Plan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query to get data from mt_product_casting table
                    $query = "SELECT TOP (1000) [AreaCode], [ProcessCode], [SubProcessCode], [ProductCode], [STOCode], 
                              [CastingSTOCode], [PartNumber], [PartName], [AliasName], [MaterialType], [MaterialGrade], 
                              [CycleTime], [Cavity], [Mold], [MoldPerLadle], [PouringTimePerLaddleSecond], [TotalLaddle], 
                              [Tonasse], [ChargingTimePlan]
                              FROM [PRD].[dbo].[mt_product_casting] order by RecID desc";
                    $stmtBarang = sqlsrv_query($conn, $query);

                    // Check if data is available
                    if ($stmtBarang === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }

                    $no = 1;
                    while ($row = sqlsrv_fetch_array($stmtBarang, SQLSRV_FETCH_ASSOC)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['AreaCode'] != 0 ? htmlspecialchars($row['AreaCode']) : ''; ?></td>
                            <td><?php echo $row['ProcessCode'] != 0 ? htmlspecialchars($row['ProcessCode']) : ''; ?></td>
                            <td><?php echo $row['SubProcessCode'] != 0 ? htmlspecialchars($row['SubProcessCode']) : ''; ?></td>
                            <td><?php echo $row['ProductCode'] != 0 ? htmlspecialchars($row['ProductCode']) : ''; ?></td>
                            <td><?php echo $row['STOCode'] != 0 ? htmlspecialchars($row['STOCode']) : ''; ?></td>
                            <td><?php echo $row['CastingSTOCode'] != 0 ? htmlspecialchars($row['CastingSTOCode']) : ''; ?></td>
                            <td><?php echo $row['PartNumber'] != 0 ? htmlspecialchars($row['PartNumber']) : ''; ?></td>
                            <td><?php echo $row['PartName'] != 0 ? htmlspecialchars($row['PartName']) : ''; ?></td>
                            <td><?php echo $row['AliasName'] != 0 ? htmlspecialchars($row['AliasName']) : ''; ?></td>
                            <td><?php echo $row['MaterialType'] != 0 ? htmlspecialchars($row['MaterialType']) : ''; ?></td>
                            <td><?php echo $row['MaterialGrade'] != 0 ? htmlspecialchars($row['MaterialGrade']) : ''; ?></td>
                            <td><?php echo (!empty($row['CycleTime']) && $row['CycleTime'] != 0) ? htmlspecialchars($row['CycleTime']) : ''; ?></td>
                            <td><?php echo (!empty($row['Cavity']) && $row['Cavity'] != 0) ? htmlspecialchars($row['Cavity']) : ''; ?></td>
                            <td><?php echo (!empty($row['Mold']) && $row['Mold'] != 0) ? htmlspecialchars($row['Mold']) : ''; ?></td>
                            <td><?php echo (!empty($row['MoldPerLadle']) && $row['MoldPerLadle'] != 0) ? htmlspecialchars($row['MoldPerLadle']) : ''; ?></td>
                            <td><?php echo (!empty($row['PouringTimePerLaddleSecond']) && $row['PouringTimePerLaddleSecond'] != 0) ? htmlspecialchars($row['PouringTimePerLaddleSecond']) : ''; ?></td>
                            <td><?php echo (!empty($row['TotalLaddle']) && $row['TotalLaddle'] != 0) ? htmlspecialchars($row['TotalLaddle']) : ''; ?></td>
                            <td><?php echo (!empty($row['Tonasse']) && $row['Tonasse'] != 0) ? htmlspecialchars($row['Tonasse']) : ''; ?></td>
                            <td><?php echo (!empty($row['ChargingTimePlan']) && $row['ChargingTimePlan'] != 0) ? htmlspecialchars($row['ChargingTimePlan']) : ''; ?></td>


                            <td>
                            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#editcasting"
                            data-areacode="<?php echo htmlspecialchars($row['AreaCode'] ?? ''); ?>"
                            data-processcode="<?php echo htmlspecialchars($row['ProcessCode'] ?? ''); ?>"
                            data-subprocesscode="<?php echo htmlspecialchars($row['SubProcessCode'] ?? ''); ?>"
                            data-productcode="<?php echo htmlspecialchars($row['ProductCode'] ?? ''); ?>"
                            data-stocode="<?php echo htmlspecialchars($row['STOCode'] ?? ''); ?>"
                            data-castingstocode="<?php echo htmlspecialchars($row['CastingSTOCode'] ?? ''); ?>"
                            data-partnumber="<?php echo htmlspecialchars($row['PartNumber'] ?? ''); ?>"
                            data-partname="<?php echo htmlspecialchars($row['PartName'] ?? ''); ?>"
                            data-aliasname="<?php echo htmlspecialchars($row['AliasName'] ?? ''); ?>"
                            data-materialtype="<?php echo htmlspecialchars($row['MaterialType'] ?? ''); ?>"
                            data-materialgrade="<?php echo htmlspecialchars($row['MaterialGrade'] ?? ''); ?>"
                            data-cycletime="<?php echo htmlspecialchars($row['CycleTime'] ?? '-'); ?>"
                            data-cavity="<?php echo htmlspecialchars($row['Cavity'] ?? '-'); ?>"
                            data-mold="<?php echo htmlspecialchars($row['Mold'] ?? '-'); ?>"
                            data-moldperladle="<?php echo htmlspecialchars($row['MoldPerLadle'] ?? '-'); ?>"
                            data-pouringtimeperladdle="<?php echo htmlspecialchars($row['PouringTimePerLaddleSecond'] ?? '-'); ?>"
                            data-totalladdle="<?php echo htmlspecialchars($row['TotalLaddle'] ?? '-'); ?>"
                            data-tonasse="<?php echo htmlspecialchars($row['Tonasse'] ?? '-'); ?>"
                            data-chargingtimeplan="<?php echo htmlspecialchars($row['ChargingTimePlan'] ?? '-'); ?>">
                            Edit
                        </button>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>
    <!-- Footer -->
   
    <!-- DataTables JS -->
<script>
   $(document).ready(function () {
    // Ketika modal ditampilkan
    $('#editcasting').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Ambil tombol yang diklik
    var modal = $(this); // Referensi modal

    // Fungsi untuk memastikan input kosong jika tidak ada data
    function setInputValue(inputId, data) {
        // Jika data kosong, kosongkan input, jika tidak, isi dengan data
        modal.find(inputId).val(data ? data : ''); 
    }
    // Set nilai pada modal form
    setInputValue('#editAreaCode', button.data('areacode'));
    setInputValue('#editProcessCode', button.data('processcode'));
    setInputValue('#editSubProcessCode', button.data('subprocesscode'));
    setInputValue('#editProductCode', button.data('productcode'));
    setInputValue('#editSTOCode', button.data('stocode'));
    setInputValue('#editCastingSTOCode', button.data('castingstocode'));
    setInputValue('#editPartNumber', button.data('partnumber'));
    setInputValue('#editPartName', button.data('partname'));
    setInputValue('#editAliasName', button.data('aliasname'));
    setInputValue('#editMaterialType', button.data('materialtype'));
    setInputValue('#editMaterialGrade', button.data('materialgrade'));
    setInputValue('#editCycleTime', button.data('cycletime'));
    setInputValue('#editCavity', button.data('cavity'));
    setInputValue('#editMold', button.data('mold'));
    setInputValue('#editMoldPerLadle', button.data('moldperladle'));
    setInputValue('#editPouringTimePerLaddle', button.data('pouringtimeperladdle'));
    setInputValue('#editTotalLaddle', button.data('totalladdle'));
    setInputValue('#editTonasse', button.data('tonasse'));
    setInputValue('#editChargingTimePlan', button.data('chargingtimeplan'));
});
});
</script>
<script>
        $(document).ready(function() {
            $('#dataTables').DataTable();
        });

        <?php if (isset($_SESSION['success_message'])) { ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo $_SESSION['success_message']; ?>'
            });
        <?php unset($_SESSION['success_message']); } ?>
    </script>
</body>
</html>