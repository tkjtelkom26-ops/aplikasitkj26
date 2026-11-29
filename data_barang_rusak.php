<?php
// 1. PANGGIL FILE KONEKSI DATABASE
include 'koneksi.php'; 

// 2. QUERY UNTUK MENGAMBIL DATA
// Ganti 'barang_rusak' dengan nama tabel asli di database Anda
$query = "SELECT * FROM barang_rusak ORDER BY id DESC"; 
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang Rusak - WMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f2f7f4; font-family: "Segoe UI", sans-serif; }
        .konten-utama { max-width: 1200px; margin: 0 auto; padding: 80px 20px 40px; }
        .box { background: #fff; padding: 30px; border-radius: 20px; border: 1px solid #d8e8df; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #064e3b; color: white; }
    </style>
</head>
<body>

    <!-- Panggil Menu Samping -->
    <?php include 'wms-drawer.inc.php'; ?>

    <div class="konten-utama">
        <div class="box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 style="color: #064e3b; font-weight: bold; margin: 0;">Data Barang Rusak / Keluar</h2>
                <a href="index.php" class="btn btn-warning" style="background-color: #d97706; color: white; border: none;">+ Lapor Kerusakan</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kode SKU</th>
                            <th>Nama Perangkat</th>
                            <th>Jumlah Rusak</th>
                            <th>Keterangan</th>
                            <th>Pelapor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                // 3. SESUAIKAN NAMA KOLOM DI DATABASE ANDA
                                echo "<td>" . $row['tanggal'] . "</td>";
                                echo "<td>" . $row['kode_sku'] . "</td>";
                                echo "<td>" . $row['nama_perangkat'] . "</td>";
                                echo "<td>" . $row['jumlah_rusak'] . "</td>";
                                echo "<td>" . $row['keterangan'] . "</td>";
                                echo "<td>" . $row['nama_pelapor'] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center'>Belum ada data barang rusak/keluar.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>
