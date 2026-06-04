<?php
require 'config/koneksi.php';
if(isset($_GET['id'])){
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    header("Location: daftar_akun_akses_siswa.php");
}
?>