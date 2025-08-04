<?php
include '../../db/koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data barang berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang = $id");
$barang = mysqli_fetch_assoc($query);

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $id_supplier = $_POST['id_supplier'];
    $id_rak = $_POST['id_rak'];

    $update = mysqli_query($conn, "UPDATE barang SET 
        nama_barang = '$nama_barang',
        stok = '$stok',
        id_supplier = '$id_supplier',
        id_rak = '$id_rak'
        WHERE id_barang = $id");

    if ($update) {
        echo "<script>alert('Data berhasil diupdate'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal update data.</div>";
    }
}

// Ambil data supplier dan rak untuk dropdown
$suppliers = mysqli_query($conn, "SELECT * FROM supplier");
$raks = mysqli_query($conn, "SELECT * FROM rak");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h3>Edit Barang</h3>
    <form method="post">
        <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" required value="<?= $barang['nama_barang'] ?>">
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" required value="<?= $barang['stok'] ?>">
        </div>
        <div class="mb-3">
            <label for="id_supplier" class="form-label">Supplier</label>
            <select name="id_supplier" id="id_supplier" class="form-select" required>
                <option value="">-- Pilih Supplier --</option>
                <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
                    <option value="<?= $s['id_supplier'] ?>" <?= $s['id_supplier'] == $barang['id_supplier'] ? 'selected' : '' ?>>
                        <?= $s['nama_supplier'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="id_rak" class="form-label">Rak</label>
            <select name="id_rak" id="id_rak" class="form-select" required>
                <option value="">-- Pilih Rak --</option>
                <?php while ($r = mysqli_fetch_assoc($raks)): ?>
                    <option value="<?= $r['id_rak'] ?>" <?= $r['id_rak'] == $barang['id_rak'] ? 'selected' : '' ?>>
                        <?= $r['lokasi'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
