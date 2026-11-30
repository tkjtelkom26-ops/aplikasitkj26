<?php
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

$pesan = '';
$ok = false;

if (isset($_GET['success'])) {
    $pesan = 'Transaksi barang keluar berhasil disimpan!';
    $ok = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $barang_id = filter_var($_POST['barang_id'] ?? '', FILTER_VALIDATE_INT);
    $jumlah    = filter_var($_POST['jumlah'] ?? '', FILTER_VALIDATE_INT);
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (
        !$barang_id || $barang_id < 1 ||
        $jumlah === false || $jumlah < 1 ||
        strlen($keterangan) > 255
    ) {
        $pesan = 'Data transaksi tidak valid.';
    } else {

        try {
            $koneksi->begin_transaction();

            $cek = $koneksi->prepare(
                "SELECT stok FROM barang WHERE id = ? FOR UPDATE"
            );
            $cek->bind_param("i", $barang_id);
            $cek->execute();
            $hasil = $cek->get_result();
            $data = $hasil->fetch_assoc();
            $cek->close();

            if (!$data) {
                throw new Exception('Barang tidak ditemukan.');
            }

            if ($jumlah > (int)$data['stok']) {
                throw new Exception('Stok tidak mencukupi!');
            }

            $update = $koneksi->prepare(
                "UPDATE barang SET stok = stok - ? WHERE id = ?"
            );
            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            $insert = $koneksi->prepare(
                "INSERT INTO transaksi_barang
                (barang_id, jenis, jumlah, keterangan)
                VALUES (?, 'keluar', ?, ?)"
            );
            $insert->bind_param("iis", $barang_id, $jumlah, $keterangan);
            $insert->execute();
            $insert->close();

            $koneksi->commit();

            header("Location: barang_keluar.php?success=1");
            exit;

        } catch (Throwable $e) {
            $koneksi->rollback();
            $pesan = $e->getMessage();
        }
    }
}

$daftar_barang = $koneksi->query(
    "SELECT id, kode_barang, nama_barang, stok, satuan
     FROM barang ORDER BY nama_barang ASC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Barang Keluar - Warehouse TKJ</title>
<style>
.form-title{margin:0 0 6px;text-align:center;font-size:20px;font-weight:800;color:#064e3b}
.pesan{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;padding:12px 16px;border-radius:12px;margin:12px 0 0;line-height:1.5;font-size:14px;font-weight:600}
.pesan.err{background:#fee2e2;color:#b91c1c;border-color:#fca5a5}
.lbl{display:block;font-weight:700;font-size:14px;margin:18px 0 8px;color:#064e3b}
.fld{width:100%;border:1.5px solid #cde0d5;border-radius:12px;padding:12px 16px;font:inherit;font-size:14px;background:#f8fbf9;color:#0f2922;outline:none}
.fld:focus{border-color:#10b981;background:#fff;box-shadow:0 0 0 4px rgba(16,185,129,.15)}
textarea.fld{min-height:100px;resize:vertical}
.simpan{margin-top:24px;width:100%;border:0;border-radius:999px;padding:14px;font:inherit;font-weight:700;font-size:15px;color:#fff;cursor:pointer;background:linear-gradient(90deg,#10b981,#059669);box-shadow:0 8px 18px rgba(16,185,129,.35)}
.simpan:hover{filter:brightness(1.06)}
.band{background:linear-gradient(120deg,#10b981,#059669);color:#fff;margin:34px 0 0;padding:26px 28px 66px;border-radius:6px}
.band h2{margin:0;font-size:22px;font-weight:600;color:#fff}
.band p{margin:8px 0 0;font-size:15px;color:#fff}
.menu-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:-42px 16px 0}
.menu-item{background:#fff;border:1px solid #d8e8df;border-radius:16px;padding:16px;box-shadow:0 6px 18px rgba(6,78,59,.1);display:flex;flex-direction:column;gap:6px;min-height:118px;text-decoration:none}
.menu-item i{font-size:28px;font-style:normal}
.menu-item b{font-size:15px;color:#064e3b}
.menu-item em{font-style:normal;font-size:12px;color:#5b7a6c}
.menu-item u{margin-top:auto;align-self:flex-start;text-decoration:none;background:linear-gradient(90deg,#10b981,#059669);color:#fff;border-radius:999px;padding:6px 18px;font-size:12px;font-weight:700}
@media (max-width:720px){.menu-grid{grid-template-columns:repeat(2,1fr);margin:-42px 8px 0}}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="wms-wrap">

  <section class="wms-hero">
    <div>
      <h1>BARANG KELUAR</h1>
      <p>Warehouse Management System TKJ<b>Catat pengeluaran stok dengan cepat</b></p>
    </div>
    <div class="art">📤</div>
  </section>

  <nav class="wms-short">
    <a href="dashboard.php"><i>▦</i>Dashboard</a>
    <a href="index.php"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php" class="on"><i>📤</i>Barang Keluar</a>
  </nav>

  <section class="wms-box">
    <h2 class="form-title">Form Barang Keluar</h2>

    <?php if ($pesan !== ''): ?>
        <div class="pesan <?= $ok ? '' : 'err' ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label class="lbl" for="barang_id">Pilih Barang</label>
      <select class="fld" id="barang_id" name="barang_id" required>
        <option value="">-- Pilih Barang --</option>
        <?php while ($item = $daftar_barang->fetch_assoc()): ?>
          <option value="<?= (int)$item['id'] ?>">
            <?= htmlspecialchars($item['kode_barang']) ?> -
            <?= htmlspecialchars($item['nama_barang']) ?>
            (Stok: <?= (int)$item['stok'] ?> <?= htmlspecialchars($item['satuan']) ?>)
          </option>
        <?php endwhile; ?>
      </select>

      <label class="lbl" for="jumlah">Jumlah Barang Keluar</label>
      <input class="fld" id="jumlah" type="number" name="jumlah" min="1" placeholder="Masukkan jumlah barang" required>

      <label class="lbl" for="keterangan">Keterangan</label>
      <textarea class="fld" id="keterangan" name="keterangan" maxlength="255" placeholder="Contoh: Peminjaman untuk praktik siswa"></textarea>

      <button type="submit" class="simpan">Simpan Barang Keluar</button>
    </form>
  </section>

  <section class="band">
    <h2>MENU LAINNYA</h2>
    <p>Kelola barang rusak, stok opname, dan laporan.</p>
  </section>
  <div class="menu-grid">
    <a class="menu-item" href="barang_rusak.php"><i>⚠️</i><b>Barang Rusak</b><em>Catat barang rusak</em><u>BUKA</u></a>
    <a class="menu-item" href="stock_opname.php"><i>📋</i><b>Stock Opname</b><em>Cocokkan stok fisik</em><u>BUKA</u></a>
    <a class="menu-item" href="riwayat.php"><i>🧾</i><b>Riwayat</b><em>Semua transaksi</em><u>BUKA</u></a>
    <a class="menu-item" href="laporan.php"><i>📊</i><b>Laporan</b><em>Rekap stok</em><u>BUKA</u></a>
  </div>

</main>

</body>
</html>
