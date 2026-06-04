<?php
session_start();
require_once 'config/koneksi.php';

// 1. Keamanan: Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    die("Error: Anda harus login untuk menambah prestasi.");
}

// 2. Memproses data jika form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Mengambil data dari form
    $user_id           = $_SESSION['user_id'];
    $nama_kompetisi    = $_POST['nama_kompetisi'] ?? '';
    $jenis_lomba       = $_POST['jenis_lomba'] ?? '';
    $tingkat_kompetisi = $_POST['tingkat_kompetisi'] ?? '';
    $pencapaian        = $_POST['pencapaian'] ?? '';
    $tahun             = $_POST['tahun'] ?? '';

    // Validasi sederhana agar tidak kosong
    if (empty($nama_kompetisi) || empty($tingkat_kompetisi)) {
        die("Error: Nama kompetisi dan tingkat kompetisi wajib diisi!");
    }

    try {
        // Query disesuaikan dengan struktur tabel di HeidiSQL Anda
        $sql = "INSERT INTO prestasi (user_id, nama_kompetisi, jenis_lomba, tingkat_kompetisi, pencapaian, tahun) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $user_id, 
            $nama_kompetisi, 
            $jenis_lomba, 
            $tingkat_kompetisi, 
            $pencapaian, 
            $tahun
        ]);
        
        // Jika sukses, kembali ke daftar prestasi
        header("Location: dashboard.php?status=sukses");
        exit;
        
    } catch (PDOException $e) {
        die("Error Database: " . $e->getMessage());
    }
} else {
    // Jika akses file ini langsung lewat URL, kembalikan ke form
    header("Location: proses_tambah_prestasi.php");
    exit;
}
?>