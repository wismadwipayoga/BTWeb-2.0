<?php
// config/db_conn.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "automation_btest";

// 1. Set zona waktu PHP ke UTC (Universal Time Coordinated)
date_default_timezone_set('Asia/Jakarta');

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database GAGAL: " . mysqli_connect_error());
}

// 2. Set zona waktu MySQL ke UTC agar sinkron dengan PHP
mysqli_query($conn, "SET time_zone = '+07:00'");