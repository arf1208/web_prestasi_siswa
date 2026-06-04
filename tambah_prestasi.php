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
    <title>Input Prestasi Baru - SMA Negeri 2 Lamongan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* --- MODIFIKASI TAMPILAN FORM AGAR MINIMALIS DAN SERASI --- */
        .card-panel {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #e2f1f9;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.01);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 14px;
            font-size: 14px;
            border: 1px solid #e2f1f9;
            border-radius: 8px;
            outline: none;
            transition: all 0.2s;
            background: #f8fafc;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            border-color: #0ea5e9;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }

        /* Styling khusus untuk input file agar terlihat rapi */
        input[type="file"].form-control {
            padding: 8px 12px;
            cursor: pointer;
        }

        .file-hint {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 100%);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: opacity 0.2s;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.15);
        }

        .btn-submit:hover {
            opacity: 0.95;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #334155;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Efek mematikan loading screen (Sama seperti Dashboard)
            setTimeout(function() {
                var loader = document.getElementById("loading-screen");
                if(loader) { loader.style.opacity = "0"; loader.style.visibility = "hidden"; }
            }, 400);

            // LOGIKA PENGENDALI BUKA TUTUP MENU HAMBURGER (Sama seperti Dashboard)
            const sidebar = document.getElementById("sidebarMenu");
            const overlay = document.getElementById("menuOverlay");
            const openBtn = document.getElementById("openMenuBtn");
            const closeBtn = document.getElementById("closeMenuBtn");

            function bukaMenu() {
                sidebar.classList.add("active");
                overlay.classList.add("active");
            }

            function tutupMenu() {
                sidebar.classList.remove("active");
                overlay.classList.remove("active");
            }

            openBtn.addEventListener("click", bukaMenu);
            closeBtn.addEventListener("click", tutupMenu);
            overlay.addEventListener("click", tutupMenu);
        });
    </script>
</head>
<body>

<div id="loading-screen">
    <div class="spinner"></div>
    <div class="loading-text">Membuka Lembar Formulir Prestasi...</div>
</div>

<div class="menu-overlay" id="menuOverlay"></div>

<div class="wrapper">
    
    <div class="top-navbar">
        <div class="navbar-brand-left" style="font-size: 20px; font-weight: 800; color: #0369a1;">
            🏫 SMA NEGERI 2 LAMONGAN
        </div>
        <div class="navbar-right-controls">
            <div class="user-profile-info">
                🧑‍🎓 <?php echo htmlspecialchars($_SESSION['nama']); ?>
            </div>
            <button class="menu-toggle-btn" id="openMenuBtn">☰ Menu</button>
        </div>
    </div>

    <div class="sidebar" id="sidebarMenu">
        <div class="sidebar-close-area">
            <span style="font-weight: bold; font-size: 14px; color: #e0f2fe;">NAVIGASI SISTEM</span>
            <button id="closeMenuBtn" style="background:transparent; border:none; color:white; font-size:20px; cursor:pointer;">✕</button>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php">📊 Ringkasan Data</a></li>
            <li class="active"><a href="tambah_prestasi.php">➕ Input Prestasi</a></li>
            <li><a href="profil.php">👤 Profil Saya</a></li>
            <li><a href="cetak_laporan.php">📄 Cetak Laporan</a></li>
            <li class="logout-item" style="margin-top: auto;"><a href="logout.php">🚪 Keluar Sistem</a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="content-body">
            
            <div class="card-panel" style="max-width: 700px; margin: 0 auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e2f1f9;">
                    <h2 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 0;">Tambah Data Prestasi Baru</h2>
                    <a href="dashboard.php" class="btn-back">← Kembali</a>
                </div>

                <form action="proses_tambah_prestasi.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nama_kompetisi">Nama Kompetisi / Perlombaan</label>
                        <input type="text" id="nama_kompetisi" name="nama_kompetisi" class="form-control" placeholder="Masukkan nama perlombaan..." required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="jenis_lomba">Jenis Lomba / Kategori</label>
                        <select id="jenis_lomba" name="jenis_lomba" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="Sains">Sains / Akademik</option>
                            <option value="Olahraga">Olahraga / Atletik</option>
                            <option value="Seni">Seni & Kebudayaan</option>
                            <option value="Lainnya">Lain-lain</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tingkat_kompetisi">Tingkat Kompetisi</label>
                        <select id="tingkat_kompetisi" name="tingkat_kompetisi" class="form-control" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="Kabupaten">Tingkat Kabupaten / Kota</option>
                            <option value="Provinsi">Tingkat Provinsi</option>
                            <option value="Nasional">Tingkat Nasional</option>
                            <option value="Internasional">Tingkat Internasional</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pencapaian">Pencapaian / Juara</label>
                        <input type="text" id="pencapaian" name="pencapaian" class="form-control" placeholder="Contoh: Juara 1, Juara Harapan 2" required>
                    </div>

                    <div class="form-group">
                        <label for="tahun">Tahun Perolehan</label>
                        <input type="number" id="tahun" name="tahun" class="form-control" value="2026" min="2020" max="2030" required>
                    </div>

                    <div class="form-group">
                        <label for="sertifikat">Unggah E-Sertifikat Prestasi</label>
                        <input type="file" id="sertifikat" name="sertifikat" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <span class="file-hint">* Format berkas yang didukung: PDF, JPG, JPEG, PNG (Maks. 2MB)</span>
                    </div>

                    <button type="submit" class="btn-submit" style="margin-top: 15px;">💾 Simpan Data & Sertifikat</button>
                </form>
            </div>

        </div>
        
        <footer class="system-footer">&copy; 2026 SMA Negeri 2 Lamongan. All Rights Reserved.</footer>
    </div>
</div>

</body>
</html>