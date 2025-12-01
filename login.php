<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Bengkel DNZ</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background-color: #e9ecef;">

    <div class="login-container">
        <h2 style="text-align: center; margin-bottom: 20px;">Login Admin</h2>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                Username atau Password salah!
            </div>
        <?php endif; ?>

        <form action="auth.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
        </form>
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php">Kembali ke Website</a>
        </div>
    </div>

</body>
</html>