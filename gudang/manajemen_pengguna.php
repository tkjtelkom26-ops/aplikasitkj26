<?php
require_once 'admin.php';
require_once 'koneksi.php';

$pesan = '';

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'petugas';

    if ($nama === '' || $username === '' || $password === '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (!in_array($role, ['admin', 'petugas'], true)) {
        $pesan = 'Role tidak valid.';
    } elseif (strlen($password) < 12) {
        $pesan = 'Password minimal 12 karakter.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $koneksi->prepare(
            "INSERT INTO pengguna (nama, username, password, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param('ssss', $nama, $username, $hash, $role);

        if ($stmt->execute()) {
            $pesan = 'Pengguna berhasil ditambahkan.';
        } else {
            $pesan = 'Gagal menambahkan pengguna. Username mungkin sudah digunakan.';
        }

        $stmt->close();
    }
}

$result = $koneksi->query(
    "SELECT id, nama, username, role, tanggal_dibuat
     FROM pengguna ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Pengguna</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #0b1020;
    color: #e2e8f0;
    margin: 0;
    padding: 25px;
}

.container {
    max-width: 1100px;
    margin: 20px auto;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    color: #ffffff;
    font-size: 28px;
    margin-bottom: 8px;
}

.header p {
    color: #94a3b8;
    margin: 0;
}

.card {
    background: #111a31;
    border: 1px solid #253252;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 22px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.card h2 {
    color: #ffffff;
    font-size: 19px;
    margin-top: 0;
    margin-bottom: 20px;
}

label {
    display: block;
    color: #cbd5e1;
    font-weight: bold;
    margin-top: 15px;
    margin-bottom: 7px;
}

input,
select {
    width: 100%;
    padding: 13px;
    background: #0b1020;
    border: 1px solid #334155;
    border-radius: 8px;
    color: #ffffff;
    font-size: 14px;
    outline: none;
}

input:focus,
select:focus {
    border-color: #8b5cf6;
    box-shadow: 0 0 0 2px rgba(139,92,246,0.15);
}

select option {
    background: #111a31;
    color: white;
}

button {
    width: 100%;
    padding: 13px;
    margin-top: 22px;
    background: linear-gradient(135deg, #7c3aed, #4f46e5);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.pesan {
    background: #172554;
    color: #bfdbfe;
    border: 1px solid #1d4ed8;
    padding: 13px;
    border-radius: 8px;
    margin-bottom: 18px;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #1e293b;
    color: #a5b4fc;
    padding: 14px;
    text-align: left;
    font-size: 13px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #253252;
    color: #cbd5e1;
    font-size: 14px;
}

tr:hover td {
    background: #17233d;
}

.role {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.role-admin {
    background: #312e81;
    color: #c4b5fd;
}

.role-petugas {
    background: #164e63;
    color: #a5f3fc;
}

@media (max-width: 600px) {
    body {
        padding: 12px;
    }

    .card {
        padding: 17px;
    }

    .header h1 {
        font-size: 23px;
    }
}

/* === TEMA ECO-FRIENDLY GEN Z (DATA BARANG & MANAJEMEN BARANG) === */
body {
    background-color: #f2f7f4 !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 50%), radial-gradient(circle at bottom left, #d1fae5 0%, transparent 45%) !important;
    color: #0f2922 !important;
    font-family: "Plus Jakarta Sans", "Segoe UI", sans-serif !important;
}

.panel, .card, .box, .form-box, .table-box, [class*="card"], [class*="panel"] {
    background-color: #ffffff !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.05) !important;
}

h1, h2, h3, .page-title, .header-title {
    color: #064e3b !important;
    font-weight: 800 !important;
}

input, select, textarea {
    background-color: #f8fbf9 !important;
    border: 1.5px solid #cde0d5 !important;
    border-radius: 12px !important;
    color: #0f2922 !important;
    padding: 10px 14px !important;
}

input:focus, select:focus, textarea:focus {
    border-color: #10b981 !important;
    outline: none !important;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15) !important;
    background-color: #ffffff !important;
}

button, .btn, input[type="submit"] {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 12px !important;
    font-weight: 600 !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25) !important;
    cursor: pointer !important;
}

