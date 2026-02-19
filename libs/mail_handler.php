<?php
// libs/mail_handler.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

/**
 * Fungsi pembantu untuk mendapatkan base URL secara dinamis
 */
function getBaseUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    // dirname($_SERVER['PHP_SELF']) bisa berbeda tergantung file mana yang memanggil, 
    // namun untuk localhost biasanya mengarah ke folder project/public. 
    // Kita pastikan rutenya benar ke folder root project.
    $script_dir = str_replace('\\', '/', dirname($_SERVER['PHP_SELF']));
    $base_dir = explode('/public', $script_dir)[0];
    return $protocol . "://" . $host . rtrim($base_dir, '/');
}

// 1. EMAIL UNTUK ADMIN (Request Baru)
function sendAccessRequestToAdmin($user_name, $email, $verification_token) {
    $mail = setupSMTP();
    $base_url = getBaseUrl();
    $approve_link = $base_url . "/public/verify.php?token=" . $verification_token . "&type=admin";

    try {
        $mail->setFrom('btweb@varnion.net.id', 'BTWeb Admin');
        $mail->addAddress('wisma.dwipayoga@varnion.net.id', 'Admin');
        $mail->isHTML(true);
        $mail->Subject = "[URGENT] Request Akses BTWeb Baru: $user_name";
        $mail->Body = "
            <div style='font-family: sans-serif; border: 1px solid #eee; padding: 25px; max-width: 600px; margin: auto; border-radius: 10px;'>
                <h2 style='color: #0d6efd; margin-top: 0;'>Pendaftaran Akun Baru</h2>
                <p>Halo Admin, sistem mendeteksi permintaan akses baru dengan detail berikut:</p>
                <div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <p style='margin: 5px 0;'><strong>Nama:</strong> $user_name</p>
                    <p style='margin: 5px 0;'><strong>Email:</strong> $email</p>
                </div>
                <p>Silakan klik tombol di bawah untuk menyetujui akses ini. <i>User akan menerima email aktivasi secara otomatis setelah Anda menekan tombol ini.</i></p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$approve_link' style='background: #198754; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>Setujui & Kirim Email Aktivasi</a>
                </div>
                <hr style='border: 0; border-top: 1px solid #eee;'>
                <p style='font-size: 0.8rem; color: #666;'>Jika tombol tidak berfungsi, silakan salin dan tempel tautan berikut ke browser Anda:</p>
                <p style='font-size: 0.75rem; color: #0d6efd; word-break: break-all;'>$approve_link</p>
            </div>";
        return $mail->send();
    } catch (Exception $e) { return false; }
}

// 2. EMAIL UNTUK USER (Setelah Admin Approve)
function sendApprovalNotificationToUser($target_email, $user_name, $new_verification_token) {
    $mail = setupSMTP();
    $base_url = getBaseUrl();
    $activation_link = $base_url . "/public/verify.php?token=" . $new_verification_token . "&type=user";

    try {
        $mail->setFrom('btweb@varnion.net.id', 'BTWeb System');
        $mail->addAddress($target_email, $user_name);
        $mail->isHTML(true);
        $mail->Subject = "Selamat! Permintaan Akses BTWeb Anda Disetujui";
        $mail->Body = "
            <div style='font-family: sans-serif; padding: 25px; border: 1px solid #ddd; border-radius: 10px; max-width: 600px; margin: auto;'>
                <h2 style='color: #0d6efd;'>Satu langkah lagi, $user_name!</h2>
                <p>Kabar baik! Admin telah <b>menyetujui</b> pendaftaran akun Anda di sistem BTWeb.</p>
                <p>Untuk mulai menggunakan sistem, silakan konfirmasi email Anda dengan menekan tombol aktivasi di bawah ini:</p>
                <div style='margin: 35px 0; text-align: center;'>
                    <a href='$activation_link' style='background: #198754; color: white; padding: 14px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;'>Aktifkan Akun Saya Sekarang</a>
                </div>
                <p style='color: #666; font-size: 0.9rem;'>Setelah diaktifkan, Anda dapat langsung masuk menggunakan email dan password yang Anda daftarkan.</p>
                <hr style='border: 0; border-top: 1px solid #eee;'>
                <p style='font-size: 0.8rem; color: #888;'>Jika tombol di atas tidak bisa diklik, gunakan link berikut:</p>
                <p style='font-size: 0.75rem; color: #0d6efd; word-break: break-all;'>$activation_link</p>
                <p style='font-size: 0.75rem; color: #999; margin-top: 20px;'>Abaikan email ini jika Anda merasa tidak melakukan pendaftaran di sistem kami.</p>
            </div>";
        return $mail->send();
    } catch (Exception $e) { return false; }
}

// 3. EMAIL RESET PASSWORD
function sendPasswordResetEmail($target_email, $reset_link) {
    $mail = setupSMTP();
    try {
        $mail->setFrom('btweb@varnion.net.id', 'BTWeb System');
        $mail->addAddress($target_email);
        $mail->isHTML(true);
        $mail->Subject = "Instruksi Reset Password Akun BTWeb";
        $mail->Body = "
            <div style='font-family: sans-serif; padding: 25px; border: 1px solid #eee; border-radius: 10px; max-width: 600px; margin: auto;'>
                <h2 style='color: #dc3545;'>Permintaan Reset Password</h2>
                <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun BTWeb Anda.</p>
                <p>Silakan klik tombol di bawah ini untuk membuat password baru yang aman:</p>
                <div style='text-align: center; margin: 35px 0;'>
                    <a href='$reset_link' style='background: #0d6efd; color: white; padding: 14px 30px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;'>Buat Password Baru</a>
                </div>
                <p style='font-size: 0.85rem; color: #666;'>Tautan ini hanya berlaku selama <b>1 jam</b> demi keamanan akun Anda.</p>
                <hr style='border: 0; border-top: 1px solid #eee;'>
                <p style='font-size: 0.8rem; color: #888;'>Jika Anda tidak merasa meminta reset password, abaikan saja email ini. Keamanan akun Anda tetap terjaga.</p>
                <p style='font-size: 0.75rem; color: #888;'>Link alternatif: <br> <span style='color: #0d6efd; word-break: break-all;'>$reset_link</span></p>
            </div>";
        return $mail->send();
    } catch (Exception $e) { return false; }
}

function setupSMTP() {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'wisma.dwipayoga@varnion.net.id';
    $mail->Password   = 'sjtn clxa xfub rcar';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    return $mail;
}