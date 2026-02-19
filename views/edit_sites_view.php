<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Site - BTWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .card-edit { width: 100%; max-width: 480px; }
        .input-group-text { background-color: transparent; }
        .avatar-circle {
            width: 30px;          
            height: 30px;         
            border-radius: 50%;   
            display: flex;        
            align-items: center;
            justify-content: center;      
            flex-shrink: 0;      
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/notification_view.php'; ?>
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="sites_list.php">
                <i class="bi bi-speedometer2 me-2"></i> BTWeb
            </a>
            <div class="d-flex align-items-center">
                <div class="avatar-circle me-3 bg-primary text-white fw-medium">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <div class="fw-medium text-dark"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container d-flex justify-content-center align-items-center pb-5">
        <div class="card border-0 shadow-sm rounded-4 card-edit">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Edit Site</h4>
                    <a href="../public/sites_list.php" class="btn btn-light btn-sm rounded-3 border">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                <hr class="text-secondary opacity-25 mb-4">

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($_GET['error']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="post" action="../public/edit_sites.php">
                    <input type="hidden" name="id_sites" value="<?= $data['id_sites'] ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary text-uppercase">Site Name</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0 text-muted"><i class="bi bi-building"></i></span>
                            <input type="text" name="sites_name" value="<?= htmlspecialchars($data['sites_name']) ?>" class="form-control border-start-0 ps-0" placeholder="e.g. Head Office" required>
                        </div>
                    </div>

                    <div id="ip_inputs" class="mb-2">
                        <label class="form-label small fw-bold text-secondary text-uppercase">IP Addresses</label>
                        <?php 
                        $count = 0;
                        while($ip_row = mysqli_fetch_assoc($ip_query)): 
                        ?>
                        <div class="input-group mb-2">
                            <input type="text" name="ip_address[]" class="form-control" value="<?= htmlspecialchars($ip_row['ip_address']) ?>" placeholder="0.0.0.0" required>
                            <?php if($count > 0): ?>
                                <button type="button" class="btn btn-outline-danger remove_ip"><i class="bi bi-x-lg"></i></button>
                            <?php endif; ?>
                        </div>
                        <?php $count++; endwhile; ?>
                    </div>

                    <button type="button" id="add_ip" class="btn btn-link btn-sm text-decoration-none p-0 mb-4">
                        <i class="bi bi-plus-circle-fill me-1"></i> Add Backup IP
                    </button>

                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary text-uppercase">Username</label>
                            <input type="text" name="username" value="<?= htmlspecialchars($data['username']) ?>" class="form-control" placeholder="admin" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-secondary text-uppercase">Password</label>
                            <div class="input-group">
                                <input type="text" name="site_pass" id="site_pass"
                                    value="<?= htmlspecialchars($data['password'] ?? '') ?>" 
                                    class="form-control" placeholder="Masukkan Password" required>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3 fw-bold shadow-sm">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="../index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>