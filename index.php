<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$current_user = $_SESSION['username'];
$current_role = $_SESSION['role'];
$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Operator';
$kelas_user   = $_SESSION['kelas'] ?? 'TKJ Division';

// 1. Proses Tambah Barang Masuk (Siswa & Admin)
if (isset($_POST['submit'])) {
    try {
        $kode          = strtoupper(trim($_POST['kode_barang']));
        $nama          = trim($_POST['nama_barang']);
        $kategori      = trim($_POST['kategori']);
        $stok_val      = (int) $_POST['stok'];
        $nama_pelapor  = trim($_POST['nama_pelapor']);
        $kelas_pelapor = trim($_POST['kelas_pelapor']);
        $identitas_gab = $nama_pelapor . " (" . $kelas_pelapor . ")";

        $stmt = $conn->prepare("INSERT INTO barang (kode_barang, nama_barang, kategori, stok, pelapor, rusak, status_penanganan) VALUES (?, ?, ?, ?, ?, 0, 'aman') ON DUPLICATE KEY UPDATE stok = stok + VALUES(stok), pelapor = VALUES(pelapor)");
        $stmt->bind_param("sssis", $kode, $nama, $kategori, $stok_val, $identitas_gab);
        $stmt->execute();
        $stmt->close();

        $log_aksi   = "BARANG MASUK";
        $log_detail = "Menambahkan perangkat [$kode] $nama ($kategori) sejumlah $stok_val unit.";
        $stmt_log   = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
        $stmt_log->bind_param("ssss", $log_aksi, $log_detail, $nama_pelapor, $kelas_pelapor);
        $stmt_log->execute();
        $stmt_log->close();

        header("Location: index.php?status=sukses_tambah");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR TAMBAH BARANG]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='index.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

// 2. Proses Laporan Barang Rusak / Keluar (Siswa & Admin)
if (isset($_POST['lapor_rusak'])) {
    try {
        $barang_id     = (int) $_POST['barang_id'];
        $jumlah_rusak  = (int) $_POST['jumlah_rusak'];
        $keterangan    = trim($_POST['keterangan']);
        $nama_pelapor  = trim($_POST['nama_pelapor']);
        $kelas_pelapor = trim($_POST['kelas_pelapor']);

        $cek = $conn->prepare("SELECT kode_barang, nama_barang, stok, rusak FROM barang WHERE id = ?");
        $cek->bind_param("i", $barang_id);
        $cek->execute();
        $brg = $cek->get_result()->fetch_assoc();
        $cek->close();

        if (!$brg) {
            throw new Exception("Perangkat tidak ditemukan.");
        }
        if ($jumlah_rusak <= 0 || $jumlah_rusak > (int)$brg['stok']) {
            throw new Exception("Jumlah rusak/keluar tidak valid atau melebihi stok (" . (int)$brg['stok'] . " unit).");
        }

        $stok_baru  = (int)$brg['stok'] - $jumlah_rusak;
        $rusak_baru = (int)$brg['rusak'] + $jumlah_rusak;

        $upd = $conn->prepare("UPDATE barang SET stok = ?, rusak = ?, status_penanganan = 'perlu_tindakan' WHERE id = ?");
        $upd->bind_param("iii", $stok_baru, $rusak_baru, $barang_id);
        $upd->execute();
        $upd->close();

        $log_aksi   = "LAPOR RUSAK/KELUAR";
        $log_detail = "Melaporkan $jumlah_rusak unit [" . $brg['kode_barang'] . "] " . $brg['nama_barang'] . " rusak/keluar. Ket: $keterangan";
        $stmt_log   = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
        $stmt_log->bind_param("ssss", $log_aksi, $log_detail, $nama_pelapor, $kelas_pelapor);
        $stmt_log->execute();
        $stmt_log->close();

        header("Location: index.php?status=sukses_rusak");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR LAPOR RUSAK]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='index.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

// 3. Proses Tindak Lanjut Selesai oleh Admin / Toolman
if (isset($_GET['selesai_id']) && $current_role === 'admin') {
    try {
        $id_selesai = (int) $_GET['selesai_id'];
        $cek = $conn->prepare("SELECT kode_barang, nama_barang FROM barang WHERE id = ?");
        $cek->bind_param("i", $id_selesai);
        $cek->execute();
        $brg = $cek->get_result()->fetch_assoc();
        $cek->close();

        if ($brg) {
            $upd = $conn->prepare("UPDATE barang SET status_penanganan = 'selesai' WHERE id = ?");
            $upd->bind_param("i", $id_selesai);
            $upd->execute();
            $upd->close();

            $log_aksi   = "SELESAI DITANGANI";
            $log_detail = "Admin/Toolman menandai penanganan [" . $brg['kode_barang'] . "] " . $brg['nama_barang'] . " sebagai SELESAI.";
            $stmt_log   = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
            $stmt_log->bind_param("ssss", $log_aksi, $log_detail, $nama_lengkap, $kelas_user);
            $stmt_log->execute();
            $stmt_log->close();
        }

        header("Location: index.php?status=sukses_selesai");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR TINDAK LANJUT]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='index.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

// 4. Proses Tambah Data Siswa / Pegawai & Role (Khusus Admin)
if (isset($_POST['tambah_akun']) && $current_role === 'admin') {
    try {
        $u_nama  = trim($_POST['u_nama']);
        $u_kelas = trim($_POST['u_kelas']);
        $u_user  = trim($_POST['u_username']);
        $u_pass  = trim($_POST['u_password']);
        $u_role  = $_POST['u_role'] === 'admin' ? 'admin' : 'siswa';

        $cek_u = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $cek_u->bind_param("s", $u_user);
        $cek_u->execute();
        if ($cek_u->get_result()->num_rows > 0) {
            throw new Exception("Username '$u_user' sudah terdaftar.");
        }
        $cek_u->close();

        $ins_u = $conn->prepare("INSERT INTO users (username, password, role, nama_lengkap, kelas, status_akun) VALUES (?, ?, ?, ?, ?, 'aktif')");
        $ins_u->bind_param("sssss", $u_user, $u_pass, $u_role, $u_nama, $u_kelas);
        $ins_u->execute();
        $ins_u->close();

        $log_aksi   = "TAMBAH AKUN";
        $log_detail = "Mendaftarkan akun [$u_user] ($u_nama - $u_kelas) dengan role '$u_role'.";
        $stmt_log   = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
        $stmt_log->bind_param("ssss", $log_aksi, $log_detail, $nama_lengkap, $kelas_user);
        $stmt_log->execute();
        $stmt_log->close();

        header("Location: index.php?status=sukses_akun");
        exit;
    } catch (Exception $e) {
        die("<div style='background:#111;color:#ff5555;padding:20px;font-family:monospace;'><h3>[ERROR TAMBAH AKUN]:</h3> " . htmlspecialchars($e->getMessage()) . "<br><br><a href='index.php' style='color:#38bdf8;'>Kembali</a></div>");
    }
}

// Statistik Command Center
$stat_query = $conn->query("SELECT 
    COUNT(*) AS total_jenis, 
    COALESCE(SUM(stok), 0) AS total_stok, 
    COALESCE(SUM(rusak), 0) AS total_rusak,
    SUM(CASE WHEN status_penanganan = 'perlu_tindakan' THEN 1 ELSE 0 END) AS perlu_tindakan
    FROM barang");
$stats = $stat_query->fetch_assoc();

$pencarian = isset($_GET['cari']) ? trim($_GET['cari']) : "";
$filter    = isset($_GET['filter']) ? $_GET['filter'] : "semua";
$where_clauses = [];
$params = [];
$types = "";

if ($pencarian !== "") {
    $where_clauses[] = "(kode_barang LIKE ? OR nama_barang LIKE ? OR kategori LIKE ? OR pelapor LIKE ?)";
    $like = "%" . $pencarian . "%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "ssss";
}
if ($filter === "perlu_tindakan") { $where_clauses[] = "status_penanganan = 'perlu_tindakan'"; }
elseif ($filter === "selesai") { $where_clauses[] = "status_penanganan = 'selesai'"; }
elseif ($filter === "aman") { $where_clauses[] = "status_penanganan = 'aman'"; }

$sql = "SELECT * FROM barang";
if (!empty($where_clauses)) { $sql .= " WHERE " . implode(" AND ", $where_clauses); }
$sql .= " ORDER BY id DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}


$daftar_barang_select = $conn->query("SELECT id, kode_barang, nama_barang, stok FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
$daftar_users = ($current_role === 'admin') ? $conn->query("SELECT username, nama_lengkap, kelas, role, status_akun FROM users ORDER BY id DESC") : null;
$notif_query = $conn->query("SELECT id, aksi, detail, pelapor, kelas, created_at FROM riwayat_log 
    WHERE aksi IN ('BARANG MASUK', 'LAPOR RUSAK/KELUAR', 'PINJAM ALAT LAB', 'KEMBALI ALAT LAB') 
    ORDER BY id DESC LIMIT 5");
$notifikasi_list = [];
if ($notif_query) {
    while ($n = $notif_query->fetch_assoc()) {
        $notifikasi_list[] = $n;
    }
}
$jumlah_notif = count($notifikasi_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WMS TKJ // Command Center 2-Way</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
        :root {
            --bg-page: #f4f6f9;
            --bg-card: #ffffff;
            --bg-soft: #f8fafc;
            --border-light: #e5e7eb;
            --text-dark: #111827;
            --text-sub: #6b7280;
            --navy-header: #1e3a8a;
            --sidebar-w: 240px;
        }

        body {
            background-color: var(--bg-page);
            color: var(--text-dark);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 0.92rem;
            margin: 0;
        }

        .mono {
            font-family: 'JetBrains Mono', monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Sidebar Terang */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background-color: var(--bg-card);
            border-right: 1px solid var(--border-light);
            display: flex;
            flex-direction: column;
            z-index: 1020;
        }

        .brand-box {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-light);
        }

        .nav-menu {
            list-style: none;
            margin: 0;
            padding: 12px 10px;
            flex: 1;
        }

        .nav-menu li + li {
            margin-top: 2px;
        }

.nav-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: #374151;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-menu a i {
            color: var(--navy-header);
            font-size: 1rem;
        }

        .nav-menu a:hover {
            background-color: #e8eefc;
            color: var(--navy-header);
        }

        .nav-menu a.active {
            background-color: var(--navy-header);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-menu a.active i {
            color: #ffffff;
        }
        /* Area Utama */
        .main-wrap {
            margin-left: var(--sidebar-w);
            padding: 26px 32px 44px;
            max-width: 1400px;
        }

        .card-clean {
            background-color: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .kpi-box {
            background-color: var(--bg-card);
            border: 1px solid var(--border-light);
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .kpi-icon {
            font-size: 1.25rem;
            line-height: 1;
            margin-bottom: 10px;
        }

        .kpi-label {
            font-size: 0.82rem;
            color: var(--text-sub);
            font-weight: 500;
        }

        .kpi-num {
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-top: 4px;
            line-height: 1.2;
        }

        .form-control,
        .form-select {
            background-color: #ffffff !important;
            color: var(--text-dark) !important;
            border: 1px solid #d1d5db !important;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy-header) !important;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.12) !important;
        }

        .table-navy thead th {
            background-color: var(--navy-header) !important;
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.82rem;
            border: none;
            padding: 11px 14px;
        }

        .table-navy tbody td {
            padding: 11px 14px;
            vertical-align: middle;
            border-color: var(--border-light);
            color: var(--text-dark);
        }

        .notif-menu {
            width: 350px;
            background-color: #ffffff;
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 12px;
        }

        .notif-row + .notif-row {
            border-top: 1px solid var(--border-light);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .main-wrap {
                margin-left: 0;
                padding: 18px;
            }
        }
/* Tampilan modern yang langsung terlihat tanpa mengubah layout */
        .kpi-box {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-top: 4px solid #1e3a8a !important;
            border-radius: 12px !important;
            padding: 18px 20px !important;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06) !important;
        }

        .kpi-box .fw-bold,
        .kpi-box h2,
        .kpi-box h3 {
            font-size: 1.95rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.03em !important;
        }

        .form-control,
        .form-select {
            background-color: #f1f5f9 !important;
            border: 1px solid #94a3b8 !important;
            border-radius: 8px !important;
            color: #0f172a !important;
            font-weight: 500 !important;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff !important;
            border-color: #1e3a8a !important;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.18) !important;
        }

        .btn {
            border-radius: 8px !important;
            font-weight: 700 !important;
        }

        table thead th {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
            font-size: 0.76rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-bottom: 2px solid #1e3a8a !important;
            padding: 12px 14px !important;
        }

        table tbody tr:nth-child(even) td {
            background-color: #f8fafc !important;
        }

        table tbody tr:hover td {
            background-color: #eff6ff !important;
        }
/* Gaya Dashboard Terang Modern (Ala Referensi Panel Admin) */
        .sidebar {
            background: linear-gradient(180deg, #1d4ed8 0%, #1e40af 100%) !important;
            border-right: none !important;
            color: #ffffff !important;
            box-shadow: 4px 0 18px rgba(15, 23, 42, 0.08) !important;
        }

        .sidebar .brand-box {
            border-bottom: 1px solid rgba(255, 255, 255, 0.16) !important;
        }

        .sidebar .brand-box div,
        .sidebar .brand-box small,
        .sidebar .brand-box span {
            color: #ffffff !important;
        }

        .sidebar .nav-menu a {
            color: rgba(255, 255, 255, 0.92) !important;
            border-radius: 10px !important;
            font-weight: 500 !important;
            transition: all 0.15s ease !important;
        }

        .sidebar .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
        }

        .sidebar .nav-menu a.active {
            background-color: #ffffff !important;
            color: #1d4ed8 !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14) !important;
        }

        .sidebar .nav-menu a.active i {
            color: #1d4ed8 !important;
        }

        /* Kartu KPI & Panel Utama */
        .kpi-box {
            background-color: #ffffff !important;
            border: 1px solid #dbe3ee !important;
            border-radius: 12px !important;
            padding: 18px 20px !important;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04) !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease !important;
        }

        .kpi-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(29, 78, 216, 0.09) !important;
        }

        .kpi-box .fw-bold,
        .kpi-box h2,
        .kpi-box h3 {
            font-size: 1.85rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.03em !important;
            color: #0f172a !important;
        }

        .card,
        .table-responsive,
        .box-form {
            background-color: #ffffff !important;
            border: 1px solid #dbe3ee !important;
            border-radius: 12px !important;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04) !important;
        }

        /* Form Input & Select */
        .form-control,
        .form-select {
            background-color: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 9px 12px !important;
            color: #0f172a !important;
            font-weight: 500 !important;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #ffffff !important;
            border-color: #1d4ed8 !important;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15) !important;
        }

        /* Tombol */
        .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: transform 0.12s ease, box-shadow 0.15s ease !important;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12) !important;
        }

        /* Header & Baris Tabel */
        table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.04em !important;
            text-transform: uppercase !important;
            border-top: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #cbd5e1 !important;
            padding: 12px 14px !important;
        }

        table tbody td {
            border-color: #e2e8f0 !important;
            vertical-align: middle !important;
            padding: 11px 14px !important;
        }

        table tbody tr:hover td {
            background-color: #f8fafc !important;
        }
/* Penyempurnaan Detail Ala Referensi Panel Admin */
        .sidebar {
            background: linear-gradient(180deg, #0d6efd 0%, #1d4ed8 100%) !important;
            border-right: none !important;
            box-shadow: 4px 0 20px rgba(13, 110, 253, 0.14) !important;
        }

        .sidebar .nav-menu a {
            padding: 10px 14px !important;
            margin-bottom: 4px !important;
            border-radius: 10px !important;
            font-size: 0.9rem !important;
        }

        .sidebar .nav-menu a.active {
            background-color: #ffffff !important;
            color: #0d6efd !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16) !important;
        }

        .sidebar .nav-menu a.active i {
            color: #0d6efd !important;
        }

        /* Kartu KPI & Kotak Informasi */
        .kpi-box {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 18px 20px !important;
            background: #ffffff !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease !important;
        }

        .kpi-box:hover {
            transform: translateY(-2px) !important;
            border-color: #93c5fd !important;
            box-shadow: 0 8px 20px rgba(13, 110, 253, 0.1) !important;
        }

        /* Kartu Form, Tabel & Panel */
        .card,
        .table-responsive,
        .box-form {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            background: #ffffff !important;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04) !important;
        }

        /* Input & Dropdown */
        .form-control,
        .form-select {
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            padding: 9px 12px !important;
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15) !important;
        }

        /* Tombol */
        .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
            transition: transform 0.12s ease, box-shadow 0.15s ease !important;
        }

        .btn:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12) !important;
        }

        /* Tabel Rapi & Tegas */
        table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-top: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #cbd5e1 !important;
            padding: 12px 14px !important;
        }

        table tbody td {
            border-color: #e2e8f0 !important;
            padding: 12px 14px !important;
            vertical-align: middle !important;
        }

        table tbody tr:hover td {
            background-color: #f8fafc !important;
        }
