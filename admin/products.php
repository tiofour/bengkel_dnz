<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'products';
$products = query("SELECT * FROM products ORDER BY id DESC");

// Fungsi Upload Gambar
function uploadImage() {
    $namaFile = $_FILES['image']['name'];
    $ukuranFile = $_FILES['image']['size'];
    $error = $_FILES['image']['error'];
    $tmpName = $_FILES['image']['tmp_name'];

    if ($error === 4) {
        return null; // Tidak ada gambar
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Generate nama baru
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    // Pastikan folder ada
    if (!file_exists('../assets/img/products')) {
        mkdir('../assets/img/products', 0777, true);
    }

    move_uploaded_file($tmpName, '../assets/img/products/' . $namaFileBaru);
    return $namaFileBaru;
}

// Tambah Produk
if (isset($_POST['add_product'])) {
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    // sanitize price: remove non-digits and cast to integer
    $priceRaw = isset($_POST['price']) ? $_POST['price'] : '';
    $price = intval(preg_replace('/[^0-9]/', '', $priceRaw));
    
    $image = uploadImage();
    if ($image === false) return; // Gagal upload

    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssis', $name, $description, $price, $image);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: products.php");
}

// Hapus Produk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Hapus gambar lama
    $prod = query("SELECT * FROM products WHERE id = $id")[0];
    if ($prod['image'] && file_exists('../assets/img/products/' . $prod['image'])) {
        unlink('../assets/img/products/' . $prod['image']);
    }
    
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: products.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Bengkel DNZ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <div class="sidebar-header"><h3>Admin Panel</h3></div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">Profil Bengkel</a></li>
            <li><a href="products.php" class="active">Produk</a></li>
            <li><a href="services.php">Layanan</a></li>
            <li><a href="gallery.php">Galeri</a></li>
            <li><a href="../logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="admin-header">
            <h2>Kelola Produk</h2>
        </div>

        <!-- Form Tambah -->
        <div class="card" style="text-align: left; margin-bottom: 30px;">
            <h3>Tambah Produk Baru</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" style="height: 60px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Tambah Produk</button>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="card" style="text-align: left;">
            <h3>Daftar Produk</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($products as $row) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td>
                            <?php if($row['image']): ?>
                                <img src="../assets/img/products/<?= $row['image']; ?>" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= $row['name']; ?></td>
                           <td><?= htmlspecialchars(formatRupiah((int)$row['price'])); ?></td>
                        <td>
                            <a href="products.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
