<?php
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'komangbayukur@gmail.com';
    $mail->Password   = 'wfvq tvgd eysg twdr';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    
    $mail->setFrom('komangbayukur@gmail.com', 'Panitia APOLLO');
    $mail->addAddress('komangbayu2006@gmail.com', 'Peserta Baru');

    
    $mail->isHTML(true);
    $mail->Subject = 'Konfirmasi Pendaftaran Berhasil';
    $mail->Body    = '
        <h3>Halo, Terima Kasih Telah Mendaftar sebagai panitia Apollo</h3>
        <p>Pendaftaran Anda telah kami terima dan berhasil dikonfirmasi.</p>
        <p>Detail Acara akan diinformasikan lebih lanjut.</p>
    ';

    
    $mail->send();
    echo 'Sukses: Email konfirmasi pendaftaran berhasil dikirim!';
} catch (Exception $e) {
    echo "Gagal: Email tidak terkirim. Error: {$mail->ErrorInfo}";
}
?>