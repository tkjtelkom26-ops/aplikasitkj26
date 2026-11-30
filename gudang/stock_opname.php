<?php
require_once 'auth.php';
require_once 'koneksi.php';

if (empty($_SESSION['csrf_opname'])) {
    $_SESSION['csrf_opname'] = bin2hex(random_bytes(32));
}

$pesan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_opname'], $token)) {
        $error = 'Permintaan tidak valid. Silakan muat ulang halaman.';
    } else {
        $metode = $_POST['metode'] ?? '';
        $barangDipilih = $_POST['barang_id'] ?? [];

        if (!in_array($metode, ['semua', 'pilihan'], true)) {
            $error = 'Metode pemeriksaan tidak valid.';
        } elseif ($metode === 'pilihan' && empty($barangDipilih)) {
            $error = 'Pilih minimal satu barang.';
        } else {
            try {
                $koneksi->begin_transaction();

                $stmt = $koneksi->prepare(
                    "INSERT INTO stock_opname
                    (nomor_opname, tanggal_opname, metode, created_by)
                    VALUES (?, CURDATE(), ?, ?)"
                );

                $nomor = 'SO-' . date('Ymd-His') . '-' . random_int(100, 999);
                $userId = (int) $_SESSION['user_id'];

                $stmt->bind_param('ssi', $nomor, $metode, $userId);
                $stmt->execute();
                $opnameId = $koneksi->insert_id;
                $stmt->close();

                $hasil = $koneksi->query(
                    "SELECT id, kode_barang, nama_barang, satuan, stok
                     FROM barang ORDER BY nama_barang ASC"
                );

                $stmtDetail = $koneksi->prepare(
                    "INSERT INTO stock_opname_detail
                    (stock_opname_id, barang_id, kode_barang,
                     nama_barang, satuan, stok_sistem)
                    VALUES (?, ?, ?, ?, ?, ?)"
                );

                $jumlahBarang = 0;

                while ($barang = $hasil->fetch_assoc()) {
                    $barangId = (int) $barang['id'];

                    if (
                        $metode === 'pilihan' &&
                        !in_array($barangId, array_map('intval', $barangDipilih), true)
                    ) {
                        continue;
                    }

                    $kode = $barang['kode_barang'];
                    $nama = $barang['nama_barang'];
                    $satuan = $barang['satuan'];
                    $stok = (int) $barang['stok'];

                    $stmtDetail->bind_param(
                        'iisssi',
                        $opnameId,
                        $barangId,
                        $kode,
                        $nama,
                        $satuan,
                        $stok
                    );

                    $stmtDetail->execute();
                    $jumlahBarang++;
                }

                $stmtDetail->close();

                if ($jumlahBarang === 0) {
                    throw new Exception('Belum ada barang untuk diperiksa.');
                }

                $koneksi->commit();

                $pesan = "Pemeriksaan $nomor berhasil dibuat dengan $jumlahBarang barang.";

            } catch (Throwable $e) {
                $koneksi->rollback();
                $error = 'Gagal membuat pemeriksaan: ' . $e->getMessage();
            }
        }
    }
}

$daftarBarang = $koneksi->query(
    "SELECT id, kode_barang, nama_barang, kategori, stok, satuan
     FROM barang ORDER BY nama_barang ASC"
);

$daftarOpname = $koneksi->query(
    "SELECT so.*, p.nama AS nama_petugas,
     COUNT(d.id) AS jumlah_barang
     FROM stock_opname so
     JOIN pengguna p ON so.created_by = p.id
     LEFT JOIN stock_opname_detail d ON d.stock_opname_id = so.id
     GROUP BY so.id
     ORDER BY so.id DESC"
);

