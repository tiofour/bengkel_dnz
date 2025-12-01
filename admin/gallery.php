<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'gallery';
$gallery = query("SELECT * FROM gallery ORDER BY id DESC");

// Fungsi Upload Gambar Galeri
function uploadGalleryImage() {
    $namaFile = $_FILES['image']['name'];
    $ukuranFile = $_FILES['image']['size'];
    $error = $_FILES['image']['error'];
    $tmpName = $_FILES['image']['tmp_name'];

    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    if (!file_exists('../assets/img/gallery')) {
        mkdir('../assets/img/gallery', 0777, true);
    }

    move_uploaded_file($tmpName, '../assets/img/gallery/' . $namaFileBaru);
    return $namaFileBaru;
}

// Tambah Galeri
if (isset($_POST['add_gallery'])) {
    $title = htmlspecialchars($_POST['title']);
    
    $image = uploadGalleryImage();
    if ($image) {
        $query = "INSERT INTO gallery (title, image) VALUES ('$title', '$image')";
        mysqli_query($conn, $query);
        header("Location: gallery.php");
    }
}

// Hapus Galeri
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $item = query("SELECT * FROM gallery WHERE id = $id")[0];
    if ($item['image'] && file_exists('../assets/img/gallery/' . $item['image'])) {
        unlink('../assets/img/gallery/' . $item['image']);
    }
    
    mysqli_query($conn, "DELETE FROM gallery WHERE id = $id");
    header("Location: gallery.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Bengkel DNZ</title>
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
            <li><a href="services.php">Layanan</a></li>
            <li><a href="gallery.php" class="active">Galeri</a></li>
            <li><a href="../logout.php" style="color: #e74c3c;">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="admin-header">
            <h2>Kelola Galeri</h2>
        </div>

        <!-- Form Tambah -->
        <div class="card" style="text-align: left; margin-bottom: 30px;">
            <h3>Upload Foto Baru</h3>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul / Keterangan Foto</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>File Foto</label>
                    <input type="file" name="image" class="form-control" required>
                </div>
                <button type="submit" name="add_gallery" class="btn btn-primary">Upload</button>
            </form>
        </div>

        <!-- Galeri Grid -->
        <div class="grid-3">
            <?php foreach ($gallery as $item) : ?>
            <div class="card">
                <img src="../assets/img/gallery/<?= $item['image']; ?>" style="height: 150px; object-fit: cover;">
                <p><strong><?= $item['title']; ?></strong></p>
                <a href="gallery.php?delete=<?= $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus foto ini?');" style="display:block; margin-top:10px;">Hapus</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</body>
</html>