<?php
session_start();
// control/add_site_control.php
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/add_sites_model.php';
require_once __DIR__ . '/../public/session.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika tidak ada session login, tendang ke index.php
    header("Location: index.php");
    exit; // Wajib ada agar kode di bawah tidak dijalankan oleh server
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input dari POST
    $site_name = trim($_POST['sites_name']); // Definisikan variabel ini
    $ips = isset($_POST['ip_address']) ? $_POST['ip_address'] : [];
    $username = $_POST['username'];
    $site_pass = $_POST['site_pass'];
    
    // Panggil fungsi dari model
    $result = insertSite(
        $conn,
        $site_name,
        $ips,
        $username,
        $site_pass
    );

    if ($result === "success") {
        // Sekarang $site_name sudah ada isinya dan bisa tampil di notifikasi
        header("Location: sites_list.php?msg=" . urlencode("Success! Site '$site_name' has been added to the system."));
        exit;
    } else {
        // Jika GAGAL: Kembali ke form add dengan pesan error
        header("Location: add_sites.php?error=" . urlencode($result));
        exit;
    }
}

// Menangkap pesan dari URL untuk ditampilkan di view (jika ada redirect ke halaman ini)
$msg = $_GET['msg'] ?? null;
$error = $_GET['error'] ?? null;

// Jika bukan POST (akses biasa), tampilkan view
include __DIR__ . '/../views/add_sites_view.php';