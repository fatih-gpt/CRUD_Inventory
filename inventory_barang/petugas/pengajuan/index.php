<?php
session_start();
require_once "../../db/koneksi.php";


// Ambil data pengajuan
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
  <title>Data Pengajuan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3 class="mb-4 text-center">Daftar Pengajuan Barang</h3>

 <div class="mb-3">
  <a href="tambah.php" class="btn btn-success">+ Tambah Pengajuan</a>
  <a href="../dashboard.php" class="btn btn-secondary ms-2">← Kembali ke Dashboard</a>
</div>

  <table class="table table-bordered">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Barang</th>
      <th>Jumlah</th>
      <th>Lokasi</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= $row['nama_barang'] ?></td>
      <td><?= $row['jumlah'] ?></td>
      <td><?= $row['lokasi'] ?></td>
      <td><?= $row['status'] ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</div>
 </body>
</html>
