<?php include 'views/layout/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-dark text-white sidebar collapse" style="min-height: 100vh;">
            <div class="position-sticky pt-4 px-3">
                <h5 class="text-white mb-4"><i class="fas fa-user-shield me-2"></i>Admin Panel</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link active text-white bg-primary rounded" href="index.php?controller=admin&action=dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-white-50 hover-white" href="index.php?controller=admin&action=createRoom">
                            <i class="fas fa-plus-circle me-2"></i> Tambah Kamar
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger border border-danger rounded text-center" href="index.php?controller=auth&action=logout">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard Pemilik Kos</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="index.php?controller=admin&action=createRoom" class="btn btn-sm btn-success shadow-sm">
                        <i class="fas fa-plus"></i> Tambah Kamar Baru
                    </a>
                </div>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <?php if($_GET['msg'] == 'verified'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> Pembayaran diterima! Status kamar otomatis berubah menjadi <strong>Terisi</strong>.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif($_GET['msg'] == 'rejected'): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-2"></i> Pengajuan sewa ditolak. Kamar tetap tersedia.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php elseif($_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-secondary alert-dismissible fade show" role="alert">
                        Data berhasil dihapus.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php 
                $totalKamar = count($rooms);
                $kamarTersedia = count(array_filter($rooms, function($r) { return $r['status'] == 'tersedia'; }));
                $kamarTerisi = count(array_filter($rooms, function($r) { return $r['status'] == 'terisi'; }));
            ?>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Total Kamar</h5>
                            <p class="card-text display-6 fw-bold"><?php echo $totalKamar; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success mb-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Tersedia</h5>
                            <p class="card-text display-6 fw-bold"><?php echo $kamarTersedia; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-danger mb-3 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title">Terisi</h5>
                            <p class="card-text display-6 fw-bold"><?php echo $kamarTerisi; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-5">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-bed me-2"></i>Daftar Kamar</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Kamar</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(count($rooms) > 0): ?>
                                    <?php $no = 1; foreach ($rooms as $room): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo $room['nomor_kamar']; ?></strong><br>
                                            <small class="text-muted"><?php echo $room['tipe']; ?></small>
                                        </td>
                                        <td>Rp <?php echo number_format($room['harga_bulanan'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if($room['status'] == 'tersedia'): ?>
                                                <span class="badge bg-success">Available</span>
                                            <?php elseif($room['status'] == 'terisi'): ?>
                                                <span class="badge bg-danger">Occupied</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Maint.</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="index.php?controller=admin&action=editRoom&id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                            <a href="index.php?controller=admin&action=deleteRoom&id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?');"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center">Belum ada data kamar.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-5">
                <div class="card-header bg-white py-3 border-start border-warning border-5">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-file-invoice-dollar me-2"></i>Permintaan Sewa Masuk</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Penyewa</th>
                                    <th>Info Kamar</th>
                                    <th>Bukti Bayar</th>
                                    <th>Status Saat Ini</th>
                                    <th>Aksi Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($transactions) && count($transactions) > 0): ?>
                                    <?php foreach($transactions as $trx): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y', strtotime($trx['tgl_transaksi'])); ?></td>
                                        <td>
                                            <span class="fw-bold"><?php echo $trx['nama_lengkap']; ?></span>
                                        </td>
                                        <td>
                                            Kamar <strong><?php echo $trx['nomor_kamar']; ?></strong><br>
                                            <small><?php echo $trx['durasi_bulan']; ?> Bulan</small>
                                        </td>
                                        <td>
                                            <a href="public/assets/<?php echo $trx['bukti_bayar']; ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-image"></i> Cek Foto
                                            </a>
                                        </td>
                                        <td>
                                            <?php if($trx['status'] == 'menunggu_verifikasi'): ?>
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            <?php elseif($trx['status'] == 'lunas'): ?>
                                                <span class="badge bg-success">Lunas</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Ditolak</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($trx['status'] == 'menunggu_verifikasi'): ?>
                                                <div class="btn-group" role="group">
                                                    <a href="index.php?controller=admin&action=verifyPayment&id=<?php echo $trx['id']; ?>" 
                                                       class="btn btn-sm btn-success"
                                                       onclick="return confirm('Yakin terima pembayaran? Status kamar akan berubah jadi TERISI.')">
                                                        <i class="fas fa-check"></i> Terima
                                                    </a>
                                                    <a href="index.php?controller=admin&action=rejectPayment&id=<?php echo $trx['id']; ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Yakin tolak pengajuan ini?')">
                                                        <i class="fas fa-times"></i> Tolak
                                                    </a>
                                                </div>
                                            <?php else: ?>
                                                <i class="fas fa-check-double text-success"></i> Selesai
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pengajuan sewa baru.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>