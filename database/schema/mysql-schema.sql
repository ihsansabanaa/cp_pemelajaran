/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `bidang_keahlian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bidang_keahlian` (
  `id_bidang` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_bidang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_bidang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cp_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cp_detail` (
  `id_cp` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_mapel` bigint unsigned NOT NULL,
  `rasional` text COLLATE utf8mb4_unicode_ci,
  `tujuan` text COLLATE utf8mb4_unicode_ci,
  `karakteristik` text COLLATE utf8mb4_unicode_ci,
  `capaian_pembelajaran` text COLLATE utf8mb4_unicode_ci,
  `uraian_cp` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_cp`),
  KEY `cp_detail_id_mapel_foreign` (`id_mapel`),
  CONSTRAINT `cp_detail_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `fase`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fase` (
  `id_fase` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_fase` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_fase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `konsentrasi_keahlian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `konsentrasi_keahlian` (
  `id_konsentrasi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_bidang` bigint unsigned DEFAULT NULL,
  `id_program` bigint unsigned NOT NULL,
  `nama_konsentrasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_konsentrasi`),
  KEY `kompetensi_keahlian_id_program_foreign` (`id_program`),
  KEY `kompetensi_keahlian_id_bidang_foreign` (`id_bidang`),
  CONSTRAINT `kompetensi_keahlian_id_bidang_foreign` FOREIGN KEY (`id_bidang`) REFERENCES `bidang_keahlian` (`id_bidang`) ON DELETE CASCADE,
  CONSTRAINT `kompetensi_keahlian_id_program_foreign` FOREIGN KEY (`id_program`) REFERENCES `program_keahlian` (`id_program`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mata_pelajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mata_pelajaran` (
  `id_mapel` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_konsentrasi` bigint unsigned DEFAULT NULL,
  `id_fase` bigint unsigned DEFAULT NULL,
  `nama_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_mapel` enum('umum','kejuruan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_mapel`),
  KEY `mata_pelajaran_id_kompetensi_foreign` (`id_konsentrasi`),
  KEY `mata_pelajaran_id_fase_foreign` (`id_fase`),
  CONSTRAINT `mata_pelajaran_id_fase_foreign` FOREIGN KEY (`id_fase`) REFERENCES `fase` (`id_fase`) ON DELETE CASCADE,
  CONSTRAINT `mata_pelajaran_id_kompetensi_foreign` FOREIGN KEY (`id_konsentrasi`) REFERENCES `konsentrasi_keahlian` (`id_konsentrasi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `modul_pembelajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modul_pembelajaran` (
  `id_modul` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_cp` bigint unsigned NOT NULL,
  `uraian_materi` text COLLATE utf8mb4_unicode_ci,
  `metode_pembelajaran` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_modul`),
  KEY `modul_pembelajaran_id_cp_foreign` (`id_cp`),
  CONSTRAINT `modul_pembelajaran_id_cp_foreign` FOREIGN KEY (`id_cp`) REFERENCES `cp_detail` (`id_cp`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `program_keahlian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `program_keahlian` (
  `id_program` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_bidang` bigint unsigned DEFAULT NULL,
  `nama_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_program`),
  KEY `program_keahlian_id_bidang_foreign` (`id_bidang`),
  CONSTRAINT `program_keahlian_id_bidang_foreign` FOREIGN KEY (`id_bidang`) REFERENCES `bidang_keahlian` (`id_bidang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `rpp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rpp` (
  `id_rpp` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_user` bigint unsigned NOT NULL,
  `id_bidang` bigint unsigned DEFAULT NULL,
  `id_program` bigint unsigned DEFAULT NULL,
  `id_konsentrasi` bigint unsigned DEFAULT NULL,
  `id_fase` bigint unsigned DEFAULT NULL,
  `id_mapel` bigint unsigned DEFAULT NULL,
  `dimensi_profil` json NOT NULL,
  `jumlah_pertemuan` int NOT NULL DEFAULT '1',
  `jam_pelajaran` int NOT NULL DEFAULT '2',
  `tujuan_pembelajaran` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `praktik_pedagogis` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `strategi_pembelajaran` json DEFAULT NULL,
  `kemitraan_pembelajaran` text COLLATE utf8mb4_unicode_ci,
  `metode_pembelajaran` json DEFAULT NULL,
  `lingkungan_pembelajaran` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `pemanfaatan_digital` text COLLATE utf8mb4_unicode_ci,
  `langkah_pembelajaran` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_rpp`),
  KEY `rpp_id_user_foreign` (`id_user`),
  KEY `rpp_id_mapel_foreign` (`id_mapel`),
  CONSTRAINT `rpp_id_mapel_foreign` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE SET NULL,
  CONSTRAINT `rpp_id_user_foreign` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2025_11_27_071731_add_google_id_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'0001_01_01_000000_create_users_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'0001_01_01_000001_create_cache_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'0001_01_01_000002_create_jobs_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2025_10_14_044943_create_program_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2025_10_14_045007_create_fase_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2025_10_14_045016_create_kompetensi_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2025_10_14_045039_create_mata_pelajaran_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2025_10_14_045110_create_cp_detail_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2025_10_14_045155_create_modul_pembelajaran_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2025_10_14_054539_create_bidang_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2025_10_14_054557_add_id_bidang_to_program_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2025_10_14_054603_add_id_bidang_to_kompetensi_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2025_10_14_060522_modify_mata_pelajaran_table_nullable',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2025_10_14_061041_add_jenis_mapel_to_mata_pelajaran_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2025_12_04_044533_add_google_id_to_users_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2025_12_08_035001_rename_kompetensi_keahlian_to_konsentrasi_keahlian_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (32,'2025_12_08_072635_create_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (33,'2025_12_08_075350_add_cp_reference_to_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (34,'2025_12_08_081444_add_langkah_pembelajaran_to_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (35,'2025_12_09_013247_add_id_mapel_to_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (36,'2025_12_17_032912_add_missing_fields_to_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (37,'2025_12_18_031049_add_asesmen_columns_to_rpp_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (38,'2026_01_22_000001_add_role_to_users_table',2);
