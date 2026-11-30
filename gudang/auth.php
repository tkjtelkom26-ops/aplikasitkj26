<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Pastikan user memiliki sesi login yang valid
if (empty($_SESSION['user_id']) || !is_numeric($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Set nama tampilan dari sesi portal utama jika tersedia
$_SESSION['nama'] = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'User';

// Fungsi tambahan untuk membatasi akses halaman khusus admin (misal: manajemen_pengguna.php)
function wajib_admin() {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        die("Akses ditolak: Halaman ini khusus Administrator.");
    }
}
?>
