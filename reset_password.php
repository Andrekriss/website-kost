<?php
require_once 'config/database.php';

$message = "";
$alertType = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $email = $_POST['email'];
    $new_pass = $_POST['new_password'];

    $checkQuery = "SELECT id FROM users WHERE email = :email";
    $stmtCheck = $db->prepare($checkQuery);
    $stmtCheck->bindParam(':email', $email);
    $stmtCheck->execute();

    if ($stmtCheck->rowCount() > 0) {
        
        $password_hash = password_hash($new_pass, PASSWORD_BCRYPT);

        $updateQuery = "UPDATE users SET password = :pass WHERE email = :email";
        $stmtUpdate = $db->prepare($updateQuery);
        $stmtUpdate->bindParam(':pass', $password_hash);
        $stmtUpdate->bindParam(':email', $email);

        if ($stmtUpdate->execute()) {
            $message = "Password untuk <strong>$email</strong> berhasil direset!";
            $alertType = "success";
        } else {
            $message = "Gagal mengupdate database.";
            $alertType = "danger";
        }
    } else {
        $message = "Email <strong>$email</strong> tidak ditemukan di database.";
        $alertType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tool Reset Password Manual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4" style="width: 100%; max-width: 450px;">
        <h3 class="text-center mb-4 text-primary">🔧 Reset Password Tool</h3>
        
        <?php if($message != ""): ?>
            <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Masukkan Email Target</label>
                <input type="email" name="email" class="form-control" placeholder="admin@kost.com atau user@email.com" required>
                <div class="form-text">Pastikan email ini sudah terdaftar di database.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Password Baru</label>
                <input type="text" name="new_password" class="form-control" placeholder="Masukkan password baru..." required>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold mb-3">Ubah Password</button>
            
            <div class="text-center">
                <a href="index.php?controller=auth&action=login" class="text-decoration-none">← Kembali ke Halaman Login</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>