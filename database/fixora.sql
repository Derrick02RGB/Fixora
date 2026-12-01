-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: fixora
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,5,'Rumah Utama','Rina Kusuma','081377889900','Perumahan Villa Pesona Asri Blok E2 No. 18','Kota Batam','Kepulauan Riau','29464',1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,5,'Kantor / Studio','Rina Kusuma (Studio)','081377889900','Ruko Orchid Park Blok A No. 7, Batam Center','Kota Batam','Kepulauan Riau','29462',0,'2026-11-21 03:53:48','2026-11-21 03:53:48');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `address_id` bigint unsigned DEFAULT NULL,
  `nama_penerima` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kota` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provinsi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_pos` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_booking` date NOT NULL,
  `jam_booking` time NOT NULL,
  `total_harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','waiting_quote_approval','confirmed','assigned','in_progress','completed','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  KEY `booking_user_id_foreign` (`user_id`),
  KEY `booking_address_id_foreign` (`address_id`),
  CONSTRAINT `booking_address_id_foreign` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `booking_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES (1,'FIX-202611-001',5,1,'Rina Kusuma','081377889900','Perumahan Villa Pesona Asri Blok E2 No. 18','Kota Batam','Kepulauan Riau','29464','2026-11-18','09:00:00',225000.00,'completed','Mohon teknisi membawa tangga lipat untuk unit AC di lantai 2.','2026-11-21 03:53:48','2026-11-24 00:48:26'),(2,'FIX-202611-002',5,1,'Rina Kusuma','081377889900','Perumahan Villa Pesona Asri Blok E2 No. 18','Kota Batam','Kepulauan Riau','29464','2026-11-21','14:00:00',100000.00,'in_progress','Halaman belakang ada anjing kecil, nanti diamankan dulu.','2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,'FIX-202611-003',5,2,'Rina Kusuma (Studio)','081377889900','Ruko Orchid Park Blok A No. 7, Batam Center','Kota Batam','Kepulauan Riau','29462','2026-11-23','10:00:00',450000.00,'in_progress','Dinding ruang studio studio ada rembesan air dan cat mengelupas sekitar 2x3 meter.','2026-11-21 03:53:48','2026-11-30 20:47:11'),(4,'FIX-20261121-BEXCI',6,NULL,'Derrick Lee','+62 81292919933','Tropicana Residence BlokA2 No 11','Kota Batam','Kepulauan Riau','29457','2026-11-21','09:00:00',60000.00,'completed',NULL,'2026-11-21 04:34:55','2026-11-24 00:50:01');
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking_status_logs`
--

