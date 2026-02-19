<?php
session_start();
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/auth_model.php';
require_once __DIR__ . '/../libs/mail_handler.php';
require_once __DIR__ . '/../public/auth.php';

if (isset($_SESSION['login'])) {
    header("Location: sites_list.php");
    exit;
}

$msg = $_GET['msg'] ?? null;
$error = $_GET['error'] ?? null;
$show_signup = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'signup') {
        $result = handleSignup($conn, $_POST);
        $error = $result['error'] ?? null;
        $show_signup = $result['show_signup'] ?? false;
    } 
    elseif ($action === 'login') {
        $result = handleLogin($conn, $_POST);
        $error = $result['error'] ?? null;
    }
    // TAMBAHKAN BLOK INI
    elseif ($action === 'forgot_password') {
        $result = handleForgotPassword($conn, $_POST['email'] ?? '');
        $error = $result['error'] ?? null;
        $msg = $result['msg'] ?? null;
    }
}

// Final Guard untuk Double Notif
if ($error) $msg = null;

include __DIR__ . '/../views/login_user_view.php';