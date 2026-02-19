<?php
session_start();
require_once __DIR__ . '/../config/db_conn.php';

function deleteSite($id_sites) {
    global $conn;
    mysqli_query($conn, "DELETE FROM sites WHERE id_sites=$id_sites");
}

if (isset($_GET['id_sites'])) {
    deleteSite($_GET['id_sites']);
    // Menambahkan parameter msg agar terbaca oleh notification_view.php
    header("Location: sites_list.php?msg=" . urlencode("Site data has been successfully deleted"));
    exit;
}