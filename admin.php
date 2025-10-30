<?php
session_start();
include "connect.php";
// Hanya admin yang boleh akses
if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="navbar">
    <div class="nav-title">ADMIN PANEL</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<h2>Selamat datang, Admin!</h2>
<p style="text-align:center;">Halaman ini hanya bisa diakses oleh admin.<br>Silakan tambahkan fitur admin sesuai kebutuhan Anda.</p>
</body>
</html>
