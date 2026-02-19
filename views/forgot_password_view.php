<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="forgot_password">
                
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-shield-lock text-primary fs-1"></i>
                        </div>
                        <h4 class="fw-bold mt-2">Reset Password</h4>
                        <p class="text-muted small px-3">
                            Masukkan email resmi <strong>@varnion.net.id</strong> Anda. Kami akan mengirimkan instruksi untuk mengatur ulang password.
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" 
                               placeholder="username@varnion.net.id" required
                               style="padding: 0.8rem 1rem; border-radius: 10px; background-color: #f8f9fa;">
                    </div>

                    <button type="submit" class="btn btn-varnion w-100 shadow-sm mt-2" 
                            style="background-color: var(--varnion-blue); color: white; padding: 0.8rem; font-weight: 600; border-radius: 10px; border: none;">
                        Send Reset Link
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="#" data-bs-dismiss="modal" class="small text-decoration-none text-muted">
                            <i class="bi bi-arrow-left"></i> Kembali ke Login
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>