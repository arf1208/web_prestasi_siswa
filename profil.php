<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SMA Negeri 2 Lamongan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                var loader = document.getElementById("loading-screen");
                if(loader) { loader.style.opacity = "0"; loader.style.visibility = "hidden"; }
            }, 200);

            const sidebar = document.getElementById("sidebarMenu");
            const overlay = document.getElementById("menuOverlay");
            
            document.getElementById("openMenuBtn").addEventListener("click", () => {
                sidebar.classList.add("active");
                overlay.classList.add("active");
            });
            
            const tutupMenu = () => {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
            };
            
            document.getElementById("closeMenuBtn").addEventListener("click", tutupMenu);
            overlay.addEventListener("click", tutupMenu);
        });
    </script>
</head>
<body>

<div id="loading-screen"><div class="spinner"></div></div>
<div class="menu-overlay" id="menuOverlay"></div>

<div class="wrapper">
    <div class="top-navbar">
        <div class="navbar-brand-left">
            <span class="school-title">🏫 SMA NEGERI 2 LAMONGAN</span>
            <span class="page-title">👤 Profil Lengkap Pengguna</span>
        </div>
        <div class="navbar-right-controls">
            <div class="user-profile-info">🧑‍🎓 <?php echo htmlspecialchars($_SESSION['nama']); ?></div>
            <button class="menu-toggle-btn" id="openMenuBtn">☰ Menu Sistem</button>
        </div>
    </div>

    <div class="sidebar" id="sidebarMenu">
        <div class="sidebar-close-area">
            <span style="font-weight:700; font-size:12px; color:#e0f2fe;">MENU UTAMA</span>
            <button id="closeMenuBtn" style="background:transparent; border:none; color:white; font-size:18px; cursor:pointer;">✕</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php">📊 Ringkasan Data</a></li>
            <li><a href="tambah_prestasi.php">➕ Input Prestasi</a></li>
            <li class="active"><a href="profil.php">👤 Profil Saya</a></li>
            <li><a href="cetak_laporan.php">📄 Cetak Laporan</a></li>
            <li class="logout-item" style="margin-top: 30px;"><a href="logout.php">🚪 Keluar Sistem</a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="content-body">
            
            <div class="card-panel" style="max-width: 550px; margin: 0 auto; text-align: center;">
                <div style="width: 100px; height: 100px; background-color: #0ea5e9; border-radius: 50%; margin: 0 auto 20px auto; display: flex; align-items: center; justify-content: center; color: white; font-size: 36px; font-weight: bold;">
                    <?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?>
                </div>
                
                <h3 style="margin-bottom: 5px; color:#0f172a; font-size: 18px;">Data Profil Lengkap Siswa</h3>
                <p style="color:#64748b; font-size:13px; margin-bottom:25px;">Status Akun: <span style="color:#10b981; font-weight:700;">Status Akun: Aktif</span></p>
                
                <table style="width: 100%; text-align: left; border-collapse: collapse; font-size: 14px;">
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 0; color: #64748b; font-weight: 500; width: 40%;">Nama Lengkap</td>
                        <td style="padding: 15px 0; font-weight: 600; color: #334155;">: <?php echo htmlspecialchars($_SESSION['nama']); ?></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 0; color: #64748b; font-weight: 500;">Asal Sekolah</td>
                        <td style="padding: 15px 0; font-weight: 600; color: #334155;">: SMA Negeri 2 Lamongan</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 0; color: #64748b; font-weight: 500;">Kelas Saat Ini</td>
                        <td style="padding: 15px 0; font-weight: 600; color: #334155;">: XII RPL 1</td>
                    </tr>
                    <tr>
                        <td style="padding: 15px 0; color: #64748b; font-weight: 500;">ID Pengguna</td>
                        <td style="padding: 15px 0; font-weight: 600; color: #334155; font-family: monospace;">: SMADA-001</td>
                    </tr>
                </table>
            </div>

        </div>
        <footer class="system-footer">&copy; 2026 SMA Negeri 2 Lamongan. All Rights Reserved.</footer>
    </div>
</div>
</body>
</html>