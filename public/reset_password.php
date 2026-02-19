<?php
// public/reset_password.php
session_start();
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/auth_model.php';
require_once __DIR__ . '/../public/auth.php';

$token = $_GET['token'] ?? null;
$user = $token ? getUserByResetToken($conn, $token) : null;

// Jika token sampah/expired, tendang balik
if (!$user) {
    header("Location: index.php?error=" . urlencode("Invalid or expired reset link."));
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handleResetPassword($conn, $user['id_users'], $_POST);
    if (isset($result['redirect'])) {
        header("Location: " . $result['redirect']);
        exit;
    }
    $error = $result['error'];
}

// Load the View
include __DIR__ . '/../views/reset_password_view.php';