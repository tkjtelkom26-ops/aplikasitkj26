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
