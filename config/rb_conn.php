<?php
session_start();
require_once __DIR__ . '/db_conn.php';
require_once __DIR__ . '/../api/routeros_api.php';

$id_sites = $_GET['id_sites'] ?? null;

if (!$id_sites) {
    header("Location: ../public/sites_list.php?error=" . urlencode("ID Site tidak ditemukan."));
    exit;
}

// 1. Ambil data site dan daftar IP-nya
$query = mysqli_query($conn, "SELECT * FROM sites WHERE id_sites = '$id_sites'");
$site = mysqli_fetch_assoc($query);

if (!$site) {
    header("Location: ../public/sites_list.php?error=" . urlencode("Data site tidak ditemukan di database."));
    exit;
}

$ip_query = mysqli_query($conn, "SELECT ip_address FROM ip_sites WHERE id_sites = '$id_sites' ORDER BY priority ASC");

$connected = false;

// 2. Looping mencari IP yang aktif
while ($row = mysqli_fetch_assoc($ip_query)) {
    $ip = $row['ip_address'];
    
    $api = mikrotik_connect($ip, $site['username'], $site['password']);

    if ($api) {
        $_SESSION['SESSION'] = [
            'id_sites' => $id_sites,
            'ip'       => $ip,
            'user'     => $site['username'],
            'pass'     => $site['password'],
            'name'     => $site['sites_name']
        ];
        
        $api->disconnect();
        $connected = true;
        break; 
    }
}

// 3. Redirect berdasarkan hasil koneksi
if ($connected) {
    // Jika konek, lanjut ke proses update database (Btest dijalankan di sini)
    header("Location: ../config/routeros_updb.php");
    exit;
} else {
    // Jika gagal, kembalikan ke halaman detail dengan notifikasi error
    header("Location: ../public/sites_detail.php?id_sites=$id_sites&error=" . urlencode("Gagal terhubung ke semua IP Router (Timeout/Salah Login)!"));
    exit;
}