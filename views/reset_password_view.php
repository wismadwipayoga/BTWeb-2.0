<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container col-md-4">
        <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold">New Password</h4>
                <p class="text-muted small">Hi <?= htmlspecialchars($user['user_name']) ?>, create your new password below.</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger small py-2"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required autofocus>
                    <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>