
<?php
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Laporan Inventaris - Warehouse TKJ</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
    margin: 0;
    padding: 25px;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

h1 {
    color: #1e3a8a;
}

.header p {
    color: #64748b;
}

button {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 7px;
    cursor: pointer;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 25px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
}

.card p {
    color: #64748b;
}

.card h2 {
    color: #1e3a8a;
    font-size: 27px;
}

.panel {
    background: white;
    padding: 22px;
    border-radius: 10px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
    text-align: left;
}

th {
    background: #1e3a8a;
    color: white;
}

.status {
    background: #dcfce7;
    color: #166534;
    padding: 6px 10px;
    border-radius: 6px;
}

.rusak {
    background: #fee2e2;
    color: #991b1b;
}

.footer {
    margin-top: 25px;
    color: #64748b;
    font-size: 13px;
}

@media (max-width: 800px) {
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .wms-menu,
    .no-print {
        display: none !important;
    }

    .panel, .card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container">

    <div class="header">
        <div>
            <h1>Laporan Inventaris Barang</h1>
            <p>Warehouse Management System Laboratorium TKJ</p>
        </div>

        <button class="no-print" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <section class="cards">

        <div class="card">
            <p>Jenis Barang</p>
            <h2><?= (int)$ringkasan['total_barang'] ?></h2>
        </div>

        <div class="card">
            <p>Total Stok</p>
            <h2><?= (int)$ringkasan['total_stok'] ?></h2>
        </div>

        <div class="card">
            <p>Kategori</p>
            <h2><?= (int)$ringkasan['total_kategori'] ?></h2>
        </div>

        <div class="card">
            <p>Stok Barang Rusak</p>
            <h2><?= (int)$ringkasan['stok_rusak'] ?></h2>
        </div>

    </section>

    <section class="panel">

        <h2>Daftar Inventaris Laboratorium TKJ</h2>

        <table>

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

            <?php if ($result->num_rows > 0): ?>

                <?php $no = 1; ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($row['kode_barang']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_barang']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['kategori']) ?>
                    </td>

                    <td>
                        <?= (int)$row['stok'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['satuan']) ?>
                    </td>

                    <td>
                        <span class="status <?= $row['kondisi'] === 'Rusak' ? 'rusak' : '' ?>">
                            <?= htmlspecialchars($row['kondisi']) ?>
                        </span>
                    </td>
                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" style="text-align:center">
                        Belum ada data inventaris.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </section>

    <div class="footer">
        Laporan dibuat oleh Warehouse Management System TKJ.
    </div>

</div>

</body>
</html>

