<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);                                                                             
session_start();
include 'koneksi.php';

$error = "";
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if ($password === $row['password']) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['kelas'] = $row['kelas'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login // WMS TKJ PORTAL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
/* === Modern Clean UI Override (Login) === */
html, body {
    background-color: #f4f6f9 !important;
    color: #1e293b !important;
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
}

.login-card,
.card,
.card-box,
form {
    background-color: #ffffff !important;
    color: #1e293b !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
}

h1, h2, h3, h4, h5, h6,
label,
.form-label {
    color: #0f172a !important;
}

.text-muted,
.text-secondary,
small {
    color: #64748b !important;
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

.btn-cyber,
.btn-cyber:hover,
button[type="submit"],
.btn-primary {
    background: #0d6efd !important;
    background-color: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #ffffff !important;
    filter: none !important;
    border-radius: 8px !important;
    font-weight: 700 !important;
}
/* === Perapihan Layout & Kotak Info Login === */
.login-card,
.login-box,
.card,
.card-box {
    max-width: 420px !important;
    width: 100% !important;
    margin-left: auto !important;
    margin-right: auto !important;
    padding: 28px !important;
    background-color: #ffffff !important;
    color: #1e293b !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08) !important;
}

/* Kotak info akun (admin_tkj / budi_tkj) */
.login-card > div:last-child,
.card > div:last-child,
.alert,
.demo-box,
.info-box {
    background-color: #f8fafc !important;
    color: #334155 !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 12px 14px !important;
    margin-top: 16px !important;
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
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <i class="bi bi-shield-lock-fill text-info fs-1"></i>
        <h4 class="fw-bold mono text-white mt-2">WMS TKJ PORTAL</h4>
        <small class="text-secondary mono">WAREHOUSE MANAGEMENT SYSTEM</small>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-danger py-2 small mb-3"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label small text-secondary fw-semibold">USERNAME</label>
            <input type="text" name="username" class="form-control mono" placeholder="admin_tkj / budi_tkj" required>
        </div>
        <div class="mb-4">
            <label class="form-label small text-secondary fw-semibold">PASSWORD</label>
            <input type="password" name="password" class="form-control mono" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn btn-cyber w-100 py-2">LOGIN SISTEM</button>
    </form>
    <div class="mt-4 p-3 rounded bg-black bg-opacity-25 border border-secondary border-opacity-25 small text-secondary mono">
        <div>Admin: <span class="text-info">admin_tkj</span> / <span class="text-light">admin123</span></div>
        <div>User: <span class="text-info">budi_tkj</span> / <span class="text-light">user123</span></div>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
