<?php
breadcumb($row_size = '0', $caption_parent='Keamanan RT 08', $caption_child ='Employee Information', $dashboard_link = 'pages.php?p=dashboard.php'); 
include 'module/Keamanan/modal/chat.php';
include 'module/Keamanan/modal/chat2.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }
        #cameraFeed {
            width: 100%;
            max-height: 480px;
            object-fit: contain;
            background-color: #000;
        }
        #cameraCanvas {
            display: none; /* Hide canvas element */
        }
        .btn-container {
            margin-top: 20px;
        }
        video {
            width: 100%;
            max-height: 480px;
            background-color: black;
        }
        .btn-hijau-muda {
        background-color: #8bc34a; /* Hijau Muda */
        border-color: #8bc34a;
    }

    .btn-hijau-muda:hover {
        background-color: #7cb342; /* Warna hijau lebih gelap saat hover */
        border-color: #7cb342;
    }
    </style>
</head>
<body>

<div class="container-fluid mt-4">
    <?php
        $images = ['bg12.jfif'];
        $file_path_base = "module/Keamanan/gambar/";
        $random_image = $file_path_base . $images[array_rand($images)];
    ?>

    <div class="card" style="background: url('<?php echo $random_image; ?>') no-repeat center center/cover;">
        <div class="card-body">
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-indicators">
                    <?php
                        $images = ['polisi.jfif', 'polisi2.jfif', 'polisi3.jfif', 'polisi4.jfif'];
                        foreach ($images as $index => $image) {
                            $file_path = $file_path_base . htmlspecialchars($image);
                            if (file_exists($file_path)) {
                                echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="' . $index . '"' . ($index === 0 ? ' class="active"' : '') . ' aria-label="Slide ' . ($index + 1) . '"></button>';
                            }
                        }
                    ?>
                </div>
                
                <div class="carousel-inner">
                    <?php
                        $isFirst = true;
                        foreach ($images as $image) {
                            $file_path = $file_path_base . htmlspecialchars($image);
                            if (file_exists($file_path)) {
                                echo '<div class="carousel-item ' . ($isFirst ? 'active' : '') . '">';
                                echo '<img src="' . $file_path . '" class="d-block w-100" alt="Gambar Mesin" style="max-height: 500px; object-fit: contain;">';
                                echo '</div>';
                                $isFirst = false;
                            }
                        }
                    ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Elemen Audio -->
    <div class="container text-center mt-4">
    <video id="video" autoplay></video>
    <canvas id="motionCanvas" style="display: none;"></canvas>

    <div class="btn-container">
        <button class="btn btn-outline-primary btn-lg px-4 py-3 fw-bold" onclick="playSiren()">
            <i class="fa fa-volume-up"></i> Play Sound
        </button>
        <button class="btn btn-outline-danger btn-lg px-4 py-3 fw-bold" onclick="stopSiren()">
            <i class="fa fa-volume-mute"></i> Stop Sound
        </button>
        <button class="btn btn-outline-dark btn-lg px-4 py-3 fw-bold" onclick="stopCamera()">
            <i class="fa fa-video-slash"></i> Stop Camera
        </button>
        <button class="btn btn-outline-success btn-lg px-4 py-3 fw-bold" onclick="startCamera()">
            <i class="fa fa-video"></i> On Camera
        </button>
        <div class="btn btn-outline-primary btn-lg px-4 py-3 fw-bold">
     <a href="#"class="btn btn-hijau-muda" data-toggle="modal" data-target="#chatModal">
    <i class="fa fa-comments"></i>
    </a>
</div>
<div class="container mt-4 text-center">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#balaschatModal">Buka Chat</button>
    </div>
    </div>

    <audio id="sirenSound">
        <source src="module/Keamanan/sound/sound2.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>
</div>

<script>
    let sirenAudio = document.getElementById("sirenSound");
    let video = document.getElementById('video');
    let cameraStream = null;
    let motionDetectionInterval = null;

    function playSiren() {
        sirenAudio.currentTime = 0; // Reset audio ke awal sebelum diputar lagi
        sirenAudio.play().then(() => {
            console.log("Suara diputar.");
        }).catch(error => {
            console.error("Gagal memutar suara:", error);
        });
    }

    function stopSiren() {
        sirenAudio.pause();  // Menghentikan audio
        sirenAudio.currentTime = 0; // Reset audio ke awal
        console.log("Suara dihentikan.");
    }

    function startCamera() {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
                cameraStream = stream;
                video.onloadedmetadata = () => {
                    detectMotion(video);
                };
                console.log("Kamera dinyalakan.");
            })
            .catch(error => console.error("Kamera gagal diakses:", error));
    }

    function detectMotion(video) {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        let prevFrame = null;
        const motionThreshold = 1500000; // Ambang batas deteksi gerakan

        motionDetectionInterval = setInterval(() => {
            if (!cameraStream) return; // Jika kamera mati, hentikan proses

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            let currentFrame = ctx.getImageData(0, 0, canvas.width, canvas.height);

            if (prevFrame) {
                let diff = 0;
                for (let i = 0; i < currentFrame.data.length; i += 4) {
                    let rDiff = Math.abs(currentFrame.data[i] - prevFrame.data[i]);
                    let gDiff = Math.abs(currentFrame.data[i + 1] - prevFrame.data[i + 1]);
                    let bDiff = Math.abs(currentFrame.data[i + 2] - prevFrame.data[i + 2]);
                    diff += rDiff + gDiff + bDiff;
                }
                
                if (diff > motionThreshold) {
                    console.log("Gerakan terdeteksi! Memainkan suara sirine.");
                    playSiren();
                }
            }
            prevFrame = ctx.getImageData(0, 0, canvas.width, canvas.height);
        }, 500);
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop()); // Matikan kamera
            video.srcObject = null; // Hapus video feed
            cameraStream = null;
            console.log("Kamera dimatikan.");
        }

        if (motionDetectionInterval) {
            clearInterval(motionDetectionInterval); // Hentikan deteksi gerakan
            motionDetectionInterval = null;
            console.log("Deteksi gerakan dihentikan.");
        }
    }

    // Menyalakan kamera saat halaman dimuat pertama kali
    startCamera();
</script>

</div>
</body>
</html>
