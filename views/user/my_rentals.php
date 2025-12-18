<?php include 'views/layout/header.php'; ?>

<div class="container mt-5 mb-5" style="min-height: 70vh;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?controller=user&action=dashboard">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riwayat Sewa Saya</li>
        </ol>
    </nav>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success_sewa'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Pengajuan sewa berhasil dikirim! Silakan tunggu verifikasi admin.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-start border-primary border-5">
            <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-history me-2"></i>Daftar Kamar Saya</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Info Kamar</th>
                            <th>Tanggal Mulai</th>
                            <th>Durasi</th>
                            <th>Total Bayar</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($rentals) && count($rentals) > 0): ?>
                            <?php foreach($rentals as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="public/assets/<?php echo $row['gambar']; ?>" 
                                             class="rounded shadow-sm me-3" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                        <div>
                                            <span class="fw-bold text-dark d-block">Kamar <?php echo $row['nomor_kamar']; ?></span>
                                            <small class="text-muted"><?php echo $row['tipe']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['tanggal_mulai'])); ?></td>
                                <td><?php echo $row['durasi_bulan']; ?> Bulan</td>
                                <td class="fw-bold text-primary">Rp <?php echo number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if($row['status'] == 'menunggu_verifikasi'): ?>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu Verifikasi</span>
                                    <?php elseif($row['status'] == 'lunas'): ?>
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Aktif / Lunas</span>
                                    <?php elseif($row['status'] == 'ditolak'): ?>
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'lunas'): ?>
                                        <button class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-file-invoice"></i> Cetak Invoice
                                        </button>
                                    <?php else: ?>
                                        <a href="public/assets/<?php echo $row['bukti_bayar']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-image"></i> Cek Bukti
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" width="80" class="mb-3 opacity-50">
                                    <h5 class="text-muted">Anda belum menyewa kamar apapun.</h5>
                                    <a href="index.php?controller=user&action=dashboard" class="btn btn-primary mt-2">Cari Kamar Sekarang</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>