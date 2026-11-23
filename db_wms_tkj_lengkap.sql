-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: db_wms_tkj
-- ------------------------------------------------------
-- Server version	8.4.13-0ubuntu0.26.04.2

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `barang`
--

DROP TABLE IF EXISTS `barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `barang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `satuan` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Unit',
  `kondisi` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Baik',
  `rusak` int DEFAULT '0',
  `status_penanganan` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'aman',
  `pelapor` varchar(150) COLLATE utf8mb4_general_ci DEFAULT 'Sistem',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang`
--

LOCK TABLES `barang` WRITE;
/*!40000 ALTER TABLE `barang` DISABLE KEYS */;
INSERT INTO `barang` VALUES (2,'KBL-001','Kabel UTP Belden Cat6','Kabel & Konektor',10,'Box','Baik',1,'perlu_tindakan','Sistem'),(5,'SSD-001','SSD V-GEN','Perangkat Laptop & komputer',12,'unit','Baik',0,'aman','Sistem'),(6,'USB001','USB LAN','Perangkat Laptop & komputer',17,'unit','Baik',0,'aman','Sistem'),(7,'kabel lan','lan','Perangkat Laptop & komputer',4,'unit','Baik',0,'aman','Sistem');
/*!40000 ALTER TABLE `barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `laporan_barang_rusak`
--

DROP TABLE IF EXISTS `laporan_barang_rusak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `laporan_barang_rusak` (
  `id` int NOT NULL AUTO_INCREMENT,
  `barang_id` int NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_rusak` datetime DEFAULT CURRENT_TIMESTAMP,
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('Belum diperbaiki','Selesai diperbaiki','Dihapus') COLLATE utf8mb4_general_ci DEFAULT 'Belum diperbaiki',
  PRIMARY KEY (`id`),
  KEY `fk_laporan_barang_rusak` (`barang_id`),
  CONSTRAINT `fk_laporan_barang_rusak` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `laporan_barang_rusak`
--

