<?php
require_once 'auth.php';
wajib_admin();
require_once 'admin.php';
require_once 'koneksi.php';

$pesan = '';
$tipe_pesan = 'sukses';

function e($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_user'])) {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $username     = trim($_POST['username'] ?? '');
    $password     = $_POST['password'] ?? '';
    $kelas        = trim($_POST['kelas'] ?? '');
    $role         = $_POST['role'] ?? 'siswa';

    if ($nama_lengkap === '' || $username === '' || $password === '' || $kelas === '') {
        $pesan = 'Semua kolom wajib diisi.';
        $tipe_pesan = 'gagal';
    } elseif (!in_array($role, ['admin', 'siswa', 'user'], true)) {
        $pesan = 'Role tidak valid.';
        $tipe_pesan = 'gagal';
    } elseif (strlen($password) < 4) {
        $pesan = 'Password minimal 4 karakter.';
        $tipe_pesan = 'gagal';
    } else {
        $stmt = $koneksi->prepare("INSERT INTO users (username, password, role, nama_lengkap, kelas, status_akun) VALUES (?, ?, ?, ?, ?, 'aktif')");
        $stmt->bind_param('sssss', $username, $password, $role, $nama_lengkap, $kelas);
        if ($stmt->execute()) {
            $pesan = 'Akun pengguna berhasil ditambahkan.';
            $tipe_pesan = 'sukses';
        } else {
            $pesan = 'Gagal menambahkan pengguna. Username mungkin sudah dipakai.';
            $tipe_pesan = 'gagal';
        }
        $stmt->close();
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $current_username = $_SESSION['username'] ?? '';
    $cek = $koneksi->prepare("SELECT username FROM users WHERE id = ?");
    $cek->bind_param('i', $id_hapus);
    $cek->execute();
    $data_hapus = $cek->get_result()->fetch_assoc();
    $cek->close();

    if ($data_hapus && $data_hapus['username'] === $current_username) {
        $pesan = 'Tidak dapat menghapus akun yang sedang dipakai login.';
        $tipe_pesan = 'gagal';
    } elseif ($data_hapus) {
        $del = $koneksi->prepare("DELETE FROM users WHERE id = ?");
        $del->bind_param('i', $id_hapus);
        if ($del->execute()) {
            $pesan = 'Akun pengguna berhasil dihapus.';
            $tipe_pesan = 'sukses';
        }
        $del->close();
    }
}

$result = $koneksi->query("SELECT id, username, role, nama_lengkap, kelas, status_akun FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Pengguna - WMS TKJ</title>
<style>
.container { max-width: 1100px; margin: 0 auto; background: transparent !important; border: none !important; box-shadow: none !important; }
.header { margin-bottom: 24px; }
.header h1 { color: #064e3b !important; font-size: 26px; font-weight: 800; margin: 0 0 6px 0; }
.header p { color: #52796f !important; margin: 0; font-size: 14px; }
.card { background: #ffffff !important; border: 1px solid #d8e8df !important; padding: 26px; border-radius: 20px !important; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(6, 78, 59, 0.05) !important; }
.card h2 { color: #064e3b !important; font-size: 18px; font-weight: 700; margin: 0 0 18px 0; padding-bottom: 12px; border-bottom: 1px solid #e2eee7; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
label { display: block; color: #1e3a2f !important; font-weight: 600; font-size: 13px; margin-bottom: 6px; }
input, select { width: 100%; padding: 11px 14px !important; background: #f8fbf9 !important; border: 1.5px solid #cde0d5 !important; border-radius: 12px !important; color: #0f2922 !important; font-size: 14px; }
button.btn-simpan { padding: 12px 24px !important; margin-top: 20px; background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: #ffffff !important; border: none !important; border-radius: 12px !important; font-size: 14px; font-weight: 700; cursor: pointer; }
.pesan { padding: 14px 18px; border-radius: 14px; margin-bottom: 20px; font-size: 14px; font-weight: 600; }
.pesan.sukses { background: #dcfce7; color: #065f46 !important; border: 1px solid #86efac; }
.pesan.gagal { background: #fee2e2; color: #991b1b !important; border: 1px solid #fca5a5; }
.table-wrap { width: 100%; overflow-x: auto; }
table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 16px; overflow: hidden; }
th { background: #064e3b !important; color: #ecfdf5 !important; padding: 14px !important; text-align: left; font-size: 13px; }
td { padding: 14px !important; border-bottom: 1px solid #e6f0ea; color: #0f2922 !important; font-size: 14px; }
tr:nth-child(even) td { background: #f6faf8 !important; }
.badge-role { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; }
.role-admin { background: #d1fae5; color: #065f46 !important; }
.role-siswa { background: #e0f2fe; color: #075985 !important; }
.role-user  { background: #fef3c7; color: #92400e !important; }
.btn-hapus { display: inline-block; background: #ef4444 !important; color: #ffffff !important; padding: 6px 12px; border-radius: 10px; text-decoration: none; font-size: 12px; font-weight: 600; }
</style>
</head>
<body>
<?php include 'menu.php'; ?>
<div class="main">
<div class="container">
    <div class="header">
        <h1>Manajemen Pengguna Terpadu</h1>
        <p>Kelola akun login siswa, guru/petugas, dan administrator untuk seluruh sistem WMS TKJ.</p>
    </div>
    <?php if ($pesan !== ''): ?>
        <div class="pesan <?= e($tipe_pesan) ?>"><?= e($pesan) ?></div>
    <?php endif; ?>
    <div class="card">
        <h2>＋ Tambah Akun Pengguna Baru</h2>
        <form method="POST" action="">
            <div class="form-grid">
                <div><label>Nama Lengkap</label><input type="text" name="nama_lengkap" placeholder="Contoh: Ahmad Fauzi" required></div>
                <div><label>Kelas / Divisi</label><input type="text" name="kelas" placeholder="Contoh: XII TKJ 1" required></div>
                <div><label>Username Login</label><input type="text" name="username" placeholder="Contoh: ahmad_tkj" required></div>
                <div><label>Password</label><input type="text" name="password" placeholder="Minimal 4 karakter" required></div>
                <div>
                    <label>Peran (Role)</label>
                    <select name="role" required>
                        <option value="siswa">Siswa</option>
                        <option value="user">Guru / Petugas</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="tambah_user" class="btn-simpan">Simpan Akun Pengguna</button>
        </form>
    </div>
    <div class="card">
        <h2>▤ Daftar Akun Terdaftar</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Kelas / Divisi</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= e($row['nama_lengkap']) ?></strong></td>
                        <td><?= e($row['username']) ?></td>
                        <td><?= e($row['kelas']) ?></td>
                        <td><span class="badge-role role-<?= e($row['role']) ?>"><?= e($row['role']) ?></span></td>
                        <td><?= e(ucfirst($row['status_akun'])) ?></td>
                        <td>
                            <?php if ($row['username'] !== ($_SESSION['username'] ?? '')): ?>
                                <a href="?hapus=<?= (int)$row['id'] ?>" class="btn-hapus" onclick="return confirm('Hapus akun ini?')">Hapus</a>
                            <?php else: ?>
                                <span style="color:#64748b;font-size:12px;">Akun Aktif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</body>
</html>
