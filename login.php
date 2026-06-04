<?php
session_start();
require_once 'config/koneksi.php';

// Jika sudah login, langsung alihkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Pastikan kode di dalam file login.php Anda seperti ini
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);
$user = $stmt->fetch();

// PENTING: Cek jika user ada DAN password cocok (tanpa hashing dulu agar mudah)
if ($user && ($password === $user['password'])) { // Menggunakan == karena di DB masih teks biasa
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role']; // <--- INI WAJIB ADA AGAR ROLE TERBACA
    header("Location: dashboard.php");
    exit;
} else {
    echo "Username atau password salah!";
}
    } else {
        $error = 'Semua field wajib diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - SMADA BERPRESTASI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* --- STYLE LOADING SCREEN (SAMA SEPERTI DASHBOARD) --- */
        #loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #e2f1f9;
            border-top: 5px solid #0ea5e9;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }
        .loading-text {
            font-size: 14px;
            font-weight: 600;
            color: #0369a1;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* --- STYLE LOGIN PAGE --- */
        body {
            background-color: #f4f9fd;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2f1f9;
            box-sizing: border-box;
        }
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: #0369a1;
            margin: 0 0 5px 0;
        }
        .login-header p {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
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
        .form-group input {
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
        .form-group input:focus {
            border-color: #0ea5e9;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
        }
        .btn-login {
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
        .btn-login:hover {
            opacity: 0.95;
        }
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #ef4444;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }
        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
    
    <script>
        // Logika mematikan loading screen setelah halaman dimuat (sama seperti dashboard)
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                var loader = document.getElementById("loading-screen");
                if(loader) { 
                    loader.style.opacity = "0"; 
                    loader.style.visibility = "hidden"; 
                }
            }, 400);
        });
    </script>
</head>
<body>

<div id="loading-screen">
    <div class="spinner"></div>
    <div class="loading-text">Menyiapkan Gerbang Login SMADA...</div>
</div>

<div class="login-container">
    <div class="login-header">
        <h2>Login Siswa</h2>
        <p>SI PRESTASI - SMAN 2 LAMONGAN</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan Username Anda" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password Anda" required>
        </div>

        <button type="submit" class="btn-login">Masuk Aplikasi</button>
    </form>

    <div class="login-footer">
        &copy; 2026 SMA Negeri 2 Lamongan. All Rights Reserved.
    </div>
</div>

</body>
</html>