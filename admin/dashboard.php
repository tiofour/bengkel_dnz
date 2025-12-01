<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Bengkel DNZ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="<?= $page == 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="profile.php">Profil Bengkel</a></li>
            <li><a href="products.php">Produk</a></li>
            <li><a href="services.php">Layanan</a></li>
            <li><a href="gallery.php">Galeri</a></li>
            <li><a href="../logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h2>Dashboard</h2>
            <a href="../index.php" target="_blank" class="btn btn-sm btn-primary">Lihat Website</a>
        </div>

        <div class="grid-3">
            <div class="card">
                <h3>Produk</h3>
                <p style="font-size: 2rem; font-weight: bold;">
                    <?= count(query("SELECT * FROM products")); ?>
                </p>
                <a href="products.php">Kelola Produk &rarr;</a>
            </div>
            <div class="card">
                <h3>Layanan</h3>
                <p style="font-size: 2rem; font-weight: bold;">
                    <?= count(query("SELECT * FROM services")); ?>
                </p>
                <a href="services.php">Kelola Layanan &rarr;</a>
            </div>
            <div class="card">
                <h3>Galeri</h3>
                <p style="font-size: 2rem; font-weight: bold;">
                    <?= count(query("SELECT * FROM gallery")); ?>
                </p>
                <a href="gallery.php">Kelola Galeri &rarr;</a>
            </div>
        </div>

        <div style="margin-top: 40px;">
            <h3>Selamat Datang, Admin!</h3>
            <p>Gunakan menu di sebelah kiri untuk mengelola konten website Bengkel DNZ.</p>
        </div>
    </div>
</div>

</body>
</html>