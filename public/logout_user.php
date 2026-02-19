<?php
// public/logout.php
session_start();

// Hapus semua data di session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect ke halaman login dengan pesan sukses
header("Location: index.php?msg=" . urlencode("You have logged out."));
exit;