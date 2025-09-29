<?php
breadcumb($row_size = '0', $caption_parent = 'Data Casting', $caption_child = 'Data Mesin Informasi', $dashboard_link = 'pages.php?p=md_mesin.php');
include 'module/Keamanan/modal/chat.php';
include 'module/Keamanan/modal/chat2.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f0f0f0;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }
        h2 {
            color: blue;
        }
        .video-container {
            display: flex;
            justify-content: center;
            position: relative;
        }
        video {
            border: 2px solid gray;
            border-radius: 10px;
            width: 600px;
        }
        canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 600px;
        }
        .info-box {
            text-align: left;
            margin-top: 20px;
            padding: 15px;
            border: 1px solid gray;
            background: #f9f9f9;
        }
        .log-box {
            background: #fff;
            padding: 10px;
            height: 100px;
            overflow-y: scroll;
            border: 1px solid gray;
            text-align: left;
        }
        .button-container {
            margin-top: 20px;
        }
        button {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .start { background: green; color: white; }
        .pause { background: orange; color: white; }
        .stop { background: red; color: white; }
        .reset { background: blue; color: white; }
        .exit { background: gray; color: white; }
        .info-box {
    display: flex;
    flex-direction: column;
    align-items: flex-start; /* Supaya teks rata kiri */
    justify-content: center;
    margin-top: 20px;
    padding: 15px;
    border: 1px solid gray;
    background: #f9f9f9;
    width: 300px; /* Sesuaikan lebar agar tidak terlalu panjang */
    border-radius: 10px; /* Biar lebih rapi */
}
.info-box p {
    margin: 5px 0; /* Tambahkan jarak antar elemen */
    font-size: 16px; /* Ukuran font lebih enak dibaca */
}

    </style>
</head>
<body>
    <div class="container">
        <h2>Sistem Pendeteksi Produk Berbasis Kamera</h2>
        <p><i>PT Aisin Takaoka Indonesia</i></p>
        
        <div class="video-container">
            <video id="video" autoplay></video>
            <canvas id="canvas"></canvas>
        </div>
        
        <div class="info-box">
    <h3>Informasi Deteksi</h3>
    <p><strong>Objek Terdeteksi:</strong> <span id="detectedObject">Tidak Ada</span></p>
    <p><strong>Confidence:</strong> <span id="confidence">-</span></p>
    <p><strong>Total Objek:</strong> <span id="totalObjects">0</span></p>
</div>
        
        <h3>Log Aktivitas</h3>
        <div class="log-box" id="log"></div>
        
        <div class="button-container">
            <button class="start" onclick="startCamera()">Start</button>
            <button class="pause" onclick="pauseCamera()">Pause</button>
            <button class="stop" onclick="stopCamera()">Stop</button>
            <button class="reset" onclick="resetData()">Reset</button>
            <button class="exit" onclick="exitApp()">Exit</button>
        </div>
    </div>

    <script>
        let video = document.getElementById('video');
        let canvas = document.getElementById('canvas');
        let ctx = canvas.getContext('2d');
        let cameraStream = null;
        let model = null;

        async function loadModel() {
            model = await cocoSsd.load();
            console.log("Model COCO-SSD berhasil dimuat.");
        }

        async function startCamera() {
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    video.srcObject = stream;
                    cameraStream = stream;
                    detectObjects();
                    console.log("Kamera dinyalakan.");
                })
                .catch(error => console.error("Kamera gagal diakses:", error));
        }

        function pauseCamera() {
            if (cameraStream) {
                let videoTrack = video.srcObject.getVideoTracks()[0];
                videoTrack.enabled = !videoTrack.enabled;
                console.log("Kamera dijeda.");
            }
        }

        function stopCamera() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                video.srcObject = null;
                cameraStream = null;
                console.log("Kamera dimatikan.");
            }
        }

        function resetData() {
            document.getElementById("detectedObject").innerText = "Tidak Ada";
            document.getElementById("confidence").innerText = "-";
            document.getElementById("totalObjects").innerText = "0";
            document.getElementById("log").innerHTML = "";
            console.log("Data direset.");
        }

        function exitApp() {
            alert("Aplikasi akan ditutup.");
        }

        async function detectObjects() {
            if (!model) {
                console.log("Model belum dimuat, menunggu...");
                setTimeout(detectObjects, 500);
                return;
            }

            setInterval(async () => {
                if (!video || !video.srcObject) return;

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const predictions = await model.detect(video);
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                let totalObjects = predictions.length;
                document.getElementById("totalObjects").innerText = totalObjects;

                predictions.forEach(prediction => {
                    let [x, y, width, height] = prediction.bbox;
                    ctx.beginPath();
                    ctx.rect(x, y, width, height);
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = "red";
                    ctx.fillStyle = "red";
                    ctx.stroke();
                    ctx.fillText(`${prediction.class} - ${(prediction.score * 100).toFixed(2)}%`, x, y - 5);

                    document.getElementById("detectedObject").innerText = prediction.class;
                    document.getElementById("confidence").innerText = (prediction.score * 100).toFixed(2) + "%";

                    let logEntry = `Objek: ${prediction.class}, Confidence: ${(prediction.score * 100).toFixed(2)}%`;
                    document.getElementById("log").innerHTML += `<p>${logEntry}</p>`;
                });
            }, 1000);
        }

        loadModel();
    </script>
</body>
</html>
