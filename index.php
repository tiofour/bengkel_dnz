<?php
require 'config.php';

// Ambil data profil
$profile = query("SELECT * FROM profile WHERE id = 1")[0];

// Ambil data layanan
$services = query("SELECT * FROM services ORDER BY id DESC");

// Ambil data produk (limit 6)
$products = query("SELECT * FROM products ORDER BY id DESC LIMIT 6");

// Ambil data galeri (limit 8)
$gallery = query("SELECT * FROM gallery ORDER BY id DESC LIMIT 8");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $profile['name']; ?> - Profil & Layanan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="container">
            <nav>
                <div class="logo"><?= $profile['name']; ?></div>
                <ul>
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#services">Layanan</a></li>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#gallery">Galeri</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1>Selamat Datang di <?= $profile['name']; ?></h1>
            <p><?= $profile['description']; ?></p>
            <a href="#contact" class="btn">Hubungi Kami</a>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
        <div class="container">
            <h2 class="section-title">Layanan Kami</h2>
            <div class="grid-3">
                <?php foreach ($services as $service) : ?>
                <div class="card">
                    <?php if (!empty($service['image'])): ?>
                        <img src="assets/img/services/<?= htmlspecialchars($service['image']); ?>" alt="<?= htmlspecialchars($service['name']); ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($service['name']); ?></h3>
                    <p><?= htmlspecialchars($service['description']); ?></p>
                    <p class="price"><?= htmlspecialchars(formatServicePrice($service['price_range'])); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="section" style="background-color: #fff;">
        <div class="container">
            <h2 class="section-title">Produk Unggulan</h2>
            <div class="grid-3">
                <?php foreach ($products as $product) : ?>
                <div class="card">
                    <?php if($product['image']): ?>
                        <img src="assets/img/products/<?= $product['image']; ?>" alt="<?= $product['name']; ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                    <?php endif; ?>
                    <h3><?= $product['name']; ?></h3>
                    <p><?= $product['description']; ?></p>
                    <p class="price"><?= htmlspecialchars(formatRupiah($product['price'])); ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="section">
        <div class="container">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <div class="grid-3">
                <?php foreach ($gallery as $item) : ?>
                <div class="card">
                    <?php if($item['image']): ?>
                        <img src="assets/img/gallery/<?= $item['image']; ?>" alt="<?= $item['title']; ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                    <?php endif; ?>
                    <p><?= $item['title']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section" style="background-color: #333; color: #fff;">
        <div class="container">
            <h2 class="section-title" style="color: #fff;">Hubungi Kami</h2>
            <div style="text-align: center;">
                <p><strong>Alamat:</strong> <?= $profile['address']; ?></p>
                <p><strong>Telepon:</strong> <?= $profile['phone']; ?></p>
                <p><strong>Jam Operasional:</strong> <?= $profile['opening_hours']; ?></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <?= date('Y'); ?> <?= $profile['name']; ?>. All Rights Reserved.</p>
            <p><small><a href="login.php" style="color: #777;">Admin Login</a></small></p>
        </div>
    </footer>

</body>
</html>