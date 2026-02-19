<?php
// config/session_check.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Tentukan batas waktu (10 menit = 600 detik)
$timeout_duration = 600;

if (isset($_SESSION['login'])) {
    // Cek apakah variabel last_activity sudah ada
    if (isset($_SESSION['last_activity'])) {
        // Hitung durasi diam (Waktu sekarang - Waktu terakhir beraktivitas)
        $elapsed_time = time() - $_SESSION['last_activity'];

        if ($elapsed_time > $timeout_duration) {
            // Jika sudah lewat 10 menit, hancurkan session
            session_unset();
            session_destroy();
            
            // Redirect ke halaman login dengan pesan
            header("Location: index.php?error=" . urlencode("Your session has expired due to 10 minutes of inactivity."));
            exit;
        }
    }
    
    // Jika masih dalam batas waktu, perbarui waktu aktivitas terakhir ke waktu SEKARANG
    // Ini yang membuat user tetap login selama mereka terus mengklik menu/refresh
    $_SESSION['last_activity'] = time();
}