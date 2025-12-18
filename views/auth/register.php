<?php include 'views/layout/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center py-5" style="min-height: 90vh;">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 500px; border-radius: 15px;">
        <div class="card-body p-4 p-md-5">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-primary">Buat Akun Penyewa</h4>
                <p class="text-muted small">Isi data diri Anda untuk mulai menyewa kos.</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="fas fa-exclamation-triangle me-1"></i> 
                    <?php 
                        if($_GET['error'] == 'gagal_daftar') echo "Pendaftaran gagal. Email mungkin sudah terdaftar.";
                        else echo "Terjadi kesalahan sistem.";
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="index.php?controller=auth&action=store" method="POST">
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" name="nama" class="form-control bg-light" placeholder="Budi Santoso" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control bg-light" placeholder="budi@email.com" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">No. HP / WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
                            <input type="number" name="hp" class="form-control bg-light" placeholder="0812..." required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold small">NIK (KTP)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-id-card text-muted"></i></span>
                            <input type="number" name="nik" class="form-control bg-light" placeholder="16 digit NIK">
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control bg-light" placeholder="Buat password kuat" required minlength="6">
                    </div>
                    <div class="form-text small">Minimal 6 karakter.</div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                </button>
            </form>

            <div class="text-center border-top mt-4 pt-3">
                <p class="small text-muted mb-0">Sudah punya akun?</p>
                <a href="index.php?controller=auth&action=login" class="text-decoration-none fw-bold">Login disini</a>
            </div>

        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>