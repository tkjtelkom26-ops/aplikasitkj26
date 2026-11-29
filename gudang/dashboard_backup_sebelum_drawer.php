
<?php
require_once 'koneksi.php';

// Statistik inventaris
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

// Daftar barang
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
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #0b1020;
    color: #e5e7eb;
}

.main {
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 32px;
}

.header h1 {
    font-size: 30px;
    margin: 0 0 8px;
    color: #ffffff;
}

.header p {
    margin: 0;
    color: #8793ad;
    font-size: 14px;
}

.admin {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #17213a;
    border: 1px solid #293754;
    padding: 12px 18px;
    border-radius: 12px;
    color: #c7cfff;
}

.admin-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #5145cd;
    color: white;
    font-size: 18px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    position: relative;
    overflow: hidden;
    background: #141e35;
    border: 1px solid #293754;
    border-radius: 16px;
    padding: 23px;
    transition: .2s;
}

.card:hover {
    transform: translateY(-4px);
    border-color: #7564f5;
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.card-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    font-size: 23px;
}

.purple {
    background: #30265f;
}

.blue {
    background: #193b64;
}

.green {
    background: #164c43;
}

.orange {
    background: #59402a;
}

.card-label {
    color: #9aa8c2;
    font-size: 14px;
    margin-bottom: 10px;
}

.card h2 {
    color: white;
    font-size: 30px;
    margin: 0;
}

.panel {
    background: #141e35;
    border: 1px solid #293754;
    border-radius: 16px;
    padding: 25px;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
}

.panel-header h2 {
    margin: 0;
    font-size: 19px;
    color: white;
}

.panel-subtitle {
    color: #8793ad;
    font-size: 13px;
    margin-top: 6px;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

th {
    background: #1d2945;
    color: #c7cfff;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 16px;
    text-align: left;
}

td {
    padding: 16px;
    color: #d4dbea;
    border-bottom: 1px solid #293754;
    font-size: 14px;
}

tbody tr:hover {
    background: #1b2944;
}

.status {
    display: inline-block;
    background: #123d35;
    color: #57d6a2;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.status.rusak {
    background: #49232d;
    color: #ff8798;
}

.kode {
    color: #a99cff;
    font-weight: 600;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #8793ad;
}

@media (max-width: 1100px) {
    .cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 700px) {
    body {
        padding: 15px !important;
    }

    .header h1 {
        font-size: 24px;
    }

    .cards {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 16px;
    }
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<style>
body {
    background: #0b1020 !important;
    color: #e5e7eb !important;
    padding: 28px 30px 30px 265px !important;
}

.wms-sidebar {
    background: #111a31 !important;
    border-right: 1px solid #293754;
}

.wms-sidebar nav a.active {
    background: linear-gradient(100deg, #5145cd, #7564f5) !important;
    color: white !important;
}

.main {
    margin: 0 !important;
    padding: 0 !important;
}

@media (max-width: 700px) {
    body {
        padding: 15px !important;
    }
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

<main class="main">

    <header class="header">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang di Warehouse Management System TKJ</p>
        </div>

        <div class="admin">
            <div class="admin-icon">♙</div>
            <div>
                <strong>Administrator</strong>
            </div>
        </div>
    </header>

    <section class="cards">

        <div class="card">
            <div class="card-top">
                <div class="card-icon purple">📦</div>
            </div>
            <div class="card-label">Jenis Barang</div>
            <h2><?= $statistik['total_barang'] ?></h2>
        </div>

        <div class="card">
            <div class="card-top">
                <div class="card-icon blue">🗃️</div>
            </div>
            <div class="card-label">Total Stok</div>
            <h2><?= $statistik['total_stok'] ?></h2>
        </div>

        <div class="card">
            <div class="card-top">
                <div class="card-icon green">📂</div>
            </div>
            <div class="card-label">Kategori Barang</div>
            <h2><?= $statistik['total_kategori'] ?></h2>
        </div>

        <div class="card">
            <div class="card-top">
                <div class="card-icon orange">⚠️</div>
            </div>
            <div class="card-label">Barang Rusak</div>
            <h2><?= $statistik['barang_rusak'] ?></h2>
        </div>

    </section>

    <section class="panel">

        <div class="panel-header">
            <div>
                <h2>Daftar Inventaris Barang</h2>
                <div class="panel-subtitle">
                    Informasi persediaan barang laboratorium TKJ
                </div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($barang && $barang->num_rows > 0) : ?>

                    <?php while ($row = $barang->fetch_assoc()) : ?>

                    <tr>
                        <td class="kode">
                            <?= htmlspecialchars($row['kode_barang']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_barang']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['kategori']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['stok']) ?>
                            <?= htmlspecialchars($row['satuan']) ?>
                        </td>

                        <td>
                            <span class="status <?= $row['kondisi'] === 'Rusak' ? 'rusak' : '' ?>">
                                <?= htmlspecialchars($row['kondisi']) ?>
                            </span>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data inventaris barang.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</main>

</body>
</html>
