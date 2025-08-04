<?php
session_start();
include '../db/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM petugas WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result);

    if ($data) {
        $_SESSION['petugas'] = $data['username'];
        header("Location: ../petugas/dashboard.php");
    } else {
        echo "<script>alert('Username atau Password salah'); window.location='login_petugas.php';</script>";
    }
}
?>

<!-- HTML Login Petugas -->
<!DOCTYPE html>
<html>
<head>
    <title>Login Petugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <img src="../assets/img/logo.png" alt="Logo Inventory" width="100" class="mb-4 mx-auto d-block">

        <h3 class="text-center">Login Petugas</h3>
        <form method="post" class="card p-4 col-md-6 mx-auto shadow">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success w-100">Login</button>
        </form>
    </div>
</body>
</html>
