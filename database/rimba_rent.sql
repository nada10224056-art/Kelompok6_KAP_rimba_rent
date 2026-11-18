-- =========================================================
-- Database: rimba_rent (Compatible with XAMPP MariaDB & MAMP MySQL)
-- =========================================================
CREATE DATABASE IF NOT EXISTS `rimba_rent` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rimba_rent`;

-- MySQL dump 10.13  Distrib 8.0.40, for macos11.7 (x86_64)
--
-- Host: localhost    Database: rimba_rent
-- ------------------------------------------------------
-- Server version	8.0.40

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
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'admin','0192023a7bbd73250516f069df18b500','Administrator','2026-01-04 11:35:37');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `interface_settings`
--

DROP TABLE IF EXISTS `interface_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `interface_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `logo_perusahaan` varchar(255) DEFAULT NULL,
  `nama_perusahaan` varchar(100) DEFAULT 'Rimba Rent',
  `alamat_perusahaan` text,
  `warna_tema` varchar(7) DEFAULT '#FF6600',
  `background_home` varchar(255) DEFAULT NULL,
  `deskripsi_perusahaan` text,
  `peraturan_sewa` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interface_settings`
--

LOCK TABLES `interface_settings` WRITE;
/*!40000 ALTER TABLE `interface_settings` DISABLE KEYS */;
INSERT INTO `interface_settings` VALUES (1,NULL,'Rimba Rent','Jl. Adventure No. 123, Bandung, Jawa Barat','#000000','background.webp','Rimba Rent adalah penyedia layanan sewa alat camping terlengkap dan terpercaya di Indonesia. Kami menyediakan berbagai paket camping untuk kebutuhan petualangan Anda.','1. Harap melakukan pembayaran sesuai dengan total yang tertera\r\n2. Tidak bertanggung jawab atas kesalahan nominal transfer\r\n3. Upload bukti pembayaran setelah melakukan transfer\r\n4. Setelah melakukan pembayaran, uang tidak dapat dikembalikan\r\n5. Pos pendakian tidak bertanggung jawab atas kesalahan transfer atau kesalahan nominal transfer','2026-11-17 16:49:07');
/*!40000 ALTER TABLE `interface_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kuota`
--

DROP TABLE IF EXISTS `kuota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kuota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tanggal_ambil` date NOT NULL,
  `tanggal_kembali` date NOT NULL,
  `paket_id` int NOT NULL,
  `kuota_total` int NOT NULL DEFAULT '10',
  `kuota_terpakai` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_booking` (`tanggal_ambil`,`paket_id`),
  KEY `paket_id` (`paket_id`),
  CONSTRAINT `kuota_ibfk_1` FOREIGN KEY (`paket_id`) REFERENCES `paket` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=393 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kuota`
--

LOCK TABLES `kuota` WRITE;
/*!40000 ALTER TABLE `kuota` DISABLE KEYS */;
INSERT INTO `kuota` VALUES (1,'2025-01-01','2025-01-03',1,10,5),(2,'2025-01-02','2025-01-04',1,10,6),(3,'2025-01-03','2025-01-05',1,10,6),(4,'2025-01-04','2025-01-06',1,10,5),(8,'2026-01-04','2026-01-06',1,10,0),(9,'2026-01-05','2026-01-07',1,12,3),(10,'2026-01-12','2026-01-14',1,12,2),(11,'2026-01-18','2026-01-20',1,12,0),(12,'2026-01-25','2026-01-27',1,12,3),(13,'2026-01-05','2026-01-07',2,12,0),(14,'2026-01-12','2026-01-14',2,12,3),(15,'2026-01-18','2026-01-20',2,12,1),(16,'2026-01-25','2026-01-27',2,12,0),(17,'2026-01-05','2026-01-07',3,12,1),(18,'2026-01-12','2026-01-14',3,12,0),(19,'2026-01-18','2026-01-20',3,12,2),(20,'2026-01-25','2026-01-27',3,12,1),(21,'2026-01-05','2026-01-07',4,12,2),(22,'2026-01-12','2026-01-14',4,12,1),(23,'2026-01-18','2026-01-20',4,12,3),(24,'2026-01-25','2026-01-27',4,12,2),(25,'2026-01-05','2026-01-07',5,12,3),(26,'2026-01-12','2026-01-14',5,12,2),(27,'2026-01-18','2026-01-20',5,12,0),(28,'2026-01-25','2026-01-27',5,12,3),(29,'2026-01-05','2026-01-07',6,12,0),(30,'2026-01-12','2026-01-14',6,12,3),(31,'2026-01-18','2026-01-20',6,12,1),(32,'2026-01-25','2026-01-27',6,12,0),(33,'2026-01-05','2026-01-07',7,12,1),(34,'2026-01-12','2026-01-14',7,12,0),(35,'2026-01-18','2026-01-20',7,12,2),(36,'2026-01-25','2026-01-27',7,12,1),(37,'2026-01-05','2026-01-07',8,12,2),(38,'2026-01-12','2026-01-14',8,12,1),(39,'2026-01-18','2026-01-20',8,12,3),(40,'2026-01-25','2026-01-27',8,12,2),(41,'2026-02-05','2026-02-07',1,12,0),(42,'2026-02-12','2026-02-14',1,12,3),(43,'2026-02-18','2026-02-20',1,12,1),(44,'2026-02-25','2026-02-27',1,12,0),(45,'2026-02-05','2026-02-07',2,12,1),(46,'2026-02-12','2026-02-14',2,12,0),(47,'2026-02-18','2026-02-20',2,12,2),(48,'2026-02-25','2026-02-27',2,12,1),(49,'2026-02-05','2026-02-07',3,12,2),(50,'2026-02-12','2026-02-14',3,12,1),(51,'2026-02-18','2026-02-20',3,12,3),(52,'2026-02-25','2026-02-27',3,12,2),(53,'2026-02-05','2026-02-07',4,12,3),(54,'2026-02-12','2026-02-14',4,12,2),(55,'2026-02-18','2026-02-20',4,12,0),(56,'2026-02-25','2026-02-27',4,12,3),(57,'2026-02-05','2026-02-07',5,12,0),(58,'2026-02-12','2026-02-14',5,12,3),(59,'2026-02-18','2026-02-20',5,12,1),(60,'2026-02-25','2026-02-27',5,12,0),(61,'2026-02-05','2026-02-07',6,12,1),(62,'2026-02-12','2026-02-14',6,12,0),(63,'2026-02-18','2026-02-20',6,12,2),(64,'2026-02-25','2026-02-27',6,12,1),(65,'2026-02-05','2026-02-07',7,12,2),(66,'2026-02-12','2026-02-14',7,12,1),(67,'2026-02-18','2026-02-20',7,12,3),(68,'2026-02-25','2026-02-27',7,12,2),(69,'2026-02-05','2026-02-07',8,12,3),(70,'2026-02-12','2026-02-14',8,12,2),(71,'2026-02-18','2026-02-20',8,12,0),(72,'2026-02-25','2026-02-27',8,12,3),(73,'2026-03-05','2026-03-07',1,12,1),(74,'2026-03-12','2026-03-14',1,12,0),(75,'2026-03-18','2026-03-20',1,12,2),(76,'2026-03-25','2026-03-27',1,12,1),(77,'2026-03-05','2026-03-07',2,12,2),(78,'2026-03-12','2026-03-14',2,12,1),(79,'2026-03-18','2026-03-20',2,12,3),(80,'2026-03-25','2026-03-27',2,12,2),(81,'2026-03-05','2026-03-07',3,12,3),(82,'2026-03-12','2026-03-14',3,12,2),(83,'2026-03-18','2026-03-20',3,12,0),(84,'2026-03-25','2026-03-27',3,12,3),(85,'2026-03-05','2026-03-07',4,12,0),(86,'2026-03-12','2026-03-14',4,12,3),(87,'2026-03-18','2026-03-20',4,12,1),(88,'2026-03-25','2026-03-27',4,12,0),(89,'2026-03-05','2026-03-07',5,12,1),(90,'2026-03-12','2026-03-14',5,12,0),(91,'2026-03-18','2026-03-20',5,12,2),(92,'2026-03-25','2026-03-27',5,12,1),(93,'2026-03-05','2026-03-07',6,12,2),(94,'2026-03-12','2026-03-14',6,12,1),(95,'2026-03-18','2026-03-20',6,12,3),(96,'2026-03-25','2026-03-27',6,12,2),(97,'2026-03-05','2026-03-07',7,12,3),(98,'2026-03-12','2026-03-14',7,12,2),(99,'2026-03-18','2026-03-20',7,12,0),(100,'2026-03-25','2026-03-27',7,12,3),(101,'2026-03-05','2026-03-07',8,12,0),(102,'2026-03-12','2026-03-14',8,12,3),(103,'2026-03-18','2026-03-20',8,12,1),(104,'2026-03-25','2026-03-27',8,12,0),(105,'2026-04-05','2026-04-07',1,12,2),(106,'2026-04-12','2026-04-14',1,12,1),(107,'2026-04-18','2026-04-20',1,12,3),(108,'2026-04-25','2026-04-27',1,12,2),(109,'2026-04-05','2026-04-07',2,12,3),(110,'2026-04-12','2026-04-14',2,12,2),(111,'2026-04-18','2026-04-20',2,12,0),(112,'2026-04-25','2026-04-27',2,12,3),(113,'2026-04-05','2026-04-07',3,12,0),(114,'2026-04-12','2026-04-14',3,12,3),(115,'2026-04-18','2026-04-20',3,12,1),(116,'2026-04-25','2026-04-27',3,12,0),(117,'2026-04-05','2026-04-07',4,12,1),(118,'2026-04-12','2026-04-14',4,12,0),(119,'2026-04-18','2026-04-20',4,12,2),(120,'2026-04-25','2026-04-27',4,12,1),(121,'2026-04-05','2026-04-07',5,12,2),(122,'2026-04-12','2026-04-14',5,12,1),(123,'2026-04-18','2026-04-20',5,12,3),(124,'2026-04-25','2026-04-27',5,12,2),(125,'2026-04-05','2026-04-07',6,12,3),(126,'2026-04-12','2026-04-14',6,12,2),(127,'2026-04-18','2026-04-20',6,12,0),(128,'2026-04-25','2026-04-27',6,12,3),(129,'2026-04-05','2026-04-07',7,12,0),(130,'2026-04-12','2026-04-14',7,12,3),(131,'2026-04-18','2026-04-20',7,12,1),(132,'2026-04-25','2026-04-27',7,12,0),(133,'2026-04-05','2026-04-07',8,12,1),(134,'2026-04-12','2026-04-14',8,12,0),(135,'2026-04-18','2026-04-20',8,12,2),(136,'2026-04-25','2026-04-27',8,12,1),(137,'2026-05-05','2026-05-07',1,12,3),(138,'2026-05-12','2026-05-14',1,12,2),(139,'2026-05-18','2026-05-20',1,12,0),(140,'2026-05-25','2026-05-27',1,12,3),(141,'2026-05-05','2026-05-07',2,12,0),(142,'2026-05-12','2026-05-14',2,12,3),(143,'2026-05-18','2026-05-20',2,12,1),(144,'2026-05-25','2026-05-27',2,12,0),(145,'2026-05-05','2026-05-07',3,12,1),(146,'2026-05-12','2026-05-14',3,12,0),(147,'2026-05-18','2026-05-20',3,12,2),(148,'2026-05-25','2026-05-27',3,12,1),(149,'2026-05-05','2026-05-07',4,12,2),(150,'2026-05-12','2026-05-14',4,12,1),(151,'2026-05-18','2026-05-20',4,12,3),(152,'2026-05-25','2026-05-27',4,12,2),(153,'2026-05-05','2026-05-07',5,12,3),(154,'2026-05-12','2026-05-14',5,12,2),(155,'2026-05-18','2026-05-20',5,12,0),(156,'2026-05-25','2026-05-27',5,12,3),(157,'2026-05-05','2026-05-07',6,12,0),(158,'2026-05-12','2026-05-14',6,12,3),(159,'2026-05-18','2026-05-20',6,12,1),(160,'2026-05-25','2026-05-27',6,12,0),(161,'2026-05-05','2026-05-07',7,12,1),(162,'2026-05-12','2026-05-14',7,12,0),(163,'2026-05-18','2026-05-20',7,12,2),(164,'2026-05-25','2026-05-27',7,12,1),(165,'2026-05-05','2026-05-07',8,12,2),(166,'2026-05-12','2026-05-14',8,12,1),(167,'2026-05-18','2026-05-20',8,12,3),(168,'2026-05-25','2026-05-27',8,12,2),(169,'2026-06-05','2026-06-07',1,12,0),(170,'2026-06-12','2026-06-14',1,12,3),(171,'2026-06-18','2026-06-20',1,12,1),(172,'2026-06-25','2026-06-27',1,12,0),(173,'2026-06-05','2026-06-07',2,12,1),(174,'2026-06-12','2026-06-14',2,12,0),(175,'2026-06-18','2026-06-20',2,12,2),(176,'2026-06-25','2026-06-27',2,12,1),(177,'2026-06-05','2026-06-07',3,12,2),(178,'2026-06-12','2026-06-14',3,12,1),(179,'2026-06-18','2026-06-20',3,12,3),(180,'2026-06-25','2026-06-27',3,12,2),(181,'2026-06-05','2026-06-07',4,12,3),(182,'2026-06-12','2026-06-14',4,12,2),(183,'2026-06-18','2026-06-20',4,12,0),(184,'2026-06-25','2026-06-27',4,12,3),(185,'2026-06-05','2026-06-07',5,12,0),(186,'2026-06-12','2026-06-14',5,12,3),(187,'2026-06-18','2026-06-20',5,12,1),(188,'2026-06-25','2026-06-27',5,12,0),(189,'2026-06-05','2026-06-07',6,12,1),(190,'2026-06-12','2026-06-14',6,12,0),(191,'2026-06-18','2026-06-20',6,12,2),(192,'2026-06-25','2026-06-27',6,12,1),(193,'2026-06-05','2026-06-07',7,12,2),(194,'2026-06-12','2026-06-14',7,12,1),(195,'2026-06-18','2026-06-20',7,12,3),(196,'2026-06-25','2026-06-27',7,12,2),(197,'2026-06-05','2026-06-07',8,12,3),(198,'2026-06-12','2026-06-14',8,12,2),(199,'2026-06-18','2026-06-20',8,12,0),(200,'2026-06-25','2026-06-27',8,12,3),(201,'2026-07-05','2026-07-07',1,12,1),(202,'2026-07-12','2026-07-14',1,12,0),(203,'2026-07-18','2026-07-20',1,12,2),(204,'2026-07-25','2026-07-27',1,12,1),(205,'2026-07-05','2026-07-07',2,12,2),(206,'2026-07-12','2026-07-14',2,12,1),(207,'2026-07-18','2026-07-20',2,12,3),(208,'2026-07-25','2026-07-27',2,12,2),(209,'2026-07-05','2026-07-07',3,12,3),(210,'2026-07-12','2026-07-14',3,12,2),(211,'2026-07-18','2026-07-20',3,12,0),(212,'2026-07-25','2026-07-27',3,12,3),(213,'2026-07-05','2026-07-07',4,12,0),(214,'2026-07-12','2026-07-14',4,12,3),(215,'2026-07-18','2026-07-20',4,12,1),(216,'2026-07-25','2026-07-27',4,12,0),(217,'2026-07-05','2026-07-07',5,12,1),(218,'2026-07-12','2026-07-14',5,12,0),(219,'2026-07-18','2026-07-20',5,12,2),(220,'2026-07-25','2026-07-27',5,12,1),(221,'2026-07-05','2026-07-07',6,12,2),(222,'2026-07-12','2026-07-14',6,12,1),(223,'2026-07-18','2026-07-20',6,12,3),(224,'2026-07-25','2026-07-27',6,12,2),(225,'2026-07-05','2026-07-07',7,12,3),(226,'2026-07-12','2026-07-14',7,12,2),(227,'2026-07-18','2026-07-20',7,12,0),(228,'2026-07-25','2026-07-27',7,12,3),(229,'2026-07-05','2026-07-07',8,12,0),(230,'2026-07-12','2026-07-14',8,12,3),(231,'2026-07-18','2026-07-20',8,12,1),(232,'2026-07-25','2026-07-27',8,12,0),(233,'2026-08-05','2026-08-07',1,12,2),(234,'2026-08-12','2026-08-14',1,12,1),(235,'2026-08-18','2026-08-20',1,12,3),(236,'2026-08-25','2026-08-27',1,12,2),(237,'2026-08-05','2026-08-07',2,12,3),(238,'2026-08-12','2026-08-14',2,12,2),(239,'2026-08-18','2026-08-20',2,12,0),(240,'2026-08-25','2026-08-27',2,12,3),(241,'2026-08-05','2026-08-07',3,12,0),(242,'2026-08-12','2026-08-14',3,12,3),(243,'2026-08-18','2026-08-20',3,12,1),(244,'2026-08-25','2026-08-27',3,12,0),(245,'2026-08-05','2026-08-07',4,12,1),(246,'2026-08-12','2026-08-14',4,12,0),(247,'2026-08-18','2026-08-20',4,12,2),(248,'2026-08-25','2026-08-27',4,12,1),(249,'2026-08-05','2026-08-07',5,12,2),(250,'2026-08-12','2026-08-14',5,12,1),(251,'2026-08-18','2026-08-20',5,12,3),(252,'2026-08-25','2026-08-27',5,12,2),(253,'2026-08-05','2026-08-07',6,12,3),(254,'2026-08-12','2026-08-14',6,12,2),(255,'2026-08-18','2026-08-20',6,12,0),(256,'2026-08-25','2026-08-27',6,12,3),(257,'2026-08-05','2026-08-07',7,12,0),(258,'2026-08-12','2026-08-14',7,12,3),(259,'2026-08-18','2026-08-20',7,12,1),(260,'2026-08-25','2026-08-27',7,12,0),(261,'2026-08-05','2026-08-07',8,12,1),(262,'2026-08-12','2026-08-14',8,12,0),(263,'2026-08-18','2026-08-20',8,12,2),(264,'2026-08-25','2026-08-27',8,12,1),(265,'2026-09-05','2026-09-07',1,12,3),(266,'2026-09-12','2026-09-14',1,12,2),(267,'2026-09-18','2026-09-20',1,12,0),(268,'2026-09-25','2026-09-27',1,12,3),(269,'2026-09-05','2026-09-07',2,12,0),(270,'2026-09-12','2026-09-14',2,12,3),(271,'2026-09-18','2026-09-20',2,12,1),(272,'2026-09-25','2026-09-27',2,12,0),(273,'2026-09-05','2026-09-07',3,12,1),(274,'2026-09-12','2026-09-14',3,12,0),(275,'2026-09-18','2026-09-20',3,12,2),(276,'2026-09-25','2026-09-27',3,12,1),(277,'2026-09-05','2026-09-07',4,12,2),(278,'2026-09-12','2026-09-14',4,12,1),(279,'2026-09-18','2026-09-20',4,12,3),(280,'2026-09-25','2026-09-27',4,12,2),(281,'2026-09-05','2026-09-07',5,12,3),(282,'2026-09-12','2026-09-14',5,12,2),(283,'2026-09-18','2026-09-20',5,12,0),(284,'2026-09-25','2026-09-27',5,12,3),(285,'2026-09-05','2026-09-07',6,12,0),(286,'2026-09-12','2026-09-14',6,12,3),(287,'2026-09-18','2026-09-20',6,12,1),(288,'2026-09-25','2026-09-27',6,12,0),(289,'2026-09-05','2026-09-07',7,12,1),(290,'2026-09-12','2026-09-14',7,12,0),(291,'2026-09-18','2026-09-20',7,12,2),(292,'2026-09-25','2026-09-27',7,12,1),(293,'2026-09-05','2026-09-07',8,12,2),(294,'2026-09-12','2026-09-14',8,12,1),(295,'2026-09-18','2026-09-20',8,12,3),(296,'2026-09-25','2026-09-27',8,12,2),(297,'2026-10-05','2026-10-07',1,12,0),(298,'2026-10-12','2026-10-14',1,12,3),(299,'2026-10-18','2026-10-20',1,12,1),(300,'2026-10-25','2026-10-27',1,12,0),(301,'2026-10-05','2026-10-07',2,12,1),(302,'2026-10-12','2026-10-14',2,12,0),(303,'2026-10-18','2026-10-20',2,12,2),(304,'2026-10-25','2026-10-27',2,12,1),(305,'2026-10-05','2026-10-07',3,12,2),(306,'2026-10-12','2026-10-14',3,12,1),(307,'2026-10-18','2026-10-20',3,12,3),(308,'2026-10-25','2026-10-27',3,12,2),(309,'2026-10-05','2026-10-07',4,12,3),(310,'2026-10-12','2026-10-14',4,12,2),(311,'2026-10-18','2026-10-20',4,12,0),(312,'2026-10-25','2026-10-27',4,12,3),(313,'2026-10-05','2026-10-07',5,12,0),(314,'2026-10-12','2026-10-14',5,12,3),(315,'2026-10-18','2026-10-20',5,12,1),(316,'2026-10-25','2026-10-27',5,12,0),(317,'2026-10-05','2026-10-07',6,12,1),(318,'2026-10-12','2026-10-14',6,12,0),(319,'2026-10-18','2026-10-20',6,12,2),(320,'2026-10-25','2026-10-27',6,12,1),(321,'2026-10-05','2026-10-07',7,12,2),(322,'2026-10-12','2026-10-14',7,12,1),(323,'2026-10-18','2026-10-20',7,12,3),(324,'2026-10-25','2026-10-27',7,12,2),(325,'2026-10-05','2026-10-07',8,12,3),(326,'2026-10-12','2026-10-14',8,12,2),(327,'2026-10-18','2026-10-20',8,12,0),(328,'2026-10-25','2026-10-27',8,12,3),(329,'2026-11-05','2026-11-07',1,12,1),(330,'2026-11-12','2026-11-14',1,12,0),(331,'2026-11-18','2026-11-20',1,12,3),(332,'2026-11-25','2026-11-27',1,12,1),(333,'2026-11-05','2026-11-07',2,12,2),(334,'2026-11-12','2026-11-14',2,12,1),(335,'2026-11-18','2026-11-20',2,12,3),(336,'2026-11-25','2026-11-27',2,12,2),(337,'2026-11-05','2026-11-07',3,12,3),(338,'2026-11-12','2026-11-14',3,12,2),(339,'2026-11-18','2026-11-20',3,12,0),(340,'2026-11-25','2026-11-27',3,12,3),(341,'2026-11-05','2026-11-07',4,12,0),(342,'2026-11-12','2026-11-14',4,12,3),(343,'2026-11-18','2026-11-20',4,12,1),(344,'2026-11-25','2026-11-27',4,12,0),(345,'2026-11-05','2026-11-07',5,12,1),(346,'2026-11-12','2026-11-14',5,12,0),(347,'2026-11-18','2026-11-20',5,12,2),(348,'2026-11-25','2026-11-27',5,12,1),(349,'2026-11-05','2026-11-07',6,12,2),(350,'2026-11-12','2026-11-14',6,12,1),(351,'2026-11-18','2026-11-20',6,12,3),(352,'2026-11-25','2026-11-27',6,12,2),(353,'2026-11-05','2026-11-07',7,12,3),(354,'2026-11-12','2026-11-14',7,12,2),(355,'2026-11-18','2026-11-20',7,12,0),(356,'2026-11-25','2026-11-27',7,12,3),(357,'2026-11-05','2026-11-07',8,12,0),(358,'2026-11-12','2026-11-14',8,12,3),(359,'2026-11-18','2026-11-20',8,12,1),(360,'2026-11-25','2026-11-27',8,12,0),(361,'2026-12-05','2026-12-07',1,12,2),(362,'2026-12-12','2026-12-14',1,12,1),(363,'2026-12-18','2026-12-20',1,12,3),(364,'2026-12-25','2026-12-27',1,12,2),(365,'2026-12-05','2026-12-07',2,12,3),(366,'2026-12-12','2026-12-14',2,12,2),(367,'2026-12-18','2026-12-20',2,12,0),(368,'2026-12-25','2026-12-27',2,12,3),(369,'2026-12-05','2026-12-07',3,12,0),(370,'2026-12-12','2026-12-14',3,12,3),(371,'2026-12-18','2026-12-20',3,12,1),(372,'2026-12-25','2026-12-27',3,12,0),(373,'2026-12-05','2026-12-07',4,12,1),(374,'2026-12-12','2026-12-14',4,12,0),(375,'2026-12-18','2026-12-20',4,12,2),(376,'2026-12-25','2026-12-27',4,12,1),(377,'2026-12-05','2026-12-07',5,12,2),(378,'2026-12-12','2026-12-14',5,12,1),(379,'2026-12-18','2026-12-20',5,12,3),(380,'2026-12-25','2026-12-27',5,12,2),(381,'2026-12-05','2026-12-07',6,12,3),(382,'2026-12-12','2026-12-14',6,12,2),(383,'2026-12-18','2026-12-20',6,12,0),(384,'2026-12-25','2026-12-27',6,12,3),(385,'2026-12-05','2026-12-07',7,12,0),(386,'2026-12-12','2026-12-14',7,12,3),(387,'2026-12-18','2026-12-20',7,12,1),(388,'2026-12-25','2026-12-27',7,12,0),(389,'2026-12-05','2026-12-07',8,12,1),(390,'2026-12-12','2026-12-14',8,12,0),(391,'2026-12-18','2026-12-20',8,12,2),(392,'2026-12-25','2026-12-27',8,12,1);
/*!40000 ALTER TABLE `kuota` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `laporan_orders`
--

DROP TABLE IF EXISTS `laporan_orders`;
/*!50001 DROP VIEW IF EXISTS `laporan_orders`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `laporan_orders` AS SELECT 
 1 AS `kode_booking`,
 1 AS `nama_lengkap`,
 1 AS `email`,
 1 AS `nama_paket`,
 1 AS `tanggal_naik`,
 1 AS `tanggal_turun`,
 1 AS `total_harga`,
 1 AS `status_pembayaran`,
 1 AS `created_at`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(20) NOT NULL,
  `user_id` int NOT NULL,
  `paket_id` int NOT NULL,
  `tanggal_naik` date NOT NULL,
  `tanggal_turun` date NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('Belum Bayar','Menunggu Verifikasi','Lunas','Dibatalkan') DEFAULT 'Belum Bayar',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_booking` (`kode_booking`),
  KEY `user_id` (`user_id`),
  KEY `paket_id` (`paket_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`paket_id`) REFERENCES `paket` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'SYWL-9D98BA7F',1,1,'2026-01-04','2026-01-04',150000.00,'Lunas',NULL,'2026-01-04 11:50:16'),(2,'SYWL-8B68D801',1,1,'2026-01-05','2026-01-07',300000.00,'Lunas',NULL,'2026-01-05 11:53:37'),(3,'SYWL-2E1F00B4',1,1,'2026-01-05','2026-01-06',150000.00,'Dibatalkan','695bd144152e7.png','2026-01-05 14:56:33'),(4,'SYWL-D8D54110',1,1,'2026-01-06','2026-01-10',600000.00,'Dibatalkan','695d2741a4c82.png','2026-01-06 15:16:02'),(5,'SYWL-A7BE7EFE',1,1,'2026-11-17','2026-11-19',250000.00,'Lunas','6afc83f56d6da.png','2026-11-17 16:42:03'),(6,'SYWL-108A31D7',1,8,'2026-11-17','2026-11-19',1400000.00,'Lunas','6afc8939791a7.png','2026-11-17 17:04:32'),(7,'SYWL-BAAA3430',1,1,'2026-11-17','2026-11-19',300000.00,'Dibatalkan',NULL,'2026-11-17 17:17:42'),(8,'SYWL-0688CC29',1,1,'2026-11-17','2026-11-19',300000.00,'Dibatalkan',NULL,'2026-11-17 17:38:18'),(9,'SYWL-ACDE4E04',1,1,'2026-11-18','2026-11-19',127500.00,'Lunas','6afd6adec1b64.png','2026-11-18 09:07:31');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paket`
--

DROP TABLE IF EXISTS `paket`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paket` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(100) NOT NULL,
  `deskripsi` text,
  `harga` decimal(10,2) NOT NULL,
  `foto_paket` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paket`
--

LOCK TABLES `paket` WRITE;
/*!40000 ALTER TABLE `paket` DISABLE KEYS */;
INSERT INTO `paket` VALUES (1,'Paket A','Paket hemat untuk 2 orang. Termasuk: 1x Tenda Dome Kapasitas 2P Double Layer, 2x Sleeping Bag Polar, 2x Matras Spons, 1x Kompor Portable + Gas, 1x Nesting Cooking Set, 1x Lampu Tenda LED.',150000.00,'paket-a.svg','2026-01-04 11:35:37'),(2,'Paket B','Paket standar untuk 3 orang. Termasuk: 1x Tenda Dome Kapasitas 3-4P Double Layer, 3x Sleeping Bag Polar, 3x Matras Spons, 1x Kompor Windproof + Gas, 1x Nesting Set, 1x Lampu Tenda, 1x Flysheet 3x3m.',200000.00,'paket-b.svg','2026-01-04 11:35:37'),(3,'Paket C','Paket keluarga untuk 4 orang. Termasuk: 1x Tenda Great Outdoor 4P Double Layer, 4x Sleeping Bag Polar, 4x Matras Aluminium Foil, 1x Kompor + 2 Gas, 1x Cooking Set Lengkap, 2x Lampu Tenda, 1x Flysheet.',280000.00,'paket-c.svg','2026-01-04 11:35:37'),(4,'Paket D','Paket group untuk 5 orang. Termasuk: 1x Tenda Dome Besar 5-6P, 5x Sleeping Bag Polar, 5x Matras Tebal, 2x Kompor + 2 Gas, 1x Nesting Besar, 2x Headlamp + Lampu Tenda, 2x Kursi Lipat Outdoor.',350000.00,'paket-d.svg','2026-01-04 11:35:37'),(5,'Paket E','Paket premium untuk 6 orang. Termasuk: 2x Tenda Kapasitas 3-4P Double Layer, 6x Sleeping Bag Thermal, 6x Matras Foil, 2x Kompor + Gas, 2x Cooking Set, 1x Meja Lipat + 4 Kursi Lipat, Flysheet 3x4m.',420000.00,'paket-e.svg','2026-01-04 11:35:37'),(6,'Paket F','Paket exclusive untuk 7 orang. Termasuk: 2x Tenda Dome 4P Waterproof, 7x Sleeping Bag Polar, 7x Matras, 2x Kompor Windproof + 3 Gas, 2x Nesting Set, 2x Carrier 60L, Lampu Basecamp & Flysheet.',500000.00,'paket-f.svg','2026-01-04 11:35:37'),(7,'Paket G','Paket deluxe untuk 8 orang. Termasuk: 2x Tenda Kapasitas 4-5P Double Layer, 8x Sleeping Bag Polar, 8x Matras, 2x Kompor + 4 Gas, 2x Cooking Set Lengkap, 2x Carrier 60L, Meja & Kursi Lipat.',580000.00,'paket-g.svg','2026-01-04 11:35:37'),(8,'Paket H','Paket super ekspedisi untuk 10 orang. Termasuk: 3x Tenda Dome 4P Double Layer, 10x Sleeping Bag Polar, 10x Matras, 3x Kompor + 5 Gas, 3x Cooking Set, 3x Carrier 60L, 2x Flysheet Besar + Lampu Basecamp.',700000.00,'paket-h.svg','2026-01-04 11:35:37');
/*!40000 ALTER TABLE `paket` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesan`
--

DROP TABLE IF EXISTS `pesan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('Belum Dibaca','Sudah Dibaca') DEFAULT 'Belum Dibaca',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan`
--

LOCK TABLES `pesan` WRITE;
/*!40000 ALTER TABLE `pesan` DISABLE KEYS */;
INSERT INTO `pesan` VALUES (1,'Rizky Pratama','rizky.pratama@gmail.com','Halo kak, apakah Paket C untuk 4 orang tersedia untuk pendakian Gunung Papandayan akhir pekan ini? Apakah sudah termasuk gas kaleng?','Belum Dibaca','2026-11-17 16:15:37'),(2,'Siti Nabila','siti.nabila@yahoo.com','Terima kasih Rimba Rent! Tenda dan sleeping bag bersih dan wangi waktu kami sewa minggu lalu. Recommended banget!','Sudah Dibaca','2026-11-17 16:15:37'),(3,'Cundil','fs@gmail.com','fsdfsdfsf','Belum Dibaca','2026-11-17 16:45:02');
/*!40000 ALTER TABLE `pesan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `jenis_identitas` varchar(50) NOT NULL,
  `no_identitas` varchar(50) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_identitas` (`no_identitas`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Cundil','2005-02-21','INDONESIA','Laki-laki','KTP','2344354353454','0843','fs@gmail.com','202cb962ac59075b964b07152d234b70','2026-01-04 11:49:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Final view structure for view `laporan_orders`
--

/*!50001 DROP VIEW IF EXISTS `laporan_orders`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50001 VIEW `laporan_orders` AS select `o`.`kode_booking` AS `kode_booking`,`u`.`nama_lengkap` AS `nama_lengkap`,`u`.`email` AS `email`,`p`.`nama_paket` AS `nama_paket`,`o`.`tanggal_naik` AS `tanggal_naik`,`o`.`tanggal_turun` AS `tanggal_turun`,`o`.`total_harga` AS `total_harga`,`o`.`status_pembayaran` AS `status_pembayaran`,`o`.`created_at` AS `created_at` from ((`orders` `o` join `users` `u` on((`o`.`user_id` = `u`.`id`))) join `paket` `p` on((`o`.`paket_id` = `p`.`id`))) order by `o`.`created_at` desc */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-18 16:25:13
