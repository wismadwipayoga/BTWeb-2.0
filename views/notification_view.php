<?php
// Menangkap pesan dari URL jika ada
$msg = $success ?? ($msg ?? ($_GET['msg'] ?? null));
$error = $error ?? ($_GET['error'] ?? null);
?>

<div id="notification-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px;">

    <?php if ($msg): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg rounded-3 mb-3" role="alert" style="border-left: 5px solid #198754 !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>
                    <strong class="d-block">Success!</strong>
                    <span class="small"><?= htmlspecialchars($msg) ?></span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-lg rounded-3 mb-3" role="alert" style="border-left: 5px solid #dc3545 !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                <div>
                    <strong class="d-block">Failed!</strong>
                    <span class="small"><?= htmlspecialchars($error) ?></span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

</div>

<style>
    /* Animasi halus saat muncul */
    #notification-container .alert {
        animation: slideInRight 0.5s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>

<script>
    // Menghilangkan alert otomatis setelah 5 detik
    setTimeout(function() {
        let alerts = document.querySelectorAll('#notification-container .alert');
        alerts.forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>