<?php
include('../../db/koneksi.php');

if (!isset($_GET['id'])) {
    echo "ID rak tidak ditemukan di URL!";
    exit;
}

$id = intval($_GET['id']);

// Ambil data rak dari database
$query = mysqli_query($conn, "SELECT * FROM rak WHERE id_rak = $id");

if (!$query) {
    echo "Query gagal: " . mysqli_error($conn);
    exit;
}

$data = mysqli_fetch_assoc($query);
if (!$data) {
    echo "Data rak tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Rak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Data Rak</h2>
        <form action="proses_edit.php" method="post">
            <input type="hidden" name="id_rak" value="<?php echo $data['id_rak']; ?>">
            <div class="mb-3">
                <label for="nama_rak" class="form-label">Nama Rak</label>
                <input type="text" name="nama_rak" class="form-control" value="<?php echo htmlspecialchars($data['nama_rak']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="<?php echo htmlspecialchars($data['lokasi']); ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>
