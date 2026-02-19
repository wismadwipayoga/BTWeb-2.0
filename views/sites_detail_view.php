<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BTWeb - <?= htmlspecialchars($site['sites_name'] ?? 'Detail') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .card-gradient { background: linear-gradient(45deg, #0d6efd, #0dcaf0); color: white; }
        .nav-pills .nav-link { color: #6c757d; font-weight: 600; border-radius: 8px; padding: 10px 20px; }
        .nav-pills .nav-link.active { background-color: #0d6efd; color: white; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2); }
        .search-container { position: relative; margin-bottom: 0; }
        .search-container i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #adb5bd; }
        .search-input { padding-left: 40px; border-radius: 10px; border: 1px solid #dee2e6; transition: all 0.3s; }
        .search-input:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
        .ip-badge { font-size: 0.85rem; min-width: 115px; border-style: dashed !important; font-family: monospace; font-weight: 600; }
        tr:hover .ip-badge { background-color: #212529 !important; color: white !important; }
        .group-header { background-color: #f8f9fa !important; }
        .group-header td { border-left: 4px solid #0d6efd; }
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
<body class="bg-light">
    <?php include __DIR__ . '/notification_view.php'; ?>
    <?php include __DIR__ . '/export_csv_view.php'; ?>
    <div id="loading-overlay" class="d-none position-fixed top-0 start-0 vw-100 vh-100 bg-white bg-opacity-75 justify-content-center align-items-center" style="z-index: 9999;">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
            <h4 class="fw-bold text-dark mt-3 mb-1">Running a Bandwidth Test</h4>
            <p class="text-muted small">Currently communicating with Router MikroTik...</p>
            <div class="mt-4">
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%"></div>
                </div>
                <p class="text-muted mt-2 small italic">Please wait, this process usually takes 10-30 seconds,</p>
                <p class="text-muted mt-2 small italic">Depending on the router's CPU capacity.</p>
            </div>
        </div>
    </div>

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

    <div class="container-fluid mb-5 px-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Network Site</small>
                <h2 class="fw-bold m-0 text-dark"><?= htmlspecialchars($site['sites_name'] ?? 'Unknown Site') ?></h2>
            </div>
            <div>
                <a href="../public/sites_list.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 me-2">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
                <a href="../config/rb_conn.php?id_sites=<?= $id_sites ?>" id="btn-run-btest" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm me-2">
                    <i class="bi bi-play-fill"></i> Run Btest
                </a>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#exportModal">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i></i> Export File
                </button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 card-gradient p-3 text-center">
                    <small class="text-white-50 d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Internet Service</small>
                    <h4 class="fw-bold mb-0 mt-1"><?= htmlspecialchars($site['service_internet'] ?? '0 Mbps') ?></h4>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white p-3 text-center">
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Total BGP Peers</small>
                    <h4 class="fw-bold mb-0 mt-1 text-dark"><?= $total_peers ?> <small class="fs-6 fw-normal text-muted">Links</small></h4>
                </div>
            </div>
        </div>

        <ul class="nav nav-pills mb-3 bg-white p-2 rounded-4 shadow-sm d-inline-flex" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-latest-tab" data-bs-toggle="pill" data-bs-target="#pills-latest" type="button" role="tab">
                    <i class="bi bi-lightning-charge-fill me-1"></i> Latest Results
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-history-tab" data-bs-toggle="pill" data-bs-target="#pills-history" type="button" role="tab">
                    <i class="bi bi-archive-fill me-1"></i> Full History
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-latest" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-uppercase text-muted" style="font-size: 0.75rem;">
                                    <th class="ps-4 py-3 border-0">Peer</th>
                                    <th class="py-3 border-0">POP</th>
                                    <th class="py-3 border-0">Remote Address</th>
                                    <th class="text-center py-3 border-0">Bandwidth</th>
                                    <th class="py-3 border-0">Status Link</th>
                                    <th class="py-3 border-0">Latest Test</th>
                                    <th class="py-3 border-0">Executed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($latest_q) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($latest_q)): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($row['peer_name']) ?></div>
                                        </td>
                                        <td class="py-3 text-secondary small">
                                            <i class="bi bi-geo-alt-fill me-1 text-primary-emphasis"></i><?= htmlspecialchars($row['pop_name']) ?>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge bg-dark bg-opacity-10 text-dark border border-secondary-subtle px-2 py-1 ip-badge shadow-sm">
                                                <i class="bi bi-broadcast me-1 text-danger"></i><?= htmlspecialchars($row['remote_address']) ?>
                                            </span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <div class="d-flex justify-content-center gap-4">
                                                <div class="text-center">
                                                    <div class="small text-muted" style="font-size: 0.65rem;">Download</div>
                                                    <div class="text-primary fw-bold"><?= $row['download'] ?> <span class="small fw-normal">Mbps</span></div>
                                                </div>
                                                <div class="text-center border-start ps-4">
                                                    <div class="small text-muted" style="font-size: 0.65rem;">Upload</div>
                                                    <div class="text-success fw-bold"><?= $row['upload'] ?> <span class="small fw-normal">Mbps</span></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3">
                                            <span class="badge rounded-pill <?= $row['status'] == 'Established' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border px-3 py-2">
                                                <?= $row['status'] == 'Established' ? 'UP' : 'DOWN' ?>
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <div class="text-dark fw-medium small"><?= date('d M Y', strtotime($row['test_date'])) ?></div>
                                            <div class="text-muted" style="font-size: 0.7rem;"><?= date('H:i', strtotime($row['test_date'])) ?> WIB</div>
                                        </td>
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                                                    <i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($row['executed_by'] ?? 'System') ?>
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center py-5 text-muted">There is no latest Bandwidth Test data yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pills-history" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-4 p-3 mb-3 bg-white">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-md-4">
                            <label class="small fw-bold text-muted mb-1">Search Peer</label>
                            <div class="search-container">
                                <i class="bi bi-search"></i>
                                <input type="text" id="historySearch" class="form-control search-input" placeholder="Peer Name or IP...">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="small fw-bold text-muted mb-1">Start Date</label>
                            <input type="date" id="startDate" class="form-control rounded-3">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="small fw-bold text-muted mb-1">End Date</label>
                            <input type="date" id="endDate" class="form-control rounded-3">
                        </div>
                        <div class="col-12 col-md-2">
                            <button class="btn btn-outline-danger w-100 rounded-3" onclick="resetFilter()">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tableFullHistory">
                            <thead class="bg-light">
                                <tr class="text-uppercase text-muted" style="font-size: 0.75rem;">
                                    <th class="ps-4 py-3 border-0">Peer</th>
                                    <th class="py-3 border-0">POP</th>
                                    <th class="py-3 border-0">Remote Address</th>
                                    <th class="text-center py-3 border-0">Bandwidth</th>
                                    <th class="py-3 border-0">Status Link</th>
                                    <th class="py-3 border-0">Time</th>
                                    <th class="py-3 border-0">By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if (mysqli_num_rows($all_history_q) > 0): 
                                    $current_batch = ""; 
                                    while($h = mysqli_fetch_assoc($all_history_q)): 
                                        $this_batch = $h['test_date'];
                                        if ($this_batch !== $current_batch): 
                                            $current_batch = $this_batch;
                                ?>
                                            <tr class="group-header">
                                                <td colspan="7" class="py-2 ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <span class="badge bg-primary me-2">Session</span>
                                                        <strong class="text-primary-emphasis me-3"><?= date('d F Y', strtotime($h['test_date'])) ?></strong>
                                                        <i class="bi bi-clock me-1 text-primary"></i>
                                                        <span class="fw-bold"><?= date('H:i:s', strtotime($h['test_date'])) ?> WIB</span>
                                                    </div>
                                                </td>
                                            </tr>
                                <?php 
                                        endif; 
                                ?>
                                        <tr class="history-record-row" 
                                            data-peer="<?= strtolower(htmlspecialchars($h['peer_name'])) ?>" 
                                            data-remote="<?= htmlspecialchars($h['remote_address']) ?>"
                                            data-date="<?= date('Y-m-d', strtotime($h['test_date'])) ?>">
                                            <td class="ps-4 py-3">
                                                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($h['peer_name']) ?></div>
                                            </td>
                                            <td class="py-3 text-secondary small"><?= htmlspecialchars($h['pop_name']) ?></td>
                                            <td class="py-3">
                                                <span class="badge bg-dark bg-opacity-10 text-dark border border-secondary-subtle px-2 py-1 ip-badge shadow-sm">
                                                    <i class="bi bi-broadcast me-1 text-danger"></i><?= htmlspecialchars($h['remote_address']) ?>
                                                </span>
                                            </td>
                                            <td class="py-3 text-center">
                                                <span class="text-primary fw-bold"><?= $h['download'] ?></span> / <span class="text-success fw-bold"><?= $h['upload'] ?></span>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge <?= $h['status'] == 'Established' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> border">
                                                    <?= $h['status'] == 'Established' ? 'UP' : 'DOWN' ?>
                                                </span>
                                            </td>
                                            <td class="py-3 text-muted small"><?= date('H:i', strtotime($h['test_date'])) ?> WIB</td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 small">
                                                        <i class="bi bi-person-fill me-1"></i><?= htmlspecialchars($h['executed_by'] ?? 'System') ?>
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="6" class="text-center py-5 text-muted">There is no history of bandwidth test data yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Copy seluruh script JavaScript asli kamu ke sini tanpa perubahan
        document.getElementById('btn-run-btest').addEventListener('click', function() {
            document.getElementById('loading-overlay').classList.replace('d-none', 'd-flex');
        });
        // ... (Script Filter applyFilters dan resetFilter tetap sama) ...
        const searchInput = document.getElementById('historySearch');
        const startDateInput = document.getElementById('startDate');
        const endDateInput = document.getElementById('endDate');

        function applyFilters() {
            const keyword = searchInput.value.toLowerCase();
            const startDate = startDateInput.value;
            const endDate = endDateInput.value;
            const rows = document.querySelectorAll('.history-record-row');
            rows.forEach(row => {
                const peer = row.getAttribute('data-peer');
                const remote = row.getAttribute('data-remote');
                const rowDate = row.getAttribute('data-date');
                const matchesKeyword = peer.includes(keyword) || remote.includes(keyword);
                let matchesDate = true;
                if (startDate && rowDate < startDate) matchesDate = false;
                if (endDate && rowDate > endDate) matchesDate = false;
                row.classList.toggle('d-none', !(matchesKeyword && matchesDate));
            });
            // Update Group Headers visibilitas
            document.querySelectorAll('.group-header').forEach(header => {
                let next = header.nextElementSibling;
                let hasVisible = false;
                while (next && next.classList.contains('history-record-row')) {
                    if (!next.classList.contains('d-none')) { hasVisible = true; break; }
                    next = next.nextElementSibling;
                }
                header.classList.toggle('d-none', !hasVisible);
            });
        }
        function resetFilter() {
            searchInput.value = ''; startDateInput.value = ''; endDateInput.value = ''; applyFilters();
        }
        searchInput.addEventListener('input', applyFilters);
        startDateInput.addEventListener('change', applyFilters);
        endDateInput.addEventListener('change', applyFilters);
    </script>
</body>
</html>