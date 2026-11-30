<?php
include 'koneksi.php';

if (!isset($_SESSION['username']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$nama_lengkap = $_SESSION['nama_lengkap'] ?? 'Admin';
$kelas_user   = $_SESSION['kelas'] ?? 'TKJ Division';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$status = 'sukses_hapus';

if ($id > 0) {
    $cek = $conn->prepare("SELECT kode_barang, nama_barang FROM barang WHERE id = ?");
    $cek->bind_param("i", $id);
    $cek->execute();
    $brg = $cek->get_result()->fetch_assoc();
    $cek->close();

    if ($brg) {
        try {
            $del = $conn->prepare("DELETE FROM barang WHERE id = ?");
            $del->bind_param("i", $id);
            if (!$del->execute() || $del->affected_rows < 1) {
                throw new Exception('gagal');
            }
            $del->close();

            $aksi   = "HAPUS BARANG";
            $detail = "Menghapus perangkat [" . $brg['kode_barang'] . "] " . $brg['nama_barang'] . " dari inventaris.";
            $log = $conn->prepare("INSERT INTO riwayat_log (aksi, detail, pelapor, kelas) VALUES (?, ?, ?, ?)");
            $log->bind_param("ssss", $aksi, $detail, $nama_lengkap, $kelas_user);
            $log->execute();
            $log->close();
        } catch (Throwable $e) {
            $status = 'gagal_hapus';
        }
    }
}

$conn->close();
header("Location: index.php?status=" . $status);
exit;
