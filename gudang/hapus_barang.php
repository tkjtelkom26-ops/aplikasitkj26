
<?php
require_once 'koneksi.php';

// Hanya menerima permintaan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Metode tidak diizinkan.");
}

// Mengambil ID barang
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID barang tidak valid.");
}

// Menghapus barang menggunakan prepared statement
$sql = $koneksi->prepare(
    "DELETE FROM barang WHERE id = ?"
);

$sql->bind_param("i", $id);

if ($sql->execute()) {

    if ($sql->affected_rows > 0) {
        header("Location: index.php?deleted=1");
        exit;
    }

    echo "Barang tidak ditemukan.";

} else {
    echo "Gagal menghapus barang.";
}

$sql->close();
?>
