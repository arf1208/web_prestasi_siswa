<?php
session_start();
require_once 'config/koneksi.php';

// 1. Cek keamanan login utama
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. KOREKSI PROTEKSI SISI SERVER: Validasi apakah peran user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses Ditolak! Anda tidak memiliki hak akses Administrator untuk menghapus data ini.');
            window.location.href = 'dashboard.php';
          </script>";
    exit;
}

// 3. Eksekusi penghapusan hanya bisa dijalankan oleh Admin
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("DELETE FROM prestasi WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: dashboard.php");
    exit;
}
?>