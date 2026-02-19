<?php
// config/user_process.php
session_start();
require_once __DIR__ . '/../config/db_conn.php';
require_once __DIR__ . '/../models/user_management_model.php';
require_once __DIR__ . '/../public/session.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/sites_list.php?error=Unauthorized");
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'update_role') {
    $id_users = $_POST['id_users'];
    $role = $_POST['role'];
    
    if (updateUserRole($conn, $id_users, $role)) {
        header("Location: ../public/user_management.php?msg=Role updated successfully");
    }
}

if ($action === 'delete') {
    $id_users = $_GET['id_users'];
    
    // Cegah hapus diri sendiri
    if ($id_users == $_SESSION['user_id']) {
        header("Location: ../public/user_management.php?error=Cannot delete your own account");
        exit;
    }

    if (deleteUser($conn, $id_users)) {
        header("Location: ../public/user_management.php?msg=User deleted successfully");
    }
}

include __DIR__ . '/../views/user_management_view.php';