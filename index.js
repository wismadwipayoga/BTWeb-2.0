document.addEventListener('DOMContentLoaded', function () {
    
    // --- LOGIKA DYNAMIC IP INPUT ---
    const addBtn = document.getElementById('add_ip'); // Pastikan di HTML id="add_ip"
    const ipContainer = document.getElementById('ip_inputs'); // Pastikan di HTML id="ip_inputs"

    if (addBtn && ipContainer) {
        addBtn.addEventListener('click', function () {
            // Buat pembungkus input baru
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            
            div.innerHTML = `
                <input type="text" name="ip_address[]" class="form-control" placeholder="192.168.x.x" required>
                <button type="button" class="btn btn-outline-danger remove_ip" title="Hapus IP Backup">
                    ×
                </button>
            `;
            
            ipContainer.appendChild(div);
        });

        // Event Delegation untuk tombol hapus (Ini sudah benar dan otomatis menghapus)
        ipContainer.addEventListener('click', function (e) {
            if (e.target && (e.target.classList.contains('remove_ip') || e.target.parentElement.classList.contains('remove_ip'))) {
                const row = e.target.closest('.input-group');
                row.remove();
            }
        });
    }
});