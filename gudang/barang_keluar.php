
<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once 'koneksi.php';

$pesan = '';

if (isset($_GET['success'])) {
    $pesan = 'Transaksi barang keluar berhasil disimpan!';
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
        $pesan = 'Data transaksi tidak valid.';
    } else {

        try {
            $koneksi->begin_transaction();

            $cek = $koneksi->prepare(
                "SELECT stok FROM barang
                 WHERE id = ? FOR UPDATE"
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
                "UPDATE barang
                 SET stok = stok - ?
                 WHERE id = ?"
            );

            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            $insert = $koneksi->prepare(
                "INSERT INTO transaksi_barang
                (barang_id, jenis, jumlah, keterangan)
                VALUES (?, 'keluar', ?, ?)"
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
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #0b1020 !important;
    color: #e5e7eb !important;
}

.container {
    max-width: 700px;
    margin: 35px auto;
    padding: 30px;
    background: #151f36;
    border: 1px solid #293754;
    border-radius: 14px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

h1 {
    color: #ffffff;
    font-size: 27px;
    margin-top: 0;
}

.subtitle {
    color: #94a3b8;
    margin-bottom: 22px;
}

.kembali {
    display: inline-block;
    color: #a5b4fc;
    text-decoration: none;
    margin-bottom: 15px;
}

.kembali:hover {
    color: white;
}

label {
    display: block;
    margin-top: 20px;
    margin-bottom: 9px;
    color: #cbd5e1;
    font-weight: bold;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    background: #0b1428;
    color: #e5e7eb;
    border: 1px solid #394967;
    border-radius: 8px;
    font-size: 14px;
}

select option {
    background: #151f36;
    color: white;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #7564f5;
    box-shadow: 0 0 0 2px rgba(117,100,245,0.15);
}

textarea {
    min-height: 110px;
    resize: vertical;
}

.btn-simpan {
    width: 100%;
    background: linear-gradient(100deg, #5145cd, #7564f5);
    color: white;
    border: none;
    padding: 14px;
    margin-top: 25px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

.btn-simpan:hover {
    opacity: 0.85;
}

.pesan {
    background: #202e4b;
    color: #c7d2fe;
    border: 1px solid #394967;
    padding: 13px;
    border-radius: 8px;
    margin: 15px 0;
    line-height: 1.5;
}

@media(max-width: 700px) {
    .container {
        margin: 20px 10px;
        padding: 20px;
    }
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<style>
body {
    background: #0b1020 !important;
    color: #e5e7eb !important;
}

.wms-sidebar {
    background: #111a31 !important;
    border-right: 1px solid #293754 !important;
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

<div class="container">

    <h1>📤 Barang Keluar</h1>

    <p class="subtitle">
        Warehouse Management System TKJ
    </p>

    <a href="dashboard.php" class="kembali">
        ← Kembali ke Dashboard
    </a>

    <?php if ($pesan !== ''): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Pilih Barang</label>

        <select name="barang_id" required>
            <option value="">-- Pilih Barang --</option>

            <?php while ($item = $daftar_barang->fetch_assoc()): ?>

                <option value="<?= (int)$item['id'] ?>">
                    <?= htmlspecialchars($item['kode_barang']) ?>
                    -
                    <?= htmlspecialchars($item['nama_barang']) ?>
                    (Stok: <?= (int)$item['stok'] ?>
                    <?= htmlspecialchars($item['satuan']) ?>)
                </option>

            <?php endwhile; ?>

        </select>

        <label>Jumlah Barang Keluar</label>

        <input
            type="number"
            name="jumlah"
            min="1"
            placeholder="Masukkan jumlah barang"
            required
        >

        <label>Keterangan</label>

        <textarea
            name="keterangan"
            maxlength="255"
            placeholder="Contoh: Peminjaman untuk praktik siswa"
        ></textarea>

        <button type="submit" class="btn-simpan">
            Simpan Barang Keluar
        </button>

    </form>

</div>

</body>
</html>
