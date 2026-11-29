
<?php
require_once 'auth.php';
require_once 'koneksi.php';

// Mengambil riwayat transaksi beserta nama barang
$sql = "SELECT
            transaksi_barang.id,
            barang.kode_barang,
            barang.nama_barang,
            barang.satuan,
            transaksi_barang.jenis,
            transaksi_barang.jumlah,
            transaksi_barang.tanggal_transaksi,
            transaksi_barang.keterangan
        FROM transaksi_barang
        INNER JOIN barang
        ON transaksi_barang.barang_id = barang.id
        ORDER BY transaksi_barang.id DESC";

$result = $koneksi->query($sql);

function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Riwayat Transaksi - Warehouse TKJ</title>

<style>
.riwayat-header {
    margin-bottom: 24px;
}

.riwayat-header h1 {
    color: #f1f5f9;
    font-size: 28px;
    margin: 0 0 8px;
}

.riwayat-header p {
    color: #94a3b8;
    margin: 0;
}

.riwayat-panel {
    background: #151f36;
    border: 1px solid #263653;
    padding: 24px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
}

.riwayat-panel h2 {
    color: #f1f5f9;
    margin-top: 0;
    font-size: 20px;
}

.riwayat-table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 9px;
}

.riwayat-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    background: #111b30;
    margin-top: 18px;
}

.riwayat-table th,
.riwayat-table td {
    padding: 14px;
    border-bottom: 1px solid #263653;
    text-align: left;
    color: #dbe4f0;
}

.riwayat-table th {
    background: #202e4b;
    color: #c4b5fd;
    font-weight: 600;
    white-space: nowrap;
}

.riwayat-table tbody tr:hover {
    background: #1b2943;
}

.riwayat-table tbody tr:last-child td {
    border-bottom: none;
}

.jenis-transaksi {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.masuk {
    background: #123c35;
    color: #86efac;
}

.keluar {
    background: #451e2a;
    color: #fca5a5;
}

.kosong {
    text-align: center;
    padding: 30px !important;
    color: #94a3b8 !important;
}

@media (max-width: 768px) {
    .riwayat-panel {
        padding: 16px;
    }

    .riwayat-header h1 {
        font-size: 23px;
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

    <div class="riwayat-header">
        <h1>Riwayat Transaksi</h1>
        <p>Catatan seluruh barang masuk dan barang keluar Laboratorium TKJ.</p>
    </div>

    <section class="riwayat-panel">

        <h2>Daftar Transaksi Barang</h2>

        <div class="riwayat-table-wrap">

            <table class="riwayat-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jenis Transaksi</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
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

                        <td>
                            <?php if ($row['jenis'] === 'masuk'): ?>
                                <span class="jenis-transaksi masuk">
                                    Barang Masuk
                                </span>
                            <?php else: ?>
                                <span class="jenis-transaksi keluar">
                                    Barang Keluar
                                </span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= (int) $row['jumlah'] ?>
                            <?= e($row['satuan']) ?>
                        </td>

                        <td><?= e($row['tanggal_transaksi']) ?></td>

                        <td><?= e($row['keterangan'] ?? '-') ?></td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="kosong">
                            Belum ada transaksi.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>
</main>

</body>
</html>

