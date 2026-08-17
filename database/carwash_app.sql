-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: carwash_app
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
-- Table structure for table `booking_transactions`
--

DROP TABLE IF EXISTS `booking_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `trx_id` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `proof` varchar(255) DEFAULT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  `discount_amount` bigint(20) unsigned NOT NULL DEFAULT 0,
  `total_amount` bigint(20) unsigned NOT NULL,
  `car_store_id` bigint(20) unsigned NOT NULL,
  `car_service_id` bigint(20) unsigned NOT NULL,
  `started_at` date NOT NULL,
  `time_at` time NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_transactions_trx_id_unique` (`trx_id`),
  KEY `booking_transactions_car_store_id_foreign` (`car_store_id`),
  KEY `booking_transactions_car_service_id_foreign` (`car_service_id`),
  CONSTRAINT `booking_transactions_car_service_id_foreign` FOREIGN KEY (`car_service_id`) REFERENCES `car_services` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_transactions_car_store_id_foreign` FOREIGN KEY (`car_store_id`) REFERENCES `car_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_transactions`
--

LOCK TABLES `booking_transactions` WRITE;
/*!40000 ALTER TABLE `booking_transactions` DISABLE KEYS */;
INSERT INTO `booking_transactions` VALUES (1,'Arief Kamardy','CWA19829','081234567890',1,'car_stores/th-details-1.png',NULL,0,194250,1,1,'2026-08-17','14:00:00',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(2,'Budi Hartono','CWA55432','089876543210',0,'car_stores/th-details-2.png',NULL,0,194250,1,1,'2026-08-18','10:00:00',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(3,'jennisaris','CWA96763','081286500924',1,NULL,NULL,0,194250,1,1,'2026-08-17','10:00:00',NULL,'2026-08-17 08:58:18','2026-08-17 09:03:23');
/*!40000 ALTER TABLE `booking_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('carwashapp-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6','i:1;',1786982634),('carwashapp-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer','i:1786982634;',1786982634);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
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
-- Table structure for table `car_services`
--

DROP TABLE IF EXISTS `car_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` bigint(20) unsigned NOT NULL,
  `about` text NOT NULL,
  `photo` varchar(255) NOT NULL,
  `duration_in_hour` int(10) unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_services_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_services`
--

LOCK TABLES `car_services` WRITE;
/*!40000 ALTER TABLE `car_services` DISABLE KEYS */;
INSERT INTO `car_services` VALUES (1,'Gold Wash','gold-wash',150000,'Menggunakan metode golden touch maka pencucian mobil akan lebih cepat, bersih, dan tidak mudah kotor kembali.','car_services/gold-wash.svg',2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(2,'Fix Paints','fix-paints',550000,'Perbaikan cat baret halus dan swirl mark mengembalikan kilau asli cat mobil Anda secara menyeluruh.','car_services/fix-paints.svg',4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(3,'Interiors','interiors',350000,'Pembersihan interior menyeluruh mulai dari jok, plafon, karpet, dasbor hingga disinfektan AC anti kuman.','car_services/interiors.svg',3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(4,'Exteriors','exteriors',250000,'Perawatan bodi luar, velg, ban, dan kaca agar bebas jamur air dan debu jalanan yang membandel.','car_services/exteriors.svg',2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(5,'3D Coating','3d-coating',1500000,'Lapisan perlindungan nano ceramic coating tingkat tinggi untuk efek hydrophobic dan proteksi cat tahan lama.','car_services/3d-coating.svg',6,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(6,'Kaca Film','kaca-film',850000,'Pemasangan kaca film tolak panas kualitas premium untuk kenyamanan dan privasi berkendara.','car_services/kaca-film.svg',3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20');
/*!40000 ALTER TABLE `car_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `car_stores`
--

