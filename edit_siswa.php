<?php
session_start();
require_once 'config/koneksi.php';

// Proteksi akses
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: daftar_akun_akses_siswa.php");
    exit;
}

$id = $_GET['id'];

// 2. Proses update data jika tombol submit ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $kelas = $_POST['kelas'];

    // Update data (password opsional, hanya diubah jika diisi)
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ?, password = ?, kelas = ? WHERE id = ?");
        $stmt->execute([$nama, $username, $password, $kelas, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET nama = ?, username = ?, kelas = ? WHERE id = ?");
        $stmt->execute([$nama, $username, $kelas, $id]);
    }

    header("Location: daftar_akun_akses_siswa.php?pesan=update_berhasil");
    exit;
}

// 3. Ambil data siswa untuk ditampilkan di form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .card-panel { background: #ffffff; padding: 30px; border-radius: 12px; border: 1px solid #e2f1f9; max-width: 500px; margin: 40px auto; }
        .form-group { margin-bottom: 15px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { width: 100%; padding: 12px; background: #f59e0b; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="wrapper">
        <main class="content-body" style="padding: 20px;">
            <div class="card-panel">
                <h3 style="margin-top:0;">Edit Data Siswa</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($siswa['username']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($siswa['kelas']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru (Kosongkan jika tidak ingin diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password baru...">
                    </div>
                    <button type="submit" class="btn-submit">Update Data Siswa</button>
                    <a href="daftar_akun_akses_siswa.php" style="display:block; text-align:center; margin-top:15px; color:#64748b; text-decoration:none;">Batal</a>
                </form>
            </div>
        </main>
    </div>
</body>
</html>