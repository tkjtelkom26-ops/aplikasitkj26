1<?php include 'menu.php'; ?>
<?php
require_once 'koneksi.php';

// Mengambil ringkasan data inventaris
$sql = "SELECT
    COUNT(*) AS total_barang,
    COALESCE(SUM(stok), 0) AS total_stok,
    COUNT(DISTINCT kategori) AS total_kategori,
    COALESCE(SUM(CASE
        WHEN kondisi = 'Rusak' THEN 1
        ELSE 0
    END), 0) AS barang_rusak
    FROM barang";

$hasil = $koneksi->query($sql);
$statistik = $hasil->fetch_assoc();

// Mengambil daftar barang
$barang = $koneksi->query(
    "SELECT * FROM barang ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Warehouse TKJ</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.sidebar {
    position: fixed;
    width: 240px;
    height: 100vh;
    background: #172554;
    color: white;
    padding: 25px 18px;
}

.logo {
    font-size: 21px;
    font-weight: bold;
    margin-bottom: 40px;
}

.logo span {
    color: #60a5fa;
}

.menu-title {
    color: #94a3b8;
    font-size: 12px;
    margin: 25px 10px 12px;
}

.menu a {
    display: block;
    padding: 13px;
    margin-bottom: 7px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
}

.menu a.active {
    background: #2563eb;
    color: white;
}

.menu a:hover {
    background: #1e40af;
    color: white;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    font-size: 27px;
    margin: 0;
}

.header p {
    color: #64748b;
}

.admin {
    background: white;
    padding: 12px 18px;
    border-radius: 10px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 2px 8px #00000008;
}

.card p {
    color: #64748b;
    margin: 0 0 12px;
}

.card h2 {
    font-size: 28px;
    margin: 0;
    color: #1e3a8a;
}

.card .icon {
    font-size: 27px;
    margin-bottom: 12px;
}

.panel {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 2px 8px #00000008;
}

.panel h2 {
    margin-top: 0;
    font-size: 19px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}

th {
    background: #eff6ff;
    color: #1e3a8a;
}

.status {
    background: #dcfce7;
    color: #166534;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.status.rusak {
    background: #fee2e2;
    color: #991b1b;
}

@media (max-width: 900px) {
    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
    }

    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .sidebar {
        position: static;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .panel {
        overflow-x: auto;
    }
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
</head>

<body>

<aside class="sidebar">

    <div class="logo">WAREHOUSE <span>TKJ</span></div>

    <div class="menu-title">MENU UTAMA</div>

    <nav class="menu">
        <a href="dashboard.php" class="active">▦ Dashboard</a>
        <a href="index.php">▤ Data Barang</a>
    </nav>

    <div class="menu-title">MANAJEMEN GUDANG</div>

    <nav class="menu">
        <a href="#barang-masuk">＋ Barang Masuk</a>
        <a href="#barang-keluar">－ Barang Keluar</a>
        <a href="#barang-rusak">⚠ Barang Rusak</a>
    </nav>

    <div class="menu-title">LAINNYA</div>

    <nav class="menu">
        <a href="#laporan">▥ Laporan</a>
        <a href="#pengguna">♙ Pengguna</a>
    </nav>

</aside>

<main class="main">

    <header class="header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang di Warehouse Management System TKJ</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <section class="cards">

        <div class="card">
            <div class="icon">📦</div>
            <p>Jenis Barang</p>
            <h2><?= $statistik['total_barang'] ?></h2>
        </div>

        <div class="card">
            <div class="icon">🗃️</div>
            <p>Total Stok</p>
            <h2><?= $statistik['total_stok'] ?></h2>
        </div>

        <div class="card">
            <div class="icon">📂</div>
            <p>Kategori Barang</p>
            <h2><?= $statistik['total_kategori'] ?></h2>
        </div>

        <div class="card">
            <div class="icon">⚠️</div>
            <p>Barang Rusak</p>
            <h2><?= $statistik['barang_rusak'] ?></h2>
        </div>

    </section>

    <section class="panel">

        <h2>Daftar Inventaris Barang</h2>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($row = $barang->fetch_assoc()) : ?>

                <tr>
                    <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['stok']) ?> <?= htmlspecialchars($row['satuan']) ?></td>
                    <td>
                        <span class="status <?= $row['kondisi'] === 'Rusak' ? 'rusak' : '' ?>">
                            <?= htmlspecialchars($row['kondisi']) ?>
                        </span>
                    </td>
                </tr>

            <?php endwhile; ?>

            </tbody>
        </table>

    </section>

</main>

</body>
</html>
