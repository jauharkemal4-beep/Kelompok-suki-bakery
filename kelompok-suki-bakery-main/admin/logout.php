<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();

// Hapus cookie session di browser (biar benar-benar bersih)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Arahkan kembali ke halaman utama (ganti ke login.php kalau sudah ada)
header("Location: ../index.html");
exit;