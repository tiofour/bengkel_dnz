<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'profile';
$profile = query("SELECT * FROM profile WHERE id = 1")[0];

if (isset($_POST['update_profile'])) {
    $name = htmlspecialchars($_POST['name']);
    $address = htmlspecialchars($_POST['address']);
    $phone = htmlspecialchars($_POST['phone']);
    $description = htmlspecialchars($_POST['description']);
    $opening_hours = htmlspecialchars($_POST['opening_hours']);

    $query = "UPDATE profile SET 
              name = '$name', 
              address = '$address', 
              phone = '$phone', 
              description = '$description', 
              opening_hours = '$opening_hours' 
              WHERE id = 1";

    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) >= 0) {
        echo "<script>alert('Profil berhasil diupdate!'); document.location.href = 'profile.php';</script>";
    } else {
        echo "<script>alert('Gagal update profil!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil - Bengkel DNZ</title>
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
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php" class="active">Profil Bengkel</a></li>
            <li><a href="products.php">Produk</a></li>
            <li><a href="services.php">Layanan</a></li>
            <li><a href="gallery.php">Galeri</a></li>
            <li><a href="../logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h2>Kelola Profil Bengkel</h2>
        </div>

        <div class="card" style="text-align: left; max-width: 800px;">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="name">Nama Bengkel</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= $profile['name']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="<?= $profile['phone']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="opening_hours">Jam Operasional</label>
                    <input type="text" name="opening_hours" id="opening_hours" class="form-control" value="<?= $profile['opening_hours']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Alamat</label>
                    <textarea name="address" id="address" class="form-control" required><?= $profile['address']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="description">Deskripsi Singkat</label>
                    <textarea name="description" id="description" class="form-control" required><?= $profile['description']; ?></textarea>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>