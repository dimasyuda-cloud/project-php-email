<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$nama = $_POST['nama'];         
$email = $_POST['email'];

$mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        $mail->Username   = ''; //masukan email bapak atau teman" disini, karena saya kurang tau ini aman atau tidak maka dari itu saya tidak mengisi email saya//

        $mail->Password   = ''; //disini untuk paswordnya//

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom(
            '', //isi disini email nya lagi//
            'Admin Pendaftaran'
        );

        $mail->addAddress($email, $nama);

        $mail->isHTML(true);
        $mail->Subject = 'Konfirmasi Pendaftaran';

        $mail->Body = "
            <h2>Selamat $nama</h2>
            <p>Pendaftaran Anda telah berhasil.</p>
            <p>Terima kasih telah melakukan pendaftaran.</p>
        ";

        $mail->send();

            echo "
                <h3>Pendaftaran berhasil!</h3>
                <p>Email konfirmasi telah dikirim ke $email</p>
            ";

    } catch (Exception $e) {
        echo "Email gagal dikirim: {$mail->ErrorInfo}";
    }

?>