<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}
require '../config.php';

$page = 'services';
$services = query("SELECT * FROM services ORDER BY id DESC");

// Ensure `image` column exists (migrate older DBs)
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM services LIKE 'image'");
if (mysqli_num_rows($colCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE services ADD COLUMN image VARCHAR(255) DEFAULT NULL AFTER description");
}

// Fungsi Upload Gambar Layanan mirip dengan products.php
function uploadServiceImage() {
    $namaFile = $_FILES['image']['name'];
    $ukuranFile = $_FILES['image']['size'];
    $error = $_FILES['image']['error'];
    $tmpName = $_FILES['image']['tmp_name'];

    if ($error === 4) {
        return null; // Tidak ada gambar
    }

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Generate nama baru
    $namaFileBaru = uniqid('svc_', true) . '.' . $ekstensiGambar;

    // Pastikan folder ada
    $uploadDir = __DIR__ . '/../assets/img/services/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (move_uploaded_file($tmpName, $uploadDir . $namaFileBaru)) {
        return $namaFileBaru;
    }
    return false;
}

// Tambah Layanan
if (isset($_POST['add_service'])) {
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price_range = htmlspecialchars($_POST['price_range']);

    // Handle image upload similar to products.php
    $image = null;
    if (isset($_FILES['image'])) {
        $res = uploadServiceImage();
        if ($res === false) {
            // upload error (invalid file type or move failed)
            header('Location: services.php');
            exit;
        }
        $image = $res; // could be null when no file uploaded
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO services (name, description, price_range, image) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'ssss', $name, $description, $price_range, $image);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: services.php");
}

// Prepare edit mode (fetch data if editing)
$editing = false;
$editData = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $sel = mysqli_prepare($conn, "SELECT id, name, description, price_range, image FROM services WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($sel, 'i', $edit_id);
    mysqli_stmt_execute($sel);
    mysqli_stmt_bind_result($sel, $eid, $ename, $edesc, $eprice, $eimage);
    if (mysqli_stmt_fetch($sel)) {
        $editing = true;
        $editData = [
            'id' => $eid,
            'name' => $ename,
            'description' => $edesc,
            'price_range' => $eprice,
            'image' => $eimage
        ];
    }
    mysqli_stmt_close($sel);
}

// Update Layanan
if (isset($_POST['update_service'])) {
    $id = intval($_POST['id']);
    $name = htmlspecialchars($_POST['name']);
    $description = htmlspecialchars($_POST['description']);
    $price_range = htmlspecialchars($_POST['price_range']);

    $newImage = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== 4) {
        $res = uploadServiceImage();
        if ($res === false) {
            header('Location: services.php');
            exit;
        }
        $newImage = $res;
    }

    if ($newImage !== null) {
        // delete old image
        $sel = mysqli_prepare($conn, "SELECT image FROM services WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($sel, 'i', $id);
        mysqli_stmt_execute($sel);
        mysqli_stmt_bind_result($sel, $oldImage);
        mysqli_stmt_fetch($sel);
        mysqli_stmt_close($sel);
        if (!empty($oldImage)) {
            $oldPath = __DIR__ . '/../assets/img/services/' . $oldImage;
            if (file_exists($oldPath)) @unlink($oldPath);
        }
        $stmt = mysqli_prepare($conn, "UPDATE services SET name = ?, description = ?, price_range = ?, image = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssssi', $name, $description, $price_range, $newImage, $id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE services SET name = ?, description = ?, price_range = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'sssi', $name, $description, $price_range, $id);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: services.php');
    exit;
}

// (Per-row upload removed; use Edit to update image)

// Hapus Layanan
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // fetch image filename so we can delete the file
    $sel = mysqli_prepare($conn, "SELECT image FROM services WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($sel, 'i', $id);
    mysqli_stmt_execute($sel);
    mysqli_stmt_bind_result($sel, $imgFile);
    mysqli_stmt_fetch($sel);
    mysqli_stmt_close($sel);

    if ($imgFile) {
        $filePath = __DIR__ . '/../assets/img/services/' . $imgFile;
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    $del = mysqli_prepare($conn, "DELETE FROM services WHERE id = ?");
    mysqli_stmt_bind_param($del, 'i', $id);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);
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
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Layanan</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input type="text" name="description" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Foto Layanan (opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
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
                        <th>Gambar</th>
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
                        <td>
                            <?php if (isset($row['image']) && !empty($row['image'])) : ?>
                                <img src="../assets/img/services/<?= htmlspecialchars($row['image']); ?>" alt="<?= htmlspecialchars($row['name']); ?>" style="width: 80px; height: 60px; object-fit: cover; display:block;" />
                            <?php else: ?>
                                -
                            <?php endif; ?>
                            <!-- per-row upload removed; use edit form to change image -->
                        </td>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['description']); ?></td>
                        <td><?= htmlspecialchars(formatServicePrice($row['price_range'])); ?></td>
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