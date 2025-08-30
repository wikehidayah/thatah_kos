<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Manajemen Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <h1>🏠 Dashboard Manajemen Kos</h1>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- Tulisan Selamat Datang -->
<div class="welcome-text">
    <h2>🎉 Selamat Datang, Admin! 🎉</h2>
    <p>Silakan pilih menu di bawah untuk mengelola data kos dan penghuni kos 💖</p>
</div>

<!-- Menu -->
<div class="menu-container">
    <a class="menu-card" href="data_kos.php">🏘 Data Kos</a>
    <a class="menu-card" href="penghuni_kos.php">👨‍👩‍👧‍👦 Penghuni Kos</a>
</div>
</body>
</html>
