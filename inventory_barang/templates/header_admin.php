<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Inventory</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Barang</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Rak</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Supplier</a></li>
            </ul>
            <a class="btn btn-outline-light" href="../auth/logout.php">Logout</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
