<?php
$host = "localhost";
$user = "admin_tkj";
$password = "28ecd9b2626c142f9e8cce12c027e1715742bc364fd6460d";
$database = "gudang_tkj";

// Membuat koneksi ke database
$koneksi = new mysqli(
    $host,
    $user,
    $password,
    $database
);

// Memeriksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

// Mengatur karakter database
$koneksi->set_charset("utf8mb4");
?>
