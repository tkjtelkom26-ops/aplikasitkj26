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

/* === TEMA ECO-FRIENDLY GEN Z MODUL GUDANG === */
body {
    background: #f2f7f4 !important;
    color: #0f2922 !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}
.wms-sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    box-shadow: 6px 0 24px rgba(6, 78, 59, 0.12) !important;
}
.wms-logo span { color: #34d399 !important; }
.wms-subtitle { color: #a7f3d0 !important; }
.wms-menu-title { color: #6ee7b7 !important; }
.wms-sidebar nav a {
    color: #d1fae5 !important;
    border-radius: 14px !important;
}
.wms-sidebar nav a:hover,
.wms-sidebar nav a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}
.panel, .card {
    border-radius: 18px !important;
    border: 1px solid #d8e8df !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.04) !important;
}
th {
    background: #064e3b !important;
    color: #ecfdf5 !important;
}
button {
    background: #10b981 !important;
    border-radius: 12px !important;
}

/* === TEMA ECO-FRIENDLY GEN Z MODUL GUDANG (BENTO & SOFT SAGE) === */
@import url("https://googleapis.com");

body {
    background-color: #f2f7f4 !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 50%), radial-gradient(circle at bottom left, #d1fae5 0%, transparent 45%) !important;
    color: #0f2922 !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}

.wms-sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
    box-shadow: 6px 0 24px rgba(6, 78, 59, 0.12) !important;
}

.wms-logo { color: #ecfdf5 !important; letter-spacing: 0.5px !important; }
.wms-logo span { color: #34d399 !important; }
.wms-subtitle { color: #a7f3d0 !important; }
.wms-menu-title { color: #6ee7b7 !important; letter-spacing: 1.2px !important; }

.wms-sidebar nav a {
    color: #d1fae5 !important;
    border-radius: 14px !important;
    padding: 11px 14px !important;
    font-weight: 500 !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.wms-sidebar nav a:hover {
    background: rgba(52, 211, 153, 0.16) !important;
    color: #ffffff !important;
    transform: translateX(4px);
}

.wms-sidebar nav a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}

.wms-sidebar nav a.logout { color: #fca5a5 !important; }

.panel, .card, .stat-card, .box, .widget, [class*="card"] {
    background-color: #ffffff !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.05) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
}

.panel:hover, .card:hover, .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(6, 78, 59, 0.09) !important;
}

h1, h2, h3, .page-title, .header-title {
    color: #064e3b !important;
    font-weight: 800 !important;
}

input, select, textarea {
    background-color: #f8fbf9 !important;
    border: 1.5px solid #cde0d5 !important;
    border-radius: 12px !important;
    color: #0f2922 !important;
}

input:focus, select:focus, textarea:focus {
    border-color: #10b981 !important;
    outline: none !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
    background-color: #ffffff !important;
}

button, .btn, a.btn {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
}

table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background: #ffffff !important;
}

th {
    background: #064e3b !important;
    color: #ecfdf5 !important;
    font-weight: 600 !important;
}

tr:nth-child(even) td { background-color: #f6faf8 !important; }
tr:hover td { background-color: #ecfdf5 !important; }

/* === FIX KOTAK UTAMA MENJADI KARTU PUTIH BENTO UI === */
.container, .wrapper, .content, .main-content, .form-container, .box, .panel, .card {
    background-color: #ffffff !important;
    background: #ffffff !important;
    color: #0f2922 !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 10px 30px rgba(6, 78, 59, 0.06) !important;
}

.main {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

label, p, span, td, li, small {
    color: #1e3a2f !important;
}

.wms-sidebar, .wms-sidebar * {
    color: inherit;
}
.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }
.wms-sidebar nav a { color: #d1fae5 !important; }
.wms-sidebar nav a.active, .wms-sidebar nav a:hover { color: #ffffff !important; }
.wms-sidebar nav a.logout { color: #fca5a5 !important; }

a[href*="dashboard"], a[href*="index"], .back-link {
    color: #059669 !important;
    font-weight: 600 !important;
}

th, th * {
    color: #ecfdf5 !important;
}

button, button *, .btn, .btn * {
    color: #ffffff !important;
}

/* === FIX SIDEBAR HIJAU HUTAN SERAGAM (FOTO 2) === */
.wms-sidebar, aside.wms-sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    background-color: #064e3b !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
}

.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }

.wms-sidebar nav a {
    background: transparent !important;
    color: #d1fae5 !important;
    border: none !important;
    border-radius: 14px !important;
}

.wms-sidebar nav a[href="../index.php"] {
    background: rgba(2, 44, 34, 0.65) !important;
    border: 1px solid rgba(110, 231, 183, 0.3) !important;
    color: #ecfdf5 !important;
}

.wms-sidebar nav a:hover,
.wms-sidebar nav a[href="../index.php"]:hover {
    background: rgba(52, 211, 153, 0.18) !important;
    color: #ffffff !important;
}

.wms-sidebar nav a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}

.wms-sidebar nav a.logout {
    color: #fca5a5 !important;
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
