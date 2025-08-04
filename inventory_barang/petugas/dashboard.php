<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Petugas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .card-hover:hover {
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      transform: scale(1.02);
      transition: all 0.3s ease;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Dashboard Petugas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPetugas">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarPetugas">
      <ul class="navbar-nav mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="pengajuan/index.php">Pengajuan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white ms-2" href="../auth/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold">Selamat Datang, Petugas!</h2>
    <p class="text-muted">Kelola pengajuan stok barang dengan mudah dan efisien.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-primary card-hover">
        <div class="card-body text-center">
          <h5 class="card-title">Pengajuan Stok Barang</h5>
          <p class="card-text">Ajukan permintaan barang yang dibutuhkan agar persediaan tetap terjaga.</p>
          <a href="pengajuan/index.php" class="btn btn-primary">Kelola Pengajuan</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
  <small>&copy; <?= date('Y'); ?> Aplikasi Inventory Barang. All rights reserved.</small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
