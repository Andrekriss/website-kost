<?php include 'views/layout/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Data Kamar</h5>
                </div>
                <div class="card-body">
                    
                    <form action="index.php?controller=admin&action=updateRoom" method="POST" enctype="multipart/form-data">
                        
                        <input type="hidden" name="id" value="<?php echo $room['id']; ?>">
                        <input type="hidden" name="gambar_lama" value="<?php echo $room['gambar']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Kamar</label>
                            <input type="text" name="nomor_kamar" class="form-control" value="<?php echo $room['nomor_kamar']; ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Tipe Kamar</label>
                                <select name="tipe" class="form-select">
                                    <option value="Standard" <?php echo ($room['tipe'] == 'Standard') ? 'selected' : ''; ?>>Standard</option>
                                    <option value="VIP" <?php echo ($room['tipe'] == 'VIP') ? 'selected' : ''; ?>>VIP</option>
                                    <option value="Executive" <?php echo ($room['tipe'] == 'Executive') ? 'selected' : ''; ?>>Executive</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="<?php echo $room['harga_bulanan']; ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="tersedia" <?php echo ($room['status'] == 'tersedia') ? 'selected' : ''; ?>>Tersedia</option>
                                    <option value="terisi" <?php echo ($room['status'] == 'terisi') ? 'selected' : ''; ?>>Terisi</option>
                                    <option value="maintenance" <?php echo ($room['status'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="4"><?php echo $room['deskripsi']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Saat Ini</label><br>
                            <img src="public/assets/<?php echo $room['gambar']; ?>" alt="Foto Kamar" class="img-thumbnail mb-2" style="width: 150px;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Ganti Foto (Opsional)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengganti foto.</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button>
                            <a href="index.php?controller=admin&action=dashboard" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>