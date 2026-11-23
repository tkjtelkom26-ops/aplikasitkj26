
<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

$pesan = '';

if (isset($_GET['success'])) {
    $pesan = 'Laporan barang rusak berhasil disimpan!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $barang_id = filter_var(
        $_POST['barang_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $jumlah = filter_var(
        $_POST['jumlah'] ?? '',
        FILTER_VALIDATE_INT
    );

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

            // Memeriksa stok barang
            $cek = $koneksi->prepare(
                "SELECT stok FROM barang
                 WHERE id = ? FOR UPDATE"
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

            // Mengurangi stok barang layak pakai
            $update = $koneksi->prepare(
                "UPDATE barang
                 SET stok = stok - ?
                 WHERE id = ?"
            );

            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            // Menyimpan laporan kerusakan
            $insert = $koneksi->prepare(
                "INSERT INTO laporan_barang_rusak
                (barang_id, jumlah, keterangan)
                VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "iis",
                $barang_id,
                $jumlah,
                $keterangan
            );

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

// Mengambil daftar barang
$daftar = $koneksi->query(
    "SELECT id, kode_barang, nama_barang, stok, satuan
     FROM barang ORDER BY nama_barang"
);

// Mengambil riwayat kerusakan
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
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 25px;
    color: #1e293b;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.panel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    overflow-x: auto;
}

h1, h2 {
    color: #1e3a8a;
}

label {
    display: block;
    font-weight: bold;
    margin: 18px 0 8px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    background: #dc2626;
    color: white;
    border: none;
    padding: 13px 20px;
    border-radius: 7px;
    margin-top: 20px;
    cursor: pointer;
}

.pesan {
    background: #dcfce7;
    padding: 12px;
    border-radius: 7px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #1e3a8a;
    color: white;
}

.status {
    background: #fef3c7;
    color: #92400e;
    padding: 6px 9px;
    border-radius: 6px;
}

a {
    color: #2563eb;
    text-decoration: none;
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container">

    <section class="panel">

        <h1>Laporan Barang Rusak</h1>
        <p>Inventaris Laboratorium TKJ</p>

        <a href="dashboard.php">← Kembali ke Dashboard</a>

        <?php if ($pesan !== ''): ?>
            <p class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <h2>Formulir Barang Rusak</h2>

        <form method="POST">

            <label>Pilih Barang</label>

            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>

                <?php while ($item = $daftar->fetch_assoc()): ?>
                    <option value="<?= (int)$item['id'] ?>">
                        <?= htmlspecialchars($item['nama_barang']) ?>
                        (Stok: <?= (int)$item['stok'] ?>
                        <?= htmlspecialchars($item['satuan']) ?>)
                    </option>
                <?php endwhile; ?>

            </select>

            <label>Jumlah Barang Rusak</label>

            <input type="number"
                   name="jumlah"
                   min="1"
                   placeholder="Masukkan jumlah barang rusak"
                   required>

            <label>Keterangan Kerusakan</label>

            <textarea name="keterangan"
                      maxlength="255"
                      placeholder="Contoh: Perangkat tidak dapat menyala"></textarea>

            <button type="submit">
                Simpan Laporan Kerusakan
            </button>

        </form>

    </section>

    <section class="panel">

        <h2>Riwayat Barang Rusak</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Status</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($row = $riwayat->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= (int)$row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['tanggal_rusak']) ?></td>
                    <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

    </section>

</div>

</body>
</html>

<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

$pesan = '';

if (isset($_GET['success'])) {
    $pesan = 'Laporan barang rusak berhasil disimpan!';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $barang_id = filter_var(
        $_POST['barang_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    $jumlah = filter_var(
        $_POST['jumlah'] ?? '',
        FILTER_VALIDATE_INT
    );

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

            // Memeriksa stok barang
            $cek = $koneksi->prepare(
                "SELECT stok FROM barang
                 WHERE id = ? FOR UPDATE"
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

            // Mengurangi stok barang layak pakai
            $update = $koneksi->prepare(
                "UPDATE barang
                 SET stok = stok - ?
                 WHERE id = ?"
            );

            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            // Menyimpan laporan kerusakan
            $insert = $koneksi->prepare(
                "INSERT INTO laporan_barang_rusak
                (barang_id, jumlah, keterangan)
                VALUES (?, ?, ?)"
            );

            $insert->bind_param(
                "iis",
                $barang_id,
                $jumlah,
                $keterangan
            );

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

// Mengambil daftar barang
$daftar = $koneksi->query(
    "SELECT id, kode_barang, nama_barang, stok, satuan
     FROM barang ORDER BY nama_barang"
);

// Mengambil riwayat kerusakan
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
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 25px;
    color: #1e293b;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.panel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    overflow-x: auto;
}

h1, h2 {
    color: #1e3a8a;
}

label {
    display: block;
    font-weight: bold;
    margin: 18px 0 8px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    background: #dc2626;
    color: white;
    border: none;
    padding: 13px 20px;
    border-radius: 7px;
    margin-top: 20px;
    cursor: pointer;
}

.pesan {
    background: #dcfce7;
    padding: 12px;
    border-radius: 7px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #1e3a8a;
    color: white;
}

.status {
    background: #fef3c7;
    color: #92400e;
    padding: 6px 9px;
    border-radius: 6px;
}

a {
    color: #2563eb;
    text-decoration: none;
}

/* === TEMA ECO-FRIENDLY GEN Z (DATA BARANG & MANAJEMEN BARANG) === */
body {
    background-color: #f2f7f4 !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 50%), radial-gradient(circle at bottom left, #d1fae5 0%, transparent 45%) !important;
    color: #0f2922 !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}

.panel, .card, .box, .form-box, .table-box, [class*="card"], [class*="panel"] {
    background-color: #ffffff !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.05) !important;
}

h1, h2, h3, .page-title, .header-title {
    color: #064e3b !important;
    font-weight: 800 !important;
}

input, select, textarea {
    background-color: #f8fbf9 !important;
    border: 1.5px solid #cde0d5 !important;
    border-radius: 12px !important;
    color: #0f2922 !important;
    padding: 10px 14px !important;
}

input:focus, select:focus, textarea:focus {
    border-color: #10b981 !important;
    outline: none !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
    background-color: #ffffff !important;
}

button, .btn, input[type="submit"] {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
    cursor: pointer !important;
}

a[href*="hapus"], .btn-danger, .btn-delete {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
}

a[href*="edit"], .btn-warning, .btn-edit {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
}

table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background: #ffffff !important;
}

th {
    background: #064e3b !important;
    color: #ecfdf5 !important;
    font-weight: 600 !important;
}

tr:nth-child(even) td { background-color: #f6faf8 !important; }
tr:hover td { background-color: #ecfdf5 !important; }

/* === FIX KOTAK UTAMA MENJADI KARTU PUTIH BENTO UI === */
.container, .wrapper, .content, .main-content, .form-container, .box, .panel, .card {
    background-color: #ffffff !important;
    background: #ffffff !important;
    color: #0f2922 !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 10px 30px rgba(6, 78, 59, 0.06) !important;
}

.main {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

label, p, span, td, li, small {
    color: #1e3a2f !important;
}

.wms-sidebar, .wms-sidebar * {
    color: inherit;
}
.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }
.wms-sidebar nav a { color: #d1fae5 !important; }
.wms-sidebar nav a.active, .wms-sidebar nav a:hover { color: #ffffff !important; }
.wms-sidebar nav a.logout { color: #fca5a5 !important; }

a[href*="dashboard"], a[href*="index"], .back-link {
    color: #059669 !important;
    font-weight: 600 !important;
}

th, th * {
    color: #ecfdf5 !important;
}

button, button *, .btn, .btn * {
    color: #ffffff !important;
}

/* === FIX SIDEBAR HIJAU HUTAN SERAGAM (FOTO 2) === */
.wms-sidebar, aside.wms-sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    background-color: #064e3b !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
}

.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }

.wms-sidebar nav a {
    background: transparent !important;
    color: #d1fae5 !important;
    border: none !important;
    border-radius: 14px !important;
}

.wms-sidebar nav a[href="../index.php"] {
    background: rgba(2, 44, 34, 0.65) !important;
    border: 1px solid rgba(110, 231, 183, 0.3) !important;
    color: #ecfdf5 !important;
}

.wms-sidebar nav a:hover,
.wms-sidebar nav a[href="../index.php"]:hover {
    background: rgba(52, 211, 153, 0.18) !important;
    color: #ffffff !important;
}

.wms-sidebar nav a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}

.wms-sidebar nav a.logout {
    color: #fca5a5 !important;
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<div class="container">

    <section class="panel">

        <h1>Laporan Barang Rusak</h1>
        <p>Inventaris Laboratorium TKJ</p>

        <a href="dashboard.php">← Kembali ke Dashboard</a>

        <?php if ($pesan !== ''): ?>
            <p class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </p>
        <?php endif; ?>

        <h2>Formulir Barang Rusak</h2>

        <form method="POST">

            <label>Pilih Barang</label>

            <select name="barang_id" required>
                <option value="">-- Pilih Barang --</option>

                <?php while ($item = $daftar->fetch_assoc()): ?>
                    <option value="<?= (int)$item['id'] ?>">
                        <?= htmlspecialchars($item['nama_barang']) ?>
                        (Stok: <?= (int)$item['stok'] ?>
                        <?= htmlspecialchars($item['satuan']) ?>)
                    </option>
                <?php endwhile; ?>

            </select>

            <label>Jumlah Barang Rusak</label>

            <input type="number"
                   name="jumlah"
                   min="1"
                   placeholder="Masukkan jumlah barang rusak"
                   required>

            <label>Keterangan Kerusakan</label>

            <textarea name="keterangan"
                      maxlength="255"
                      placeholder="Contoh: Perangkat tidak dapat menyala"></textarea>

            <button type="submit">
                Simpan Laporan Kerusakan
            </button>

        </form>

    </section>

    <section class="panel">

        <h2>Riwayat Barang Rusak</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Status</th>
            </tr>

            <?php $no = 1; ?>

            <?php while ($row = $riwayat->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['kode_barang']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= (int)$row['jumlah'] ?></td>
                    <td><?= htmlspecialchars($row['tanggal_rusak']) ?></td>
                    <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                    <td>
                        <span class="status">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>

        </table>

    </section>

</div>

</body>
</html>
