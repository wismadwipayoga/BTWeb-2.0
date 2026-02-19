<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: sites_list.php");
    exit;
}

// Pastikan kita menggunakan ID session yang benar (sesuaikan dengan login_process kamu)
$session_id = $_SESSION['id_users'] ?? ($_SESSION['user_id'] ?? 0);

$users = getAllUsers($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Management - BTWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.05);
        }

        .table thead th {
            background-color: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            font-weight: 600;
            color: #6c757d;
            border-top: none;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            transition: all 0.2s;
        }

        .badge-role {
            padding: 0.5em 1em;
            font-weight: 500;
            border-radius: 50rem;
        }

        .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #495057;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-primary d-flex align-items-center" href="sites_list.php">
                <i class="bi bi-speedometer2 me-2 fs-4"></i> BTWeb
            </a>
            <div class="ms-auto d-flex align-items-center">
                <div class="text-end me-3 d-none d-sm-block">
                    <div class="fw-bold small"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></div>
                    <div class="text-muted" style="font-size: 0.7rem;"><?= htmlspecialchars($_SESSION['role'] ?? '-') ?></div>
                </div>
                <div class="avatar-circle bg-primary text-white">
                    <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-5">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h3 class="fw-bold text-dark m-0">User Management</h3>
                <p class="text-muted m-0">Manage roles and permissions for all users</p>
            </div>
            <div class="col-auto">
                <a href="sites_list.php" class="btn btn-light rounded-pill border px-4 shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i>Dashboard
                </a>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?= htmlspecialchars($_GET['msg']) ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">User Details</th>
                            <th>Current Role</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $session_id = $_SESSION['id_users'] ?? ($_SESSION['user_id'] ?? 0);
                        while ($user = mysqli_fetch_assoc($users)): 
                        ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3 bg-light text-primary small">
                                        <?= strtoupper(substr($user['user_name'] ?? $user['user_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($user['user_name'] ?? $user['user_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($user['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($user['role'] === 'admin'): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle badge-role">
                                        <i class="bi bi-shield-lock-fill me-1"></i> ADMIN
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle badge-role">
                                        <i class="bi bi-person-fill me-1"></i> USER
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-success small fw-medium d-flex align-items-center">
                                    <span class="p-1 bg-success rounded-circle me-2"></span> Active
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <?php if ($user['id_users'] != $session_id): ?>
                                    <button class="btn btn-outline-primary btn-action border-0 shadow-sm me-1" 
                                            onclick="openRoleModal('<?= $user['id_users'] ?>', '<?= htmlspecialchars($user['user_name'] ?? $user['user_name']) ?>', '<?= $user['role'] ?>')"
                                            title="Change Role">
                                        <i class="bi bi-gear-fill"></i>
                                    </button>
                                    <a href="../public/user_management.php?action=delete&id=<?= $user['id_users'] ?>" 
                                       class="btn btn-outline-danger btn-action border-0 shadow-sm" 
                                       onclick="return confirm('Are you sure you want to delete this user?')">
                                        <i class="bi bi-trash3-fill"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border px-3 py-2">YOU</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <form action="../public/user_management.php?action=update_role" method="POST" class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body p-4 text-center">
                    <div class="avatar-circle mx-auto mb-3 bg-primary-subtle text-primary fs-4">
                        <i class="bi bi-shield-shaded"></i>
                    </div>
                    <h5 class="fw-bold">Update Role</h5>
                    <p class="text-muted small">Update access permission for <br><span id="modal_name" class="fw-bold text-dark"></span></p>
                    
                    <input type="hidden" name="id_users" id="modal_id">
                    <select name="role" id="modal_role" class="form-select form-select-lg rounded-3 mb-4 text-center fs-6">
                        <option value="user">USER (Limited)</option>
                        <option value="admin">ADMIN (Full Access)</option>
                    </select>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold">Save Changes</button>
                        <button type="button" class="btn btn-link text-muted text-decoration-none small" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openRoleModal(id, name, role) {
            document.getElementById('modal_id').value = id;
            document.getElementById('modal_name').innerText = name;
            document.getElementById('modal_role').value = role;
            
            var myModal = new bootstrap.Modal(document.getElementById('roleModal'));
            myModal.show();
        }
    </script>
</body>

</html>