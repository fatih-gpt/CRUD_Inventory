<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Inventory</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="barang/index.php">Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="rak/index.php">Rak</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="supplier/index.php">Supplier</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pengajuan/index.php">Pengajuan</a>
        </li>
        <li class="nav-item">
          <a 
      class="nav-link text-white btn btn-danger px-3" 
      href="../auth/logout.php" 
      onclick="return confirm('Apakah Anda yakin ingin keluar?');"
    >
      Logout
    </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container">
  <h2 class="mb-4">Selamat Datang di Dashboard Admin</h2>

  <div class="row">
    <!-- Kartu Manajemen Barang -->
    <div class="col-md-3">
      <div class="card border-primary mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Manajemen Barang</div>
        <div class="card-body">
          <p class="card-text">Kelola data barang, tambah, ubah, dan hapus barang.</p>
          <a href="barang/index.php" class="btn btn-primary btn-sm">Kelola Barang</a>
        </div>
      </div>
    </div>

    <!-- Kartu Manajemen Rak -->
    <div class="col-md-3">
      <div class="card border-success mb-4 shadow-sm">
        <div class="card-header bg-success text-white">Manajemen Rak</div>
        <div class="card-body">
          <p class="card-text">Atur rak tempat penyimpanan barang.</p>
          <a href="rak/index.php" class="btn btn-success btn-sm">Kelola Rak</a>
        </div>
      </div>
    </div>

    <!-- Kartu Manajemen Supplier -->
    <div class="col-md-3">
      <div class="card border-warning mb-4 shadow-sm">
        <div class="card-header bg-warning text-dark">Manajemen Supplier</div>
        <div class="card-body">
          <p class="card-text">Kelola data supplier barang.</p>
          <a href="supplier/index.php" class="btn btn-warning text-white btn-sm">Kelola Supplier</a>
        </div>
      </div>
    </div>

    <!-- Kartu Pengajuan Stok Barang -->
    <div class="col-md-3">
      <div class="card border-info mb-4 shadow-sm">
        <div class="card-header bg-info text-white">Pengajuan Stok Barang</div>
        <div class="card-body">
          <p class="card-text">Kelola permintaan stok barang oleh petugas.</p>
          <a href="pengajuan/index.php" class="btn btn-info btn-sm text-white">Kelola Pengajuan</a>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
