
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
            // Memulai transaksi database
            $koneksi->begin_transaction();

            // Mengunci data barang dan memeriksa stok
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

            // Mengurangi stok barang
            $update = $koneksi->prepare(
                "UPDATE barang
                 SET stok = stok - ?
                 WHERE id = ?"
            );

            $update->bind_param("ii", $jumlah, $barang_id);
            $update->execute();
            $update->close();

            // Menyimpan riwayat barang keluar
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

            // Menyimpan seluruh perubahan
            $koneksi->commit();

            header("Location: barang_keluar.php?success=1");
            exit;

        } catch (Throwable $e) {

            $koneksi->rollback();
            $pesan = $e->getMessage();
        }
    }
}

// Mengambil daftar barang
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
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    padding: 30px;
    color: #1e293b;
}

.container {
    max-width: 650px;
    margin: 30px auto;
    padding: 30px;
    background: white;
    border-radius: 12px;
}

h1 {
    color: #1e3a8a;
}

label {
    display: block;
    margin-top: 18px;
    margin-bottom: 7px;
    font-weight: bold;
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
    margin-top: 25px;
    border-radius: 7px;
    cursor: pointer;
}

.pesan {
    background: #dbeafe;
    padding: 12px;
    border-radius: 7px;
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

    <h1>Barang Keluar</h1>

    <p>Warehouse Management System TKJ</p>

    <a href="dashboard.php">← Kembali ke Dashboard</a>

    <?php if ($pesan !== ''): ?>
        <p class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </p>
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

        <button type="submit">
            Simpan Barang Keluar
        </button>

    </form>

</div>

</body>
</html>

