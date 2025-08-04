<?php
include '../../db/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// Hapus data barang
$hapus = mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id");

if ($hapus) {
    echo "<script>alert('Data berhasil dihapus'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='index.php';</script>";
}
?>
