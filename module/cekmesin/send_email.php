<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_mesin = $_POST['id_mesin'];
    $nama_mesin = $_POST['nama_mesin'];
    $nomor_seri = $_POST['nomor_seri'];
    $jenis_mesin = $_POST['jenis_mesin'];
    $daya_power = $_POST['daya_power'];
    $bahan_bakar = $_POST['bahan_bakar'];
    $gambar = isset($_POST['gambar']) ? $_POST['gambar'] : null;

    $gambarBaruPaths = []; // Menyimpan path gambar baru
    $gambarBaruCids = [];  // Menyimpan CID gambar baru

    // Proses gambar baru yang diunggah melalui form
    if (isset($_FILES['gambar_baru']) && is_array($_FILES['gambar_baru']['name'])) {
        foreach ($_FILES['gambar_baru']['tmp_name'] as $index => $tmpName) {
            if ($_FILES['gambar_baru']['error'][$index] == UPLOAD_ERR_OK) {
                $gambarBaruName = uniqid() . "_" . basename($_FILES['gambar_baru']['name'][$index]);
                $uploadDir = "D:/xampp/htdocs/employee/module/cekmesin/upload_email/";
                $gambarBaruPath = $uploadDir . $gambarBaruName;

                if (move_uploaded_file($tmpName, $gambarBaruPath)) {
                    $gambarBaruPaths[] = $gambarBaruPath; // Simpan path gambar
                    $gambarBaruCids[] = uniqid('gambar_baru_cid_'); // Simpan CID gambar
                }
            }
        }
    }

    $imageSrc = '';
    if ($gambar) {
        $imagePath = "D:/xampp/htdocs/employee/module/cekmesin/uploads/$gambar";
        if (file_exists($imagePath)) {
            $cid = uniqid('gambar_cid_');
            $imageSrc = "cid:$cid";
        } else {
            echo "Gambar tidak ditemukan.";
        }
    }

    // Mendapatkan array email dari form
    $emails = $_POST['email'];  // Ini menjadi array
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'zibanrobani123@gmail.com';
        $mail->Password = 'hqni grfs bhdm area';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('zibanrobani123@gmail.com', 'Developer');

        // Looping untuk menambahkan banyak alamat email
        foreach ($emails as $email) {
            $mail->addAddress($email);  // Menambahkan setiap email
        }

        // Tambahkan gambar lama ke email jika ada
        if ($gambar && file_exists($imagePath)) {
            $mail->addEmbeddedImage($imagePath, $cid, basename($imagePath));
        }

        // Tambahkan gambar baru ke email jika ada
        $gambarBaruHtml = '';
        foreach ($gambarBaruPaths as $key => $path) {
            $mail->addEmbeddedImage($path, $gambarBaruCids[$key], basename($path));
            $gambarBaruHtml .= "<img src=\"cid:{$gambarBaruCids[$key]}\" alt=\"Gambar Baru\" style=\"max-width: 100%; height: auto; margin-bottom: 10px;\" />";
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = "
            <html>
            <body>
                <p><strong>Detail Mesin:</strong></p>
                <ul>
                    <li>Nama Mesin: $nama_mesin</li>
                    <li>Nomor Seri: $nomor_seri</li>
                    <li>Jenis Mesin: $jenis_mesin</li>
                    <li>Daya Power: $daya_power</li>
                    <li>Bahan Bakar: $bahan_bakar</li>
                </ul>
                <p><strong>Message:</strong></p>
                <p>$message</p>
                <p><strong>Gambar Lama:</strong><br>
                    <img src=\"$imageSrc\" alt=\"Gambar Lama\" />
                </p>
                <p><strong>Gambar Baru:</strong><br>
                    $gambarBaruHtml
                </p>           
            </body>
            </html>
        ";

        $mail->send();
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = 'Email berhasil dikirim.';
    } catch (Exception $e) {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Gagal mengirim email: ' . $e->getMessage();
    }

    header("Location: /employee/application");
    exit();
}
?>