LOCK TABLES `laporan_barang_rusak` WRITE;
/*!40000 ALTER TABLE `laporan_barang_rusak` DISABLE KEYS */;
/*!40000 ALTER TABLE `laporan_barang_rusak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peminjaman_lab`
--

DROP TABLE IF EXISTS `peminjaman_lab`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peminjaman_lab` (
  `id` int NOT NULL AUTO_INCREMENT,
  `barang_id` int NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `jumlah` int NOT NULL,
  `peminjam` varchar(120) NOT NULL,
  `kelas` varchar(60) NOT NULL,
  `keperluan` varchar(255) NOT NULL,
  `status_pinjam` enum('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  `dipinjam_pada` datetime DEFAULT CURRENT_TIMESTAMP,
  `dikembalikan_pada` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peminjaman_lab`
--

LOCK TABLES `peminjaman_lab` WRITE;
/*!40000 ALTER TABLE `peminjaman_lab` DISABLE KEYS */;
INSERT INTO `peminjaman_lab` VALUES (1,5,'RTR-001','MikroTik hEX RB750Gr3',1,'Admin Jaringan','Guru/Administrator','praktek','dikembalikan','2026-11-21 18:24:14','2026-11-21 18:27:42'),(2,2,'KBL-001','Kabel UTP Belden Cat6',1,'siswa','XII TKJ 1','mikrotik','dipinjam','2026-11-23 17:47:34',NULL);
/*!40000 ALTER TABLE `peminjaman_lab` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','petugas') COLLATE utf8mb4_general_ci DEFAULT 'petugas',
  `tanggal_dibuat` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,'Administrator TKJ','admin','$2y$12$gSwWFvxuZy4E83NHxEIx1uHU2vptk6CJ9UT4WP/6xZPitVdfLmUtG','admin','2026-11-17 07:48:30');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_log`
--

DROP TABLE IF EXISTS `riwayat_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `aksi` varchar(50) NOT NULL,
  `detail` text NOT NULL,
  `pelapor` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_log`
--

LOCK TABLES `riwayat_log` WRITE;
/*!40000 ALTER TABLE `riwayat_log` DISABLE KEYS */;
INSERT INTO `riwayat_log` VALUES (1,'TAMBAH BARANG','Menambahkan perangkat [1] kabel lan cat 6 (Kabel) sejumlah 1 unit.','Admin Jaringan','Guru/Administrator','2026-11-19 02:44:51'),(2,'TAMBAH BARANG','Menambahkan perangkat [BRG1] 1 (Switch) sejumlah 1 unit.','agus','XII TKJ 1','2026-11-19 02:48:38'),(3,'TAMBAH BARANG','Menambahkan perangkat [BRG1] router tplink (Router) sejumlah 2 unit.','fatul','XII TKJ 1','2026-11-19 02:56:22'),(4,'HAPUS BARANG','Menghapus perangkat [BRG1] router tplink dari inventaris.','Admin Jaringan','Guru/Administrator','2026-11-19 05:25:01'),(5,'HAPUS BARANG','Menghapus perangkat [BRG1] 1 dari inventaris.','Admin Jaringan','Guru/Administrator','2026-11-19 05:25:04'),(6,'PINJAM ALAT LAB','Admin Jaringan (Guru/Administrator) meminjam 1 unit [RTR-001] MikroTik hEX RB750Gr3. Keperluan: praktek','Admin Jaringan','Guru/Administrator','2026-11-21 18:24:14'),(7,'KEMBALI ALAT LAB','Toolman/Admin menerima pengembalian 1 unit [RTR-001] MikroTik hEX RB750Gr3 dari Admin Jaringan (Guru/Administrator).','Admin Jaringan','Guru/Administrator','2026-11-21 18:27:42'),(8,'LAPOR RUSAK/KELUAR','Melaporkan 1 unit [SWT-001] Cisco Catalyst 2960 rusak/keluar. Ket: w','Admin Jaringan','Guru/Administrator','2026-11-23 14:14:22'),(9,'HAPUS BARANG','Menghapus perangkat [RTR-001] MikroTik hEX RB750Gr3 dari inventaris.','Admin Jaringan','Guru/Administrator','2026-11-23 14:14:29'),(10,'HAPUS BARANG','Menghapus perangkat [KBL-001] Kabel UTP Cat6 Roll dari inventaris.','Admin Jaringan','Guru/Administrator','2026-11-23 14:14:32'),(11,'LAPOR RUSAK/KELUAR','Melaporkan 1 unit [KBL-001] Kabel UTP Belden Cat6 rusak/keluar. Ket: lan','siswa','XII TKJ 1','2026-11-23 17:46:01'),(12,'PINJAM ALAT LAB','siswa (XII TKJ 1) meminjam 1 unit [KBL-001] Kabel UTP Belden Cat6. Keperluan: mikrotik','siswa','XII TKJ 1','2026-11-23 17:47:34');
/*!40000 ALTER TABLE `riwayat_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_opname`
--

DROP TABLE IF EXISTS `stock_opname`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_opname` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nomor_opname` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_opname` date NOT NULL,
  `metode` enum('semua','pilihan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','menunggu_verifikasi','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_by` int NOT NULL,
  `verified_by` int DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unik_nomor_opname` (`nomor_opname`),
  KEY `fk_opname_pembuat` (`created_by`),
  KEY `fk_opname_verifikator` (`verified_by`),
  CONSTRAINT `fk_opname_pembuat` FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id`),
  CONSTRAINT `fk_opname_verifikator` FOREIGN KEY (`verified_by`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_opname`
--

LOCK TABLES `stock_opname` WRITE;
/*!40000 ALTER TABLE `stock_opname` DISABLE KEYS */;
INSERT INTO `stock_opname` VALUES (1,'SO-20261118-090648-998','2026-11-18','semua','draft',1,NULL,NULL,'2026-11-18 09:06:48',NULL),(2,'SO-20261121-042125-181','2026-11-21','pilihan','draft',1,NULL,NULL,'2026-11-21 04:21:25',NULL),(3,'SO-20261125-025833-497','2026-11-25','semua','draft',1,NULL,NULL,'2026-11-25 02:58:33',NULL);
/*!40000 ALTER TABLE `stock_opname` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_opname_detail`
--

DROP TABLE IF EXISTS `stock_opname_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_opname_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `stock_opname_id` int NOT NULL,
  `barang_id` int NOT NULL,
  `kode_barang` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stok_sistem` int NOT NULL,
  `stok_fisik` int DEFAULT NULL,
  `selisih` int DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unik_opname_barang` (`stock_opname_id`,`barang_id`),
  KEY `fk_detail_barang` (`barang_id`),
  CONSTRAINT `fk_detail_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`),
  CONSTRAINT `fk_detail_opname` FOREIGN KEY (`stock_opname_id`) REFERENCES `stock_opname` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_opname_detail`
--

LOCK TABLES `stock_opname_detail` WRITE;
/*!40000 ALTER TABLE `stock_opname_detail` DISABLE KEYS */;
INSERT INTO `stock_opname_detail` VALUES (1,1,2,'KBL-001','Kabel UTP Belden Cat6','Box',12,NULL,NULL,NULL),(2,1,5,'SSD-001','SSD V-GEN','unit',12,NULL,NULL,NULL),(3,2,2,'KBL-001','Kabel UTP Belden Cat6','Box',12,NULL,NULL,NULL),(4,2,5,'SSD-001','SSD V-GEN','unit',12,NULL,NULL,NULL),(5,3,2,'KBL-001','Kabel UTP Belden Cat6','Box',12,NULL,NULL,NULL),(6,3,5,'SSD-001','SSD V-GEN','unit',12,NULL,NULL,NULL),(7,3,6,'USB001','USB LAN','unit',17,NULL,NULL,NULL);
/*!40000 ALTER TABLE `stock_opname_detail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi_barang`
--

DROP TABLE IF EXISTS `transaksi_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transaksi_barang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `barang_id` int NOT NULL,
  `jenis` enum('masuk','keluar') COLLATE utf8mb4_general_ci NOT NULL,
  `jumlah` int NOT NULL,
  `tanggal_transaksi` datetime DEFAULT CURRENT_TIMESTAMP,
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_transaksi_barang` (`barang_id`),
  CONSTRAINT `fk_transaksi_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi_barang`
--

LOCK TABLES `transaksi_barang` WRITE;
/*!40000 ALTER TABLE `transaksi_barang` DISABLE KEYS */;
INSERT INTO `transaksi_barang` VALUES (1,2,'masuk',6,'2026-11-17 06:04:31','dari guru'),(2,2,'masuk',1,'2026-11-17 06:09:51','guru');
/*!40000 ALTER TABLE `transaksi_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','siswa','user') NOT NULL DEFAULT 'siswa',
  `nama_lengkap` varchar(100) DEFAULT 'Administrator',
  `kelas` varchar(50) DEFAULT 'NOC Division',
  `status_akun` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin_tkj','admin123','admin','Admin Jaringan','Guru/Administrator','aktif'),(2,'siswa','user123','user','siswa','XII TKJ 1','aktif');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-23 17:50:13
