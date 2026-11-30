<?php
require_once 'auth.php';
require_once 'koneksi.php';

$sql = "SELECT * FROM barang ORDER BY id ASC";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Barang - WMS TKJ</title>
<style>
.box-head{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:18px}
.box-head h2{margin:0;font-size:20px;font-weight:800;color:#064e3b}
.btn-tambah{display:inline-block;background:linear-gradient(90deg,#10b981,#059669);color:#fff;padding:11px 22px;border-radius:999px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 8px 18px rgba(16,185,129,.3)}
.btn-tambah:hover{filter:brightness(1.06)}
.tbl{overflow-x:auto}
.tbl table{width:100%;min-width:850px;border-collapse:collapse}
.tbl th{background:#064e3b;color:#ecfdf5;font-size:12px;text-transform:uppercase;letter-spacing:.5px;padding:13px 14px;text-align:left;white-space:nowrap}
.tbl th:first-child{border-radius:12px 0 0 12px}
.tbl th:last-child{border-radius:0 12px 12px 0}
.tbl td{padding:12px 14px;color:#1e3a2f;border-bottom:1px solid #e3efe8;font-size:14px;vertical-align:middle}
.tbl tbody tr:hover td{background:#ecfdf5}
.kondisi{display:inline-block;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;background:#d1fae5;color:#065f46}
.kondisi.rusak{background:#fee2e2;color:#b91c1c}
.aksi{display:flex;align-items:center;gap:8px}
.aksi form{margin:0}
.btn-edit,.btn-hapus{border:0;border-radius:999px;padding:7px 16px;font:inherit;font-size:12px;font-weight:700;color:#fff;cursor:pointer;text-decoration:none;display:inline-block}
.btn-edit{background:#f59e0b}
.btn-hapus{background:#ef4444}
.btn-edit:hover,.btn-hapus:hover{filter:brightness(1.08)}
.kosong{text-align:center;padding:28px;color:#5b7a6c}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="wms-wrap">

  <section class="wms-hero">
    <div>
      <h1>DATA BARANG</h1>
      <p>Sistem Informasi Inventaris Laboratorium TKJ<b>Daftar semua barang dalam satu tempat</b></p>
    </div>
    <div class="art">📦</div>
  </section>

  <nav class="wms-short">
    <a href="dashboard.php"><i>▦</i>Dashboard</a>
    <a href="index.php" class="on"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php"><i>📤</i>Barang Keluar</a>
  </nav>

  <section class="wms-box">
    <div class="box-head">
      <h2>📦 Data Inventaris Barang</h2>
      <a href="tambah_barang.php" class="btn-tambah">+ Tambah Barang</a>
    </div>

    <?php if (isset($_GET["deleted"])): ?>
      <div style="background:#dcfce7;color:#065f46;border:1px solid #10b981;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:14px;font-weight:700;">
        ✅ Data barang berhasil dihapus.
      </div>
    <?php elseif (($_GET["error"] ?? "") === "relasi"): ?>
      <div style="background:#fee2e2;color:#991b1b;border:1px solid #ef4444;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:14px;font-weight:700;">
        ⚠️ Gagal menghapus: Barang tidak dapat dihapus karena masih tercatat dalam riwayat transaksi atau stock opname.
      </div>
    <?php elseif (isset($_GET["error"])): ?>
      <div style="background:#fef3c7;color:#92400e;border:1px solid #f59e0b;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:14px;font-weight:700;">
        ⚠️ Terjadi kesalahan saat memproses penghapusan data barang.
      </div>
    <?php endif; ?>

    <div class="tbl">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Kondisi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($barang = $result->fetch_assoc()) : ?>
          <tr>
            <td><?= htmlspecialchars($barang['id']) ?></td>
            <td><?= htmlspecialchars($barang['kode_barang']) ?></td>
            <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
            <td><?= htmlspecialchars($barang['kategori']) ?></td>
            <td><?= htmlspecialchars($barang['stok']) ?></td>
            <td><?= htmlspecialchars($barang['satuan']) ?></td>
            <td>
              <span class="kondisi <?= $barang['kondisi'] === 'Rusak' ? 'rusak' : '' ?>">
                <?= htmlspecialchars($barang['kondisi']) ?>
              </span>
            </td>
            <td>
              <div class="aksi">
                <a href="edit_barang.php?id=<?= (int)$barang['id'] ?>" class="btn-edit">Edit</a>
                <form action="hapus_barang.php" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                  <input type="hidden" name="id" value="<?= (int)$barang['id'] ?>">
                  <button type="submit" class="btn-hapus">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" class="kosong">Belum ada data barang.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</main>

</body>
</html>
