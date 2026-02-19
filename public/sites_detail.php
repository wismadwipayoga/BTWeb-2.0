<?php
session_start();
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/sites_detail_model.php';
require_once __DIR__ . '/../public/session.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika tidak ada session login, tendang ke index.php
    header("Location: index.php");
    exit; // Wajib ada agar kode di bawah tidak dijalankan oleh server
}

$id_sites = $_GET['id_sites'] ?? null;
if (!$id_sites) { 
    header("Location: sites_list.php"); 
    exit; 
}

// Notifikasi
$msg = $_GET['msg'] ?? null;
$error = $_GET['error'] ?? null;

// Mengambil data dari Model
$site = getSiteInfo($conn, $id_sites);
$total_peers = getTotalPeers($conn, $id_sites);
$latest_q = getLatestResults($conn, $id_sites);
$all_history_q = getFullHistory($conn, $id_sites); // Query untuk tabel history

include __DIR__ . '/../views/sites_detail_view.php';