<?php
session_start();
// public/sites_list.php
require_once __DIR__ . '/../config/db_conn.php'; 
require_once __DIR__ . '/../models/sites_list_model.php';
require_once __DIR__ . '/../public/session.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika tidak ada session login, tendang ke index.php
    header("Location: index.php");
    exit; // Wajib ada agar kode di bawah tidak dijalankan oleh server
}

// Notifikasi
$msg = $_GET['msg'] ?? null;
$error = $_GET['error'] ?? null;

// Menangani input search
$search = $_GET['search'] ?? null;

// Mengambil data mentah dari Model
$raw_data = fetchSitesList($conn, $search);

// --- LOGIKA PERHITUNGAN JADWAL (DIPINDAH KE SINI) ---
$sites_ready = [];
$now = time();

while ($row = mysqli_fetch_assoc($raw_data)) {
    $created_ts = strtotime($row['created']);
    $last_test = $row['last_site_test'];
    
    // 1. Hitung Tanggal Jadwal Berikutnya
    if (empty($last_test)) {
        // Jika belum pernah tes, jadwal adalah 1 bulan dari tgl dibuat
        $next_run_ts = $created_ts;
        $is_never_tested = true;
    } else {
        // Jika sudah pernah, jadwal adalah 1 bulan dari tgl tes terakhir
        $next_run_ts = strtotime('+1 month', strtotime($last_test));
        $is_never_tested = false;
    }

    // 2. Tentukan Status Warning (Warna Kuning)
    $is_overdue = ($now >= $next_run_ts); // Cek apakah sudah lewat bulan
    
    // Simpan hasil olahan ke dalam array $row
    $row['formatted_next_run'] = date('d M Y', $next_run_ts);
    $row['show_warning']       = ($is_never_tested || $is_overdue);
    $row['is_overdue_only']    = ($is_overdue && !$is_never_tested);

    $sites_ready[] = $row;
}

// Memanggil View (Sekarang menggunakan $sites_ready)
include __DIR__ . '/../views/sites_list_view.php';