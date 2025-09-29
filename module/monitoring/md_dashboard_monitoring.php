<?php
include 'config/dbkoneksi3.php';
include 'module/monitoring/modal/modal_total_customer.php';
include 'module/monitoring/modal/modal_pelanggan_contected.php';
include 'module/monitoring/modal/modal_boking_call.php';

$read_query = "SELECT * FROM CustomerData";
breadcumb($row_size = '0', $caption_parent = 'DASHBOARD MONITORING', $caption_child = 'Employee Information', $dashboard_link = 'pages.php?p=dashboard.php'); 
// Ambil bulan dan tahun dari form atau default ke bulan & tahun sekarang
$bulanFilter = isset($_POST['bulan']) ? $_POST['bulan'] : date('m'); // Format numerik (01-12)
$tahunFilter = isset($_POST['tahun']) ? $_POST['tahun'] : date('Y'); // Tahun saat ini

// Ambil daftar bulan yang tersedia di tb_target
$queryBulan = "SELECT DISTINCT FORMAT(Bulan, 'MM') AS Bulan, DATENAME(MONTH, Bulan) AS NamaBulan FROM tb_target ORDER BY Bulan";
$stmtBulan = sqlsrv_query($conn, $queryBulan);

$bulanArray = [];
if ($stmtBulan !== false) {
    while ($rowBulan = sqlsrv_fetch_array($stmtBulan, SQLSRV_FETCH_ASSOC)) {
        $bulanArray[$rowBulan['Bulan']] = $rowBulan['NamaBulan'];
    }
} else {
    echo "Error dalam pengambilan data bulan: " . print_r(sqlsrv_errors(), true);
}

// Ambil target dari tb_target berdasarkan bulan & tahun yang dipilih
$queryTarget = "SELECT Target FROM tb_target WHERE FORMAT(Bulan, 'MM') = ? AND YEAR(Bulan) = ?";
$paramsTarget = [$bulanFilter, $tahunFilter];
$stmtTarget = sqlsrv_query($conn, $queryTarget, $paramsTarget);
$targetRow = ($stmtTarget && $row = sqlsrv_fetch_array($stmtTarget, SQLSRV_FETCH_ASSOC)) ? $row['Target'] : 0;

// Ambil total customer dari CustomerData berdasarkan bulan & tahun yang dipilih
// Ambil total customer berdasarkan bulan & tahun yang dipilih dari TanggalFollowUp
$queryTotal = "SELECT COUNT(*) AS total_mesin FROM CustomerData WHERE MONTH(TanggalFollowUp) = ? AND YEAR(TanggalFollowUp) = ?";
$paramsTotal = [$bulanFilter, $tahunFilter];
$stmtTotal = sqlsrv_query($conn, $queryTotal, $paramsTotal);

$totalMesin = ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) ? $rowTotal['total_mesin'] : 0;

$queryLastYear = "SELECT COUNT(*) AS total_last_year FROM CustomerData WHERE YEAR(TanggalFollowUp) = ?";
$paramsLastYear = [$tahunFilter - 1];
$stmtLastYear = sqlsrv_query($conn, $queryLastYear, $paramsLastYear);
$totalLastYear = ($stmtLastYear && $rowLastYear = sqlsrv_fetch_array($stmtLastYear, SQLSRV_FETCH_ASSOC)) ? $rowLastYear['total_last_year'] : 0;

// Hitung percentage
$percentage = ($targetRow > 0) ? ($totalMesin / $targetRow) * 100 : 0;
$actualVsLY = ($totalLastYear > 0) ? ($totalMesin / $totalLastYear) * 100 : 0;

// Tentukan warna lingkaran berdasarkan persentase
$circleColor = ($percentage >= 100) ? "#28a745" : "#dc3545"; // Hijau jika >=

// Menghitung persentase berdasarkan target di bulan tersebut
$percentage = ($targetRow > 0) ? round(($totalMesin / $targetRow) * 100, 2) : 0;

// Pastikan nilai tidak lebih dari 100%
$percentage = min($percentage, 100);

// Menentukan warna lingkaran berdasarkan persentase
if ($percentage < 25) {
    $circleColor = "#FFB6C1"; // Light Pink (Merah Muda)
    $blinkingClass = "blinking"; // Tambahkan kelas berkedip
} elseif ($percentage < 50) {
    $circleColor = "#FFFF99"; // Light Yellow (Kuning Muda)
    $blinkingClass = ""; // Tidak berkedip
} elseif ($percentage < 100) {
    $circleColor = "#FFD580"; // Light Orange (Oranye Muda)
    $blinkingClass = ""; // Tidak berkedip
} else {
    $circleColor = "#90EE90"; // Light Green (Hijau Muda)
    $blinkingClass = ""; // Tidak berkedip
}


