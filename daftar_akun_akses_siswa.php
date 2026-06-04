<?php
session_start();
require_once 'config/koneksi.php';

// Proteksi Akses
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Logika Simpan Siswa Baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_simpan'])) {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $kelas = $_POST['kelas'];
    
    $stmt = $pdo->prepare("INSERT INTO users (nama, username, password, kelas, role) VALUES (?, ?, ?, ?, 'siswa')");
    $stmt->execute([$nama, $username, $password, $kelas]);
    
    header("Location: daftar_akun_akses_siswa.php");
    exit;
}

// Ambil Data Siswa
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'siswa' ORDER BY id DESC");
$daftar_siswa = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Akses Siswa - SMAN 2 Lamongan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .card-panel { background: #ffffff; padding: 25px; border-radius: 12px; border: 1px solid #e2f1f9; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .form-inline { display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 15px; margin-top: 15px; align-items: end; }
        .input-field { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; background: #f8fafc; }
        .btn-submit { padding: 10px 20px; background: #0ea5e9; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8fafc; padding: 12px; border: 1px solid #e2f1f9; text-align: left; color: #475569; }
        td { padding: 12px; border: 1px solid #e2f1f9; }
        .btn-action { padding: 6px 12px; text-decoration: none; border-radius: 6px; font-size: 12px; font-weight: 500; }
        .btn-edit { background: #f59e0b; color: white; }
        .btn-delete { background: #ef4444; color: white; }
    </style>
</head>
<body>
    <div class="wrapper">
        <main class="content-body" style="padding: 20px;">
            <div class="card-panel">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="margin: 0;">Tambah & Kelola Akun Siswa</h3>
                    <a href="dashboard.php" class="btn" style="background:#cbd5e1; padding:8px 15px; border-radius:6px; color:#334; text-decoration:none;">Kembali</a>
                </div>

                <form method="POST" class="form-inline">
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Nama Lengkap</label>
                        <input type="text" name="nama" class="input-field" required>
                    </div>
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Username</label>
                        <input type="text" name="username" class="input-field" required>
                    </div>
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Password</label>
                        <input type="text" name="password" class="input-field" required>
                    </div>
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Kelas</label>
                        <input type="text" name="kelas" class="input-field" required>
                    </div>
                    <button type="submit" name="btn_simpan" class="btn-submit">+ Simpan</button>
                </form>
            </div>

            <div class="card-panel">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Password (Hash)</th>
                            <th>Kelas</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($daftar_siswa as $siswa): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($siswa['nama']); ?></td>
                            <td><?= htmlspecialchars($siswa['username']); ?></td>
                            <td style="font-family:monospace; font-size:11px; color:#666;"><?= htmlspecialchars(substr($siswa['password'], 0, 20)) . "..."; ?></td>
                            <td><?= htmlspecialchars($siswa['kelas']); ?></td>
                            <td style="text-align: center; white-space: nowrap;">
                                <a href="edit_siswa.php?id=<?= $siswa['id']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapus_siswa.php?id=<?= $siswa['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>