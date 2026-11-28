
<?php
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Riwayat Transaksi - Warehouse TKJ</title>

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

.panel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    overflow-x: auto;
}

h1 {
    color: #1e3a8a;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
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

.masuk {
    background: #dcfce7;
    color: #166534;
    padding: 6px 10px;
    border-radius: 6px;
}

.keluar {
    background: #fee2e2;
    color: #991b1b;
    padding: 6px 10px;
    border-radius: 6px;
}

.kosong {
    text-align: center;
    padding: 25px;
    color: #64748b;
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container">

    <div class="panel">

        <h1>Riwayat Transaksi</h1>

        <p>Catatan seluruh barang masuk dan barang keluar Laboratorium TKJ.</p>

        <table>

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
                        <?php if ($row['jenis'] === 'masuk'): ?>
                            <span class="masuk">Barang Masuk</span>
                        <?php else: ?>
                            <span class="keluar">Barang Keluar</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?= (int)$row['jumlah'] ?>
                        <?= htmlspecialchars($row['satuan']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['tanggal_transaksi']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['keterangan'] ?? '-') ?>
                    </td>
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

</div>

</body>
</html>
