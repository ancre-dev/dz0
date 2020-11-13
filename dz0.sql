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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bills`
--

LOCK TABLES `bills` WRITE;
/*!40000 ALTER TABLE `bills` DISABLE KEYS */;
INSERT INTO `bills` (`id`, `customer_id`, `merch_id`, `created_at`, `updated_at`) VALUES (1,22,0,NULL,NULL),(2,23,60,NULL,NULL),(3,24,66,NULL,NULL),(4,24,60,NULL,NULL),(5,24,71,NULL,NULL),(6,25,54,NULL,NULL);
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
  `jump` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_client_id_foreign` (`client_id`),
  CONSTRAINT `customers_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` (`id`, `fullName`, `emailAddress`, `IDnumber`, `dateOfBirth`, `gender`, `weight`, `height`, `address1`, `city`, `state`, `postcode`, `countryCode`, `phoneNumber`, `jump`, `client_id`, `created_at`, `updated_at`) VALUES (21,'Jordan Rimbey','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'',NULL,'','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:41:57','2020-11-12 21:41:57'),(22,'Jordan Rimbey','jason@glowfast.com',NULL,'2001-02-22','Male',209.00,NULL,'5245 East Thomas st','phoenix','AZ','85018','United States','9282249661','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 21:47:56','2020-11-12 22:03:21'),(23,'Check 1','jason@glowfast.com',NULL,'2003-06-06','Male',190.00,NULL,'1435 east woodland ranch road.','valle','Arizona','86046','United States','9282249661','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:17:29','2020-11-12 22:17:29'),(24,'Paragon Skydive','jason@paragon-skydive.com',NULL,'1983-03-12','Male',180.00,'0','3551 Airport Rd, Grand Canyon Village, AZ 86023, USA','Grand Canyon Village','AZ','86023','United States','9282249661','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:25:59','2020-11-12 22:25:59'),(25,'Paragon Skydive','jason@paragon-skydive.com',NULL,'1983-03-12','Male',180.00,'0','3551 Airport Rd, Grand Canyon Village, AZ 86023, USA','Grand Canyon Village','AZ','86023','United States','9282249661','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:26:46','2020-11-12 22:26:46'),(26,'Marco Santini','masr1972@yahoo.com',NULL,'1972-12-03','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4802287676','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 00:16:48','2020-11-13 00:16:48'),(27,'Austin Riner','ajthe2001@gmail.com',NULL,'2001-11-20','unknown',NULL,NULL,NULL,NULL,NULL,NULL,'US','4703024244','','5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-13 01:42:48','2020-11-13 01:42:48');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `flights`
--

LOCK TABLES `flights` WRITE;
/*!40000 ALTER TABLE `flights` DISABLE KEYS */;
INSERT INTO `flights` (`id`, `number`, `status`, `booked_time`, `departed_time`, `land_time`, `total_weight`, `canopies`, `notes`, `assigned_jumps`, `plain_id`, `pilot_id`, `created_at`, `updated_at`) VALUES (1,1,-1,NULL,NULL,NULL,0.00,7,NULL,'[{\"jumpId\":1,\"flightId\":1,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-12 15:00:00\",\"fullName\":\"Jordan Rimbey\",\"customerW\":209,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220},{\"jumpId\":2,\"flightId\":1,\"instructorId\":2,\"code\":\"CExp\",\"startTime\":\"2020-11-12 15:15:00\",\"fullName\":\"Check 1\",\"customerW\":190,\"instructorName\":\"Joe Peet\",\"instructorW\":240}]',1,1,'2020-11-12 14:46:58','2020-11-12 22:29:37'),(2,2,-1,NULL,NULL,NULL,0.00,6,NULL,'[{\"jumpId\":3,\"flightId\":2,\"instructorId\":3,\"code\":\"CExp\",\"startTime\":\"2020-11-12 15:25:00\",\"fullName\":\"Paragon Skydive\",\"customerW\":180,\"instructorName\":\"Ray\",\"instructorW\":240},{\"jumpId\":4,\"flightId\":2,\"instructorId\":1,\"code\":\"NS\",\"startTime\":\"2020-11-12 15:25:00\",\"fullName\":\"Paragon Skydive\",\"customerW\":180,\"instructorName\":\"Khoa Nguyen\",\"instructorW\":220}]',1,1,'2020-11-12 15:20:47','2020-11-12 22:29:44');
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
  `transportStatus` tinyint NOT NULL DEFAULT '1',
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jumps`
--

LOCK TABLES `jumps` WRITE;
/*!40000 ALTER TABLE `jumps` DISABLE KEYS */;
INSERT INTO `jumps` (`id`, `status`, `overweight`, `discount`, `tips`, `total`, `startTime`, `productId`, `productName`, `code`, `price`, `bookingNumber`, `flight_id`, `customer_id`, `instructor_id`, `agent_id`, `paymentMethod`, `transport`, `creationAgent`, `notes`, `transportStatus`, `client_id`, `created_at`, `updated_at`) VALUES (1,3,0.00,0.00,0,0,'2020-11-12 15:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011053910801',1,22,1,NULL,'Cash',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 14:47:56','2020-11-12 22:03:21'),(2,3,0.00,1.00,0,0,'2020-11-12 15:15:00','','','CExp','439','',1,23,2,NULL,'Cash',NULL,NULL,'j',1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:17:29','2020-11-12 22:19:08'),(3,3,0.00,0.00,0,0,'2020-11-12 15:25:00','','','CExp','439','',2,24,3,NULL,'Cash',NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:25:59','2020-11-12 22:28:24'),(4,3,0.00,0.00,0,0,'2020-11-12 15:25:00','','','NS','439','',2,25,1,NULL,'Cash','Self Drive',NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 22:26:46','2020-11-12 22:28:47'),(5,1,NULL,0.00,0,0,'2020-11-14 12:00:00','41576MTEAHF170FEB1C95C','Canyon Experience 16,000ft','CExp','878','1576011132492371',NULL,26,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 17:16:48','2020-11-12 17:16:48'),(6,1,NULL,0.00,0,0,'2020-11-15 16:00:00','415766E3UU4170EA379855','Naked Skydive 16,000ft','NS','299','1576011137227145',NULL,27,NULL,NULL,NULL,NULL,NULL,NULL,1,'5f7f5299-b4a9-4995-9b25-531a402e32f8','2020-11-12 18:42:48','2020-11-12 18:42:48');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pilots`
--

LOCK TABLES `pilots` WRITE;
/*!40000 ALTER TABLE `pilots` DISABLE KEYS */;
INSERT INTO `pilots` (`id`, `name`, `weight`, `created_at`, `updated_at`) VALUES (1,'Andy',180.00,'2020-11-09 14:49:44','2020-11-09 14:49:44');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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

-- Dump completed on 2020-11-13  2:36:51
