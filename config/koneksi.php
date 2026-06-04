<?php
$host = 'localhost';
$db   = 'web_prestasi_siswa';
$user = 'root';
$pass = '';
$port = '3307'; // <-- INI HARUS SAMA DENGAN XAMPP

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>