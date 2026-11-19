<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$current_role = $_SESSION['role'];
$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Operator';
$kelas_user   = $_SESSION['kelas'] ?? 'TKJ Division';

$logs = $conn->query("SELECT * FROM riwayat_log ORDER BY id DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Riwayat & Log Detail // WMS TKJ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #060913; color: #e2e8f0; }
        .mono { font-family: monospace; }
        .card-box { background: #11192e; border: 1px solid rgba(56,189,248,0.2); border-radius: 16px; }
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
/* === Modern Clean UI Override (Riwayat) === */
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

        .btn,
        button,
        a.btn {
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
</style>
</head>
<body class="p-4">
<div class="container-fluid" style="max-width: 1150px;">
    <div class="card-box p-4 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1" style="color: #111827;">Riwayat & Log Detail Aktivitas</h4>
            <p class="text-secondary small mb-0">Jejak audit pelaporan siswa & tindak lanjut toolman / admin</p>
        </div>
        <a href="index.php" class="btn btn-sm btn-info fw-bold text-dark"><i class="bi bi-arrow-left me-1"></i>Kembali ke Command Center</a>
    </div>

    <div class="card-box p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Aksi</th>
                        <th>Detail Kejadian</th>
                        <th>Pelapor / Eksekutor</th>
                        <th>Kelas / Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($logs && $logs->num_rows > 0): while ($l = $logs->fetch_assoc()): ?>
                    <tr>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($l['created_at']); ?></td>
                        <td><span class="badge bg-info bg-opacity-15 text-info border border-info border-opacity-25 mono"><?php echo htmlspecialchars($l['aksi']); ?></span></td>
                        <td><?php echo htmlspecialchars($l['detail']); ?></td>
                        <td class="mono small text-info"><?php echo htmlspecialchars($l['pelapor']); ?></td>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($l['kelas']); ?></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Belum ada catatan log.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