a[href*="hapus"], .btn-danger, .btn-delete {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
}

a[href*="edit"], .btn-warning, .btn-edit {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    padding: 6px 12px !important;
    text-decoration: none !important;
}

table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background: #ffffff !important;
}

th {
    background: #064e3b !important;
    color: #ecfdf5 !important;
    font-weight: 600 !important;
}

tr:nth-child(even) td { background-color: #f6faf8 !important; }
tr:hover td { background-color: #ecfdf5 !important; }

/* === FIX KOTAK UTAMA MENJADI KARTU PUTIH BENTO UI === */
.container, .wrapper, .content, .main-content, .form-container, .box, .panel, .card {
    background-color: #ffffff !important;
    background: #ffffff !important;
    color: #0f2922 !important;
    border: 1px solid #d8e8df !important;
    border-radius: 20px !important;
    box-shadow: 0 10px 30px rgba(6, 78, 59, 0.06) !important;
}

.main {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

label, p, span, td, li, small {
    color: #1e3a2f !important;
}

.wms-sidebar, .wms-sidebar * {
    color: inherit;
}
.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }
.wms-sidebar nav a { color: #d1fae5 !important; }
.wms-sidebar nav a.active, .wms-sidebar nav a:hover { color: #ffffff !important; }
.wms-sidebar nav a.logout { color: #fca5a5 !important; }

a[href*="dashboard"], a[href*="index"], .back-link {
    color: #059669 !important;
    font-weight: 600 !important;
}

th, th * {
    color: #ecfdf5 !important;
}

button, button *, .btn, .btn * {
    color: #ffffff !important;
}

/* === FIX SIDEBAR HIJAU HUTAN SERAGAM (FOTO 2) === */
.wms-sidebar, aside.wms-sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    background-color: #064e3b !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
}

.wms-sidebar .wms-logo { color: #ecfdf5 !important; }
.wms-sidebar .wms-logo span { color: #34d399 !important; }
.wms-sidebar .wms-subtitle { color: #a7f3d0 !important; }
.wms-sidebar .wms-menu-title { color: #6ee7b7 !important; }

.wms-sidebar nav a {
    background: transparent !important;
    color: #d1fae5 !important;
    border: none !important;
    border-radius: 14px !important;
}

.wms-sidebar nav a[href="../index.php"] {
    background: rgba(2, 44, 34, 0.65) !important;
    border: 1px solid rgba(110, 231, 183, 0.3) !important;
    color: #ecfdf5 !important;
}

.wms-sidebar nav a:hover,
.wms-sidebar nav a[href="../index.php"]:hover {
    background: rgba(52, 211, 153, 0.18) !important;
    color: #ffffff !important;
}

.wms-sidebar nav a.active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35) !important;
}

.wms-sidebar nav a.logout {
    color: #fca5a5 !important;
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<main class="main">
<div class="container">

    <div class="header">
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akun admin dan petugas gudang TKJ.</p>
    </div>

    <div class="card">
        <h2>Tambah Pengguna</h2>

        <?php if ($pesan !== ''): ?>
            <div class="pesan"><?= e($pesan) ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                   required maxlength="100"
                   placeholder="Masukkan nama lengkap">

            <label>Username</label>
            <input type="text" name="username"
                   required maxlength="50"
                   placeholder="Masukkan username">

            <label>Password (minimal 12 karakter)</label>
            <input type="password" name="password"
                   required minlength="12"
                   placeholder="Masukkan password">

            <label>Role Pengguna</label>
            <select name="role" required>
                <option value="petugas">Petugas</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">+ Tambah Pengguna</button>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Pengguna</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td><?= e($row['nama']) ?></td>
                        <td><?= e($row['username']) ?></td>
                        <td>
                            <span class="role <?= $row['role'] === 'admin' ? 'role-admin' : 'role-petugas' ?>">
                                <?= e($row['role']) ?>
                            </span>
                        </td>
                        <td><?= e($row['tanggal_dibuat'] ?? '') ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</main>

</body>
</html>
