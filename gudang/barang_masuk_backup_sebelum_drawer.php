<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

/* menu.php tetap dijalankan (siapa tahu berisi cek login/session),
   tetapi tampilan sidebar lamanya tidak dipakai lagi. */
ob_start();
include 'menu.php';
ob_end_clean();

$pesan = '';

if (isset($_GET['success'])) {
    $pesan = 'Transaksi barang masuk berhasil disimpan!';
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

            $update = $koneksi->prepare(
                "UPDATE barang SET stok = stok + ? WHERE id = ?"
            );
            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();

            if ($update->affected_rows !== 1) {
                throw new Exception('Barang tidak ditemukan.');
            }

            $insert = $koneksi->prepare(
                "INSERT INTO transaksi_barang
                (barang_id, jenis, jumlah, keterangan)
                VALUES (?, 'masuk', ?, ?)"
            );
            $insert->bind_param("iis", $barang_id, $jumlah, $keterangan);
            $insert->execute();

            $koneksi->commit();

            header("Location: barang_masuk.php?success=1");
            exit;

        } catch (Throwable $e) {
            $koneksi->rollback();
            $pesan = 'Transaksi gagal disimpan. Periksa kembali data.';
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
<title>Barang Masuk - Warehouse TKJ</title>
<style>
:root{
  --navy:#141d38; --navy-2:#17213b;
  --green:#10b981; --green-d:#059669;
  --mint:#ecfdf5; --mint-2:#d9f7e8;
  --text:#e8edf7; --danger:#f87171;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:"Segoe UI",system-ui,sans-serif;background:linear-gradient(180deg,var(--mint),var(--mint-2));color:var(--navy);min-height:100vh}
a{text-decoration:none;color:inherit}

.topbar{display:flex;align-items:center;justify-content:space-between;padding:14px 20px}
.burger{background:none;border:0;cursor:pointer;width:32px;height:28px;display:grid;gap:5px;align-content:center}
.burger span{display:block;height:3px;background:var(--navy);border-radius:2px}
.burger span:nth-child(2){width:70%}
.brand{font-weight:800;font-size:20px;color:var(--navy)}
.brand b{color:var(--green-d)}
.help{width:28px;height:28px;border-radius:50%;background:var(--navy);color:#fff;display:grid;place-items:center;font-weight:700;font-size:15px}

.overlay{position:fixed;inset:0;background:rgba(10,15,30,.45);opacity:0;pointer-events:none;transition:opacity .2s;z-index:10}
.drawer{position:fixed;top:0;left:0;bottom:0;width:260px;background:var(--navy);color:var(--text);padding:22px 16px;transform:translateX(-100%);transition:transform .25s;z-index:11;overflow-y:auto}
body.open .overlay{opacity:1;pointer-events:auto}
body.open .drawer{transform:none}
.drawer h3{font-size:20px;margin-bottom:2px}
.drawer h3 b{color:#34d399}
.drawer small{font-size:12px;color:#d1fae5}
.drawer .grp{margin:22px 0 8px;font-size:11px;font-weight:700;letter-spacing:1.5px;color:#34d399}
.drawer a{display:block;padding:11px 14px;border-radius:12px;font-size:14px;font-weight:600;margin-bottom:4px}
.drawer a:hover{background:rgba(255,255,255,.06)}
.drawer a.active{background:linear-gradient(90deg,var(--green),var(--green-d));color:#fff}
.drawer a.out{color:var(--danger)}

.wrap{max-width:1000px;margin:0 auto;padding:0 20px 40px}

.hero{background:linear-gradient(120deg,var(--green),var(--green-d));color:#fff;border-radius:0 0 4px 4px;padding:34px 36px;display:flex;align-items:center;justify-content:space-between;min-height:160px}
.hero h1{font-size:30px;font-weight:600;letter-spacing:.5px}
.hero p{margin-top:10px;font-size:15px}
.hero p strong{display:block;font-size:16px}
.hero .art{font-size:92px;line-height:1;padding-right:20px}

.shortcuts{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:24px 0 22px;text-align:center}
.shortcuts a{display:flex;flex-direction:column;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--navy)}
.shortcuts .dot{width:56px;height:56px;border-radius:50%;background:var(--navy);border:3px solid #fff;box-shadow:0 4px 12px rgba(20,29,56,.25);display:grid;place-items:center;font-size:24px}
.shortcuts a.on .dot{background:linear-gradient(135deg,var(--green),var(--green-d))}

.panel{background:var(--navy-2);border-radius:20px;padding:22px 26px 28px;box-shadow:0 14px 34px rgba(20,29,56,.28);color:var(--text)}
.panel h2{text-align:center;font-size:20px;font-weight:600;margin-bottom:16px;color:#fff}
.panel label{display:block;font-weight:700;font-size:14px;margin:16px 0 8px;color:var(--text)}
.panel select,.panel input,.panel textarea{width:100%;border:0;border-radius:10px;padding:12px 16px;font:inherit;font-size:14px;background:#fff;color:var(--navy);outline:none}
.panel textarea{min-height:100px;resize:vertical}
.panel ::placeholder{color:#8a93a8}
.panel select:focus,.panel input:focus,.panel textarea:focus{box-shadow:0 0 0 3px rgba(16,185,129,.55)}
.pesan{background:rgba(16,185,129,.15);color:#a7f3d0;border:1px solid rgba(52,211,153,.4);padding:12px 16px;border-radius:12px;margin-bottom:6px;line-height:1.5;font-size:14px}
.btn{margin-top:22px;width:100%;border:0;border-radius:999px;padding:14px;font:inherit;font-weight:700;font-size:15px;color:#fff;cursor:pointer;background:linear-gradient(90deg,var(--green),var(--green-d));box-shadow:0 8px 18px rgba(16,185,129,.35)}
.btn:hover{filter:brightness(1.06)}

.band{background:linear-gradient(120deg,var(--green),var(--green-d));color:#fff;margin:34px -20px 0;padding:28px 20px 70px}
.band .in{max-width:1000px;margin:0 auto}
.band h2{font-size:24px;font-weight:600}
.band p{margin-top:8px;font-size:15px}
.cards{max-width:1000px;margin:-44px auto 40px;padding:0 20px;display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.card{background:#fff;border-radius:14px;padding:16px;box-shadow:0 6px 18px rgba(20,29,56,.12);display:flex;flex-direction:column;gap:6px;min-height:118px}
.card .ic{font-size:30px}
.card strong{font-size:15px;color:var(--navy)}
.card span{font-size:12px;color:#5c6785}
.card .go{margin-top:auto;align-self:flex-start;background:linear-gradient(90deg,var(--green),var(--green-d));color:#fff;border-radius:999px;padding:6px 18px;font-size:12px;font-weight:700}

@media (max-width:720px){
  .hero{padding:24px 20px}
  .hero h1{font-size:24px}
  .hero .art{font-size:64px;padding-right:0}
  .cards{grid-template-columns:repeat(2,1fr)}
  .panel{padding:18px 16px 24px}
}
</style>
</head>
<body>

<div class="overlay" id="overlay"></div>
<aside class="drawer">
  <h3>WAREHOUSE <b>TKJ</b></h3>
  <small>Inventory Management System</small>
  <div class="grp">MENU UTAMA</div>
  <a href="../index.php">← Portal Utama</a>
  <a href="dashboard.php">▦ Dashboard</a>
  <a href="index.php">▤ Data Barang</a>
  <div class="grp">MANAJEMEN BARANG</div>
  <a href="barang_masuk.php" class="active">+ Barang Masuk</a>
  <a href="barang_keluar.php">- Barang Keluar</a>
  <a href="barang_rusak.php">⚠ Barang Rusak</a>
  <a href="stock_opname.php">▣ Stock Opname</a>
  <div class="grp">LAINNYA</div>
  <a href="riwayat.php">▤ Riwayat Transaksi</a>
  <a href="laporan.php">▥ Laporan</a>
  <a href="manajemen_pengguna.php">♟ Manajemen Pengguna</a>
  <a href="logout.php" class="out">↪ Logout</a>
</aside>

<header class="topbar">
  <button class="burger" id="burger" type="button" aria-label="Buka menu"><span></span><span></span><span></span></button>
  <div class="brand">WAREHOUSE <b>TKJ</b></div>
  <div class="help">?</div>
</header>

<main class="wrap">
  <section class="hero">
    <div>
      <h1>BARANG MASUK</h1>
      <p>Warehouse Management System TKJ<strong>Catat stok baru dengan cepat</strong></p>
    </div>
    <div class="art">📥</div>
  </section>

  <nav class="shortcuts">
    <a href="dashboard.php"><span class="dot">▦</span>Dashboard</a>
    <a href="index.php"><span class="dot">▤</span>Data Barang</a>
    <a href="barang_masuk.php" class="on"><span class="dot">📥</span>Barang Masuk</a>
    <a href="barang_keluar.php"><span class="dot">📤</span>Barang Keluar</a>
  </nav>

  <section class="panel">
    <h2>Form Barang Masuk</h2>

    <?php if ($pesan !== ''): ?>
        <div class="pesan"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label for="barang_id">Pilih Barang</label>
      <select id="barang_id" name="barang_id" required>
        <option value="">-- Pilih Barang --</option>
        <?php while ($item = $daftar_barang->fetch_assoc()): ?>
          <option value="<?= (int)$item['id'] ?>">
            <?= htmlspecialchars($item['kode_barang']) ?> -
            <?= htmlspecialchars($item['nama_barang']) ?>
            (Stok: <?= (int)$item['stok'] ?> <?= htmlspecialchars($item['satuan']) ?>)
          </option>
        <?php endwhile; ?>
      </select>

      <label for="jumlah">Jumlah Barang Masuk</label>
      <input id="jumlah" type="number" name="jumlah" min="1" placeholder="Masukkan jumlah barang" required>

      <label for="keterangan">Keterangan</label>
      <textarea id="keterangan" name="keterangan" maxlength="255" placeholder="Contoh: Pembelian barang baru"></textarea>

      <button type="submit" class="btn">Simpan Barang Masuk</button>
    </form>
  </section>
</main>

<section class="band">
  <div class="in">
    <h2>MENU LAINNYA</h2>
    <p>Kelola barang rusak, stok opname, dan laporan.</p>
  </div>
</section>
<div class="cards">
  <a class="card" href="barang_rusak.php"><span class="ic">⚠️</span><strong>Barang Rusak</strong><span>Catat barang rusak</span><em class="go" style="font-style:normal">BUKA</em></a>
  <a class="card" href="stock_opname.php"><span class="ic">📋</span><strong>Stock Opname</strong><span>Cocokkan stok fisik</span><em class="go" style="font-style:normal">BUKA</em></a>
  <a class="card" href="riwayat.php"><span class="ic">🧾</span><strong>Riwayat</strong><span>Semua transaksi</span><em class="go" style="font-style:normal">BUKA</em></a>
  <a class="card" href="laporan.php"><span class="ic">📊</span><strong>Laporan</strong><span>Rekap stok</span><em class="go" style="font-style:normal">BUKA</em></a>
</div>

<script>
  var toggle = function(){ document.body.classList.toggle('open'); };
  document.getElementById('burger').addEventListener('click', toggle);
  document.getElementById('overlay').addEventListener('click', toggle);
</script>
</body>
</html>
