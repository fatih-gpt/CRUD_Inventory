<?php
include_once("../../db/koneksi.php");

if (isset($_POST['simpan'])) {
  $nama_rak = $_POST['nama_rak'];
  $lokasi = $_POST['lokasi'];

  $query = mysqli_query($conn, "INSERT INTO rak (nama_rak, lokasi) VALUES ('$nama_rak', '$lokasi')");

  if ($query) {
    header("Location: index.php");
  } else {
    echo "Gagal menambahkan data rak!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Rak</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Tambah Rak</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nama Rak</label>
      <input type="text" name="nama_rak" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Lokasi</label>
      <input type="text" name="lokasi" class="form-control" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
  </form>
</div>
</body>
</html>
