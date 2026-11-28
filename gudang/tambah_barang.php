
<?php
require_once 'koneksi.php';

$pesan = '';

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
        $pesan = 'Mohon isi semua data dengan benar.';
    } else {

        // Memeriksa kode barang agar tidak duplikat
        $cek = $koneksi->prepare(
            "SELECT id FROM barang WHERE kode_barang = ?"
        );
        $cek->bind_param("s", $kode);
        $cek->execute();

        $hasil_cek = $cek->get_result();

        if ($hasil_cek->num_rows > 0) {
            $pesan = 'Kode barang sudah digunakan!';
        } else {

            // Menyimpan barang ke database
            $sql = $koneksi->prepare(
                "INSERT INTO barang
                (kode_barang, nama_barang, kategori, stok, satuan, kondisi)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $sql->bind_param(
                "sssiss",
                $kode,
                $nama,
                $kategori,
                $stok,
                $satuan,
                $kondisi
            );

            if ($sql->execute()) {
                $pesan = 'Barang berhasil ditambahkan!';
            } else {
                $pesan = 'Gagal menyimpan barang.';
            }

            $sql->close();
        }

        $cek->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Barang - Warehouse TKJ</title>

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

button:hover {
    background: #1d4ed8;
}

a {
    color: #2563eb;
    text-decoration: none;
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

    <h1>Tambah Barang</h1>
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
               placeholder="Contoh: SW-001" required>

        <label>Nama Barang</label>
        <input type="text" name="nama_barang"
               placeholder="Nama perangkat" required>

        <label>Kategori</label>
        <input type="text" name="kategori"
               placeholder="Contoh: Perangkat Jaringan" required>

        <label>Jumlah Stok</label>
        <input type="number" name="stok"
               min="0" placeholder="Masukkan jumlah" required>

        <label>Satuan</label>
        <input type="text" name="satuan"
               placeholder="Contoh: Unit, Box, Meter" required>

        <label>Kondisi Barang</label>
        <select name="kondisi" required>
            <option value="Baik">Baik</option>
            <option value="Rusak">Rusak</option>
        </select>

        <button type="submit">Simpan Barang</button>

    </form>

</div>

</body>
</html>
