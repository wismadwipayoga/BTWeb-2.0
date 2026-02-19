<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sites List - BTWeb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .avatar-circle {
            width: 30px;          
            height: 30px;         
            border-radius: 50%;   
            display: flex;        
            align-items: center;
            justify-content: center;      
            flex-shrink: 0;      
        }
        .italic { font-style: italic; }
        .search-group .form-control:focus {
            box-shadow: none;
            background-color: #f8f9fa !important;
        }
        
        .search-group {
            border: 1px solid #eee;
            transition: all 0.3s ease;
        }
        
        .search-group:focus-within {
            border-color: #0d6efd;
            background-color: #fff;
        }

        .btn-lg-custom {
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .btn-lg-custom:hover {
            transform: translateY(-2px);
        }

        /* Update lebar kolom agar muat teks Select All */
        .export-col { 
            display: none; 
            width: 120px; /* Diperlebar dari 50px ke 120px */
            transition: all 0.3s ease;
        }

        /* Tambahkan ini agar label terasa interaktif */
        .cursor-pointer {
            cursor: pointer;
            user-select: none; /* Mencegah teks ter-highlight saat diklik cepat */
        }
        
        .export-active .export-col { 
            display: table-cell; 
            animation: slideIn 0.3s forwards;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .selected-row {
            background-color: rgba(25, 135, 84, 0.05) !important;
        }

        @media (max-width: 768px) {
            .btn-lg-custom {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <?php include __DIR__ . '/export_csv_view.php'; ?>
    <?php include __DIR__ . '/notification_view.php'; ?>
    <?php include __DIR__ . '/delete_view.php'; ?>
    <?php $userRole = $_SESSION['role'] ?? 'user'; ?>
    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="sites_list.php">
                <i class="bi bi-speedometer2 me-2"></i> BTWeb
            </a>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center fw-medium text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-circle me-3 bg-primary text-white small">
                            <?= strtoupper(substr($_SESSION['user_name'] ?? 'A', 0, 1)) ?>
                        </div>
                        <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2">
                        <li><h6 class="dropdown-header small text-muted">Account Management</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center py-2" href="../public/logout_user.php">
                                <i class="bi bi-box-arrow-right me-2"></i> 
                                <span>Logout</span>
                            </a>
                        </li>
                        <li>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <a class="dropdown-item text-primary d-flex align-items-center py-2" href="../public/user_management.php">
                                    <i class="bi bi-people me-2"></i> Admin Panel
                                </a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-5 mt-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="row align-items-center g-3">
                <div class="col-12 col-md-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-hdd-network-fill text-primary fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">All Sites</h5>
                            <p class="text-muted small mb-0">
                                Total: <span class="fw-bold text-primary"><?= count($sites_ready) ?></span> Sites
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-5">
                    <form action="" method="GET" class="m-0">
                        <div class="input-group search-group shadow-sm rounded-3">
                            <span class="input-group-text bg-light border-0 ps-3">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control bg-light border-0 py-2" 
                                placeholder="Sites..." 
                                value="<?= htmlspecialchars($search ?? '') ?>">
                            <?php if(!empty($search)): ?>
                                <a href="sites_list.php" class="btn btn-light border-0 py-2">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            <?php endif; ?>
                            <button class="btn btn-primary px-4 fw-bold" type="submit">Go</button>
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-3 text-md-end">
                    <a href="../public/add_sites.php" class="btn btn-primary btn-lg-custom shadow-sm rounded-3 w-100 w-md-auto">
                        <i class="bi bi-plus-lg me-2"></i>Add Site
                    </a>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold text-muted mb-0"><i class="bi bi-list-ul me-2"></i>Site Inventory</h6>
            <div class="d-flex gap-2">
                <button type="button" id="btnToggleExport" class="btn btn-success btn-sm rounded-3 px-3">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Export File
                </button>
                <button type="button" id="btnDownloadSelected" class="btn btn-success btn-sm rounded-3 px-3 d-none" data-bs-toggle="modal" data-bs-target="#exportModal">
                    <i class="bi bi-download me-1"></i> Download Selected (<span id="countSelected">0</span>)
                </button>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="sitesTable">
                    <thead class="bg-light">
                        <tr class="text-uppercase text-muted" style="font-size: 0.75rem;">
                            <th class="export-col ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" id="checkAll" class="form-check-input mt-0 me-2">
                                    <label for="checkAll" class="text-nowrap cursor-pointer" style="cursor: pointer;">Select All</label>
                                </div>
                            </th>
                            <th class="ps-4 py-3">Site Name</th>
                            <th class="py-3">Schedules</th> 
                            <th class="py-3">Connectivity</th>
                            <th class="py-3">Last Test</th> 
                            <th class="text-end pe-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($sites_ready)): ?>
                        <?php foreach ($sites_ready as $site): ?>
                        <tr>
                            <td class="export-col ps-4 py-3 text-center">
                                <input type="checkbox" class="form-check-input site-checkbox" value="<?= $site['id_sites'] ?>">
                            </td>
                            <td class="ps-4 py-3">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($site['sites_name']) ?></div>
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center">
                                    <div class="me-2">
                                        <i class="bi <?= $site['show_warning'] ? 'bi-exclamation-circle-fill text-warning' : 'bi-calendar-check text-primary' ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small <?= $site['show_warning'] ? 'text-warning' : 'text-dark' ?>">
                                            <?= $site['formatted_next_run'] ?>
                                            <?php if($site['is_overdue_only']): ?>
                                                <span style="font-size: 0.65rem; display: block;" class="text-danger fw-normal italic">Requires Re-test</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($site['total_ip'] > 1): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-3" style="font-size: 0.7rem;">
                                        <i class="bi bi-diagram-3-fill me-1"></i>Multi Link
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-3" style="font-size: 0.7rem;">
                                        <i class="bi bi-link-45deg me-1"></i>Single Link
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock-history me-1"></i> 
                                        <?php if (!empty($site['last_site_test'])): ?>
                                            <span class="text-dark fw-medium"><?= date('d M Y', strtotime($site['last_site_test'])) ?></span>
                                            <span class="d-block text-primary fw-bold" style="font-size: 0.7rem;">Pukul <?= date('H:i', strtotime($site['last_site_test'])) ?> WIB</span>
                                        <?php else: ?>
                                            <span class="text-danger-subtle italic">Never tested</span>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm rounded-3 overflow-hidden action-btns">
                                    <a href="../public/sites_detail.php?id_sites=<?= $site['id_sites'] ?>" class="btn btn-light btn-sm px-3" title="View Detail"><i class="bi bi-eye text-info"></i></a>
                                    <a href="../public/edit_sites.php?id_sites=<?= $site['id_sites'] ?>" class="btn btn-light btn-sm px-3" title="Edit Site"><i class="bi bi-pencil-square text-warning"></i></a>
                                    <?php if ($userRole === 'admin'): ?>
                                    <button type="button" 
                                            class="btn btn-light btn-sm px-3" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal" 
                                            data-id="<?= $site['id_sites'] ?>" 
                                            data-name="<?= htmlspecialchars($site['sites_name']) ?>">
                                        <i class="bi bi-trash3 text-danger"></i>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No sites found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const btnToggle = document.getElementById('btnToggleExport');
        const btnDownload = document.getElementById('btnDownloadSelected');
        const table = document.getElementById('sitesTable');
        const checkAll = document.getElementById('checkAll');
        const checkboxes = document.querySelectorAll('.site-checkbox');
        const countSpan = document.getElementById('countSelected');

        // 1. Toggle Export Mode
        btnToggle.addEventListener('click', function() {
            const isActive = table.classList.toggle('export-active');
            
            if (isActive) {
                this.innerHTML = '<i class="bi bi-x-lg me-1"></i> Cancel Export';
                this.classList.replace('btn-outline-success', 'btn-outline-danger');
            } else {
                this.innerHTML = '<i class="bi bi-file-earmark-arrow-down me-1"></i> Export File';
                this.classList.replace('btn-outline-danger', 'btn-outline-success');
                resetSelection();
            }
        });

        // 2. Handle Check All
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
                toggleRowClass(cb);
            });
            updateCounter();
        });

        // 3. Handle Individual Checkbox
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                toggleRowClass(this);
                updateCounter();
            });
        });

        function toggleRowClass(checkbox) {
            const row = checkbox.closest('tr');
            if (checkbox.checked) {
                row.classList.add('selected-row');
            } else {
                row.classList.remove('selected-row');
            }
        }

        function updateCounter() {
            const checkedCount = document.querySelectorAll('.site-checkbox:checked').length;
            countSpan.innerText = checkedCount;
            
            if (checkedCount > 0) {
                btnDownload.classList.remove('d-none');
            } else {
                btnDownload.classList.add('d-none');
            }
        }

        function resetSelection() {
            checkAll.checked = false;
            checkboxes.forEach(cb => {
                cb.checked = false;
                toggleRowClass(cb);
            });
            btnDownload.classList.add('d-none');
        }

        // 4. Inject Selected IDs to Modal on Click
        btnDownload.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.site-checkbox:checked'))
                                     .map(cb => cb.value);
            
            const modalForm = document.querySelector('#exportModal form');
            // Clean previous hidden inputs
            modalForm.querySelectorAll('.bulk-id').forEach(el => el.remove());

            // Add new hidden inputs for each ID
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.className = 'bulk-id';
                input.value = id;
                modalForm.appendChild(input);
            });
        });
    </script>
</body>
</html>