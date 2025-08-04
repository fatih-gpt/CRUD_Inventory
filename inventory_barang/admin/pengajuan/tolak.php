<?php
session_start();
require_once "../../db/koneksi.php";

// Pastikan ID pengajuan tersedia
if (!isset($_GET['id'])) {
    die("ID pengajuan tidak ditemukan.");
}

$id = $_GET['id'];

// Ambil data pengajuan berdasarkan ID
$query = "SELECT * FROM pengajuan WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pengajuan tidak ditemukan.");
}

// Perbarui status pengajuan menjadi 'ditolak'
$update = "UPDATE pengajuan SET status = 'ditolak' WHERE id = $id";
$result_update = mysqli_query($conn, $update);

if (!$result_update) {
    die("Gagal menolak pengajuan: " . mysqli_error($conn));
}

// Redirect kembali ke halaman pengajuan
header("Location: index.php");
exit;
?>
