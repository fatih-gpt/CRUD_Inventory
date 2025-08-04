<?php
session_start();
require_once "../../db/koneksi.php";

// Pastikan parameter ID ada
if (!isset($_GET['id'])) {
    die("ID pengajuan tidak ditemukan.");
}

$id = intval($_GET['id']); // pastikan aman dari SQL injection

// Ambil data pengajuan berdasarkan ID
$query = "SELECT * FROM pengajuan WHERE id = $id";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query pengajuan error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($result);
if (!$data) {
    die("Data pengajuan tidak ditemukan.");
}

$id_barang = $data['id_barang'];
$jumlah = intval($data['jumlah']); // pastikan integer

// Ambil data barang
$query_barang = "SELECT * FROM barang WHERE id_barang = $id_barang";
$result_barang = mysqli_query($conn, $query_barang);

if (!$result_barang) {
    die("Query barang error: " . mysqli_error($conn));
}

$data_barang = mysqli_fetch_assoc($result_barang);
if (!$data_barang) {
    die("Data barang tidak ditemukan.");
}

$stok_sekarang = intval($data_barang['stok']);
$stok_baru = $stok_sekarang - $jumlah;

// Cek apakah stok cukup
if ($stok_baru < 0) {
    die("Stok barang tidak mencukupi.");
}

// Update stok barang
$update_barang = "UPDATE barang SET stok = $stok_baru WHERE id_barang = $id_barang";
if (!mysqli_query($conn, $update_barang)) {
    die("Gagal update stok barang: " . mysqli_error($conn));
}

// Update status pengajuan
$update_pengajuan = "UPDATE pengajuan SET status = 'disetujui' WHERE id = $id";
if (!mysqli_query($conn, $update_pengajuan)) {
    die("Gagal update status pengajuan: " . mysqli_error($conn));
}

// Redirect ke halaman pengajuan
header("Location: index.php");
exit;
?>
