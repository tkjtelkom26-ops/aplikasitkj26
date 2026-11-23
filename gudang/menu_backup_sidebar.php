<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0 !important;
    padding: 24px !important;
    background: #f1f5f9 !important;
    color: #1e293b;
    font-family: "Segoe UI", Arial, sans-serif !important;
}

.wms-header {
    max-width: 1250px;
    margin: 0 auto 28px;
    padding: 20px 25px;
    background: linear-gradient(120deg, #0f172a, #1e3a8a);
    color: white;
    border-radius: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 8px 25px #0f172a20;
}

.wms-brand {
    font-size: 22px;
    font-weight: bold;
    letter-spacing: 1px;
}

.wms-brand span {
    color: #60a5fa;
}

.wms-subtitle {
    display: block;
    color: #cbd5e1;
    font-size: 12px;
    margin-top: 5px;
    letter-spacing: 0;
    font-weight: normal;
}

.wms-nav {
    display: flex;
    gap: 7px;
    flex-wrap: wrap;
}

.wms-nav a {
    color: #dbeafe;
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 7px;
    font-size: 13px;
    transition: .2s;
}

.wms-nav a:hover {
    background: #2563eb;
    color: white;
}

.sidebar {
    display: none !important;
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

    .wms-header {
        padding: 18px;
    }

    .wms-nav a {
        font-size: 12px;
        padding: 9px;
    }
}
</style>

<header class="wms-header">

    <div class="wms-brand">
        WAREHOUSE <span>TKJ</span>

        <small class="wms-subtitle">
            Inventory Management System
        </small>
    </div>

    <nav class="wms-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data Barang</a>
        <a href="tambah_barang.php">Tambah Barang</a>
        <a href="barang_masuk.php">Barang Masuk</a>
        <a href="barang_keluar.php">Barang Keluar</a>
        <a href="riwayat.php">Riwayat</a>
        <a href="barang_rusak.php">Barang Rusak</a>
        <a href="
laporan.php">Laporan</a>
    </nav>

</header>
<style>
.wms-menu {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    background: #172554;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.wms-menu a {
    color: #e2e8f0;
    text-decoration: none;
    padding: 11px 14px;
    border-radius: 7px;
    font-size: 14px;
    font-weight: bold;
}

.wms-menu a:hover {
    background: #2563eb;
    color: white;
}

/* === TEMA ECO-FRIENDLY GEN Z (DATA BARANG & MANAJEMEN BARANG) === */
body {
    background-color: #f2f7f4 !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 50%), radial-gradient(circle at bottom left, #d1fae5 0%, transparent 45%) !important;
    color: #0f2922 !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}

.panel, .card, .box, .form-box, .table-box, [class*="card"], [class*="panel"] {
    background-color: #ffffff !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.05) !important;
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
    padding: 10px 14px !important;
}

input:focus, select:focus, textarea:focus {
    border-color: #10b981 !important;
    outline: none !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
    background-color: #ffffff !important;
}

button, .btn, input[type="submit"] {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
    cursor: pointer !important;
}

a[href*="hapus"], .btn-danger, .btn-delete {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
}

a[href*="edit"], .btn-warning, .btn-edit {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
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

<nav class="wms-menu">
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Data Barang</a>
    <a href="tambah_barang.php">Tambah Barang</a>
    <a href="barang_masuk.php">Barang Masuk</a>
    <a href="barang_keluar.php">Barang Keluar</a>
    <a href="riwayat.php">Riwayat Transaksi</a>
    <a href="barang_rusak.php">Barang Rusak</a>
    <a href="laporan.php">Laporan</a>
<a href="logout.php">Logout</a>
</nav>
