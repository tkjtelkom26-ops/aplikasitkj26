
<?php
session_start();
require_once __DIR__ . '/koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {

        // Mencari akun berdasarkan username
        $stmt = $koneksi->prepare(
            "SELECT id, nama, username, password, role
             FROM pengguna
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->bind_param('s', $username);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $user = $hasil->fetch_assoc();
        $stmt->close();

        // Memeriksa password
        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header('Location: dashboard.php');
            exit;

        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login - Warehouse TKJ</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #172554;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.login-box {
    width: 100%;
    max-width: 420px;
    background: white;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 10px 35px #00000030;
}

.logo {
    text-align: center;
    font-size: 25px;
    font-weight: bold;
    color: #1e3a8a;
}

.logo span {
    color: #2563eb;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 30px;
}

h2 {
    color: #1e293b;
}

label {
    display: block;
    margin: 18px 0 8px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    background: #2563eb;
    border: none;
    border-radius: 7px;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 7px;
    font-size: 14px;
}

.footer {
    text-align: center;
    margin-top: 25px;
    color: #94a3b8;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="login-box">

    <div class="logo">
        WAREHOUSE <span>TKJ</span>
    </div>

    <p class="subtitle">
        Sistem Informasi Inventaris Laboratorium TKJ
    </p>

    <h2>Login Administrator</h2>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input
            type="text"
            name="username"
            placeholder="Masukkan username"
            autocomplete="username"
            required
        >

        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >

        <button type="submit">
            MASUK
        </button>

    </form>

    <div class="footer">
        Warehouse Management System TKJ<br>
        Laboratorium Teknik Komputer dan Jaringan
    </div>

</div>

</body>
</html>
