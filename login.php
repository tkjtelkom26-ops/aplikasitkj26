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
/* === Perapihan Tampilan Login Terang Modern === */
        html, body {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
        }

        .card,
        .card-box,
        .login-card,
        .login-box,
        .box,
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

        button[type="submit"],
        .btn-primary,
        .btn-info {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: #ffffff !important;
            border-radius: 8px !important;
            font-weight: 700 !important;
        }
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