/* === Samakan Nuansa Visual Persis Seperti Referensi (Tanpa Ubah Layout/Fitur) === */
        body {
            background-color: #f4f6f9 !important;
            color: #1e293b !important;
        }

        /* Sidebar Biru Terang Penuh + Menu Aktif Kartu Putih */
        .sidebar {
            background: linear-gradient(180deg, #0d6efd 0%, #0b5ed7 100%) !important;
            border-right: none !important;
            color: #ffffff !important;
            box-shadow: 2px 0 12px rgba(13, 110, 253, 0.12) !important;
        }

        .sidebar .brand-box {
            border-bottom: 1px solid rgba(255, 255, 255, 0.18) !important;
            padding-bottom: 14px !important;
        }

        .sidebar .brand-box div,
        .sidebar .brand-box small,
        .sidebar .brand-box span {
            color: #ffffff !important;
        }

        .sidebar .nav-menu a {
            color: rgba(255, 255, 255, 0.95) !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            margin-bottom: 4px !important;
            font-weight: 500 !important;
            transition: all 0.15s ease !important;
        }

        .sidebar .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.16) !important;
            color: #ffffff !important;
        }

        .sidebar .nav-menu a.active {
            background-color: #ffffff !important;
            color: #0d6efd !important;
            font-weight: 700 !important;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.12) !important;
        }

        .sidebar .nav-menu a.active i {
            color: #0d6efd !important;
        }

        /* Kartu Profil Bawah Sidebar Jadi Putih Bersih Seperti Referensi */
        .sidebar > div[class*="rounded"] {
            background-color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.65) !important;
            border-radius: 10px !important;
            color: #1e293b !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14) !important;
        }

        .sidebar > div[class*="rounded"] div,
        .sidebar > div[class*="rounded"] span {
            color: #1e293b !important;
        }

        /* Kartu KPI Putih dengan Garis Aksen Atas Berwarna */
        .kpi-box {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-top: 3px solid #0d6efd !important;
            border-radius: 10px !important;
            padding: 16px 20px !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
        }

        .kpi-box:nth-child(2) {
            border-top-color: #198754 !important;
        }

        .kpi-box:nth-child(3) {
            border-top-color: #f59e0b !important;
        }

        .kpi-box:nth-child(4) {
            border-top-color: #0ea5e9 !important;
        }

        .kpi-box .fw-bold,
        .kpi-box h2,
        .kpi-box h3 {
            font-size: 1.85rem !important;
            font-weight: 800 !important;
            color: #0f172a !important;
        }

        /* Panel / Kartu / Tabel */
        .card,
        .table-responsive,
        .box-form {
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px !important;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
        }

        /* Input & Select */
        .form-control,
        .form-select {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            color: #0f172a !important;
            padding: 9px 12px !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.14) !important;
        }

        /* Tombol */
        .btn {
            border-radius: 8px !important;
            font-weight: 600 !important;
        }

        /* Header Tabel Abu-Abu Terang Seperti Referensi */
        table thead th {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border-top: 1px solid #e2e8f0 !important;
            border-bottom: 1px solid #cbd5e1 !important;
            padding: 11px 14px !important;
        }

        table tbody td {
            border-color: #e2e8f0 !important;
            padding: 11px 14px !important;
            vertical-align: middle !important;
        }
