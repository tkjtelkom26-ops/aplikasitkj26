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
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:22px;
}
.opname-panel {
    background:white;
    padding:22px;
    border-radius:12px;
    margin-bottom:22px;
    box-shadow:0 4px 15px #0f172a0d;
}
.opname-panel h2 {
    margin-top:0;
    font-size:19px;
}
.opname-table {
    width:100%;
    border-collapse:collapse;
    background:white;
}
.opname-table th,
.opname-table td {
    border-bottom:1px solid #e2e8f0;
    text-align:left;
    padding:12px;
}
.opname-table th {
    background:#1e3a8a;
    color:white;
}
.opname-button {
    background:#2563eb;
    color:white;
    border:0;
    padding:11px 17px;
    cursor:pointer;
    font-weight:600;
}
.opname-button:hover {
    background:#1d4ed8;
}
.opname-message {
    padding:13px;
    border-radius:8px;
    margin-bottom:18px;
}
.opname-success {
    background:#dcfce7;
    color:#166534;
}
.opname-error {
    background:#fee2e2;
    color:#991b1b;
}
.opname-status {
    display:inline-block;
    padding:5px 9px;
    border-radius:20px;
    font-size:12px;
    background:#e2e8f0;
}
.opname-status.selesai {
    background:#dcfce7;
    color:#166534;
}
.opname-status.menunggu_verifikasi {
    background:#dbeafe;
    color:#1e40af;
}
.opname-status.draft {
    background:#fef3c7;
    color:#92400e;
}
.opname-check {
    display:flex;
    align-items:center;
    gap:9px;
}
.opname-check input {
    width:17px;
    height:17px;
}
.opname-table-wrap {
    overflow-x:auto;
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
            <p> pemeriksaan dan pencocokan stok inventaris laboratorium TKJ</p>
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
