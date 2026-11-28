
<?php
require_once 'koneksi.php';

// Mengambil ID barang dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("ID barang tidak valid.");
}

// Mengambil data barang dari database
$query = $koneksi->prepare(
    "SELECT * FROM barang WHERE id = ?"
);
$query->bind_param("i", $id);
$query->execute();

$hasil = $query->get_result();
$barang = $hasil->fetch_assoc();
$query->close();

if (!$barang) {
    exit("Barang tidak ditemukan.");
}

// Mengisi nilai awal formulir
$kode = $barang['kode_barang'];
$nama = $barang['nama_barang'];
$kategori = $barang['kategori'];
$stok_input = (string)$barang['stok'];
$satuan = $barang['satuan'];
$kondisi = $barang['kondisi'];

$pesan = '';

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode = trim($_POST['kode_barang'] ?? '');
    $nama = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $stok_input = $_POST['stok'] ?? '';
    $satuan = trim($_POST['satuan'] ?? '');
    $kondisi = $_POST['kondisi'] ?? '';

    $stok = filter_var($stok_input, FILTER_VALIDATE_INT);

    if (
        $kode === '' ||
        $nama === '' ||
        $kategori === '' ||
        $satuan === '' ||
        !in_array($kondisi, ['Baik', 'Rusak'], true) ||
        $stok === false ||
        $stok < 0
    ) {
        $pesan = "Mohon isi semua data dengan benar.";
    } else {

        // Memeriksa kode barang yang sama
        $cek = $koneksi->prepare(
            "SELECT id FROM barang
             WHERE kode_barang = ? AND id <> ?"
        );

        $cek->bind_param("si", $kode, $id);
        $cek->execute();

        $duplikat = $cek->get_result()->num_rows > 0;
        $cek->close();

        if ($duplikat) {

            $pesan = "Kode barang sudah digunakan!";

        } else {

            // Memperbarui data barang
            $update = $koneksi->prepare(
                "UPDATE barang SET
                kode_barang = ?,
                nama_barang = ?,
                kategori = ?,
                stok = ?,
                satuan = ?,
                kondisi = ?
                WHERE id = ?"
            );

            $update->bind_param(
                "sssissi",
                $kode,
                $nama,
                $kategori,
                $stok,
                $satuan,
                $kondisi,
                $id
            );

            if ($update->execute()) {
                $update->close();
                header("Location: index.php?updated=1");
                exit;
            }

            $pesan = "Gagal memperbarui barang.";
            $update->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Barang - Warehouse TKJ</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 30px;
    color: #1e293b;
}

.container {
    max-width: 650px;
    background: white;
    padding: 30px;
    margin: 30px auto;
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

input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    background: #2563eb;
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
</style>
</head>

<body>

<div class="container">

    <h1>Edit Barang</h1>
    <p>Warehouse Management System TKJ</p>

    <a href="index.php">← Kembali ke Data Barang</a>

    <?php if ($pesan !== ''): ?>
        <p class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Kode Barang</label>
        <input type="text" name="kode_barang"
        value="<?= htmlspecialchars($kode) ?>" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang"
        value="<?= htmlspecialchars($nama) ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($kategori) ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0"
        value="<?= htmlspecialchars($stok_input) ?>" required>

        <label>Satuan</label>
        <input type="text" name="satuan"
        value="<?= htmlspecialchars($satuan) ?>" required>

        <label>Kondisi</label>
        <select name="kondisi" required>
            <option value="Baik"
                <?= $kondisi === 'Baik' ? 'selected' : '' ?>>
                Baik
            </option>

            <option value="Rusak"
                <?= $kondisi === 'Rusak' ? 'selected' : '' ?>>
                Rusak
            </option>
        </select>

        <button type="submit">Simpan Perubahan</button>

    </form>

</div>

</body>
</html>
