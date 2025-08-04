<?php
include('../../db/koneksi.php');

if (!isset($_GET['id'])) {
    echo "ID rak tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query($conn, "DELETE FROM rak WHERE id_rak = $id");

if ($query) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data rak: " . mysqli_error($conn);
}
?>