DROP TABLE IF EXISTS `booking_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_status_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `status_sebelumnya` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_terbaru` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `booking_status_logs_booking_id_foreign` (`booking_id`),
  KEY `booking_status_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `booking_status_logs_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_status_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_status_logs`
--

LOCK TABLES `booking_status_logs` WRITE;
/*!40000 ALTER TABLE `booking_status_logs` DISABLE KEYS */;
INSERT INTO `booking_status_logs` VALUES (1,1,5,NULL,'pending','Booking baru dibuat oleh customer','2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,1,1,'pending','confirmed','Booking dikonfirmasi & pembayaran diverifikasi','2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,1,1,'confirmed','assigned','Teknisi Budi Santoso ditugaskan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(4,1,2,'assigned','in_progress','Teknisi tiba di lokasi dan memulai pengerjaan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(5,1,2,'in_progress','completed','Pekerjaan selesai dilaksanakan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(6,2,5,NULL,'pending','Booking potong rumput diajukan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(7,2,1,'pending','assigned','Dikonfirmasi dengan opsi bayar tunai dan ditugaskan ke Dedi Pratama','2026-11-21 03:53:48','2026-11-21 03:53:48'),(8,2,4,'assigned','in_progress','Teknisi tiba dan memulai pengerjaan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(9,3,5,NULL,'pending','Booking layanan estimasi dibuat','2026-11-21 03:53:48','2026-11-21 03:53:48'),(10,3,1,'pending','waiting_quote_approval','Admin menetapkan estimasi penawaran harga Rp 450.000 menunggu persetujuan pelanggan','2026-11-21 03:53:48','2026-11-21 03:53:48'),(11,4,6,NULL,'pending','Booking berhasil dibuat oleh pelanggan','2026-11-21 04:34:55','2026-11-21 04:34:55'),(12,4,6,'confirmed','confirmed','Pelanggan memilih metode pembayaran: Tunai / Cash on Service','2026-11-21 04:35:40','2026-11-21 04:35:40'),(13,4,1,'confirmed','confirmed','Pembayaran sebesar Rp 60.000 diverifikasi LUNAS','2026-11-24 00:38:49','2026-11-24 00:38:49'),(14,4,1,'confirmed','assigned','Teknisi Budi Santoso ditugaskan untuk pesanan ini.','2026-11-24 00:39:18','2026-11-24 00:39:18'),(15,1,1,'completed','assigned','Teknisi Budi Santoso ditugaskan untuk pesanan ini.','2026-11-24 00:44:29','2026-11-24 00:44:29'),(16,3,1,'pending','waiting_quote_approval','Admin menetapkan estimasi penawaran total Rp 450.000 (Menunggu persetujuan pelanggan)','2026-11-24 00:44:56','2026-11-24 00:44:56'),(17,3,1,'pending','waiting_quote_approval','Admin menetapkan estimasi penawaran total Rp 450.000 (Menunggu persetujuan pelanggan)','2026-11-24 00:44:59','2026-11-24 00:44:59'),(18,3,5,'waiting_quote_approval','confirmed','Pelanggan menyetujui penawaran harga sebesar Rp 450.000','2026-11-24 00:45:14','2026-11-24 00:45:14'),(19,3,5,'confirmed','confirmed','Pelanggan memilih metode pembayaran: Tunai / Cash on Service','2026-11-24 00:45:39','2026-11-24 00:45:39'),(20,3,1,'confirmed','confirmed','Pembayaran sebesar Rp 450.000 diverifikasi LUNAS','2026-11-24 00:45:51','2026-11-24 00:45:51'),(21,3,1,'confirmed','assigned','Teknisi Ahmad Rifai ditugaskan untuk pesanan ini.','2026-11-24 00:46:09','2026-11-24 00:46:09'),(22,1,2,'ditugaskan','completed','Pekerjaan telah selesai dilaksanakan oleh teknisi.','2026-11-24 00:46:44','2026-11-24 00:46:44'),(23,1,2,'selesai','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-24 00:48:02','2026-11-24 00:48:02'),(24,1,2,'sedang_dikerjakan','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-24 00:48:03','2026-11-24 00:48:03'),(25,1,2,'sedang_dikerjakan','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-24 00:48:03','2026-11-24 00:48:03'),(26,1,2,'sedang_dikerjakan','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-24 00:48:08','2026-11-24 00:48:08'),(27,1,2,'sedang_dikerjakan','in_progress','Teknisi menerima tugas pekerjaan.','2026-11-24 00:48:12','2026-11-24 00:48:12'),(28,1,2,'diterima','in_progress','Teknisi sedang dalam perjalanan menuju lokasi pelanggan.','2026-11-24 00:48:17','2026-11-24 00:48:17'),(29,1,2,'menuju_lokasi','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-24 00:48:23','2026-11-24 00:48:23'),(30,1,2,'sedang_dikerjakan','completed','Pekerjaan telah selesai dilaksanakan oleh teknisi.','2026-11-24 00:48:27','2026-11-24 00:48:27'),(31,1,2,'selesai','completed','Pekerjaan telah selesai dilaksanakan oleh teknisi.','2026-11-24 00:49:41','2026-11-24 00:49:41'),(32,4,2,'ditugaskan','completed','Pekerjaan telah selesai dilaksanakan oleh teknisi.','2026-11-24 00:50:01','2026-11-24 00:50:01'),(33,3,3,'ditugaskan','assigned','Teknisi menerima tugas pekerjaan.','2026-11-24 06:40:30','2026-11-24 06:40:30'),(34,3,3,'diterima','assigned','Teknisi menerima tugas pekerjaan.','2026-11-24 06:40:45','2026-11-24 06:40:45'),(35,3,3,'diterima','assigned','Teknisi sedang dalam perjalanan menuju lokasi pelanggan.','2026-11-30 20:47:05','2026-11-30 20:47:05'),(36,3,3,'menuju_lokasi','in_progress','Teknisi telah tiba di lokasi dan mulai mengerjakan layanan.','2026-11-30 20:47:11','2026-11-30 20:47:11'),(37,4,1,'completed','completed','Status diubah secara manual oleh Admin.','2026-11-30 21:06:22','2026-11-30 21:06:22');
/*!40000 ALTER TABLE `booking_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-admin@gmail.com|127.0.0.1','i:1;',1795261056),('laravel-cache-admin@gmail.com|127.0.0.1:timer','i:1795261056;',1795261056);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_booking`
--

