<?php
session_start();
include '../db/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_array($query);

if ($data) {
    $_SESSION['petugas'] = $data['username'];
    header("Location: ../petugas/dashboard.php");
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login_petugas.php");
}
?>
