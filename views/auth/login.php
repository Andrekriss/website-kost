<?php include 'views/layout/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px; border-radius: 15px;">
        <div class="card-body p-4">
            
            <div class="text-center mb-4">
                <div class="bg-primary text-white d-inline-block rounded-circle p-3 mb-2">
                    <i class="fas fa-home fa-2x"></i>
                </div>
                <h4 class="fw-bold text-dark">Login KosKita</h4>
                <p class="text-muted small">Silakan masuk untuk melanjutkan</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> Email atau Password salah!
                    
                    <?php if(isset($_GET['attempts']) && $_GET['attempts'] >= 3): ?>
                        <div class="mt-2 pt-2 border-top border-danger-subtle">
                            <strong>Lupa Password?</strong><br>
                            Anda sudah mencoba <?php echo $_GET['attempts']; ?> kali.<br>
                            <a href="reset_password.php" class="fw-bold text-danger text-decoration-underline">Klik disini untuk Reset Password</a>
                        </div>
                    <?php endif; ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="fas fa-check-circle me-1"></i> Registrasi berhasil! Silakan login.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="index.php?controller=auth&action=authenticate" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold small">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" id="email" class="form-control border-start-0 ps-0 bg-light" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-bold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 ps-0 bg-light" placeholder="******" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm mb-3">
                    Masuk Sekarang <i class="fas fa-sign-in-alt ms-2"></i>
                </button>
            </form>

            <div class="text-center border-top pt-3">
                <p class="small text-muted mb-0">Belum punya akun penyewa?</p>
                <a href="index.php?controller=auth&action=register" class="text-primary fw-bold text-decoration-none">Daftar Akun Baru</a>
            </div>

        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>