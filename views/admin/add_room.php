<?php include 'views/layout/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php?controller=admin&action=dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Kamar</li>
                </ol>
            </nav>

            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white p-3" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Input Data Kamar Baru</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'gagal'): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Gagal!</strong> Data kamar tidak dapat disimpan. Periksa kembali inputan Anda.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?controller=admin&action=storeRoom" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control" required placeholder="Contoh: A-01, B-10, dll">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tipe Kamar</label>
                                <select name="tipe" class="form-select" required>
                                    <option value="" selected disabled>Pilih Tipe...</option>
                                    <option value="Standard">Standard</option>
                                    <option value="VIP">VIP</option>
                                    <option value="Executive">Executive</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga Sewa / Bulan</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" class="form-control" required placeholder="850000">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Fasilitas & Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Sebutkan fasilitas seperti: AC, Kamar Mandi Dalam, Kasur, Lemari..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Foto Kamar</label>
                            <input type="file" name="gambar" class="form-control" accept="image/png, image/jpeg, image/jpg">
                            <div class="form-text">Format yang didukung: JPG, JPEG, atau PNG.</div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary py-2 fw-bold">
                                <i class="fas fa-save me-2"></i> Simpan Data Kamar
                            </button>
                            <a href="index.php?controller=admin&action=dashboard" class="btn btn-light py-2">
                                Batal & Kembali
                            </a>
                        </div>
                        
                    </form>
                </div>
            </div>
            
            <p class="text-center text-muted mt-4">
                <small>Pastikan data yang dimasukkan sudah benar sebelum menekan tombol simpan.</small>
            </p>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>