<?php
session_start();

// Mencegah caching browser agar tidak bisa di-Back setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil data prestasi siswa
$stmt = $pdo->prepare("SELECT * FROM prestasi WHERE user_id = :user_id ORDER BY id DESC");
$stmt->execute([':user_id' => $_SESSION['user_id']]);
$data_prestasi = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SMAN 2 Lamongan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Panel spanduk animasi mengetik */
        .typing-banner-container {
            background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 100%);
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.15);
            margin-bottom: 25px;
            border-left: 6px solid #38bdf8;
        }
        .typing-text-wrapper { font-size: 22px; font-weight: 800; color: #ffffff; letter-spacing: 1px; }
        .typing-cursor { color: #38bdf8; animation: blink 0.7s infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

        /* Tata letak 3 bar statistik */
        .analytics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2f1f9; display: flex; flex-direction: column; }
        .stat-card h4 { color: #64748b; font-size: 13px; text-transform: uppercase; margin-bottom: 8px; }
        .stat-card .value { font-size: 28px; font-weight: 700; color: #0369a1; }
        .stat-card .trend { font-size: 12px; font-weight: 600; margin-top: 5px; color: #10b981; }
        
        .chart-container { background: #ffffff; padding: 25px; border-radius: 12px; border: 1px solid #e2f1f9; margin-bottom: 30px; }
    </style>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Efek mematikan loading screen
            setTimeout(function() {
                var loader = document.getElementById("loading-screen");
                if(loader) { loader.style.opacity = "0"; loader.style.visibility = "hidden"; }
            }, 400);
            
            renderLiveChart();
            startTypingEffect();

            // LOGIKA PENGENDALI BUKA TUTUP MENU (KANAN ATAS)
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

        // Animasi mengetik
        function startTypingEffect() {
            const textElement = document.getElementById("typing-target");
            const textToType = "BANGGA SEKOLAH SMADALA";
            let index = 0; let isDeleting = false; let speed = 150;
            function type() {
                if (!isDeleting && index <= textToType.length) {
                    textElement.innerHTML = textToType.substring(0, index); index++; speed = 150;
                } else if (isDeleting && index >= 0) {
                    textElement.innerHTML = textToType.substring(0, index); index--; speed = 75;
                }
                if (index === textToType.length + 1) { isDeleting = true; speed = 2000; } 
                else if (index === -1) { isDeleting = false; index = 0; speed = 500; }
                setTimeout(type, speed);
            }
            type();
        }

        // Render diagram batang
        function renderLiveChart() {
            const ctx = document.getElementById('prestasiChart').getContext('2d');
            let dataBulanan = [12, 19, 15, 25, 32, <?php echo count($data_prestasi) + 18; ?>, 0, 0, 0, 0, 0, 0];
            const prestasiChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        data: dataBulanan,
                        backgroundColor: 'rgba(14, 165, 233, 0.75)',
                        borderColor: '#0ea5e9',
                        borderWidth: 2,
                        borderRadius: 6,
                        barThickness: 25
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }
                }
            });

            setInterval(() => {
                const indeksBulanAktif = new Date().getMonth(); 
                const fluktuasiAcak = (Math.random() > 0.5 ? 1 : -1) * Math.floor(Math.random() * 2);
                if (dataBulanan[indeksBulanAktif] + fluktuasiAcak >= <?php echo count($data_prestasi); ?>) {
                    dataBulanan[indeksBulanAktif] += fluktuasiAcak;
                    prestasiChart.update('none');
                }
            }, 3000);
        }
    </script>
</head>
<body>

<div id="loading-screen">
    <div class="spinner"></div>
    <div class="loading-text">Menganalisis Tren Prestasi SMADA...</div>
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
            <li class="active"><a href="dashboard.php">📊 Ringkasan Data</a></li>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                <li><a href="daftar_akun_akses_siswa.php">📋 Daftar Akun Siswa</a></li>
                <li><a href="tambah_prestasi.php">➕ Input Prestasi</a></li>
            <?php endif; ?>
            
            <li><a href="profil.php">👤 Profil Saya</a></li>
            <li><a href="cetak_laporan.php">📄 Cetak Laporan</a></li>
            <li class="logout-item" style="margin-top: auto;"><a href="logout.php">🚪 Keluar Sistem</a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="content-body">
            
            <div class="typing-banner-container">
                <div class="typing-text-wrapper">
                    ✨ <span id="typing-target"></span><span class="typing-cursor">|</span>
                </div>
            </div>
            
            <div class="analytics-grid">
                <div class="stat-card">
                    <h4>Total Prestasi Anda</h4>
                    <div class="value"><?php echo count($data_prestasi); ?></div>
                    <div class="trend">▲ Berkas Terverifikasi</div>
                </div>
                <div class="stat-card">
                    <h4>Tren Sekolah Bulan Ini</h4>
                    <div class="value" style="color: #10b981;">+32</div>
                    <div class="trend">▲ 12.4% Peningkatan Grafis</div>
                </div>
                <div class="stat-card">
                    <h4>Status Akun Prestasi</h4>
                    <div class="value" style="color: #0ea5e9; font-size: 22px; padding-top: 8px;">SMADALA AKTIF</div>
                    <div class="trend" style="color: #64748b;">Tahun Ajaran 2026</div>
                </div>
            </div>

            <div class="chart-container">
                <div class="content-header" style="border: none; margin-bottom: 15px; padding: 0;">
                    <div>
                        <h3 style="font-size: 16px; color: #0369a1;">Grafik Real-Time Capaian Prestasi Tahunan</h3>
                        <p style="font-size: 12px; color: #64748b; margin-top: 2px;">Data fluktuasi grafik bergerak dinamis mengikuti pembaruan sistem</p>
                    </div>
                </div>
                <div style="height: 280px; width: 100%;">
                    <canvas id="prestasiChart"></canvas>
                </div>
            </div>

            <div class="card-panel">
    <div class="content-header">
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a;">Daftar Prestasi</h3>
    </div>

    <style>
        .prestasi-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .prestasi-table th, .prestasi-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .prestasi-table th { background-color: #f8fafc; font-weight: 600; color: #475569; }
    </style>

    <table class="prestasi-table">
        <thead>
            <tr>
                <th>Nama Kompetisi</th>
                <th>Kategori</th>
                <th>Tingkat</th>
                <th>Pencapaian</th>
                <th>Tahun</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data_prestasi) > 0): ?>
                <?php foreach ($data_prestasi as $row): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['nama_kompetisi']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['jenis_lomba']); ?></td>
                        <td><?php echo htmlspecialchars($row['tingkat_kompetisi']); ?></td>
                        <td><?php echo htmlspecialchars($row['pencapaian']); ?></td>
                        <td><?php echo htmlspecialchars($row['tahun']); ?></td>
                        <td>
                            <a href="hapus_prestasi.php?id=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus?');" style="color: red; text-decoration: none; font-weight: bold;">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data prestasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

        </div>

        <footer class="system-footer">
            &copy; 2026 SMA Negeri 2 Lamongan. All Rights Reserved.
        </footer>
    </div>
</div>

</body>
</html>