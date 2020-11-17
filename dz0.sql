-- MySQL dump 10.13  Distrib 8.0.22, for Linux (x86_64)
--
-- Host: localhost    Database: dz0
-- ------------------------------------------------------
-- Server version	8.0.22-0ubuntu0.20.04.2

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
-- Table structure for table `agents`
--

DROP TABLE IF EXISTS `agents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agents`
--

LOCK TABLES `agents` WRITE;
/*!40000 ALTER TABLE `agents` DISABLE KEYS */;
/*!40000 ALTER TABLE `agents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bills`
--

DROP TABLE IF EXISTS `bills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bills` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int unsigned NOT NULL,
  `merch_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bills`
--

LOCK TABLES `bills` WRITE;
/*!40000 ALTER TABLE `bills` DISABLE KEYS */;
INSERT INTO `bills` (`id`, `customer_id`, `merch_id`, `created_at`, `updated_at`) VALUES (1,22,0,NULL,NULL),(2,23,60,NULL,NULL),(3,24,66,NULL,NULL),(4,24,60,NULL,NULL),(5,24,71,NULL,NULL),(6,25,54,NULL,NULL),(7,165,57,NULL,NULL),(8,166,57,NULL,NULL);
/*!40000 ALTER TABLE `bills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clients` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `timezone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apiKey` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` (`id`, `company`, `timezone`, `apiKey`, `created_at`, `updated_at`) VALUES ('5f7f5299-b4a9-4995-9b25-531a402e32f8','Paragon','America/Phoenix','AFELHTYM6JRC94TKRAMCL415766UNKPJ170EA325059','2020-11-08 00:43:56','2020-11-09 14:49:02');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `fullName` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `emailAddress` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `IDnumber` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateOfBirth` date DEFAULT NULL,
  `gender` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` double(8,2) DEFAULT NULL,
  `height` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address1` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postcode` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `countryCode` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phoneNumber` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_client_id_foreign` (`client_id`),
  CONSTRAINT `customers_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=189 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` (`id`, `fullName`, `emailAddress`, `IDnumber`, `dateOfBirth`, `gender`, `weight`, `height`, `address1`, `city`, `state`, `postcode`, `countryCode`, `phoneNumber`, `client_id`, `created_at`, `updated_at`) VALUES (120,'Samantha Wild','samanthawild30@gmail.com',NULL,'1987-11-17','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','5412220642','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 03:12:54','2020-11-14 03:12:54'),(121,'PUNKNOWN 1','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'',NULL,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(122,'PUNKNOWN 2','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'',NULL,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(123,'Brianna Sathre','briannadorale@comcast.net',NULL,'1990-11-14','Female',142.00,NULL,NULL,NULL,NULL,NULL,'US','6123088188','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 16:04:26'),(124,'Aimee Peterson','aimeelynnwhite@gmail.com',NULL,'1988-08-02','Female',172.00,NULL,NULL,NULL,NULL,NULL,'US','6123879944','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 16:03:27'),(125,'Stephanie Saxe','Saxe331@gmail.com',NULL,'1989-08-29','Female',120.00,NULL,NULL,NULL,NULL,NULL,'US','6519672006','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 18:05:49'),(126,'Eric Ells','ericells132@gmail.com',NULL,'2002-11-13','Male',148.00,NULL,NULL,NULL,NULL,NULL,'US','928-221-2723','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 15:51:56'),(127,'Gavin McElhennon','gmcelhennon@gmail.com',NULL,'2001-12-06','Male',143.00,NULL,NULL,NULL,NULL,NULL,'US','2027680737','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:16:13'),(128,'Matt Sandifer','msand20@germantowncademy.org',NULL,'2001-10-02','Male',131.00,NULL,NULL,NULL,NULL,NULL,'US','2152900568','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:17:15'),(129,'Natasha Lewis','lewisnatasha@yahoo.com',NULL,'2002-04-23','Female',130.00,NULL,NULL,NULL,NULL,NULL,'US','3693536475','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:18:45'),(130,'Miranda Jimenez','mirandabjimenez@gmail.com',NULL,'2002-09-15','Female',130.00,NULL,NULL,NULL,NULL,NULL,'US','6506002298','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:19:10'),(131,'Heather Mundell','slayingmygiants@gmail.com',NULL,'1976-11-07','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','863-287-6809','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(132,'Renee Tilley','reneetilley75@gmail.com',NULL,'1975-04-25','Female',150.00,'505',NULL,NULL,NULL,NULL,'US','5177750782','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 21:14:47'),(133,'Nevin Brittain','nevin.brittain@gmail.com',NULL,'1969-11-14','Male',197.00,NULL,NULL,NULL,NULL,NULL,'US','5177034610','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 21:22:55'),(134,'Hunter Smith','hlsmith.jer2911@gmail.com',NULL,'1997-03-21','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8149523081','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(135,'Chad Smith','hlsmith.jer2911@gmail.com',NULL,'1971-04-05','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8149523081','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(136,'Marco Santini','masr1972@yahoo.com',NULL,'1972-12-03','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4802287676','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(137,'Andrea Santini Ayon','andreasantinia@gmail.com',NULL,'1999-11-13','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4806288273','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(138,'Austin Riner','ajthe2001@gmail.com',NULL,'2001-11-20','Male',144.00,NULL,NULL,NULL,NULL,NULL,'US','4703024244','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 22:43:56'),(139,'Rajeshkumar Kalaimani','gokulkrishnang1988@gmail.com',NULL,'1988-12-25','Male',170.00,NULL,NULL,NULL,NULL,NULL,'US','5023530307','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-16 21:11:52'),(140,'Aiswarya Raghavan','gokulkrishnang1988@gmail.com',NULL,'1988-07-05','Female',119.00,NULL,NULL,NULL,NULL,NULL,'US','5023530307','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-16 21:13:22'),(141,'Lindie Davis','giverdavis6@gmail.com',NULL,'1997-05-07','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8014030805','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(142,'Bridger Oakley','giverdavis6@gmail.com',NULL,'1995-11-18','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','801-403-0805','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(143,'Richard Schweiker','r.schweik14@gmail.com',NULL,'1995-11-03','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8045436943','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(144,'Mariel Messier','rss5ua@virginia.edu',NULL,'1996-08-06','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8045436943','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(145,'Matthew Ballman','mballman@udel.edu',NULL,'1995-08-04','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','9083074099','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(146,'Ricky Evans','Rhevans@udel.edu',NULL,'1997-06-20','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','3027579786','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(147,'Nick Minto','nminto@udel.edu',NULL,'1997-08-22','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','3027409197','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(148,'Mike Alexander','Malexnd@udel.edu',NULL,'1997-02-09','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','6105926651','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(149,'Colette Bernsteen','bernstec4525@uwec.edu',NULL,'1997-11-24','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','7152525764','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(150,'Kevin Miller','KVMiller.97@gmail.com',NULL,'1997-05-30','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4149162260','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(151,'Jaxon Kelly','jaxonlkelly@gmail.com',NULL,'1982-04-28','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4802718561','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(152,'Rebecca Christensen','becca6265@gmail.com',NULL,'1981-12-30','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','6232171042','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(153,'Jimmy Buckingham','jmlbuckingham@gmail.com',NULL,'1984-07-28','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','5047820225','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(154,'Charlie Koppels','charlie@inhomestone.com',NULL,'1973-12-21','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4102124298','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(155,'Ryan Thompson','RyanT1202@yahoo.com',NULL,'1989-12-02','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4438528388','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(156,'Chelsea Whitmoyer','Cwhitmoy290@gmail.com',NULL,'1990-10-02','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','7173861283','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(157,'Marissa Haas','',NULL,NULL,'unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(158,'Michael Lyons','mlyons2894@gmail.com',NULL,'1994-02-28','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','2676797474','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(159,'Allison Kelly','mlyons2894@gmail.com',NULL,'1997-11-17','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','2676797474','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(160,'Meghan Hamilton','meghan.hamilton4@yahoo.com',NULL,'1993-10-04','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','6514341870','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(161,'Ross Twite','meghan.hamilton4@yahoo.com',NULL,'1989-11-29','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','6514341870','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(162,'Lee Jones','leewjones@outlook.com',NULL,'1968-10-03','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','0041799107405','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(163,'Catherinea Jones','leewjones@outlook.com',NULL,'1970-08-15','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','0041799107405','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(164,'Bryson Contreras','gaffe34@hotmail.com',NULL,'1999-12-10','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','9283000401','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(165,'Thomas Hanlon','tomahanlon@gmail.com',NULL,'1994-02-16','Male',203.00,'160','na','NA','NA','na','US','4023019803','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 04:40:48','2020-11-14 15:32:14'),(166,'McKenzi Tabbert','mcktab5@gmail.com',NULL,'1997-06-17','unknown',130.00,NULL,NULL,NULL,NULL,NULL,'US','4025909457','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 21:40:48','2020-11-14 15:32:56'),(167,'Jasmine Atchison','ja.nixon10@gmail.com',NULL,'1991-04-30','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8456490132','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 09:36:48','2020-11-14 09:36:48'),(168,'Timothy Atchison','ja.nixon10@gmail.com',NULL,'1990-11-28','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8456490132','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 02:36:48','2020-11-14 02:36:48'),(169,'Andrew Smith','andrew.g.smith333@gmail.com',NULL,'1996-03-08','Male',160.00,'0',NULL,'na','na',NULL,'USA','na','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:12:40','2020-11-14 15:16:14'),(170,'Andrew Smith','andrew.g.smith333@gmail.com',NULL,'1996-03-08','Male',160.00,'193','na','na','na','na','USA','ja','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:12:40','2020-11-14 15:17:09'),(171,'Matthew Kearney','mkearney423@gmail.com',NULL,'1997-03-23','Male',243.00,'0','nz','gc',NULL,NULL,'USA',NULL,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:13:16','2020-11-14 15:13:16'),(172,'Matthew Kearney','mkearney423@gmail.com',NULL,'1997-03-23','Male',243.00,'0','nz','gc',NULL,NULL,'USA',NULL,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:13:33','2020-11-14 15:13:33'),(173,'Matthew Kearney','mkearney423@gmail.com',NULL,'1997-03-23','Male',243.00,'0','nz','gc',NULL,'ma','USA','na','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:14:05','2020-11-14 15:14:05'),(174,'Matthew Kearney','mkearney423@gmail.com',NULL,'1997-01-04','Male',245.00,'190','NA','NA','NA','NA','NA','NA','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:30:02','2020-11-14 15:30:02'),(175,'Samantha Wild','samanthawild30@gmail.com',NULL,'1987-11-17','Female',141.00,'0',NULL,NULL,NULL,NULL,'USA',NULL,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 17:08:46','2020-11-14 17:08:46'),(176,'Maria Rychkova','marsharychkovaa@gmail.com',NULL,'1994-06-13','unknown',137.00,NULL,NULL,NULL,NULL,NULL,'US','9179300719','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 21:16:48','2020-11-15 17:14:06'),(177,'Joshua Applebaum','joshua.k.applebaum@gmail.com',NULL,'1982-06-04','unknown',155.00,NULL,NULL,NULL,NULL,NULL,'US','3479676097','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 14:16:48','2020-11-15 17:13:53'),(178,'Mike Echevarria','michael.3.echevarria@gmail.com',NULL,'1990-12-21','Male',184.00,NULL,NULL,NULL,NULL,NULL,'US','2083460692','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 07:20:48','2020-11-15 19:38:24'),(179,'Yakob Kassa','kassyako@isu.edu',NULL,'1988-09-06','Male',155.00,NULL,NULL,NULL,NULL,NULL,'US','2087055288','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 00:20:48','2020-11-15 19:39:45'),(180,'Olivia Obetts','obettso@mail.gvsu.edu',NULL,'1993-08-26','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','6164468009','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 18:18:49','2020-11-15 18:18:49'),(181,'Abi Minton','abijominton2015@yahoo.com',NULL,'1997-07-23','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8126052591','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 11:18:49','2020-11-15 11:18:49'),(182,'Jen Skinner','j3nsk1n@gmail.com',NULL,'2002-01-02','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','8049557283','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 19:34:48','2020-11-15 19:34:48'),(183,'Jason Theuma','info@skydivegc.com',NULL,'2001-01-16','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','9282249661','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 12:34:48','2020-11-15 12:34:48'),(184,'Jason Price','cindymcrawford@gmail.com',NULL,'1973-09-13','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','7205441096','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 18:52:48','2020-11-16 18:52:48'),(185,'Jim Price','cindymcrawford@gmail.com',NULL,'1952-10-02','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','7205441096','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 11:52:48','2020-11-16 11:52:48'),(186,'Aditi Bairoliya','aditimangal90@gmail.com',NULL,'1990-11-13','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','2259781808','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 19:58:48','2020-11-16 19:58:48'),(187,'Rochak Mangal','rochak.mangal@gmail.com',NULL,'1990-03-11','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','2252810128','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 12:58:48','2020-11-16 12:58:48'),(188,'Charles Bowman','Cbowman2711@gmail.com',NULL,'1988-04-05','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','3046689649','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-17 00:14:48','2020-11-17 00:14:48');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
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
-- Table structure for table `flights`
--

DROP TABLE IF EXISTS `flights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `flights` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `booked_time` time DEFAULT NULL,
  `departed_time` time DEFAULT NULL,
  `land_time` time DEFAULT NULL,
  `total_weight` double(8,2) NOT NULL DEFAULT '0.00',
  `canopies` int NOT NULL DEFAULT '0',
  `notes` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_jumps` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `plain_id` bigint unsigned DEFAULT NULL,
  `pilot_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `flights_plain_id_foreign` (`plain_id`),
  KEY `flights_pilot_id_foreign` (`pilot_id`),
  CONSTRAINT `flights_pilot_id_foreign` FOREIGN KEY (`pilot_id`) REFERENCES `pilots` (`id`),
  CONSTRAINT `flights_plain_id_foreign` FOREIGN KEY (`plain_id`) REFERENCES `plains` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flights`
--

LOCK TABLES `flights` WRITE;
/*!40000 ALTER TABLE `flights` DISABLE KEYS */;
INSERT INTO `flights` (`id`, `number`, `status`, `booked_time`, `departed_time`, `land_time`, `total_weight`, `canopies`, `notes`, `assigned_jumps`, `plain_id`, `pilot_id`, `created_at`, `updated_at`) VALUES (1,1,-1,NULL,NULL,NULL,0.00,7,NULL,'[{\"jumpId\":1,\"flightId\":1,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-12 15:00:00\",\"fullName\":\"Jordan Rimbey\",\"customerW\":209,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":2,\"flightId\":1,\"instructorId\":2,\"code\":\"CExp\",\"startTime\":\"2020-11-12 15:15:00\",\"fullName\":\"Check 1\",\"customerW\":190,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,1,'2020-11-12 14:46:58','2020-11-12 22:29:37'),(2,2,-1,NULL,NULL,NULL,0.00,6,NULL,'[{\"jumpId\":3,\"flightId\":2,\"instructorId\":3,\"code\":\"CExp\",\"startTime\":\"2020-11-12 15:25:00\",\"fullName\":\"Paragon Skydive\",\"customerW\":180,\"instructorName\":\"Ray\",\"instructorW\":240},{\"jumpId\":4,\"flightId\":2,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-12 15:25:00\",\"fullName\":\"Paragon Skydive\",\"customerW\":180,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,1,'2020-11-12 15:20:47','2020-11-12 22:29:44'),(3,1,4,NULL,NULL,NULL,0.00,2,NULL,'[{\"jumpId\":50,\"flightId\":3,\"instructorId\":2,\"code\":\"EExp\",\"startTime\":\"2020-11-14 08:11:00\",\"fullName\":\"Andrew Smith\",\"customerW\":160,\"instructorName\":\"Joe Peet\",\"instructorW\":240},{\"jumpId\":55,\"flightId\":3,\"instructorId\":1,\"code\":\"EExp\",\"startTime\":\"2020-11-14 08:28:00\",\"fullName\":\"Matthew Kearney\",\"customerW\":245,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-14 06:32:48','2020-11-14 16:33:13'),(4,2,4,NULL,NULL,'09:57:00',0.00,2,NULL,'[{\"jumpId\":46,\"flightId\":4,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-14 08:00:00\",\"fullName\":\"Thomas Hanlon\",\"customerW\":203,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":47,\"flightId\":4,\"instructorId\":2,\"code\":\"NS\",\"startTime\":\"2020-11-14 08:00:00\",\"fullName\":\"McKenzi Tabbert\",\"customerW\":130,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,2,'2020-11-14 06:32:58','2020-11-14 16:58:40'),(5,3,-1,NULL,NULL,NULL,0.00,2,NULL,'[{\"jumpId\":7,\"flightId\":5,\"instructorId\":1,\"code\":\"CExp\",\"startTime\":\"2020-11-14 09:00:00\",\"fullName\":\"Eric Ells\",\"customerW\":148,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-14 06:33:14','2020-11-14 17:24:46'),(6,4,-1,NULL,NULL,NULL,0.00,5,NULL,'[]',1,2,'2020-11-14 09:27:14','2020-11-14 17:24:54'),(7,5,-1,NULL,NULL,NULL,0.00,0,NULL,'[]',1,2,'2020-11-14 10:36:39','2020-11-14 17:37:39'),(8,1,4,NULL,NULL,NULL,0.00,6,NULL,'[{\"jumpId\":56,\"flightId\":8,\"instructorId\":2,\"code\":\"CExp\",\"startTime\":\"2020-11-15 09:55:13\",\"fullName\":\"Samantha Wild\",\"customerW\":141,\"instructorName\":\"Joe Peet\",\"instructorW\":240},{\"jumpId\":7,\"flightId\":8,\"instructorId\":1,\"code\":\"CExp\",\"startTime\":\"2020-11-15 10:04:28\",\"fullName\":\"Eric Ells\",\"customerW\":148,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-15 09:12:37','2020-11-15 21:23:19'),(9,2,4,NULL,NULL,NULL,0.00,0,NULL,'[{\"jumpId\":57,\"flightId\":9,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-15 11:00:00\",\"fullName\":\"Maria Rychkova\",\"customerW\":137,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":58,\"flightId\":9,\"instructorId\":2,\"code\":\"NS\",\"startTime\":\"2020-11-15 11:00:00\",\"fullName\":\"Joshua Applebaum\",\"customerW\":155,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,2,'2020-11-15 10:05:19','2020-11-15 21:23:24'),(10,3,4,NULL,NULL,NULL,0.00,0,NULL,'[{\"jumpId\":59,\"flightId\":10,\"instructorId\":1,\"code\":\"CExp\",\"startTime\":\"2020-11-15 12:36:08\",\"fullName\":\"Mike Echevarria\",\"customerW\":184,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":60,\"flightId\":10,\"instructorId\":2,\"code\":\"CExp\",\"startTime\":\"2020-11-15 12:36:23\",\"fullName\":\"Yakob Kassa\",\"customerW\":155,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,2,'2020-11-15 10:29:54','2020-11-15 21:23:31'),(11,4,4,NULL,NULL,NULL,0.00,2,NULL,'[{\"jumpId\":10,\"flightId\":11,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-15 09:57:50\",\"fullName\":\"Natasha Lewis\",\"customerW\":130,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":11,\"flightId\":11,\"instructorId\":2,\"code\":\"NS\",\"startTime\":\"2020-11-15 09:57:53\",\"fullName\":\"Miranda Jimenez\",\"customerW\":130,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,2,'2020-11-15 13:20:37','2020-11-15 21:23:36'),(12,5,4,NULL,NULL,NULL,0.00,2,NULL,'[{\"jumpId\":8,\"flightId\":12,\"instructorId\":2,\"code\":\"NS\",\"startTime\":\"2020-11-15 09:57:38\",\"fullName\":\"Gavin McElhennon\",\"customerW\":143,\"instructorName\":\"Joe Peet\",\"instructorW\":240},{\"jumpId\":9,\"flightId\":12,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-15 13:04:44\",\"fullName\":\"Matt Sandifer\",\"customerW\":131,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-15 13:23:26','2020-11-15 23:02:57'),(13,6,4,NULL,NULL,NULL,0.00,0,NULL,'[{\"jumpId\":13,\"flightId\":13,\"instructorId\":2,\"code\":\"NS\",\"startTime\":\"2020-11-15 13:06:22\",\"fullName\":\"Renee Tilley\",\"customerW\":150,\"instructorName\":\"Joe Peet\",\"instructorW\":240},{\"jumpId\":14,\"flightId\":13,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-15 13:06:32\",\"fullName\":\"Nevin Brittain\",\"customerW\":197,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-15 14:23:11','2020-11-16 00:01:43'),(14,7,4,NULL,NULL,NULL,0.00,0,NULL,'[{\"jumpId\":19,\"flightId\":14,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-15 16:00:00\",\"fullName\":\"Austin Riner\",\"customerW\":144,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,2,'2020-11-15 14:27:44','2020-11-16 00:01:55'),(15,1,1,NULL,NULL,NULL,0.00,2,NULL,'[{\"jumpId\":20,\"flightId\":15,\"instructorId\":1,\"code\":\"CExp\",\"startTime\":\"2020-11-16 14:00:00\",\"fullName\":\"Rajeshkumar Kalaimani\",\"customerW\":170,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":21,\"flightId\":15,\"instructorId\":3,\"code\":\"CExp\",\"startTime\":\"2020-11-16 14:00:00\",\"fullName\":\"Aiswarya Raghavan\",\"customerW\":119,\"instructorName\":\"Ray\",\"instructorW\":240}]',1,2,'2020-11-16 14:13:34','2020-11-16 14:13:34');
/*!40000 ALTER TABLE `flights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instructors`
--

DROP TABLE IF EXISTS `instructors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instructors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instructors`
--

LOCK TABLES `instructors` WRITE;
/*!40000 ALTER TABLE `instructors` DISABLE KEYS */;
INSERT INTO `instructors` (`id`, `name`, `weight`, `created_at`, `updated_at`) VALUES (1,'Khoa Nguyen',220.00,'2020-11-09 14:50:17','2020-11-09 14:50:17'),(2,'Joe Peet',240.00,'2020-11-09 14:50:35','2020-11-09 14:50:35'),(3,'Ray',240.00,'2020-11-12 22:24:15','2020-11-12 22:24:15');
/*!40000 ALTER TABLE `instructors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jump_types`
--

DROP TABLE IF EXISTS `jump_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jump_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `eventId` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jump_types`
--

LOCK TABLES `jump_types` WRITE;
/*!40000 ALTER TABLE `jump_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `jump_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jumps`
--

DROP TABLE IF EXISTS `jumps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jumps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status` tinyint NOT NULL DEFAULT '1',
  `overweight` double(8,2) DEFAULT NULL,
  `discount` double(8,2) NOT NULL DEFAULT '0.00',
  `tips` int NOT NULL DEFAULT '0',
  `total` int NOT NULL DEFAULT '0',
  `startTime` datetime NOT NULL,
  `productId` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `productName` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `bookingNumber` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `flight_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `instructor_id` bigint unsigned DEFAULT NULL,
  `agent_id` bigint unsigned DEFAULT NULL,
  `paymentMethod` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transport` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `creationAgent` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `group` tinyint NOT NULL DEFAULT '1',
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jumps_flight_id_foreign` (`flight_id`),
  KEY `jumps_customer_id_foreign` (`customer_id`),
  KEY `jumps_instructor_id_foreign` (`instructor_id`),
  KEY `jumps_agent_id_foreign` (`agent_id`),
  KEY `jumps_client_id_foreign` (`client_id`),
  CONSTRAINT `jumps_agent_id_foreign` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`),
  CONSTRAINT `jumps_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  CONSTRAINT `jumps_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `jumps_flight_id_foreign` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`id`),
  CONSTRAINT `jumps_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jumps`
--

LOCK TABLES `jumps` WRITE;
/*!40000 ALTER TABLE `jumps` DISABLE KEYS */;
INSERT INTO `jumps` (`id`, `status`, `overweight`, `discount`, `tips`, `total`, `startTime`, `productId`, `productName`, `code`, `price`, `bookingNumber`, `flight_id`, `customer_id`, `instructor_id`, `agent_id`, `paymentMethod`, `transport`, `creationAgent`, `notes`, `group`, `client_id`, `created_at`, `updated_at`) VALUES (1,1,NULL,0.00,0,0,'2020-11-13 13:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010162762848',NULL,120,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(2,0,NULL,0.00,0,0,'2020-11-13 13:00:00','41576UKPAU3172154EF57F','Naked Skydive 16,000ft - With Extreme Extras (No photos or Video)','NS+EE','598','1576011132409765',NULL,121,NULL,NULL,NULL,NULL,'Bookeo Login',NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 05:16:06'),(3,1,NULL,0.00,0,0,'2020-11-13 13:00:00','41576UKPAU3172154EF57F','Naked Skydive 16,000ft - With Extreme Extras (No photos or Video)','NS+EE','598','1576011132409765',NULL,122,NULL,NULL,NULL,NULL,'Bookeo Login',NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(4,2,0.00,0.00,0,0,'2020-11-14 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','897','1576010304930082',NULL,123,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 16:04:26'),(5,2,0.00,0.00,0,0,'2020-11-14 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','897','1576010304930082',NULL,124,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 16:03:27'),(6,2,0.00,0.00,0,0,'2020-11-14 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010304930082',NULL,125,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 18:05:49'),(7,3,0.00,0.00,0,0,'2020-11-15 10:04:28','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576011058172939',8,126,1,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 17:04:40'),(8,3,0.00,0.00,0,0,'2020-11-15 09:57:38','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010266231704',12,127,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:16:13'),(9,3,0.00,0.00,0,0,'2020-11-15 13:04:44','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010266231704',12,128,1,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:17:15'),(10,3,0.00,0.00,0,0,'2020-11-15 09:57:50','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010266231704',11,129,1,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:18:45'),(11,3,0.00,0.00,0,0,'2020-11-15 09:57:53','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010266231704',11,130,2,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:19:10'),(12,1,NULL,0.00,0,0,'2020-11-14 11:00:00','41576AUJFNW170FF7AC4FC','Extreme Experience 16,000ft','EExp','479','1576008033579142',NULL,131,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(13,3,0.00,0.00,0,0,'2020-11-15 13:06:22','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010278036737',13,132,2,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 21:14:47'),(14,3,0.00,0.00,0,0,'2020-11-15 13:06:32','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010278036737',13,133,1,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 21:22:55'),(15,0,NULL,0.00,0,0,'2020-11-14 11:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011115679118',NULL,134,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 17:29:07'),(16,0,NULL,0.00,0,0,'2020-11-14 11:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011115679118',NULL,135,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-14 17:29:59'),(17,0,NULL,0.00,0,0,'2020-11-15 09:59:54','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011132492371',NULL,136,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 20:55:34'),(18,1,NULL,0.00,0,0,'2020-11-14 12:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011132492371',NULL,137,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(19,3,0.00,0.00,0,0,'2020-11-15 16:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011137227145',14,138,1,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-15 22:43:56'),(20,3,0.00,0.00,0,0,'2020-11-16 14:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576009296906529',15,139,1,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-16 21:11:52'),(21,3,0.00,0.00,0,0,'2020-11-16 14:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576009296906529',15,140,3,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-16 21:13:22'),(22,1,NULL,0.00,0,0,'2020-11-18 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010238312689',NULL,141,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(23,1,NULL,0.00,0,0,'2020-11-18 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010238312689',NULL,142,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(24,1,NULL,0.00,0,0,'2020-11-19 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010092732147',NULL,143,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(25,1,NULL,0.00,0,0,'2020-11-19 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010092732147',NULL,144,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(26,1,NULL,0.00,0,0,'2020-11-20 12:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','1196','1576010108065320',NULL,145,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(27,1,NULL,0.00,0,0,'2020-11-20 12:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','1196','1576010108065320',NULL,146,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(28,1,NULL,0.00,0,0,'2020-11-20 12:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','1196','1576010108065320',NULL,147,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(29,1,NULL,0.00,0,0,'2020-11-20 12:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','1196','1576010108065320',NULL,148,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(30,1,NULL,0.00,0,0,'2020-11-21 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010212558125',NULL,149,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(31,1,NULL,0.00,0,0,'2020-11-21 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011103382737',NULL,150,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(32,1,NULL,0.00,0,0,'2020-11-23 10:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010098657943',NULL,151,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(33,1,NULL,0.00,0,0,'2020-11-23 10:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010098657943',NULL,152,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:54','2020-11-13 20:12:54'),(34,1,NULL,0.00,0,0,'2020-11-23 10:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011035295726',NULL,153,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(35,1,NULL,0.00,0,0,'2020-11-23 10:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011035295726',NULL,154,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(36,1,NULL,0.00,0,0,'2020-11-24 11:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576010103737443',NULL,155,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(37,1,NULL,0.00,0,0,'2020-11-24 11:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576010103737443',NULL,156,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(38,1,NULL,0.00,0,0,'2020-11-27 10:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010304900626',NULL,157,NULL,NULL,NULL,NULL,'Viator',NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(39,1,NULL,0.00,0,0,'2020-11-28 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010262392019',NULL,158,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(40,1,NULL,0.00,0,0,'2020-11-28 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576010262392019',NULL,159,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(41,1,NULL,0.00,0,0,'2020-11-28 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576008259224349',NULL,160,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(42,1,NULL,0.00,0,0,'2020-11-28 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576008259224349',NULL,161,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(43,1,NULL,0.00,0,0,'2020-12-07 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576009131592831',NULL,162,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(44,1,NULL,0.00,0,0,'2020-12-07 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576009131592831',NULL,163,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(45,1,NULL,0.00,0,0,'2020-12-10 09:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576010224510217',NULL,164,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 20:12:55','2020-11-13 20:12:55'),(46,1,0.00,0.00,0,0,'2020-11-14 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011147633724',4,165,1,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 21:40:48','2020-11-16 10:31:09'),(47,3,0.00,0.00,0,0,'2020-11-14 08:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011147633724',4,166,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 21:40:48','2020-11-14 15:32:56'),(48,1,NULL,0.00,0,0,'2020-12-08 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011144062355',NULL,167,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 02:36:48','2020-11-14 02:36:48'),(49,1,NULL,0.00,0,0,'2020-12-08 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011144062355',NULL,168,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 02:36:48','2020-11-14 02:36:48'),(50,3,0.00,0.00,0,0,'2020-11-14 08:11:00','','','EExp','479','',3,169,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:12:40','2020-11-14 15:16:14'),(51,2,0.00,0.00,0,0,'2020-11-14 08:11:00','','','EExp','479','',NULL,170,NULL,NULL,'CC',NULL,NULL,'jj',1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:12:40','2020-11-14 15:17:09'),(52,0,0.00,0.00,0,0,'2020-11-14 08:13:00','','','EExp','479','',NULL,171,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:13:16','2020-11-14 15:24:30'),(53,0,0.00,0.00,0,0,'2020-11-14 08:13:00','','','EExp','479','',NULL,172,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:13:33','2020-11-14 15:24:33'),(54,0,60.00,0.00,0,0,'2020-11-14 08:13:00','','','EExp','479','',NULL,173,NULL,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:14:05','2020-11-14 15:24:35'),(55,3,60.00,0.00,0,0,'2020-11-14 08:28:00','','','EExp','479','',3,174,1,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 15:30:02','2020-11-14 15:30:38'),(56,3,0.00,0.00,0,0,'2020-11-15 09:55:13','','','CExp','439','',8,175,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 17:08:46','2020-11-15 09:55:13'),(57,3,0.00,0.00,0,0,'2020-11-15 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011143139235',9,176,1,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 14:16:48','2020-11-15 17:14:06'),(58,3,0.00,0.00,0,0,'2020-11-15 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011143139235',9,177,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-14 14:16:48','2020-11-15 17:13:53'),(59,3,0.00,0.00,0,0,'2020-11-15 12:36:08','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576011158245321',10,178,1,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 00:20:48','2020-11-15 19:38:24'),(60,3,0.00,0.00,0,0,'2020-11-15 12:36:23','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576011158245321',10,179,2,NULL,'CC',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 00:20:48','2020-11-15 19:39:45'),(61,1,NULL,0.00,0,0,'2020-11-26 09:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011152529336',NULL,180,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 11:18:49','2020-11-15 11:18:49'),(62,1,NULL,0.00,0,0,'2020-11-26 09:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011152529336',NULL,181,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 11:18:49','2020-11-15 11:18:49'),(63,1,NULL,0.00,0,0,'2021-01-05 08:00:00','41576ET7WMC17107FD40A2','16,000 Skydive with Air Transport from Phoenix','NS+ATPH','1116','1576011158247696',NULL,182,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 12:34:48','2020-11-15 12:34:48'),(64,1,NULL,0.00,0,0,'2021-01-05 08:00:00','41576ET7WMC17107FD40A2','16,000 Skydive with Air Transport from Phoenix','NS+ATPH','1116','1576011158247696',NULL,183,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-15 12:34:48','2020-11-15 12:34:48'),(65,1,NULL,0.00,0,0,'2020-11-21 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011161608937',NULL,184,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 11:52:48','2020-11-16 11:52:48'),(66,1,NULL,0.00,0,0,'2020-11-21 11:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','598','1576011161608937',NULL,185,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 11:52:48','2020-11-16 11:52:48'),(67,1,NULL,0.00,0,0,'2020-12-01 13:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011161095053',NULL,186,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 12:58:48','2020-11-16 12:58:48'),(68,1,NULL,0.00,0,0,'2020-12-01 13:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011161095053',NULL,187,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 12:58:48','2020-11-16 12:58:48'),(69,1,NULL,0.00,0,0,'2020-11-17 08:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','439','1576011175655070',NULL,188,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-16 17:14:49','2020-11-16 17:14:49');
/*!40000 ALTER TABLE `jumps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loads`
--

DROP TABLE IF EXISTS `loads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` int NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `booked_time` time DEFAULT NULL,
  `departed_time` time DEFAULT NULL,
  `land_time` time DEFAULT NULL,
  `total_weight` double(8,2) NOT NULL DEFAULT '0.00',
  `canopies` int NOT NULL DEFAULT '0',
  `notes` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plain_id` bigint unsigned DEFAULT NULL,
  `pilot_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `loads_plain_id_foreign` (`plain_id`),
  KEY `loads_pilot_id_foreign` (`pilot_id`),
  CONSTRAINT `loads_pilot_id_foreign` FOREIGN KEY (`pilot_id`) REFERENCES `pilots` (`id`),
  CONSTRAINT `loads_plain_id_foreign` FOREIGN KEY (`plain_id`) REFERENCES `plains` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loads`
--

LOCK TABLES `loads` WRITE;
/*!40000 ALTER TABLE `loads` DISABLE KEYS */;
/*!40000 ALTER TABLE `loads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `merches`
--

DROP TABLE IF EXISTS `merches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `merches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double(8,2) NOT NULL DEFAULT '0.00',
  `m_l` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `colour` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int NOT NULL DEFAULT '0',
  `category` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'merch',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `merches`
--

LOCK TABLES `merches` WRITE;
/*!40000 ALTER TABLE `merches` DISABLE KEYS */;
INSERT INTO `merches` (`id`, `name`, `price`, `m_l`, `colour`, `size`, `qty`, `category`, `created_at`, `updated_at`) VALUES (1,'PARAGON Light Blue Hoodie UNISEX X-SMALL',38.00,'Men','Light Blue',NULL,0,'merch','2020-11-12 21:27:59','2020-11-12 21:27:59'),(2,'PARAGON Light Blue Hoodie UNISEX - SMALL',38.00,'Men','Light Blue','S',0,'merch','2020-11-12 21:28:41','2020-11-12 21:28:41'),(3,'PARAGON Light Blue Hoodie UNISEX MEDIUM',38.00,'Men','Light Blue','M',0,'merch','2020-11-12 21:30:30','2020-11-12 21:30:30'),(4,'PARAGON Light Blue Hoodie UNISEX LARGE',38.00,'Men','Light Blue','L',0,'merch','2020-11-12 21:31:51','2020-11-12 21:31:51'),(5,'PARAGON Light Blue Hoodie UNISEX X-LARGE',38.00,'Men','Light Blue','XL',0,'merch','2020-11-12 21:32:59','2020-11-12 21:32:59'),(6,'PARAGON Light Blue Hoodie UNISEX XX-LARGE',38.00,NULL,'Light Blue','XXL',0,'merch','2020-11-12 21:33:32','2020-11-12 21:33:32'),(7,'PARAGON Dark Blue Hoodie UNISEX X-SMALL',38.00,NULL,'Blue','XS',0,'merch','2020-11-12 21:34:48','2020-11-12 21:34:48'),(8,'PARAGON Dark Blue Hoodie UNISEX SMALL',38.00,NULL,'Blue','S',0,'merch','2020-11-12 21:35:13','2020-11-12 21:35:13'),(9,'PARAGON Dark Blue Hoodie UNISEX MEDIUM',38.00,NULL,'Blue','M',0,'merch','2020-11-12 21:38:21','2020-11-12 21:38:21'),(10,'PARAGON Dark Blue Hoodie UNISEX LARGE',38.00,NULL,'Blue','L',0,'merch','2020-11-12 21:39:04','2020-11-12 21:39:04'),(11,'PARAGON Dark Blue Hoodie UNISEX X-LARGE',38.00,NULL,'Blue','XL',0,'merch','2020-11-12 21:39:40','2020-11-12 21:39:40'),(12,'PARAGON Dark Blue Hoodie UNISEX XX-LARGE',38.00,NULL,'Blue','XXL',0,'merch','2020-11-12 21:40:29','2020-11-12 21:40:29'),(13,'PARAGON Tee WOMENS Turquoise X-SMALL',20.00,'Ladies','Turquoise','XS',0,'merch','2020-11-12 21:42:46','2020-11-12 21:42:46'),(14,'PARAGON Tee WOMENS Turquoise SMALL',20.00,'Ladies','Turquoise','S',0,'merch','2020-11-12 21:43:23','2020-11-12 21:43:23'),(15,'PARAGON Tee WOMENS Turquoise MEDIUM',20.00,'Ladies','Turquoise','M',0,'merch','2020-11-12 21:43:56','2020-11-12 21:43:56'),(16,'PARAGON Tee WOMENS Turquoise LARGE',20.00,'Ladies','Turquoise','L',0,'merch','2020-11-12 21:44:37','2020-11-12 21:44:37'),(17,'PARAGON Tee WOMENS Turquoise X-LARGE',20.00,'Ladies','Turquoise','XL',0,'merch','2020-11-12 21:45:08','2020-11-12 21:45:08'),(18,'PARAGON Tee WOMENS Black X-SMALL',20.00,'Ladies','Black','XS',0,'merch','2020-11-12 21:45:58','2020-11-12 21:45:58'),(19,'PARAGON Tee WOMENS Black SMALL',20.00,'Ladies','Black','S',0,'merch','2020-11-12 21:46:30','2020-11-12 21:46:30'),(20,'PARAGON Tee WOMENS Black MEDIUM',20.00,'Ladies','Black','M',0,'merch','2020-11-12 21:46:54','2020-11-12 21:46:54'),(21,'PARAGON Tee WOMENS Black LARGE',20.00,'Ladies','Black','L',0,'merch','2020-11-12 21:47:20','2020-11-12 21:47:20'),(22,'PARAGON Tee WOMENS Black X-LARGE',20.00,'Ladies','Black','XL',0,'merch','2020-11-12 21:47:57','2020-11-12 21:47:57'),(23,'PARAGON Tee WOMENS White X-SMALL',20.00,'Ladies','White','XS',0,'merch','2020-11-12 21:48:21','2020-11-12 21:48:21'),(24,'PARAGON Tee WOMENS White SMALL',20.00,'Ladies','White','S',0,'merch','2020-11-12 21:48:42','2020-11-12 21:48:42'),(25,'PARAGON Tee WOMENS White MEDIUM',20.00,'Ladies','White','M',0,'merch','2020-11-12 21:49:13','2020-11-12 21:49:13'),(26,'PARAGON Tee WOMENS White LARGE',20.00,'Ladies','White','L',0,'merch','2020-11-12 21:49:47','2020-11-12 21:49:47'),(27,'PARAGON Tee WOMENS White X-LARGE',20.00,'Ladies','White','XL',0,'merch','2020-11-12 21:50:10','2020-11-12 21:50:10'),(28,'PARAGON Tee WOMENS Light Blue X-SMALL',20.00,'Ladies','Light Blue','XS',0,'merch','2020-11-12 21:50:44','2020-11-12 21:50:44'),(29,'PARAGON Tee WOMENS Light Blue SMALL',20.00,'Ladies','Light Blue','S',0,'merch','2020-11-12 21:51:11','2020-11-12 21:51:11'),(30,'PARAGON Tee WOMENS Light Blue MEDIUM',20.00,'Ladies','Light Blue','M',0,'merch','2020-11-12 21:51:40','2020-11-12 21:51:40'),(31,'PARAGON Tee WOMENS Light Blue LARGE',20.00,'Ladies','Light Blue','L',0,'merch','2020-11-12 21:52:06','2020-11-12 21:52:06'),(32,'PARAGON Tee WOMENS Light Blue X-LARGE',20.00,'Ladies','Light Blue','XL',0,'merch','2020-11-12 21:52:45','2020-11-12 21:52:45'),(33,'PARAGON Tee UNISEX Dark Blue X-SMALL',20.00,NULL,'Blue','XS',0,'merch','2020-11-12 21:54:29','2020-11-12 21:54:29'),(34,'PARAGON Tee UNISEX Dark Blue SMALL',20.00,NULL,'Blue','S',0,'merch','2020-11-12 21:55:16','2020-11-12 21:55:16'),(35,'PARAGON Tee UNISEX Dark Blue MEDIUM',20.00,NULL,'Blue','M',0,'merch','2020-11-12 21:55:42','2020-11-12 21:55:42'),(36,'PARAGON Tee Dark Blue LARGE',20.00,NULL,'Blue','L',0,'merch','2020-11-12 21:56:11','2020-11-12 21:56:11'),(37,'PARAGON Tee UNISEX Dark Blue X-LARGE',20.00,NULL,'Blue','XL',0,'merch','2020-11-12 21:56:37','2020-11-12 21:56:37'),(38,'PARAGON Tee UNISEX Light Blue X-SMALL',20.00,NULL,'Light Blue','XS',0,'merch','2020-11-12 21:59:02','2020-11-12 21:59:02'),(39,'PARAGON Tee UNISEX Light Blue SMALL',20.00,NULL,'Light Blue','S',0,'merch','2020-11-12 21:59:54','2020-11-12 21:59:54'),(40,'PARAGON Tee UNISEX Light Blue MEDIUM',20.00,NULL,'Light Blue','M',0,'merch','2020-11-12 22:00:21','2020-11-12 22:00:21'),(41,'PARAGON Tee UNISEX Light Blue LARGE',20.00,NULL,'Light Blue','L',0,'merch','2020-11-12 22:00:47','2020-11-12 22:00:47'),(42,'PARAGON Tee UNISEX Light Blue LARGE',20.00,NULL,'Light Blue','L',0,'merch','2020-11-12 22:01:17','2020-11-12 22:01:17'),(43,'PARAGON Tee UNISEX Light Blue X-LARGE',20.00,NULL,'Light Blue','XL',0,'merch','2020-11-12 22:01:46','2020-11-12 22:01:46'),(44,'PARAGON Tee UNISEX Heather Gray X-SMALL',20.00,NULL,'Gray','XS',0,'merch','2020-11-12 22:02:31','2020-11-12 22:02:31'),(45,'PARAGON Tee UNISEX Heather Gray SMALL',20.00,NULL,'Gray','S',0,'merch','2020-11-12 22:03:08','2020-11-12 22:03:08'),(46,'PARAGON Tee UNISEX Heather Gray MEDIUM',20.00,NULL,'Gray','M',0,'merch','2020-11-12 22:03:32','2020-11-12 22:03:32'),(47,'PARAGON Tee UNISEX Heather Gray LARGE',20.00,NULL,'Gray','L',0,'merch','2020-11-12 22:03:54','2020-11-12 22:03:54'),(48,'PARAGON Tee UNISEX Heather Gray X-LARGE',20.00,NULL,'Gray','XL',0,'merch','2020-11-12 22:04:19','2020-11-12 22:04:19'),(49,'PARAGON Tee UNISEX Heather Gray XX-LARGE',20.00,NULL,'Gray','XXL',0,'merch','2020-11-12 22:05:05','2020-11-12 22:05:05'),(50,'PARAGON Tee UNISEX Black X-SMALL',20.00,NULL,'Black','XS',0,'merch','2020-11-12 22:05:35','2020-11-12 22:05:35'),(51,'PARAGON Tee UNISEX Tee Black SMALL',20.00,NULL,'Black','S',0,'merch','2020-11-12 22:05:56','2020-11-12 22:05:56'),(52,'PARAGON Tee UNISEX Black MEDIUM',20.00,NULL,'Black','M',0,'merch','2020-11-12 22:06:21','2020-11-12 22:06:21'),(53,'PARAGON Tee UNISEX Black LARGE',20.00,NULL,'Black','L',0,'merch','2020-11-12 22:06:45','2020-11-12 22:06:45'),(54,'PARAGON Tee UNISEX Black X-LARGE',20.00,NULL,'Black','XL',0,'merch','2020-11-12 22:07:20','2020-11-12 22:07:20'),(55,'Photo Package',99.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:07:44','2020-11-12 22:07:44'),(56,'PARAGON Tee UNISEX Black XX-LARGE',20.00,NULL,'Black','XXL',0,'merch','2020-11-12 22:07:51','2020-11-12 22:07:51'),(57,'Video Package',99.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:08:01','2020-11-12 22:08:01'),(58,'PARAGON Tee UNISEX White X-SMALL',20.00,NULL,'White','XS',0,'merch','2020-11-12 22:08:22','2020-11-12 22:08:22'),(59,'PARAGON Tee UNISEX White SMALL',20.00,NULL,'White','S',0,'merch','2020-11-12 22:08:39','2020-11-12 22:08:39'),(60,'Local Skydive (No Photos and Videos)',-99.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:08:45','2020-11-12 22:08:45'),(61,'PARAGON Tee UNISEX White MEDIUM',20.00,NULL,'White','M',0,'merch','2020-11-12 22:09:03','2020-11-12 22:09:03'),(62,'Local Skydive With photos and Video',-20.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:09:06','2020-11-12 22:09:06'),(63,'PARAGON Tee UNISEX White LARGE',20.00,NULL,'White','L',0,'merch','2020-11-12 22:09:23','2020-11-12 22:09:23'),(64,'PARAGON Tee UNISEX White X-LARGE',20.00,NULL,'White','XL',0,'merch','2020-11-12 22:09:49','2020-11-12 22:09:49'),(65,'PARAGON Tee UNISEX White X-LARGE',20.00,NULL,'White','XL',0,'merch','2020-11-12 22:09:52','2020-11-12 22:09:52'),(66,'Late Fee',50.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:10:19','2020-11-12 22:10:19'),(67,'PARAGON Tee UNISEX White X-LARGE',20.00,NULL,'White','XL',0,'merch','2020-11-12 22:10:33','2020-11-12 22:10:33'),(68,'PARAGON Tee UNISEX White XX-LARGE',20.00,NULL,'White','XXL',0,'merch','2020-11-12 22:10:54','2020-11-12 22:10:54'),(69,'PARAGON Tee UNISEX Black X-SMALL',20.00,NULL,'Black','XS',0,'merch','2020-11-12 22:11:13','2020-11-12 22:11:13'),(70,'Military Discount',-20.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:11:19','2020-11-12 22:11:19'),(71,'Group Discount 4 or more',-25.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:11:37','2020-11-12 22:11:37'),(72,'PARAGON Tee UNISEX Black SMALL',20.00,NULL,'Black','S',0,'merch','2020-11-12 22:11:37','2020-11-12 22:11:37'),(73,'PARAGON Tee UNISEX Black MEDIUM',20.00,NULL,'Black','M',0,'merch','2020-11-12 22:12:04','2020-11-12 22:12:04'),(74,'Returning Customer',-100.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:12:26','2020-11-12 22:12:26'),(75,'PARAGON Tee UNISEX Black LARGE',20.00,NULL,'Black','L',0,'merch','2020-11-12 22:12:26','2020-11-12 22:12:26'),(76,'PARAGON Tee UNISEX Black X-LARGE',20.00,NULL,'Black','XL',0,'merch','2020-11-12 22:12:56','2020-11-12 22:12:56'),(77,'PARAGON Tee UNISEX Black XX-LARGE',20.00,NULL,'Black','XXL',0,'merch','2020-11-12 22:13:16','2020-11-12 22:13:16'),(78,'Group Discount 8 or more',-35.00,NULL,NULL,NULL,0,'addons','2020-11-12 22:13:49','2020-11-12 22:13:49'),(79,'SKYDIVE THE GRAND CANYON Original Sticker',5.00,NULL,NULL,NULL,180,'merch','2020-11-12 22:15:03','2020-11-12 22:15:03'),(80,'PARAGON Chapstick',2.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:15:48','2020-11-12 22:15:48'),(81,'PARAGON Blue Carabiner Keychain',3.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:16:13','2020-11-12 22:16:13'),(82,'PARAGON Shades',10.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:17:06','2020-11-12 22:17:06'),(83,'SKYDIVE THE GRAND CANYON Goggles',18.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:19:14','2020-11-12 22:19:14'),(84,'PINK Goggles',16.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:19:29','2020-11-12 22:19:29'),(85,'White Goggles',16.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:19:42','2020-11-12 22:19:42'),(86,'GREEN Goggles',16.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:19:55','2020-11-12 22:19:55'),(87,'BLACK Goggles',16.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:20:14','2020-11-12 22:20:14'),(88,'CLEAR Goggles',15.00,NULL,NULL,NULL,0,'merch','2020-11-12 22:21:02','2020-11-12 22:21:02'),(89,'SGC Tee WOMENS Turquoise MEDIUM',20.00,'Ladies','Turquoise','M',0,'merch','2020-11-12 22:25:04','2020-11-12 22:25:04'),(90,'SGC Tee WOMENS Turquoise LARGE',20.00,'Ladies','Turquoise','L',0,'merch','2020-11-12 22:25:39','2020-11-12 22:25:39'),(91,'SGC Tee WOMENS Turquoise X-LARGE',20.00,'Ladies','Turquoise','XL',0,'merch','2020-11-12 22:26:06','2020-11-12 22:26:06'),(92,'SGC Tee WOMENS Turquoise XX-LARGE',20.00,'Ladies','Turquoise','XXL',0,'merch','2020-11-12 22:26:30','2020-11-12 22:26:30'),(93,'SGC Tee WOMENS Turquoise XXX-LARGE',20.00,'Ladies','Turquoise','XXXL',0,'merch','2020-11-12 22:27:14','2020-11-12 22:27:14'),(94,'SGC Sweatshirt UNISEX Gray SMALL',33.00,NULL,'Gray','S',0,'merch','2020-11-12 22:39:00','2020-11-12 22:39:00'),(95,'SGC Sweatshirt UNISEX Gray MEDIUM',33.00,NULL,'Gray','M',0,'merch','2020-11-12 22:39:30','2020-11-12 22:39:30'),(96,'SGC Sweatshirt UNISEX Gray LARGE',33.00,NULL,'Gray','L',0,'merch','2020-11-12 22:39:52','2020-11-12 22:39:52'),(97,'SGC Sweatshirt UNISEX Gray X-LARGE',33.00,NULL,'Gray','XL',0,'merch','2020-11-12 22:40:17','2020-11-12 22:40:17'),(98,'SGC Sweatshirt UNISEX Black SMALL',33.00,NULL,'Black','S',0,'merch','2020-11-12 22:40:49','2020-11-12 22:40:49'),(99,'SGC Sweatshirt UNISEX Black MEDIUM',33.00,NULL,'Black','M',0,'merch','2020-11-12 22:41:11','2020-11-12 22:41:11'),(100,'SGC Sweatshirt UNISEX Black LARGE',33.00,NULL,'Black','L',0,'merch','2020-11-12 22:41:32','2020-11-12 22:41:32'),(101,'SGC Sweatshirt UNISEX Black X-LARGE',33.00,NULL,'Black','XL',0,'merch','2020-11-12 22:41:53','2020-11-12 22:41:53'),(102,'SGC Sweatshirt UNISEX Blue SMALL',33.00,NULL,'Blue','S',0,'merch','2020-11-12 22:42:19','2020-11-12 22:42:19'),(103,'SGC Sweatshirt UNISEX Blue MEDIUM',33.00,NULL,'Blue','M',0,'merch','2020-11-12 22:42:41','2020-11-12 22:42:41'),(104,'SGC Sweatshirt UNISEX Blue LARGE',33.00,NULL,'Blue','L',0,'merch','2020-11-12 22:43:08','2020-11-12 22:43:08'),(105,'SGC Sweatshirt UNISEX Blue X-LARGE',33.00,NULL,'Blue','XL',0,'merch','2020-11-12 22:43:35','2020-11-12 22:43:35'),(106,'SGC BALLCAP UNISEX Blue',15.00,NULL,'Blue',NULL,0,'merch','2020-11-12 22:49:05','2020-11-12 22:49:05'),(107,'SGC BALLCAP UNISEX Black',15.00,NULL,'Black',NULL,0,'merch','2020-11-12 22:49:24','2020-11-12 22:49:24'),(108,'SGC Long Sleeved Tee UNISEX White SMALL',28.00,NULL,'White','S',0,'merch','2020-11-12 22:54:38','2020-11-12 22:54:38'),(109,'SGC Long Sleeved Tee UNISEX White MEDIUM',28.00,NULL,'White','M',0,'merch','2020-11-12 22:55:09','2020-11-12 22:55:09'),(110,'SGC Long Sleeved Tee UNISEX White LARGE',28.00,NULL,'White','L',0,'merch','2020-11-12 22:55:32','2020-11-12 22:55:32'),(111,'SGC Long Sleeved Tee UNISEX White X-LARGE',28.00,NULL,'White','XL',0,'merch','2020-11-12 22:56:02','2020-11-12 22:56:02'),(112,'SGC Long Sleeved Tee UNISEX Gray SMALL',28.00,NULL,'Gray','S',0,'merch','2020-11-12 22:56:44','2020-11-12 22:56:44'),(113,'SGC Long Sleeved Tee UNISEX Gray MEDIUM',28.00,NULL,'Gray','M',0,'merch','2020-11-12 22:57:13','2020-11-12 22:57:13'),(114,'SGC Long Sleeved Tee UNISEX Gray LARGE',28.00,NULL,'Gray','L',0,'merch','2020-11-12 22:57:38','2020-11-12 22:57:38'),(115,'SGC Long Sleeved Tee UNISEX Gray X-LARGE',28.00,NULL,'Gray','XL',0,'merch','2020-11-12 22:58:03','2020-11-12 22:58:03'),(116,'SGC Beanie UNISEX Gray',15.00,NULL,'Gray',NULL,0,'merch','2020-11-12 22:59:15','2020-11-12 22:59:15'),(117,'SGC Beanie UNISEX Black',15.00,NULL,'Black',NULL,0,'merch','2020-11-12 22:59:30','2020-11-12 22:59:30'),(118,'SGC Neck Gaiter UNISEX Gray',8.00,NULL,'Gray',NULL,0,'merch','2020-11-12 23:01:16','2020-11-12 23:01:16'),(119,'SGC Neck Gaiter UNISEX Black',8.00,NULL,'Black',NULL,0,'merch','2020-11-12 23:01:33','2020-11-12 23:01:33'),(120,'WATER',1.00,NULL,NULL,NULL,0,'merch','2020-11-12 23:02:09','2020-11-12 23:02:09');
/*!40000 ALTER TABLE `merches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2013_10_25_054520_create_clients_table',1),(2,'2014_10_12_000000_create_users_table',1),(3,'2014_10_12_100000_create_password_resets_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2020_07_22_031057_create_pilots_table',1),(6,'2020_07_22_031118_create_plains_table',1),(7,'2020_07_22_031128_create_loads_table',1),(8,'2020_07_22_212223_create_merches_table',1),(9,'2020_07_22_212255_create_addons_table',1),(10,'2020_07_23_024703_create_flights_table',1),(11,'2020_07_23_181630_create_jump_types_table',1),(12,'2020_07_23_184631_create_agents_table',1),(13,'2020_07_23_184644_create_customers_table',1),(14,'2020_07_23_184655_create_instructors_table',1),(15,'2020_07_23_194719_create_jumps_table',1),(16,'2020_09_18_212145_create_customer_merch_table',1),(17,'2020_10_26_012549_create_products_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pilots`
--

DROP TABLE IF EXISTS `pilots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pilots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pilots`
--

LOCK TABLES `pilots` WRITE;
/*!40000 ALTER TABLE `pilots` DISABLE KEYS */;
INSERT INTO `pilots` (`id`, `name`, `weight`, `created_at`, `updated_at`) VALUES (1,'Andy',180.00,'2020-11-09 14:49:44','2020-11-09 14:49:44'),(2,'Josh Lipton',180.00,'2020-11-14 13:32:30','2020-11-14 13:32:30');
/*!40000 ALTER TABLE `pilots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plains`
--

DROP TABLE IF EXISTS `plains`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plains` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `spots` int NOT NULL DEFAULT '3',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plains`
--

LOCK TABLES `plains` WRITE;
/*!40000 ALTER TABLE `plains` DISABLE KEYS */;
INSERT INTO `plains` (`id`, `name`, `spots`, `created_at`, `updated_at`) VALUES (1,'Jump11 29011',6,'2020-11-09 14:51:11','2020-11-09 14:51:11');
/*!40000 ALTER TABLE `plains` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `productId` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `productCode` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int NOT NULL,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_client_id_foreign` (`client_id`),
  CONSTRAINT `products_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` (`id`, `name`, `description`, `productId`, `productCode`, `price`, `code`, `client_id`, `created_at`, `updated_at`) VALUES (1,'Naked Skydive 16,000ft','','415766E3UU4170EA379855','415766E3UU4170EA379855',299,'NS','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:47:34'),(2,'Canyon Experience 16,000ft','','41576MTEAHF170FEB1C95C','41576MTEAHF170FEB1C95C',439,'CExp','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:47:41'),(3,'Extreme Experience 16,000ft','','41576AUJFNW170FF7AC4FC','41576AUJFNW170FF7AC4FC',479,'EExp','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:47:47'),(4,'Naked Skydive 16,000ft - With Extreme Extras (No photos or Video)','','41576UKPAU3172154EF57F','41576UKPAU3172154EF57F',299,'NS+EE','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:50:01'),(5,'16,000ft Skydive with Coach Bus tour from Las Vegas','','41576PMPYTY170F4DDBDFD','41576PMPYTY170F4DDBDFD',119,'NS+LVBT','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:50:16'),(6,'16,000ft Skydive with Luxury Bus tour from Las Vegas','','4157663WNPW17107F68C73','4157663WNPW17107F68C73',209,'NS+LVLT','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:50:26'),(7,'16,000ft Skydive with Air Transport from Las Vegas','','41576TREWCE170FE7C4725','41576TREWCE170FE7C4725',369,'NS+LVAT','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:50:41'),(8,'16,000 Skydive with Air Transport from Phoenix','','41576ET7WMC17107FD40A2','41576ET7WMC17107FD40A2',259,'NS+ATPH','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:46:35','2020-11-12 21:50:55');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_client_id_foreign` (`client_id`),
  CONSTRAINT `users_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `client_id`, `created_at`, `updated_at`) VALUES (1,'Jason','jason@skydivegc.com',NULL,'$2y$10$Z/ALIrltSzl6uHQoOZV/ROQQenVSUnfSfTJs56isR6Pr6NsxuatHG','sAoVXZk1joxtlSEpfyy7gYVrDcW3I7uN8ESaqsMSnRtEIKjnIXcoaElE0tl8','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-08 00:45:40','2020-11-08 00:45:40');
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

-- Dump completed on 2020-11-17  1:59:53
