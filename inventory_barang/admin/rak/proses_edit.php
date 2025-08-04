<?php
include('../../db/koneksi.php');

$id     = intval($_POST['id_rak']);
$nama   = mysqli_real_escape_string($conn, $_POST['nama_rak']);
$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

$query = mysqli_query($conn, "UPDATE rak SET nama_rak = '$nama' WHERE id_rak = $id");

if ($query) {
    header("Location: index.php");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>
