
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
