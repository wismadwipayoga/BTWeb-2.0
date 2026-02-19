<?php
session_start();
// control/edit_site_control.php
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/edit_sites_model.php';
require_once __DIR__ . '/../public/session.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    // Jika tidak ada session login, tendang ke index.php
    header("Location: index.php");
    exit; // Wajib ada agar kode di bawah tidak dijalankan oleh server
}

// PROSES POST: Update Data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_sites = $_POST['id_sites'];
    $ips = isset($_POST['ip_address']) ? $_POST['ip_address'] : [];

    $result = updateSiteData(
        $conn, 
        $id_sites, 
        $_POST['sites_name'], 
        $ips, 
        $_POST['username'], 
        $_POST['site_pass']
    );

    if ($result === "success") {
        header("Location: sites_list.php?msg=" . urlencode("Site berhasil diperbarui"));
    } else {
        header("Location: edit_sites.php?id_sites=$id_sites&error=" . urlencode($result));
    }
    exit;
}

// PROSES GET: Tampilkan Halaman
$id_sites = $_GET['id_sites'] ?? null;
if (!$id_sites) {
    header("Location: sites_list.php");
    exit;
}

$data = getSiteById($conn, $id_sites);
$ip_query = getSiteIps($conn, $id_sites);

if (!$data) {
    die("Site tidak ditemukan!");
}

include __DIR__ . '/../views/edit_sites_view.php';