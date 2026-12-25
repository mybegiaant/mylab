-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: mylab
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `jadwal`
--

DROP TABLE IF EXISTS `jadwal`;
CREATE TABLE `jadwal` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint(20) unsigned NOT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `lab_id` bigint(20) unsigned NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `mata_kuliah` varchar(150) NOT NULL,
  `dosen` varchar(150) DEFAULT NULL,
  `jenis` varchar(30) NOT NULL DEFAULT 'Kuliah',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jadwal_kelas_id_foreign` (`kelas_id`),
  KEY `jadwal_lab_id_foreign` (`lab_id`),
  CONSTRAINT `jadwal_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `jadwal_lab_id_foreign` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

LOCK TABLES `jadwal` WRITE;
/*!40000 ALTER TABLE `jadwal` DISABLE KEYS */;
INSERT INTO `jadwal` VALUES ('1','1','2024','1','Senin','07:30:00','09:00:00','Basis Data','Dosen Satu','Praktikum',NULL,NULL),
('2','2','2024','3','Rabu','07:30:00','09:00:00','Pemrograman Web','Dosen Dua','Kuliah',NULL,NULL);
/*!40000 ALTER TABLE `jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
CREATE TABLE `kelas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `prodi` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_nama_prodi_unique` (`nama`,`prodi`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES ('1','Kelas A','Sistem Informasi',NULL,NULL),
('2','Kelas B','Sistem Informasi',NULL,NULL),
('3','Kelas A','Teknik Informatika',NULL,NULL);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `labs`
--

DROP TABLE IF EXISTS `labs`;
CREATE TABLE `labs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_lab` varchar(100) NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `kapasitas` int(10) unsigned DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `labs`
--

LOCK TABLES `labs` WRITE;
/*!40000 ALTER TABLE `labs` DISABLE KEYS */;
INSERT INTO `labs` VALUES ('1','Lab 1 Basis Data','Gedung A Lt. 1','30','aktif',NULL,NULL),
('2','Lab 2 Pemrograman Dasar','Gedung A Lt. 1','35','aktif',NULL,NULL),
('3','Lab 3 Pemrograman Lanjutan','Gedung A Lt. 2','30','aktif',NULL,NULL),
('4','Lab 4 Jaringan Komputer','Gedung B Lt. 1','25','aktif',NULL,NULL),
('5','Lab 5 Multimedia','Gedung B Lt. 2','25','tidak_dapat_dipinjam',NULL,NULL);
/*!40000 ALTER TABLE `labs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES ('1','0001_01_01_000000_create_users_table','1'),
('2','0001_01_01_000001_create_cache_table','1'),
('3','0001_01_01_000002_create_jobs_table','1'),
('4','2026_12_21_051431_create_kelas_table','1'),
('5','2026_12_21_052025_create_labs_table','1'),
('6','2026_12_21_052053_add_role_and_kelas_id_to_users_table','1'),
('7','2026_12_21_052113_create_jadwal_table','1'),
('8','2026_12_21_052136_create_transaksi_table','1'),
('9','2026_12_23_002856_add_pemroses_to_transaksi_table','1'),
('10','2026_12_23_042346_add_durasi_to_transaksi_table','1'),
('11','2026_12_25_000000_terapkan_prd_baru','1');
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `pindah_jadwal`
--

DROP TABLE IF EXISTS `pindah_jadwal`;
CREATE TABLE `pindah_jadwal` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `jadwal_asal_id` bigint(20) unsigned NOT NULL,
  `lab_tujuan_id` bigint(20) unsigned NOT NULL,
  `hari_tujuan` varchar(20) NOT NULL,
  `jam_mulai_tujuan` time NOT NULL,
  `jam_selesai_tujuan` time NOT NULL,
  `alasan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Menunggu',
  `alasan_penolakan` text DEFAULT NULL,
  `diproses_oleh` bigint(20) unsigned DEFAULT NULL,
  `diproses_pada` timestamp NULL DEFAULT NULL,
  `selesai_oleh` bigint(20) unsigned DEFAULT NULL,
  `selesai_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pindah_jadwal_user_id_foreign` (`user_id`),
  KEY `pindah_jadwal_jadwal_asal_id_foreign` (`jadwal_asal_id`),
  KEY `pindah_jadwal_lab_tujuan_id_foreign` (`lab_tujuan_id`),
  KEY `pindah_jadwal_diproses_oleh_foreign` (`diproses_oleh`),
  KEY `pindah_jadwal_selesai_oleh_foreign` (`selesai_oleh`),
  CONSTRAINT `pindah_jadwal_diproses_oleh_foreign` FOREIGN KEY (`diproses_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pindah_jadwal_jadwal_asal_id_foreign` FOREIGN KEY (`jadwal_asal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pindah_jadwal_lab_tujuan_id_foreign` FOREIGN KEY (`lab_tujuan_id`) REFERENCES `labs` (`id`),
  CONSTRAINT `pindah_jadwal_selesai_oleh_foreign` FOREIGN KEY (`selesai_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pindah_jadwal_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pindah_jadwal`
--

LOCK TABLES `pindah_jadwal` WRITE;
/*!40000 ALTER TABLE `pindah_jadwal` DISABLE KEYS */;
INSERT INTO `pindah_jadwal` VALUES ('1','3','1','2','Selasa','07:30:00','09:00:00','Kelas A diperpanjang untuk praktikum gabungan.','Menunggu',NULL,NULL,NULL,NULL,NULL,'2026-12-24 21:18:48','2026-12-24 21:18:48');
/*!40000 ALTER TABLE `pindah_jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
CREATE TABLE `transaksi` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `lab_id` bigint(20) unsigned NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `durasi_menit` smallint(5) unsigned NOT NULL DEFAULT 60,
  `keperluan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Menunggu',
  `alasan_penolakan` text DEFAULT NULL,
  `diproses_oleh` bigint(20) unsigned DEFAULT NULL,
  `diproses_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transaksi_user_id_foreign` (`user_id`),
  KEY `transaksi_lab_id_foreign` (`lab_id`),
  KEY `transaksi_diproses_oleh_foreign` (`diproses_oleh`),
  CONSTRAINT `transaksi_diproses_oleh_foreign` FOREIGN KEY (`diproses_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `transaksi_lab_id_foreign` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`),
  CONSTRAINT `transaksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

LOCK TABLES `transaksi` WRITE;
/*!40000 ALTER TABLE `transaksi` DISABLE KEYS */;
INSERT INTO `transaksi` VALUES ('1','3','1','2026-11-15','09:00:00','120','Praktikum basis data','Selesai',NULL,'2','2026-11-14 21:18:48','2026-11-13 21:18:48','2026-11-13 21:18:48'),
('2','4','2','2026-11-22','13:00:00','120','Latihan pemrograman dasar','Selesai',NULL,'1','2026-11-21 21:18:48','2026-11-20 21:18:48','2026-11-20 21:18:48'),
('3','3','3','2026-11-30','10:00:00','120','Pengerjaan proyek akhir','Disetujui',NULL,'2','2026-11-29 21:18:48','2026-11-28 21:18:48','2026-11-28 21:18:48'),
('4','3','1','2026-12-07','13:00:00','120','Remedial praktikum','Ditolak','Lab digunakan untuk kegiatan lain.','1','2026-12-06 21:18:48','2026-12-05 21:18:48','2026-12-05 21:18:48'),
('5','4','4','2026-12-13','14:00:00','120','Simulasi jaringan','Disetujui',NULL,'2','2026-12-12 21:18:48','2026-12-11 21:18:48','2026-12-11 21:18:48'),
('6','3','2','2026-12-27','10:00:00','120','Latihan ujian','Menunggu',NULL,NULL,NULL,'2026-12-25 21:18:48','2026-12-25 21:18:48'),
('7','3','3','2026-12-30','15:00:00','120','Praktikum tambahan','Menunggu',NULL,NULL,NULL,'2026-12-28 21:18:48','2026-12-28 21:18:48');
/*!40000 ALTER TABLE `transaksi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'mahasiswa',
  `kelas_id` bigint(20) unsigned DEFAULT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_kelas_id_foreign` (`kelas_id`),
  CONSTRAINT `users_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES ('1','Kepala Lab','kepala@mylab.test',NULL,'$2y$12$/sinmJRqLoWqgAcFz.6t8eYCEYTURQmY7Pfyiz6Hm.xFXGKI.VyAW','kepala_lab',NULL,NULL,'1',NULL,NULL,NULL),
('2','Asisten Lab','asisten@mylab.test',NULL,'$2y$12$R6rDsLMjucigdw2Gzvl9luEzntGO4nYue3gg75B5Z7MDV.iVk05hy','asisten_lab',NULL,NULL,'1',NULL,NULL,NULL),
('3','Mahasiswa Satu','user@mylab.test',NULL,'$2y$12$j6zYfC/sjQuTBvlUT5vDQusrcaI51iBiqApI2SHRDIROXnsIJRsr2','mahasiswa','1','2024','1',NULL,NULL,NULL),
('4','Dosen Satu','dosen@mylab.test',NULL,'$2y$12$xxbsUScqdjxTvu2iYHVbpezvCkA.35bBv76KRKdRW5x4YfZC2PO3W','dosen',NULL,NULL,'1',NULL,NULL,NULL);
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
