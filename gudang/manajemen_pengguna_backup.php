<?php
require_once 'admin.php';
require_once 'koneksi.php';

$pesan = '';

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
body {
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 25px;
}
.container {
    max-width: 1000px;
    margin: auto;
}
.card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 20px;
}
input, select, button {
    padding: 11px;
    margin: 7px 0;
    width: 100%;
    box-sizing: border-box;
}
button {
    background: #2563eb;
    color: white;
    border: 0;
    border-radius: 6px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
.pesan {
    background: #dbeafe;
    padding: 12px;
    margin-bottom: 15px;
}
</style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">
<h1>Manajemen Pengguna</h1>

<div class="card">
<h2>Tambah Pengguna</h2>

<?php if ($pesan !== ''): ?>
<div class="pesan">
<?= htmlspecialchars($pesan) ?>
</div>
<?php endif; ?>

<form method="POST">
<label>Nama Lengkap</label>
<input type="text" name="nama" required maxlength="100">

<label>Username</label>
<input type="text" name="username" required maxlength="50">

<label>Password (minimal 12 karakter)</label>
<input type="password" name="password" required minlength="12">

<label>Role</label>
<select name="role" required>
<option value="petugas">Petugas</option>
<option value="admin">Admin</option>
</select>

<button type="submit">Tambah Pengguna</button>
</form>
</div>

<div class="card">
<h2>Daftar Pengguna</h2>

<table>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Tanggal Dibuat</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?= (int)$row['id'] ?></td>
<td><?= htmlspecialchars($row['nama']) ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= htmlspecialchars($row['role']) ?></td>
<td><?= htmlspecialchars($row['tanggal_dibuat'] ?? '') ?></td>
</tr>
<?php endwhile; ?>

</table> </div> </div>

</body>
</html>
