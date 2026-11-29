
<?php
require_once 'auth.php';
require_once 'koneksi.php';

// Mengambil ringkasan inventaris
$sql_ringkasan = "
    SELECT
        COUNT(*) AS total_barang,
        COALESCE(SUM(stok), 0) AS total_stok,
        COUNT(DISTINCT kategori) AS total_kategori,
        COALESCE(
            SUM(CASE WHEN kondisi = 'Rusak' THEN stok ELSE 0 END),
            0
        ) AS stok_rusak
    FROM barang
";

$ringkasan = $koneksi->query($sql_ringkasan)->fetch_assoc();

// Mengambil seluruh data inventaris
$sql_barang = "
    SELECT *
    FROM barang
    ORDER BY kategori ASC, nama_barang ASC
";

$result = $koneksi->query($sql_barang);

function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Inventaris - Warehouse TKJ</title>

<style>
.laporan-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.laporan-header h1 {
    color: #f1f5f9;
    font-size: 28px;
    margin: 0 0 8px;
}

.laporan-header p {
    color: #94a3b8;
    margin: 0;
}

.laporan-cetak {
    background: linear-gradient(135deg, #7c3aed, #5b21b6);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.laporan-cetak:hover {
    background: linear-gradient(135deg, #8b5cf6, #6d28d9);
}

.laporan-cards {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.laporan-card {
    background: #151f36;
    border: 1px solid #263653;
    padding: 22px;
    border-radius: 13px;
    box-shadow: 0 8px 25px rgba(0,0,0,.15);
}

.laporan-card p {
    color: #94a3b8;
    margin: 0 0 12px;
    font-size: 14px;
}

.laporan-card h2 {
    color: #c4b5fd;
    font-size: 29px;
    margin: 0;
}

.laporan-panel {
    background: #151f36;
    border: 1px solid #263653;
    padding: 24px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
}

.laporan-panel h2 {
    color: #f1f5f9;
    margin-top: 0;
    font-size: 20px;
}

.laporan-table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 9px;
}

.laporan-table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
    margin-top: 15px;
    background: #111b30;
}

.laporan-table th,
.laporan-table td {
    padding: 13px;
    border-bottom: 1px solid #263653;
    text-align: left;
    color: #dbe4f0;
}

.laporan-table th {
    background: #202e4b;
    color: #c4b5fd;
    white-space: nowrap;
}

.laporan-table tbody tr:hover {
    background: #1b2943;
}

.laporan-table tbody tr:last-child td {
    border-bottom: none;
}

.laporan-status {
    display: inline-block;
    background: #123c35;
    color: #86efac;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    white-space: nowrap;
}

.laporan-status.rusak {
    background: #451e2a;
    color: #fca5a5;
}

.laporan-kosong {
    text-align: center !important;
    color: #94a3b8 !important;
    padding: 25px !important;
}

.laporan-footer {
    margin-top: 22px;
    color: #64748b;
    font-size: 13px;
}

@media (max-width: 1000px) {
    .laporan-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .laporan-cards {
        grid-template-columns: 1fr;
    }

    .laporan-panel {
        padding: 16px;
    }

    .laporan-header h1 {
        font-size: 23px;
    }
}

@media print {
    body {
        background: white !important;
        color: black !important;
        padding: 0 !important;
    }

    .wms-menu,
    .no-print {
        display: none !important;
    }

    .laporan-header h1,
    .laporan-header p,
    .laporan-panel h2,
    .laporan-card p,
    .laporan-card h2,
    .laporan-table th,
    .laporan-table td,
    .laporan-footer {
        color: black !important;
    }

    .laporan-card,
    .laporan-panel {
        background: white !important;
        box-shadow: none !important;
        border: 1px solid #ccc !important;
        break-inside: avoid;
    }

    .laporan-table th {
        background: #eee !important;
    }

    .laporan-table {
        background: white !important;
    }

    .laporan-table td {
        border-bottom: 1px solid #ccc !important;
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

<?php include 'menu.php'; ?>

<main class="main">
<div class="container">

    <div class="laporan-header">
        <div>
            <h1>Laporan Inventaris Barang</h1>
            <p>Warehouse Management System Laboratorium TKJ</p>
        </div>

        <button class="laporan-cetak no-print"
                onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <section class="laporan-cards">

        <div class="laporan-card">
            <p>Jenis Barang</p>
            <h2><?= (int) $ringkasan['total_barang'] ?></h2>
        </div>

        <div class="laporan-card">
            <p>Total Stok</p>
            <h2><?= (int) $ringkasan['total_stok'] ?></h2>
        </div>

        <div class="laporan-card">
            <p>Kategori</p>
            <h2><?= (int) $ringkasan['total_kategori'] ?></h2>
        </div>

        <div class="laporan-card">
            <p>Stok Barang Rusak</p>
            <h2><?= (int) $ringkasan['stok_rusak'] ?></h2>
        </div>

    </section>

    <section class="laporan-panel">

        <h2>Daftar Inventaris Laboratorium TKJ</h2>

        <div class="laporan-table-wrap">
            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= e($row['kode_barang']) ?></td>
                        <td><?= e($row['nama_barang']) ?></td>
                        <td><?= e($row['kategori']) ?></td>
                        <td><?= (int) $row['stok'] ?></td>
                        <td><?= e($row['satuan']) ?></td>

                        <td>
                            <span class="laporan-status <?= $row['kondisi'] === 'Rusak' ? 'rusak' : '' ?>">
                                <?= e($row['kondisi']) ?>
                            </span>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="laporan-kosong">
                            Belum ada data inventaris.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>

    </section>

    <div class="laporan-footer">
        Laporan dibuat oleh Warehouse Management System TKJ.
    </div>

</div>
</main>

</body>
</html>

