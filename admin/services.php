<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'services';
$services = query("SELECT * FROM services ORDER BY id DESC");

// Tambah Layanan
if (isset($_POST['add_service'])) {
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price_range = htmlspecialchars($_POST['price_range']);

    $query = "INSERT INTO services (name, description, price_range) VALUES ('$name', '$description', '$price_range')";
    mysqli_query($conn, $query);
    header("Location: services.php");
}

// Hapus Layanan
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM services WHERE id = $id");
    header("Location: services.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Bengkel DNZ</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="admin-layout">
    <div class="sidebar">
        <div class="sidebar-header"><h3>Admin Panel</h3></div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">Profil Bengkel</a></li>
            <li><a href="products.php">Produk</a></li>
            <li><a href="services.php" class="active">Layanan</a></li>
            <li><a href="gallery.php">Galeri</a></li>
            <li><a href="../logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="admin-header">
            <h2>Kelola Layanan</h2>
        </div>

        <!-- Form Tambah -->
        <div class="card" style="text-align: left; margin-bottom: 30px;">
            <h3>Tambah Layanan Baru</h3>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input type="text" name="description" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Kisaran Harga</label>
                    <input type="text" name="price_range" class="form-control" placeholder="Contoh: Rp 50.000 - Rp 100.000" required>
                </div>
                <button type="submit" name="add_service" class="btn btn-primary">Tambah</button>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="card" style="text-align: left;">
            <h3>Daftar Layanan</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($services as $row) : ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['description']; ?></td>
                        <td><?= $row['price_range']; ?></td>
                        <td>
                            <a href="services.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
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