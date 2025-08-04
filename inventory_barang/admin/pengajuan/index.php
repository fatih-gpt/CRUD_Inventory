<?php
session_start();
require_once "../../db/koneksi.php";

$query = "SELECT 
            pengajuan.id, 
            barang.nama_barang, 
            pengajuan.jumlah, 
            rak.lokasi, 
            pengajuan.status 
          FROM pengajuan 
          JOIN barang ON pengajuan.id_barang = barang.id_barang 
          JOIN rak ON barang.id_rak = rak.id_rak";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pengajuan Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h3 class="text-center mb-4">Manajemen Pengajuan Barang</h3>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Lokasi</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_barang'] ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td><?= $row['lokasi'] ?></td>
        <td><?= $row['status'] ?></td>
        <td>
          <?php if($row['status'] == 'menunggu'): ?>
            <a href="setujui.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Setujui</a>
            <a href="tolak.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Tolak</a>
          <?php else: ?>
            <span class="text-muted">Selesai</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

  <a href="../dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>
</div>
</body>
</html>