DROP TABLE IF EXISTS `detail_booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_booking` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `layanan_id` bigint unsigned NOT NULL,
  `nama_layanan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL DEFAULT '1',
  `tipe_harga` enum('tetap','estimasi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `harga_penawaran` decimal(12,2) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_booking_booking_id_foreign` (`booking_id`),
  KEY `detail_booking_layanan_id_foreign` (`layanan_id`),
  CONSTRAINT `detail_booking_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detail_booking_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanan` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_booking`
--

LOCK TABLES `detail_booking` WRITE;
/*!40000 ALTER TABLE `detail_booking` DISABLE KEYS */;
INSERT INTO `detail_booking` VALUES (1,1,6,'Cuci AC Standar (0.5 PK - 1 PK)',2,'tetap',75000.00,NULL,150000.00,'2 unit kamar tidur','2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,1,15,'Ganti / Perbaikan Keran & Shower Bocor',1,'tetap',75000.00,NULL,75000.00,'Keran dapur menetes terus','2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,2,27,'Pemotongan Rumput Halaman (Mesin Potong)',1,'tetap',100000.00,NULL,100000.00,'Potong rapi sampai pinggir pagar','2026-11-21 03:53:48','2026-11-21 03:53:48'),(4,3,19,'Pengecatan Dinding Interior / Eksterior',1,'estimasi',250000.00,450000.00,450000.00,'Termasuk plamir anti jamur dan 2 lapis cat Nippon Paint','2026-11-21 03:53:48','2026-11-21 03:53:48'),(5,4,11,'Pemasangan Lampu & Stopkontak Baru',1,'tetap',60000.00,NULL,60000.00,NULL,'2026-11-21 04:34:55','2026-11-21 04:34:55');
/*!40000 ALTER TABLE `detail_booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori_layanan`
--

DROP TABLE IF EXISTS `kategori_layanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori_layanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kategori_layanan_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori_layanan`
--

LOCK TABLES `kategori_layanan` WRITE;
/*!40000 ALTER TABLE `kategori_layanan` DISABLE KEYS */;
INSERT INTO `kategori_layanan` VALUES (1,'Cleaning Service','cleaning-service','Layanan kebersihan menyeluruh untuk rumah, apartemen, perabot sofa, kasur, dan lantai.','sparkles',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,'Servis AC','servis-ac','Perawatan rutin, cuci uap, pengisian freon, dan perbaikan AC mati/tidak dingin.','air-vent',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,'Servis Listrik','servis-listrik','Instalasi kelistrikan aman, pasang lampu, stopkontak, dan perbaikan korsleting.','zap',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(4,'Servis Pipa dan Air','servis-pipa-air','Perbaikan keran bocor, pipa mampet, pompa air, dan instalasi pemanas air (water heater).','droplets',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(5,'Perbaikan Rumah','perbaikan-rumah','Tukang terampil untuk cat dinding, plafon gipsum, pasang keramik, dan atap bocor.','home',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(6,'Perakitan dan Pemasangan','perakitan-pemasangan','Perakitan lemari furnitur, bracket dinding TV, rak gantung, rel gorden, dan kunci pintu.','wrench',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(7,'Perawatan Taman','perawatan-taman','Potong rumput rapi, pemangkasan dahan pohon, pemupukan tanaman, dan tata taman.','tree-pine',NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48');
/*!40000 ALTER TABLE `kategori_layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `layanan`
--

