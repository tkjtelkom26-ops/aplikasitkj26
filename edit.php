<?php
include 'koneksi.php';

if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Admin';
$kelas_user   = $_SESSION['kelas'] ?? 'TKJ Division';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$brg = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$brg) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update_barang'])) {
    $kode   = strtoupper(trim($_POST['kode_barang']));
    $nama   = trim($_POST['nama_barang']);
    $kat    = trim($_POST['kategori']);
    $stok   = (int) $_POST['stok'];
    $rusak  = (int) $_POST['rusak'];
    $status = in_array($_POST['status_penanganan'], ['aman', 'perlu_tindakan', 'selesai'], true)
        ? $_POST['status_penanganan']
        : 'aman';

    $upd = $conn->prepare("UPDATE barang SET kode_barang = ?, nama_barang = ?, kategori = ?, stok = ?, rusak = ?, status_penanganan = ? WHERE id = ?");
    $upd->bind_param("sssiisi", $kode, $nama, $kat, $stok, $rusak, $status, $id);
    $upd->execute();
    $upd->close();

    $aksi   = "EDIT BARANG";
    $detail = "Memperbarui [$kode] $nama (Stok: $stok, Rusak: $rusak, Status: $status).";
    $log = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
    $log->bind_param("ssss", $aksi, $detail, $nama_lengkap, $kelas_user);
    $log->execute();
    $log->close();

    $conn->close();
    header("Location: index.php?status=sukses_edit");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Edit Perangkat // WMS TKJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #060913; color: #e2e8f0; }
        .mono { font-family: monospace; }
        .card-box { background: #11192e; border: 1px solid rgba(56,189,248,0.2); border-radius: 16px; max-width: 640px; margin: 40px auto; }
        .form-control, .form-select { background: #080d1a !important; color: #f8fafc !important; border-color: rgba(148,163,184,0.25) !important; }
/* === Modern Clean UI Override (Edit) === */
        body {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }

        .card,
        .card-box,
        .box,
        .panel,
        .table-responsive,
        form {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05) !important;
        }

        h1, h2, h3, h4, h5, h6,
        label,
        .form-label {
            color: #0f172a !important;
            font-weight: 700 !important;
        }

        .form-control,
        .form-select,
        input,
        select,
        textarea {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 9px 12px !important;
        }

        .form-control:focus,
        .form-select:focus,
        input:focus,
        select:focus,
        textarea:focus {
            background-color: #ffffff !important;
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.14) !important;
        }

        .btn,
        button,
        a.btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
        }
    </style>
</head>
<body class="p-3">
<div class="card-box p-4">
    <h5 class="fw-bold mono text-warning mb-3">Edit Data Perangkat & Penanganan</h5>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label small text-secondary">KODE SKU</label>
            <input type="text" name="kode_barang" class="form-control mono" value="<?php echo htmlspecialchars($brg['kode_barang']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label small text-secondary">NAMA PERANGKAT</label>
            <input type="text" name="nama_barang" class="form-control" value="<?php echo htmlspecialchars($brg['nama_barang']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label small text-secondary">KATEGORI</label>
            <input type="text" name="kategori" class="form-control mono" value="<?php echo htmlspecialchars($brg['kategori'] ?? 'Router'); ?>" required>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label small text-secondary">STOK TERSEDIA</label>
                <input type="number" name="stok" class="form-control mono" min="0" value="<?php echo (int)$brg['stok']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-secondary">UNIT RUSAK / KELUAR</label>
                <input type="number" name="rusak" class="form-control mono" min="0" value="<?php echo (int)($brg['rusak'] ?? 0); ?>" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small text-secondary">STATUS PENANGANAN</label>
            <select name="status_penanganan" class="form-select mono">
                <?php $cur_st = $brg['status_penanganan'] ?? 'aman'; ?>
                <option value="aman" <?php echo $cur_st === 'aman' ? 'selected' : ''; ?>>aman</option>
                <option value="perlu_tindakan" <?php echo $cur_st === 'perlu_tindakan' ? 'selected' : ''; ?>>perlu_tindakan</option>
                <option value="selesai" <?php echo $cur_st === 'selesai' ? 'selected' : ''; ?>>selesai</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" name="update_barang" class="btn btn-warning fw-bold text-dark">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>

