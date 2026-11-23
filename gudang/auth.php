<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Sinkronisasi sesi dari login portal utama
if (isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = $_SESSION['username'];
    $_SESSION['nama'] = $_SESSION['nama_lengkap'] ?? $_SESSION['username'];
}

// Jika belum login di kedua sistem, arahkan ke halaman login utama
if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
?>
