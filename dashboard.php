<?php
include 'config/dbkoneksi.php';
$read_query = "SELECT * FROM tb_mesin WHERE status = 0";
breadcumb($row_size = '0', $caption_parent='DASHBOARD', $caption_child ='Employee Information', $dashboard_link = 'pages.php?p=dashboard.php'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }
        .metric-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: white;
            padding: 20px;
        }
        .metric-card h5 {
            font-size: 20px;
        }
        .metric-card .icon {
            font-size: 30px;
        }
        .chart-container {
            height: 200px;
        }
        .progress-bar {
            background-color: #007bff;
        }
        #radarChart {
        width: 100%;
        height: 400px;  /* Sesuaikan tinggi sesuai kebutuhan */
    }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header Metrics -->
        <div class="row g-2"> <!-- Tambahkan gap yang lebih kecil (g-2) untuk jarak antar card -->
    <div class="col-md-3">
    <div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #00C0EF;"> <!-- Perbesar max-width -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <?php
                    // Query untuk menghitung total mesin
                    $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_mesin";
                    $stmtTotal = sqlsrv_query($conn, $queryTotal);
                    $totalMesin = 0;

                    if ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) {
                        $totalMesin = $rowTotal['total_mesin'];
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalMesin; ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Total Mesin</p>
                </div>
                <div  class="ml-auto">
                    <i class="fa fa-cog" style="font-size: 64px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="pages.php?p=module/cekmesin/md_mesin.php"style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
    <div class="card text-white mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #3CB371 !important;"> <!-- Warna diubah ke #228B22 dan menambahkan !important -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <?php
                    // Query untuk menghitung total mesin aktif
                    $queryActive = "SELECT COUNT(*) AS total_aktif FROM tb_mesin WHERE status = 0";
                    $stmtActive = sqlsrv_query($conn, $queryActive);
                    $totalAktif = 0;

                    if ($stmtActive && $rowActive = sqlsrv_fetch_array($stmtActive, SQLSRV_FETCH_ASSOC)) {
                        $totalAktif = $rowActive['total_aktif'];
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalAktif; ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Mesin Aktif</p>
                </div>
                <div class="ml-auto">
                <i class="fa fa-shopping-cart" style="font-size: 64px; opacity: 0.5;"></i>
            </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="#" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>



    <div class="col-md-3">
    <div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #800000 !important;">
         <!-- Perbesar max-width -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <?php
                    // Query untuk menghitung total mesin tidak aktif
                    $queryInactive = "SELECT COUNT(*) AS total_tidak_aktif FROM tb_mesin WHERE status = 1";
                    $stmtInactive = sqlsrv_query($conn, $queryInactive);
                    $totalTidakAktif = 0;

                    if ($stmtInactive && $rowInactive = sqlsrv_fetch_array($stmtInactive, SQLSRV_FETCH_ASSOC)) {
                        $totalTidakAktif = $rowInactive['total_tidak_aktif'];
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalTidakAktif; ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Mesin Tidak Aktif</p>
                </div>
                <div  class="ml-auto">
                <i class="fa fa-pie-chart" style="font-size: 64px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="#" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
    <div class="card text-white bg-info mb-3" style="max-width: 31rem; min-height: 11rem; background-color: #8B008B !important;"> <!-- Perbesar max-width -->
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <?php
                    // Query untuk menghitung total mesin tidak aktif
                    $queryInactive = "SELECT COUNT(*) AS total_tidak_aktif FROM tb_mesin WHERE status = 1";
                    $stmtInactive = sqlsrv_query($conn, $queryInactive);
                    $totalTidakAktif = 0;

                    if ($stmtInactive && $rowInactive = sqlsrv_fetch_array($stmtInactive, SQLSRV_FETCH_ASSOC)) {
                        $totalTidakAktif = $rowInactive['total_tidak_aktif'];
                    }
                    ?>
                    <h5 class="card-title" style="font-size: 36px; margin: 0;"><?php echo $totalTidakAktif; ?></h5>
                    <p class="card-text" style="font-size: 20px; margin: 0;">Unique Visitors</p>
                </div>
                <div  class="ml-auto">
                <i class="fa fa-chart-line" style="font-size: 64px; opacity: 0.5;"></i>

                </div>
            </div>
            <div class="card-footer text-center" style="background-color: rgba(0, 0, 0, 0.1);">
                <a href="pages.php?p=module/cekmesin/md_mesin.php" style="color: white; text-decoration: none;">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
</div>


        <!-- Graphs Section -->
            <div class="row">
                <!-- Line Chart -->
                <div class="col-md-6">
                    <div class="card p-3">
                        <h6>Maps</h6>
                        <div id="googleMap"  width="1000" height="200" class="chart-container">
                            <iframe 
                            src="https://maps.google.com/maps?width=600&amp;height=400&amp;hl=en&amp;q=Pt Aisin Takaoka Indonesia&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" 
                                width="100%" 
                                height="200" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
        

            <!-- Pie Chart -->
            <div class="col-md-6">
    <div class="card p-3">
        <h6>Diagaram Data Mesin</h6>
        <div class="chart-container">
            <canvas id="machineChart" width="1000" height="200"></canvas>
        </div>
    </div>
    
</div>

        </div>

        <!-- Traffic Sources -->
       <!-- Traffic Sources -->
<div class="row mt-3">
    <!-- Kolom pertama untuk Gambar Data Mesin -->
    <div class="col-md-6">
        <div class="card p-3" style="background-color: ;">
            <h5>Gambar Data Mesin Aktif</h5>
            <div>
                <?php
                    // Query untuk mendapatkan gambar mesin yang aktif
                    $queryImages = "SELECT id_mesin, gambar, nama_mesin FROM tb_mesin WHERE status = 0";  // Mengambil gambar mesin yang aktif
                    $stmtImages = sqlsrv_query($conn, $queryImages);
                ?>

                <!-- Bootstrap Carousel untuk Gambar dengan otomatis berganti setiap 3 detik -->
                <div id="machineImagesCarouselActive" class="carousel slide" data-ride="carousel" data-interval="3000">
                    <div class="carousel-inner">
                        <?php
                        $isFirst = true;
                        // Loop untuk menampilkan gambar mesin yang aktif dalam carousel
                        while ($rowImage = sqlsrv_fetch_array($stmtImages, SQLSRV_FETCH_ASSOC)) {
                            $file_path = "module/cekmesin/uploads/" . htmlspecialchars($rowImage['gambar']);
                            if (!empty($rowImage['gambar']) && file_exists($file_path)) {
                                echo '<div class="carousel-item' . ($isFirst ? ' active' : '') . '">';
                                echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 300px; width: auto; object-fit: contain;">';
                                // Menambahkan nama mesin di bawah gambar
                                echo '<div class="carousel-caption d-none d-md-block">';
                                echo '</div>';
                                echo '<center><h5>' . htmlspecialchars($rowImage['nama_mesin']) . '</h5></center>';
                                echo '</div>';
                                $isFirst = false;
                            }
                        }
                        ?>
                    </div>

                    <a class="carousel-control-prev" href="#machineImagesCarouselActive" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Sebelumnya</span>
                    </a>
                    <a class="carousel-control-next" href="#machineImagesCarouselActive" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Selanjutnya</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom kedua untuk Gambar Data Mesin Tidak Aktif -->
    <div class="col-md-6">
        <div class="card p-3" style="background-color: #800000;">
        <h5 class="text-white">Gambar Data Mesin Tidak Aktif</h5>
            <div>
            <?php
                    // Query untuk mendapatkan gambar mesin yang aktif
                    $queryImages = "SELECT id_mesin, gambar, nama_mesin FROM tb_mesin WHERE status = 1";  // Mengambil gambar mesin yang aktif
                    $stmtImages = sqlsrv_query($conn, $queryImages);
                ?>
                
                <!-- Bootstrap Carousel untuk Gambar dengan otomatis berganti setiap 3 detik -->
                <div id="machineImagesCarouselInactive" class="carousel slide" data-ride="carousel" data-interval="3000">
                <div class="carousel-inner">
                        <?php
                        $isFirst = true;
                        // Loop untuk menampilkan gambar mesin yang aktif dalam carousel
                        while ($rowImage = sqlsrv_fetch_array($stmtImages, SQLSRV_FETCH_ASSOC)) {
                            $file_path = "module/cekmesin/uploads/" . htmlspecialchars($rowImage['gambar']);
                            if (!empty($rowImage['gambar']) && file_exists($file_path)) {
                                echo '<div class="carousel-item' . ($isFirst ? ' active' : '') . '">';
                                echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 300px; width: auto; object-fit: contain;">';
                                // Menambahkan nama mesin di bawah gambar
                                echo '<div class="carousel-caption d-none d-md-block">';
                               
                                echo '</div>';
                                echo '<center><h5 style="color: white;">' . htmlspecialchars($rowImage['nama_mesin']) . '</h5></center>';
                                echo '</div>';
                                $isFirst = false;
                            }
                        }
                        ?>
                    </div>

                    <a class="carousel-control-prev" href="#machineImagesCarouselInactive" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Sebelumnya</span>
                    </a>
                    <a class="carousel-control-next" href="#machineImagesCarouselInactive" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Selanjutnya</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


    <div class="col-md-12">
        <div class="card p-3">
            <h6>Traffic Data Mesin</h6>
            <div>
                <?php
                // Query to get the total machines
                $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_mesin";
                $stmtTotal = sqlsrv_query($conn, $queryTotal);
                $totalMesin = 0;

                if ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) {
                    $totalMesin = $rowTotal['total_mesin'];
                }

                // Query to get the active machines
                $queryActive = "SELECT COUNT(*) AS total_aktif FROM tb_mesin WHERE status = 0";
                $stmtActive = sqlsrv_query($conn, $queryActive);
                $totalAktif = 0;

                if ($stmtActive && $rowActive = sqlsrv_fetch_array($stmtActive, SQLSRV_FETCH_ASSOC)) {
                    $totalAktif = $rowActive['total_aktif'];
                }

                // Query to get the inactive machines
                $queryInactive = "SELECT COUNT(*) AS total_tidak_aktif FROM tb_mesin WHERE status = 1";
                $stmtInactive = sqlsrv_query($conn, $queryInactive);
                $totalTidakAktif = 0;

                if ($stmtInactive && $rowInactive = sqlsrv_fetch_array($stmtInactive, SQLSRV_FETCH_ASSOC)) {
                    $totalTidakAktif = $rowInactive['total_tidak_aktif'];
                }

                // Calculate the percentage for each status
                $percentAktif = ($totalMesin > 0) ? ($totalAktif / $totalMesin) * 100 : 0;
                $percentTidakAktif = ($totalMesin > 0) ? ($totalTidakAktif / $totalMesin) * 100 : 0;
                ?>
                
                <!-- Direct Traffic -->
                <p>Aktif: <?php echo round($percentAktif, 2); ?>%</p>
                <div class="progress mb-2">
                    <div class="progress-bar" style="width: <?php echo round($percentAktif, 2); ?>%;"></div>
                </div>

                <!-- Social Traffic -->
                <p>Tidak Aktif: <?php echo round($percentTidakAktif, 2); ?>%</p>
                <div class="progress mb-2">
                    <div class="progress-bar bg-success" style="width: <?php echo round($percentTidakAktif, 2); ?>%;"></div>
                </div>

                <!-- Referral Traffic -->
                <!-- <p>Total Mesin: <?php echo $totalMesin; ?></p>
                <div class="progress">
                    <div class="progress-bar bg-danger" style="width: <?php echo 100 - round($percentAktif + $percentTidakAktif, 2); ?>%;"></div>
                </div> -->
            </div>
        </div>
    </div>
</div>
 <!-- Chart.js Scripts -->
 <div class="card p-3" style="width: 500px; margin-left: 20px; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); background-color: #fff;">
    <h3 style="text-align: center;">Status Mesin</h3>
    <canvas id="radarChart"></canvas>
</div>




<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalMesin = <?php echo $totalMesin; ?>;
        const totalAktif = <?php echo $totalAktif; ?>;
        const totalTidakAktif = <?php echo $totalTidakAktif; ?>;

        const percentAktif = (totalAktif / totalMesin) * 100;
        const percentTidakAktif = (totalTidakAktif / totalMesin) * 100;
        
        // Tambahan data untuk membentuk segi delapan
        const dummyData1 = Math.random() * 100;
        const dummyData2 = Math.random() * 100;
        const dummyData3 = Math.random() * 100;
        const dummyData4 = Math.random() * 100;
        const dummyData5 = Math.random() * 100;

        const data = {
            labels: [
                'Mesin Aktif', 'Mesin Tidak Aktif', 'Total Mesin',
                'Kategori 1', 'Kategori 2'
            ],
            datasets: [{
                label: 'Status Mesin (%)',
                data: [percentAktif, percentTidakAktif, 100, dummyData1, dummyData2, dummyData3, dummyData4, dummyData5],
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(54, 162, 235, 1)'
            }]
        };

        const options = {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                r: {
                    angleLines: { color: '#ccc' },
                    grid: { color: '#ddd' },
                    suggestedMin: 0,
                    suggestedMax: 100,
                    ticks: {
                        showLabelBackdrop: false,
                        color: '#000',
                        backdropColor: 'rgba(14, 13, 13, 0)'
                    },
                    pointLabels: {
                        font: { size: 14, weight: 'bold' },
                        color: '#333'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        };

        new Chart(document.getElementById('radarChart'), {
            type: 'radar',
            data: data,
            options: options
        });
    });
</script>


    <script>
        // Line Chart
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Earnings',
                    data: [1200, 1500, 1100, 1600, 1800, 1400, 2000],
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: true
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
    <script>
    // Data PHP ke JavaScript
    <?php
                // Query to get the total machines
                $queryTotal = "SELECT COUNT(*) AS total_mesin FROM tb_mesin";
                $stmtTotal = sqlsrv_query($conn, $queryTotal);
                $totalMesin = 0;

                if ($stmtTotal && $rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC)) {
                    $totalMesin = $rowTotal['total_mesin'];
                }

                // Query to get the active machines
                $queryActive = "SELECT COUNT(*) AS total_aktif FROM tb_mesin WHERE status = 0";
                $stmtActive = sqlsrv_query($conn, $queryActive);
                $totalAktif = 0;

                if ($stmtActive && $rowActive = sqlsrv_fetch_array($stmtActive, SQLSRV_FETCH_ASSOC)) {
                    $totalAktif = $rowActive['total_aktif'];
                }

                // Query to get the inactive machines
                $queryInactive = "SELECT COUNT(*) AS total_tidak_aktif FROM tb_mesin WHERE status = 1";
                $stmtInactive = sqlsrv_query($conn, $queryInactive);
                $totalTidakAktif = 0;

                if ($stmtInactive && $rowInactive = sqlsrv_fetch_array($stmtInactive, SQLSRV_FETCH_ASSOC)) {
                    $totalTidakAktif = $rowInactive['total_tidak_aktif'];
                }

                // Calculate the percentage for each status
                $percentAktif = ($totalMesin > 0) ? ($totalAktif / $totalMesin) * 100 : 0;
                $percentTidakAktif = ($totalMesin > 0) ? ($totalTidakAktif / $totalMesin) * 100 : 0;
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
                labels: ['Mesin Aktif', 'Mesin Tidak Aktif','totalMesin'],
                datasets: [{
                    label: 'Status Mesin',
                    data: [totalAktif, totalTidakAktif,totalMesin],
                    backgroundColor: ['#3CB371', '#dc3545','#87CEEB'], // Warna untuk aktif & tidak aktif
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
</html>
