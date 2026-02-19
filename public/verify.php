<?php
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/auth_model.php';
require_once __DIR__ . '/../libs/mail_handler.php';

$token = $_GET['token'] ?? null;
$type = $_GET['type'] ?? null; // Ambil parameter type

$status_type = "info";
$title = "Verifikasi Akun";
$message = "";
$show_login_btn = false;

if (!$token) {
    header("Location: index.php");
    exit;
}

$user = getUserByToken($conn, $token); 

if ($user) {
    // --- SKENARIO A: KLIK DARI EMAIL ADMIN ---
    if ($type === 'admin') {
        // Jika akun sudah verified, jangan kirim email lagi
        if ((int)$user['is_verified'] === 1) {
            $status_type = "info";
            $message = "Akun ini sudah aktif sebelumnya.";
        } else {
            $new_token = bin2hex(random_bytes(32));
            // Update token baru tapi biarkan is_verified = 0
            $update = mysqli_query($conn, "UPDATE users SET verification_token = '$new_token' WHERE id_users = {$user['id_users']}");

            if ($update && sendApprovalNotificationToUser($user['email'], $user['user_name'], $new_token)) {
                $status_type = "success";
                $title = "Approval Berhasil";
                $message = "Pendaftaran <strong>{$user['user_name']}</strong> telah disetujui. Email aktivasi sudah dikirim ke user.";
            } else {
                $status_type = "danger";
                $message = "Gagal memproses approval.";
            }
        }
    } 
    // --- SKENARIO B: KLIK DARI EMAIL USER ---
    elseif ($type === 'user') {
        if (verifyUserToken($conn, $token)) {
            $status_type = "success";
            $title = "Akun Aktif!";
            $message = "Halo <strong>{$user['user_name']}</strong>, email berhasil diverifikasi. Akun Anda sekarang sudah aktif.";
            $show_login_btn = true;
        } else {
            $status_type = "danger";
            $message = "Gagal mengaktifkan akun secara teknis.";
        }
    } else {
        $status_type = "danger";
        $message = "Tipe verifikasi tidak dikenal.";
    }
} else {
    $status_type = "danger";
    $title = "Link Tidak Valid";
    $message = "Link sudah kadaluarsa atau sudah pernah digunakan.";
}

include __DIR__ . '/../views/verify_view.php';