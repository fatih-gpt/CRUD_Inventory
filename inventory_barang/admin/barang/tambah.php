<?php
include '../../db/koneksi.php';

// Ambil data supplier
$suppliers = mysqli_query($conn, "SELECT * FROM supplier");

// Ambil data rak
$raks = mysqli_query($conn, "SELECT * FROM rak");

// Proses simpan data jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $id_supplier = $_POST['id_supplier'];
    $id_rak = $_POST['id_rak'];

    $query = "INSERT INTO barang (nama_barang, stok, id_supplier, id_rak) 
              VALUES ('$nama_barang', '$stok', '$id_supplier', '$id_rak')";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=sukses");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menyimpan data barang: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4">Tambah Data Barang</h3>
    <form method="POST" action="">
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="0" required>
        </div>

        <div class="mb-3">
            <label>Supplier</label>
            <select name="id_supplier" class="form-select" required>
                <option value="">-- Pilih Supplier --</option>
                <?php while ($sup = mysqli_fetch_assoc($suppliers)) : ?>
                    <option value="<?= $sup['id_supplier'] ?>"><?= $sup['nama_supplier'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Rak</label>
            <select name="id_rak" class="form-select" required>
                <option value="">-- Pilih Rak --</option>
                <?php while ($rk = mysqli_fetch_assoc($raks)) : ?>
                    <option value="<?= $rk['id_rak'] ?>"><?= $rk['lokasi'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
