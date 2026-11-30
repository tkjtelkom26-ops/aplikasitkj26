<?php
require_once 'auth.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

$pesan = '';
$ok = false;

if (isset($_GET['success'])) {
    $pesan = 'Laporan barang rusak berhasil disimpan!';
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
        $pesan = 'Data tidak valid. Periksa kembali formulir.';
    } else {
        try {
            $koneksi->begin_transaction();

            $cek = $koneksi->prepare(
                "SELECT stok FROM barang WHERE id = ? FOR UPDATE"
            );
            $cek->bind_param("i", $barang_id);
            $cek->execute();
            $data = $cek->get_result()->fetch_assoc();
            $cek->close();

            if (!$data) {
                throw new Exception('Barang tidak ditemukan.');
            }

            if ($jumlah > (int)$data['stok']) {
                throw new Exception('Stok tidak mencukupi.');
            }

            $update = $koneksi->prepare(
                "UPDATE barang SET stok = stok - ? WHERE id = ?"
            );
            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            $insert = $koneksi->prepare(
                "INSERT INTO laporan_barang_rusak
                (barang_id, jumlah, keterangan)
                VALUES (?, ?, ?)"
            );
            $insert->bind_param("iis", $barang_id, $jumlah, $keterangan);
            $insert->execute();
            $insert->close();

            $koneksi->commit();

            header("Location: barang_rusak.php?success=1");
            exit;

        } catch (Throwable $e) {
            $koneksi->rollback();
            $pesan = $e->getMessage();
        }
    }
}

$daftar = $koneksi->query(
    "SELECT id, kode_barang, nama_barang, stok, satuan
     FROM barang ORDER BY nama_barang"
);

$riwayat = $koneksi->query(
    "SELECT r.*, b.kode_barang, b.nama_barang
     FROM laporan_barang_rusak r
     INNER JOIN barang b ON r.barang_id = b.id
     ORDER BY r.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Barang Rusak - Warehouse TKJ</title>
<style>
.form-title{margin:0 0 6px;text-align:center;font-size:20px;font-weight:800;color:#064e3b}
.box-title{margin:0 0 16px;font-size:19px;font-weight:800;color:#064e3b}
.gap{margin-top:22px}
.pesan{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0;padding:12px 16px;border-radius:12px;margin:12px 0 0;line-height:1.5;font-size:14px;font-weight:600}
.pesan.err{background:#fee2e2;color:#b91c1c;border-color:#fca5a5}
.lbl{display:block;font-weight:700;font-size:14px;margin:18px 0 8px;color:#064e3b}
.fld{width:100%;border:1.5px solid #cde0d5;border-radius:12px;padding:12px 16px;font:inherit;font-size:14px;background:#f8fbf9;color:#0f2922;outline:none}
.fld:focus{border-color:#10b981;background:#fff;box-shadow:0 0 0 4px rgba(16,185,129,.15)}
textarea.fld{min-height:100px;resize:vertical}
.simpan{margin-top:24px;width:100%;border:0;border-radius:999px;padding:14px;font:inherit;font-weight:700;font-size:15px;color:#fff;cursor:pointer;background:linear-gradient(90deg,#10b981,#059669);box-shadow:0 8px 18px rgba(16,185,129,.35)}
.simpan:hover{filter:brightness(1.06)}
.tbl{overflow-x:auto}
.tbl table{width:100%;min-width:750px;border-collapse:collapse}
.tbl th{background:#064e3b;color:#ecfdf5;font-size:12px;text-transform:uppercase;letter-spacing:.5px;padding:13px 14px;text-align:left;white-space:nowrap}
.tbl th:first-child{border-radius:12px 0 0 12px}
.tbl th:last-child{border-radius:0 12px 12px 0}
.tbl td{padding:12px 14px;color:#1e3a2f;border-bottom:1px solid #e3efe8;font-size:14px;vertical-align:middle}
.tbl tbody tr:hover td{background:#ecfdf5}
.badge{display:inline-block;background:#fef3c7;color:#92400e;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700}
.kosong{text-align:center;padding:28px;color:#5b7a6c}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="wms-wrap">

  <section class="wms-hero">
    <div>
      <h1>BARANG RUSAK</h1>
      <p>Inventaris Laboratorium TKJ<b>Laporkan kerusakan dan pantau riwayatnya</b></p>
    </div>
    <div class="art">⚠️</div>
  </section>

  <nav class="wms-short">
    <a href="index.php"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php"><i>📤</i>Barang Keluar</a>
    <a href="barang_rusak.php" class="on"><i>⚠️</i>Barang Rusak</a>
  </nav>

  <section class="wms-box">
    <h2 class="form-title">Formulir Barang Rusak</h2>

    <?php if ($pesan !== ''): ?>
        <div class="pesan <?= $ok ? '' : 'err' ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label class="lbl" for="barang_id">Pilih Barang</label>
      <select class="fld" id="barang_id" name="barang_id" required>
        <option value="">-- Pilih Barang --</option>
        <?php while ($item = $daftar->fetch_assoc()): ?>
          <option value="<?= (int)$item['id'] ?>">
            <?= htmlspecialchars($item['nama_barang']) ?>
            (Stok: <?= (int)$item['stok'] ?> <?= htmlspecialchars($item['satuan']) ?>)
          </option>
        <?php endwhile; ?>
      </select>

      <label class="lbl" for="jumlah">Jumlah Barang Rusak</label>
      <input class="fld" id="jumlah" type="number" name="jumlah" min="1" placeholder="Masukkan jumlah barang rusak" required>

      <label class="lbl" for="keterangan">Keterangan Kerusakan</label>
      <textarea class="fld" id="keterangan" name="keterangan" maxlength="255" placeholder="Contoh: Perangkat tidak dapat menyala"></textarea>

      <button type="submit" class="simpan">Simpan Laporan Kerusakan</button>
    </form>
  </section>

  <section class="wms-box gap">
    <h2 class="box-title">📋 Riwayat Barang Rusak</h2>
    <div class="tbl">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php $no = 1; ?>
        <?php if ($riwayat && $riwayat->num_rows > 0): ?>
          <?php while ($row = $riwayat->fetch_assoc()): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_barang']) ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= (int)$row['jumlah'] ?></td>
            <td><?= htmlspecialchars($row['tanggal_rusak']) ?></td>
            <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
            <td><span class="badge"><?= htmlspecialchars($row['status']) ?></span></td>
          </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" class="kosong">Belum ada laporan barang rusak.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</main>

</body>
</html>