DROP TABLE IF EXISTS `layanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `layanan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` bigint unsigned NOT NULL,
  `nama_layanan` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `deskripsi_lengkap` longtext COLLATE utf8mb4_unicode_ci,
  `tipe_harga` enum('fixed','estimasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `estimasi_durasi` int unsigned DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `layanan_slug_unique` (`slug`),
  KEY `layanan_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `layanan_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_layanan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `layanan`
--

LOCK TABLES `layanan` WRITE;
/*!40000 ALTER TABLE `layanan` DISABLE KEYS */;
INSERT INTO `layanan` VALUES (1,1,'General Cleaning (Pembersihan Standar)','general-cleaning','Sapu, pel, pembersihan debu perabotan, dan pembersihan kamar mandi harian.','Sapu, pel, pembersihan debu perabotan, dan pembersihan kamar mandi harian. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',120000.00,120,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,1,'Deep Cleaning Rumah Kosong / Pindahan','deep-cleaning','Pembersihan tuntas pasca renovasi atau menjelang pindahan, kerak kamar mandi & kaca.','Pembersihan tuntas pasca renovasi atau menjelang pindahan, kerak kamar mandi & kaca. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',350000.00,240,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,1,'Cuci Sofa & Kursi Makan','cuci-sofa','Pembersihan sofa kain / velvet dengan metode hydro-vacuum anti tungau dan jamur.','Pembersihan sofa kain / velvet dengan metode hydro-vacuum anti tungau dan jamur. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',75000.00,60,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(4,1,'Cuci Kasur / Springbed (Anti Tungau)','cuci-kasur','Ekstraksi debu mendalam, pembasmian tungau kasur, dan sterilisasi anti bakteri.','Ekstraksi debu mendalam, pembasmian tungau kasur, dan sterilisasi anti bakteri. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',150000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(5,1,'Poles & Kristalisasi Lantai Marmer / Granit','poles-lantai','Mengembalikan kilau alami lantai marmer, granit, atau keramik yang kusam.','Mengembalikan kilau alami lantai marmer, granit, atau keramik yang kusam. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',400000.00,180,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(6,2,'Cuci AC Standar (0.5 PK - 1 PK)','cuci-ac-standar','Pembersihan filter, evaporator indoor, dan kondensor outdoor agar udara sejuk higienis.','Pembersihan filter, evaporator indoor, dan kondensor outdoor agar udara sejuk higienis. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',75000.00,45,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(7,2,'Cuci Besar / Overhaul AC','cuci-besar-ac','Pencopotan unit indoor untuk pembersihan menyeluruh sampai ke talang belakang.','Pencopotan unit indoor untuk pembersihan menyeluruh sampai ke talang belakang. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',180000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(8,2,'Tambah / Isi Ulang Freon (R32 / R410A)','isi-freon-ac','Pengisian ulang freon ramah lingkungan untuk AC yang kurang dingin.','Pengisian ulang freon ramah lingkungan untuk AC yang kurang dingin. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',150000.00,40,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(9,2,'Perbaikan AC Bocor Air / Berisik','perbaikan-ac-bocor','Mengatasi pipa drain mampet, getaran kompresor, dan kebocoran air di dalam ruangan.','Mengatasi pipa drain mampet, getaran kompresor, dan kebocoran air di dalam ruangan. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',120000.00,60,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(10,2,'Bongkar Pasang AC','bongkar-pasang-ac','Jasa relokasi AC rumah lama ke tempat baru termasuk pemasangan pipa dan bracket.','Jasa relokasi AC rumah lama ke tempat baru termasuk pemasangan pipa dan bracket. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',300000.00,120,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(11,3,'Pemasangan Lampu & Stopkontak Baru','pasang-lampu-stopkontak','Instalasi titik lampu plafon, downlight, lampu gantung, atau penambahan colokan.','Instalasi titik lampu plafon, downlight, lampu gantung, atau penambahan colokan. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',60000.00,45,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(12,3,'Perbaikan Korsleting Listrik / MCB Turun','perbaikan-korsleting','Pemeriksaan jalur kabel yang bermasalah dan perbaikan sakelar/kabel terbakar.','Pemeriksaan jalur kabel yang bermasalah dan perbaikan sakelar/kabel terbakar. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',150000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(13,3,'Instalasi Panel MCB & Grounding Pengaman','instalasi-mcb-grounding','Pemasangan boks sekering/MCB pembagi daya dan grounding proteksi petir.','Pemasangan boks sekering/MCB pembagi daya dan grounding proteksi petir. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',250000.00,120,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(14,3,'Pemasangan Kipas Angin Gantung / Exhaust Fan','pasang-kipas-exhaust','Instalasi kipas angin langit-langit (ceiling fan) dan exhaust fan kamar mandi.','Instalasi kipas angin langit-langit (ceiling fan) dan exhaust fan kamar mandi. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',85000.00,60,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(15,4,'Ganti / Perbaikan Keran & Shower Bocor','perbaikan-keran-shower','Mengatasi keran wastafel, kran dapur, shower, atau kloset yang terus menetes.','Mengatasi keran wastafel, kran dapur, shower, atau kloset yang terus menetes. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',65000.00,40,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(16,4,'Pelancaran Pipa Saluran Air Mampet (Wastafel / Toilet)','pipa-saluran-mampet','Menghilangkan sumbatan lemak, kotoran pipa pembuangan tanpa merusak keramik.','Menghilangkan sumbatan lemak, kotoran pipa pembuangan tanpa merusak keramik. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',180000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(17,4,'Pemasangan / Servis Mesin Pompa Air & Otomatis','servis-pompa-air','Pemasangan pompa pendorong (booster) atau pompa sumur, ganti radar otomatis tandon.','Pemasangan pompa pendorong (booster) atau pompa sumur, ganti radar otomatis tandon. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',150000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(18,4,'Instalasi Water Heater Listrik / Gas','instalasi-water-heater','Pemasangan unit water heater baru lengkap dengan pipa air panas & katup pengaman.','Pemasangan unit water heater baru lengkap dengan pipa air panas & katup pengaman. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',200000.00,120,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(19,5,'Pengecatan Dinding Interior / Eksterior','pengecatan-dinding','Jasa cat tembok rapi, plamir retak rambut, dan pelapisan cat anti bocor/jamur.','Jasa cat tembok rapi, plamir retak rambut, dan pelapisan cat anti bocor/jamur. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',250000.00,240,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(20,5,'Perbaikan Plafon Gypsum / PVC Jebol & Lapuk','perbaikan-plafon','Mengganti lembaran gipsum yang rembes air atau patah, kompon dan cat ulang.','Mengganti lembaran gipsum yang rembes air atau patah, kompon dan cat ulang. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',200000.00,180,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(21,5,'Pemasangan & Penggantian Keramik / Granit Lantai','pasang-keramik-lantai','Mengganti keramik pecah / menggelembung (popping) atau pasang keramik baru.','Mengganti keramik pecah / menggelembung (popping) atau pasang keramik baru. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',220000.00,180,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(22,5,'Penambalan Genteng & Atap Bocor (Waterproofing)','atap-genteng-bocor','Melacak titik bocor pada talang jurai, bubungan atap, dan pelapisan waterproofing.','Melacak titik bocor pada talang jurai, bubungan atap, dan pelapisan waterproofing. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',250000.00,150,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(23,6,'Perakitan Lemari & Furnitur Knockdown (IKEA/Informa)','perakitan-furnitur','Merakit lemari pakaian, meja kerja, dipan tempat tidur dari paket kemasan box.','Merakit lemari pakaian, meja kerja, dipan tempat tidur dari paket kemasan box. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',125000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(24,6,'Pemasangan Bracket TV Dinding & Soundbar','pasang-bracket-tv','Bor dinding presisi dengan waterpass untuk TV ukuran 32 hingga 75 inch.','Bor dinding presisi dengan waterpass untuk TV ukuran 32 hingga 75 inch. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',85000.00,45,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(25,6,'Pemasangan Batang Gorden / Roller Blind','pasang-rel-gorden','Instalasi rel gorden jendela, tirai minimalis, krey kayu atau roller blind.','Instalasi rel gorden jendela, tirai minimalis, krey kayu atau roller blind. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',50000.00,30,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(26,6,'Ganti Kunci Pintu Rumah / Handle & Grendel','ganti-kunci-handle-pintu','Pergantian silinder kunci macet, mortise lock, atau pasang smart digital lock.','Pergantian silinder kunci macet, mortise lock, atau pasang smart digital lock. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',70000.00,45,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(27,7,'Pemotongan Rumput Halaman (Mesin Potong)','potong-rumput-halaman','Pembersihan dan babat rumput liar / gajah mini agar halaman depan rapi.','Pembersihan dan babat rumput liar / gajah mini agar halaman depan rapi. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',100000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(28,7,'Pemangkasan Dahan Tanaman & Bentuk Bonsai/Pohon','pangkas-tanaman-dahan','Merapikan semak pagar hidup, pangkas ranting pohon rindang yang membahayakan kabel.','Merapikan semak pagar hidup, pangkas ranting pohon rindang yang membahayakan kabel. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',150000.00,90,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(29,7,'Pemupukan, Penyiangan Gulma & Semprot Hama','pemupukan-semprot-hama','Perawatan nutrisi tanah tanaman hias dan penyemprotan insektisida organik.','Perawatan nutrisi tanah tanaman hias dan penyemprotan insektisida organik. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','fixed',90000.00,60,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(30,7,'Desain / Renovasi Taman Rumah Minimalis','renovasi-taman-minimalis','Penataan ulang batu koral, rumput baru, pot tanaman estetik, dan lampu taman.','Penataan ulang batu koral, rumput baru, pot tanaman estetik, dan lampu taman. Tim Fixora siap datang dengan perlengkapan lengkap dan standar protokol kerja terpercaya demi kenyamanan rumah Anda.','estimasi',500000.00,300,NULL,1,'2026-11-21 03:53:48','2026-11-21 03:53:48');
/*!40000 ALTER TABLE `layanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_17_144322_create_addresses_table',2),(5,'2026_11_17_144523_create_kategori_layanan_table',3),(6,'2026_11_17_144751_create_layanan_table',4),(7,'2026_11_17_144933_create_petugas_table',5),(8,'2026_11_17_145129_create_booking_table',6),(9,'2026_11_17_145334_create_detail_booking_table',7),(10,'2026_11_17_145500_create_penugasan_table',8),(11,'2026_11_17_145700_create_pembayaran_table',8),(12,'2026_11_17_145900_create_ulasan_table',8),(13,'2026_11_17_150100_create_booking_status_logs_table',8),(14,'2026_11_29_000001_add_persentase_komisi_to_petugas_table',9);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `kode_pembayaran` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `metode_pembayaran` enum('transfer_bank','tunai') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bank` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_rekening_pengirim` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pengirim` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_transfer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status_pembayaran` enum('menunggu_pembayaran','menunggu_verifikasi','lunas','ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_pembayaran',
  `diverifikasi_oleh` bigint unsigned DEFAULT NULL,
  `waktu_pembayaran` timestamp NULL DEFAULT NULL,
  `waktu_verifikasi` timestamp NULL DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pembayaran_kode_pembayaran_unique` (`kode_pembayaran`),
  KEY `pembayaran_booking_id_foreign` (`booking_id`),
  KEY `pembayaran_user_id_foreign` (`user_id`),
  KEY `pembayaran_diverifikasi_oleh_foreign` (`diverifikasi_oleh`),
  CONSTRAINT `pembayaran_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pembayaran_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pembayaran_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,5,'PAY-202611-001','transfer_bank','BCA','8210984421','Rina Kusuma',NULL,225000.00,'lunas',1,'2026-11-18 01:30:00','2026-11-18 01:45:00','Pembayaran terverifikasi lunas.','2026-11-21 03:53:48','2026-11-21 03:53:48'),(2,2,5,'PAY-202611-002','tunai',NULL,NULL,NULL,NULL,100000.00,'menunggu_pembayaran',NULL,NULL,NULL,'Bayar tunai kepada teknisi setelah selesai.','2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,4,6,'PAY-20261121-D24P1','tunai',NULL,NULL,NULL,NULL,60000.00,'lunas',1,'2026-11-24 00:50:01','2026-11-24 00:50:01','Pembayaran tunai diterima langsung oleh teknisi Budi Santoso','2026-11-21 04:35:40','2026-11-24 00:50:01'),(4,3,5,'PAY-20261124-EQZVR','tunai',NULL,NULL,NULL,NULL,450000.00,'lunas',1,'2026-11-24 00:45:39','2026-11-24 00:45:51','Pembayaran diverifikasi lunas oleh admin.','2026-11-24 00:45:39','2026-11-24 00:45:51');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penugasan`
--

DROP TABLE IF EXISTS `penugasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penugasan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `petugas_id` bigint unsigned NOT NULL,
  `ditugaskan_oleh` bigint unsigned DEFAULT NULL,
  `tanggal_penugasan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_tugas` enum('ditugaskan','diterima','menuju_lokasi','sedang_dikerjakan','selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ditugaskan',
  `catatan_admin` text COLLATE utf8mb4_unicode_ci,
  `catatan_petugas` text COLLATE utf8mb4_unicode_ci,
  `waktu_mulai` timestamp NULL DEFAULT NULL,
  `waktu_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `penugasan_booking_id_foreign` (`booking_id`),
  KEY `penugasan_petugas_id_foreign` (`petugas_id`),
  KEY `penugasan_ditugaskan_oleh_foreign` (`ditugaskan_oleh`),
  CONSTRAINT `penugasan_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penugasan_ditugaskan_oleh_foreign` FOREIGN KEY (`ditugaskan_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `penugasan_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penugasan`
--

LOCK TABLES `penugasan` WRITE;
/*!40000 ALTER TABLE `penugasan` DISABLE KEYS */;
INSERT INTO `penugasan` VALUES (1,1,1,1,'2026-11-24 07:44:29','selesai','Tugaskan Pak Budi, pelanggan minta jam 9 tepat.','Pekerjaan cuci AC dan perbaikan keran telah tuntas. Tekanan freon stabil.','2026-11-24 00:48:23','2026-11-24 00:49:41','2026-11-21 03:53:48','2026-11-24 00:49:41'),(2,2,3,1,'2026-11-21 13:00:00','sedang_dikerjakan','Pastikan membawa kantong sampah daun.','Sudah mulai potong rumput bagian depan.','2026-11-21 07:05:00',NULL,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(3,4,1,1,'2026-11-24 07:39:18','selesai','Semangat dan kerjakan dengan baik!!',NULL,NULL,'2026-11-24 00:50:01','2026-11-24 00:39:18','2026-11-24 00:50:01'),(4,3,2,1,'2026-11-24 07:46:09','sedang_dikerjakan','SEMANGAT!!!',NULL,'2026-11-30 20:47:11',NULL,'2026-11-24 00:46:09','2026-11-30 20:47:11');
/*!40000 ALTER TABLE `penugasan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `petugas`
--

DROP TABLE IF EXISTS `petugas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `petugas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `keahlian` text COLLATE utf8mb4_unicode_ci,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `status_ketersediaan` enum('tersedia','sibuk','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `persentase_komisi` tinyint unsigned NOT NULL DEFAULT '70',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `petugas_user_id_unique` (`user_id`),
  CONSTRAINT `petugas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `petugas`
--

LOCK TABLES `petugas` WRITE;
/*!40000 ALTER TABLE `petugas` DISABLE KEYS */;
INSERT INTO `petugas` VALUES (1,2,'Spesialis Servis AC (Split, Inverter) dan Instalasi Kelistrikan Rumah.','Jl. Merdeka No. 45, Batam Center','tersedia',70,'2026-11-21 03:53:47','2026-11-30 21:41:31'),(2,3,'Ahli Perpipaan, Pompa Air, Keran Bocor, Pengecatan Dinding & Plafon.','Jl. Sudirman Blok B-12, Batam','tersedia',70,'2026-11-21 03:53:47','2026-11-21 03:53:47'),(3,4,'General & Deep Cleaning Rumah, Cuci Sofa/Kasur, Perawatan Taman & Landscaping.','Komp. Ruko Nagoya Indah Blok C-5, Batam','tersedia',70,'2026-11-21 03:53:47','2026-11-21 03:53:47');
/*!40000 ALTER TABLE `petugas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('1v5NSjBqpBQtkquhX6c27dH8PPj2c9hcW2tWU2Y5',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVVNuVGxhV3NiSEhMQmhHcHYxMEV3OVZBRUtlVXBhc0tmbjZNOEhyOSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=',1796100149),('cybTBrjAur5qETQWMynLqf8aJgNE28cY3mevbYVH',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidVBNWXpKbDlzSTByTklPSFJCNVIzOE1mNXdHZE10MnMwdG9KZVZBayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796125762),('uH0VanAUZ7SjXsguROtIhdnLKcwbhISjIsgtFyLu',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.148.0 Chrome/150.0.7871.250 Electron/43.8.10 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTUhOMTY0ZjdtVzRpY0NQaVo1dzBMTkhNVjBHdDJ1Wmg2N3J3M2x5SiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1796125511);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ulasan`
--

DROP TABLE IF EXISTS `ulasan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ulasan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `petugas_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `komentar` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `balasan_admin` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ulasan_booking_id_unique` (`booking_id`),
  KEY `ulasan_user_id_foreign` (`user_id`),
  KEY `ulasan_petugas_id_foreign` (`petugas_id`),
  CONSTRAINT `ulasan_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ulasan_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `petugas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ulasan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ulasan`
--

LOCK TABLES `ulasan` WRITE;
/*!40000 ALTER TABLE `ulasan` DISABLE KEYS */;
INSERT INTO `ulasan` VALUES (1,1,5,1,5,'Sangat puas! Teknisi Pak Budi datang tepat waktu, kerjanya rapi dan AC sekarang dingin seperti baru. Sangat direkomendasikan!',NULL,'Terima kasih banyak Bu Rina! Senang bisa melayani Anda.','2026-11-21 03:53:48','2026-11-21 03:53:48');
/*!40000 ALTER TABLE `ulasan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `profile_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Fixora','admin@fixora.com',NULL,'081234567890','admin',NULL,'$2y$12$UgVtnQoRtvackyiX243RMuyvC1K3FXpmQbYarASkXwMpEBK0Fyc4i','QMfWzOfK2spi2cMQMTEk8rqpqJaaYw4nFU8Sdf9Rfrj0NZSqsUxUXB6uOY9C','2026-11-21 03:53:47','2026-11-21 03:53:47'),(2,'Budi Santoso','teknisi1@fixora.com',NULL,'081298765431','teknisi',NULL,'$2y$12$OoBz5sYyILiD83gUdEAKD.qymvnH4GH20qHyemFRG/XiERW4uTqIO','rC36srISFHeZhjktrD9zCEoa8bz9aL2WJJWSe3Ns963lj0iPhtuxY0V0l3zt','2026-11-21 03:53:47','2026-11-21 03:53:47'),(3,'Ahmad Rifai','teknisi2@fixora.com',NULL,'081298765432','teknisi',NULL,'$2y$12$MPSdrCTcB5J12bhPQv5WAeSwopBLig9/R9oxQ.5tRozKW7DV1S3F.',NULL,'2026-11-21 03:53:47','2026-11-21 03:53:47'),(4,'Dedi Pratama','teknisi3@fixora.com',NULL,'081298765433','teknisi',NULL,'$2y$12$5qMQdmaIsaFtbIZ1/XdWGOwvD7xwVqGVBJpmq0dBcQS2MLx4s7q9y',NULL,'2026-11-21 03:53:47','2026-11-21 03:53:47'),(5,'Rina Kusuma','customer@fixora.com',NULL,'081377889900','customer',NULL,'$2y$12$UmGPxcp9VRmHKwKoZc7sYO/pcFaG.1sgxmBq6jmprCySTNvuiMwK2',NULL,'2026-11-21 03:53:48','2026-11-21 03:53:48'),(6,'Derrick Lee','hansuklee2007@gmail.com',NULL,'+62 81292919933','customer',NULL,'$2y$12$9wRFOnC/rkbLe7NQ8cuizO7ZiyL6lq4Wera8cMVoAN3Z3rG7bzh6y',NULL,'2026-11-21 04:34:11','2026-11-21 04:34:11');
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

-- Dump completed on 2026-12-01 18:57:46