$queryPelangganAktif = "SELECT COUNT(*) AS total_aktif FROM CustomerData WHERE BookingOnCall = 1";
$stmtPelangganAktif = sqlsrv_query($conn, $queryPelangganAktif);
$totalPelangganAktif = ($stmtPelangganAktif && $rowAktif = sqlsrv_fetch_array($stmtPelangganAktif, SQLSRV_FETCH_ASSOC)) ? $rowAktif['total_aktif'] : 0;

$queryPelangganContacted = "SELECT COUNT(*) AS total_contacted FROM CustomerData WHERE Contacted = 1";
$stmtPelangganContacted = sqlsrv_query($conn, $queryPelangganContacted);
$totalPelangganContacted = ($stmtPelangganContacted && $rowContacted = sqlsrv_fetch_array($stmtPelangganContacted, SQLSRV_FETCH_ASSOC)) ? $rowContacted['total_contacted'] : 0;

$queryPelangganContacted = "SELECT COUNT(*) AS total_mobil FROM CustomerData WHERE GroupKendaraan = 1";
$stmtnamamobil = sqlsrv_query($conn, $queryPelangganContacted);
$totalPelangganContacted = ($stmtnamamobil && $rowContacted = sqlsrv_fetch_array($stmtnamamobil, SQLSRV_FETCH_ASSOC)) ? $rowContacted['total_mobil'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .chart-container {
            position: relative;
            width: 100%;
            max-width: 300px; /* Ukuran chart */
            margin: auto;
        }
        .chart-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 32px; /* Ukuran teks diperbesar */
            font-weight: bold;
        }
        .card {
            border-radius: 10px;
            padding: 15px;
        }
        .card i {
            opacity: 0.5;
        }
        .card-footer {
            text-align: center;
            background-color: rgba(0, 0, 0, 0.1);
        }
        .card-footer a {
            color: white;
            text-decoration: none;
        }
        .blinking {
            animation: blinkingEffect 1s infinite;
        }
        @keyframes blinkingEffect {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
        .chart-container {
            width: 500px;
            height: 300px;
            margin: auto;
        }
        
    </style>
</head>
<body>
<div class="container-fluid">
        <div class="row g-3">
                 <div class="row">
                    <div class="col-md-6 d-flex"> <!-- Perbesar kolom agar card lebih luas -->
                        <?php
                        $foto = ['bac.jfif'];
                        $file_foto = "module/barang/uploads/";
                        $random_image = $file_foto . $foto[array_rand($foto)];
                        ?>
                        
                        <div class="card text-white flex-grow-1" 
                        style="background: url('<?php echo $random_image; ?>') no-repeat center center/cover; 
                            min-height: 1200px; 
                            position: relative;">
                     <div class="card-footer">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#customerModal">KOMPOSISI GR 2025 BY PROGRAM </a>
                </div>
                <div class="row">
                    <!-- Total Customer -->
                    <div class="col-md-3 mb-3">
                    <div class="card text-white <?php echo ($totalMesin == 0) ? 'blinking-card bg-danger' : 'bg-info'; ?>">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalMesin; ?> </h5>
                                <p class="card-text" style="font-size: 20px;">Total Customer</p>
                            </div>
                            <i class="fa fa-users fa-4x"></i>
                        </div>
                        <div class="card-footer">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#customerModal">More Info <i class="fa fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #FFD700;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalPelangganContacted; ?> </h5>
                                    <p class="card-text" style="font-size: 20px;">Pelanggan Contacted</p>
                                </div>
                                <i class="fa fa-check-circle fa-4x"></i>
                            </div>
                            <div class="card-footer">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#PelangganModal">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #3CB371;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalPelangganAktif; ?> </h5>
                                    <p class="card-text" style="font-size: 20px;">Booking Call</p>
                                </div>
                                <i class="fa fa-phone fa-4x"></i>
                            </div>
                            <div class="card-footer">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#bookingcallModal">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- Unique Visitors -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #8B008B;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                <h5 class="card-title" style="font-size: 36px;"><?php echo $targetRow; ?></h5>
                                <p class="card-text" style="font-size: 20px;">Target Bulan</p>
                                </div>
                                <i class="fa fa-chart-line fa-4x"></i>
                            </div>
                            <div class="card-footer">
                                <a href="pages.php?p=module/cekmesin/md_mesin.php">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-15 mb-3">
                <div class="card text-white text-center" style="background-color: #191970;">
                    <div class="card-body">
                        <form method="POST">
                            <label for="bulan">Pilih Bulan & Tahun:</label>
                            <select id="bulan" name="bulan">
                                <?php
                                foreach ($bulanArray as $key => $namaBulan) {
                                    $selected = ($key == $bulanFilter) ? "selected" : "";
                                    echo "<option value='$key' $selected>$namaBulan</option>";
                                }
                                ?>
                            </select>
                            <select id="tahun" name="tahun">
                                <?php
                                $tahunSekarang = date('Y');
                                for ($tahun = 2020; $tahun <= $tahunSekarang; $tahun++) {
                                    $selected = ($tahun == $tahunFilter) ? "selected" : "";
                                    echo "<option value='$tahun' $selected>$tahun</option>";
                                }
                                ?>
                            </select>
                            <button type="submit">Terapkan</button>
                        </form>

                          <p>Total Customer (Target: <?php echo $targetRow; ?>) untuk bulan <strong><?php echo htmlspecialchars($bulanFilter . ' ' . $tahunFilter); ?></strong>: <strong><?php echo $totalMesin; ?></strong></p>
                     <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                    <div class="chart-text <?= $blinkingClass; ?>" style="color: <?= $circleColor; ?>;">
                    <?php echo $percentage; ?>%
                </div>
            </div>
        </div>
    </div>
</div>
<h2 class="text-white">Performance 2025</h2>
<div class="card bg-white p-6 shadow">
    <div class="chart-container">
    <canvas id="vehicleChart" width="100" height="400"></canvas>
    </div>
</div>
<h2 class="text-white">Performance 2025</h2>
<div class="text-center mt-4">
            </div>
            <div class="card bg-white p-2 shadow">
                <canvas id="performanceChart"></canvas>
            </div>
            <div class="row text-center mt-3">
                <div class="col-md-4">
                    <div class="card text-dark bg-warning p-3">
                        <h5>Actual vs TGT</h5>
                        <p class="fw-bold"><?= number_format($percentage, 2); ?>%</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-dark bg-warning p-3">
                        <h5>Actual vs LY</h5>
                        <p class="fw-bold"><?= number_format($actualVsLY, 2); ?>%</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-dark bg-warning p-3">
                        <h5>UE</h5>
                        <p class="fw-bold"><?= $totalMesin; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid">
    <div class="row g-3">
        <div class="row">
        <div class="col-md-6 d-flex ms-auto" style="position: absolute; top: 50px; right: 0;"> <!-- Geser sedikit ke bawah -->                  
                        <?php
                        $foto = ['bac.jfif'];
                        $file_foto = "module/barang/uploads/";
                        $random_image = $file_foto . $foto[array_rand($foto)];
                        ?>
                        
                        <div class="card text-white flex-grow-1" 
                        style="background: url('<?php echo $random_image; ?>') no-repeat center center/cover; 
                            min-height: 1200px; 
                            position: relative;">
                        <div class="card-body" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px;">
                     <div class="card-footer">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#customerModal">Koposisi CPUS 2025 </a>
                </div>
                <div class="row">
                    <!-- Total Customer -->
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalMesin; ?> </h5>
                                    <p class="card-text" style="font-size: 20px;">Total Customer</p>
                                </div>
                                <i class="fa fa-users fa-4x"></i>
                            </div>
                            <div class="card-footer">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#customerModal">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #FFD700;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalPelangganContacted; ?> </h5>
                                    <p class="card-text" style="font-size: 20px;">Pelanggan Contacted</p>
                                </div>
                                <i class="fa fa-check-circle fa-4x"></i>
                            </div>
                            <div class="card-footer">
                                <a href="pages.php?p=module/cekmesin/md_mesin.php">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #3CB371;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;"> <?php echo $totalPelangganAktif; ?> </h5>
                                    <p class="card-text" style="font-size: 20px;">Booking Call</p>
                                </div>
                                <i class="fa fa-phone fa-4x"></i>
                            </div>
                            <div class="card-footer">
                                <a href="pages.php?p=module/cekmesin/md_mesin.php">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <!-- Unique Visitors -->
                    <div class="col-md-3 mb-3">
                        <div class="card text-white" style="background-color: #8B008B;">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title" style="font-size: 36px;">0</h5>
                                    <p class="card-text" style="font-size: 20px;">Unique Visitors</p>
                                </div>
                                <i class="fa fa-chart-line fa-4x"></i>
                            </div>
                            <div class="card-footer">
                                <a href="pages.php?p=module/cekmesin/md_mesin.php">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-15 mb-3">
                <div class="card text-white text-center" style="background-color: #191970;">
                    <div class="card-body">
                        <form method="POST">
                            <label for="bulan">Pilih Bulan & Tahun:</label>
                            <select id="bulan" name="bulan">
                                <?php
                                foreach ($bulanArray as $key => $namaBulan) {
                                    $selected = ($key == $bulanFilter) ? "selected" : "";
                                    echo "<option value='$key' $selected>$namaBulan</option>";
                                }
                                ?>
                            </select>
                            <select id="tahun" name="tahun">
                                <?php
                                $tahunSekarang = date('Y');
                                for ($tahun = 2020; $tahun <= $tahunSekarang; $tahun++) {
                                    $selected = ($tahun == $tahunFilter) ? "selected" : "";
                                    echo "<option value='$tahun' $selected>$tahun</option>";
                                }
                                ?>
                            </select>
                            <button type="submit">Terapkan</button>
                        </form>

                          <p>Total Customer (Target: <?php echo $targetRow; ?>) untuk bulan <strong><?php echo htmlspecialchars($bulanFilter . ' ' . $tahunFilter); ?></strong>: <strong><?php echo $totalMesin; ?></strong></p>
                     <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                    <div class="chart-text <?= $blinkingClass; ?>" style="color: <?= $circleColor; ?>;">
                    <?php echo $percentage; ?>%
                    
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Doughnut Chart untuk Sales
    var ctxSales = document.getElementById("salesChart").getContext("2d");
    new Chart(ctxSales, {
        type: "doughnut",
        data: {
            datasets: [{
                data: [<?= $percentage; ?>, <?= 100 - $percentage; ?>],
                backgroundColor: ["<?= $circleColor; ?>", "#ddd"]
            }]
        },
        options: {
            cutoutPercentage: 70,
            responsive: true,
            legend: { display: false }
        }
    });

    // Bar Chart untuk Performance
    var ctxPerf = document.getElementById("performanceChart").getContext("2d");
    new Chart(ctxPerf, {
        type: "bar",
        data: {
            labels: ["UE"],
            datasets: [
                { label: "UE 2025", data: [<?= $totalMesin; ?>], backgroundColor: "#337ab7" },
                { label: "Target 2025", data: [<?= $targetRow; ?>], backgroundColor: "#5bc0de" },
                { label: "2024", data: [<?= $totalLastYear; ?>], backgroundColor: "#d9534f" }
            ]
        },
        options: {
            scales: {
                y: { beginAtZero: true, max: Math.max(<?= $targetRow; ?>, <?= $totalMesin; ?>, <?= $totalLastYear; ?>) + 50 }
            }
        }
    });
</script>

<script>
        var ctx = document.getElementById("performanceChart").getContext("2d");
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ["UE"],
                datasets: [
                    { label: "UE 2025", data: [775], backgroundColor: "#337ab7" },
                    { label: "Target 2025", data: [948], backgroundColor: "#5bc0de" },
                    { label: "2024", data: [899], backgroundColor: "#d9534f" }
                ]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, max: 1000 }
                }
            }
        });
    </script>
  <script>
    var ctxVehicle = document.getElementById("vehicleChart").getContext("2d");
    new Chart(ctxVehicle, {
        type: "bar",
        data: {
            labels: ["AVANZA", "RUSH", "CALYA", "ALL NEW VELOZ 2021", "INNOVA BENSIN", "Lainnya"],
            datasets: [{
                label: "Jumlah Unit",
                data: [164, 96, 93, 69, 55, 275],
                backgroundColor: "#337ab7",
                barThickness: 25
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    min: 0,  // Memastikan tidak ada padding kiri
                    max: 300, // Disesuaikan agar semua data terlihat
                    ticks: { font: { size: 16 }, stepSize: 50 } // Sesuaikan langkah nilai
                },
                y: {
                    ticks: { font: { size: 16 } }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
</body>
</html>
