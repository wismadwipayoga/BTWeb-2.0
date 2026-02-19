<?php

function handleSignup($conn, $postData) {
    $user_name = trim($postData['user_name']);
    $email = strtolower(trim($postData['email']));
    $user_password = $postData['user_password'];
    $token = bin2hex(random_bytes(32));

    $allowed_domain = "varnion.net.id";
    if (explode('@', $email)[1] !== $allowed_domain) {
        return ['error' => "Access Denied! Must use official @varnion.net.id", 'show_signup' => true];
    }

    if (strlen($user_password) < 6) {
        return ['error' => "Password is too short! Minimum 6 characters.", 'show_signup' => true];
    }

    if (getUserByEmail($conn, $email)) {
        return ['error' => "Email address already registered.", 'show_signup' => true];
    }

    if (registerUser($conn, $user_name, $email, $user_password, $token)) {
        // Cukup kirim token, link akan dirakit di mail_handler
        $mailSent = sendAccessRequestToAdmin($user_name, $email, $token); 
        
        $msg = $mailSent ? "Access request successfully sent!" : "Request sent, but email failed.";
        header("Location: index.php?msg=" . urlencode($msg));
        exit;
    }

    return ['error' => "Registration failed database error.", 'show_signup' => true];
}

function handleLogin($conn, $postData) {
    $email = strtolower(trim($postData['email']));
    $user = getUserByEmail($conn, $email);

    if ($user && password_verify($postData['user_password'], $user['user_password'])) {
        if ((int)$user['is_verified'] === 1) {
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['id_users'] = $user['id_users'];
            $_SESSION['user_name'] = $user['user_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['last_activity'] = time();

            header("Location: sites_list.php?msg=" . urlencode("Welcome, " . $_SESSION['user_name'] . "!"));
            exit;
        }
        return ['error' => "Your account is not yet active."];
    }
    return ['error' => "Incorrect email or password."];
}

// Menangani permintaan link reset (saat user input email di modal)
function handleForgotPassword($conn, $email) {
    $email = strtolower(trim($email));
    $user = getUserByEmail($conn, $email); // Gunakan fungsi yang sudah ada

    if ($user) {
        $token = bin2hex(random_bytes(32));
        if (setPasswordResetToken($conn, $email, $token)) {
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $reset_link = $protocol . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;
            
            // Panggil mail_handler
            if (sendPasswordResetEmail($email, $reset_link)) {
                return ['msg' => "Success! Check your email for reset instructions."];
            }
        }
    }
    // Security tip: Tetap beri pesan sukses agar email tidak bisa di-scan
    return ['msg' => "If the email is registered, instructions will be sent."];
}

// Menangani proses penggantian password baru
function handleResetPassword($conn, $user_id, $postData) {
    $pass = $postData['new_password'];
    $conf = $postData['confirm_password'];

    if (strlen($pass) < 6) return ['error' => "Password must be at least 6 characters."];
    if ($pass !== $conf) return ['error' => "Passwords do not match."];

    if (updatePassword($conn, $user_id, $pass)) {
        return ['redirect' => "index.php?msg=" . urlencode("Password updated! Please login.")];
    }
    return ['error' => "Database error. Please try again."];
}