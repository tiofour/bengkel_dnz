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

// Simple Rupiah formatting used by products and services display
function formatRupiah($value) {
    // If it's already numeric (e.g. '25000.00'), convert directly
    if (is_numeric($value)) {
        $num = (float)$value;
        return 'Rp ' . number_format((int)$num, 0, ',', '.');
    }

    // Allow strings like 'Rp 2.500.000' or '25.000' - remove non-digit except dots and commas
    $clean = preg_replace('/[^0-9.,]/', '', (string)$value);
    // Replace comma with dot if present and there are decimals
    if (strpos($clean, ',') !== false && strpos($clean, '.') === false) {
        // if the string uses commas as thousand separator, remove them
        $clean = str_replace(',', '', $clean);
    } else {
        // normalize decimal separators: remove thousand separators
        $clean = str_replace(',', '.', $clean);
    }
    $num = floatval($clean);
    if ($num == 0) return $value; // fallback if can't interpret
    return 'Rp ' . number_format((int)$num, 0, ',', '.');
}

// If the service price is a range like '5000-10000' or '5000 - 10000', format both sides.
function formatServicePrice($priceRange) {
    $priceRange = trim((string)$priceRange);
    if ($priceRange === '') return '';
    if (strpos($priceRange, '-') !== false) {
        $parts = preg_split('/\s*-\s*/', $priceRange);
        $formatted = array_map(function($p) {
            $trim = trim($p);
            $d = preg_replace('/[^0-9.]/', '', $trim);
            return $d === '' ? $p : formatRupiah($trim);
        }, $parts);
        return implode(' - ', $formatted);
    }
    // Single value
    return formatRupiah($priceRange);
}
?>