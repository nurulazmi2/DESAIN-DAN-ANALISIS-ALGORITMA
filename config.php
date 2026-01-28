<?php
/**
 * Database Configuration
 * Mangkasarata' - Kamus Bahasa Makassar-Indonesia
 */

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'kamus_makassar';

// Buat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke utf8mb4
$conn->set_charset("utf8mb4");
?>
