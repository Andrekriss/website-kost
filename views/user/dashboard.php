<?php include 'views/layout/header.php'; ?>

<div class="bg-dark text-white text-center py-4 mb-4 shadow-sm" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('public/assets/default_room.jpg'); background-size: cover; background-position: center;">
    <div class="container">
        <h1 class="fw-bold fs-2 mb-2">Selamat Datang di KosKita</h1>
        <p class="lead mb-3 fs-6">Temukan hunian nyaman dengan fasilitas terbaik.</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="d-flex justify-content-center gap-2">
                <a href="index.php?controller=auth&action=register" class="btn btn-primary btn-sm px-4 fw-bold">Daftar</a>
                <a href="index.php?controller=auth&action=login" class="btn btn-outline-light btn-sm px-4">Login</a>
            </div>
        <?php else: ?>
            <p class="text-white-50 small mb-0">Halo, <strong><?php echo $_SESSION['nama']; ?></strong>! Silakan pilih kamar Anda.</p>
        <?php endif; ?>
    </div>
</div>

<div class="container mb-5">
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'gagal'): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert">
            <strong>Maaf!</strong> Pengajuan sewa gagal.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-dark border-start border-4 border-primary ps-2 mb-0">Kamar Tersedia</h4>
        <span class="text-muted" style="font-size: 0.8rem;">Update: <?php echo date('d M Y'); ?></span>
    </div>
    
    <div class="row">
        <?php if(count($rooms) > 0): ?>
            <?php foreach ($rooms as $room): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0" style="transition: transform 0.2s;">
                    
                    <div class="position-relative">
                        <img src="public/assets/<?php echo $room['gambar']; ?>" 
                             class="card-img-top" 
                             alt="Kamar"
                             style="height: 180px; object-fit: cover;"> <span class="position-absolute top-0 end-0 bg-primary text-white px-2 py-1 m-2 rounded small fw-bold shadow">
                            Rp <?php echo number_format($room['harga_bulanan'], 0, ',', '.'); ?>
                        </span>
                    </div>

                    <div class="card-body p-3"> <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="card-title fw-bold mb-0">Kamar <?php echo $room['nomor_kamar']; ?></h6>
                            <?php if($room['status'] == 'tersedia'): ?>
                                <span class="badge bg-success" style="font-size: 0.7rem;">Tersedia</span>
                            <?php elseif($room['status'] == 'terisi'): ?>
                                <span class="badge bg-danger" style="font-size: 0.7rem;">Terisi</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark" style="font-size: 0.7rem;">Maintenance</span>
                            <?php endif; ?>
                        </div>
                        
                        <p class="text-muted small mb-2" style="font-size: 0.8rem;">
                            <i class="fas fa-tag me-1"></i> <?php echo $room['tipe']; ?>
                        </p>
                        
                        <p class="card-text text-secondary small" style="font-size: 0.85rem; height: 40px; overflow: hidden;">
                            <?php echo substr($room['deskripsi'], 0, 70) . '...'; ?>
                        </p>
                    </div>

                    <div class="card-footer bg-white border-top-0 pb-3 pt-0 px-3">
                        <?php if($room['status'] == 'tersedia'): ?>
                            <a href="index.php?controller=user&action=ajukanSewa&id_kamar=<?php echo $room['id']; ?>" class="btn btn-primary btn-sm w-100 fw-bold">
                                <i class="fas fa-shopping-cart me-1"></i> Ajukan Sewa
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>
                                <i class="fas fa-ban me-1"></i> Tidak Tersedia
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-4">
                <i class="fas fa-search fa-2x text-muted mb-2"></i>
                <p class="text-muted small">Belum ada data kamar.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>