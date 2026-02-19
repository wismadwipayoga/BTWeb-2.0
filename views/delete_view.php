<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-white border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark" id="deleteModalLabel">
                    <i class="bi bi-exclamation-circle-fill text-danger me-2"></i> Delete Confirm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-trash3 text-danger opacity-25" style="font-size: 5rem;"></i>
                </div>
                <p class="text-muted mb-1">Are you sure you want to delete the site :</p>
                <h4 class="fw-bold text-dark mb-3" id="siteNameDisplay"></h4>
                <div class="alert alert-warning border-0 small py-2">
                    <i class="bi bi-info-circle me-1"></i> Deleted data cannot be recovered.
                </div>
            </div>
            <div class="modal-footer border-0 bg-light p-3 px-4">
                <button type="button" class="btn btn-light fw-bold px-3 border" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger fw-bold px-4 shadow-sm">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Pastikan script ini hanya di-load satu kali
    document.addEventListener('DOMContentLoaded', function () {
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const siteId = button.getAttribute('data-id');
                const siteName = button.getAttribute('data-name');
                
                const modalSiteName = deleteModal.querySelector('#siteNameDisplay');
                const confirmBtn = deleteModal.querySelector('#confirmDeleteBtn');
                
                modalSiteName.textContent = siteName;
                confirmBtn.href = `../public/delete_sites.php?id_sites=${siteId}`;
            });
        }
    });
</script>