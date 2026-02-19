<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BTWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --varnion-blue: #0d6efd; --varnion-dark: #0a58ca; }
        body, html { height: 100%; margin: 0; font-family: 'Segoe UI', Roboto, sans-serif; overflow-x: hidden; }
        .full-height { min-height: 100vh; }
        .left-side { background: linear-gradient(135deg, var(--varnion-blue) 0%, var(--varnion-dark) 100%); color: white; display: flex; flex-direction: column; justify-content: center; padding: 5rem; position: relative; }
        .left-side::after { content: ""; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png'); opacity: 0.05; }
        .right-side { background-color: #ffffff; display: flex; flex-direction: column; justify-content: center; padding: 3rem; }
        .auth-form-wrapper { max-width: 420px; width: 100%; margin: 0 auto; }
        .form-control { padding: 0.8rem 1rem; border: 1px solid #dee2e6; background-color: #f8f9fa; border-radius: 10px; }
        .form-control:focus { box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); border-color: var(--varnion-blue); background-color: #fff; }
        .btn-varnion { background-color: var(--varnion-blue); color: white; padding: 0.8rem; font-weight: 600; border-radius: 10px; border: none; transition: all 0.3s; }
        .btn-varnion:hover { background-color: var(--varnion-dark); transform: translateY(-2px); color: white; }
        .toggle-auth { color: var(--varnion-blue); font-weight: 600; text-decoration: none; cursor: pointer; }
        @media (max-width: 991.98px) { .left-side { display: none; } .right-side { padding: 2rem; } }
    </style>
</head>
<body>
<?php include __DIR__ . '/notification_view.php'; ?>
<?php include __DIR__ . '/forgot_password_view.php'; ?>
<div class="container-fluid p-0">
    <div class="row g-0 full-height">
        <div class="col-lg-6 left-side">
            <div style="z-index: 1;">
                <h1 class="display-3 fw-bold mb-4"><i class="bi bi-speedometer2"></i> BTWeb</h1>
                <p class="fs-4 opacity-75 mb-5">Internal Bandwidth Test Monitoring System for <span class="fw-bold">Varnion</span>.</p>
            </div>
        </div>

        <div class="col-lg-6 right-side">
            <div class="auth-form-wrapper">
                
                <div id="login-form" style="<?= $show_signup ? 'display: none;' : 'display: block;' ?>">
                    <h2 class="fw-bold text-dark mb-1">Sign In</h2>
                    <p class="text-muted mb-4">Use your Varnion email to login.</p>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="login">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="username@varnion.net.id" required>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label small fw-bold">Password</label>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal" class="small text-decoration-none text-muted">Forgot Password?</a>
                            </div>
                            <input type="password" name="user_password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-varnion w-100 shadow-sm mb-4">Login to Dashboard</button>
                    </form>
                    <p class="text-center small text-muted">Don't have account? <span class="toggle-auth" onclick="switchForm('signup')">Sign Up</span></p>
                </div>

                <div id="signup-form" style="<?= $show_signup ? 'display: block;' : 'display: none;' ?>">
                    <h2 class="fw-bold text-dark mb-1">Sign Up</h2>
                    <p class="text-muted mb-4">Register with your @varnion.net.id email.</p>
                    <form action="" method="POST">
                        <input type="hidden" name="action" value="signup">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="user_name" class="form-control" placeholder="Varnion User" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="username@varnion.net.id" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="user_password" class="form-control" placeholder="Min. 6 Karakter" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow-sm mb-4">Sign Up</button>
                    </form>
                    <p class="text-center small text-muted">Have account? <span class="toggle-auth" onclick="switchForm('login')">Sign In</span></p>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function switchForm(type) {
        const login = document.getElementById('login-form');
        const signup = document.getElementById('signup-form');
        if (type === 'signup') {
            login.style.display = 'none';
            signup.style.display = 'block';
        } else {
            login.style.display = 'block';
            signup.style.display = 'none';
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>