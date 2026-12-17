-- =====================================================================
-- SiBersih — dump SQL DATA DEMO (fiktif, tanpa data pribadi asli)
-- Isi   : 5 layanan, 7 akun (admin, petugas, 5 warga fiktif),
--         9 permohonan di berbagai tahap, 4 pengaduan anonim,
--         47 catatan audit dengan rantai hash utuh.
-- Dibuat dari: php artisan migrate:fresh && php artisan db:seed --class=ContohDataSeeder
-- Server: MariaDB 10.4 / MySQL 5.7+ (utf8mb4)
--
-- PENTING — APP_KEY DEMO
-- Kolom NIK, uraian permohonan, dan uraian pengaduan dienkripsi.
-- Agar terbaca, pakai APP_KEY berikut di .env (KHUSUS DEMO, jangan
-- dipakai di server produksi):
--   APP_KEY=base64:PEWfCLIL5cxSf1UBYRSP+xE1VdVhZn3APbPbdBD03jI=
--
-- Akun demo:
--   admin@sibersih.test / petugas@sibersih.test  -> GantiSegera#2026
--   warga *@contoh.test                          -> ContohWarga#2026
--
-- Impor:
--   mysql -u root -p -e "CREATE DATABASE sibersih CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
--   mysql -u root -p sibersih < database/sibersih_demo.sql
-- (Tabel migrations ikut terisi, jadi tidak perlu php artisan migrate.)
-- =====================================================================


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
DROP TABLE IF EXISTS `berkas_tambahans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `berkas_tambahans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint(20) unsigned NOT NULL,
  `path` varchar(255) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `berkas_tambahans_permohonan_id_foreign` (`permohonan_id`),
  CONSTRAINT `berkas_tambahans_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `berkas_tambahans` WRITE;
/*!40000 ALTER TABLE `berkas_tambahans` DISABLE KEYS */;
/*!40000 ALTER TABLE `berkas_tambahans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `layanans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `layanans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `sla_hari` smallint(5) unsigned NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `layanans` WRITE;
/*!40000 ALTER TABLE `layanans` DISABLE KEYS */;
INSERT INTO `layanans` VALUES (1,'KTP Elektronik',14,NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18'),(2,'Kartu Keluarga',7,NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18'),(3,'Akta Kelahiran',10,NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18'),(4,'Izin Usaha Mikro (NIB)',5,NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18'),(5,'Surat Keterangan Domisili',3,NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18');
/*!40000 ALTER TABLE `layanans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `log_audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `log_audits` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `permohonan_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `aksi` varchar(50) NOT NULL,
  `keterangan` varchar(500) NOT NULL,
  `prev_hash` char(64) NOT NULL,
  `hash` char(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `log_audits_permohonan_id_foreign` (`permohonan_id`),
  CONSTRAINT `log_audits_permohonan_id_foreign` FOREIGN KEY (`permohonan_id`) REFERENCES `permohonans` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `log_audits` WRITE;
/*!40000 ALTER TABLE `log_audits` DISABLE KEYS */;
INSERT INTO `log_audits` VALUES (1,NULL,3,'akun.daftar','Akun warga baru terdaftar','0000000000000000000000000000000000000000000000000000000000000000','0db595d64ef1eace7bf3f43d8565e6782db7e16a8aafaa9ed48cb8ae9d583f0c','2026-11-26 01:15:00'),(2,NULL,4,'akun.daftar','Akun warga baru terdaftar','0db595d64ef1eace7bf3f43d8565e6782db7e16a8aafaa9ed48cb8ae9d583f0c','1cc70f09e099cda6ac351c0cb97ea1822b3facabf836d328bcd4f2511e5f367a','2026-11-27 01:55:00'),(3,NULL,3,'akun.masuk','Login berhasil','1cc70f09e099cda6ac351c0cb97ea1822b3facabf836d328bcd4f2511e5f367a','0ed9d9774b77cb2b3e93496e543044272c2f0b3277933201a5ddc0fd9e652ccc','2026-11-27 03:15:00'),(4,1,3,'permohonan.dibuat','Permohonan PRM-CONTOH01 diajukan (target 7 hari)','0ed9d9774b77cb2b3e93496e543044272c2f0b3277933201a5ddc0fd9e652ccc','caed039525bd381f9c82298995065ec782922de743009d315caa4a11dc319528','2026-11-27 03:15:00'),(5,1,2,'permohonan.status','Status diajukan → diverifikasi','caed039525bd381f9c82298995065ec782922de743009d315caa4a11dc319528','25c2805cb61d30b313ad21ab860104ee5c69fe2c396633b322a1d4ccf6125518','2026-11-27 08:03:00'),(6,NULL,5,'akun.daftar','Akun warga baru terdaftar','25c2805cb61d30b313ad21ab860104ee5c69fe2c396633b322a1d4ccf6125518','40a70a92c750d73b31fa993bf27e6321176aced88ab358a068d3320c54660698','2026-11-28 02:35:00'),(7,NULL,4,'akun.masuk','Login berhasil','40a70a92c750d73b31fa993bf27e6321176aced88ab358a068d3320c54660698','9976e26414ebe8b93c2cea6a24d6df6c1610e6a3c35b70d81bcb545189534903','2026-11-28 04:15:00'),(8,2,4,'permohonan.dibuat','Permohonan PRM-CONTOH02 diajukan (target 5 hari)','9976e26414ebe8b93c2cea6a24d6df6c1610e6a3c35b70d81bcb545189534903','52006b5c18f4a7eb5ce7df41b6b3527129d926bc367455381e46c6330b3852cc','2026-11-28 04:15:00'),(9,2,2,'permohonan.status','Status diajukan → diverifikasi','52006b5c18f4a7eb5ce7df41b6b3527129d926bc367455381e46c6330b3852cc','2d2cd54b0ee156a691509d576115272a678090f6653bb296f877418a9b7100e2','2026-11-28 06:39:00'),(10,1,2,'permohonan.status','Status diverifikasi → diproses','2d2cd54b0ee156a691509d576115272a678090f6653bb296f877418a9b7100e2','140d21c5c894ffd7428f67fec8c6c38334a77d6bb133a8b9b994ed2c561aabdf','2026-11-28 10:27:00'),(11,2,2,'permohonan.status','Status diverifikasi → diproses','140d21c5c894ffd7428f67fec8c6c38334a77d6bb133a8b9b994ed2c561aabdf','7107d8fc5667664a37bb6cf5286379d6fb510983fae98c1853f3c0082070af72','2026-11-29 04:15:00'),(12,NULL,5,'akun.masuk','Login berhasil','7107d8fc5667664a37bb6cf5286379d6fb510983fae98c1853f3c0082070af72','e57bed75f08e75620d5ba339082d8613e763d69326c32c5160876cb9997243b7','2026-11-29 05:15:00'),(13,3,5,'permohonan.dibuat','Permohonan PRM-CONTOH03 diajukan (target 3 hari)','e57bed75f08e75620d5ba339082d8613e763d69326c32c5160876cb9997243b7','f63fd2fbbb258505964a943276ed75afae6848c8e4080ca05ab1b5ee6ed5b23f','2026-11-29 05:15:00'),(14,3,2,'permohonan.status','Status diajukan → diverifikasi','f63fd2fbbb258505964a943276ed75afae6848c8e4080ca05ab1b5ee6ed5b23f','a6f72c3ece9dd7dc14373d16bfb0369751fc70bf81e285a7be1008afd5c3f82e','2026-11-29 07:39:00'),(15,3,2,'permohonan.status','Status diverifikasi → diproses','a6f72c3ece9dd7dc14373d16bfb0369751fc70bf81e285a7be1008afd5c3f82e','0ac4412900039c50a0745ed6c8b2c8bdd32cd48a5ce9b20d02befab80a0c8f38','2026-11-29 17:15:00'),(16,NULL,6,'akun.daftar','Akun warga baru terdaftar','0ac4412900039c50a0745ed6c8b2c8bdd32cd48a5ce9b20d02befab80a0c8f38','3a7d0ff56a6bb2bccb7d622d32767752dfadcfd0fb227b92f2883ba27443f335','2026-11-30 03:15:00'),(17,3,2,'permohonan.status','Status diproses → selesai','3a7d0ff56a6bb2bccb7d622d32767752dfadcfd0fb227b92f2883ba27443f335','bd1509f9d91dffbfe83c7dfb9195a061de74f511275baef977bc1571a7546fa2','2026-11-30 14:51:00'),(18,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH01: diterima → ditelaah','bd1509f9d91dffbfe83c7dfb9195a061de74f511275baef977bc1571a7546fa2','1c04c142cd1df85a9d79d9c1a39c081902502a398d120041a9aac7b2971e7580','2026-11-30 17:15:00'),(19,1,2,'permohonan.status','Status diproses → selesai. Catatan: KK baru dapat diambil di loket 2.','1c04c142cd1df85a9d79d9c1a39c081902502a398d120041a9aac7b2971e7580','37c128fa5c52a3a61bab2e2912d49811c2ba435da3196ffcd07a0095bdb4f7c6','2026-11-30 17:39:00'),(20,2,2,'permohonan.status','Status diproses → selesai. Catatan: NIB terbit, salinan dikirim ke email pemohon.','37c128fa5c52a3a61bab2e2912d49811c2ba435da3196ffcd07a0095bdb4f7c6','6165e85d74b599151c89649d6bbcc1e22a58e79244019cec3948a462bd8f9507','2026-11-30 23:27:00'),(21,NULL,6,'akun.masuk','Login berhasil','6165e85d74b599151c89649d6bbcc1e22a58e79244019cec3948a462bd8f9507','8eb76f14509c43f31b472c66f952005e1c9e5ae99f38fe82e811f42db6550cb3','2026-12-01 06:15:00'),(22,4,6,'permohonan.dibuat','Permohonan PRM-CONTOH04 diajukan (target 10 hari)','8eb76f14509c43f31b472c66f952005e1c9e5ae99f38fe82e811f42db6550cb3','7a3995b8e7617c32f4953c64155523abe8ee60209578ba98806d09ce87bbfe9c','2026-12-01 06:15:00'),(23,4,2,'permohonan.status','Status diajukan → diverifikasi','7a3995b8e7617c32f4953c64155523abe8ee60209578ba98806d09ce87bbfe9c','94076d1f34e1639e3e6d4f9a5b125bc1eeb6057b693d1d2335b68b7fed16f8d8','2026-12-01 13:27:00'),(24,NULL,7,'akun.daftar','Akun warga baru terdaftar','94076d1f34e1639e3e6d4f9a5b125bc1eeb6057b693d1d2335b68b7fed16f8d8','0407f5122256033f22cf9eae41630297f5785fdcfa23338f9597257029d7b1ac','2026-12-02 03:55:00'),(25,NULL,7,'akun.masuk','Login berhasil','0407f5122256033f22cf9eae41630297f5785fdcfa23338f9597257029d7b1ac','5d3445ba539c7d278516383485d9b89a1754228fd6beb7c23de066d9c620917b','2026-12-03 02:15:00'),(26,5,7,'permohonan.dibuat','Permohonan PRM-CONTOH05 diajukan (target 14 hari)','5d3445ba539c7d278516383485d9b89a1754228fd6beb7c23de066d9c620917b','ea2bf0e9754753784c37f1a49c0fcdc82a9db9910a861196f0953f21265a7670','2026-12-03 02:15:00'),(27,5,2,'permohonan.status','Status diajukan → diverifikasi','ea2bf0e9754753784c37f1a49c0fcdc82a9db9910a861196f0953f21265a7670','bdb6af0628430c2fe6680be763f6af9f428f8693de5b13fe1dc41761037bb3d9','2026-12-03 07:03:00'),(28,4,2,'permohonan.status','Status diverifikasi → diproses','bdb6af0628430c2fe6680be763f6af9f428f8693de5b13fe1dc41761037bb3d9','db7c1cb921652cd370896e530c2d6cb34a298d4b3b21c7b30bd176a4f9df964b','2026-12-03 13:27:00'),(29,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH01: ditelaah → ditindaklanjuti','db7c1cb921652cd370896e530c2d6cb34a298d4b3b21c7b30bd176a4f9df964b','aece050015de2c1ba153c0c95c528985240d91489a0858d324c4e7adff8ebcc3','2026-12-03 17:15:00'),(30,5,2,'permohonan.status','Status diverifikasi → diproses','aece050015de2c1ba153c0c95c528985240d91489a0858d324c4e7adff8ebcc3','b5805085b03879272d917ffce268d257a3cdf95f90227e2ca4aba97754566162','2026-12-04 19:03:00'),(31,NULL,3,'akun.masuk','Login berhasil','b5805085b03879272d917ffce268d257a3cdf95f90227e2ca4aba97754566162','b53208cd100eac23b25a2ed83ebd66b17672d3d8a2e409c239f76dd08c060735','2026-12-05 03:15:00'),(32,6,3,'permohonan.dibuat','Permohonan PRM-CONTOH06 diajukan (target 10 hari)','b53208cd100eac23b25a2ed83ebd66b17672d3d8a2e409c239f76dd08c060735','7681264d07b4a39b99e782a57bb540029f60bbab471c8492dfa8ebaae29de3b1','2026-12-05 03:15:00'),(33,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH02: diterima → ditelaah','7681264d07b4a39b99e782a57bb540029f60bbab471c8492dfa8ebaae29de3b1','d0a13ad7d7a350e620523656cd88836b4043dd60a4887d039bec5c6eabcc563e','2026-12-05 06:15:00'),(34,6,2,'permohonan.status','Status diajukan → ditolak. Catatan: Lampirkan salinan buku nikah agar perbaikan bisa diproses.','d0a13ad7d7a350e620523656cd88836b4043dd60a4887d039bec5c6eabcc563e','cd9592d9f7a28f1c9e95c5a2b0b086f079cf4c1ccc0283c5c216873a2d626ba7','2026-12-05 15:15:00'),(35,NULL,4,'akun.masuk','Login berhasil','cd9592d9f7a28f1c9e95c5a2b0b086f079cf4c1ccc0283c5c216873a2d626ba7','93108939ba9033c240f85dbcea31a9d715052ea2961c3a259f7ce74fb16cfc02','2026-12-08 04:15:00'),(36,7,4,'permohonan.dibuat','Permohonan PRM-CONTOH07 diajukan (target 7 hari)','93108939ba9033c240f85dbcea31a9d715052ea2961c3a259f7ce74fb16cfc02','2439069e644f8c69414d7b5b90e1a8c4b957d4bb6c51ed96f81f3a06b96a9c67','2026-12-08 04:15:00'),(37,7,2,'permohonan.status','Status diajukan → diverifikasi','2439069e644f8c69414d7b5b90e1a8c4b957d4bb6c51ed96f81f3a06b96a9c67','b5d4121e58df9a719504a251988cafba375ecdd0176f9e4764cba2d38d876b03','2026-12-08 11:27:00'),(38,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH02: ditelaah → ditindaklanjuti','b5d4121e58df9a719504a251988cafba375ecdd0176f9e4764cba2d38d876b03','58d3d8134e8793a6e18b4aa70a35320d5cbbded482be55db6a949c6d1cae80bd','2026-12-09 06:15:00'),(39,7,2,'permohonan.status','Status diverifikasi → diproses','58d3d8134e8793a6e18b4aa70a35320d5cbbded482be55db6a949c6d1cae80bd','a015d27cce1432273361361344ee7a01eae66ca50a08984efd1e733fbe9e7308','2026-12-09 11:27:00'),(40,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH01: ditindaklanjuti → selesai','a015d27cce1432273361361344ee7a01eae66ca50a08984efd1e733fbe9e7308','2518b3ee03ac07c65cd1e61bf9ea7364cb05798309fb7c34d7a91f4ab75151dd','2026-12-09 17:15:00'),(41,4,2,'permohonan.status','Status diproses → selesai. Catatan: Akta kelahiran sudah ditandatangani pejabat.','2518b3ee03ac07c65cd1e61bf9ea7364cb05798309fb7c34d7a91f4ab75151dd','5954755f6d8d077557db645118f47402324ab9cc6b2a7c47070ec148034c5589','2026-12-10 01:27:00'),(42,NULL,1,'pengaduan.ditanggapi','Pengaduan ADU-CONTOH03: diterima → ditelaah','5954755f6d8d077557db645118f47402324ab9cc6b2a7c47070ec148034c5589','bb6b266c0d9d2b671440d2bb1fc7fafe40e36662ebc774df28e5a4858d720157','2026-12-10 02:27:00'),(43,NULL,5,'akun.masuk','Login berhasil','bb6b266c0d9d2b671440d2bb1fc7fafe40e36662ebc774df28e5a4858d720157','e9a37838646d571f9ed857b89039ed08cf6db129e0a21371caa1f50448697b5c','2026-12-10 05:15:00'),(44,8,5,'permohonan.dibuat','Permohonan PRM-CONTOH08 diajukan (target 5 hari)','e9a37838646d571f9ed857b89039ed08cf6db129e0a21371caa1f50448697b5c','a9f3d5229bd4efab8f264f9f0d66f8fe332f87bf1b44731c9ad8774772c2d51a','2026-12-10 05:15:00'),(45,8,2,'permohonan.status','Status diajukan → diverifikasi','a9f3d5229bd4efab8f264f9f0d66f8fe332f87bf1b44731c9ad8774772c2d51a','615302a37e1b326bb01cdf51d80ffad49e07e38e0ae4887412f481416805af5c','2026-12-10 19:39:00'),(46,NULL,6,'akun.masuk','Login berhasil','615302a37e1b326bb01cdf51d80ffad49e07e38e0ae4887412f481416805af5c','324bcaab24826fe5fe53ceba6d64e1356d8df9467052062311a2d5e03906ce35','2026-12-15 06:15:00'),(47,9,6,'permohonan.dibuat','Permohonan PRM-CONTOH09 diajukan (target 3 hari)','324bcaab24826fe5fe53ceba6d64e1356d8df9467052062311a2d5e03906ce35','892a13d59120461fc9e6ac738aade48cfaa14df011be0cba7f8c49a760a9fa75','2026-12-15 06:15:00');
/*!40000 ALTER TABLE `log_audits` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_30_000000_siber_tables',1),(5,'2026_12_13_122501_kunci_relasi_log_audit_permohonan',1),(6,'2026_12_16_132005_create_berkas_tambahans_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengaduans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengaduans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_lacak` varchar(12) NOT NULL,
  `kategori` varchar(40) NOT NULL,
  `instansi` varchar(120) NOT NULL,
  `uraian` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'diterima',
  `tanggapan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengaduans_kode_lacak_unique` (`kode_lacak`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengaduans` WRITE;
/*!40000 ALTER TABLE `pengaduans` DISABLE KEYS */;
INSERT INTO `pengaduans` VALUES (1,'ADU-CONTOH01','Pungutan liar','Loket pelayanan KTP kecamatan','eyJpdiI6InBqZG9iNURRaTZlQU4wVlc4VVRDMlE9PSIsInZhbHVlIjoicVZ4QTBGcmQ3emd3RUhJc2h0Q1VHakRsRFp4U1MxTGVNTWVKOVloaGZsL0Z4ZEM5TndqTEVCMFhKNkRvbExwTmpQOUFDVWxGbThZZGNKSG0xb2F2RmlGVUdORk5NUThLd0VtL3dUSmRkaUtRa29HeGRlOFFQVENUaVNPOGg2ZFd4ME42dVJOVnJRQTZyVFM3NE9pcG5BPT0iLCJtYWMiOiIwY2IyMjJmNDEwMGI0NDZmNzE0NzU1ZGQzZjM2OGY3OTM4N2ZiNGVlY2NmY2E2OTA3YzcyMDhjYjU2ZmVlNTNkIiwidGFnIjoiIn0=','selesai','Sanksi administratif dijatuhkan. Terima kasih atas laporannya.','2026-11-30 05:15:00','2026-12-09 17:15:00'),(2,'ADU-CONTOH02','Pelayanan lambat disengaja','Bagian perizinan usaha','eyJpdiI6IlErRGNpSXVoTVZnbW02STNJb2E4T0E9PSIsInZhbHVlIjoiV3NEWnJlYVQ3Vmg5cVltdy9vRCtVME1PUmtvdS9sVmhEYnhyNTdKb1BZNXozMWd6ckNOQmhaM3lPTGs1ZHVia09rZkZLV1krWm1vL0F2QnA4WlI3SU9aK2ZDQ3h1djJLeEtZQnNnLzY4M1dDY3VXZUlXVkE3WDNNQzN5M3U3RkNwazdkZGJiZmErWWZXWmkrbE5naU5BPT0iLCJtYWMiOiJlNGY2NDlhNDc1NGYxMzM1OGMwMDIxYTRiNjJiYmU5MThmMjk4ODQ2MGE2NDcwZmQyYWY5NzcyM2QwYmNkNWZiIiwidGFnIjoiIn0=','ditindaklanjuti','Inspektorat sedang memeriksa antrean berkas perizinan.','2026-12-04 06:15:00','2026-12-09 06:15:00'),(3,'ADU-CONTOH03','Suap / gratifikasi','Kantor kelurahan','eyJpdiI6IjVpaFNkd1A1K0NtdUtNb1FtMHFsUVE9PSIsInZhbHVlIjoieVlqS09Zdk9zN2xDdnhTVUxTMGNvTVR2Qk51aDNSbVMzNFBnSENPejdSM0txaFJvODBibHRicjMxbzRkcHc2bzY2bjBudHRQaW4vQXY1Rk9xUnZ3RzBub0MzZ09hMmxiSG85RStDaWZxTSs3VXd3MzRiWHZseDVQL3pudEhHckdUa08wMEdpcDdSV3pKZTl0T2NQaHZBPT0iLCJtYWMiOiJiMTdmYzAzMWFlYThhMTU2MWJmMWJhN2M1OWFmMDVkNDFmOGZhMGUwYzYzMzI3NGY4NDEzOTA2MmQ3ZTgxY2JhIiwidGFnIjoiIn0=','ditelaah',NULL,'2026-12-09 07:15:00','2026-12-10 02:27:00'),(4,'ADU-CONTOH04','Penyalahgunaan wewenang','Pos pelayanan terpadu','eyJpdiI6IjdpVWpwS2MrK0tIejBTSmc2MWZBR2c9PSIsInZhbHVlIjoiN3N1UWZMODVsQzkyaHdWTm1vdTR6b3BqMHZtdHVpc3hIN2RGRnNtZHNVdHNMK1VJdVVLdlRHUDNwdXZjS1B5bE5BNDI5cFVtZ2dkc3g0eWkwVDRiVWRCN2xzak8wYUtBRlRPNks1NXBLQk09IiwibWFjIjoiZWZjZjA3MThhMTc3ODk0YmRlM2VhOTNiNDJjMTNhMjhkMGIyMmQ1ZDQ1MGRjMTM2ZjkyMDFlNmM3ZmNkMzkwYiIsInRhZyI6IiJ9','diterima',NULL,'2026-12-14 08:15:00','2026-12-14 08:15:00');
/*!40000 ALTER TABLE `pengaduans` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `permohonans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permohonans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_lacak` varchar(12) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `layanan_id` bigint(20) unsigned NOT NULL,
  `perihal` varchar(150) NOT NULL,
  `uraian` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'diajukan',
  `tenggat` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permohonans_kode_lacak_unique` (`kode_lacak`),
  KEY `permohonans_user_id_foreign` (`user_id`),
  KEY `permohonans_layanan_id_foreign` (`layanan_id`),
  KEY `permohonans_status_index` (`status`),
  CONSTRAINT `permohonans_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanans` (`id`),
  CONSTRAINT `permohonans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `permohonans` WRITE;
/*!40000 ALTER TABLE `permohonans` DISABLE KEYS */;
INSERT INTO `permohonans` VALUES (1,'PRM-CONTOH01',3,2,'Penambahan anggota keluarga (kelahiran anak kedua)','eyJpdiI6ImRnbHd0WTVXb09mbUtsK2U5NlR5NkE9PSIsInZhbHVlIjoiOHRPaUM2cTRzWXZHd1loNzdHYS9GUVZ4V0NSekc0bzhjQVY5YXdmallJTjIxWUpKOS9qUHhHQ2ZGT1BlU1ovZVdhNzIwU2JlN2c5cFVSVDNKZXo3bXd4Y0hGM3h1RXQ5NmRFdFc0TzFDR0NxNkRqelZZRzBHSE5sOGNKU21LQkVCclc3U09ZZU9wejBFeENsTlRmeEp3PT0iLCJtYWMiOiI1NmFjNWVkNGU2NmIwNGQ1ODY0YmI4NjliMjE0NjdhMzZhOTk0NzE2ZTIzMjE4YzQyYTFjYTcxNGUxMDUwZjQ3IiwidGFnIjoiIn0=',NULL,'selesai','2026-12-04','2026-11-27 03:15:00','2026-11-30 17:39:00'),(2,'PRM-CONTOH02',4,4,'Pendaftaran NIB warung makan','eyJpdiI6Ii8vUzVhbi9BcFp5ZGhsMDMvZDkvN3c9PSIsInZhbHVlIjoiTUZVM2RwTUxROERqU0wwY2Z4Y0Qzem85TVRqeUxvT2RvZjFmUUF4aGpJcUdYTHVPdUdXbHZDa3JlZzhzOHNxZ1ZYZzh4NGdDZUtkTUp0eVJJM1I5ZUJNaVc2bTQyNHhMUnd2bitXY1o3Vm1HK29NdUpzeS9LMGY5RUM4VHZYSVgwR1R2encrRXNYNnNUYWUzV21TSXF3PT0iLCJtYWMiOiI0NGEyZmQwNmJlNTcwNTA2ZDAzMzI3NWEwZGYyMzllODYzODJkYjY4YmYxNzY1M2YwYjg5OTE1MjcwOGZhNTNlIiwidGFnIjoiIn0=',NULL,'selesai','2026-12-03','2026-11-28 04:15:00','2026-11-30 23:27:00'),(3,'PRM-CONTOH03',5,5,'Surat domisili untuk melamar kerja','eyJpdiI6Ik9YMkxUbTVuU1oySDI5dGRrdVlNY0E9PSIsInZhbHVlIjoiVjBHRTFsQ014NkE3R1dNOTFsL0IzeEN2S2FkK3lrQzhwWHBRN0dxLzNwV1poM05YbTFvTW9NTGZVRW05SmFTQ1ZaeTdEY2xSZmFFTnNZRS93cVJONnJIN1Z1R0RqQ1NJZVJpc2hVVnJhM2tRMXlUYTNHaHlVbHFoREk3WVZFVjgiLCJtYWMiOiI3MGY1ZDI4YTg0MGVlMDg2NDA0ZGQ3ZjYzMzllMWIxMmQyZDcyNmY1NTYzZjNhNzVlZWMwMTEyOGVlYTJiYzE3IiwidGFnIjoiIn0=',NULL,'selesai','2026-12-02','2026-11-29 05:15:00','2026-11-30 14:51:00'),(4,'PRM-CONTOH04',6,3,'Akta kelahiran anak pertama','eyJpdiI6IjRHOVBLQWRrc0xqeUJicWpRTHNNWmc9PSIsInZhbHVlIjoiVndpQ3VHSE9tK3cwMzR5UGlNeUQ2Uk54YmxaQnVSZG9hZ2VDNk9kYXBBZ0QrZ0xjeGthMm5Kc01UYUtKcVhnaWZRUlphMGEvU01YUUJDenZMUmg4SHZTcFZpTVhKRzJvbk5vdDJydkVOK1YzdVI0dTdoQkNLVi9kRzF3UWMxOG4iLCJtYWMiOiIyZTZkOTBiZDdmYTVkY2MyMzMxOWY2MDFlMjBlNDc1MDY3MWY5MWQ5YTUxMTVlMTQ0OWQ1ZWFkZjIzYjZlODMyIiwidGFnIjoiIn0=',NULL,'selesai','2026-12-11','2026-12-01 06:15:00','2026-12-10 01:27:00'),(5,'PRM-CONTOH05',7,1,'Penggantian KTP-el rusak','eyJpdiI6IjNRcWNUb1VOcEFXdDlMUmJ6cnZTd2c9PSIsInZhbHVlIjoiajQ0OUxNYUE4WDRqY1ZZN2RqRW92RjN0VllKWHRSS2oxcnpkczlKcEE5NWIvOUE1a1VnWmV5ZldiUlVMWW54NUJ4S0hUUjg1K3RjTVhhejBPUmVjNU8ycFBMM3VTNHhmSmdBK0JYS0ErRVpNWGtYM1FFWXhwa3lxM1R6MXVFTUgiLCJtYWMiOiI3ZTgyYjFiMGIxZDI3MTBhNmIxMTVlNTUyYjliZDhiY2M1NzY3NzYwNGU4MDU4NzEyYjAyNDRhNGEzMjQ1ZjU5IiwidGFnIjoiIn0=',NULL,'diproses','2026-12-17','2026-12-03 02:15:00','2026-12-04 19:03:00'),(6,'PRM-CONTOH06',3,3,'Perbaikan nama ibu pada akta','eyJpdiI6ImtqVXVGS2VReXQ1NFltMHgyRXNiakE9PSIsInZhbHVlIjoidUFoZXNzSFFDNkxCMmNGaGdrNmxFU21SSDZnRnpMTWJKMFVicmdWQ2JKclEvUXJ0a2FvT0VvaWhCcnZsVFZXTE0xenExVzBHK1RMdEFpNWpRbUlVTVFkRHF1TnViK2tYRGFnNHJYSUJ4MTJBelM3dVZqTDNjUmY1OWtCeFZtOEciLCJtYWMiOiIwYzJkNzZjNWIyY2ZlNmJmODU5NTBhN2NiM2JkNWI5NzgxNTJjZmVjNTlkNTM5MDgyYTZhOTYxNDVlMTEwZWJmIiwidGFnIjoiIn0=',NULL,'ditolak','2026-12-15','2026-12-05 03:15:00','2026-12-05 15:15:00'),(7,'PRM-CONTOH07',4,2,'Pindah alamat dalam satu kecamatan','eyJpdiI6Im5ONHY1OWd1MUNUWkpTbmpZbVRPQVE9PSIsInZhbHVlIjoiTHZHM2xNeHJQY0loQW1YQU42VWZPYmxaT0hRK1JjREs4cGZ4NDc1NFNoMUY1cmQ5eGRWcVR5c0szMStlQXExczFLME0raHpMeTlaL3hKOVJGWkJNeVdGeWVUbU5Cd05UVGVqbVQrNWxHcTIvamhTMUc1YzhpSktDbitlMmJlOHgiLCJtYWMiOiI0MjAxZWViZjI0NGM4MjI3YzVmNjAyZjMzNWYzZjg1NTdhOWVhMWNhZTkzYTZiNTYzNjhiNTE5ODQwZjFlN2M0IiwidGFnIjoiIn0=',NULL,'diproses','2026-12-15','2026-12-08 04:15:00','2026-12-09 11:27:00'),(8,'PRM-CONTOH08',5,4,'NIB usaha servis elektronik','eyJpdiI6IjJsMFAxZ2NWUUJlc0hFdmVCVGd3N3c9PSIsInZhbHVlIjoiNUJJbmsyMkVBeUg5WUtUN0xLU1ZwMmE2dFd0ZHJLZzk3SHR3WDV1VnMwTkFoNDM3Z3V6QzFBdE9kblgwTS9JRXVzMGxIcW9ZendkWXhnbTVtWG9pYnQ3MVl4N3kxbldJQmNZeGVzcHhQSTNTR09KYUU5c2p5VFBJRnZnMGllRHkiLCJtYWMiOiJmNWUxMmQwMjA2M2E5Yzc5M2U1YjUxNTRlYmVjNDVkMDdiNzg0OGUxYzM0MzZkYmJhZjJlYTVlMzkxZjRmNjI1IiwidGFnIjoiIn0=',NULL,'diverifikasi','2026-12-15','2026-12-10 05:15:00','2026-12-10 19:39:00'),(9,'PRM-CONTOH09',6,5,'Domisili untuk pendaftaran sekolah anak','eyJpdiI6IkJZQU9jMUFNejArMWRVL3A5SGNBT3c9PSIsInZhbHVlIjoiTEN4WnZ6aGxrSyt1ME5sWXRaUG4xRUx3alBEYTVPdGY2dXJOL1hTcTliMWtHS29SdWFPWWYyeS9BWGEweUdlbk5MNjhwZGlaUllYUFdZd1MwY3pTTlZkdmNuMHNtclFOYjVJc1pVWnpzQWs9IiwibWFjIjoiNmExYzc0NWUxM2U0ZThiMGU0NGNmZGEwZjcyNjJiZjIwYjNjMDBiZjQxNjliOGNkODgyYTZhNmQwMTk5NWQ3ZiIsInRhZyI6IiJ9',NULL,'diajukan','2026-12-18','2026-12-15 06:15:00','2026-12-15 06:15:00');
/*!40000 ALTER TABLE `permohonans` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'warga',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nik` text DEFAULT NULL,
  `nik_hash` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nik_hash_unique` (`nik_hash`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Inspektorat','admin@sibersih.test','admin',NULL,'$2y$12$BcDdC2uJh.velfwH3tZuxOHnYQBoe6JHsWH4WGyMdkoL6jqatbujC',NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18','eyJpdiI6ImllTnNBWklrcHNQc0RNYXpsaWI5MWc9PSIsInZhbHVlIjoidTFtanAyQ3JIUHZRTXdMY2tISVdRVWxZS0NSTTZwREVxZmJUbmdZSktiTT0iLCJtYWMiOiIyMzg3NTJhN2VlNDllYzQ5ZTAyYjY1NjkxNzZmMDRkZWNmMzM1OTQwNzU4N2IzMWE5OTNiMmNhOTQxZWIzZTg5IiwidGFnIjoiIn0=','1c63b339ef20cde3b2d48f82260230ab33047d08f29de577b9589f2049e034f7'),(2,'Petugas Layanan','petugas@sibersih.test','petugas',NULL,'$2y$12$g/nFdpCwzKVoN2ex01wgIuKBbApPwEArhNKeVOcj.5xpN9SZEyTj2',NULL,'2026-12-17 10:06:18','2026-12-17 10:06:18','eyJpdiI6InhZd3hsZWtXYlZmSkw5MGVJdzlkVGc9PSIsInZhbHVlIjoiWTFxaGsrc0RXcXU4dUh4OEFZOHFwK2hOeWczVVlSdVpEZVNMeW9pM1UwYz0iLCJtYWMiOiIzZWNlNjBlMjQxNTY3ZTkzZDJmYTUyODBmM2UzNmIxY2I0MmUyMzQ5ZWNlMmNkMGU2ZTRjOWQ0ZmU0NTk3Y2ExIiwidGFnIjoiIn0=','f48cfa7f342eb27f2067fd05e6d22bf587cde57d9661c23aee9869146728f763'),(3,'Siti Rahmawati','siti.rahma@contoh.test','warga',NULL,'$2y$12$CaOnDfXcy6dT4hFCNYjBD.Hk0HyOwZgPOZzu9SGMLg3bfKqGz2iQ.',NULL,'2026-11-26 01:15:00','2026-11-26 01:15:00','eyJpdiI6Ik1BVFVEYTFBa2xvQVdjR2g4UUM5Nmc9PSIsInZhbHVlIjoiaTM2UGx4cTRJa3g4R3NqUDUvSTdiZ2Z3L0lXK3N5dDVzS3dwcjEzam13dz0iLCJtYWMiOiIwNDFjYzRlMDI4NGI0OWUyMzliODJjNWFhZGI0NGU4NThmZTBkNmU4YWEzZGIyOTYwYmY1MDE2MGYzNjkzZjc4IiwidGFnIjoiIn0=','e95d2814e6b1077f73459510c87ead8de300e355082ef75bee043f24d8ae985f'),(4,'Budi Santoso','budi.santoso@contoh.test','warga',NULL,'$2y$12$vAvwBI8VM0hpTb31pLNXs.wNtUkNILHZ77CpSiBVjuc6Zn9F39r1i',NULL,'2026-11-27 01:55:00','2026-11-27 01:55:00','eyJpdiI6IlYwV1FpSlZmaEt6Ym9MOUFSYmxsd2c9PSIsInZhbHVlIjoiVEY3Qm84M3lTWklrNTZMeFZmY3JQYkhBMHRabzZBQVVLZ2V0SXVHUTZTMD0iLCJtYWMiOiI5NTY2NzAyYjRjOTMzNjE4ZjQ3Zjk2ZGMwNmRjNjFkMWVmMjdjZTM5MWY5MDc2MmZjZGRlM2I0YjYzZjk4MzAyIiwidGFnIjoiIn0=','b22f6ace904c3afa1a23b4f847b97ac835cc08266d30e73ca6666a6d2f33b39d'),(5,'Agus Pratama','agus.pratama@contoh.test','warga',NULL,'$2y$12$DrFCHDxIOyAgaivwZf6a6.R7xhtXvxGMOrY0RBm7IA5ibIcYlyQdu',NULL,'2026-11-28 02:35:00','2026-11-28 02:35:00','eyJpdiI6IjY1K0JtSWpHdElqd3VScFBPM3VtNWc9PSIsInZhbHVlIjoiZ3FhcWpzS1FoM2tFNEtjZi9RSDJpVUVBRHRDSW5oSWdZRWExZU4vRXFxST0iLCJtYWMiOiJlOTc4MTNiMWFiZmZhNzkyYzQyZDgxZTJhZjg2ODcwZGZmNTg5OGMyOTAyZmQ2Y2I4NzhjNmIxOWFjNjNkOWFmIiwidGFnIjoiIn0=','09f42ff022ea25f3239b6b492b6a6e74e26bb07c2d9b9c34d86c333c797ca92d'),(6,'Dewi Lestari','dewi.lestari@contoh.test','warga',NULL,'$2y$12$778e.ItmKJ3F2/fUUGuZXOOHJYBvWewltJolwI/4egveSldt5DfLS',NULL,'2026-11-30 03:15:00','2026-11-30 03:15:00','eyJpdiI6InlNMzdQTE43RUJUQ2J5NFlpM1BWemc9PSIsInZhbHVlIjoiWUdWNWdYc2ZXS21kVnVyeXloQ2NIYUJ2QVdRVDRYMXRVY3RSZ0FTNXh6Yz0iLCJtYWMiOiI0YmYxMGUyNGI1NDY1NTk3Mjk3ZjMzNjFlMGE5MGVkYzEyYzY0ODU4YTVkMjEzOWEzYjlkODhhMzNkNmZkOGM1IiwidGFnIjoiIn0=','185a0363530618749bb0f18e1234c98a05fcde1bc92427ca02a4f9a65b0a90ef'),(7,'H. Hasan Basri','hasan.basri@contoh.test','warga',NULL,'$2y$12$O5lPTbyE/r503Rzt92kAie4z6Eqnmh5VSAKBkcBEyaP9kVPMl/4eu',NULL,'2026-12-02 03:55:00','2026-12-02 03:55:00','eyJpdiI6Ik8vWWE3aXpWZy9lWkUxclNGSHVxTVE9PSIsInZhbHVlIjoialJWenQwWW1Ib2ZRWlVNcjBITElYTnpHVXE5NSswcEYrLzJTdG56VGZqcz0iLCJtYWMiOiI0NzI2OWEwYzAwMWFlZTQzNDJkMTNjMjAzOWUzODE3ODZjYTFmMzc0NjMyZWM5NGFlOWFlZTM1YTU4N2IzN2Y2IiwidGFnIjoiIn0=','31c30cc6a8bdcbb568bff6b580d021b0773947ccaf0fb741d1d3c79db0dd8408');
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

