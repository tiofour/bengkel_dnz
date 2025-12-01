<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'bengkel_dnz';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Base URL configuration (Adjust based on your local setup)
// Example: http://localhost/bengkel_dnz/
$base_url = 'http://localhost/bengkel_dnz/';

function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}
?>