<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic sanitization
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        header("Location: login.php?error=1");
        exit;
    }

    // Use prepared statement to avoid SQL injection
    $stmt = mysqli_prepare($conn, "SELECT id, password FROM admin WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) === 1) {
        $id = 0;
        $hash = '';
        mysqli_stmt_bind_result($stmt, $id, $hash);
        mysqli_stmt_fetch($stmt);

        $isValid = false;

        // Prefer password_verify for hashed passwords
        if (password_verify($password, $hash)) {
            $isValid = true;
        } else {
            // Fallback: if password is stored plain-text (legacy), compare directly
            // and upgrade to a secure hash once matched.
            if ($password === $hash) {
                $isValid = true;
                // Upgrade password to hashed value
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $up = mysqli_prepare($conn, "UPDATE admin SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($up, 'si', $newHash, $id);
                mysqli_stmt_execute($up);
                mysqli_stmt_close($up);
            }
        }

        mysqli_stmt_close($stmt);
        if ($isValid) {
            // Regenerate session ID and set session variables
            session_regenerate_id(true);
            $_SESSION['login'] = true;
            $_SESSION['admin_id'] = $id;
            header("Location: admin/dashboard.php");
            exit;
        }
    }
    mysqli_stmt_close($stmt);

    // Authentication failed
    header("Location: login.php?error=1");
    exit;
}
?>