<?php
require_once 'auth.php';
wajib_admin();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    exit("ID barang tidak valid.");
}

try {
    $sql = $koneksi->prepare("DELETE FROM barang WHERE id = ?");
    $sql->bind_param("i", $id);
    $sql->execute();

    if ($sql->affected_rows > 0) {
        header("Location: index.php?deleted=1");
    } else {
        header("Location: index.php?error=notfound");
    }
    $sql->close();
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1451) {
        header("Location: index.php?error=relasi");
        exit;
    }
    header("Location: index.php?error=gagal");
    exit;
}
?>