/* === Gaya Dashboard Terang Modern (Aman untuk Form & PHP yang Ada) === */
body {
    background-color: #f1f5f9 !important;
    color: #0f172a !important;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
}

.card,
.card-body,
form.row.g-2.mb-4 {
    background-color: #ffffff !important;
    color: #0f172a !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05) !important;
}

form.row.g-2.mb-4 {
    padding: 16px !important;
}

label,
.form-label {
    font-size: 0.78rem !important;
    font-weight: 700 !important;
    letter-spacing: 0.03em !important;
    text-transform: uppercase !important;
    color: #334155 !important;
}

.form-control,
.form-select,
input[type="text"],
input[type="number"],
input[type="password"],
select,
textarea {
    background-color: #f8fafc !important;
    color: #0f172a !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    padding: 9px 12px !important;
}

.form-control:focus,
.form-select:focus {
    background-color: #ffffff !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
}

button[name="submit"],
.btn-info {
    background-color: #1d4ed8 !important;
    border-color: #1d4ed8 !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    font-weight: 700 !important;
}

button[name="lapor_rusak"],
.btn-warning {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    font-weight: 700 !important;
}

button[name="tambah_akun"] {
    background-color: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
    border-radius: 10px !important;
    font-weight: 700 !important;
}

table,
.table {
    background-color: #ffffff !important;
    color: #0f172a !important;
    border-radius: 12px !important;
    overflow: hidden !important;
}

