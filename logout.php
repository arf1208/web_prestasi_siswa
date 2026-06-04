<?php
session_start();

// Hapus semua variabel session
$_SESSION = array();

// Jika ingin menghapus cookie session, bersihkan juga dari browser
if (ini_get("session_use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session di server
session_destroy();

// Alihkan secara paksa ke halaman login
header("Location: login.php");
exit;
?>