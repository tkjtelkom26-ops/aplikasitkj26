<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Jika belum login di portal utama maupun modul gudang, arahkan ke login
if (empty($_SESSION['username']) && empty($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Sinkronisasi nama tampilan
$_SESSION['nama'] = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'User';

// Pembatasan akses khusus admin
function wajib_admin() {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        die("Akses ditolak: Halaman ini khusus Administrator.");
    }
}
?>
