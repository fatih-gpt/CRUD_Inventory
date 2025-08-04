<?php
include '../../db/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="../dashboard.php">Inventory</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" href="../dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../rak/index.php">Rak</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../supplier/index.php">Supplier</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php">Barang</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="../pengajuan/index.php">Pengajuan</a>
        </li>
          <!-- Tombol Logout --> <a 
      class="nav-link text-white btn btn-danger px-3" 
      href="../../auth/logout.php" 
      onclick="return confirm('Apakah Anda yakin ingin keluar?');"
    >
      Logout
    </a>
      
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Barang</h2>
    <a href="tambah.php" class="btn btn-primary">Tambah Barang</a>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Supplier</th>
        <th>Rak</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $query = mysqli_query($conn, "SELECT b.*, s.nama_supplier, r.lokasi FROM barang b 
                                      LEFT JOIN supplier s ON b.id_supplier = s.id_supplier 
                                      LEFT JOIN rak r ON b.id_rak = r.id_rak");

      while ($row = mysqli_fetch_array($query)) {
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_barang']) ?></td>
          <td><?= $row['stok'] ?></td>
          <td><?= htmlspecialchars($row['nama_supplier'] ?? '-') ?></td>
          <td><?= htmlspecialchars($row['lokasi'] ?? '-') ?></td>
          <td>
            <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['id_barang'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
