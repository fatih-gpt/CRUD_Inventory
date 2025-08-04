<?php
include '../../db/koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM supplier WHERE id_supplier=$id");
$supplier = mysqli_fetch_assoc($data);
if (!$supplier) {
    echo "Data tidak ditemukan!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $kontak = $_POST['kontak'];
    mysqli_query($conn, "UPDATE supplier SET nama_supplier='$nama', alamat='$alamat', kontak='$kontak' WHERE id_supplier=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Supplier</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="container mt-5">
        <h3>Edit Supplier</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" value="<?= $supplier['nama_supplier'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required><?= $supplier['alamat'] ?></textarea>
            </div>
            <div class="mb-3">
                <label>Kontak</label>
                <input type="text" name="kontak" class="form-control" value="<?= $supplier['kontak'] ?>" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>
