<?php
// models/auth_model.php

/**
 * Mendaftarkan user baru dengan status is_verified = 0
 */
function registerUser($conn, $user_name, $email, $user_password, $token) {
    $user_name = mysqli_real_escape_string($conn, $user_name);
    $email = mysqli_real_escape_string($conn, $email);
    // Enkripsi password sebelum disimpan
    $hashed_pass = password_hash($user_password, PASSWORD_BCRYPT);
    $token = mysqli_real_escape_string($conn, $token);

    $sql = "INSERT INTO users (user_name, email, user_password, verification_token, is_verified) 
            VALUES ('$user_name', '$email', '$hashed_pass', '$token', 0)";
    
    return mysqli_query($conn, $sql);
}

/**
 * Mencari user berdasarkan email untuk proses Login
 */
function getUserByEmail($conn, $email) {
    $email = mysqli_real_escape_string($conn, $email);
    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

/**
 * Mengambil data user berdasarkan token sebelum diverifikasi
 */
function getUserByToken($conn, $token) {
    // DISESUAIKAN: Nama kolom harus sama dengan yang ada di database (verification_token)
    $sql = "SELECT * FROM users WHERE verification_token = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

/**
 * Memvalidasi token dan mengaktifkan akun
 */
function verifyUserToken($conn, $token) {
    // User baru benar-benar verified (is_verified = 1) setelah klik link kedua
    $sql = "UPDATE users SET 
            is_verified = 1, 
            verification_token = NULL 
            WHERE verification_token = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $token);
    return mysqli_stmt_execute($stmt);
}

// Simpan token reset
function setPasswordResetToken($conn, $email, $token) {
    // PHP akan mengambil waktu UTC karena sudah di-set di db_conn.php
    $expires = date("Y-m-d H:i:s", strtotime('+1 hour')); 
    $sql = "UPDATE users SET reset_token = ?, reset_expires_at = ? WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $token, $expires, $email);
    return mysqli_stmt_execute($stmt);
}

// Cari user berdasarkan token
function getUserByResetToken($conn, $token) {
    $now = date("Y-m-d H:i:s"); // Waktu UTC sekarang
    $sql = "SELECT * FROM users WHERE reset_token = ? AND reset_expires_at > ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $token, $now);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt)->fetch_assoc();
}

// Update password baru dan hapus tokennya
function updatePassword($conn, $user_id, $new_password) {
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET user_password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id_users = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
    return mysqli_stmt_execute($stmt);
}