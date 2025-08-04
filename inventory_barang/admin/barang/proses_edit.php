<?php
include '../../db/koneksi.php';

$id_barang   = intval($_POST['id_barang']);
$nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
$stok        = intval($_POST['stok']);
$id_supplier = intval($_POST['id_supplier']);
$id_rak      = intval($_POST['id_rak']);

$query = "UPDATE barang SET 
    nama_barang = '$nama_barang',
    stok = $stok,
    id_supplier = $id_supplier,
    id_rak = $id_rak
    WHERE id_barang = $id_barang";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?pesan=update-berhasil");
    exit;
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
