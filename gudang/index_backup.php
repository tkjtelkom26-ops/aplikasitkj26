<?php
require_once 'koneksi.php';

$sql = "SELECT * FROM barang ORDER BY id ASC";
$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Warehouse TKJ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        h1 {
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #1e3a8a;
            color: white;
        }
    </style>
</head>

<body>
<?php include 'menu.php'; ?>

    <h1>Warehouse Management System TKJ</h1>
    <p>Sistem Informasi Inventaris Laboratorium TKJ</p>

    <h2>Data Inventaris Barang</h2>

    <br>

<a href="tambah_barang.php"
style="
    display: inline-block;
    background: #2563eb;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 20px;
">
    + Tambah Barang
</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Kondisi</th>
	    <th>Aksi</th>
        </tr>

        <?php while ($barang = $result->fetch_assoc()) : ?>

        <tr>
            <td><?= htmlspecialchars($barang['id']) ?></td>
            <td><?= htmlspecialchars($barang['kode_barang']) ?></td>
            <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
            <td><?= htmlspecialchars($barang['kategori']) ?></td>
            <td><?= htmlspecialchars($barang['stok']) ?></td>
            <td><?= htmlspecialchars($barang['satuan']) ?></td>
            <td><?= htmlspecialchars($barang['kondisi']) ?></td>
	    <td>
    <a href="edit_barang.php?id=<?= (int)$barang['id'] ?>">
        Edit
    </a>

    <form action="hapus_barang.php" method="POST"
          style="display:inline;"
          onsubmit="return confirm('Yakin ingin menghapus barang ini?');">

        <input type="hidden" name="id"
               value="<?= (int)$barang['id'] ?>">

        <button type="submit"
                style="background:#dc2626;color:white;
                       border:0;padding:8px 12px;
                       border-radius:5px;cursor:pointer;">
            Hapus
        </button>

    </form>
</td>
        </tr>

        <?php endwhile; ?>

    </table>

</body>
</html>
