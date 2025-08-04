<?php
session_start();
require_once "../../db/koneksi.php";

// Ambil data barang dan lokasi dari rak
$query_barang = "SELECT barang.id_barang, barang.nama_barang, rak.lokasi 
                 FROM barang 
                 JOIN rak ON barang.id_rak = rak.id_rak";
$result_barang = mysqli_query($conn, $query_barang);

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];

    $query_insert = "INSERT INTO pengajuan (id_barang, jumlah, status) 
                     VALUES ('$id_barang', '$jumlah', 'menunggu')";
    
    if (mysqli_query($conn, $query_insert)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pengajuan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3 class="mb-4">Tambah Pengajuan Barang</h3>

  <form method="POST">
    <div class="mb-3">
      <label for="id_barang" class="form-label">Nama Barang (Lokasi)</label>
      <select class="form-select" id="id_barang" name="id_barang" required>
        <option value="" disabled selected>-- Pilih Barang --</option>
        <?php while ($row = mysqli_fetch_assoc($result_barang)) : ?>
          <option value="<?= $row['id_barang'] ?>">
            <?= $row['nama_barang'] ?> (<?= $row['lokasi'] ?>)
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="jumlah" class="form-label">Jumlah</label>
      <input type="number" class="form-control" id="jumlah" name="jumlah" required min="1">
    </div>

    <button type="submit" class="btn btn-primary">Simpan Pengajuan</button>
    <a href="index.php" class="btn btn-secondary">← Kembali</a>
  </form>
</div>

</body>
</html>
