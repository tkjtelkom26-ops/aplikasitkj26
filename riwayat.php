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
