<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kos - KosKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; font-size: 1.25rem; }
        .hover-text-white:hover { color: #fff !important; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.1)!important; }
        body { font-size: 0.95rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-2">
  <div class="container">
    <a class="navbar-brand text-primary" href="index.php">
        <i class="fas fa-building me-2"></i>KosKita
    </a>
    
    <button class="navbar-toggler btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon" style="width: 1em; height: 1em;"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center small">
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item"><a class="nav-link active" href="index.php?controller=admin&action=dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=admin&action=createRoom">Input Kamar</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=user&action=dashboard">Cari Kamar</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?controller=user&action=myRentals">Sewa Saya</a></li>
            <?php endif; ?>

            <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                <span class="text-white-50 me-2">Halo, <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong></span>
            </li>
            <li class="nav-item mt-2 mt-lg-0">
                <a class="btn btn-danger btn-sm px-3 rounded-pill" style="font-size: 0.8rem;" href="index.php?controller=auth&action=logout">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="index.php?controller=user&action=dashboard">Beranda</a></li>
            <li class="nav-item ms-lg-2"><a class="nav-link" href="index.php?controller=auth&action=login">Masuk</a></li>
            <li class="nav-item ms-lg-2">
                <a class="btn btn-primary btn-sm px-4 rounded-pill fw-bold" style="font-size: 0.8rem;" href="index.php?controller=auth&action=register">Daftar</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>