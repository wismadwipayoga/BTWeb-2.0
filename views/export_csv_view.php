<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                    <i class="bi bi-file-earmark-spreadsheet-fill text-success fs-4"></i>
                </div>
                <div>
                    <h5 class="modal-title fw-bold" id="exportModalLabel">Export Report</h5>
                    <p class="text-muted small mb-0">Format: CSV (Excel Ready)</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="export_csv.php" method="GET" id="formExport">
                <div class="modal-body py-4">
                    <div class="alert alert-info border-0 rounded-3 small d-flex align-items-center mb-4">
                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                        Select the test date range from which you want to pull data.
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Start Date</label>
                            <input type="date" name="start_date" class="form-control rounded-3 shadow-sm border-light-subtle" 
                                   value="<?= date('Y-m-01') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">End Date</label>
                            <input type="date" name="end_date" class="form-control rounded-3 shadow-sm border-light-subtle" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-3">
                        <div class="d-flex">
                            <i class="bi bi-lightbulb text-warning me-2"></i>
                            <span class="text-muted" style="font-size: 0.75rem;">
                                <strong>Tips:</strong> Data will be grouped by Site Name and sorted by most recent test.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitExport" class="btn btn-success rounded-3 px-4 fw-bold shadow-sm">
                        <i class="bi bi-download me-2"></i>Export File
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('formExport').addEventListener('submit', function() {
    const btn = document.getElementById('btnSubmitExport');
    const originalText = btn.innerHTML;
    
    // 1. Beri efek loading pada tombol
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
    btn.classList.add('disabled');

    const modalEl = document.getElementById('exportModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    
    // 2. Beri jeda untuk proses inisialisasi download browser
    setTimeout(() => {
        // Sembunyikan Modal
        modal.hide();
        
        // Kembalikan tombol ke status semula
        btn.innerHTML = originalText;
        btn.classList.remove('disabled');

        // 3. FUNGSI CLEANUP: Mengembalikan tampilan Sites List ke semula
        const table = document.getElementById('sitesTable');
        const btnToggle = document.getElementById('btnToggleExport');
        const btnDownload = document.getElementById('btnDownloadSelected');
        const checkAll = document.getElementById('checkAll');
        const checkboxes = document.querySelectorAll('.site-checkbox');

        if (table && table.classList.contains('export-active')) {
            // Matikan mode export (kolom checkbox hilang)
            table.classList.remove('export-active');
            
            // Kembalikan tombol "Cancel" jadi "Export File"
            if (btnToggle) {
                btnToggle.innerHTML = '<i class="bi bi-file-earmark-arrow-down me-1"></i> Export File';
                btnToggle.classList.replace('btn-outline-danger', 'btn-outline-success');
            }

            // Sembunyikan tombol download hijau
            if (btnDownload) {
                btnDownload.classList.add('d-none');
            }

            // Uncheck semua checkbox dan hapus highlight baris
            if (checkAll) checkAll.checked = false;
            checkboxes.forEach(cb => {
                cb.checked = false;
                const row = cb.closest('tr');
                if (row) row.classList.remove('selected-row');
            });
        }
    }, 1000); // Jeda 1 detik dirasa pas untuk transisi yang halus
});
</script>