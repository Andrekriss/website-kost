<?php include 'views/layout/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-file-signature me-2"></i>Formulir Pengajuan Sewa</h4>
                </div>
                <div class="card-body">
                    
                    <div class="alert alert-info">
                        <strong>Anda akan menyewa:</strong><br>
                        Kamar Nomor: <b><?php echo $room['nomor_kamar']; ?></b> (<?php echo $room['tipe']; ?>)<br>
                        Harga: Rp <?php echo number_format($room['harga_bulanan'], 0, ',', '.'); ?> / bulan
                    </div>

                    <form action="index.php?controller=user&action=processSewa" method="POST" enctype="multipart/form-data">
                        
                        <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                        <input type="hidden" name="harga_bulanan" id="harga_per_bulan" value="<?php echo $room['harga_bulanan']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai Ngekos</label>
                            <input type="date" name="tgl_mulai" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Durasi Sewa (Bulan)</label>
                            <select name="durasi" id="durasi" class="form-select" onchange="hitungTotal()">
                                <option value="1">1 Bulan</option>
                                <option value="3">3 Bulan</option>
                                <option value="6">6 Bulan</option>
                                <option value="12">1 Tahun</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Total Pembayaran</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="total_tampil" class="form-control fw-bold bg-light" readonly value="<?php echo number_format($room['harga_bulanan'], 0, ',', '.'); ?>">
                            </div>
                            <small class="text-muted">Silakan transfer ke BCA: 123-456-789 a.n Pemilik Kos</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Upload Bukti Transfer</label>
                            <input type="file" name="bukti_bayar" class="form-control" accept="image/*" required>
                            <div class="form-text">Format: JPG/PNG. Pastikan foto terlihat jelas.</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success fw-bold">Kirim Pengajuan</button>
                            <a href="index.php?controller=user&action=dashboard" class="btn btn-link text-decoration-none mt-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function hitungTotal() {
    let harga = document.getElementById('harga_per_bulan').value;
    let durasi = document.getElementById('durasi').value;
    let total = harga * durasi;
    
    let reverse = total.toString().split('').reverse().join(''),
        ribuan = reverse.match(/\d{1,3}/g);
    ribuan = ribuan.join('.').split('').reverse().join('');
    
    document.getElementById('total_tampil').value = ribuan;
}
</script>

<?php include 'views/layout/footer.php'; ?>