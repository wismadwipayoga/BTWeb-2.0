<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - BTWeb Varnion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f9;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .verify-container {
            max-width: 450px;
            width: 90%;
        }
        .card {
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        .status-header {
            padding: 40px 20px 20px;
            text-align: center;
        }
        .status-icon {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-size: 40px;
        }
        .bg-success-soft {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        .bg-danger-soft {
            background-color: #ffebee;
            color: #c62828;
        }
        .bg-info-soft {
            background-color: #e3f2fd;
            color: #1565c0;
        }
        .card-body {
            padding: 0 40px 40px;
            text-align: center;
        }
        .btn-action {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .footer-text {
            font-size: 0.85rem;
            color: #adb5bd;
            margin-top: 25px;
        }
    </style>
</head>
<body>

<div class="verify-container">
    <div class="card">
        <div class="status-header">
            <div class="status-icon <?= ($status_type == 'success') ? 'bg-success-soft' : (($status_type == 'danger') ? 'bg-danger-soft' : 'bg-info-soft') ?>">
                <?php 
                if ($status_type == 'success') echo '✓';
                elseif ($status_type == 'danger') echo '✕';
                else echo 'ℹ';
                ?>
            </div>
            <h3 class="fw-bold text-dark"><?= $title ?></h3>
        </div>

        <div class="card-body">
            <div class="mb-4 text-secondary leading-relaxed">
                <?= $message ?>
            </div>

            <?php if ($show_login_btn): ?>
                <a href="index.php" class="btn btn-primary btn-action w-100">
                    Masuk ke Akun
                </a>
            <?php else: ?>
                <a href="index.php" class="btn btn-outline-secondary btn-action w-100">
                    Kembali ke Beranda
                </a>
            <?php endif; ?>

            <div class="footer-text">
                &copy; <?= date('Y') ?> BTWeb Varnion System. All rights reserved.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>