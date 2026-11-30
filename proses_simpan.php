<?php
// 1. Panggil koneksi database
include 'koneksi.php';
$koneksi = $conn;

// ==========================================
// PROSES SIMPAN BARANG MASUK
// ==========================================
if (isset($_POST['submit'])) {
    $nama_pelapor = mysqli_real_escape_string($koneksi, $_POST['nama_pelapor']);
    $kelas_pelapor = mysqli_real_escape_string($koneksi, $_POST['kelas_pelapor']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $stok = (int)$_POST['stok'];
    $tanggal = date('Y-m-d H:i:s'); // Waktu saat ini

    // ⚠️ SESUAIKAN NAMA TABEL DAN KOLOM DATABASE ANDA DI SINI
    $query = "INSERT INTO barang_masuk (tanggal, nama_pelapor, kelas_pelapor, kategori, kode_sku, nama_perangkat, jumlah) 
              VALUES ('$tanggal', '$nama_pelapor', '$kelas_pelapor', '$kategori', '$kode_barang', '$nama_barang', '$stok')";
    
    if (mysqli_query($koneksi, $query)) {
        // Jika berhasil, kembalikan ke dashboard dengan status sukses
        header("Location: index.php?status=sukses_masuk");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}

// ==========================================
// PROSES SIMPAN BARANG RUSAK / KELUAR
// ==========================================
elseif (isset($_POST['lapor_rusak'])) {
    $nama_pelapor = mysqli_real_escape_string($koneksi, $_POST['nama_pelapor']);
    $kelas_pelapor = mysqli_real_escape_string($koneksi, $_POST['kelas_pelapor']);
    $barang_id = (int)$_POST['barang_id'];
    $jumlah_rusak = (int)$_POST['jumlah_rusak'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $tanggal = date('Y-m-d H:i:s');

    // ⚠️ SESUAIKAN NAMA TABEL DAN KOLOM DATABASE ANDA DI SINI
    $query = "INSERT INTO barang_rusak (tanggal, nama_pelapor, kelas_pelapor, barang_id, jumlah_rusak, keterangan) 
              VALUES ('$tanggal', '$nama_pelapor', '$kelas_pelapor', '$barang_id', '$jumlah_rusak', '$keterangan')";
    
    if (mysqli_query($koneksi, $query)) {
        // Opsional: Kurangi stok di tabel barang utama di sini jika perlu
        
        header("Location: index.php?status=sukses_rusak");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}

// Jika tidak ada form yang disubmit, kembalikan ke index
else {
    header("Location: index.php");
}
?>
