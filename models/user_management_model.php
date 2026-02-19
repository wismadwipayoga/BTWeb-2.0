<?php
// models/users_model.php

function getAllUsers($conn) {
    $sql = "SELECT id_users, user_name, email, role, created_at FROM users ORDER BY id_users DESC";
    return mysqli_query($conn, $sql);
}

function updateUserRole($conn, $id_users, $role) {
    $id_users = (int)$id_users;
    $role = mysqli_real_escape_string($conn, $role);
    $sql = "UPDATE users SET role = ? WHERE id_users = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $role, $id);
    return mysqli_stmt_execute($stmt);
}

function deleteUser($conn, $id_users) {
    $id_users = (int)$id_users;
    $sql = "DELETE FROM users WHERE id_users = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_users);
    return mysqli_stmt_execute($stmt);
}