<?php
include 'config/dbkoneksi.php';
include 'module/cekmesin/action/delete_ms.php';
breadcumb($row_size = '0', $caption_parent='Data Mesin', $caption_child ='Data Mesin Informasion', $dashboard_link = 'pages.php?p=md_mesin.php'); 

// include 'module/cekmesin/action/export_pdf_ms.php';

// Query untuk membaca data dari database
$read_query = "SELECT * FROM tb_mesin WHERE status = 0";
$stmt = sqlsrv_query($conn, $read_query);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

if (isset($_SESSION['status'])) {
    $status = $_SESSION['status'];
    $message = $_SESSION['message'];

    // Menampilkan SweetAlert berdasarkan status
    if ($status == 'success') {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js'></script>
        <script>
            Swal.fire({
                title: 'Berhasil!',
                text: '$message',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        </script>";
    } elseif ($status == 'error') {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11.0.19/dist/sweetalert2.min.js'></script>
        <script>
            Swal.fire({
                title: 'Gagal!',
                text: '$message',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        </script>";
    }

    // Menghapus status dan pesan setelah ditampilkan
    unset($_SESSION['status']);
    unset($_SESSION['message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Read Data</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0;">
    <link rel="icon" type="ico" href="assets/login/images/icon/favicon.ico">
    <link rel="stylesheet" href="assets/support/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <link rel="stylesheet" type="text/css" href="assets/custom-style.css">
    <link href="DataTables/datatables.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/support/sweetalert2/sweetalert2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>
<div class="container-fluid chart-box mt-1 mx-2" style="margin-right: 10px;">


    <main role="main" class="col-md-12"> 
        <!-- <h1 class="mt-4">Data Mesin</h1> -->
        
        <!-- Filter Status Mesin -->
        <label for="statusFilter">Filter Status Mesin:</label>
      <div class="d-flex align-items-center gap-3 mb-3">
    <!-- Radio Buttons -->
    <div class="d-flex align-items-center gap-2">
        <input type="radio" id="all" name="status" value="all" onchange="filterStatus()"
               <?php echo (isset($_GET['status']) && $_GET['status'] == 'all') ? 'checked' : ''; ?>>
        <label for="all" class="me-3">All</label>

        <input type="radio" id="statusAktif" name="status" value="aktif" onchange="filterStatus()"
               <?php echo (isset($_GET['status']) && $_GET['status'] == 'aktif') ? 'checked' : ''; ?>>
        <label for="statusAktif" class="me-3">AKTIF</label>

        <input type="radio" id="statusTidakAktif" name="status" value="tidak_aktif" onchange="filterStatus()"
               <?php echo (isset($_GET['status']) && $_GET['status'] == 'tidak_aktif') ? 'checked' : ''; ?>>
        <label for="statusTidakAktif" class="me-3">TIDAK AKTIF</label>
    </div>
</div>


<div class="d-flex justify-content-end align-items-center gap-2 mb-7">
    <!-- Tombol Tambah -->
    <a href="pages.php?p=module/cekmesin/action/create_ms.php" class="btn btn-primary btn-sm">
        <i class="fa fa-plus"></i> Tambah
    </a>

    <!-- Tombol Export PDF -->
    <a href="pages.php?p=module/cekmesin/action/print_data.php" class="btn btn-info btn-sm">
        <i class="fa fa-download"></i> Print
    </a>

    <!-- Tombol Detail -->
    <a href="pages.php?p=module/cekmesin/action/detail.php" class="btn btn-secondary btn-sm">
        <i class="fa fa-info-circle"></i> Detail
    </a>

    <!-- Tombol Export Excel -->
    <form id="exportForm" action="module/cekmesin/action/export_pdf.php" method="POST">
    <button type="submit" id="exportPdf" class="btn btn-danger btn-sm">
        <i class="fa fa-file-pdf"></i> Export PDF
    </button>
</form>

<form id="exportForm" action="module/cekmesin/action/export_excel.php" method="POST">
    <button type="submit" id="exportExcel" class="btn btn-primary btn-sm">
        <i class="fa fa-file-excel"></i> Export Excel
    </button>
</form>



</a>



</div>


        <table id="dataTables" class="table table-striped table-bordered mt-4">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mesin</th>
                    <th>Nomor Seri</th>
                    <th>Jenis Mesin</th>
                    <th>Daya Power</th>
                    <th>Bahan Bakar</th>
                    <th>Gambar</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="mesinTableBody">
                <?php 
                // Default status filter is 'all'
                $statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';
                
                // Modify the query based on the filter
                $whereClause = '';
                if ($statusFilter === 'aktif') {
                    $whereClause = " WHERE status = 0"; // assuming 0 means "AKTIF"
                } elseif ($statusFilter === 'tidak_aktif') {
                    $whereClause = " WHERE status != 0"; // assuming any value other than 0 means "TIDAK AKTIF"
                }

                $query = "SELECT * FROM tb_mesin" . $whereClause;
                $stmt = sqlsrv_query($conn, $query);
                $no = 1; 
                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                    // Check if status is not active (assuming not active is any status other than 0)
                    $isInactive = $row['status'] != 0; // assuming any non-zero status is "tidak_aktif"
                ?>
                    <tr style="background-color: <?php echo $isInactive ? 'red' : 'transparent'; ?>;">
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_mesin']); ?></td>
                        <td><?php echo htmlspecialchars($row['nomor_seri']); ?></td>
                        <td>
                            <?php
                            $mesinLabels = [
                                1 => "Listrik",
                                2 => "Mekanis",
                                3 => "Hidrolik",
                                4 => "Pneumatik",
                            ];
                            echo htmlspecialchars($mesinLabels[$row['jenis_mesin']] ?? 'Tidak diketahui');
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['daya_power']); ?></td>
                        <td><?php echo htmlspecialchars($row['bahan_bakar']); ?></td>
                        <td>
                            <?php
                            $file_path = "module/cekmesin/uploads/" . htmlspecialchars($row['gambar']);
                            if (!empty($row['gambar']) && file_exists($file_path)) { ?>
                                <img src="<?php echo $file_path; ?>" alt="Gambar Mesin" style="width: 100px; height: auto; cursor: pointer;" onclick="openImageModal('<?php echo $file_path; ?>')">
                            <?php } else { ?>
                                <span>Tidak ada gambar</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if (!$isInactive) { ?>
                                <!-- Tombol Edit, Delete, Kirim Email hanya tampil jika mesin tidak aktif -->
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editMesinModal"
                                         data-id_mesin="<?php echo $row['id_mesin']; ?>"
                                         data-nama_mesin="<?php echo htmlspecialchars($row['nama_mesin']); ?>"
                                         data-nomor_seri="<?php echo htmlspecialchars($row['nomor_seri']); ?>"
                                         data-jenis_mesin="<?php echo htmlspecialchars($row['jenis_mesin']); ?>"
                                         data-daya_power="<?php echo htmlspecialchars($row['daya_power']); ?>"
                                         data-bahan_bakar="<?php echo htmlspecialchars($row['bahan_bakar']); ?>"
                                         data-gambar="<?php echo htmlspecialchars($row['gambar']); ?>">
                                            Edit
                                        </button>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    <input type="hidden" name="delete_id" value="<?php echo $row['id_mesin']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                <button type="button" class="btn btn-success" data-toggle="modal" data-target="#sendemail"
                                    data-id_mesin="<?php echo $row['id_mesin']; ?>"
                                    data-nama_mesin="<?php echo htmlspecialchars($row['nama_mesin']); ?>"
                                    data-nomor_seri="<?php echo htmlspecialchars($row['nomor_seri']); ?>"
                                    data-jenis_mesin="<?php echo htmlspecialchars($row['jenis_mesin']); ?>"
                                    data-daya_power="<?php echo htmlspecialchars($row['daya_power']); ?>"
                                    data-bahan_bakar="<?php echo htmlspecialchars($row['bahan_bakar']); ?>"
                                    data-gambar="<?php echo htmlspecialchars($row['gambar']); ?>">
                                    <i class="fa fa-download"></i> Kirim Email
                                </button>
                            <?php } else { ?>
                                <!-- Jika mesin tidak aktif, tombol tidak tampil -->
                                <span>Tombol tidak tersedia</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>
</div>

<!-- Modal for Image Preview -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Preview Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center">
                <img id="modalImage" src="" alt="Gambar Mesin" class="img-fluid" style="max-width: 90%; max-height: 80vh;">
            </div>

        </div>
    </div>
</div>

<script>
    function openImageModal(imagePath) {
        document.getElementById('modalImage').src = imagePath;
        var myModal = new bootstrap.Modal(document.getElementById('imageModal'));
        myModal.show();
    }
</script>




<script>
    // Function to handle the status filter change
    function filterStatus() {
        const status = document.querySelector('input[name="status"]:checked').value;
        window.location.href = `?status=${status}`;
    }
</script>

    

    <!-- Modal Edit -->
    <div class="modal fade" id="editMesinModal" tabindex="-1" aria-labelledby="editMesinModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editMesinModalLabel">Edit Data Mesin</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editMesinForm" method="POST" action="module/cekmesin/action/md_edit_ms.php" enctype="multipart/form-data">
                        <input type="hidden" name="id_mesin" id="id_mesin">
                        <input type="hidden" name="current_gambar" id="current_gambar">
                        <div class="form-group">
                            <label for="nama_mesin">Nama Mesin</label>
                            <input type="text" name="nama_mesin" id="nama_mesin" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_seri">Nomor Seri</label>
                            <input type="text" name="nomor_seri" id="nomor_seri" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_mesin">Jenis Mesin</label>
                            <select name="jenis_mesin" id="jenis_mesin" class="form-control" required>
                                <option value="" disabled selected>Pilih Jenis Mesin</option>
                                <option value="1">Listrik</option>
                                <option value="2">Mekanis</option>
                                <option value="3">Hidrolik</option>
                                <option value="4">Pneumatik</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="daya_power">Daya Power</label>
                            <input type="text" name="daya_power" id="daya_power" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="bahan_bakar">Bahan Bakar</label>
                            <input type="text" name="bahan_bakar" id="bahan_bakar" class="form-control" required>
                        </div>
                        <div class="form-group">
                        <label for="gambar">Gambar Mesin</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                        <!-- Existing image preview -->
                        <img src="" width="400px" id="pict" style="margin-top: 20px;">
                    </div>
                        <button type="submit" class="btn btn-primary">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Send Email -->
    <div class="modal fade" id="sendemail" tabindex="-1" aria-labelledby="sendemailLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sendemailLabel">Kirim Email</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="sendEmailForm" method="POST" action="module/cekmesin/send_email.php" enctype="multipart/form-data">
                    <input type="hidden" name="id_mesin">
                    <input type="hidden" name="nama_mesin">
                    <input type="hidden" name="nomor_seri">
                    <input type="hidden" name="jenis_mesin">
                    <input type="hidden" name="daya_power">
                    <input type="hidden" name="bahan_bakar">
                    <input type="hidden" name="gambar">

                    <!-- Form fields -->
                    <div class="form-group">
                        <label for="email">Email Tujuan</label>
                        <div id="emailContainer">
                            <input type="email" name="email[]" class="form-control mb-2" required>
                        </div>
                        <button type="button" id="addEmailButton" class="btn btn-secondary btn-sm mt-2">Tambah Email</button>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" name="subject" id="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea name="message" id="message" class="form-control" required></textarea>
                    </div>
                    <!-- Gambar Mesin Preview -->
                      <!-- Input gambar -->

    <!-- Gambar Mesin Preview -->
    <div class="form-group">
        <label for="imagePreview">Gambar Mesin</label><br>
        <img id="imagePreview" src="module/cekmesin/uploads/" alt="Preview Gambar Mesin" style="max-width: 100%; height: auto;">
    </div>

    <!-- Gambar Baru Preview -->
    <div class="form-group">
    <label for="gambar_baru">Upload Gambar Baru</label>
    <input type="file" class="form-control" id="gambar_baru" name="gambar_baru[]" accept="image/*" multiple>
</div>

<div class="form-group">
    <label for="imagePreviewNew">Gambar Baru (Preview)</label><br>
    <div id="imagePreviewContainer" style="display: flex; flex-wrap: wrap; gap: 10px;">
        <!-- Preview gambar akan ditampilkan di sini -->
    </div>
</div>
</div>


    <button type="submit" class="btn btn-primary">Kirim Email</button>
</form>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                // Menampilkan gambar yang diunggah
                document.getElementById('imagePreviewNew').src = e.target.result;
                document.getElementById('imagePreviewNew').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
    document.getElementById('gambar_baru').addEventListener('change', function (event) {
    const files = event.target.files; // Ambil semua file yang diunggah
    const previewContainer = document.getElementById('imagePreviewContainer');
    previewContainer.innerHTML = ''; // Hapus preview sebelumnya

    Array.from(files).forEach((file) => {
        if (file) {
            const reader = new FileReader();
            const imgElement = document.createElement('img'); // Elemen <img> untuk preview
            imgElement.style.maxWidth = '100px';
            imgElement.style.height = 'auto';
            imgElement.style.marginRight = '10px';

            reader.onload = function (e) {
                imgElement.src = e.target.result; // Set sumber gambar
                previewContainer.appendChild(imgElement); // Tambahkan gambar ke kontainer
            };

            reader.readAsDataURL(file); // Baca file sebagai Data URL
        }
    });
});


</script>

<!-- Modal gambar pop-up -->
 
    <!-- JS Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.3/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        // Inisialisasi DataTables dengan button export
        var table = $('#dataTables').DataTable({
            dom: 'Blfrtip', // Letakkan button di posisi yang sesuai
            buttons: [
                {
                    extend: 'excelHtml5', // Ekspor ke Excel
                    text: 'Export Excel',
                    className: 'd-none', // Sembunyikan tombol default
                    title: 'Data Mesin', // Nama file yang akan diekspor
                    customize: function (xlsx) {
                        var sheet = xlsx.xl.worksheets['sheet1.xml'];

                        // Mencari kolom gambar dan menambahkan format base64
                        $('row', sheet).each(function (i, row) {
                            if (i > 0) { // Melewati header
                                var imgCell = $('c[r="G' + (i + 1) + '"]', row); // Kolom G (Gambar)
                                var imageUrl = imgCell.text(); // Dapatkan URL gambar dari sel

                                // Cek jika ada URL gambar
                                if (imageUrl) {
                                    // Mengonversi gambar menjadi base64
                                    getBase64Image(imageUrl).then(function (base64Image) {
                                        if (base64Image) {
                                            // Menambahkan gambar ke Excel menggunakan base64
                                            addImageToExcel(sheet, base64Image, i + 1, 'G'); // Menambahkan gambar di kolom G
                                        }
                                    });
                                }
                            }
                        });
                    },
                },
            ],
        });

        // Menangani klik pada tombol custom untuk ekspor Excel
        $('#exportExcel').on('click', function () {
            table.button(0).trigger(); // Memicu tombol pertama (Export Excel) untuk dieksekusi
        });

        // Fungsi untuk mengonversi gambar ke base64 (menggunakan Fetch API)
        function getBase64Image(imageUrl) {
            return fetch(imageUrl)
                .then(response => response.blob())  // Mengambil gambar dalam bentuk blob
                .then(blob => {
                    // Mengonversi blob menjadi base64
                    var reader = new FileReader();
                    reader.readAsDataURL(blob);
                    return new Promise((resolve, reject) => {
                        reader.onloadend = () => resolve(reader.result);
                        reader.onerror = reject;
                    });
                })
                .catch(error => {
                    console.error('Failed to load image: ' + imageUrl, error);
                    return null;
                });
        }

        // Fungsi untuk menambahkan gambar ke dalam Excel
        function addImageToExcel(sheet, base64Image, rowIndex, col) {
            // Menambahkan gambar menggunakan base64 di kolom yang ditentukan
            var imgXml = '<x:imagedata r:id="image_' + rowIndex + '" />';

            // Gambar di kolom G (misalnya 'G1', 'G2', dst.)
            var cellRef = col + rowIndex;

            // Menambahkan gambar ke dalam worksheet Excel
            var imageElement = `<x:pic xmlns:x="http://schemas.openxmlformats.org/spreadsheetml/2006/main" 
                                    r:id="image_${rowIndex}" 
                                    xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
                                    <x:blip r:embed="image_${rowIndex}" cstate="none" />
                                  </x:pic>`;
            $(sheet).find('sheetData').append(imageElement);
        }
    });
</script>








    <!-- script edit -->
    <script>
       // Event listener to populate the modal with existing data
$('#editMesinModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Button that triggered the modal
    var id_mesin = button.data('id_mesin');
    var nama_mesin = button.data('nama_mesin');
    var nomor_seri = button.data('nomor_seri');
    var jenis_mesin = button.data('jenis_mesin');
    var daya_power = button.data('daya_power');
    var bahan_bakar = button.data('bahan_bakar');
    var gambar = button.data('gambar');

    // Set the values in the modal
    var modal = $(this);
    modal.find('#id_mesin').val(id_mesin);
    modal.find('#nama_mesin').val(nama_mesin);
    modal.find('#nomor_seri').val(nomor_seri);
    modal.find('#jenis_mesin').val(jenis_mesin);
    modal.find('#daya_power').val(daya_power);
    modal.find('#bahan_bakar').val(bahan_bakar);
    modal.find('#current_gambar').val(gambar);

    // If there is an image, show it in the modal
    if (gambar) {
        modal.find('#pict').attr('src', 'module/cekmesin/uploads/' + gambar);
    } else {
        modal.find('#pict').attr('src', ''); // Hide the image if none
    }
});

// Event listener for when the file input changes (new image selected)
$('#gambar').on('change', function (e) {
    var reader = new FileReader();
    reader.onload = function (event) {
        // Update the src attribute of the image preview
        $('#pict').attr('src', event.target.result);
    };
    reader.readAsDataURL(e.target.files[0]); // Read the file as a data URL
});

    </script>


    <!-- scrip krim email -->
    <script>
    $('#sendemail').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button yang memicu modal
        var modal = $(this);

        // Mengambil data dari button
        var id_mesin = button.data('id_mesin');
        var nama_mesin = button.data('nama_mesin');
        var nomor_seri = button.data('nomor_seri');
        var jenis_mesin = button.data('jenis_mesin');
        var daya_power = button.data('daya_power');
        var bahan_bakar = button.data('bahan_bakar');
        var gambar = button.data('gambar');

        // Menyusun data ke dalam field input form modal
        modal.find('input[name="id_mesin"]').val(id_mesin);
        modal.find('input[name="nama_mesin"]').val(nama_mesin);
        modal.find('input[name="nomor_seri"]').val(nomor_seri);
        modal.find('input[name="jenis_mesin"]').val(jenis_mesin);
        modal.find('input[name="daya_power"]').val(daya_power);
        modal.find('input[name="bahan_bakar"]').val(bahan_bakar);

        if (gambar) {
        var imagePath = 'module/cekmesin/uploads/' + gambar; // Path gambar di server
        modal.find('#imagePreview').attr('src', imagePath); // Update src
        modal.find('input[name="gambar"]').val(gambar); // Simpan nama gambar ke input hidden
    } else {
        modal.find('#imagePreview').attr('src', ''); // Kosongkan jika tidak ada gambar
    }
    });
    // Menangani penambahan field email baru
// Menangani penambahan field email baru
document.getElementById('addEmailButton').addEventListener('click', function() {
    var emailContainer = document.getElementById('emailContainer');
    
    // Buat div container untuk input email dan tombol remove
    var emailWrapper = document.createElement('div');
    emailWrapper.className = 'input-group mb-2';

    // Buat input email
    var newEmailField = document.createElement('input');
    newEmailField.type = 'email';
    newEmailField.name = 'email[]';
    newEmailField.className = 'form-control';
    newEmailField.required = true;
    
    // Buat tombol remove
    var removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'btn btn-danger btn-sm ml-2';
    removeButton.textContent = 'Hapus';

    // Menangani klik tombol remove
    removeButton.addEventListener('click', function() {
        emailContainer.removeChild(emailWrapper);  // Hapus div yang berisi input email dan tombol remove
    });

    // Gabungkan input email dan tombol remove dalam div container
    emailWrapper.appendChild(newEmailField);
    emailWrapper.appendChild(removeButton);
    
    // Tambahkan wrapper ke dalam email container
    emailContainer.appendChild(emailWrapper);
});
</script>
<script>
    // Data PHP ke JavaScript
    <?php
    // Query untuk data total mesin, mesin aktif, dan tidak aktif
    $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_mesin";
    $stmtTotal = sqlsrv_query($conn, $queryTotal);
    $totalMesin = $stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC) ? $rowTotal['total_mesin'] : 0;

    $queryActive = "SELECT COUNT(*) AS total_aktif FROM tb_mesin WHERE status = 0";
    $stmtActive = sqlsrv_query($conn, $queryActive);
    $totalAktif = $stmtActive && $rowActive = sqlsrv_fetch_array($stmtActive, SQLSRV_FETCH_ASSOC) ? $rowActive['total_aktif'] : 0;

    $queryInactive = "SELECT COUNT(*) AS total_tidak_aktif FROM tb_mesin WHERE status = 1";
    $stmtInactive = sqlsrv_query($conn, $queryInactive);
    $totalTidakAktif = $stmtInactive && $rowInactive = sqlsrv_fetch_array($stmtInactive, SQLSRV_FETCH_ASSOC) ? $rowInactive['total_tidak_aktif'] : 0;
    ?>

    // Kirim data ke JavaScript
    const totalMesin = <?php echo $totalMesin; ?>;
    const totalAktif = <?php echo $totalAktif; ?>;
    const totalTidakAktif = <?php echo $totalTidakAktif; ?>;

    // Render Chart
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('machineChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut', // Jenis diagram: lingkaran/doughnut
            data: {
                labels: ['Mesin Aktif', 'Mesin Tidak Aktif'],
                datasets: [{
                    label: 'Status Mesin',
                    data: [totalAktif, totalTidakAktif],
                    backgroundColor: ['#28a745', '#dc3545'], // Warna untuk aktif & tidak aktif
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.raw || 0;
                                const percentage = ((value / totalMesin) * 100).toFixed(2);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>

</body>
<footer class="footer mt-auto py-3 bg-light text-center chart-box">
        <div class="container">
            <span class="text-muted">Copyright &copy; 2025 PT. AT Indonesia</span>
        </div>
    </footer>
</html>
