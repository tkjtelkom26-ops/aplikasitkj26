<?php
require_once 'auth.php';
require_once 'koneksi.php';

$sql = "SELECT
    COUNT(*) AS total_barang,
    COALESCE(SUM(stok), 0) AS total_stok,
    COUNT(DISTINCT kategori) AS total_kategori,
    COALESCE(SUM(CASE WHEN kondisi = 'Rusak' THEN 1 ELSE 0 END), 0) AS barang_rusak
    FROM barang";
$hasil = $koneksi->query($sql);
$statistik = $hasil->fetch_assoc();

$barang = $koneksi->query("SELECT * FROM barang ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Warehouse TKJ</title>
<style>
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:22px}
.stat{background:#fff;border:1px solid #d8e8df;border-radius:20px;box-shadow:0 8px 24px rgba(6,78,59,.05);padding:20px}
.stat i{width:46px;height:46px;border-radius:50%;background:#ecfdf5;display:grid;place-items:center;font-size:22px;font-style:normal;margin-bottom:14px}
.stat-label{color:#5b7a6c;font-size:14px}
.stat-num{font-size:30px;font-weight:800;color:#064e3b;margin-top:4px}
.box-title{margin:0;font-size:19px;font-weight:800;color:#064e3b}
.box-sub{margin:6px 0 18px;font-size:13px;color:#5b7a6c}
.tbl{overflow-x:auto}
.tbl table{width:100%;min-width:620px;border-collapse:collapse}
.tbl th{background:#064e3b;color:#ecfdf5;font-size:12px;text-transform:uppercase;letter-spacing:.5px;padding:14px 16px;text-align:left}
.tbl th:first-child{border-radius:12px 0 0 12px}
.tbl th:last-child{border-radius:0 12px 12px 0}
.tbl td{padding:14px 16px;color:#1e3a2f;border-bottom:1px solid #e3efe8;font-size:14px}
.tbl tbody tr:hover td{background:#ecfdf5}
.kode{color:#059669;font-weight:700}
.status{display:inline-block;background:#d1fae5;color:#065f46;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700}
.status.rusak{background:#fee2e2;color:#b91c1c}
.empty{text-align:center;padding:30px;color:#5b7a6c}
@media (max-width:900px){.stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="wms-wrap">

  <section class="wms-hero">
    <div>
      <h1>DASHBOARD</h1>
      <p>Selamat datang di Warehouse Management System TKJ<b>Pantau stok laboratorium dengan cepat</b></p>
    </div>
    <div class="art">📊</div>
  </section>

  <nav class="wms-short">
    <a href="index.php"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php"><i>📤</i>Barang Keluar</a>
    <a href="barang_rusak.php"><i>⚠️</i>Barang Rusak</a>
  </nav>

  <section class="stats">
    <div class="stat"><i>📦</i><div class="stat-label">Jenis Barang</div><div class="stat-num"><?= (int)$statistik['total_barang'] ?></div></div>
    <div class="stat"><i>🗃️</i><div class="stat-label">Total Stok</div><div class="stat-num"><?= (int)$statistik['total_stok'] ?></div></div>
    <div class="stat"><i>📂</i><div class="stat-label">Kategori Barang</div><div class="stat-num"><?= (int)$statistik['total_kategori'] ?></div></div>
    <div class="stat"><i>⚠️</i><div class="stat-label">Barang Rusak</div><div class="stat-num"><?= (int)$statistik['barang_rusak'] ?></div></div>
  </section>

  <section class="wms-box">
    <h2 class="box-title">Daftar Inventaris Barang</h2>
    <div class="box-sub">Informasi persediaan barang laboratorium TKJ</div>

    <div class="tbl">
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
            <td class="kode"><?= htmlspecialchars($row['kode_barang']) ?></td>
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
        <?php else : ?>
          <tr><td colspan="5" class="empty">Belum ada data inventaris barang.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</main>

</body>
</html>
