<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$current_role = $_SESSION['role'] ?? 'siswa';
$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Operator';
$kelas_user   = $_SESSION['kelas'] ?? 'TKJ Division';

// 1. Proses Pinjam Alat (Siswa & Admin)
if (isset($_POST['pinjam_alat'])) {
    try {
        $barang_id = (int) $_POST['barang_id'];
        $jumlah    = (int) $_POST['jumlah'];
        $peminjam  = trim($_POST['peminjam']);
        $kelas_p   = trim($_POST['kelas']);
        $keperluan = trim($_POST['keperluan']);

        $cek = $conn->prepare("SELECT kode_barang, nama_barang, stok FROM barang WHERE id = ?");
        $cek->bind_param("i", $barang_id);
        $cek->execute();
        $brg = $cek->get_result()->fetch_assoc();
        $cek->close();

        if (!$brg) {
            throw new Exception("Perangkat tidak ditemukan.");
        }
        if ($jumlah <= 0 || $jumlah > (int)$brg['stok']) {
            throw new Exception("Jumlah pinjam tidak valid atau melebihi stok (" . (int)$brg['stok'] . " unit).");
        }

        $stok_baru = (int)$brg['stok'] - $jumlah;
        $upd = $conn->prepare("UPDATE barang SET stok = ? WHERE id = ?");
        $upd->bind_param("ii", $stok_baru, $barang_id);
        $upd->execute();
        $upd->close();

        $ins = $conn->prepare("INSERT INTO peminjaman_lab (barang_id, kode_barang, nama_barang, jumlah, peminjam, kelas, keperluan, status_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, 'dipinjam')");
        $ins->bind_param("ississs", $barang_id, $brg['kode_barang'], $brg['nama_barang'], $jumlah, $peminjam, $kelas_p, $keperluan);
        $ins->execute();
        $ins->close();

        $aksi   = "PINJAM ALAT LAB";
        $detail = "$peminjam ($kelas_p) meminjam $jumlah unit [" . $brg['kode_barang'] . "] " . $brg['nama_barang'] . ". Keperluan: $keperluan";
        $log = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
        $log->bind_param("ssss", $aksi, $detail, $peminjam, $kelas_p);
        $log->execute();
        $log->close();

        header("Location: peminjaman.php?status=dipinjam");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR PEMINJAMAN]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='peminjaman.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

// 2. Proses Pengembalian Alat oleh Admin / Toolman
if (isset($_GET['kembali_id']) && in_array($current_role, ['admin', 'toolman'], true)) {
    try {
        $id_pinjam = (int) $_GET['kembali_id'];

        $cek = $conn->prepare("SELECT * FROM peminjaman_lab WHERE id = ? AND status_pinjam = 'dipinjam'");
        $cek->bind_param("i", $id_pinjam);
        $cek->execute();
        $pinjam = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($pinjam) {
            $stok_stmt = $conn->prepare("UPDATE barang SET stok = stok + ? WHERE id = ?");
            $stok_stmt->bind_param("ii", $pinjam['jumlah'], $pinjam['barang_id']);
            $stok_stmt->execute();
            $stok_stmt->close();

            $upd_p = $conn->prepare("UPDATE peminjaman_lab SET status_pinjam = 'dikembalikan', dikembalikan_pada = NOW() WHERE id = ?");
            $upd_p->bind_param("i", $id_pinjam);
            $upd_p->execute();
            $upd_p->close();

            $aksi   = "KEMBALI ALAT LAB";
            $detail = "Toolman/Admin menerima pengembalian " . $pinjam['jumlah'] . " unit [" . $pinjam['kode_barang'] . "] " . $pinjam['nama_barang'] . " dari " . $pinjam['peminjam'] . " (" . $pinjam['kelas'] . ").";
            $log = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
            $log->bind_param("ssss", $aksi, $detail, $nama_lengkap, $kelas_user);
            $log->execute();
            $log->close();
        }

        header("Location: peminjaman.php?status=dikembalikan");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR PENGEMBALIAN]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='peminjaman.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

$list_stok = $conn->query("SELECT id, kode_barang, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
$daftar_pinjam = $conn->query("SELECT * FROM peminjaman_lab ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Peminjaman Lab // WMS TKJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #060913; color: #e2e8f0; }
        .mono { font-family: monospace; }
        .card-box { background: #11192e; border: 1px solid rgba(56,189,248,0.2); border-radius: 16px; }
.form-control, .form-select { background-color: #ffffff !important; color: #111827 !important; border-color: #d1d5db !important; }
/* === Tema Terang Modern (Peminjaman Lab) === */
        body,
        .main-content,
        .content-wrapper,
        .container,
        .container-fluid {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
        }

        .card,
        .box,
        .panel,
        .table-responsive,
        form {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05) !important;
        }

        h1, h2, h3, h4, h5, h6,
        label,
        .form-label {
            color: #0f172a !important;
        }

        .form-control,
        .form-select,
        input,
        select,
        textarea {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
        }

        .btn-primary,
        .btn-info,
        button[type="submit"] {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        table {
            background-color: #ffffff !important;
            color: #1e293b !important;
        }

        table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }

        table tbody td {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border-color: #e2e8f0 !important;
        }    
/* === Modern Clean UI Override (Peminjaman Lab) === */
        body.p-4,
        body {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }

        .card-box,
        .card,
        .table-responsive {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05) !important;
        }

        h1, h2, h3, h4, h5, h6,
        .fw-bold {
            color: #0f172a !important;
        }

        .text-secondary,
        .text-muted {
            color: #64748b !important;
        }

        /* Tombol Navigasi & Aksi */
        .btn-info,
        .btn-primary {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        .btn-outline-info,
        .btn-outline-primary {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        .btn-outline-info:hover,
        .btn-outline-primary:hover {
            background-color: #f1f5f9 !important;
            color: #0d6efd !important;
        }

        /* Alert Status Terang */
        .alert,
        .alert-info {
            background-color: #eff6ff !important;
            border: 1px solid #bfdbfe !important;
            color: #1e3a8a !important;
            border-radius: 10px !important;
        }

        /* Form Input, Select, Textarea */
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

        /* Tabel Modern */
        table {
            background-color: #ffffff !important;
            color: #1e293b !important;
        }

        table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-bottom: 1px solid #cbd5e1 !important;
            padding: 12px 14px !important;
        }

        table tbody td {
            background-color: #ffffff !important;
            color: #1e293b !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding: 11px 14px !important;
            vertical-align: middle !important;
        }

        table tbody tr:hover td {
            background-color: #f8fafc !important;
        }

/* === TEMA ECO-FRIENDLY GEN Z (SOFT SAGE & BENTO UI) === */
:root {
    --eco-bg: #f2f7f4;
    --eco-sidebar: #064e3b;
    --eco-primary: #10b981;
    --eco-text: #0f2922;
    --eco-border: #d8e8df;
}

body {
    background-color: var(--eco-bg) !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 50%), radial-gradient(circle at bottom left, #d1fae5 0%, transparent 45%) !important;
    color: var(--eco-text) !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}

.sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    background-image: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
    box-shadow: 6px 0 24px rgba(6, 78, 59, 0.12) !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    bottom: 0 !important;
    width: 240px !important;
    z-index: 1050 !important;
}

.main-wrap {
    margin-left: 240px !important;
}

@media (max-width: 700px) {
    .sidebar { position: relative !important; width: 100% !important; height: auto !important; }
    .main-wrap { margin-left: 0 !important; }
}

.brand-box { border-bottom: 1px solid rgba(167, 243, 208, 0.15) !important; }
.brand-box div, .brand-box * { color: #ecfdf5 !important; }
.brand-box span { color: #34d399 !important; }
.brand-box small { color: #a7f3d0 !important; }

.nav-menu a {
    color: #d1fae5 !important;
    border-radius: 14px !important;
    padding: 11px 15px !important;
    margin-bottom: 5px !important;
    font-weight: 500 !important;
    transition: all 0.2s ease !important;
}

.nav-menu a i { color: #6ee7b7 !important; }

.nav-menu a:hover {
    background: rgba(52, 211, 153, 0.16) !important;
    color: #ffffff !important;
    transform: translateX(4px);
}

.nav-menu a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}

.nav-menu a.active i { color: #ffffff !important; }
.nav-menu a.text-danger, .nav-menu a.text-danger i { color: #fca5a5 !important; }

.card, .login-card, .panel, .bg-white {
    background-color: #ffffff !important;
    border: 1px solid var(--eco-border) !important;
    border-radius: 20px !important;
    box-shadow: 0 10px 30px rgba(6, 78, 59, 0.06) !important;
}

.form-control, .form-select, input, select, textarea {
    background-color: #f8fbf9 !important;
    border: 1.5px solid #cde0d5 !important;
    border-radius: 12px !important;
    color: var(--eco-text) !important;
    padding: 10px 14px !important;
}

.form-control:focus, .form-select:focus {
    border-color: var(--eco-primary) !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
    background-color: #ffffff !important;
}

.btn, button[type="submit"] {
    border-radius: 12px !important;
    font-weight: 600 !important;
    padding: 10px 18px !important;
}

.btn-primary, .btn-success, button[type="submit"] {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.28) !important;
}

table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
}

.table thead th, table th {
    background: #064e3b !important;
    color: #ecfdf5 !important;
    font-weight: 600 !important;
    border: none !important;
    padding: 14px !important;
}

table tbody tr:nth-child(even) td { background-color: #f6faf8 !important; }
table tbody tr:hover td { background-color: #ecfdf5 !important; }
</style>
</head>
<body class="p-4">
<div class="container-fluid" style="max-width: 1180px;">
    <div class="card-box p-4 mb-4 d-flex justify-content-between align-items-center">
        <div>
      <h4 class="fw-bold mb-1" style="color: #111827;">Modul Peminjaman & Pengembalian Lab</h4>
            <p class="text-secondary small mb-0">Siswa mengajukan peminjaman & toolman/admin memverifikasi pengembalian alat</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-sm btn-info fw-bold text-dark"><i class="bi bi-grid-1x2-fill me-1"></i>Command Center</a>
            <a href="riwayat.php" class="btn btn-sm btn-outline-info">Riwayat Log</a>
        </div>
    </div>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-info mb-4" style="background: rgba(56,189,248,0.15); color: #38bdf8; border: none;">
            <?php
                if ($_GET['status'] === 'dipinjam') echo "Peminjaman alat lab tercatat dan stok perangkat telah dikurangi.";
                elseif ($_GET['status'] === 'dikembalikan') echo "Pengembalian alat lab diverifikasi oleh toolman/admin dan stok telah dikembalikan.";
            ?>
        </div>
    <?php endif; ?>

    <div class="card-box p-4 mb-4">
        <h6 class="fw-bold mono text-info text-uppercase mb-3">Form Peminjaman Alat Praktik</h6>
        <form method="POST" action="" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small text-secondary">NAMA PEMINJAM</label>
                <input type="text" name="peminjam" class="form-control mono text-info" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-secondary">KELAS</label>
                <input type="text" name="kelas" class="form-control mono text-info" value="<?php echo htmlspecialchars($kelas_user); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-secondary">PILIH PERANGKAT</label>
                <select name="barang_id" class="form-select mono" required>
                    <?php while ($b = $list_stok->fetch_assoc()): ?>
                        <option value="<?php echo $b['id']; ?>">
                            [<?php echo htmlspecialchars($b['kode_barang']); ?>] <?php echo htmlspecialchars($b['nama_barang']); ?> (Stok: <?php echo (int)$b['stok']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary">JUMLAH UNIT</label>
                <input type="number" name="jumlah" class="form-control mono" min="1" placeholder="1" required>
            </div>
            <div class="col-md-9">
                <label class="form-label small text-secondary">KEPERLUAN PRAKTIK / TUGAS</label>
                <input type="text" name="keperluan" class="form-control" placeholder="Contoh: Praktik routing static & crimping kabel UTP" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" name="pinjam_alat" class="btn btn-info w-100 py-2 fw-bold text-dark">AJUKAN PINJAM</button>
            </div>
        </form>
    </div>

    <div class="card-box p-4">
        <h6 class="fw-bold mono text-warning text-uppercase mb-3">Daftar Peminjaman Alat Lab</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Perangkat</th>
                        <th>Jumlah</th>
                        <th>Peminjam</th>
                        <th>Kelas</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <?php if (in_array($current_role, ['admin', 'toolman'], true)): ?>
                            <th class="text-end">Aksi Toolman/Admin</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($daftar_pinjam && $daftar_pinjam->num_rows > 0): while ($p = $daftar_pinjam->fetch_assoc()): ?>
                    <tr>
                        <td class="mono text-info"><?php echo htmlspecialchars($p['kode_barang']); ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($p['nama_barang']); ?></td>
                        <td class="mono fw-bold"><?php echo (int)$p['jumlah']; ?></td>
                        <td class="mono small"><?php echo htmlspecialchars($p['peminjam']); ?></td>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($p['kelas']); ?></td>
                        <td class="small"><?php echo htmlspecialchars($p['keperluan']); ?></td>
                        <td>
                            <?php if ($p['status_pinjam'] === 'dipinjam'): ?>
                                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle mono">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle mono">Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                        <?php if (in_array($current_role, ['admin', 'toolman'], true)): ?>
                            <td class="text-end">
                                <?php if ($p['status_pinjam'] === 'dipinjam'): ?>
                                    <a href="peminjaman.php?kembali_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-success fw-semibold">Verifikasi Kembali</a>
                                <?php else: ?>
                                    <span class="text-secondary small mono">Selesai</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Belum ada data peminjaman alat lab.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
