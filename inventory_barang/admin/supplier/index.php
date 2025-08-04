<?php
include '../../db/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Supplier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Inventory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../barang/index.php">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="../rak/index.php">Rak</a></li>
                    <li class="nav-item"><a class="nav-link active" href="index.php">Supplier</a></li>
                    <li class="nav-item"><a class="nav-link" href="../pengajuan/index.php">Pengajuan</a></li>
                    <li class="nav-item"> <a 
      class="nav-link text-white btn btn-danger px-3" 
      href="../../auth/logout.php" 
      onclick="return confirm('Apakah Anda yakin ingin keluar?');"
    >
      Logout
    </a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3 class="mb-4">Data Supplier</h3>
        <a href="tambah.php" class="btn btn-success mb-3">Tambah Supplier</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Supplier</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM supplier";
                $result = mysqli_query($conn, $sql);
                while ($data = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$data['id_supplier']}</td>
                        <td>{$data['nama_supplier']}</td>
                        <td>{$data['alamat']}</td>
                        <td>{$data['kontak']}</td>
                        <td>
                            <a href='edit.php?id_supplier={$data['id_supplier']}' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='hapus.php?id_supplier={$data['id_supplier']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin hapus data ini?')\">Hapus</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