DROP TABLE IF EXISTS `car_stores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `car_stores` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) NOT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT 1,
  `is_full` tinyint(1) NOT NULL DEFAULT 0,
  `address` text NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `cs_name` varchar(255) NOT NULL,
  `city_id` bigint(20) unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_stores_slug_unique` (`slug`),
  KEY `car_stores_city_id_foreign` (`city_id`),
  CONSTRAINT `car_stores_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_stores`
--

LOCK TABLES `car_stores` WRITE;
/*!40000 ALTER TABLE `car_stores` DISABLE KEYS */;
INSERT INTO `car_stores` VALUES (1,'Shayna Xtra Wash','shayna-xtra-wash','car_stores/th-details-1.png',1,0,'Nayapati Circle Club No. 10, Jakarta Pusat','081298394829','Jason Mirna',1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(2,'Night Fast Wash','night-fast-wash','car_stores/th-details-2.png',0,0,'Jalan Tendean Pusat No. 129, Jakarta Selatan','081387654321','Rian Pratama',1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(3,'Apex Auto Detailing','apex-auto-detailing','car_stores/th-details-3.png',1,1,'Kuningan City Boulevard No. 45, Jakarta Selatan','081198765432','Budi Santoso',1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(4,'Gleam Spa Bekasi','gleam-spa-bekasi','car_stores/th-details-1.png',1,0,'Jl. Ahmad Yani No. 88, Bekasi Barat','085612345678','Siti Rahma',2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(5,'Tangerang Car Spa','tangerang-car-spa','car_stores/th-details-2.png',1,0,'Gading Serpong Boulevard Blok AA No. 12, Tangerang','087799887766','Andre Wijaya',3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(6,'Bogor Rain CarWash','bogor-rain-carwash','car_stores/th-details-3.png',1,0,'Jl. Pajajaran No. 34, Bogor Tengah','081822334455','Dewi Lestari',4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20');
/*!40000 ALTER TABLE `car_stores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,'Jakarta','jakarta',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(2,'Bekasi','bekasi',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(3,'Tangerang','tangerang',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(4,'Bogor','bogor',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(5,'Bandung','bandung',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(6,'Surabaya','surabaya',NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `discount_type` varchar(255) NOT NULL DEFAULT 'fixed',
  `discount_value` bigint(20) unsigned NOT NULL,
  `min_transaction` bigint(20) unsigned NOT NULL DEFAULT 0,
  `max_discount` bigint(20) unsigned DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'KILAUHEMAT50','Diskon Kilau Hebat','percentage',50,100000,100000,1,'Dapatkan potongan langsung 50% untuk layanan Gold Wash & Exteriors di seluruh cabang.',NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(2,'WEEKENDWASH','Spesial Akhir Pekan','fixed',30000,150000,NULL,1,'Potongan harga spesial untuk pemesanan cuci mobil di hari Sabtu dan Minggu.',NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(3,'COATINGPRO','Premium 3D Coating','fixed',200000,1000000,NULL,1,'Voucher potongan spesial untuk perlindungan nano ceramic coating mobil Anda.',NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(4,'NEWUSERCARE','Voucher Pengguna Baru','fixed',25000,50000,NULL,1,'Nikmati pengalaman pertama cuci mobil berkualitas dengan potongan instan.',NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_08_17_103255_create_car_services_table',2),(5,'2026_08_17_103255_create_cities_table',2),(6,'2026_08_17_103256_create_car_stores_table',2),(7,'2026_08_17_103257_create_store_photos_table',2),(8,'2026_08_17_103258_create_store_services_table',2),(9,'2026_08_17_103259_create_booking_transactions_table',2),(10,'2026_08_17_110000_create_coupons_table',3),(11,'2026_08_17_110001_add_coupon_to_booking_transactions_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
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
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('0keHK9kIsRkCpuqccowjeLx9TJfiFFY1Uu4e1rbc',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:153.0) Gecko/20100101 Firefox/153.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibFlLbGt4dG1USUg2M2o2TzZMbkRsSk9BQko1RDhoOXlIYTloMWcwSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToiZnJvbnQuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1786980111),('Xf1lqB4UjjlHbtEeBvatI2nIHeWBwWEKNLBXc1kZ',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:153.0) Gecko/20100101 Firefox/153.0','YTo4OntzOjM6InVybCI7YTowOnt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ib29raW5nL3NoYXluYS14dHJhLXdhc2g/c2VydmljZV9pZD0xIjtzOjU6InJvdXRlIjtzOjEzOiJmcm9udC5ib29raW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo2OiJfdG9rZW4iO3M6NDA6Ijhhb29RTE5WTk9ZMW5scjJGSWZYSlJiZnB5RWVUbEo3eDE0NmpFd0QiO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImRhNjAzMzAyNDc1YjFhNjIzMDNjZTNhYzMxNzU1MDIyZmJlZWI1YzY4ZjA5ZTAxN2ZlYTlkYjk1MjcxODFjZWUiO3M6NjoidGFibGVzIjthOjE6e3M6NDA6IjcwMmM1NzIxYWU4ZmE2ODgxZTdiMTBlODg0NjU1MDc5X2NvbHVtbnMiO2E6MTE6e2k6MDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo2OiJ0cnhfaWQiO3M6NToibGFiZWwiO3M6ODoiVHJ4IENvZGUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjQ6Im5hbWUiO3M6NToibGFiZWwiO3M6ODoiQ3VzdG9tZXIiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToyO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJwaG9uZV9udW1iZXIiO3M6NToibGFiZWwiO3M6NToiUGhvbmUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTozO2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEzOiJjYXJTdG9yZS5uYW1lIjtzOjU6ImxhYmVsIjtzOjU6IlN0b3JlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxNToiY2FyU2VydmljZS5uYW1lIjtzOjU6ImxhYmVsIjtzOjc6IlNlcnZpY2UiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo1O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjEyOiJ0b3RhbF9hbW91bnQiO3M6NToibGFiZWwiO3M6NjoiQW1vdW50IjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6NjthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJpc19wYWlkIjtzOjU6ImxhYmVsIjtzOjQ6IlBhaWQiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aTo3O2E6Nzp7czo0OiJ0eXBlIjtzOjY6ImNvbHVtbiI7czo0OiJuYW1lIjtzOjU6InByb29mIjtzOjU6ImxhYmVsIjtzOjU6IlByb29mIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6ODthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoic3RhcnRlZF9hdCI7czo1OiJsYWJlbCI7czo0OiJEYXRlIjtzOjg6ImlzSGlkZGVuIjtiOjA7czo5OiJpc1RvZ2dsZWQiO2I6MTtzOjEyOiJpc1RvZ2dsZWFibGUiO2I6MDtzOjI0OiJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiO047fWk6OTthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czo3OiJ0aW1lX2F0IjtzOjU6ImxhYmVsIjtzOjQ6IlRpbWUiO3M6ODoiaXNIaWRkZW4iO2I6MDtzOjk6ImlzVG9nZ2xlZCI7YjoxO3M6MTI6ImlzVG9nZ2xlYWJsZSI7YjowO3M6MjQ6ImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI7Tjt9aToxMDthOjc6e3M6NDoidHlwZSI7czo2OiJjb2x1bW4iO3M6NDoibmFtZSI7czoxMDoiY3JlYXRlZF9hdCI7czo1OiJsYWJlbCI7czoxMDoiQ3JlYXRlZCBhdCI7czo4OiJpc0hpZGRlbiI7YjowO3M6OToiaXNUb2dnbGVkIjtiOjA7czoxMjoiaXNUb2dnbGVhYmxlIjtiOjE7czoyNDoiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjtiOjE7fX19czo4OiJmaWxhbWVudCI7YTowOnt9fQ==',1786982662);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_photos`
--

DROP TABLE IF EXISTS `store_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_photos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `photo` varchar(255) NOT NULL,
  `car_store_id` bigint(20) unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_photos_car_store_id_foreign` (`car_store_id`),
  CONSTRAINT `store_photos_car_store_id_foreign` FOREIGN KEY (`car_store_id`) REFERENCES `car_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_photos`
--

LOCK TABLES `store_photos` WRITE;
/*!40000 ALTER TABLE `store_photos` DISABLE KEYS */;
INSERT INTO `store_photos` VALUES (1,'car_stores/gallery/th-details-1.png',1,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(2,'car_stores/gallery/th-details-2.png',1,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(3,'car_stores/gallery/th-details-3.png',1,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(4,'car_stores/gallery/th-details-2.png',2,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(5,'car_stores/gallery/th-details-3.png',2,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(6,'car_stores/gallery/th-details-3.png',3,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(7,'car_stores/gallery/th-details-1.png',3,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(8,'car_stores/gallery/th-details-1.png',4,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(9,'car_stores/gallery/th-details-2.png',4,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(10,'car_stores/gallery/th-details-2.png',5,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(11,'car_stores/gallery/th-details-3.png',5,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(12,'car_stores/gallery/th-details-3.png',6,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(13,'car_stores/gallery/th-details-1.png',6,'2026-08-17 08:39:22','2026-08-17 08:23:20','2026-08-17 08:39:22'),(14,'car_stores/gallery/th-details-1.png',1,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(15,'car_stores/gallery/th-details-2.png',1,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(16,'car_stores/gallery/th-details-3.png',1,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(17,'car_stores/gallery/th-details-2.png',2,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(18,'car_stores/gallery/th-details-3.png',2,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(19,'car_stores/gallery/th-details-3.png',3,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(20,'car_stores/gallery/th-details-1.png',3,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(21,'car_stores/gallery/th-details-1.png',4,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(22,'car_stores/gallery/th-details-2.png',4,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(23,'car_stores/gallery/th-details-2.png',5,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(24,'car_stores/gallery/th-details-3.png',5,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(25,'car_stores/gallery/th-details-3.png',6,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22'),(26,'car_stores/gallery/th-details-1.png',6,NULL,'2026-08-17 08:39:22','2026-08-17 08:39:22');
/*!40000 ALTER TABLE `store_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `store_services`
--

DROP TABLE IF EXISTS `store_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `store_services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `car_service_id` bigint(20) unsigned NOT NULL,
  `car_store_id` bigint(20) unsigned NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `store_services_car_service_id_foreign` (`car_service_id`),
  KEY `store_services_car_store_id_foreign` (`car_store_id`),
  CONSTRAINT `store_services_car_service_id_foreign` FOREIGN KEY (`car_service_id`) REFERENCES `car_services` (`id`) ON DELETE CASCADE,
  CONSTRAINT `store_services_car_store_id_foreign` FOREIGN KEY (`car_store_id`) REFERENCES `car_stores` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `store_services`
--

LOCK TABLES `store_services` WRITE;
/*!40000 ALTER TABLE `store_services` DISABLE KEYS */;
INSERT INTO `store_services` VALUES (1,1,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(2,2,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(3,3,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(4,4,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(5,5,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(6,6,1,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(7,1,2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(8,2,2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(9,3,2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(10,4,2,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(11,1,3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(12,5,3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(13,3,3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(14,6,3,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(15,1,4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(16,2,4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(17,3,4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(18,4,4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(19,6,4,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(20,1,5,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(21,5,5,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(22,3,5,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(23,4,5,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(24,1,6,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(25,3,6,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20'),(26,4,6,NULL,'2026-08-17 08:23:20','2026-08-17 08:23:20');
/*!40000 ALTER TABLE `store_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin CarWash','admin@carwash.com',NULL,'$2y$12$SppRCVqeJVcU44qa8z6Bz.dvzbKn1W2BRHxr6qXai4w9O4mCDBVb.',NULL,'2026-08-17 03:48:05','2026-08-17 08:39:22');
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

-- Dump completed on 2026-08-17 23:06:22
