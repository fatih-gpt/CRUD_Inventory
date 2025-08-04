<?php
include('../../db/koneksi.php');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Rak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Inventory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../barang/index.php">Barang</a></li>
                    <li class="nav-item"><a class="nav-link" href="../supplier/index.php">Supplier</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Rak</a></li>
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

    <!-- CONTENT -->
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Rak</h2>
            <a href="tambah.php" class="btn btn-primary">Tambah Rak</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Rak</th>
                    <th>Lokasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($conn, "SELECT * FROM rak");
                while ($data = mysqli_fetch_array($query)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($data['nama_rak']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['lokasi']) . "</td>";
                    echo "<td>
                            <a href='edit.php?id=" . $data['id_rak'] . "' class='btn btn-sm btn-warning'>Edit</a>
                            <a href='hapus.php?id=" . $data['id_rak'] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">Hapus</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
