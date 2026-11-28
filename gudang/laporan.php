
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

