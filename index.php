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

    <!-- Header --><header>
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

    <!-- Hero Section --><section id="home" class="hero">
        <div class="container">
            <h1>Selamat Datang di <?= $profile['name']; ?></h1>
            <p><?= $profile['description']; ?></p>
            <a href="#contact" class="btn">Hubungi Kami</a>
        </div>
    </section>

    <!-- Services Section --><section id="services" class="section">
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

    <!-- Products Section --><section id="products" class="section" style="background-color: #fff;">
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

    <!-- Gallery Section (Diperbarui untuk mendukung Modal) --><section id="gallery" class="section">
        <div class="container">
            <h2 class="section-title">Galeri Kegiatan</h2>
            <div class="grid-3">
                <?php foreach ($gallery as $item) : ?>
                <div class="card">
                    <?php if($item['image']): 
                        $img_src = "assets/img/gallery/" . $item['image'];
                    ?>
                        <!-- Tambahkan event onclick untuk membuka modal --><img 
                            src="<?= $img_src; ?>" 
                            alt="<?= $item['title']; ?>"
                            style="cursor: pointer;"
                            onclick="openModal('<?= $img_src; ?>', '<?= htmlspecialchars($item['title']); ?>')"
                        >
                    <?php else: 
                        $img_src_placeholder = "https://via.placeholder.com/300x200?text=No+Image";
                    ?>
                        <img 
                            src="<?= $img_src_placeholder; ?>" 
                            alt="No Image"
                            style="cursor: pointer;"
                            onclick="openModal('<?= $img_src_placeholder; ?>', 'No Image')"
                        >
                    <?php endif; ?>
                    <p><?= $item['title']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section --><section id="contact" class="section" style="background-color: #333; color: #fff;">
        <div class="container">
            <h2 class="section-title" style="color: #fff;">Hubungi Kami</h2>
            <div style="text-align: center;">
                <p><strong>Alamat:</strong> <?= $profile['address']; ?></p>
                <p><strong>Telepon:</strong> <?= $profile['phone']; ?></p>
                <p><strong>Jam Operasional:</strong> <?= $profile['opening_hours']; ?></p>
            </div>
        </div>
    </section>

    <!-- Footer --><footer>
        <div class="container">
            <p>&copy; <?= date('Y'); ?> <?= $profile['name']; ?>. All Rights Reserved.</p>
            <p><small><a href="login.php" style="color: #777;">Admin Login</a></small></p>
        </div>
    </footer>

    <!-- Modal/Lightbox Structure (Ditambahkan) --><div id="imageModal" class="modal" onclick="closeModal(event)">
        <span class="close-btn">&times;</span>
        <img class="modal-content" id="modalImage">
        <div id="caption" class="caption"></div>
    </div>

    <!-- Gaya CSS untuk Modal (Diperbarui) --><style>
        /* CSS untuk Modal */
        .modal {
            display: none; /* Sembunyikan secara default */
            position: fixed; /* Tetap di tempat */
            z-index: 9999; /* Lapisan di atas segalanya */
            padding-top: 60px; 
            left: 0;
            top: 0;
            width: 100%; /* Lebar penuh */
            height: 100%; /* Tinggi penuh */
            overflow: auto; /* Aktifkan scroll jika diperlukan */
            background-color: rgba(0, 0, 0, 0.9); /* Latar belakang hitam dengan opasitas */
        }

        /* Konten Modal (Gambar) - Disesuaikan */
        .modal-content {
            margin: auto;
            display: block;
            width: 90%;
            max-width: 900px;
            max-height: 85vh; /* Sesuaikan agar pas di layar */
            object-fit: contain; /* Pastikan gambar muat dengan baik tanpa terpotong */
            /* Hapus border-radius dan box-shadow */
            /* border-radius: 8px; */
            /* box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3); */
            transition: transform 0.3s ease;
        }

        /* Tombol Tutup */
        .close-btn {
            position: absolute;
            top: 15px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            transition: 0.3s;
            cursor: pointer;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: #bbb;
            text-decoration: none;
            cursor: pointer;
        }

        /* Keterangan/Caption */
        .caption {
            margin: 15px auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: #ccc;
            padding: 10px 0;
            font-size: 1.2rem;
        }
    </style>

    <!-- Skrip JavaScript untuk Modal (Ditambahkan) --><script>
        function openModal(imgSrc, captionText) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            const caption = document.getElementById('caption');
            
            modal.style.display = "block";
            modalImg.src = imgSrc;
            caption.innerHTML = captionText;

            // Stop click propagation on the image itself to prevent closing when clicking the image
            modalImg.onclick = function(e) {
                e.stopPropagation();
            };
        }

        function closeModal(event) {
             // Close only if the event target is the modal backdrop or the close button
            if (!event || event.target.id === 'imageModal' || event.target.classList.contains('close-btn')) {
                document.getElementById('imageModal').style.display = "none";
            }
        }

        // Tutup modal saat tombol ESC ditekan
        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('imageModal');
            if (e.key === "Escape" && modal.style.display === "block") {
                modal.style.display = "none";
            }
        });
    </script>

</body>
</html>