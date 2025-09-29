<?php
session_start();
$file = 'chat_data.txt'; // File penyimpanan sementara

function getBotResponse($message) {
    // Definisikan beberapa balasan statis berdasarkan kata kunci
    $responses = [
        'halo' => 'Halo! Ada yang bisa saya bantu?',
        'nama' => 'Nama saya adalah ChatBot. Saya di sini untuk membantu Anda.',
        'apa kabar' => 'Saya baik-baik saja, terima kasih! Bagaimana dengan Anda?',
        'selamat pagi' => 'Selamat pagi! Semoga hari Anda menyenankan.',
    ];

    // Cek apakah ada kata kunci yang cocok dalam pesan
    foreach ($responses as $keyword => $response) {
        if (stripos($message, $keyword) !== false) {
            return $response;
        }
    }

    // Default jika tidak ada kata kunci yang cocok
    return "Maaf, saya tidak mengerti pesan Anda.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['chatMessage'])) {
    $message = htmlspecialchars($_POST['chatMessage']);
    
    // Simpan pesan dari user (sebelah kanan)
    $chatEntry = "<div class='text-end'><span class='badge bg-primary p-2'>Anda: $message</span></div>\n";

    // Simulasikan balasan dari sistem (sebelah kiri)
    $response = "<div class='text-start'><span class='badge bg-success p-2'>Bot: " . getBotResponse($message) . "</span></div>\n";
    
    file_put_contents($file, $chatEntry . $response, FILE_APPEND); // Simpan ke file
    echo "Pesan berhasil disimpan";
}

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (file_exists($file)) {
        echo file_get_contents($file); // Kirim semua chat yang tersimpan
    }
}
?>
