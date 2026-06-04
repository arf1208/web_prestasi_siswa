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
    <title>Cetak Laporan - SMA Negeri 2 Lamongan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Sembunyikan elemen navigasi sistem saat lembar dicetak ke kertas */
        @media print {
            .top-navbar, .sidebar, .menu-overlay, #loading-screen, .btn-print-area, .system-footer {
                display: none !important;
            }
            body { background-color: #ffffff; }
            .content-body { padding: 0; }
            .card-panel { border: none; box-shadow: none; padding: 0; }
        }
    </style>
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
            <span class="page-title">📄 Cetak Dokumen Laporan</span>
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
            <li><a href="profil.php">👤 Profil Saya</a></li>
            <li class="active"><a href="cetak_laporan.php">📄 Cetak Laporan</a></li>
            <li class="logout-item" style="margin-top: 30px;"><a href="logout.php">🚪 Keluar Sistem</a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="content-body">
            
            <div class="btn-print-area" style="max-width: 800px; margin: 0 auto 20px auto; text-align: left;">
                <button onclick="window.print()" style="background-color: #0ea5e9; color: white; border: none; padding: 12px 24px; font-weight: 700; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; font-size: 13px;">
                    🖨️ Cetak Dokumen / Simpan PDF
                </button>
            </div>

            <div class="card-panel" style="max-width: 800px; margin: 0 auto; background-color: white;">
                <div style="text-align: center; border-bottom: 3px double #334155; padding-bottom: 15px; margin-bottom: 25px;">
                    <h2 style="font-size: 15px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.5px;">Pemerintah Provinsi Jawa Timur</h2>
                    <h1 style="font-size: 20px; font-weight: 800; color: #0f172a; text-transform: uppercase; margin: 4px 0; letter-spacing: 0.5px;">Dinas Pendidikan SMA Negeri 2 Lamongan</h1>
                    <p style="font-size: 11px; color: #64748b;">Jl. Veteran No.1, Jetis, Kec. Lamongan, Kabupaten Lamongan, Jawa Timur 62212</p>
                </div>

                <div style="font-size: 14px; margin-bottom: 25px; color: #334155; line-height: 1.6;">
                    <strong>Laporan Rekapitulasi Prestasi Siswa:</strong>
                    <table style="margin-top: 8px; font-size: 14px; width: 100%;">
                        <tr><td style="width: 140px; color: #64748b; padding: 4px 0;">Nama Siswa</td><td>: <?php echo htmlspecialchars($_SESSION['nama']); ?></td></tr>
                        <tr><td style="color: #64748b; padding: 4px 0;">Kelas</td><td>: XII RPL 1</td></tr>
                    </table>
                </div>

                <div style="text-align: center; padding: 50px 0; color: #94a3b8; font-style: italic; border: 1px dashed #cbd5e1; border-radius: 8px; font-size: 14px; background-color: #f8fafc;">
                    Tidak ada data prestasi.
                </div>
            </div>

        </div>
        <footer class="system-footer">&copy; 2026 SMA Negeri 2 Lamongan. All Rights Reserved.</footer>
    </div>
</div>
</body>
</html>