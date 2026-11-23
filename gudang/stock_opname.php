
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
.opname-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}

.opname-header h1 {
    color: #f1f5f9;
    font-size: 28px;
    margin: 0 0 8px;
}

.opname-header p {
    color: #94a3b8;
    margin: 0;
}

.opname-panel {
    background: #151f36;
    border: 1px solid #263653;
    padding: 24px;
    border-radius: 14px;
    margin-bottom: 24px;
    box-shadow: 0 8px 25px rgba(0,0,0,.18);
}

.opname-panel h2 {
    color: #f1f5f9;
    margin-top: 0;
    font-size: 20px;
}

.opname-panel h3 {
    color: #e2e8f0;
    margin-top: 24px;
}

.opname-panel p {
    color: #aab8cc;
}

.opname-panel label {
    display: block;
    color: #e2e8f0;
    margin-bottom: 10px;
}

.opname-panel select {
    width: 100%;
    max-width: 400px;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #334766;
    background: #0d172b;
    color: #f1f5f9;
    margin-top: 8px;
    outline: none;
}

.opname-table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 9px;
}

.opname-table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
    background: #111b30;
}

.opname-table th,
.opname-table td {
    border-bottom: 1px solid #263653;
    text-align: left;
    padding: 13px 14px;
    color: #dbe4f0;
}

.opname-table th {
    background: #202e4b;
    color: #c4b5fd;
    font-weight: 600;
    white-space: nowrap;
}

.opname-table tbody tr:hover {
    background: #1b2943;
}

.opname-table tbody tr:last-child td {
    border-bottom: none;
}

.opname-table input[type="checkbox"] {
    width: 17px;
    height: 17px;
    accent-color: #8b5cf6;
    cursor: pointer;
}

.opname-button {
    background: linear-gradient(135deg, #7c3aed, #5b21b6);
    color: white;
    border: 0;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: .2s;
}

.opname-button:hover {
    background: linear-gradient(135deg, #8b5cf6, #6d28d9);
    transform: translateY(-1px);
}

.opname-message {
    padding: 14px 16px;
    border-radius: 9px;
    margin-bottom: 20px;
}

.opname-success {
    background: #123c35;
    color: #86efac;
    border: 1px solid #166534;
}

.opname-error {
    background: #451e2a;
    color: #fca5a5;
    border: 1px solid #991b1b;
}

.opname-status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    background: #334155;
    color: #e2e8f0;
    white-space: nowrap;
}

.opname-status.selesai {
    background: #123c35;
    color: #86efac;
}

.opname-status.menunggu_verifikasi {
    background: #172f50;
    color: #93c5fd;
}

.opname-status.draft {
    background: #493719;
    color: #fcd34d;
}

@media (max-width: 768px) {
    .opname-panel {
        padding: 16px;
    }

    .opname-header h1 {
        font-size: 23px;
    }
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

<main class="main">
<div class="container">

    <div class="opname-header">
        <div>
            <h1>Stock Opname</h1>
            <p>Pemeriksaan dan pencocokan stok inventaris laboratorium TKJ</p>
        </div>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="opname-message opname-success">
            <?= e($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="opname-message opname-error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <section class="opname-panel">
        <h2>Buat Pemeriksaan Baru</h2>
        <p>Petugas: <strong><?= e($_SESSION['nama']) ?></strong></p>

        <form method="POST">
            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION['csrf_opname']) ?>">

            <label for="metode"><strong>Metode Pemeriksaan</strong></label>
            <select name="metode" id="metode" required>
                <option value="semua">Periksa Semua Barang</option>
                <option value="pilihan">Pilih Barang Tertentu</option>
            </select>

            <h3>Pilih Barang</h3>
            <p>Jika memilih semua barang, daftar pilihan di bawah akan diabaikan.</p>

            <div class="opname-table-wrap">
                <table class="opname-table">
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
                                <td>
                                    <input type="checkbox"
                                           name="barang_id[]"
                                           value="<?= (int) $barang['id'] ?>">
                                </td>
                                <td><?= e($barang['kode_barang']) ?></td>
                                <td><?= e($barang['nama_barang']) ?></td>
                                <td><?= e($barang['kategori']) ?></td>
                                <td>
                                    <?= (int) $barang['stok'] ?>
                                    <?= e($barang['satuan']) ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Belum ada data barang.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <br>
            <button type="submit" class="opname-button">
                Buat Pemeriksaan
            </button>
        </form>
    </section>

    <section class="opname-panel">
        <h2>Riwayat Pemeriksaan</h2>

        <div class="opname-table-wrap">
            <table class="opname-table">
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
                            <td>
                                <?= $opname['metode'] === 'semua'
                                    ? 'Semua Barang' : 'Barang Pilihan' ?>
                            </td>
                            <td><?= e($opname['nama_petugas']) ?></td>
                            <td><?= (int) $opname['jumlah_barang'] ?></td>
                            <td>
                                <span class="opname-status <?= e($opname['status']) ?>">
                                    <?= e(ucwords(str_replace('_', ' ', $opname['status']))) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada pemeriksaan Stock Opname.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>
</main>
</body>
</html>
