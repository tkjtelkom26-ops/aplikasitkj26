
<?php
require_once 'koneksi.php';

$sql = "SELECT * FROM barang ORDER BY id ASC";
$result = $koneksi->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - WMS TKJ</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0b1020 !important;
            color: #e5e7eb !important;
        }

        .main-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            color: #ffffff;
            font-size: 28px;
            margin: 0 0 10px;
        }

        .page-header p {
            color: #94a3b8;
            margin: 0;
        }

        .inventory-panel {
            background: #151f36;
            border: 1px solid #293754;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .panel-header h2 {
            color: #ffffff;
            font-size: 21px;
            margin: 0;
        }

        .btn-tambah {
            display: inline-block;
            background: linear-gradient(100deg, #5145cd, #7564f5);
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-tambah:hover {
            opacity: 0.85;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th {
            background: #202e4b;
            color: #cbd5e1;
            padding: 15px 12px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid #394967;
        }

        td {
            padding: 14px 12px;
            color: #e2e8f0;
            border-bottom: 1px solid #293754;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #1c2944;
        }

        .badge-kondisi {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #123d34;
            color: #6ee7b7;
        }

        .aksi {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit {
            background: #2563eb;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 12px;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-edit:hover,
        .btn-hapus:hover {
            opacity: 0.8;
        }

        @media (max-width: 700px) {
            .inventory-panel {
                padding: 15px;
            }

            .page-header h1 {
                font-size: 22px;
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

    .main {
        margin: 0 !important;
    }
</style>

<div class="main-content">

    <div class="page-header">
        <h1>Warehouse Management System TKJ</h1>
        <p>Sistem Informasi Inventaris Laboratorium TKJ</p>
    </div>

    <div class="inventory-panel">

        <div class="panel-header">
            <h2>📦 Data Inventaris Barang</h2>

            <a href="tambah_barang.php" class="btn-tambah">
                + Tambah Barang
            </a>
        </div>

        <div class="table-container">
            <table>
                <thead>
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
                </thead>

                <tbody>
                    <?php while ($barang = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?= htmlspecialchars($barang['id']) ?></td>
                        <td><?= htmlspecialchars($barang['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($barang['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($barang['kategori']) ?></td>
                        <td><?= htmlspecialchars($barang['stok']) ?></td>
                        <td><?= htmlspecialchars($barang['satuan']) ?></td>
                        <td>
                            <span class="badge-kondisi">
                                <?= htmlspecialchars($barang['kondisi']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="edit_barang.php?id=<?= (int)$barang['id'] ?>"
                                   class="btn-edit">Edit</a>

                                <form action="hapus_barang.php"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?');">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$barang['id'] ?>">

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>

