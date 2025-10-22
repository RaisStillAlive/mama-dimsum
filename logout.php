<?php
// Cek apakah session sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Tentukan jenis session (admin / user) ---
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
    $session_name = 'admin_session';
    $cookie_name  = 'PHPSESSID_ADMIN';
} else {
    $session_name = 'user_session';
    $cookie_name  = 'PHPSESSID_USER';
}

// --- Hapus semua variabel session ---
$_SESSION = [];

// --- Hapus cookie session utama ---
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie($session_name, '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// --- Hapus cookie tambahan (kalau ada) ---
if (isset($_COOKIE[$cookie_name])) {
    setcookie($cookie_name, '', time() - 3600, '/');
}

// --- Hancurkan session di server ---
session_destroy();

// --- Arahkan ke halaman utama tanpa login ---
header("Location: login.php");
exit;
?>
