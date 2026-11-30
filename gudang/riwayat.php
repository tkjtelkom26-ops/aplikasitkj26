<?php
require_once 'auth.php';
require_once 'koneksi.php';

$sql = "SELECT transaksi_barang.id, barang.kode_barang, barang.nama_barang,
        barang.satuan, transaksi_barang.jenis, transaksi_barang.jumlah,
        transaksi_barang.tanggal_transaksi, transaksi_barang.keterangan
        FROM transaksi_barang
        INNER JOIN barang ON transaksi_barang.barang_id = barang.id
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
.box-title{margin:0 0 4px;font-size:19px;font-weight:800;color:#064e3b}
.box-sub{margin:0 0 16px;font-size:13px;color:#5b7a6c}
.tbl{overflow-x:auto}
.tbl table{width:100%;min-width:850px;border-collapse:collapse}
.tbl th{background:#064e3b;color:#ecfdf5;font-size:12px;text-transform:uppercase;letter-spacing:.5px;padding:13px 14px;text-align:left;white-space:nowrap}
.tbl th:first-child{border-radius:12px 0 0 12px}
.tbl th:last-child{border-radius:0 12px 12px 0}
.tbl td{padding:12px 14px;color:#1e3a2f;border-bottom:1px solid #e3efe8;font-size:14px;vertical-align:middle}
.tbl tbody tr:hover td{background:#ecfdf5}
.jenis{display:inline-block;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}
.jenis.masuk{background:#d1fae5;color:#065f46}
.jenis.keluar{background:#fee2e2;color:#b91c1c}
.kosong{text-align:center;padding:28px;color:#5b7a6c}
</style>
</head>
<body>
<?php include 'menu.php'; ?>
<main class="wms-wrap">
  <section class="wms-hero">
    <div>
      <h1>RIWAYAT TRANSAKSI</h1>
      <p>Catatan seluruh barang masuk dan keluar Laboratorium TKJ<b>Pantau arus barang dari waktu ke waktu</b></p>
    </div>
    <div class="art">🧾</div>
  </section>
  <nav class="wms-short">
    <a href="index.php"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php"><i>📤</i>Barang Keluar</a>
    <a href="riwayat.php" class="on"><i>🧾</i>Riwayat</a>
  </nav>
  <section class="wms-box">
    <h2 class="box-title">Daftar Transaksi Barang</h2>
    <p class="box-sub">Transaksi terbaru tampil paling atas</p>
    <div class="tbl">
      <table>
        <thead>
          <tr>
            <th>No</th><th>Kode Barang</th><th>Nama Barang</th><th>Jenis Transaksi</th>
            <th>Jumlah</th><th>Tanggal</th><th>Keterangan</th>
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
                <span class="jenis masuk">Barang Masuk</span>
              <?php else: ?>
                <span class="jenis keluar">Barang Keluar</span>
              <?php endif; ?>
            </td>
            <td><?= (int) $row['jumlah'] ?> <?= e($row['satuan']) ?></td>
            <td><?= e($row['tanggal_transaksi']) ?></td>
            <td><?= e($row['keterangan'] ?? '-') ?></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="kosong">Belum ada transaksi.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
</body>
</html>
