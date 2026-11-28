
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