table thead th,
.table thead th {
    background-color: #f8fafc !important;
    color: #475569 !important;
    font-size: 0.78rem !important;
    text-transform: uppercase !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

table tbody td,
.table tbody td {
    border-color: #f1f5f9 !important;
    vertical-align: middle !important;
}
/* Badge Status Tabel Kontras & Modern */
table tbody td .badge {
  display: inline-flex !important;
  align-items: center !important;
  padding: 5px 10px !important;
  border-radius: 999px !important;
  font-size: 0.75rem !important;
  font-weight: 600 !important;
  letter-spacing: 0.01em !important;
}

table tbody td .badge.text-info,
table tbody td .badge.bg-info {
  background-color: #dcfce7 !important;
  color: #166534 !important;
  border-color: #86efac !important;
}

table tbody td .badge.text-success,
table tbody td .badge.bg-success {
  background-color: #dcfce7 !important;
  color: #166534 !important;
  border-color: #86efac !important;
}

table tbody td .badge.text-danger,
table tbody td .badge.bg-danger {
  background-color: #fee2e2 !important;
  color: #991b1b !important;
  border-color: #fca5a5 !important;
}

/* Profil User Menyatu dengan Sidebar Biru */
.sidebar .card,
.sidebar .user-box,
.sidebar [class*="profile"],
.sidebar [class*="user"] {
  background: rgba(255, 255, 255, 0.12) !important;
  color: #ffffff !important;
  border: 1px solid rgba(255, 255, 255, 0.18) !important;
  border-radius: 12px !important;
}

.sidebar .card *,
.sidebar .user-box *,
.sidebar [class*="profile"] *,
.sidebar [class*="user"] * {
  color: #ffffff !important;
}

/* Tema Biru Dongker Seragam Modul Gudang */
body { background-color: #f1f5f9 !important; color: #1e293b !important; }
.sidebar { background-color: #172554 !important; color: #ffffff !important; border-right: none !important; }
.brand-box { border-bottom: 1px solid rgba(255,255,255,0.12) !important; }
.brand-box * { color: #ffffff !important; }
.brand-box small { color: #cbd5e1 !important; }
.nav-menu a { color: #e2e8f0 !important; padding: 11px 14px !important; border-radius: 8px !important; }
.nav-menu a i { color: #93c5fd !important; }
.nav-menu a:hover, .nav-menu a.active { background-color: #2563eb !important; color: #ffffff !important; }
.nav-menu a:hover i, .nav-menu a.active i { color: #ffffff !important; }
.nav-menu a.text-danger, .nav-menu a.text-danger i { color: #fca5a5 !important; }
.sidebar > div:last-child { background: rgba(255,255,255,0.08) !important; border-color: rgba(255,255,255,0.15) !important; }
.sidebar > div:last-child * { color: #e2e8f0 !important; }
.table thead th, table th { background-color: #1e3a8a !important; color: #ffffff !important; }

/* Fix Final: Paksa Sidebar Biru Dongker & Posisi Kiri Persis Modul Gudang */
.sidebar {
    background: #172554 !important;
    background-image: none !important;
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
    .sidebar {
        position: relative !important;
        width: 100% !important;
        height: auto !important;
    }
    .main-wrap {
        margin-left: 0 !important;
    }
}

/* === TEMA ECO-FRIENDLY GEN Z (SOFT SAGE & BENTO UI) === */
:root {
    --eco-bg: #f2f7f4;
    --eco-sidebar: #064e3b;
    --eco-primary: #10b981;
    --eco-accent: #84cc16;
    --eco-text: #0f2922;
    --eco-muted: #52796f;
    --eco-border: #d8e8df;
}

body {
    background-color: var(--eco-bg) !important;
    background-image: radial-gradient(circle at top right, #dcfce7 0%, transparent 45%) !important;
    color: var(--eco-text) !important;
    font-family: "Plus Jakarta Sans", sans-serif !important;
}

/* Sidebar Deep Forest */
.sidebar {
    background: linear-gradient(180deg, #064e3b 0%, #022c22 100%) !important;
    border-right: 1px solid rgba(167, 243, 208, 0.15) !important;
    box-shadow: 6px 0 24px rgba(6, 78, 59, 0.12) !important;
}

.brand-box {
    border-bottom: 1px solid rgba(167, 243, 208, 0.15) !important;
}

.brand-box div {
    color: #ecfdf5 !important;
    letter-spacing: 0.5px;
}

.brand-box span {
    color: #34d399 !important;
}

.brand-box small {
    color: #a7f3d0 !important;
}

.nav-menu a {
    color: #d1fae5 !important;
    border-radius: 14px !important;
    padding: 11px 15px !important;
    margin-bottom: 5px !important;
    font-weight: 500 !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.nav-menu a i {
    color: #6ee7b7 !important;
}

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

.nav-menu a.active i {
    color: #ffffff !important;
}

/* Bento Cards & Panels */
.card, .panel, [class*="stat-card"], .bg-white {
    background-color: #ffffff !important;
    border: 1px solid var(--eco-border) !important;
    border-radius: 18px !important;
    box-shadow: 0 8px 24px rgba(6, 78, 59, 0.04) !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease !important;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(6, 78, 59, 0.08) !important;
}

/* Form & Input Modern */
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

/* Tombol Pill & Segar */
.btn {
    border-radius: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 0.2px;
    padding: 10px 18px !important;
}

.btn-primary, .btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    border: none !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.28) !important;
}

.btn-warning, .btn-danger {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    border: none !important;
    color: #ffffff !important;
}

/* Tabel Modern */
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

table tbody tr:nth-child(even) td {
    background-color: #f6faf8 !important;
}

table tbody tr:hover td {
    background-color: #ecfdf5 !important;
}
</style>
</head>
<body>
<aside class="sidebar">
    <div class="brand-box">
        <div class="fw-bold mono fs-5" style="color: var(--navy-header);">WMS<span style="color: #2563eb;">//TKJ</span></div>
        <small class="mono" style="font-size: 0.7rem; color: var(--text-sub);">COMMAND CENTER 2-WAY</small>
    </div>
    <ul class="nav-menu">
        <li><a href="index.php" class="<?php echo empty($_GET['filter']) ? 'active' : ''; ?>"><i class="bi bi-grid-1x2-fill"></i> Command Center</a></li>
        <li><a href="riwayat.php"><i class="bi bi-clock-history"></i> Riwayat & Log Detail</a></li>
        <li><a href="peminjaman.php"><i class="bi bi-arrow-left-right"></i> Peminjaman Lab</a></li>
        <li><a href="gudang/dashboard.php"><i class="bi bi-box-seam"></i> Modul Gudang</a></li>
        <li><a href="index.php?filter=perlu_tindakan" class="<?php echo (($_GET['filter'] ?? '') === 'perlu_tindakan') ? 'active' : ''; ?>"><i class="bi bi-exclamation-octagon"></i> Perlu Tindakan</a></li>
        <li><a href="index.php?filter=selesai" class="<?php echo (($_GET['filter'] ?? '') === 'selesai') ? 'active' : ''; ?>"><i class="bi bi-check2-circle"></i> Selesai Ditangani</a></li>
        <li><a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right text-danger"></i> Logout</a></li>
    </ul>
    <div class="p-3 m-3 rounded-3" style="background: var(--bg-soft); border: 1px solid var(--border-light);">
        <div class="mono small fw-bold" style="color: var(--text-dark);"><?php echo htmlspecialchars($nama_lengkap); ?></div>
        <div class="mono small" style="color: var(--text-sub);"><?php echo htmlspecialchars($kelas_user); ?></div>
        <div class="mono small mt-1" style="color: var(--text-sub);">ROLE: <span class="text-uppercase fw-semibold" style="color: var(--navy-header);"><?php echo htmlspecialchars($current_role); ?></span></div>
    </div>
</aside>
<main class="main-wrap">
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-dark); font-size: 1.75rem;">Dashboard</h2>
            <p class="mb-0" style="color: var(--text-sub); font-size: 0.9rem;">Selamat datang di Warehouse Management System TKJ</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="dropdown">
                <button class="btn btn-sm bg-white border text-dark fw-medium shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell me-1"></i> Notif Masuk / Keluar
                    <?php if ($jumlah_notif > 0): ?>
                        <span class="badge rounded-pill bg-primary ms-1"><?php echo $jumlah_notif; ?></span>
                    <?php endif; ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end notif-menu shadow">
                    <div class="d-flex justify-content-between align-items-center pb-2 mb-1" style="border-bottom: 1px solid var(--border-light);">
                        <span class="small fw-semibold text-dark">Arus Barang Terbaru</span>
                        <a href="riwayat.php" class="small text-decoration-none fw-medium" style="color: var(--navy-header);">Lihat Semua</a>
                    </div>
                    <?php if ($jumlah_notif > 0): ?>
                        <?php foreach ($notifikasi_list as $nt): ?>
                            <?php $is_masuk = (strpos($nt['aksi'], 'MASUK') !== false || strpos($nt['aksi'], 'KEMBALI') !== false); ?>
                            <div class="notif-row py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge <?php echo $is_masuk ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis'; ?>">
                                        <?php echo htmlspecialchars($nt['aksi']); ?>
                                    </span>
                                    <small class="text-muted mono" style="font-size: 0.72rem;"><?php echo htmlspecialchars($nt['created_at']); ?></small>
                                </div>
                                <div class="small text-dark mt-1"><?php echo htmlspecialchars($nt['detail']); ?></div>
                                <div class="small text-muted mt-1">Oleh: <?php echo htmlspecialchars($nt['pelapor']); ?> (<?php echo htmlspecialchars($nt['kelas']); ?>)</div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted small py-3 text-center">Belum ada notifikasi barang masuk atau keluar.</div>
                    <?php endif; ?>
                </div>
            </div>
            <span class="bg-white border rounded-pill px-3 py-1 fw-medium shadow-sm" style="color: #374151; font-size: 0.85rem;">
                <?php echo ($current_role === 'admin') ? 'Administrator' : 'Siswa'; ?>
            </span>
        </div>
    </div>
    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-info alert-dismissible fade show border-0 mb-4" style="background: rgba(56,189,248,0.15); color: #38bdf8;" role="alert">
            <strong>[SYSTEM LOG]:</strong>
            <?php
                if ($_GET['status'] == 'sukses_tambah') echo "Laporan barang masuk tersimpan dan tercatat di log.";
                elseif ($_GET['status'] == 'sukses_rusak') echo "Laporan barang rusak/keluar tercatat; stok diperbarui & menunggu tindak lanjut.";
                elseif ($_GET['status'] == 'sukses_selesai') echo "Tindak lanjut barang telah ditandai SELESAI oleh admin/toolman.";
                elseif ($_GET['status'] == 'sukses_akun') echo "Data siswa/pegawai baru beserta role berhasil ditambahkan.";
                elseif ($_GET['status'] == 'sukses_hapus') echo "Barang berhasil dihapus dari inventaris.";
                elseif ($_GET['status'] == 'gagal_hapus') echo "Barang tidak bisa dihapus karena sudah punya riwayat transaksi, laporan, atau stock opname.";
            ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="kpi-box"><div class="text-secondary small text-uppercase">Total Jenis SKU</div><h2 class="fw-bold mono text-white mb-0"><?php echo $stats['total_jenis']; ?></h2></div></div>
        <div class="col-sm-6 col-xl-3"><div class="kpi-box"><div class="text-secondary small text-uppercase">Stok Tersedia</div><h2 class="fw-bold mono text-info mb-0"><?php echo $stats['total_stok']; ?></h2></div></div>
        <div class="col-sm-6 col-xl-3"><div class="kpi-box"><div class="text-secondary small text-uppercase">Unit Rusak / Keluar</div><h2 class="fw-bold mono text-warning mb-0"><?php echo $stats['total_rusak']; ?></h2></div></div>
        <div class="col-sm-6 col-xl-3"><div class="kpi-box"><div class="text-secondary small text-uppercase">Perlu Tindakan</div><h2 class="fw-bold mono text-danger mb-0"><?php echo $stats['perlu_tindakan']; ?></h2></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <h6 class="fw-bold mono text-info text-uppercase mb-3"><i class="bi bi-box-arrow-in-down me-2"></i>Form Laporan Barang Masuk</h6>
                <form method="POST" action="">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">NAMA PELAPOR (Bisa Diganti)</label>
                            <input type="text" name="nama_pelapor" class="form-control mono text-info" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">KELAS (Bisa Diganti)</label>
                            <input type="text" name="kelas_pelapor" class="form-control mono text-info" value="<?php echo htmlspecialchars($kelas_user); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">KATEGORI</label>
                        <select name="kategori" class="form-select mono" required>
                            <option value="Router">Router / Gateway</option>
                            <option value="Switch">Switch Hub</option>
                            <option value="Kabel">Kabel UTP / Fiber Optic</option>
                            <option value="Access Point">Access Point / WiFi</option>
                            <option value="Server/PC">Server / Workstation</option>
                            <option value="Tools">Tools & Crimping</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">KODE SKU</label>
                            <input type="text" name="kode_barang" class="form-control mono" placeholder="RTR-001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">JUMLAH STOK</label>
                            <input type="number" name="stok" class="form-control mono" min="0" placeholder="10" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">NAMA PERANGKAT</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="MikroTik hEX RB750Gr3" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-info w-100 py-2 fw-bold text-dark">KIRIM LAPORAN MASUK</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="glass-panel p-4 h-100">
                <h6 class="fw-bold mono text-warning text-uppercase mb-3"><i class="bi bi-tools me-2"></i>Form Laporan Barang Rusak / Keluar</h6>
                <form method="POST" action="">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">NAMA PELAPOR (Bisa Diganti)</label>
                            <input type="text" name="nama_pelapor" class="form-control mono text-info" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-secondary">KELAS (Bisa Diganti)</label>
                            <input type="text" name="kelas_pelapor" class="form-control mono text-info" value="<?php echo htmlspecialchars($kelas_user); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">PILIH PERANGKAT</label>
                        <select name="barang_id" class="form-select mono" required>
                            <?php while ($b = $daftar_barang_select->fetch_assoc()): ?>
                                <option value="<?php echo $b['id']; ?>">
                                    [<?php echo htmlspecialchars($b['kode_barang']); ?>] <?php echo htmlspecialchars($b['nama_barang']); ?> (Stok: <?php echo $b['stok']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small text-secondary">JUMLAH UNIT</label>
                            <input type="number" name="jumlah_rusak" class="form-control mono" min="1" placeholder="1" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small text-secondary">KETERANGAN RUSAK / KELUAR</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Port LAN mati / Praktik lab" required>
                        </div>
                    </div>
                    <button type="submit" name="lapor_rusak" class="btn btn-warning w-100 py-2 fw-bold text-dark">KIRIM LAPORAN RUSAK / KELUAR</button>
                </form>
            </div>
        </div>
    </div>

    <?php if ($current_role === 'admin'): ?>
    <div class="glass-panel p-4 mb-4">
        <h6 class="fw-bold mono text-info text-uppercase mb-3"><i class="bi bi-person-plus-fill me-2"></i>Manajemen Siswa & Pegawai (Tambah Akun & Role)</h6>
        <form method="POST" action="" class="row g-2 mb-4">
            <div class="col-md-3">
                <input type="text" name="u_nama" class="form-control form-control-sm" placeholder="Nama Lengkap Siswa / Pegawai" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="u_kelas" class="form-control form-control-sm mono" placeholder="Kelas / Toolman" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="u_username" class="form-control form-control-sm mono" placeholder="Username" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="u_password" class="form-control form-control-sm mono" placeholder="Password" required>
            </div>
            <div class="col-md-2">
                <select name="u_role" class="form-select form-select-sm mono" required>
                    <option value="siswa">Role: Siswa</option>
                    <option value="admin">Role: Admin / Toolman</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" name="tambah_akun" class="btn btn-sm btn-info w-100 fw-bold text-dark">Simpan</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas / Jabatan</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = $daftar_users->fetch_assoc()): ?>
                    <tr>
                        <td class="mono text-info"><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['nama_lengkap']); ?></td>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($u['kelas']); ?></td>
                        <td><span class="badge <?php echo $u['role'] === 'admin' ? 'bg-info text-dark' : 'bg-secondary text-light'; ?> mono"><?php echo htmlspecialchars($u['role']); ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div class="glass-panel p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div class="d-flex gap-2">
                <a href="index.php" class="badge text-decoration-none <?php echo $filter=='semua'?'bg-info text-dark':'bg-dark text-secondary border border-secondary'; ?>">Semua</a>
                <a href="index.php?filter=perlu_tindakan" class="badge text-decoration-none <?php echo $filter=='perlu_tindakan'?'bg-danger text-white':'bg-dark text-secondary border border-secondary'; ?>">Perlu Tindakan</a>
                <a href="index.php?filter=selesai" class="badge text-decoration-none <?php echo $filter=='selesai'?'bg-success text-white':'bg-dark text-secondary border border-secondary'; ?>">Selesai</a>
            </div>
            <form method="GET" action="" class="d-flex gap-2">
                <input type="text" name="cari" class="form-control form-control-sm" placeholder="Cari SKU / Nama / Pelapor..." value="<?php echo htmlspecialchars($pencarian); ?>">
                <button type="submit" class="btn btn-sm btn-info fw-semibold">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode SKU</th>
                        <th>Kategori</th>
                        <th>Nama Perangkat</th>
                        <th>Stok</th>
                        <th>Rusak/Keluar</th>
                        <th>Pelapor</th>
                        <th>Status Penanganan</th>
                        <?php if ($current_role === 'admin'): ?>
                            <th class="text-end">Tindak Lanjut Admin</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): while ($row = $result->fetch_assoc()): $st = $row['status_penanganan'] ?? 'aman'; ?>
                    <tr>
                        <td class="mono text-info"><?php echo htmlspecialchars($row['kode_barang']); ?></td>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($row['kategori'] ?? 'Router'); ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                        <td class="mono fw-bold text-info"><?php echo (int)$row['stok']; ?></td>
                        <td class="mono fw-bold text-warning"><?php echo (int)($row['rusak'] ?? 0); ?></td>
                        <td class="mono small text-secondary"><?php echo htmlspecialchars($row['pelapor'] ?? '-'); ?></td>
                        <td>
                            <?php if ($st === 'perlu_tindakan'): ?>
                                <span class="badge bg-danger bg-opacity-20 text-danger border border-danger border-opacity-50">Perlu Tindakan</span>
                            <?php elseif ($st === 'selesai'): ?>
                                <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-50">Selesai</span>
                            <?php else: ?>
                                <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-50">Aman</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($current_role === 'admin'): ?>
                            <td class="text-end">
                                <?php if ($st === 'perlu_tindakan'): ?>
                                    <a href="index.php?selesai_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success me-1">Selesai Tangani</a>
                                <?php endif; ?>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning me-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus data ini?')"><i class="bi bi-trash3"></i></a>
                            </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="8" class="text-center py-4 text-secondary">Belum ada data perangkat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const icons = ["bi-box-seam", "bi-layers", "bi-exclamation-triangle", "bi-check2-circle"];
    document.querySelectorAll(".kpi-box").forEach((box, idx) => {
        if (!box.querySelector(".kpi-badge-icon")) {
            const span = document.createElement("span");
            span.className = "kpi-badge-icon d-inline-flex align-items-center justify-content-center rounded-3 me-2";
            span.style.cssText = "width:34px;height:34px;background:#eff6ff;color:#0d6efd;font-size:1rem;float:right;";
            span.innerHTML = `<i class="bi ${icons[idx % icons.length]}"></i>`;
            box.prepend(span);
        }
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const icons = ["bi-box-seam", "bi-layers", "bi-exclamation-triangle", "bi-check2-circle"];
    document.querySelectorAll(".kpi-box").forEach((box, idx) => {
        if (!box.querySelector(".kpi-badge-icon")) {
            const span = document.createElement("span");
            span.className = "kpi-badge-icon d-inline-flex align-items-center justify-content-center rounded-3 me-2";
            span.style.cssText = "width:34px;height:34px;background:#eff6ff;color:#0d6efd;font-size:1rem;float:right;";
            span.innerHTML = `<i class="bi ${icons[idx % icons.length]}"></i>`;
            box.prepend(span);
        }
    });
});
</script>
<?php include 'wms-drawer.inc.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
