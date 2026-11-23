<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$halamanAktif = basename($_SERVER['PHP_SELF']);

function menuAktif($halaman, $halamanAktif) {
    return $halaman === $halamanAktif ? 'active' : '';
}
?>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0 !important;
    padding: 25px 25px 25px 265px !important;
    background: #f1f5f9 !important;
    color: #1e293b;
    font-family: "Segoe UI", Arial, sans-serif !important;
}

.wms-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 240px;
    height: 100vh;
    overflow-y: auto;
    background: #172554;
    color: white;
    padding: 25px 18px;
    z-index: 1000;
}

.wms-logo {
    font-size: 21px;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.wms-logo span {
    color: #60a5fa;
}

.wms-subtitle {
    display: block;
    color: #cbd5e1;
    font-size: 11px;
    margin-bottom: 35px;
}

.wms-menu-title {
    color: #93c5fd;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1px;
    margin: 24px 0 10px;
}

.wms-sidebar nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.wms-sidebar nav a {
    display: block;
    color: #e2e8f0;
    text-decoration: none;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    transition: .2s;
}

.wms-sidebar nav a:hover,
.wms-sidebar nav a.active {
    background: #2563eb;
    color: white;
}

.wms-sidebar nav a.logout {
    color: #fca5a5;
}

.main {
    margin-left: 0 !important;
    padding: 0 !important;
}

.container {
    max-width: 1250px;
    margin: 0 auto;
}

.panel, .card {
    border-radius: 12px !important;
    box-shadow: 0 4px 15px #0f172a0d !important;
}

table {
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #1e3a8a !important;
    color: white !important;
}

td, th {
    padding: 13px !important;
}

input, select, textarea {
    border-radius: 8px !important;
    padding: 12px !important;
    font-family: inherit;
}

button {
    border-radius: 8px !important;
    transition: .2s;
}

button:hover {
    filter: brightness(.92);
}

@media(max-width: 700px) {
    body {
        padding: 12px !important;
    }

    .wms-sidebar {
        position: relative;
        width: 100%;
        height: auto;
        margin-bottom: 20px;
    }

    .wms-subtitle {
        margin-bottom: 15px;
    }
}
</style>

<aside class="wms-sidebar">
    <div class="wms-logo">
        WAREHOUSE <span>TKJ</span>
    </div>

    <small class="wms-subtitle">
        Inventory Management System
    </small>

    <div class="wms-menu-title">MENU UTAMA</div>

    <nav>
        <a href="../index.php" style="background:#0f172a;border:1px solid #334155;margin-bottom:6px;">⬅ Portal Utama</a>
        <a class="<?= menuAktif('dashboard.php', $halamanAktif) ?>"
           href="dashboard.php">▦ Dashboard</a>

        <a class="<?= menuAktif('index.php', $halamanAktif) ?>"
           href="index.php">▤ Data Barang</a>
<div class="wms-menu-title">MANAJEMEN BARANG</div>
<nav>
    <a class="<?= menuAktif('barang_masuk.php', $halamanAktif) ?>" href="barang_masuk.php">＋ Barang Masuk</a>
    <a class="<?= menuAktif('barang_keluar.php', $halamanAktif) ?>" href="barang_keluar.php">－ Barang Keluar</a>
    <a class="<?= menuAktif('barang_rusak.php', $halamanAktif) ?>" href="barang_rusak.php">⚠ Barang Rusak</a>
    <a class="<?= menuAktif('stock_opname.php', $halamanAktif) ?>" href="stock_opname.php">▣ Stock Opname</a>
</nav>


    <div class="wms-menu-title">LAINNYA</div>

    <nav>
        <a class="<?= menuAktif('riwayat.php', $halamanAktif) ?>"
           href="riwayat.php">▤ Riwayat Transaksi</a>

        <a class="<?= menuAktif('laporan.php', $halamanAktif) ?>"
           href="laporan.php">▥ Laporan</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a class="<?= menuAktif('manajemen_pengguna.php', $halamanAktif) ?>"
               href="manajemen_pengguna.php">♙ Manajemen Pengguna</a>
        <?php endif; ?>

        <a class="logout" href="../logout.php">↪ Logout</a>
    </nav>
</aside>