function e($nilai) {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stock Opname - Warehouse TKJ</title>
<style>
.box-title{margin:0 0 6px;font-size:19px;font-weight:800;color:#064e3b}
.box-sub{margin:0 0 14px;font-size:14px;color:#5b7a6c}
.sub-title{margin:22px 0 4px;font-size:16px;font-weight:800;color:#064e3b}
.gap{margin-top:22px}
.msg{padding:12px 16px;border-radius:12px;margin-bottom:18px;line-height:1.5;font-size:14px;font-weight:600}
.msg.ok{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0}
.msg.err{background:#fee2e2;color:#b91c1c;border:1px solid #fca5a5}
.lbl{display:block;font-weight:700;font-size:14px;margin:14px 0 8px;color:#064e3b}
.fld{width:100%;max-width:420px;border:1.5px solid #cde0d5;border-radius:12px;padding:11px 16px;font:inherit;font-size:14px;background:#f8fbf9;color:#0f2922;outline:none}
.fld:focus{border-color:#10b981;background:#fff;box-shadow:0 0 0 4px rgba(16,185,129,.15)}
.tbl{overflow-x:auto}
.tbl table{width:100%;min-width:650px;border-collapse:collapse}
.tbl th{background:#064e3b;color:#ecfdf5;font-size:12px;text-transform:uppercase;letter-spacing:.5px;padding:13px 14px;text-align:left;white-space:nowrap}
.tbl th:first-child{border-radius:12px 0 0 12px}
.tbl th:last-child{border-radius:0 12px 12px 0}
.tbl td{padding:12px 14px;color:#1e3a2f;border-bottom:1px solid #e3efe8;font-size:14px;vertical-align:middle}
.tbl tbody tr:hover td{background:#ecfdf5}
.tbl input[type="checkbox"]{width:18px;height:18px;accent-color:#10b981;cursor:pointer}
.buat{margin-top:20px;border:0;border-radius:999px;padding:13px 28px;font:inherit;font-weight:700;font-size:14px;color:#fff;cursor:pointer;background:linear-gradient(90deg,#10b981,#059669);box-shadow:0 8px 18px rgba(16,185,129,.3)}
.buat:hover{filter:brightness(1.06)}
.st{display:inline-block;padding:5px 14px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap;background:#e2e8f0;color:#334155}
.st.selesai{background:#d1fae5;color:#065f46}
.st.menunggu_verifikasi{background:#dbeafe;color:#1e40af}
.st.draft{background:#fef3c7;color:#92400e}
</style>
</head>
<body>

<?php include 'menu.php'; ?>

<main class="wms-wrap">

  <section class="wms-hero">
    <div>
      <h1>STOCK OPNAME</h1>
      <p>Pemeriksaan dan pencocokan stok inventaris laboratorium TKJ<b>Cocokkan stok sistem dengan stok fisik</b></p>
    </div>
    <div class="art">📋</div>
  </section>

  <nav class="wms-short">
    <a href="index.php"><i>▤</i>Data Barang</a>
    <a href="barang_masuk.php"><i>📥</i>Barang Masuk</a>
    <a href="barang_keluar.php"><i>📤</i>Barang Keluar</a>
    <a href="stock_opname.php" class="on"><i>📋</i>Stock Opname</a>
  </nav>

  <?php if ($pesan !== ''): ?>
    <div class="msg ok"><?= e($pesan) ?></div>
  <?php endif; ?>
  <?php if ($error !== ''): ?>
    <div class="msg err"><?= e($error) ?></div>
  <?php endif; ?>

  <section class="wms-box">
    <h2 class="box-title">Buat Pemeriksaan Baru</h2>
    <p class="box-sub">Petugas: <strong><?= e($_SESSION['nama']) ?></strong></p>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_opname']) ?>">

      <label class="lbl" for="metode">Metode Pemeriksaan</label>
      <select class="fld" name="metode" id="metode" required>
        <option value="semua">Periksa Semua Barang</option>
        <option value="pilihan">Pilih Barang Tertentu</option>
      </select>

      <h3 class="sub-title">Pilih Barang</h3>
      <p class="box-sub">Jika memilih semua barang, daftar pilihan di bawah akan diabaikan.</p>

      <div class="tbl">
        <table>
          <thead>
            <tr>
              <th>Pilih</th>
              <th>Kode</th>
              <th>Nama Barang</th>
              <th>Kategori</th>
              <th>Stok Sistem</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($daftarBarang->num_rows > 0): ?>
            <?php while ($barang = $daftarBarang->fetch_assoc()): ?>
              <tr>
                <td><input type="checkbox" name="barang_id[]" value="<?= (int) $barang['id'] ?>"></td>
                <td><?= e($barang['kode_barang']) ?></td>
                <td><?= e($barang['nama_barang']) ?></td>
                <td><?= e($barang['kategori']) ?></td>
                <td><?= (int) $barang['stok'] ?> <?= e($barang['satuan']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5">Belum ada data barang.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <button type="submit" class="buat">Buat Pemeriksaan</button>
    </form>
  </section>

  <section class="wms-box gap">
    <h2 class="box-title">Riwayat Pemeriksaan</h2>
    <div class="tbl" style="margin-top:14px">
      <table>
        <thead>
          <tr>
            <th>No.</th>
            <th>Nomor Opname</th>
            <th>Tanggal</th>
            <th>Metode</th>
            <th>Petugas</th>
            <th>Jumlah Barang</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($daftarOpname->num_rows > 0): ?>
          <?php $no = 1; ?>
          <?php while ($opname = $daftarOpname->fetch_assoc()): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= e($opname['nomor_opname']) ?></td>
              <td><?= e($opname['tanggal_opname']) ?></td>
              <td><?= $opname['metode'] === 'semua' ? 'Semua Barang' : 'Barang Pilihan' ?></td>
              <td><?= e($opname['nama_petugas']) ?></td>
              <td><?= (int) $opname['jumlah_barang'] ?></td>
              <td>
                <span class="st <?= e($opname['status']) ?>">
                  <?= e(ucwords(str_replace('_', ' ', $opname['status']))) ?>
                </span>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">Belum ada pemeriksaan Stock Opname.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

</main>

</body>
</html>
