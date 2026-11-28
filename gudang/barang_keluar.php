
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
