-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: fastt
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `data` longtext COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `actual_payments`
--

DROP TABLE IF EXISTS `actual_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `actual_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `account_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `wallet_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pay_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `discount_amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `actual_payments`
--

LOCK TABLES `actual_payments` WRITE;
/*!40000 ALTER TABLE `actual_payments` DISABLE KEYS */;
INSERT INTO `actual_payments` VALUES (1,'2026-08-20',2,'Customer','Due Adjust','Money Received',192980.00,NULL,NULL,NULL,'2026-08-22 13:36:35','2026-08-22 13:36:35');
/*!40000 ALTER TABLE `actual_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ad_costs`
--

DROP TABLE IF EXISTS `ad_costs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ad_costs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `platform_id` bigint unsigned DEFAULT NULL,
  `campaign_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `date` date NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ad_costs_platform_id_foreign` (`platform_id`),
  KEY `ad_costs_product_id_foreign` (`product_id`),
  CONSTRAINT `ad_costs_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `ad_costs_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ad_costs`
--

LOCK TABLES `ad_costs` WRITE;
/*!40000 ALTER TABLE `ad_costs` DISABLE KEYS */;
/*!40000 ALTER TABLE `ad_costs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `adjust_stock_items`
--

DROP TABLE IF EXISTS `adjust_stock_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adjust_stock_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `adjust_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `imei` text COLLATE utf8mb4_unicode_ci,
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `total_qty` decimal(10,2) DEFAULT '0.00',
  `rate` decimal(10,2) DEFAULT '0.00',
  `sub_total` decimal(10,2) DEFAULT '0.00',
  `stock_status` tinyint NOT NULL DEFAULT '1',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `adjust_stock_items`
--

LOCK TABLES `adjust_stock_items` WRITE;
/*!40000 ALTER TABLE `adjust_stock_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `adjust_stock_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `adjust_stocks`
--

DROP TABLE IF EXISTS `adjust_stocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adjust_stocks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `adjust_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `adjust_by` bigint unsigned DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `stock_status` tinyint NOT NULL DEFAULT '1',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `adjust_stocks`
--

LOCK TABLES `adjust_stocks` WRITE;
/*!40000 ALTER TABLE `adjust_stocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `adjust_stocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assets`
--

DROP TABLE IF EXISTS `assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchase_date` date NOT NULL,
  `purchase_cost` decimal(12,2) NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `bank_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assets_bank_id_foreign` (`bank_id`),
  KEY `assets_created_by_foreign` (`created_by`),
  CONSTRAINT `assets_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `assets_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assets`
--

LOCK TABLES `assets` WRITE;
/*!40000 ALTER TABLE `assets` DISABLE KEYS */;
/*!40000 ALTER TABLE `assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendances`
--

DROP TABLE IF EXISTS `attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Present',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendances`
--

LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_accounts`
--

DROP TABLE IF EXISTS `bank_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_accounts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_balance` double NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bank_accounts_created_by_foreign` (`created_by`),
  CONSTRAINT `bank_accounts_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_accounts`
--

LOCK TABLES `bank_accounts` WRITE;
/*!40000 ALTER TABLE `bank_accounts` DISABLE KEYS */;
INSERT INTO `bank_accounts` VALUES (1,NULL,'Cash',NULL,0,1,NULL,'2023-12-19 12:37:48','2026-09-03 17:49:43'),(2,NULL,'NRB BANK LIMITED','1212010039418',0,1,2,'2026-08-22 13:35:12','2026-08-22 13:35:12'),(3,NULL,'BKASH','01721551970',0,1,2,'2026-08-22 13:35:37','2026-09-03 17:49:47'),(4,NULL,'BRACK BANK','1272837338',0,1,2,'2026-08-22 13:35:51','2026-09-03 17:49:51');
/*!40000 ALTER TABLE `bank_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bank_transactions`
--

DROP TABLE IF EXISTS `bank_transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bank_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `trans_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `bank_id` bigint unsigned DEFAULT NULL,
  `employee_id` bigint unsigned DEFAULT NULL,
  `owner_id` bigint unsigned DEFAULT NULL,
  `from_bank_id` bigint unsigned DEFAULT NULL,
  `to_bank_id` bigint unsigned DEFAULT NULL,
  `expense_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `return_id` bigint unsigned DEFAULT NULL,
  `return_pur_id` bigint unsigned DEFAULT NULL,
  `used_purchase_id` bigint unsigned DEFAULT NULL,
  `purchase_id` bigint unsigned DEFAULT NULL,
  `actual_pay_id` bigint unsigned DEFAULT NULL,
  `amount` double NOT NULL DEFAULT '0',
  `pay_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bank_transactions_bank_id_foreign` (`bank_id`),
  KEY `bank_transactions_from_bank_id_foreign` (`from_bank_id`),
  KEY `bank_transactions_to_bank_id_foreign` (`to_bank_id`),
  KEY `bank_transactions_expense_id_foreign` (`expense_id`),
  KEY `bank_transactions_invoice_id_foreign` (`invoice_id`),
  KEY `bank_transactions_purchase_id_foreign` (`purchase_id`),
  KEY `bank_transactions_actual_pay_id_foreign` (`actual_pay_id`),
  KEY `bank_transactions_created_by_foreign` (`created_by`),
  CONSTRAINT `bank_transactions_actual_pay_id_foreign` FOREIGN KEY (`actual_pay_id`) REFERENCES `actual_payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_expense_id_foreign` FOREIGN KEY (`expense_id`) REFERENCES `expenses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_from_bank_id_foreign` FOREIGN KEY (`from_bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bank_transactions_to_bank_id_foreign` FOREIGN KEY (`to_bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=197 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bank_transactions`
--

LOCK TABLES `bank_transactions` WRITE;
/*!40000 ALTER TABLE `bank_transactions` DISABLE KEYS */;
INSERT INTO `bank_transactions` VALUES (9,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,6,NULL,800,'purchase',NULL,NULL,1,'2026-08-02 05:50:17','2026-08-02 05:50:17'),(16,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,4500,'purchase',NULL,NULL,1,'2026-08-02 06:22:48','2026-08-02 06:22:48'),(17,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,12,NULL,2500,'purchase',NULL,NULL,1,'2026-08-02 06:26:22','2026-08-02 06:26:22'),(18,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,1000,'purchase',NULL,NULL,1,'2026-08-02 06:32:46','2026-08-02 06:32:46'),(19,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,14,NULL,3000,'purchase',NULL,NULL,1,'2026-08-02 06:36:17','2026-08-02 06:36:17'),(20,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,9000,'purchase',NULL,NULL,1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(21,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,16,NULL,1800,'purchase',NULL,NULL,1,'2026-08-02 06:46:16','2026-08-02 06:46:16'),(22,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,4200,'purchase',NULL,NULL,1,'2026-08-02 06:50:59','2026-08-02 06:50:59'),(23,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,18,NULL,13400,'purchase',NULL,NULL,1,'2026-08-02 06:55:18','2026-08-02 06:55:18'),(24,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,19,NULL,6500,'purchase',NULL,NULL,1,'2026-08-02 06:58:17','2026-08-02 06:58:17'),(25,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,20,NULL,4800,'purchase',NULL,NULL,1,'2026-08-02 07:02:12','2026-08-02 07:02:12'),(26,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,21,NULL,5000,'purchase',NULL,NULL,1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(27,'deposit','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,5500,'invpay',NULL,NULL,1,'2026-08-02 07:08:38','2026-08-12 04:29:54'),(28,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,22,NULL,18000,'purchase',NULL,NULL,1,'2026-08-02 07:12:52','2026-08-02 07:12:52'),(29,'deposit','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,5,NULL,NULL,NULL,NULL,NULL,9700,'invpay',NULL,NULL,1,'2026-08-02 07:16:23','2026-08-02 07:16:23'),(30,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,23,NULL,8000,'purchase',NULL,NULL,1,'2026-08-02 07:23:54','2026-08-02 07:23:54'),(31,'deposit','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,10000,'invpay',NULL,NULL,1,'2026-08-02 07:24:35','2026-08-08 06:20:44'),(32,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,24,NULL,22000,'purchase',NULL,NULL,1,'2026-08-02 07:52:09','2026-08-02 07:52:09'),(35,'withdraw','2026-08-02',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,26,NULL,40000,'purchase',NULL,NULL,1,'2026-08-02 07:58:37','2026-08-02 07:58:37'),(41,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,8400,'purchase',NULL,NULL,1,'2026-08-04 06:47:37','2026-08-04 06:47:37'),(44,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,31,NULL,1200,'purchase',NULL,NULL,1,'2026-08-04 06:58:02','2026-08-04 06:58:02'),(45,'deposit','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,1800,'invpay',NULL,NULL,1,'2026-08-04 06:59:07','2026-08-20 08:13:09'),(52,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,35,NULL,116500,'purchase',NULL,NULL,1,'2026-08-04 08:13:25','2026-08-04 08:13:25'),(63,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,20150,'purchase',NULL,NULL,1,'2026-08-04 09:19:44','2026-08-04 09:19:44'),(64,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,10400,'purchase',NULL,NULL,1,'2026-08-04 09:30:18','2026-08-04 09:30:18'),(65,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,38,NULL,10400,'purchase',NULL,NULL,1,'2026-08-04 09:35:47','2026-08-04 09:35:47'),(66,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,39,NULL,24700,'purchase',NULL,NULL,1,'2026-08-04 09:52:46','2026-08-04 09:52:46'),(67,'withdraw','2026-08-04',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,40,NULL,15840,'purchase',NULL,NULL,1,'2026-08-04 09:57:54','2026-08-04 09:57:54'),(69,'withdraw','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,41,NULL,23200,'purchase',NULL,NULL,1,'2026-08-06 10:29:16','2026-08-06 10:29:16'),(70,'withdraw','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,42,NULL,8400,'purchase',NULL,NULL,1,'2026-08-06 12:13:45','2026-08-06 12:13:45'),(73,'withdraw','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,18630,'purchase',NULL,NULL,1,'2026-08-06 12:39:51','2026-08-06 12:39:51'),(74,'deposit','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,21,NULL,NULL,NULL,NULL,NULL,18500,'invpay',NULL,NULL,1,'2026-08-06 12:43:55','2026-08-08 06:27:34'),(76,'deposit','2026-08-07',2,1,NULL,NULL,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,1200,'invpay_edit',NULL,NULL,1,'2026-08-07 04:40:35','2026-08-07 04:40:35'),(77,'deposit','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,3500,'invpay',NULL,NULL,1,'2026-08-08 05:40:32','2026-08-29 14:40:14'),(78,'withdraw','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,45,NULL,5340,'purchase',NULL,NULL,1,'2026-08-08 05:53:53','2026-08-08 05:53:53'),(80,'deposit','2026-03-08',2,1,NULL,NULL,NULL,NULL,NULL,25,NULL,NULL,NULL,NULL,NULL,14000,'invpay',NULL,NULL,1,'2026-08-08 06:13:17','2026-08-20 04:18:58'),(81,'deposit','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,0.14999999999964,'invpay_edit',NULL,NULL,2,'2026-08-08 06:42:58','2026-08-08 06:42:58'),(83,'withdraw','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,47,NULL,26000,'purchase',NULL,NULL,1,'2026-08-08 09:24:28','2026-08-08 09:24:28'),(84,'deposit','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,27,NULL,NULL,NULL,NULL,NULL,2600,'invpay',NULL,NULL,1,'2026-08-08 09:31:57','2026-08-29 14:59:58'),(86,'deposit','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,28,NULL,NULL,NULL,NULL,NULL,1000,'invpay',NULL,NULL,2,'2026-08-08 10:21:39','2026-08-08 10:21:39'),(89,'withdraw','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,48,NULL,80500,'purchase',NULL,NULL,1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(91,'deposit','2026-08-09',2,1,NULL,NULL,NULL,NULL,NULL,28,NULL,NULL,NULL,NULL,NULL,11000,'duepay',NULL,NULL,1,'2026-08-09 07:30:51','2026-08-09 07:30:51'),(95,'deposit','2026-08-09',2,1,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,NULL,NULL,NULL,1150,'invpay',NULL,NULL,1,'2026-08-09 09:53:30','2026-08-09 09:53:30'),(96,'deposit','2026-08-10',2,1,NULL,NULL,NULL,NULL,NULL,31,NULL,NULL,NULL,NULL,NULL,100,'invpay',NULL,NULL,1,'2026-08-10 05:53:29','2026-08-29 14:37:39'),(97,'withdraw','2026-08-10',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,49,NULL,4500,'purchase',NULL,NULL,2,'2026-08-10 05:55:20','2026-08-10 05:55:20'),(98,'withdraw','2026-08-10',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,NULL,30000,'purchase',NULL,NULL,2,'2026-08-10 05:55:42','2026-08-10 05:55:42'),(100,'withdraw','2026-08-10',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,52,NULL,370,'purchase',NULL,NULL,1,'2026-08-10 12:34:32','2026-08-10 12:34:32'),(101,'withdraw','2026-08-11',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,19500,'purchase',NULL,NULL,1,'2026-08-11 09:12:00','2026-08-11 09:12:00'),(102,'deposit','2026-08-09',2,1,NULL,NULL,NULL,NULL,NULL,38,NULL,NULL,NULL,NULL,NULL,3600,'invpay',NULL,NULL,1,'2026-08-11 11:40:50','2026-08-11 11:43:08'),(103,'deposit','2026-08-11',2,1,NULL,NULL,NULL,NULL,NULL,39,NULL,NULL,NULL,NULL,NULL,1500,'invpay',NULL,NULL,1,'2026-08-11 11:44:19','2026-08-11 11:44:19'),(104,'withdraw','2026-08-11',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,54,NULL,5000,'purchase',NULL,NULL,2,'2026-08-11 11:54:46','2026-08-11 11:54:46'),(105,'withdraw','2026-08-12',2,1,NULL,NULL,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,0.14999999999964,'rtn_pay_edit',NULL,NULL,1,'2026-08-12 04:29:54','2026-08-12 04:29:54'),(106,'withdraw','2026-08-12',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,55,NULL,59500,'purchase',NULL,NULL,1,'2026-08-12 09:02:20','2026-08-12 09:02:20'),(107,'deposit','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,36,NULL,NULL,NULL,NULL,NULL,28000,'duepay',NULL,NULL,1,'2026-08-13 06:08:30','2026-08-13 06:08:30'),(108,'withdraw','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,5,1,NULL,NULL,NULL,NULL,9700,'rtn_pay',NULL,NULL,1,'2026-08-13 06:32:57','2026-08-13 06:32:57'),(109,'withdraw','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,4,2,NULL,NULL,NULL,NULL,5500,'rtn_pay',NULL,NULL,1,'2026-08-13 06:33:34','2026-08-13 06:33:34'),(110,'deposit','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,41,NULL,NULL,NULL,NULL,NULL,4000,'invpay',NULL,NULL,1,'2026-08-13 12:12:19','2026-08-13 12:12:19'),(112,'withdraw','2026-08-16',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,57,NULL,6500,'purchase',NULL,NULL,1,'2026-08-16 06:19:37','2026-08-16 06:19:37'),(113,'deposit','2026-08-15',2,1,NULL,NULL,NULL,NULL,NULL,44,NULL,NULL,NULL,NULL,NULL,5000,'invpay',NULL,NULL,1,'2026-08-16 06:36:38','2026-08-16 06:37:08'),(114,'deposit','2026-08-15',2,1,NULL,NULL,NULL,NULL,NULL,45,NULL,NULL,NULL,NULL,NULL,500,'invpay',NULL,NULL,1,'2026-08-16 06:38:19','2026-08-16 06:38:19'),(115,'deposit','2026-08-16',2,1,NULL,NULL,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,1800,'invpay',NULL,NULL,1,'2026-08-16 11:47:22','2026-08-29 14:53:30'),(118,'deposit','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,47,NULL,NULL,NULL,NULL,NULL,7500,'invpay',NULL,NULL,1,'2026-08-17 09:57:11','2026-08-17 09:57:11'),(119,'deposit','2026-08-17',2,1,NULL,NULL,NULL,NULL,NULL,48,NULL,NULL,NULL,NULL,NULL,4600,'invpay',NULL,NULL,1,'2026-08-17 09:59:21','2026-08-17 09:59:21'),(120,'deposit','2026-08-17',2,1,NULL,NULL,NULL,NULL,NULL,49,NULL,NULL,NULL,NULL,NULL,10800,'duepay',NULL,NULL,1,'2026-08-17 10:09:27','2026-08-17 10:09:27'),(123,'withdraw','2026-08-08',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,59,NULL,8000,'purchase',NULL,NULL,1,'2026-08-17 10:37:23','2026-08-17 10:37:23'),(124,'deposit','2026-08-17',2,1,NULL,NULL,NULL,NULL,NULL,50,NULL,NULL,NULL,NULL,NULL,7700,'invpay',NULL,NULL,1,'2026-08-17 11:25:36','2026-08-17 11:25:36'),(125,'withdraw','2026-08-17',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,60,NULL,11600,'purchase',NULL,NULL,1,'2026-08-18 04:36:43','2026-08-18 04:36:43'),(126,'deposit','2026-08-18',2,1,NULL,NULL,NULL,NULL,NULL,52,NULL,NULL,NULL,NULL,NULL,750,'invpay',NULL,NULL,1,'2026-08-18 11:47:21','2026-08-18 11:47:21'),(127,'deposit','2026-08-18',2,1,NULL,NULL,NULL,NULL,NULL,53,NULL,NULL,NULL,NULL,NULL,220,'invpay',NULL,NULL,1,'2026-08-18 12:50:59','2026-08-29 14:56:01'),(128,'deposit','2026-08-19',2,1,NULL,NULL,NULL,NULL,NULL,51,NULL,NULL,NULL,NULL,NULL,14000,'duepay',NULL,NULL,1,'2026-08-19 07:57:53','2026-08-19 07:57:53'),(129,'deposit','2026-08-19',2,1,NULL,NULL,NULL,NULL,NULL,54,NULL,NULL,NULL,NULL,NULL,1500,'invpay',NULL,NULL,1,'2026-08-19 09:21:59','2026-08-19 09:21:59'),(131,'withdraw','2026-08-16',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,56,NULL,32500,'purchase',NULL,NULL,1,'2026-08-19 11:31:01','2026-08-19 11:31:01'),(134,'deposit','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,57,NULL,NULL,NULL,NULL,NULL,29000,'invpay',NULL,NULL,1,'2026-08-19 12:50:43','2026-08-19 12:50:43'),(135,'withdraw','2026-08-06',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,61,NULL,1,'purchase',NULL,NULL,1,'2026-08-19 12:54:34','2026-08-19 12:54:34'),(136,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,34,NULL,NULL,NULL,NULL,NULL,1200,'duepay',NULL,NULL,1,'2026-08-20 03:41:34','2026-08-20 03:41:34'),(137,'deposit','2026-08-19',2,1,NULL,NULL,NULL,NULL,NULL,58,NULL,NULL,NULL,NULL,NULL,1470,'invpay',NULL,NULL,1,'2026-08-20 04:45:37','2026-08-20 04:45:37'),(138,'withdraw','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,62,NULL,2200,'purchase',NULL,NULL,1,'2026-08-20 07:36:09','2026-08-20 07:36:09'),(140,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,59,NULL,NULL,NULL,NULL,NULL,600,'invpay',NULL,NULL,1,'2026-08-20 08:08:07','2026-08-20 08:08:07'),(141,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,60,NULL,NULL,NULL,NULL,NULL,450,'invpay',NULL,NULL,1,'2026-08-20 08:09:11','2026-08-20 08:09:11'),(142,'deposit','2026-08-01',2,1,NULL,NULL,NULL,NULL,NULL,61,NULL,NULL,NULL,NULL,NULL,4050,'invpay',NULL,NULL,1,'2026-08-20 08:17:26','2026-08-20 08:17:26'),(143,'deposit','2026-07-31',2,1,NULL,NULL,NULL,NULL,NULL,62,NULL,NULL,NULL,NULL,NULL,6000,'invpay',NULL,NULL,1,'2026-08-20 08:19:34','2026-08-20 08:19:34'),(144,'deposit','2026-08-01',2,1,NULL,NULL,NULL,NULL,NULL,63,NULL,NULL,NULL,NULL,NULL,4500,'invpay',NULL,NULL,1,'2026-08-20 08:21:52','2026-08-20 08:21:52'),(145,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,9,'invpay',NULL,NULL,1,'2026-08-20 08:24:55','2026-08-29 14:57:32'),(146,'withdraw','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,64,NULL,5600,'purchase',NULL,NULL,1,'2026-08-20 08:28:56','2026-08-20 08:28:56'),(147,'deposit','2026-08-19',2,1,NULL,NULL,NULL,NULL,NULL,65,NULL,NULL,NULL,NULL,NULL,600,'invpay',NULL,NULL,1,'2026-08-20 08:29:43','2026-08-20 08:29:43'),(148,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,40,NULL,NULL,NULL,NULL,NULL,1500,'duepay',NULL,NULL,1,'2026-08-20 09:05:48','2026-08-20 09:05:48'),(149,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,66,NULL,NULL,NULL,NULL,NULL,7000,'invpay',NULL,NULL,1,'2026-08-20 11:12:30','2026-08-20 11:12:30'),(150,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,67,NULL,NULL,NULL,NULL,NULL,4200,'invpay',NULL,NULL,1,'2026-08-20 12:49:54','2026-08-20 12:49:54'),(151,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,68,NULL,NULL,NULL,NULL,NULL,1500,'invpay',NULL,NULL,1,'2026-08-20 13:46:35','2026-08-20 13:46:35'),(152,'deposit','2026-08-20',2,1,NULL,NULL,NULL,NULL,NULL,69,NULL,NULL,NULL,NULL,NULL,1500,'invpay',NULL,NULL,1,'2026-08-22 04:42:39','2026-08-22 04:42:39'),(153,'deposit','2026-08-22',2,1,NULL,NULL,NULL,NULL,NULL,70,NULL,NULL,NULL,NULL,NULL,2200,'invpay',NULL,NULL,1,'2026-08-22 05:30:34','2026-08-22 05:30:34'),(155,'deposit','2026-08-22',2,1,NULL,NULL,NULL,NULL,NULL,72,NULL,NULL,NULL,NULL,NULL,8000,'invpay',NULL,NULL,1,'2026-08-22 12:30:30','2026-08-22 12:30:30'),(156,'deposit','2026-08-20',2,2,NULL,NULL,NULL,NULL,NULL,43,NULL,NULL,NULL,NULL,1,2000,NULL,NULL,NULL,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(157,'deposit','2026-08-20',2,2,NULL,NULL,NULL,NULL,NULL,26,NULL,NULL,NULL,NULL,1,61200,NULL,NULL,NULL,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(158,'deposit','2026-08-20',2,2,NULL,NULL,NULL,NULL,NULL,19,NULL,NULL,NULL,NULL,1,23000,NULL,NULL,NULL,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(159,'deposit','2026-08-20',2,2,NULL,NULL,NULL,NULL,NULL,18,NULL,NULL,NULL,NULL,1,106780,NULL,NULL,NULL,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(160,'withdraw','2026-08-23',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,66,NULL,13600,'purchase',NULL,NULL,1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(161,'withdraw','2026-08-23',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,67,NULL,16020,'purchase',NULL,NULL,1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(162,'deposit','2026-08-24',2,1,NULL,NULL,NULL,NULL,NULL,76,NULL,NULL,NULL,NULL,NULL,9000,'invpay',NULL,NULL,1,'2026-08-24 04:36:07','2026-08-24 04:36:07'),(163,'withdraw','2026-08-25',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,68,NULL,360,'purchase',NULL,NULL,1,'2026-08-25 06:37:02','2026-08-25 06:37:02'),(164,'withdraw','2026-08-24',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,69,NULL,36500,'purchase',NULL,NULL,1,'2026-08-25 06:38:25','2026-08-25 06:38:25'),(166,'withdraw','2026-08-24',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,70,NULL,14500,'purchase',NULL,NULL,1,'2026-08-25 06:52:22','2026-08-25 06:52:22'),(167,'withdraw','2026-08-25',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,71,NULL,16200,'purchase',NULL,NULL,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(168,'deposit','2026-08-25',2,1,NULL,NULL,NULL,NULL,NULL,78,NULL,NULL,NULL,NULL,NULL,700,'invpay',NULL,NULL,1,'2026-08-25 07:33:44','2026-08-25 07:33:44'),(170,'deposit','2026-08-25',2,1,NULL,NULL,NULL,NULL,NULL,81,NULL,NULL,NULL,NULL,NULL,1250,'invpay',NULL,NULL,1,'2026-08-25 12:36:01','2026-08-25 12:36:01'),(171,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,80,NULL,NULL,NULL,NULL,NULL,29300,'duepay',NULL,NULL,1,'2026-08-27 04:46:28','2026-08-27 04:46:28'),(172,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,82,NULL,NULL,NULL,NULL,NULL,750,'invpay',NULL,NULL,1,'2026-08-27 04:52:32','2026-08-27 04:52:32'),(173,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,83,NULL,NULL,NULL,NULL,NULL,2300,'invpay',NULL,NULL,1,'2026-08-27 05:39:32','2026-08-27 05:39:32'),(174,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,84,NULL,NULL,NULL,NULL,NULL,2500,'invpay',NULL,NULL,1,'2026-08-27 05:41:56','2026-08-27 05:41:56'),(178,'withdraw','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,73,NULL,1,'purchase',NULL,NULL,1,'2026-08-27 09:29:40','2026-08-27 09:29:40'),(179,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,90,NULL,NULL,NULL,NULL,NULL,500,'invpay',NULL,NULL,1,'2026-08-27 14:10:49','2026-08-27 14:10:49'),(180,'deposit','2026-08-27',2,1,NULL,NULL,NULL,NULL,NULL,89,NULL,NULL,NULL,NULL,NULL,5000,'duepay',NULL,NULL,1,'2026-08-27 14:11:23','2026-08-27 14:11:23'),(181,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,1500,'invpay_edit',NULL,NULL,1,'2026-08-29 14:39:03','2026-08-29 14:39:03'),(182,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,500,'invpay_edit',NULL,NULL,1,'2026-08-29 14:40:14','2026-08-29 14:40:14'),(183,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,3000,'invpay_edit',NULL,NULL,1,'2026-08-29 14:45:01','2026-08-29 14:45:01'),(184,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,1500,'invpay_edit',NULL,NULL,1,'2026-08-29 14:50:34','2026-08-29 14:50:34'),(185,'withdraw','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,4500,'rtn_pay_edit',NULL,NULL,1,'2026-08-29 14:53:30','2026-08-29 14:53:30'),(186,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,91,NULL,NULL,NULL,NULL,NULL,1500,'invpay',NULL,NULL,1,'2026-08-30 06:05:45','2026-08-30 06:45:30'),(187,'deposit','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,92,NULL,NULL,NULL,NULL,NULL,450,'invpay',NULL,NULL,1,'2026-08-30 06:06:22','2026-08-30 06:45:04'),(188,'deposit','2026-08-30',2,1,NULL,NULL,NULL,NULL,NULL,94,NULL,NULL,NULL,NULL,NULL,750,'invpay',NULL,NULL,1,'2026-08-30 06:34:14','2026-08-30 06:34:14'),(191,'withdraw','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,75,NULL,7500,'purchase',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(192,'deposit','2026-08-31',2,1,NULL,NULL,NULL,NULL,NULL,95,NULL,NULL,NULL,NULL,NULL,1.2,'invpay',NULL,NULL,2,'2026-08-30 18:54:10','2026-08-30 18:54:10'),(193,'withdraw','2026-08-29',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,74,NULL,6500,'purchase',NULL,NULL,2,'2026-08-30 19:38:07','2026-08-30 19:38:07'),(194,'withdraw','2026-08-31',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,76,NULL,234.81,'purchase',NULL,NULL,2,'2026-08-30 19:53:11','2026-08-30 19:53:11'),(195,'deposit','2026-09-04',2,1,NULL,NULL,NULL,NULL,NULL,96,NULL,NULL,NULL,NULL,NULL,0.7,'invpay',NULL,NULL,2,'2026-09-03 18:37:45','2026-09-03 18:37:45'),(196,'deposit','2026-09-06',2,1,NULL,NULL,NULL,NULL,NULL,97,NULL,NULL,NULL,NULL,NULL,0.05,'invpay',NULL,NULL,2,'2026-09-06 16:13:22','2026-09-06 16:13:22');
/*!40000 ALTER TABLE `bank_transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_brands`
--

DROP TABLE IF EXISTS `branch_brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `brand_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_brands_branch_id_foreign` (`branch_id`),
  KEY `branch_brands_brand_id_foreign` (`brand_id`),
  CONSTRAINT `branch_brands_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `branch_brands_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_brands`
--

LOCK TABLES `branch_brands` WRITE;
/*!40000 ALTER TABLE `branch_brands` DISABLE KEYS */;
INSERT INTO `branch_brands` VALUES (1,2,2,'2026-08-06 05:44:27','2026-08-06 05:44:27'),(2,2,3,'2026-08-06 05:44:40','2026-08-06 05:44:40'),(3,2,4,'2026-08-06 05:44:53','2026-08-06 05:44:53'),(4,2,5,'2026-08-06 05:45:14','2026-08-06 05:45:14'),(5,2,6,'2026-08-06 05:45:28','2026-08-06 05:45:28'),(6,2,7,'2026-08-06 05:45:53','2026-08-06 05:45:53'),(7,2,8,'2026-08-06 05:51:11','2026-08-06 05:51:11'),(8,2,9,'2026-08-06 05:52:07','2026-08-06 05:52:07'),(9,2,10,'2026-08-06 05:55:46','2026-08-06 05:55:46'),(10,2,11,'2026-08-06 06:24:54','2026-08-06 06:24:54'),(11,2,12,'2026-08-06 06:26:36','2026-08-06 06:26:36'),(12,2,13,'2026-08-06 07:06:09','2026-08-06 07:06:09'),(13,2,14,'2026-08-06 07:08:33','2026-08-06 07:08:33'),(14,2,15,'2026-08-08 11:25:50','2026-08-08 11:25:50'),(15,2,16,'2026-08-08 11:26:00','2026-08-08 11:26:00'),(16,2,17,'2026-08-25 04:28:38','2026-08-25 04:28:38');
/*!40000 ALTER TABLE `branch_brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_categories`
--

DROP TABLE IF EXISTS `branch_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `category_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_categories_branch_id_foreign` (`branch_id`),
  KEY `branch_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `branch_categories_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `branch_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_categories`
--

LOCK TABLES `branch_categories` WRITE;
/*!40000 ALTER TABLE `branch_categories` DISABLE KEYS */;
INSERT INTO `branch_categories` VALUES (1,1,1,'2023-12-02 14:12:22','2023-12-02 14:12:22'),(2,2,1,'2023-12-02 14:12:22','2023-12-02 14:12:22'),(3,2,2,'2026-08-04 07:16:14','2026-08-04 07:16:14'),(4,2,3,'2026-08-04 07:16:29','2026-08-04 07:16:29'),(5,2,4,'2026-08-04 07:17:08','2026-08-04 07:17:08'),(6,2,5,'2026-08-04 07:17:24','2026-08-04 07:17:24'),(7,2,6,'2026-08-04 07:17:31','2026-08-04 07:17:31'),(8,2,7,'2026-08-04 07:17:40','2026-08-04 07:17:40'),(9,2,8,'2026-08-04 07:18:19','2026-08-04 07:18:19'),(10,2,9,'2026-08-04 07:18:39','2026-08-04 07:18:39'),(11,2,10,'2026-08-06 05:52:36','2026-08-06 05:52:36'),(12,2,11,'2026-08-06 05:53:59','2026-08-06 05:53:59'),(13,2,12,'2026-08-06 05:56:53','2026-08-06 05:56:53'),(14,2,13,'2026-08-06 06:22:02','2026-08-06 06:22:02'),(15,2,14,'2026-08-06 06:28:30','2026-08-06 06:28:30'),(16,2,15,'2026-08-08 07:04:30','2026-08-08 07:04:30'),(17,2,16,'2026-08-08 10:50:01','2026-08-08 10:50:01'),(18,2,17,'2026-08-08 11:25:27','2026-08-08 11:25:27'),(19,2,18,'2026-08-25 07:05:31','2026-08-25 07:05:31');
/*!40000 ALTER TABLE `branch_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_products`
--

DROP TABLE IF EXISTS `branch_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_products_branch_id_foreign` (`branch_id`),
  KEY `branch_products_product_id_foreign` (`product_id`),
  CONSTRAINT `branch_products_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `branch_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_products`
--

LOCK TABLES `branch_products` WRITE;
/*!40000 ALTER TABLE `branch_products` DISABLE KEYS */;
INSERT INTO `branch_products` VALUES (2,2,2,'2026-07-30 10:58:56','2026-07-30 10:58:56'),(3,2,3,'2026-08-01 12:50:32','2026-08-01 12:50:32'),(4,2,4,'2026-08-02 05:38:40','2026-08-02 05:38:40'),(5,2,5,'2026-08-02 06:03:28','2026-08-02 06:03:28'),(6,2,6,'2026-08-02 06:05:50','2026-08-02 06:05:50'),(7,2,7,'2026-08-02 06:07:05','2026-08-02 06:07:05'),(8,2,8,'2026-08-02 06:09:01','2026-08-02 06:09:01'),(9,2,9,'2026-08-02 06:16:13','2026-08-02 06:16:13'),(10,2,10,'2026-08-02 06:24:53','2026-08-02 06:24:53'),(11,2,11,'2026-08-02 06:30:13','2026-08-02 06:30:13'),(12,2,12,'2026-08-02 06:35:15','2026-08-02 06:35:15'),(13,2,13,'2026-08-02 06:42:35','2026-08-02 06:42:35'),(14,2,14,'2026-08-02 06:45:46','2026-08-02 06:45:46'),(15,2,15,'2026-08-02 06:47:26','2026-08-02 06:47:26'),(16,2,16,'2026-08-02 06:52:25','2026-08-02 06:52:25'),(17,2,17,'2026-08-02 06:57:33','2026-08-02 06:57:33'),(18,2,18,'2026-08-02 07:00:48','2026-08-02 07:00:48'),(19,2,19,'2026-08-02 07:03:25','2026-08-02 07:03:25'),(20,2,20,'2026-08-02 07:12:16','2026-08-02 07:12:16'),(21,2,21,'2026-08-02 07:23:07','2026-08-02 07:23:07'),(22,2,22,'2026-08-02 07:50:00','2026-08-02 07:50:00'),(23,2,23,'2026-08-02 07:57:40','2026-08-02 07:57:40'),(26,2,25,'2026-08-04 04:26:59','2026-08-04 04:26:59'),(27,2,26,'2026-08-04 07:00:36','2026-08-04 07:00:36'),(28,2,27,'2026-08-04 09:43:39','2026-08-04 09:43:39'),(29,2,28,'2026-08-06 05:06:34','2026-08-06 05:06:34'),(30,2,29,'2026-08-06 05:37:54','2026-08-06 05:37:54'),(31,2,30,'2026-08-06 05:39:20','2026-08-06 05:39:20'),(32,2,31,'2026-08-06 05:42:14','2026-08-06 05:42:14'),(33,2,32,'2026-08-06 05:49:58','2026-08-06 05:49:58'),(34,2,33,'2026-08-06 05:51:44','2026-08-06 05:51:44'),(35,2,34,'2026-08-06 05:53:18','2026-08-06 05:53:18'),(36,2,35,'2026-08-06 05:57:51','2026-08-06 05:57:51'),(37,2,36,'2026-08-06 05:59:37','2026-08-06 05:59:37'),(38,2,37,'2026-08-06 06:00:36','2026-08-06 06:00:36'),(39,2,38,'2026-08-06 06:03:18','2026-08-06 06:03:18'),(40,2,39,'2026-08-06 06:06:16','2026-08-06 06:06:16'),(42,2,41,'2026-08-06 06:22:47','2026-08-06 06:22:47'),(43,2,42,'2026-08-06 06:25:25','2026-08-06 06:25:25'),(44,2,43,'2026-08-06 06:26:59','2026-08-06 06:26:59'),(45,2,44,'2026-08-06 06:27:45','2026-08-06 06:27:45'),(46,2,45,'2026-08-06 06:29:10','2026-08-06 06:29:10'),(47,2,46,'2026-08-06 06:30:48','2026-08-06 06:30:48'),(48,2,47,'2026-08-06 06:31:24','2026-08-06 06:31:24'),(49,2,48,'2026-08-06 07:05:20','2026-08-06 07:05:20'),(50,2,49,'2026-08-06 07:06:56','2026-08-06 07:06:56'),(51,2,50,'2026-08-06 07:09:08','2026-08-06 07:09:08'),(52,2,51,'2026-08-06 07:10:33','2026-08-06 07:10:33'),(53,2,52,'2026-08-06 07:13:55','2026-08-06 07:13:55'),(54,2,53,'2026-08-06 07:20:44','2026-08-06 07:20:44'),(55,2,54,'2026-08-06 11:21:05','2026-08-06 11:21:05'),(56,2,55,'2026-08-06 11:21:44','2026-08-06 11:21:44'),(57,2,56,'2026-08-06 11:22:19','2026-08-06 11:22:19'),(58,2,57,'2026-08-06 11:22:55','2026-08-06 11:22:55'),(59,2,58,'2026-08-08 04:28:22','2026-08-08 04:28:22'),(60,2,59,'2026-08-08 04:29:08','2026-08-08 04:29:08'),(61,2,60,'2026-08-08 04:30:48','2026-08-08 04:30:48'),(62,2,61,'2026-08-08 04:31:35','2026-08-08 04:31:35'),(63,2,62,'2026-08-08 04:32:28','2026-08-08 04:32:28'),(64,2,63,'2026-08-08 04:34:11','2026-08-08 04:34:11'),(65,2,64,'2026-08-08 04:35:57','2026-08-08 04:35:57'),(66,2,65,'2026-08-08 05:13:07','2026-08-08 05:13:07'),(67,2,66,'2026-08-08 05:14:00','2026-08-08 05:14:00'),(69,2,68,'2026-08-08 05:16:32','2026-08-08 05:16:32'),(70,2,69,'2026-08-08 06:29:33','2026-08-08 06:29:33'),(71,2,70,'2026-08-08 06:31:14','2026-08-08 06:31:14'),(72,2,71,'2026-08-08 07:05:12','2026-08-08 07:05:12'),(73,2,72,'2026-08-08 09:59:56','2026-08-08 09:59:56'),(74,2,73,'2026-08-08 10:48:24','2026-08-08 10:48:24'),(75,2,74,'2026-08-08 10:49:04','2026-08-08 10:49:04'),(76,2,75,'2026-08-08 10:50:53','2026-08-08 10:50:53'),(77,2,76,'2026-08-08 10:51:38','2026-08-08 10:51:38'),(78,2,77,'2026-08-08 10:52:34','2026-08-08 10:52:34'),(79,2,78,'2026-08-08 10:53:21','2026-08-08 10:53:21'),(80,2,79,'2026-08-08 10:54:13','2026-08-08 10:54:13'),(81,2,80,'2026-08-08 10:54:47','2026-08-08 10:54:47'),(82,2,81,'2026-08-08 10:55:26','2026-08-08 10:55:26'),(83,2,82,'2026-08-08 11:23:35','2026-08-08 11:23:35'),(84,2,83,'2026-08-08 11:24:49','2026-08-08 11:24:49'),(85,2,84,'2026-08-08 11:26:55','2026-08-08 11:26:55'),(86,2,85,'2026-08-08 11:27:40','2026-08-08 11:27:40'),(87,2,86,'2026-08-08 11:28:30','2026-08-08 11:28:30'),(88,2,87,'2026-08-08 11:29:22','2026-08-08 11:29:22'),(89,2,88,'2026-08-10 12:11:51','2026-08-10 12:11:51'),(90,2,89,'2026-08-16 05:52:35','2026-08-16 05:52:35'),(91,2,90,'2026-08-16 06:08:48','2026-08-16 06:08:48'),(92,2,91,'2026-08-20 07:34:55','2026-08-20 07:34:55'),(94,2,93,'2026-08-25 04:33:16','2026-08-25 04:33:16'),(95,2,94,'2026-08-25 04:35:53','2026-08-25 04:35:53'),(96,2,95,'2026-08-25 04:43:07','2026-08-25 04:43:07'),(97,2,96,'2026-08-25 07:06:08','2026-08-25 07:06:08');
/*!40000 ALTER TABLE `branch_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_racks`
--

DROP TABLE IF EXISTS `branch_racks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branch_racks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `rack_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `branch_racks_rack_id_foreign` (`rack_id`),
  KEY `branch_racks_branch_id_foreign` (`branch_id`),
  CONSTRAINT `branch_racks_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `branch_racks_rack_id_foreign` FOREIGN KEY (`rack_id`) REFERENCES `racks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_racks`
--

LOCK TABLES `branch_racks` WRITE;
/*!40000 ALTER TABLE `branch_racks` DISABLE KEYS */;
/*!40000 ALTER TABLE `branch_racks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shop_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,'Admin Branch','01721551970, 01575424059',NULL,NULL,'All Address',NULL,1,1,'2023-11-15 09:47:05','2023-11-15 09:47:05'),(2,'Default Branch','01721551970, 01575424059',NULL,NULL,'Default Address',NULL,1,1,'2023-11-15 09:47:05','2023-11-15 09:47:05');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Default Brand','default_brand','2023-12-02 14:07:48','2023-12-02 14:12:06'),(2,'Zebra','zebra','2026-08-06 05:44:27','2026-08-06 05:44:27'),(3,'Sunlux','sunlux','2026-08-06 05:44:40','2026-08-06 05:44:40'),(4,'Kasrow','kasrow','2026-08-06 05:44:53','2026-08-06 05:44:53'),(5,'Yumite','yumite','2026-08-06 05:45:14','2026-08-06 05:45:14'),(6,'Sunmi','sunmi','2026-08-06 05:45:28','2026-08-06 05:45:28'),(7,'Todaytec','todaytec','2026-08-06 05:45:53','2026-08-06 05:45:53'),(8,'GPRINTER','gprinter','2026-08-06 05:51:11','2026-08-06 05:51:11'),(9,'A4 Tech','a4-tech','2026-08-06 05:52:07','2026-08-06 05:52:07'),(10,'Epson','epson','2026-08-06 05:55:46','2026-08-06 05:57:17'),(11,'Rongta','rongta','2026-08-06 06:24:54','2026-08-06 06:24:54'),(12,'Xprinter','xprinter','2026-08-06 06:26:36','2026-08-06 06:26:36'),(13,'Tovi','tovi','2026-08-06 07:06:09','2026-08-06 07:06:09'),(14,'Syble','syble','2026-08-06 07:08:33','2026-08-06 07:08:33'),(15,'DAHUA','dahua','2026-08-08 11:25:50','2026-08-08 11:25:50'),(16,'ZKT','zkt','2026-08-08 11:26:00','2026-08-08 11:26:00'),(17,'Henex','henex','2026-08-25 04:28:38','2026-08-25 04:28:38'),(18,'Default Brand','default-brand','2026-09-06 18:29:14','2026-09-06 18:29:14');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_settings`
--

DROP TABLE IF EXISTS `business_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `business_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_settings`
--

LOCK TABLES `business_settings` WRITE;
/*!40000 ALTER TABLE `business_settings` DISABLE KEYS */;
INSERT INTO `business_settings` VALUES (1,'system_icon','20260831013203_175.png','2023-12-19 12:37:48','2026-09-06 18:43:17'),(2,'system_logo','20260830222054_523.png','2023-12-19 12:37:48','2026-09-06 18:43:17'),(3,'pro_barcode','single','2023-12-19 12:37:48','2026-08-02 11:50:55'),(4,'inv_logo','logo','2023-12-19 12:37:48','2026-08-06 07:28:57'),(5,'inv_design','a4','2023-12-19 12:37:48','2026-08-10 09:07:54'),(6,'com_name','SM Cloud POS','2023-12-19 12:37:48','2026-08-30 12:02:55'),(7,'com_email','info@smcloudit.top','2023-12-19 12:37:48','2026-08-30 12:02:55'),(8,'com_phone','01721551970, 01575424059','2023-12-19 12:37:48','2026-09-06 18:55:13'),(9,'com_address','Dhaka, Bangladesh','2023-12-19 12:37:48','2026-09-03 18:52:53'),(10,'com_currency','BDT','2023-12-19 12:37:48','2023-12-19 12:37:48'),(11,'hidden_sidebar_modules','[\"ai_stock_auditor\",\"crm\"]','2026-07-30 10:53:59','2026-09-06 15:37:22'),(12,'inv_details','single','2026-08-02 11:50:55','2026-08-02 11:50:55'),(13,'inv_qr_code','yes','2026-08-30 11:29:03','2026-09-03 18:53:08'),(14,'vat_include','no','2026-08-30 11:29:47','2026-08-30 11:29:47');
/*!40000 ALTER TABLE `business_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cashier_shifts`
--

DROP TABLE IF EXISTS `cashier_shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cashier_shifts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `opening_time` timestamp NOT NULL,
  `closing_time` timestamp NULL DEFAULT NULL,
  `opening_float` decimal(14,2) NOT NULL DEFAULT '0.00',
  `closing_cash_actual` decimal(14,2) DEFAULT NULL,
  `expected_cash` decimal(14,2) NOT NULL DEFAULT '0.00',
  `cash_difference` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_cash_sales` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_bank_sales` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_other_sales` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_expense_paid` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_cash_refunds` decimal(14,2) NOT NULL DEFAULT '0.00',
  `total_transactions_count` int NOT NULL DEFAULT '0',
  `opening_note` text COLLATE utf8mb4_unicode_ci,
  `closing_note` text COLLATE utf8mb4_unicode_ci,
  `status` enum('open','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cashier_shifts`
--

LOCK TABLES `cashier_shifts` WRITE;
/*!40000 ALTER TABLE `cashier_shifts` DISABLE KEYS */;
/*!40000 ALTER TABLE `cashier_shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Default Category','2023-12-02 14:12:22','2023-12-02 14:12:22'),(2,'Thermal Pos Printer','2026-08-04 07:16:14','2026-08-04 07:16:14'),(3,'Thermal Pos Roll','2026-08-04 07:16:29','2026-08-04 07:16:29'),(4,'Thermal Barcode Label Sticker Roll','2026-08-04 07:17:08','2026-08-04 07:17:08'),(5,'Barcode label Printer','2026-08-04 07:17:24','2026-08-04 07:17:24'),(6,'Barcode Scanner','2026-08-04 07:17:31','2026-08-04 07:17:31'),(7,'Cash Drawer','2026-08-04 07:17:40','2026-08-04 07:17:40'),(8,'Computer Setup','2026-08-04 07:18:19','2026-08-04 07:18:19'),(9,'RIBBON','2026-08-04 07:18:39','2026-08-04 07:18:39'),(10,'Mouse','2026-08-06 05:52:36','2026-08-06 05:52:36'),(11,'Printer','2026-08-06 05:53:59','2026-08-06 05:53:59'),(12,'A4 Printer','2026-08-06 05:56:53','2026-08-06 05:56:53'),(13,'TERMINAL','2026-08-06 06:22:02','2026-08-06 06:22:02'),(14,'Computer hardware','2026-08-06 06:28:30','2026-08-06 06:28:30'),(15,'Computer','2026-08-08 07:04:30','2026-08-08 07:04:30'),(16,'Print Head','2026-08-08 10:50:01','2026-08-08 10:50:01'),(17,'Label Printing Weighing Scale','2026-08-08 11:25:27','2026-08-08 11:25:27'),(18,'2-IN-01 Printer','2026-08-25 07:05:31','2026-08-25 07:05:31'),(19,'General','2026-09-06 18:29:14','2026-09-06 18:29:14');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_activities`
--

DROP TABLE IF EXISTS `crm_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `lead_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Call',
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `due_date` datetime DEFAULT NULL,
  `priority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Medium',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_activities`
--

LOCK TABLES `crm_activities` WRITE;
/*!40000 ALTER TABLE `crm_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_campaigns`
--

DROP TABLE IF EXISTS `crm_campaigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_campaigns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_segment` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'All',
  `channel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SMS',
  `message` text COLLATE utf8mb4_unicode_ci,
  `recipient_count` int NOT NULL DEFAULT '0',
  `cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_campaigns`
--

LOCK TABLES `crm_campaigns` WRITE;
/*!40000 ALTER TABLE `crm_campaigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_campaigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_deals`
--

DROP TABLE IF EXISTS `crm_deals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_deals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `lead_id` bigint unsigned DEFAULT NULL,
  `assigned_to` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Discovery',
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `probability` int NOT NULL DEFAULT '50',
  `expected_close_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_deals`
--

LOCK TABLES `crm_deals` WRITE;
/*!40000 ALTER TABLE `crm_deals` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_deals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_feedback`
--

DROP TABLE IF EXISTS `crm_feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_feedback` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `staff_id` bigint unsigned DEFAULT NULL,
  `rating` int NOT NULL DEFAULT '5',
  `nps_category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Promoter',
  `comments` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_feedback`
--

LOCK TABLES `crm_feedback` WRITE;
/*!40000 ALTER TABLE `crm_feedback` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_leads`
--

DROP TABLE IF EXISTS `crm_leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `assigned_to` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Walk-in',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'New',
  `estimated_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `converted_customer_id` bigint unsigned DEFAULT NULL,
  `converted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_leads`
--

LOCK TABLES `crm_leads` WRITE;
/*!40000 ALTER TABLE `crm_leads` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_sales_targets`
--

DROP TABLE IF EXISTS `crm_sales_targets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_sales_targets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `target_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `target_deals` int NOT NULL DEFAULT '0',
  `commission_rate` decimal(5,2) NOT NULL DEFAULT '2.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_sales_targets`
--

LOCK TABLES `crm_sales_targets` WRITE;
/*!40000 ALTER TABLE `crm_sales_targets` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_sales_targets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_tickets`
--

DROP TABLE IF EXISTS `crm_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_tickets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `assigned_to` bigint unsigned DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `priority` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Medium',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Open',
  `resolution_notes` text COLLATE utf8mb4_unicode_ci,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `crm_tickets_ticket_no_unique` (`ticket_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_tickets`
--

LOCK TABLES `crm_tickets` WRITE;
/*!40000 ALTER TABLE `crm_tickets` DISABLE KEYS */;
/*!40000 ALTER TABLE `crm_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `crm_whatsapp_templates`
--

DROP TABLE IF EXISTS `crm_whatsapp_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crm_whatsapp_templates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'General',
  `template_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crm_whatsapp_templates`
--

LOCK TABLES `crm_whatsapp_templates` WRITE;
/*!40000 ALTER TABLE `crm_whatsapp_templates` DISABLE KEYS */;
INSERT INTO `crm_whatsapp_templates` VALUES (1,NULL,'🧾 Invoice & Receipt Copy','Invoice Receipt','প্রিয় {customer_name},\nMultiShop POS-এ কেনাকাটা করার জন্য ধন্যবাদ! আপনার ইনভয়েস নং #{invoice_no} সফলভাবে তৈরি হয়েছে।\nযেকোনো সহযোগিতায় আমরা সর্বদা প্রস্তুত।\n- MultiShop POS','2026-09-03 20:03:16','2026-09-03 20:03:16'),(2,NULL,'🔔 Polite Due Payment Reminder','Due Reminder','আসসালামু আলাইকুম {customer_name},\nMultiShop POS-এ আপনার পূর্বের কেনাকাটায় ৳{due_amount} বকেয়া রয়েছে। অনুগ্রহ করে বকেয়া পরিশোধে সহযোগিতা করবেন।\nধন্যবাদ,\nMultiShop POS','2026-09-03 20:03:16','2026-09-03 20:03:16'),(3,NULL,'🎁 VIP Exclusive Offer Voucher','VIP Promo','অভিনন্দন {customer_name}!\nMultiShop POS-এর বিশেষ VIP কাস্টমার হিসেবে আপনার জন্য পরবর্তী কেনাকাটায় ১০% বিশেষ ছাড় কুপন \'VIP10\' প্রযোজ্য।\nআজই ভিজিট করুন আমাদের আউটলেটে!','2026-09-03 20:03:16','2026-09-03 20:03:16'),(4,NULL,'🎂 Birthday Greeting & Gift Offer','Birthday Wish','শুভ জন্মদিন {customer_name}! 🎂\nMultiShop POS পরিবারের পক্ষ থেকে আপনার জীবনের প্রতিটি দিন হোক আনন্দময়। আপনার জন্মদিনের বিশেষ উপহার হিসেবে পরবর্তী কেনাকাটায় থাকছে বিশেষ সারপ্রাইজ ডিসকাউন্ট!','2026-09-03 20:03:16','2026-09-03 20:03:16');
/*!40000 ALTER TABLE `crm_whatsapp_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `member_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `discount_group_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT '0.00',
  `total_point` decimal(10,2) DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `vehicle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reg_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `made_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `engine_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chassis_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `milage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anni_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_phone_unique` (`phone`),
  KEY `customers_discount_group_id_foreign` (`discount_group_id`),
  CONSTRAINT `customers_discount_group_id_foreign` FOREIGN KEY (`discount_group_id`) REFERENCES `discount_groups` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,NULL,NULL,NULL,NULL,'Walk-in Customer','default@gmail.com','00000000000','Default Address',NULL,0.00,0.00,'1','2023-11-22 13:34:22','2026-08-04 06:55:00',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(3,'2026-08-01','302408498',2,NULL,'sunamoni collection',NULL,'01746074444',NULL,NULL,0.00,39.00,'1','2026-08-01 12:39:33','2026-08-01 12:46:33',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(5,'2026-08-01','463544738',2,NULL,'Ridoy',NULL,'01762081704',NULL,NULL,0.00,42.00,'1','2026-08-01 12:52:40','2026-08-01 12:52:56',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(7,'2026-08-02','460189247',2,NULL,'Tosif',NULL,'01932770048',NULL,NULL,0.00,16.50,'1','2026-08-02 05:41:14','2026-08-02 05:51:10',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(8,'2026-08-02','283204509',2,NULL,'Zoorce',NULL,'01815424495',NULL,NULL,0.00,152.00,'1','2026-08-02 07:08:11','2026-08-02 07:16:23',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(9,'2026-08-02','871635761',2,NULL,'SANFORCE INTERNATIONAL',NULL,'01616000010','HOUSSE: 02, ROAD: 0, BLOCK: D, SECTION: 11, MIRPUR, DHAKA-1216',NULL,0.00,3532.30,'1','2026-08-02 07:53:20','2026-08-20 04:45:37',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(10,'2026-08-03','896500363',2,NULL,'Walk-in Customer',NULL,'01901166585','Dhaka, Bangladesh',NULL,0.00,7.50,'1','2026-08-03 05:10:28','2026-08-03 05:11:04',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(11,'2026-08-03','423905473',2,NULL,'SKY Technology',NULL,'1223445567787',NULL,NULL,0.00,125.00,'1','2026-08-03 08:04:31','2026-08-17 09:57:11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(12,'2026-08-04','244271266',2,NULL,'I want more',NULL,'01952886888',NULL,NULL,0.00,307.50,'1','2026-08-04 06:48:40','2026-08-08 06:13:17',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(13,'2026-08-04','491665408',2,NULL,'Al Amin',NULL,'01834459393',NULL,NULL,0.00,18.00,'1','2026-08-04 06:55:49','2026-08-04 06:59:07',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(14,'2026-08-04','973762492',2,NULL,'Oishi',NULL,'01723392717',NULL,NULL,0.00,370.00,'1','2026-08-04 09:07:31','2026-08-06 12:43:55',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(15,'2026-08-06','959818095',2,NULL,'Adiba Show',NULL,'01719838367',NULL,NULL,0.00,845.00,'1','2026-08-06 12:15:41','2026-08-19 12:50:43',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(16,'2026-08-08','293243842',2,NULL,'Elite Motors',NULL,'01608311098',NULL,NULL,0.00,26.00,'1','2026-08-08 09:30:48','2026-08-08 09:31:57',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(17,'2026-08-08','273520203',2,NULL,'স্বাদে বাংলাদেশ',NULL,'01866718788','House: 34, Road- 10, Block : D, Banani, Dhaka',NULL,0.00,120.00,'1','2026-08-08 10:20:38','2026-08-08 10:21:39',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(18,'2026-08-09','705613092',2,NULL,'Innara',NULL,'01991977761',NULL,NULL,0.00,45.50,'1','2026-08-09 07:25:22','2026-08-09 09:53:30',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(19,'2026-08-10','203306959',2,NULL,'Walk-in Customer',NULL,'12435678898','Dhaka, Bangladesh',NULL,0.00,1.00,'1','2026-08-10 04:33:46','2026-08-10 05:53:29',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(20,'2026-08-10','699917445',2,NULL,'Brandnewer',NULL,'01722095253',NULL,NULL,0.00,1358.00,'1','2026-08-10 09:51:01','2026-08-16 06:27:57',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(21,'2026-08-10','700847179',2,NULL,'Foodstation',NULL,'01645707327',NULL,NULL,0.00,560.00,'1','2026-08-10 12:02:45','2026-08-11 09:16:19',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(22,'2026-08-10','406170247',2,NULL,'Shoag Vai',NULL,'123434565767',NULL,NULL,0.00,12.00,'1','2026-08-10 12:36:46','2026-08-10 12:37:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(23,'2026-08-11','140309885',2,NULL,'Tamim',NULL,'01902177139',NULL,NULL,0.00,30.00,'1','2026-08-11 11:35:39','2026-08-11 11:44:19',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(25,'2026-08-11','411999289',2,NULL,'Roshmela',NULL,'01710343432',NULL,NULL,0.00,36.00,'1','2026-08-11 11:40:13','2026-08-11 11:40:50',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(26,'2026-08-11','530873454',2,NULL,'Al-amin',NULL,'+880 1834-459393','সাইদনগর (বি-ব্লক), মুক্তিযোদ্ধা চত্ত্বর, ভাটারা, ঢাকা',NULL,0.00,15.00,'1','2026-08-11 11:56:41','2026-08-11 11:58:11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(27,'2026-08-13','791325595',2,NULL,'Abu Bakkar',NULL,'12343455788',NULL,NULL,0.00,40.00,'1','2026-08-13 12:07:02','2026-08-13 12:12:19',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(28,'2026-08-16','483892054',2,NULL,'Redraw',NULL,'01912381820',NULL,NULL,0.00,50.00,'1','2026-08-16 06:35:40','2026-08-16 06:36:38',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(29,'2026-08-16','212657811',2,NULL,'Genesis',NULL,'01620897033',NULL,NULL,0.00,5.00,'1','2026-08-16 06:37:46','2026-08-16 06:38:19',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(30,'2026-08-16','923345757',2,NULL,'Nahar colletion',NULL,'01722299930',NULL,NULL,0.00,18.00,'1','2026-08-16 11:46:45','2026-08-16 11:47:22',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(31,'2026-08-17','331473633',2,NULL,'Mr. Urban',NULL,'01613802746',NULL,NULL,0.00,46.00,'1','2026-08-17 09:58:22','2026-08-17 09:59:21',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(32,'2026-08-17','959424374',2,NULL,'Food Feriwala',NULL,'01917410101',NULL,NULL,0.00,108.00,'1','2026-08-17 10:01:51','2026-08-17 10:08:26',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(33,'2026-08-17','846090973',2,NULL,'sui suto',NULL,'+8801749825939',NULL,NULL,0.00,0.00,'1','2026-08-17 11:04:28','2026-08-17 11:04:28',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(34,'2026-08-17','906719608',2,NULL,'sui suto',NULL,'8801749825939',NULL,NULL,0.00,140.00,'1','2026-08-17 11:15:11','2026-08-18 04:44:17',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(35,'2026-08-17','419908560',2,NULL,'style fit',NULL,'01518999134',NULL,NULL,0.00,77.00,'1','2026-08-17 11:24:07','2026-08-17 11:25:36',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(36,'2026-08-18','532809233',2,NULL,'Camera BD',NULL,'01783315319',NULL,NULL,0.00,7.50,'1','2026-08-18 11:45:44','2026-08-18 11:47:21',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(37,'2026-08-18','263630302',2,NULL,'office',NULL,'1223434566798',NULL,NULL,0.00,2.20,'1','2026-08-18 12:50:21','2026-08-18 12:50:58',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(38,'2026-08-19','531280291',2,NULL,'Colors Fashion',NULL,'01923757644',NULL,NULL,0.00,15.00,'1','2026-08-19 09:21:22','2026-08-19 09:21:59',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(39,'2026-08-19','901675820',2,NULL,'Faysal',NULL,'01728981060',NULL,NULL,0.00,15.00,'1','2026-08-19 09:23:34','2026-08-19 12:32:46',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(40,'2026-08-20','979613969',2,NULL,'Khalid',NULL,'01812201208',NULL,NULL,0.00,0.00,'1','2026-08-20 11:11:42','2026-08-20 11:11:42',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(41,'2026-08-22','725619964',2,NULL,'Shamim',NULL,'01602547217',NULL,NULL,0.00,0.00,'1','2026-08-22 05:29:13','2026-08-22 05:29:13',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(42,'2026-08-22','508629082',2,NULL,'Maruf Hasan',NULL,'01777717935','Lalbagh, Dhaka',NULL,0.00,0.00,'1','2026-08-22 12:06:32','2026-08-22 13:22:02',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(43,'2026-08-22','168337473',2,NULL,'Odyssey',NULL,'01819638896',NULL,NULL,0.00,0.00,'1','2026-08-22 12:28:15','2026-08-22 12:28:15',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(44,'2026-08-23','320196767',2,NULL,'Rakhi Rong Fashion',NULL,'01711965745',NULL,NULL,0.00,0.00,'1','2026-08-23 09:58:33','2026-08-23 09:58:33',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(45,'2026-08-25','632518517',2,NULL,'FABRI STYLE',NULL,'01725486082',NULL,NULL,0.00,0.00,'1','2026-08-25 07:28:29','2026-08-25 07:28:29',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(46,'2026-08-25','204392771',2,NULL,'99 Market',NULL,'01844466694',NULL,NULL,0.00,0.00,'1','2026-08-25 07:30:57','2026-08-25 07:30:57',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(47,'2026-08-25','328520359',2,NULL,'Paper Scraps',NULL,'01820277051',NULL,NULL,0.00,0.00,'1','2026-08-25 12:35:11','2026-08-25 12:35:11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(48,'2026-08-27','758006336',2,NULL,'Rahul Vottacarjo',NULL,'01312899847',NULL,NULL,0.00,0.00,'1','2026-08-27 04:51:13','2026-08-27 04:51:13',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(49,'2026-08-27','613542889',2,NULL,'Al Baraka super shop',NULL,'01345592445',NULL,NULL,0.00,0.00,'1','2026-08-27 05:38:05','2026-08-27 05:38:05',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(50,'2026-08-27','315716515',2,NULL,'Sagor Telecom',NULL,'01715500297',NULL,NULL,0.00,0.00,'1','2026-08-27 05:40:18','2026-08-27 05:40:18',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(51,'2026-08-27','296306627',2,NULL,'Mayer Dua Electronics and Stationary',NULL,'8801772039132',NULL,NULL,0.00,0.00,'1','2026-08-27 06:31:22','2026-08-27 06:31:22',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(52,'2026-08-27','694116502',2,NULL,'Zerin Super shop',NULL,'+880 1741-971670',NULL,NULL,0.00,0.00,'1','2026-08-27 14:10:24','2026-08-27 14:10:24',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(53,'2026-08-30','270902783',2,NULL,'MAHUM',NULL,'01785758544',NULL,NULL,0.00,0.00,'1','2026-08-30 06:05:01','2026-08-30 06:05:01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(54,'2026-08-30','633122124',2,NULL,'BD Roadies',NULL,'01788372746',NULL,NULL,0.00,0.00,'1','2026-08-30 06:33:50','2026-08-30 06:33:50',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(55,'2026-09-07',NULL,1,NULL,'Walk-in Customer',NULL,'0000000000',NULL,NULL,0.00,0.00,'1','2026-09-06 18:29:14','2026-09-06 18:29:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `damage_items`
--

DROP TABLE IF EXISTS `damage_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `damage_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `damage_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `main_qty` bigint DEFAULT '0',
  `sub_qty` bigint DEFAULT '0',
  `rate` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `damage_items`
--

LOCK TABLES `damage_items` WRITE;
/*!40000 ALTER TABLE `damage_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `damage_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `damages`
--

DROP TABLE IF EXISTS `damages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `damages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `damages`
--

LOCK TABLES `damages` WRITE;
/*!40000 ALTER TABLE `damages` DISABLE KEYS */;
/*!40000 ALTER TABLE `damages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `designations`
--

DROP TABLE IF EXISTS `designations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `designations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `designations`
--

LOCK TABLES `designations` WRITE;
/*!40000 ALTER TABLE `designations` DISABLE KEYS */;
/*!40000 ALTER TABLE `designations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `discount_groups`
--

DROP TABLE IF EXISTS `discount_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `discount_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('percentage','fixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discount_groups`
--

LOCK TABLES `discount_groups` WRITE;
/*!40000 ALTER TABLE `discount_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `discount_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_payments`
--

DROP TABLE IF EXISTS `employee_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `employee_id` bigint unsigned NOT NULL,
  `month` date NOT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_id` bigint unsigned DEFAULT NULL,
  `payment` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '1',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employee_payments_employee_id_foreign` (`employee_id`),
  CONSTRAINT `employee_payments_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_payments`
--

LOCK TABLES `employee_payments` WRITE;
/*!40000 ALTER TABLE `employee_payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `employee_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `department_id` bigint unsigned DEFAULT NULL,
  `designation_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `father_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mother_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `joining_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `advance_payment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary_pay` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commission` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expense_categories`
--

DROP TABLE IF EXISTS `expense_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expense_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expense_categories`
--

LOCK TABLES `expense_categories` WRITE;
/*!40000 ALTER TABLE `expense_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `expense_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `bank_id` bigint unsigned NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_category_id_foreign` (`category_id`),
  KEY `expenses_bank_id_foreign` (`bank_id`),
  KEY `expenses_created_by_foreign` (`created_by`),
  CONSTRAINT `expenses_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `expense_categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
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
-- Table structure for table `hold_invoices`
--

DROP TABLE IF EXISTS `hold_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hold_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hold_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_items` int NOT NULL DEFAULT '0',
  `items_data` longtext COLLATE utf8mb4_unicode_ci,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `hold_invoices_hold_no_index` (`hold_no`),
  KEY `hold_invoices_branch_id_index` (`branch_id`),
  KEY `hold_invoices_user_id_index` (`user_id`),
  KEY `hold_invoices_customer_id_index` (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hold_invoices`
--

LOCK TABLES `hold_invoices` WRITE;
/*!40000 ALTER TABLE `hold_invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `hold_invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installment_schedules`
--

DROP TABLE IF EXISTS `installment_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `installment_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `installment_id` bigint unsigned NOT NULL,
  `installment_no` int NOT NULL,
  `due_date` date NOT NULL,
  `amount` double(15,2) NOT NULL,
  `paid_amount` double(15,2) NOT NULL DEFAULT '0.00',
  `paid_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `receipt_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_id` bigint unsigned DEFAULT NULL,
  `received_by` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `installment_schedules_installment_id_foreign` (`installment_id`),
  KEY `installment_schedules_bank_id_foreign` (`bank_id`),
  KEY `installment_schedules_received_by_foreign` (`received_by`),
  CONSTRAINT `installment_schedules_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `installment_schedules_installment_id_foreign` FOREIGN KEY (`installment_id`) REFERENCES `installments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `installment_schedules_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installment_schedules`
--

LOCK TABLES `installment_schedules` WRITE;
/*!40000 ALTER TABLE `installment_schedules` DISABLE KEYS */;
INSERT INTO `installment_schedules` VALUES (1,1,1,'2026-10-06',0.05,0.05,'2026-09-06','paid','INS-INV-0000019-#1',1,2,NULL,'2026-09-06 15:48:27','2026-09-06 16:13:22'),(2,1,2,'2026-11-05',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(3,1,3,'2026-12-05',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(4,1,4,'2027-01-04',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(5,1,5,'2027-02-03',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(6,1,6,'2027-03-05',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(7,1,7,'2027-04-04',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(8,1,8,'2027-05-04',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(9,1,9,'2027-06-03',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(10,1,10,'2027-07-03',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(11,1,11,'2027-08-02',0.05,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(12,1,12,'2027-09-01',0.00,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(13,2,1,'2026-10-06',0.35,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 16:20:30','2026-09-06 16:20:30'),(14,2,2,'2026-11-05',0.35,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 16:20:30','2026-09-06 16:20:30'),(15,2,3,'2026-12-05',0.36,0.00,NULL,'pending',NULL,NULL,NULL,NULL,'2026-09-06 16:20:30','2026-09-06 16:20:30');
/*!40000 ALTER TABLE `installment_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `installments`
--

DROP TABLE IF EXISTS `installments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `installments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `advance_pay` double(15,2) NOT NULL DEFAULT '0.00',
  `remaining_amount` double(15,2) NOT NULL DEFAULT '0.00',
  `total_installments` int NOT NULL DEFAULT '1',
  `interval_days` int NOT NULL DEFAULT '30',
  `interest_percentage` double(8,2) NOT NULL DEFAULT '0.00',
  `interest_amount` double(15,2) NOT NULL DEFAULT '0.00',
  `per_installment_amount` double(15,2) NOT NULL DEFAULT '0.00',
  `total_with_interest` double(15,2) NOT NULL DEFAULT '0.00',
  `first_due_date` date NOT NULL,
  `last_due_date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `installments_invoice_id_foreign` (`invoice_id`),
  KEY `installments_customer_id_foreign` (`customer_id`),
  KEY `installments_branch_id_foreign` (`branch_id`),
  KEY `installments_created_by_foreign` (`created_by`),
  CONSTRAINT `installments_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `installments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `installments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `installments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `installments`
--

LOCK TABLES `installments` WRITE;
/*!40000 ALTER TABLE `installments` DISABLE KEYS */;
INSERT INTO `installments` VALUES (1,97,53,2,0.00,0.55,12,30,0.00,0.00,0.05,0.55,'2026-10-06','2027-09-01','pending',2,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(2,98,54,2,0.00,1.06,3,30,0.00,0.00,0.35,1.06,'2026-10-06','2026-12-05','pending',2,'2026-09-06 16:20:30','2026-09-06 16:20:30');
/*!40000 ALTER TABLE `installments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_edit_logs`
--

DROP TABLE IF EXISTS `invoice_edit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_edit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `edit_date` date NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `old_value` text COLLATE utf8mb4_unicode_ci,
  `new_value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_edit_logs_invoice_id_index` (`invoice_id`),
  KEY `invoice_edit_logs_user_id_index` (`user_id`),
  KEY `invoice_edit_logs_edit_date_index` (`edit_date`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_edit_logs`
--

LOCK TABLES `invoice_edit_logs` WRITE;
/*!40000 ALTER TABLE `invoice_edit_logs` DISABLE KEYS */;
INSERT INTO `invoice_edit_logs` VALUES (1,14,1,'2026-08-07',4,'75mm X 100mm Direct Thermal Label Sticker (DT)','Modified Product','Updated 75mm X 100mm Direct Thermal Label Sticker (DT): Qty (6 → 10), Rate (300.00 → 300 Tk), Subtotal (1800.00 Tk) on 2026-08-07','Qty: 6, Rate: 300.00, Subtotal: 1800.00','Qty: 10, Rate: 300, Subtotal: 3000','2026-08-07 04:40:35','2026-08-07 04:40:35'),(2,14,1,'2026-08-07',4,'75mm X 100mm Direct Thermal Label Sticker (DT)','Modified Product','Updated 75mm X 100mm Direct Thermal Label Sticker (DT): Qty (10 → 6), Rate (300.00 → 300 Tk), Subtotal (3000.00 Tk) on 2026-08-07','Qty: 10, Rate: 300.00, Subtotal: 3000.00','Qty: 6, Rate: 300, Subtotal: 1800','2026-08-07 04:41:34','2026-08-07 04:41:34'),(3,4,1,'2026-08-08',21,'78mm X 51mm Thermal Pos Roll','Added Product','Added 50 Qty @ 50 Tk (Subtotal: 0 Tk) on 2026-08-08',NULL,'Qty: 50, Subtotal: 0','2026-08-08 05:46:45','2026-08-08 05:46:45'),(4,4,1,'2026-08-08',21,'78mm X 51mm Thermal Pos Roll','Removed Product','Removed 78mm X 51mm Thermal Pos Roll (Was 50 Qty @ 50.00 Tk) on 2026-08-08','Qty: 50, Subtotal: 0.00',NULL,'2026-08-08 06:05:34','2026-08-08 06:05:34'),(5,4,1,'2026-08-08',15,'Xprinter XP-80T Thermal POS Printer','Modified Product','Updated Xprinter XP-80T Thermal POS Printer: Qty (0 → 1), Rate (5500.00 → 5500 Tk), Subtotal (0.00 Tk) on 2026-08-08','Qty: 0, Rate: 5500.00, Subtotal: 0.00','Qty: 1, Rate: 5500, Subtotal: 5500','2026-08-08 06:17:17','2026-08-08 06:17:17'),(6,23,1,'2026-08-08',21,'78mm X 51mm Thermal Pos Roll','Modified Product','Updated 78mm X 51mm Thermal Pos Roll: Qty (10 → 10), Rate (50.00 → 50 Tk), Subtotal (500.00 Tk) on 2026-08-08','Qty: 10, Rate: 50.00, Subtotal: 500.00','Qty: 10, Rate: 50, Subtotal: 0','2026-08-08 06:22:25','2026-08-08 06:22:25'),(7,23,1,'2026-08-08',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (5000 → 5000), Rate (0.15 → 0.15 Tk), Subtotal (750.00 Tk) on 2026-08-08','Qty: 5000, Rate: 0.15, Subtotal: 750.00','Qty: 5000, Rate: 0.15, Subtotal: 0','2026-08-08 06:22:25','2026-08-08 06:22:25'),(8,23,1,'2026-08-08',15,'Xprinter XP-80T Thermal POS Printer','Modified Product','Updated Xprinter XP-80T Thermal POS Printer: Qty (1 → 1), Rate (5500.00 → 5000 Tk), Subtotal (5500.00 Tk) on 2026-08-08','Qty: 1, Rate: 5500.00, Subtotal: 5500.00','Qty: 1, Rate: 5000, Subtotal: 5000','2026-08-08 06:22:25','2026-08-08 06:22:25'),(9,23,1,'2026-08-08',38,'G-Printer GP-3120TUD Barcode Label Printer','Modified Product','Updated G-Printer GP-3120TUD Barcode Label Printer: Qty (1 → 1), Rate (7500.00 → 7000 Tk), Subtotal (7500.00 Tk) on 2026-08-08','Qty: 1, Rate: 7500.00, Subtotal: 7500.00','Qty: 1, Rate: 7000, Subtotal: 7000','2026-08-08 06:22:25','2026-08-08 06:22:25'),(10,14,1,'2026-08-08',21,'78mm X 51mm Thermal Pos Roll','Added Product','Added 25 Qty @ 50 Tk (Subtotal: 0 Tk) on 2026-08-08',NULL,'Qty: 25, Subtotal: 0','2026-08-08 06:24:47','2026-08-08 06:24:47'),(11,21,1,'2026-08-08',21,'78mm X 51mm Thermal Pos Roll','Modified Product','Updated 78mm X 51mm Thermal Pos Roll: Qty (10 → 35), Rate (50.00 → 50 Tk), Subtotal (500.00 Tk) on 2026-08-08','Qty: 10, Rate: 50.00, Subtotal: 500.00','Qty: 35, Rate: 50, Subtotal: 500','2026-08-08 06:27:34','2026-08-08 06:27:34'),(12,4,1,'2026-08-08',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Added Product','Added 10 Qty @ 0.15 Tk (Subtotal: 1.5 Tk) on 2026-08-08',NULL,'Qty: 10, Subtotal: 1.5','2026-08-08 06:34:33','2026-08-08 06:34:33'),(13,4,1,'2026-08-08',15,'Xprinter XP-80T Thermal POS Printer','Modified Product','Updated Xprinter XP-80T Thermal POS Printer: Qty (0 → 1), Rate (5500.00 → 5500 Tk), Subtotal (0.00 Tk) on 2026-08-08','Qty: 0, Rate: 5500.00, Subtotal: 0.00','Qty: 1, Rate: 5500, Subtotal: 5500','2026-08-08 06:35:20','2026-08-08 06:35:20'),(14,4,1,'2026-08-08',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Removed Product','Removed 38mm X 25mm Direct Thermal Label Sticker (DT (Was 10 Qty @ 0.15 Tk) on 2026-08-08','Qty: 10, Subtotal: 1.50',NULL,'2026-08-08 06:35:20','2026-08-08 06:35:20'),(15,4,2,'2026-08-08',7,'45mm X 30mm Direct Thermal Label Sticker(DT)','Added Product','Added 1 Qty @ 0.15 Tk (Subtotal: 0.15 Tk) on 2026-08-08',NULL,'Qty: 1, Subtotal: 0.15','2026-08-08 06:42:58','2026-08-08 06:42:58'),(16,23,1,'2026-08-08',71,'PC AI','Added Product','Added 1 Qty @ 15000 Tk (Subtotal: 15000 Tk) on 2026-08-08',NULL,'Qty: 1, Subtotal: 15000','2026-08-08 10:39:58','2026-08-08 10:39:58'),(17,29,1,'2026-08-09',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (20000 → 5000), Rate (0.15 → 0.15 Tk), Subtotal (3000.00 Tk) on 2026-08-09','Qty: 20000, Rate: 0.15, Subtotal: 3000.00','Qty: 5000, Rate: 0.15, Subtotal: 750','2026-08-09 09:48:27','2026-08-09 09:48:27'),(18,4,1,'2026-08-10',15,'Xprinter XP-80T Thermal POS Printer','Modified Product','Updated Xprinter XP-80T Thermal POS Printer: Qty (0 → 1), Rate (5500.00 → 5500 Tk), Subtotal (0.00 Tk) on 2026-08-10','Qty: 0, Rate: 5500.00, Subtotal: 0.00','Qty: 1, Rate: 5500, Subtotal: 5500','2026-08-10 12:33:52','2026-08-10 12:33:52'),(19,4,1,'2026-08-12',7,'45mm X 30mm Direct Thermal Label Sticker(DT)','Removed Product','Removed 45mm X 30mm Direct Thermal Label Sticker(DT) (Was 1 Qty @ 0.15 Tk) on 2026-08-12','Qty: 1, Subtotal: 0.15',NULL,'2026-08-12 04:26:52','2026-08-12 04:26:52'),(20,4,1,'2026-08-12',7,'45mm X 30mm Direct Thermal Label Sticker(DT)','Removed Product','Removed 45mm X 30mm Direct Thermal Label Sticker(DT) (Was 1 Qty @ 0.15 Tk) on 2026-08-12','Qty: 1, Subtotal: 0.15',NULL,'2026-08-12 04:26:52','2026-08-12 04:26:52'),(21,25,1,'2026-08-20',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (5000 → 25000), Rate (0.15 → 0.15 Tk), Subtotal (0.00 Tk) on 2026-08-20','Qty: 5000, Rate: 0.15, Subtotal: 0.00','Qty: 25000, Rate: 0.15, Subtotal: 0','2026-08-20 03:46:56','2026-08-20 03:46:56'),(22,25,1,'2026-08-20',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (25000 → 5000), Rate (0.15 → 0.15 Tk), Subtotal (0.00 Tk) on 2026-08-20','Qty: 25000, Rate: 0.15, Subtotal: 0.00','Qty: 5000, Rate: 0.15, Subtotal: 0','2026-08-20 04:18:58','2026-08-20 04:18:58'),(23,14,1,'2026-08-20',4,'75mm X 100mm Direct Thermal Label Sticker (DT)','Modified Product','Updated 75mm X 100mm Direct Thermal Label Sticker (DT): Qty (6 → 3000), Rate (300.00 → 0.3 Tk), Subtotal (1800.00 Tk) on 2026-08-20','Qty: 6, Rate: 300.00, Subtotal: 1800.00','Qty: 3000, Rate: 0.3, Subtotal: 900','2026-08-20 08:13:09','2026-08-20 08:13:09'),(24,31,1,'2026-08-29',7,'45mm X 30mm Direct Thermal Label Sticker(DT)','Added Product','Added 10000 Qty @ 0.15 Tk (Subtotal: 0 Tk) on 2026-08-29',NULL,'Qty: 10000, Subtotal: 0','2026-08-29 14:37:39','2026-08-29 14:37:39'),(25,24,1,'2026-08-29',21,'78mm X 51mm Thermal Pos Roll','Modified Product','Updated 78mm X 51mm Thermal Pos Roll: Qty (70 → 100), Rate (50.00 → 50 Tk), Subtotal (3500.00 Tk) on 2026-08-29','Qty: 70, Rate: 50.00, Subtotal: 3500.00','Qty: 100, Rate: 50, Subtotal: 5000','2026-08-29 14:39:03','2026-08-29 14:39:03'),(26,24,1,'2026-08-29',21,'78mm X 51mm Thermal Pos Roll','Modified Product','Updated 78mm X 51mm Thermal Pos Roll: Qty (100 → 110), Rate (50.00 → 50 Tk), Subtotal (5000.00 Tk) on 2026-08-29','Qty: 100, Rate: 50.00, Subtotal: 5000.00','Qty: 110, Rate: 50, Subtotal: 5500','2026-08-29 14:40:14','2026-08-29 14:40:14'),(27,46,1,'2026-08-29',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (12000 → 32000), Rate (0.15 → 0.15 Tk), Subtotal (1800.00 Tk) on 2026-08-29','Qty: 12000, Rate: 0.15, Subtotal: 1800.00','Qty: 32000, Rate: 0.15, Subtotal: 4800','2026-08-29 14:45:01','2026-08-29 14:45:01'),(28,46,1,'2026-08-29',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (32000 → 32000), Rate (0.15 → 0.15 Tk), Subtotal (4800.00 Tk) on 2026-08-29','Qty: 32000, Rate: 0.15, Subtotal: 4800.00','Qty: 32000, Rate: 0.15, Subtotal: 300','2026-08-29 14:45:46','2026-08-29 14:45:46'),(29,46,1,'2026-08-29',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Modified Product','Updated 38mm X 25mm Direct Thermal Label Sticker (DT: Qty (32000 → 22000), Rate (0.15 → 0.15 Tk), Subtotal (300.00 Tk) on 2026-08-29','Qty: 32000, Rate: 0.15, Subtotal: 300.00','Qty: 22000, Rate: 0.15, Subtotal: 1800','2026-08-29 14:50:34','2026-08-29 14:50:34'),(30,53,1,'2026-08-29',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Added Product','Added 15000 Qty @ 0.15 Tk (Subtotal: 0 Tk) on 2026-08-29',NULL,'Qty: 15000, Subtotal: 0','2026-08-29 14:56:01','2026-08-29 14:56:01'),(31,64,1,'2026-08-29',4,'75mm X 100mm Direct Thermal Label Sticker (DT)','Modified Product','Updated 75mm X 100mm Direct Thermal Label Sticker (DT): Qty (10 → 5000), Rate (0.90 → 0.9 Tk), Subtotal (9.00 Tk) on 2026-08-29','Qty: 10, Rate: 0.90, Subtotal: 9.00','Qty: 5000, Rate: 0.9, Subtotal: 0','2026-08-29 14:57:32','2026-08-29 14:57:32'),(32,27,1,'2026-08-29',2,'38mm X 25mm Direct Thermal Label Sticker (DT','Added Product','Added 10000 Qty @ 0.15 Tk (Subtotal: 0 Tk) on 2026-08-29',NULL,'Qty: 10000, Subtotal: 0','2026-08-29 14:59:58','2026-08-29 14:59:58');
/*!40000 ALTER TABLE `invoice_edit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoice_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `warranty` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `product_discount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `main_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `sub_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_main` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_sub` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_main` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_sub` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `inv_subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `pur_subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_return` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` text COLLATE utf8mb4_unicode_ci,
  `warranty_value` int DEFAULT NULL,
  `warranty_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_invoice_id_foreign` (`invoice_id`),
  KEY `invoice_items_product_id_foreign` (`product_id`),
  CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoice_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=287 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_items`
--

LOCK TABLES `invoice_items` WRITE;
/*!40000 ALTER TABLE `invoice_items` DISABLE KEYS */;
INSERT INTO `invoice_items` VALUES (6,'2026-08-02',2,5,18,NULL,NULL,NULL,5700.00,'0',1.00,0.00,5700.00,1.00,0.00,5700.00,0.00,0.00,0.00,0.00,0.00,'1','1','2026-08-02 07:16:23','2026-08-13 06:32:57','',NULL,'Day'),(7,'2026-08-02',2,5,20,NULL,NULL,NULL,4000.00,'0',1.00,0.00,4000.00,1.00,0.00,4000.00,0.00,0.00,0.00,0.00,0.00,'1','1','2026-08-02 07:16:23','2026-08-13 06:32:57',NULL,NULL,'Day'),(34,'2026-08-04',2,18,26,NULL,NULL,NULL,0.39,'0',100000.00,0.00,39000.00,0.00,0.00,0.00,100000.00,0.00,39000.00,39000.00,36000.00,'0','1','2026-08-06 06:53:47','2026-08-06 06:53:47',NULL,NULL,'Day'),(35,'2026-08-04',2,18,6,NULL,NULL,NULL,0.15,'0',200000.00,0.00,30000.00,0.00,0.00,0.00,200000.00,0.00,30000.00,30000.00,26000.00,'0','1','2026-08-06 06:53:47','2026-08-06 06:53:47',NULL,NULL,'Day'),(36,'2026-08-04',2,18,21,NULL,NULL,NULL,39.00,'0',1020.00,0.00,39780.00,0.00,0.00,0.00,1020.00,0.00,39780.00,39780.00,40650.00,'0','1','2026-08-06 06:53:47','2026-08-06 06:53:47',NULL,NULL,'Day'),(37,'2026-08-05',2,19,22,NULL,NULL,NULL,11500.00,'0',2.00,0.00,23000.00,0.00,0.00,0.00,2.00,0.00,23000.00,23000.00,22000.00,'0','1','2026-08-06 06:55:03','2026-08-06 06:55:03','A4000100630170\nA4000100630025',NULL,'Day'),(70,'2026-08-02',2,6,21,NULL,NULL,NULL,50.00,'0',200.00,0.00,10000.00,0.00,0.00,0.00,200.00,0.00,10000.00,10000.00,7610.00,'0','1','2026-08-08 06:20:44','2026-08-08 06:20:44',NULL,NULL,NULL),(78,'2026-08-06',2,21,2,NULL,NULL,NULL,0.15,'0',10000.00,0.00,1500.00,0.00,0.00,0.00,10000.00,0.00,1500.00,1500.00,900.00,'0','1','2026-08-08 06:27:34','2026-08-30 19:38:07',NULL,NULL,NULL),(79,'2026-08-06',2,21,21,NULL,NULL,NULL,50.00,'1250',35.00,0.00,500.00,0.00,0.00,0.00,35.00,0.00,500.00,500.00,1295.00,'0','1','2026-08-08 06:27:34','2026-08-08 06:27:34',NULL,NULL,NULL),(80,'2026-08-06',2,21,10,NULL,NULL,NULL,3500.00,'0',1.00,0.00,3500.00,0.00,0.00,0.00,1.00,0.00,3500.00,3500.00,2500.00,'0','1','2026-08-08 06:27:34','2026-08-17 10:37:23','6030300010R7',NULL,NULL),(81,'2026-08-06',2,21,16,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,6700.00,'0','1','2026-08-08 06:27:34','2026-08-08 06:27:34','3.02.05.0032456513600904',NULL,NULL),(82,'2026-08-06',2,21,15,NULL,NULL,NULL,5500.00,'0',1.00,0.00,5500.00,0.00,0.00,0.00,1.00,0.00,5500.00,5500.00,4200.00,'0','1','2026-08-08 06:27:34','2026-08-08 06:27:34','80TBKUS2CA50290',NULL,NULL),(92,'2026-08-08',2,26,21,NULL,NULL,NULL,39.00,'0',300.00,0.00,11700.00,0.00,0.00,0.00,300.00,0.00,11700.00,11700.00,11100.00,'0','1','2026-08-08 09:26:51','2026-08-08 09:26:51',NULL,NULL,'Day'),(93,'2026-08-08',2,26,26,NULL,NULL,NULL,0.39,'0',50000.00,0.00,19500.00,0.00,0.00,0.00,50000.00,0.00,19500.00,19500.00,18000.00,'0','1','2026-08-08 09:26:51','2026-08-08 09:26:51',NULL,NULL,'Day'),(94,'2026-08-08',2,26,23,NULL,NULL,NULL,0.15,'0',200000.00,0.00,30000.00,0.00,0.00,0.00,200000.00,0.00,30000.00,30000.00,26000.00,'0','1','2026-08-08 09:26:52','2026-08-17 07:46:24',NULL,NULL,'Day'),(97,'2026-08-08',2,28,20,NULL,NULL,NULL,4000.00,'0',3.00,0.00,12000.00,0.00,0.00,0.00,3.00,0.00,12000.00,12000.00,9000.00,'0','1','2026-08-08 10:21:39','2026-08-08 10:21:39',NULL,NULL,'Day'),(110,'2026-08-09',2,30,21,NULL,NULL,NULL,50.00,'0',8.00,0.00,400.00,0.00,0.00,0.00,8.00,0.00,400.00,400.00,296.00,'0','1','2026-08-09 09:53:30','2026-08-09 09:53:30',NULL,NULL,'Day'),(111,'2026-08-09',2,30,2,NULL,NULL,NULL,0.15,'0',5000.00,0.00,750.00,0.00,0.00,0.00,5000.00,0.00,750.00,750.00,450.00,'0','1','2026-08-09 09:53:30','2026-08-30 19:38:07',NULL,NULL,'Day'),(120,'2026-08-10',2,34,2,NULL,NULL,NULL,0.12,'0',10000.00,0.00,1200.00,0.00,0.00,0.00,10000.00,0.00,1200.00,1200.00,900.00,'0','1','2026-08-10 12:37:14','2026-08-30 19:38:07',NULL,NULL,'Day'),(121,'2026-08-11',2,35,2,NULL,NULL,NULL,0.15,'0',12000.00,0.00,1800.00,0.00,0.00,0.00,12000.00,0.00,1800.00,1800.00,1080.00,'0','1','2026-08-11 07:42:56','2026-08-30 19:38:07',NULL,NULL,'Day'),(122,'2026-08-11',2,36,21,NULL,NULL,NULL,50.00,'500',10.00,0.00,0.00,0.00,0.00,0.00,10.00,0.00,0.00,0.00,370.00,'0','1','2026-08-11 09:16:19','2026-08-11 09:16:19',NULL,NULL,'Day'),(123,'2026-08-11',2,36,15,NULL,NULL,NULL,5000.00,'0',1.00,0.00,5000.00,0.00,0.00,0.00,1.00,0.00,5000.00,5000.00,4200.00,'0','1','2026-08-11 09:16:19','2026-08-11 09:16:19','80TBKUS2CA50298',NULL,'Day'),(124,'2026-08-11',2,36,45,NULL,NULL,NULL,23000.00,'0',1.00,0.00,23000.00,0.00,0.00,0.00,1.00,0.00,23000.00,23000.00,19500.00,'0','1','2026-08-11 09:16:19','2026-08-11 09:16:19',NULL,NULL,'Day'),(128,'2026-08-09',2,38,3,NULL,NULL,NULL,0.60,'0',6000.00,0.00,3600.00,0.00,0.00,0.00,6000.00,0.00,3600.00,3600.00,1560.00,'0','1','2026-08-11 11:43:08','2026-08-30 19:38:07',NULL,NULL,NULL),(129,'2026-08-11',2,39,3,NULL,NULL,NULL,0.60,'0',2500.00,0.00,1500.00,0.00,0.00,0.00,2500.00,0.00,1500.00,1500.00,650.00,'0','1','2026-08-11 11:44:19','2026-08-30 19:38:07',NULL,NULL,'Day'),(130,'2026-08-11',2,40,4,NULL,NULL,NULL,0.60,'0',2500.00,0.00,1500.00,0.00,0.00,0.00,2500.00,0.00,1500.00,1500.00,2048.00,'0','1','2026-08-11 11:58:11','2026-08-11 11:58:11',NULL,NULL,'Day'),(133,'2026-08-02',2,4,15,NULL,NULL,NULL,5500.00,'0',1.00,0.00,5500.00,1.00,0.00,5500.00,0.00,0.00,0.00,0.00,0.00,'1','1','2026-08-12 04:29:54','2026-08-13 06:33:34','',NULL,NULL),(134,'2026-08-13',2,41,2,NULL,NULL,NULL,0.15,'0',10000.00,0.00,1500.00,0.00,0.00,0.00,10000.00,0.00,1500.00,1500.00,900.00,'0','1','2026-08-13 12:12:19','2026-08-30 19:38:07',NULL,NULL,'Day'),(135,'2026-08-13',2,41,21,NULL,NULL,NULL,50.00,'0',50.00,0.00,2500.00,0.00,0.00,0.00,50.00,0.00,2500.00,2500.00,1850.00,'0','1','2026-08-13 12:12:19','2026-08-13 12:12:19',NULL,NULL,'Day'),(136,'2026-08-10',2,42,12,NULL,NULL,NULL,6000.00,'0',1.00,0.00,6000.00,0.00,0.00,0.00,1.00,0.00,6000.00,6000.00,1500.00,'0','1','2026-08-16 06:27:57','2026-08-16 06:27:57','5092300007D4',NULL,'Day'),(137,'2026-08-10',2,42,90,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,6500.00,'0','1','2026-08-16 06:27:57','2026-08-16 06:27:57',NULL,NULL,'Day'),(138,'2026-08-10',2,42,17,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,6500.00,'0','1','2026-08-16 06:27:57','2026-08-16 06:27:57','328010000480010',NULL,'Day'),(139,'2026-08-10',2,42,45,NULL,NULL,NULL,72000.00,'0',1.00,0.00,72000.00,0.00,0.00,0.00,1.00,0.00,72000.00,72000.00,19500.00,'0','1','2026-08-16 06:27:57','2026-08-16 06:27:57',NULL,NULL,'Day'),(140,'2026-08-15',2,43,89,NULL,NULL,NULL,200.00,'0',10.00,0.00,2000.00,0.00,0.00,0.00,10.00,0.00,2000.00,2000.00,1300.00,'0','1','2026-08-16 06:34:13','2026-08-19 11:31:01',NULL,NULL,'Day'),(142,'2026-08-15',2,44,21,NULL,NULL,NULL,50.00,'0',100.00,0.00,5000.00,0.00,0.00,0.00,100.00,0.00,5000.00,5000.00,3700.00,'0','1','2026-08-16 06:37:08','2026-08-16 06:37:08',NULL,NULL,NULL),(143,'2026-08-15',2,45,21,NULL,NULL,NULL,50.00,'0',10.00,0.00,500.00,0.00,0.00,0.00,10.00,0.00,500.00,500.00,370.00,'0','1','2026-08-16 06:38:19','2026-08-16 06:38:19',NULL,NULL,'Day'),(145,'2026-08-06',2,47,38,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5800.00,'0','1','2026-08-17 09:57:11','2026-08-17 09:57:11','3.02.05.0036656532300424',NULL,'Day'),(146,'2026-08-17',2,48,21,NULL,NULL,NULL,50.00,'0',20.00,0.00,1000.00,0.00,0.00,0.00,20.00,0.00,1000.00,1000.00,740.00,'0','1','2026-08-17 09:59:21','2026-08-17 09:59:21',NULL,NULL,'Day'),(147,'2026-08-17',2,48,23,NULL,NULL,NULL,0.18,'0',20000.00,0.00,3600.00,0.00,0.00,0.00,20000.00,0.00,3600.00,3600.00,2600.00,'0','1','2026-08-17 09:59:21','2026-08-17 09:59:21',NULL,NULL,'Day'),(148,'2026-08-17',2,49,4,NULL,NULL,NULL,0.90,'0',1000.00,0.00,900.00,0.00,0.00,0.00,1000.00,0.00,900.00,900.00,500.00,'0','1','2026-08-17 10:08:26','2026-08-17 10:08:26',NULL,NULL,'Day'),(149,'2026-08-17',2,49,10,NULL,NULL,NULL,3500.00,'0',1.00,0.00,3500.00,0.00,0.00,0.00,1.00,0.00,3500.00,3500.00,2350.00,'0','1','2026-08-17 10:08:26','2026-08-17 10:37:23','6051900079R7',NULL,'Day'),(150,'2026-08-17',2,49,38,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5800.00,'0','1','2026-08-17 10:08:26','2026-08-17 10:08:26','3.02.05.0036656532300282',NULL,'Day'),(151,'2026-08-17',2,50,4,NULL,NULL,NULL,0.70,'0',1000.00,0.00,700.00,0.00,0.00,0.00,1000.00,0.00,700.00,700.00,500.00,'0','1','2026-08-17 11:25:36','2026-08-17 11:25:36',NULL,NULL,'Day'),(152,'2026-08-17',2,50,38,NULL,NULL,NULL,7500.00,'500',1.00,0.00,7000.00,0.00,0.00,0.00,1.00,0.00,7000.00,7000.00,5340.00,'0','1','2026-08-17 11:25:36','2026-08-17 11:25:36','3.02.05.0036656532300167',NULL,'Day'),(158,'2026-08-18',2,52,2,NULL,NULL,NULL,0.15,'0',5000.00,0.00,750.00,0.00,0.00,0.00,5000.00,0.00,750.00,750.00,450.00,'0','1','2026-08-18 11:47:21','2026-08-30 19:38:07',NULL,NULL,'Day'),(160,'2026-08-19',2,54,2,NULL,NULL,NULL,0.15,'0',10000.00,0.00,1500.00,0.00,0.00,0.00,10000.00,0.00,1500.00,1500.00,900.00,'0','1','2026-08-19 09:21:59','2026-08-30 19:38:07',NULL,NULL,'Day'),(163,'2026-08-06',2,57,71,NULL,NULL,NULL,15000.00,'0',1.00,0.00,15000.00,0.00,0.00,0.00,1.00,0.00,15000.00,15000.00,1.00,'0','1','2026-08-19 12:50:43','2026-08-27 09:25:02',NULL,NULL,'Day'),(164,'2026-08-06',2,57,2,NULL,NULL,NULL,0.15,'0',5000.00,0.00,750.00,0.00,0.00,0.00,5000.00,0.00,750.00,750.00,450.00,'0','1','2026-08-19 12:50:43','2026-08-30 19:38:07',NULL,NULL,'Day'),(165,'2026-08-06',2,57,21,NULL,NULL,NULL,50.00,'0',10.00,0.00,500.00,0.00,0.00,0.00,10.00,0.00,500.00,500.00,370.00,'0','1','2026-08-19 12:50:43','2026-08-19 12:50:43',NULL,NULL,'Day'),(166,'2026-08-06',2,57,9,NULL,NULL,NULL,2000.00,'0',1.00,0.00,2000.00,0.00,0.00,0.00,1.00,0.00,2000.00,2000.00,1500.00,'0','1','2026-08-19 12:50:43','2026-08-19 12:50:43','603030003575',NULL,'Day'),(167,'2026-08-06',2,57,15,NULL,NULL,NULL,5500.00,'0',1.00,0.00,5500.00,0.00,0.00,0.00,1.00,0.00,5500.00,5500.00,4200.00,'0','1','2026-08-19 12:50:43','2026-08-19 12:50:43','80TBKUS2CA50294',NULL,'Day'),(168,'2026-08-06',2,57,38,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5800.00,'0','1','2026-08-19 12:50:43','2026-08-19 12:50:43','3.02.05.0036656532300308',NULL,'Day'),(174,'2026-03-08',2,25,2,NULL,NULL,NULL,0.15,'750.',5000.00,0.00,0.00,0.00,0.00,0.00,5000.00,0.00,0.00,0.00,450.00,'0','1','2026-08-20 04:18:58','2026-08-30 19:38:07',NULL,NULL,NULL),(175,'2026-03-08',2,25,21,NULL,NULL,NULL,50.00,'1000',20.00,0.00,0.00,0.00,0.00,0.00,20.00,0.00,0.00,0.00,740.00,'0','1','2026-08-20 04:18:58','2026-08-20 04:18:58',NULL,NULL,NULL),(176,'2026-03-08',2,25,9,NULL,NULL,NULL,2000.00,'0',1.00,0.00,2000.00,0.00,0.00,0.00,1.00,0.00,2000.00,2000.00,1500.00,'0','1','2026-08-20 04:18:58','2026-08-20 04:18:58','603030004775',NULL,NULL),(177,'2026-03-08',2,25,15,NULL,NULL,NULL,5000.00,'0',1.00,0.00,5000.00,0.00,0.00,0.00,1.00,0.00,5000.00,5000.00,4200.00,'0','1','2026-08-20 04:18:58','2026-08-20 04:18:58','80TBKUS2CA50289',NULL,NULL),(178,'2026-03-08',2,25,38,NULL,NULL,NULL,7000.00,'0',1.00,0.00,7000.00,0.00,0.00,0.00,1.00,0.00,7000.00,7000.00,5800.00,'0','1','2026-08-20 04:18:58','2026-08-20 04:18:58','3.02.05.0036656532300479',NULL,NULL),(179,'2026-08-19',2,58,21,NULL,NULL,NULL,50.00,NULL,1.00,0.00,50.00,0.00,0.00,0.00,1.00,0.00,50.00,50.00,37.00,'0','1','2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL,'Day'),(180,'2026-08-19',2,58,14,NULL,NULL,NULL,450.00,NULL,1.00,0.00,450.00,0.00,0.00,0.00,1.00,0.00,450.00,450.00,150.00,'0','1','2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL,'Day'),(181,'2026-08-19',2,58,26,NULL,NULL,NULL,0.60,NULL,1000.00,0.00,600.00,0.00,0.00,0.00,1000.00,0.00,600.00,600.00,360.00,'0','1','2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL,'Day'),(182,'2026-08-19',2,58,6,NULL,NULL,NULL,0.15,NULL,1000.00,0.00,150.00,0.00,0.00,0.00,1000.00,0.00,150.00,150.00,130.00,'0','1','2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL,'Day'),(183,'2026-08-19',2,58,23,NULL,NULL,NULL,0.22,NULL,1000.00,0.00,220.00,0.00,0.00,0.00,1000.00,0.00,220.00,220.00,130.00,'0','1','2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL,'Day'),(184,'2026-08-20',2,59,6,NULL,NULL,NULL,0.15,'0',4000.00,0.00,600.00,0.00,0.00,0.00,4000.00,0.00,600.00,600.00,520.00,'0','1','2026-08-20 08:08:07','2026-08-20 08:08:07',NULL,NULL,'Day'),(185,'2026-08-20',2,60,14,NULL,NULL,NULL,450.00,'0',1.00,0.00,450.00,0.00,0.00,0.00,1.00,0.00,450.00,450.00,150.00,'0','1','2026-08-20 08:09:11','2026-08-20 08:09:11',NULL,NULL,'Day'),(186,'2026-08-04',2,14,21,NULL,NULL,NULL,50.00,'1250',25.00,0.00,0.00,0.00,0.00,0.00,25.00,0.00,0.00,0.00,925.00,'0','1','2026-08-20 08:13:09','2026-08-20 08:13:09',NULL,NULL,NULL),(187,'2026-08-04',2,14,4,NULL,NULL,NULL,0.30,'0',3000.00,0.00,900.00,0.00,0.00,0.00,3000.00,0.00,900.00,900.00,1500.00,'0','1','2026-08-20 08:13:09','2026-08-20 08:13:09',NULL,NULL,NULL),(188,'2026-08-01',2,61,4,NULL,NULL,NULL,0.90,'0',4000.00,0.00,3600.00,0.00,0.00,0.00,4000.00,0.00,3600.00,3600.00,1925.50,'0','1','2026-08-20 08:17:26','2026-08-20 08:17:26',NULL,NULL,'Day'),(189,'2026-08-01',2,61,2,NULL,NULL,NULL,0.15,'0',3000.00,0.00,450.00,0.00,0.00,0.00,3000.00,0.00,450.00,450.00,270.00,'0','1','2026-08-20 08:17:26','2026-08-30 19:38:07',NULL,NULL,'Day'),(190,'2026-07-31',2,62,3,NULL,NULL,NULL,0.60,'0',10000.00,0.00,6000.00,0.00,0.00,0.00,10000.00,0.00,6000.00,6000.00,2600.00,'0','1','2026-08-20 08:19:34','2026-08-30 19:38:07',NULL,NULL,'Day'),(191,'2026-08-01',2,63,3,NULL,NULL,NULL,0.60,'0',7500.00,0.00,4500.00,0.00,0.00,0.00,7500.00,0.00,4500.00,4500.00,1950.00,'0','1','2026-08-20 08:21:52','2026-08-30 19:38:07',NULL,NULL,'Day'),(193,'2026-08-19',2,65,5,NULL,NULL,NULL,30.00,'0',20.00,0.00,600.00,0.00,0.00,0.00,20.00,0.00,600.00,600.00,320.00,'0','1','2026-08-20 08:29:43','2026-08-20 08:29:43',NULL,NULL,'Day'),(194,'2026-08-20',2,66,16,NULL,NULL,NULL,7000.00,'0',1.00,0.00,7000.00,0.00,0.00,0.00,1.00,0.00,7000.00,7000.00,6700.00,'0','1','2026-08-20 11:12:30','2026-08-20 11:12:30','3.02.05.0032456513600905',NULL,'Day'),(195,'2026-08-20',2,67,3,NULL,NULL,NULL,0.42,'0',10000.00,0.00,4200.00,0.00,0.00,0.00,10000.00,0.00,4200.00,4200.00,2600.00,'0','1','2026-08-20 12:49:54','2026-08-30 19:38:07',NULL,NULL,'Day'),(196,'2026-08-20',2,68,4,NULL,NULL,NULL,0.60,'0',2500.00,0.00,1500.00,0.00,0.00,0.00,2500.00,0.00,1500.00,1500.00,1125.00,'0','1','2026-08-20 13:46:35','2026-08-20 13:46:35',NULL,NULL,'Day'),(197,'2026-08-20',2,69,4,NULL,NULL,NULL,0.60,'0',2500.00,0.00,1500.00,0.00,0.00,0.00,2500.00,0.00,1500.00,1500.00,1125.00,'0','1','2026-08-22 04:42:39','2026-08-22 04:42:39',NULL,NULL,'Day'),(198,'2026-08-22',2,70,21,NULL,NULL,NULL,55.00,'0',40.00,0.00,2200.00,0.00,0.00,0.00,40.00,0.00,2200.00,2200.00,1480.00,'0','1','2026-08-22 05:30:34','2026-08-22 05:30:34',NULL,NULL,'Day'),(200,'2026-08-22',2,72,2,NULL,NULL,NULL,0.15,NULL,5000.00,0.00,750.00,0.00,0.00,0.00,5000.00,0.00,750.00,750.00,450.00,'0','1','2026-08-22 12:30:30','2026-08-30 19:38:07',NULL,NULL,'Day'),(201,'2026-08-22',2,72,21,NULL,NULL,NULL,50.00,'0',9.00,0.00,450.00,0.00,0.00,0.00,9.00,0.00,450.00,450.00,333.00,'0','1','2026-08-22 12:30:30','2026-08-22 12:30:30',NULL,NULL,'Day'),(202,'2026-08-22',2,72,38,NULL,NULL,NULL,7000.00,'0',1.00,0.00,7000.00,0.00,0.00,0.00,1.00,0.00,7000.00,7000.00,5800.00,'0','1','2026-08-22 12:30:30','2026-08-22 12:30:30','3.02.05.0036656532300133',NULL,'Day'),(203,'2026-08-22',2,73,21,NULL,NULL,NULL,45.00,'0',100.00,0.00,4500.00,0.00,0.00,0.00,100.00,0.00,4500.00,4500.00,3700.00,'0','1','2026-08-22 13:22:31','2026-08-22 13:22:31',NULL,NULL,'Day'),(204,'2026-08-22',2,74,54,NULL,NULL,NULL,0.16,'0',110000.00,0.00,17600.00,0.00,0.00,0.00,110000.00,0.00,17600.00,17600.00,13200.00,'0','1','2026-08-22 13:38:33','2026-08-22 13:38:33',NULL,NULL,'Day'),(210,'2026-08-24',2,76,2,NULL,NULL,NULL,0.15,'0',2000.00,0.00,300.00,0.00,0.00,0.00,2000.00,0.00,300.00,300.00,180.00,'0','1','2026-08-24 04:36:07','2026-08-30 19:38:07',NULL,NULL,'Day'),(211,'2026-08-24',2,76,49,NULL,NULL,NULL,2000.00,'0',1.00,0.00,2000.00,0.00,0.00,0.00,1.00,0.00,2000.00,2000.00,1500.00,'0','1','2026-08-24 04:36:07','2026-08-24 04:36:07','26030174',NULL,'Day'),(212,'2026-08-24',2,76,38,NULL,NULL,NULL,7000.00,'0',1.00,0.00,7000.00,0.00,0.00,0.00,1.00,0.00,7000.00,7000.00,5340.00,'0','1','2026-08-24 04:36:07','2026-08-24 04:36:07','3.02.05.0035955622800398',NULL,'Day'),(213,'2026-08-25',2,77,26,NULL,NULL,NULL,0.39,'0',100000.00,0.00,39000.00,0.00,0.00,0.00,100000.00,0.00,39000.00,39000.00,36000.00,'0','1','2026-08-25 07:12:24','2026-08-25 07:12:24',NULL,NULL,'Month'),(214,'2026-08-25',2,78,21,NULL,NULL,NULL,60.00,'0',10.00,0.00,600.00,0.00,0.00,0.00,10.00,0.00,600.00,600.00,370.00,'0','1','2026-08-25 07:33:44','2026-08-25 07:33:44',NULL,NULL,'Month'),(216,'2026-08-25',2,80,21,NULL,NULL,NULL,50.00,'0',10.00,0.00,500.00,0.00,0.00,0.00,10.00,0.00,500.00,500.00,370.00,'0','1','2026-08-25 07:43:21','2026-08-25 07:43:21',NULL,NULL,'Month'),(217,'2026-08-25',2,80,2,NULL,NULL,NULL,0.15,'0',10000.00,0.00,1500.00,0.00,0.00,0.00,10000.00,0.00,1500.00,1500.00,900.00,'0','1','2026-08-25 07:43:21','2026-08-30 19:38:07',NULL,NULL,'Month'),(218,'2026-08-25',2,80,96,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5800.00,'0','1','2026-08-25 07:43:21','2026-08-25 07:43:21','T361UBWUS2ER30109',NULL,'Month'),(219,'2026-08-25',2,80,95,NULL,NULL,NULL,5300.00,'0',1.00,0.00,5300.00,0.00,0.00,0.00,1.00,0.00,5300.00,5300.00,4600.00,'0','1','2026-08-25 07:43:21','2026-08-25 07:43:21',NULL,NULL,'Month'),(220,'2026-08-25',2,80,94,NULL,NULL,NULL,11000.00,'0',1.00,0.00,11000.00,0.00,0.00,0.00,1.00,0.00,11000.00,11000.00,10000.00,'0','1','2026-08-25 07:43:21','2026-08-25 07:43:21','3.01.05.0062822101100566',NULL,'Month'),(221,'2026-08-25',2,80,93,NULL,NULL,NULL,5500.00,'0',1.00,0.00,5500.00,0.00,0.00,0.00,1.00,0.00,5500.00,5500.00,4500.00,'0','1','2026-08-25 07:43:21','2026-08-25 07:43:21','S/N31025100048',NULL,'Month'),(222,'2026-08-25',2,81,3,NULL,NULL,NULL,0.50,'0',2500.00,0.00,1250.00,0.00,0.00,0.00,2500.00,0.00,1250.00,1250.00,650.00,'0','1','2026-08-25 12:36:01','2026-08-30 19:38:07',NULL,NULL,'Month'),(223,'2026-08-27',2,82,3,NULL,NULL,NULL,0.50,'0',1500.00,0.00,750.00,0.00,0.00,0.00,1500.00,0.00,750.00,750.00,390.00,'0','1','2026-08-27 04:52:32','2026-08-30 19:38:07',NULL,NULL,'Month'),(224,'2026-08-27',2,83,21,NULL,NULL,NULL,46.00,'0',50.00,0.00,2300.00,0.00,0.00,0.00,50.00,0.00,2300.00,2300.00,1850.00,'0','1','2026-08-27 05:39:32','2026-08-27 05:39:32',NULL,NULL,'Month'),(225,'2026-08-27',2,84,9,NULL,NULL,NULL,2500.00,'0',1.00,0.00,2500.00,0.00,0.00,0.00,1.00,0.00,2500.00,2500.00,1500.00,'0','1','2026-08-27 05:41:56','2026-08-27 05:41:56','603030003675',NULL,'Day'),(236,'2026-08-27',2,87,6,NULL,NULL,NULL,0.14,'0',30000.00,0.00,4200.00,0.00,0.00,0.00,30000.00,0.00,4200.00,4200.00,3900.00,'0','1','2026-08-27 08:19:20','2026-08-27 08:19:20',NULL,NULL,'Month'),(237,'2026-08-27',2,88,21,NULL,NULL,NULL,50.00,'0',10.00,0.00,500.00,0.00,0.00,0.00,10.00,0.00,500.00,500.00,370.00,'0','1','2026-08-27 09:31:49','2026-08-27 09:31:49',NULL,NULL,'Month'),(238,'2026-08-27',2,88,2,NULL,NULL,NULL,0.15,'0',10000.00,0.00,1500.00,0.00,0.00,0.00,10000.00,0.00,1500.00,1500.00,900.00,'0','1','2026-08-27 09:31:49','2026-08-30 19:38:07',NULL,NULL,'Month'),(239,'2026-08-27',2,88,49,NULL,NULL,NULL,2500.00,'0',1.00,0.00,2500.00,0.00,0.00,0.00,1.00,0.00,2500.00,2500.00,1500.00,'0','1','2026-08-27 09:31:49','2026-08-27 09:31:49','26030190',NULL,'Day'),(240,'2026-08-27',2,88,96,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5800.00,'0','1','2026-08-27 09:31:49','2026-08-27 09:31:49','T361UBWUS2ER30111',NULL,'Month'),(241,'2026-08-27',2,88,71,NULL,NULL,NULL,48700.00,'0',1.00,0.00,48700.00,0.00,0.00,0.00,1.00,0.00,48700.00,48700.00,1.00,'0','1','2026-08-27 09:31:49','2026-08-27 09:31:49',NULL,NULL,'Month'),(242,'2026-08-27',2,89,21,NULL,NULL,NULL,50.00,'0',4.00,0.00,200.00,0.00,0.00,0.00,4.00,0.00,200.00,200.00,148.00,'0','1','2026-08-27 10:09:53','2026-08-27 10:09:53',NULL,NULL,'Month'),(243,'2026-08-27',2,89,15,NULL,NULL,NULL,5000.00,'0',1.00,0.00,5000.00,0.00,0.00,0.00,1.00,0.00,5000.00,5000.00,4200.00,'0','1','2026-08-27 10:09:53','2026-08-27 10:09:53','80TBKUS2ES50921',NULL,'Day'),(244,'2026-08-27',2,90,21,NULL,NULL,NULL,50.00,'0',10.00,0.00,500.00,0.00,0.00,0.00,10.00,0.00,500.00,500.00,370.00,'0','1','2026-08-27 14:10:49','2026-08-27 14:10:49',NULL,NULL,'Month'),(245,'2026-08-10',2,31,7,NULL,NULL,NULL,0.15,'1500',10000.00,0.00,0.00,0.00,0.00,0.00,10000.00,0.00,0.00,0.00,1300.00,'0','1','2026-08-29 14:37:39','2026-08-29 14:37:39',NULL,NULL,NULL),(246,'2026-08-10',2,31,21,NULL,NULL,NULL,50.00,'0',2.00,0.00,100.00,0.00,0.00,0.00,2.00,0.00,100.00,100.00,74.00,'0','1','2026-08-29 14:37:39','2026-08-29 14:37:39',NULL,NULL,NULL),(248,'2026-08-08',2,24,21,NULL,NULL,NULL,50.00,'0',110.00,0.00,5500.00,0.00,0.00,0.00,110.00,0.00,5500.00,5500.00,4070.00,'0','1','2026-08-29 14:40:14','2026-08-29 14:40:14',NULL,NULL,NULL),(253,'2026-08-16',2,46,2,NULL,NULL,NULL,0.15,'1500',22000.00,0.00,1800.00,0.00,0.00,0.00,22000.00,0.00,1800.00,1800.00,1980.00,'0','1','2026-08-29 14:53:30','2026-08-30 19:38:07',NULL,NULL,NULL),(254,'2026-08-18',2,53,2,NULL,NULL,NULL,0.15,'2250',15000.00,0.00,0.00,0.00,0.00,0.00,15000.00,0.00,0.00,0.00,1350.00,'0','1','2026-08-29 14:56:01','2026-08-30 19:38:07',NULL,NULL,NULL),(255,'2026-08-18',2,53,23,NULL,NULL,NULL,0.22,'0',1000.00,0.00,220.00,0.00,0.00,0.00,1000.00,0.00,220.00,220.00,130.00,'0','1','2026-08-29 14:56:01','2026-08-29 14:56:01',NULL,NULL,NULL),(256,'2026-08-20',2,64,4,NULL,NULL,NULL,0.90,'4500',5000.00,0.00,0.00,0.00,0.00,0.00,5000.00,0.00,0.00,0.00,2250.00,'0','1','2026-08-29 14:57:32','2026-08-29 14:57:32',NULL,NULL,NULL),(257,'2026-08-08',2,27,2,NULL,NULL,NULL,0.15,'1500',10000.00,0.00,0.00,0.00,0.00,0.00,10000.00,0.00,0.00,0.00,900.00,'0','1','2026-08-29 14:59:58','2026-08-30 19:38:07',NULL,NULL,NULL),(258,'2026-08-08',2,27,21,NULL,NULL,NULL,60.00,'0',10.00,0.00,600.00,0.00,0.00,0.00,10.00,0.00,600.00,600.00,370.00,'0','1','2026-08-29 14:59:58','2026-08-29 14:59:58',NULL,NULL,NULL),(259,'2026-08-08',2,27,6,NULL,NULL,NULL,0.20,'0',10000.00,0.00,2000.00,0.00,0.00,0.00,10000.00,0.00,2000.00,2000.00,1300.00,'0','1','2026-08-29 14:59:58','2026-08-29 14:59:58',NULL,NULL,NULL),(262,'2026-08-30',2,93,21,NULL,NULL,NULL,39.00,'0',100.00,0.00,3900.00,0.00,0.00,0.00,100.00,0.00,3900.00,3900.00,3700.00,'0','1','2026-08-30 06:07:41','2026-08-30 06:07:41',NULL,NULL,'Month'),(263,'2026-08-30',2,94,2,NULL,NULL,NULL,0.15,'0',5000.00,0.00,750.00,0.00,0.00,0.00,5000.00,0.00,750.00,750.00,450.00,'0','1','2026-08-30 06:34:14','2026-08-30 19:38:07',NULL,NULL,'Month'),(264,'2026-08-29',2,92,2,NULL,NULL,NULL,0.15,'0',3000.00,0.00,450.00,0.00,0.00,0.00,3000.00,0.00,450.00,450.00,270.00,'0','1','2026-08-30 06:45:04','2026-08-30 19:38:07',NULL,NULL,NULL),(265,'2026-08-29',2,91,4,NULL,NULL,NULL,0.60,'0',2500.00,0.00,1500.00,0.00,0.00,0.00,2500.00,0.00,1500.00,1500.00,1125.00,'0','1','2026-08-30 06:45:30','2026-08-30 06:45:30',NULL,NULL,NULL),(266,'2026-08-18',2,51,21,NULL,NULL,NULL,50.00,'500',10.00,0.00,0.00,0.00,0.00,0.00,10.00,0.00,0.00,0.00,370.00,'0','1','2026-08-30 07:32:12','2026-08-30 07:32:12',NULL,NULL,NULL),(267,'2026-08-18',2,51,2,NULL,NULL,NULL,0.15,'750',5000.00,0.00,0.00,0.00,0.00,0.00,5000.00,0.00,0.00,0.00,450.00,'0','1','2026-08-30 07:32:12','2026-08-30 19:38:07',NULL,NULL,NULL),(268,'2026-08-18',2,51,10,NULL,NULL,NULL,3500.00,'0',1.00,0.00,3500.00,0.00,0.00,0.00,1.00,0.00,3500.00,3500.00,2350.00,'0','1','2026-08-30 07:32:12','2026-08-30 07:32:12','6030300006R7',NULL,NULL),(269,'2026-08-18',2,51,15,NULL,NULL,NULL,5500.00,'0',1.00,0.00,5500.00,0.00,0.00,0.00,1.00,0.00,5500.00,5500.00,4200.00,'0','1','2026-08-30 07:32:12','2026-08-30 07:32:12','80TBKUS2CA50293',NULL,NULL),(270,'2026-08-18',2,51,38,NULL,NULL,NULL,7500.00,'0',1.00,0.00,7500.00,0.00,0.00,0.00,1.00,0.00,7500.00,7500.00,5340.00,'0','1','2026-08-30 07:32:12','2026-08-30 07:32:12','3.02.05.0036656532300248',NULL,NULL),(271,'2026-08-31',2,95,23,NULL,NULL,NULL,0.22,'0',1.00,0.00,0.22,0.00,0.00,0.00,1.00,0.00,0.22,0.22,0.13,'0','1','2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL,NULL),(272,'2026-08-31',2,95,8,NULL,NULL,NULL,0.18,'0',1.00,0.00,0.18,0.00,0.00,0.00,1.00,0.00,0.18,0.18,0.11,'0','1','2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL,NULL),(273,'2026-08-31',2,95,3,NULL,NULL,NULL,0.50,'0',1.00,0.00,0.50,0.00,0.00,0.00,1.00,0.00,0.50,0.50,0.26,'0','1','2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL,NULL),(274,'2026-08-31',2,95,2,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.09,'0','1','2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL,NULL),(275,'2026-08-31',2,95,7,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.13,'0','1','2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL,NULL),(276,'2026-09-04',2,96,7,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.13,'0','1','2026-09-03 18:37:45','2026-09-03 18:37:45',NULL,NULL,NULL),(277,'2026-09-04',2,96,23,NULL,NULL,NULL,0.22,'0',1.00,0.00,0.22,0.00,0.00,0.00,1.00,0.00,0.22,0.22,0.13,'0','1','2026-09-03 18:37:45','2026-09-03 18:37:45',NULL,NULL,NULL),(278,'2026-09-04',2,96,8,NULL,NULL,NULL,0.18,'0',1.00,0.00,0.18,0.00,0.00,0.00,1.00,0.00,0.18,0.18,0.11,'0','1','2026-09-03 18:37:45','2026-09-03 18:37:45',NULL,NULL,NULL),(279,'2026-09-04',2,96,6,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.13,'0','1','2026-09-03 18:37:45','2026-09-03 18:37:45',NULL,NULL,NULL),(280,'2026-09-06',2,97,8,NULL,NULL,NULL,0.18,'0',1.00,0.00,0.18,0.00,0.00,0.00,1.00,0.00,0.18,0.18,0.11,'0','1','2026-09-06 15:48:27','2026-09-06 15:48:27',NULL,NULL,NULL),(281,'2026-09-06',2,97,23,NULL,NULL,NULL,0.22,'0',1.00,0.00,0.22,0.00,0.00,0.00,1.00,0.00,0.22,0.22,0.13,'0','1','2026-09-06 15:48:27','2026-09-06 15:48:27',NULL,NULL,NULL),(282,'2026-09-06',2,97,6,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.13,'0','1','2026-09-06 15:48:27','2026-09-06 15:48:27',NULL,NULL,NULL),(283,'2026-09-06',2,98,2,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.09,'0','1','2026-09-06 16:20:29','2026-09-06 16:20:29',NULL,NULL,NULL),(284,'2026-09-06',2,98,23,NULL,NULL,NULL,0.22,'0',1.00,0.00,0.22,0.00,0.00,0.00,1.00,0.00,0.22,0.22,0.13,'0','1','2026-09-06 16:20:30','2026-09-06 16:20:30',NULL,NULL,NULL),(285,'2026-09-06',2,98,6,NULL,NULL,NULL,0.15,'0',1.00,0.00,0.15,0.00,0.00,0.00,1.00,0.00,0.15,0.15,0.13,'0','1','2026-09-06 16:20:30','2026-09-06 16:20:30',NULL,NULL,NULL),(286,'2026-09-06',2,98,8,NULL,NULL,NULL,0.18,'0',3.00,0.00,0.54,0.00,0.00,0.00,3.00,0.00,0.54,0.54,0.33,'0','1','2026-09-06 16:20:30','2026-09-06 16:20:30',NULL,NULL,NULL);
/*!40000 ALTER TABLE `invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `unique_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_reg_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quotation_id` bigint unsigned DEFAULT NULL,
  `estimated_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `delivery_charge` decimal(10,2) DEFAULT '0.00',
  `sale_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consignment_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `courier_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_due` decimal(10,2) NOT NULL DEFAULT '0.00',
  `due_pay` decimal(10,2) DEFAULT '0.00',
  `due_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rtn_total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total_due` decimal(10,2) NOT NULL DEFAULT '0.00',
  `return_amount` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `change_amount` decimal(10,2) DEFAULT '0.00',
  `pay_point` decimal(10,2) DEFAULT '0.00',
  `inv_point` decimal(10,2) DEFAULT '0.00',
  `total_point` decimal(10,2) DEFAULT '0.00',
  `vat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `vat_amount` decimal(10,2) DEFAULT '0.00',
  `previous_due` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ref_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '0',
  `is_edited` tinyint NOT NULL DEFAULT '0' COMMENT '0: Normal, 1: Edited, 2: Exchange',
  `edit_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'edited, exchange',
  `created_by` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `platform_id` bigint unsigned DEFAULT NULL,
  `source_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoices_created_by_foreign` (`created_by`),
  KEY `invoices_platform_id_foreign` (`platform_id`),
  CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (4,'2026-08-02',2,'6a6eecf625b09','1785654518','8',NULL,NULL,0.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,0.00,0.00,0.00,0.00,NULL,0.00,0.00,0.00,'5500',0.00,0.00,55.00,55.00,'0.00',0.00,'0',NULL,NULL,NULL,2,0,NULL,1,1,'2026-08-02 07:08:38','2026-08-13 06:33:34',NULL,NULL),(5,'2026-08-02',2,'6a6eeec74fcf8','1785654983','8',NULL,NULL,0.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,0.00,0.00,0.00,0.00,NULL,0.00,0.00,0.00,'9700',0.00,0.00,97.00,152.00,'0.00',0.00,'0.00',NULL,NULL,NULL,2,0,NULL,1,NULL,'2026-08-02 07:16:23','2026-08-13 06:32:57',NULL,NULL),(6,'2026-08-02',2,'6a6ef0b30daf2','1785655475','1',NULL,NULL,10000.00,'1600',1600.00,0.00,'Outlet','',NULL,NULL,8400.00,10000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,1600.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-02 07:24:35','2026-08-08 06:20:44',NULL,NULL),(14,'2026-08-04',2,'6a718dbba514d','1785826747','13',NULL,NULL,900.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,900.00,3000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,2100.00,0.00,18.00,18.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-04 06:59:07','2026-08-20 08:13:09',NULL,NULL),(18,'2026-08-04',2,'6a742f7b658e7','1785999227','9',NULL,NULL,108780.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,108780.00,106780.00,2000.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,1087.80,2655.60,'0.00',0.00,'0.00',NULL,NULL,NULL,0,0,NULL,2,NULL,'2026-08-06 06:53:47','2026-08-22 13:36:35',NULL,NULL),(19,'2026-08-05',2,'6a742fc7a446e','1785999303','9',NULL,NULL,23000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,23000.00,23000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,230.00,2885.60,'0.00',0.00,'0.00',NULL,NULL,NULL,1,0,NULL,2,NULL,'2026-08-06 06:55:03','2026-08-22 13:36:35',NULL,NULL),(21,'2026-08-06',2,'6a74818b6063a','1786020235','14',NULL,NULL,18500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,18500.00,18500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,185.00,370.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-06 12:43:55','2026-08-08 06:27:34',NULL,NULL),(24,'2026-08-08',2,'6a76c15055aba','1786167632','11',NULL,NULL,5500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,5500.00,5500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,35.00,50.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-08 05:40:32','2026-08-29 14:40:14',NULL,NULL),(25,'2026-03-08',2,'6a76c8fd0742a','1786169597','12',NULL,NULL,14000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,14000.00,14000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,140.00,307.50,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-08 06:13:17','2026-08-20 04:18:58',NULL,NULL),(26,'2026-08-08',2,'6a76f65bee06f','1786181211','9',NULL,NULL,61200.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,61200.00,61200.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,612.00,3497.60,'0.00',0.00,'131780',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-08 09:26:51','2026-08-22 13:36:35',NULL,NULL),(27,'2026-08-08',2,'6a76f78d016d8','1786181517','16',NULL,NULL,2600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,2600.00,2600.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,26.00,26.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-08 09:31:57','2026-08-29 14:59:58',NULL,NULL),(28,'2026-08-08',2,'6a77033348b5d','1786184499','17',NULL,NULL,12000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,12000.00,12000.00,0.00,11000.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,120.00,120.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,2,NULL,'2026-08-08 10:21:39','2026-08-09 07:30:51',NULL,NULL),(30,'2026-08-09',2,'6a784e1a8773a','1786269210','18',NULL,NULL,1150.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1150.00,1150.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,11.50,45.50,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-09 09:53:30','2026-08-09 09:53:30',NULL,NULL),(31,'2026-08-10',2,'6a796759b7860','1786341209','19',NULL,NULL,100.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,100.00,100.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,1.00,1.00,'0.00',0.00,'0','office theke Sample pathano hoyece',NULL,NULL,1,0,NULL,1,1,'2026-08-10 05:53:29','2026-08-29 14:37:39',NULL,NULL),(34,'2026-08-10',2,'6a79c5fa41a6f','1786365434','22',NULL,NULL,1200.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1200.00,1200.00,0.00,1200.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,12.00,12.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-10 12:37:14','2026-08-20 03:41:34',NULL,NULL),(35,'2026-08-11',2,'6a7ad280e6f23','1786434176','20',NULL,NULL,1800.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1800.00,0.00,1800.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,18.00,428.00,'0.00',0.00,'41000',NULL,NULL,NULL,0,0,NULL,1,NULL,'2026-08-11 07:42:56','2026-08-11 07:42:56',NULL,NULL),(36,'2026-08-11',2,'6a7ae863df173','1786439779','21',NULL,NULL,28000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,28000.00,28000.00,0.00,28000.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,280.00,560.00,'0.00',0.00,'0',NULL,'INV-282900137',NULL,1,0,NULL,1,NULL,'2026-08-11 09:16:19','2026-08-13 06:08:30',NULL,NULL),(38,'2026-08-09',2,'6a7b0a42e3752','1786448450','25',NULL,NULL,3600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,3600.00,3600.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,36.00,36.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-11 11:40:50','2026-08-11 11:43:08',NULL,NULL),(39,'2026-08-11',2,'6a7b0b1344896','1786448659','23',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,15.00,30.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-11 11:44:19','2026-08-11 11:44:19',NULL,NULL),(40,'2026-08-11',2,'6a7b0e53a4c0f','1786449491','26',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,1500.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,15.00,15.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,2,NULL,'2026-08-11 11:58:11','2026-08-20 09:05:48',NULL,NULL),(41,'2026-08-13',2,'6a7db4a3ca032','1786623139','27',NULL,NULL,4000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4000.00,4000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,40.00,40.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-13 12:12:19','2026-08-13 12:12:19',NULL,NULL),(42,'2026-08-10',2,'6a81586d0a4e8','1786861677','20',NULL,NULL,93000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,93000.00,0.00,93000.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,930.00,1358.00,'0.00',0.00,'1800','mirpur 10- PC and dell monitor-34500, AI COMPUTER,,  Mirpur-1, PC and HP monitor-37500, PC by siddik plazza',NULL,NULL,0,0,NULL,1,NULL,'2026-08-16 06:27:57','2026-08-16 06:27:57',NULL,NULL),(43,'2026-08-15',2,'6a8159e549772','1786862053','9',NULL,NULL,2000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,2000.00,2000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,20.00,3517.60,'0.00',0.00,'192980',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-16 06:34:13','2026-08-22 13:36:35',NULL,NULL),(44,'2026-08-15',2,'6a815a76e3d38','1786862198','28',NULL,NULL,5000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,5000.00,5000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,50.00,50.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-16 06:36:38','2026-08-16 06:37:08',NULL,NULL),(45,'2026-08-15',2,'6a815adbc4d93','1786862299','29',NULL,NULL,500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,500.00,500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,5.00,5.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-16 06:38:19','2026-08-16 06:38:19',NULL,NULL),(46,'2026-08-16',2,'6a81a34a3150f','1786880842','30',NULL,NULL,1800.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1800.00,1800.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,18.00,18.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-16 11:47:22','2026-08-29 14:53:30',NULL,NULL),(47,'2026-08-06',2,'6a82daf70337b','1786960631','11',NULL,NULL,7500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,7500.00,7500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,75.00,125.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-17 09:57:11','2026-08-17 09:57:11',NULL,NULL),(48,'2026-08-17',2,'6a82db79b8dd5','1786960761','31',NULL,NULL,4600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4600.00,4600.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,46.00,46.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-17 09:59:21','2026-08-17 09:59:21',NULL,NULL),(49,'2026-08-17',2,'6a82dd9a76c26','1786961306','32',NULL,NULL,11900.00,'1100',1100.00,0.00,'Outlet','',NULL,NULL,10800.00,10800.00,0.00,10800.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,108.00,108.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-17 10:08:26','2026-08-17 10:09:27',NULL,NULL),(50,'2026-08-17',2,'6a82efb0d7d7f','1786965936','35',NULL,NULL,7700.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,7700.00,7700.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,77.00,77.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-17 11:25:36','2026-08-17 11:25:36',NULL,NULL),(51,'2026-08-18',2,'6a83e3215e86a','1787028257','34',NULL,NULL,16500.00,'2500',2500.00,0.00,'Outlet','',NULL,NULL,14000.00,14000.00,0.00,14000.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,140.00,140.00,'0.00',0.00,'0','19k er package geche','INV-554405331',NULL,1,0,NULL,1,1,'2026-08-18 04:44:17','2026-08-30 07:32:12',NULL,NULL),(52,'2026-08-18',2,'6a8446493d49f','1787053641','36',NULL,NULL,750.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,750.00,750.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,7.50,7.50,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-18 11:47:21','2026-08-18 11:47:21',NULL,NULL),(53,'2026-08-18',2,'6a845532f2cc4','1787057458','37',NULL,NULL,220.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,220.00,220.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,2.20,2.20,'0.00',0.00,'0','office samploe',NULL,NULL,1,0,NULL,1,1,'2026-08-18 12:50:59','2026-08-29 14:56:01',NULL,NULL),(54,'2026-08-19',2,'6a8575b75b532','1787131319','38',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,15.00,15.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-19 09:21:59','2026-08-19 09:21:59',NULL,NULL),(57,'2026-08-06',2,'6a85a6a3e0602','1787143843','15',NULL,NULL,31250.00,'2250',2250.00,0.00,'Outlet','',NULL,NULL,29000.00,29000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,290.00,845.00,'0.00',0.00,'0',NULL,'INV-045110496',NULL,1,0,NULL,1,NULL,'2026-08-19 12:50:43','2026-08-19 12:50:43',NULL,NULL),(58,'2026-08-19',2,'6a868671e6dc9','1787201137','9',NULL,NULL,1470.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1470.00,1470.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,14.70,3532.30,'0.00',0.00,'194980','sample Dewa hoyece',NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 04:45:37','2026-08-20 04:45:37',NULL,NULL),(59,'2026-08-20',2,'6a86b5e725a91','1787213287','1',NULL,NULL,600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,600.00,600.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0','office  stock adjust',NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:08:07','2026-08-20 08:08:07',NULL,NULL),(60,'2026-08-20',2,'6a86b627306c2','1787213351','1',NULL,NULL,450.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,450.00,450.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0','office  stock adjust',NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:09:11','2026-08-20 08:09:11',NULL,NULL),(61,'2026-08-01',2,'6a86b816e0cfc','1787213846','7',NULL,NULL,4050.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4050.00,4050.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:17:26','2026-08-20 08:17:26',NULL,NULL),(62,'2026-07-31',2,'6a86b89689003','1787213974','5',NULL,NULL,6000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,6000.00,6000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:19:34','2026-08-20 08:19:34',NULL,NULL),(63,'2026-08-01',2,'6a86b92047dc0','1787214112','11',NULL,NULL,4500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4500.00,4500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:21:52','2026-08-20 08:21:52',NULL,NULL),(64,'2026-08-20',2,'6a86b9d7107ce','1787214295','1',NULL,NULL,0.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,0.00,9.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,9.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-20 08:24:55','2026-08-29 14:57:32',NULL,NULL),(65,'2026-08-19',2,'6a86baf772832','1787214583','39',NULL,NULL,600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,600.00,600.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 08:29:43','2026-08-20 08:29:43',NULL,NULL),(66,'2026-08-20',2,'6a86e11ede1be','1787224350','40',NULL,NULL,7000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,7000.00,7000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 11:12:30','2026-08-20 11:12:30',NULL,NULL),(67,'2026-08-20',2,'6a86f7f2316ff','1787230194','5',NULL,NULL,4200.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4200.00,4200.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 12:49:54','2026-08-20 12:49:54',NULL,NULL),(68,'2026-08-20',2,'6a87053bef2e5','1787233595','36',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-20 13:46:35','2026-08-20 13:46:35',NULL,NULL),(69,'2026-08-20',2,'6a8928bf0c66b','1787373759','36',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-22 04:42:39','2026-08-22 04:42:39',NULL,NULL),(70,'2026-08-22',2,'6a8933fa53d18','1787376634','41',NULL,NULL,2200.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,2200.00,2200.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-22 05:30:34','2026-08-22 05:30:34',NULL,NULL),(72,'2026-08-22',2,'6a8996667e35c','1787401830','43',NULL,NULL,8200.00,'200',200.00,0.00,'Outlet','',NULL,NULL,8000.00,8000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,'INV-989511830',NULL,1,0,NULL,1,NULL,'2026-08-22 12:30:30','2026-08-22 12:30:30',NULL,NULL),(73,'2026-08-22',2,'6a89a2975764e','1787404951','42',NULL,NULL,4500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4500.00,0.00,4500.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,0,0,NULL,2,NULL,'2026-08-22 13:22:31','2026-08-22 13:22:31',NULL,NULL),(74,'2026-08-22',2,'6a89a659d7f6d','1787405913','9',NULL,NULL,17600.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,17600.00,0.00,17600.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'2000',NULL,NULL,NULL,0,0,NULL,2,NULL,'2026-08-22 13:38:33','2026-08-22 13:38:33',NULL,NULL),(76,'2026-08-24',2,'6a8bca37d53e5','1787546167','44',NULL,NULL,9300.00,'300',300.00,0.00,'Outlet','',NULL,NULL,9000.00,9000.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-24 04:36:07','2026-08-24 04:36:07',NULL,NULL),(77,'2026-08-25',2,'6a8d4058db621','INV-0000001','9',NULL,NULL,39000.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,39000.00,0.00,39000.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'19600',NULL,NULL,NULL,0,0,NULL,1,NULL,'2026-08-25 07:12:24','2026-08-25 07:12:24',NULL,NULL),(78,'2026-08-25',2,'6a8d4558e96e0','INV-0000002','46',NULL,NULL,600.00,'0.00',0.00,100.00,'Outlet','',NULL,NULL,700.00,700.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-25 07:33:44','2026-08-25 07:33:44',NULL,NULL),(80,'2026-08-25',2,'6a8d4799a39a8','INV-0000003','45',NULL,NULL,31300.00,'2000',2000.00,0.00,'Outlet','',NULL,NULL,29300.00,29300.00,0.00,29300.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,'INV-713084108',NULL,1,0,NULL,1,NULL,'2026-08-25 07:43:21','2026-08-27 04:46:28',NULL,NULL),(81,'2026-08-25',2,'6a8d8c31a657f','INV-0000004','47',NULL,NULL,1250.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1250.00,1250.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-25 12:36:01','2026-08-25 12:36:01',NULL,NULL),(82,'2026-08-27',2,'6a8fc29094ddf','INV-0000005','48',NULL,NULL,750.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,750.00,750.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-27 04:52:32','2026-08-27 04:52:32',NULL,NULL),(83,'2026-08-27',2,'6a8fcd94c5ff5','INV-0000006','49',NULL,NULL,2300.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,2300.00,2300.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-27 05:39:32','2026-08-27 05:39:32',NULL,NULL),(84,'2026-08-27',2,'6a8fce24a942c','INV-0000007','50',NULL,NULL,2500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,2500.00,2500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-27 05:41:56','2026-08-27 05:41:56',NULL,NULL),(87,'2026-08-27',2,'6a8ff30888db3','INV-0000009','9',NULL,NULL,4200.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,4200.00,0.00,4200.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'58600',NULL,NULL,NULL,0,0,NULL,1,NULL,'2026-08-27 08:19:20','2026-08-27 08:19:20',NULL,NULL),(88,'2026-08-27',2,'6a9004057d5c0','INV-0000010','51',NULL,NULL,60700.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,60700.00,0.00,60700.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,'INV-33884959',NULL,0,0,NULL,1,NULL,'2026-08-27 09:31:49','2026-08-27 09:31:49',NULL,NULL),(89,'2026-08-27',2,'6a900cf1c5a32','INV-0000011','44',NULL,NULL,5200.00,'200',200.00,0.00,'Outlet','',NULL,NULL,5000.00,5000.00,0.00,5000.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-27 10:09:53','2026-08-27 14:11:23',NULL,NULL),(90,'2026-08-27',2,'6a904569792a9','INV-0000012','52',NULL,NULL,500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,500.00,500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-27 14:10:49','2026-08-27 14:10:49',NULL,NULL),(91,'2026-08-29',2,'6a93c83967815','INV-0000013','53',NULL,NULL,1500.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1500.00,1500.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-30 06:05:45','2026-08-30 06:45:30',NULL,NULL),(92,'2026-08-29',2,'6a93c85e8cdf4','INV-0000014','37',NULL,NULL,450.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,450.00,450.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,1,'2026-08-30 06:06:22','2026-08-30 06:45:04',NULL,NULL),(93,'2026-08-30',2,'6a93c8ad70e88','INV-0000015','9',NULL,NULL,3900.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,3900.00,0.00,3900.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'62800',NULL,NULL,NULL,0,0,NULL,1,NULL,'2026-08-30 06:07:41','2026-08-30 06:07:41',NULL,NULL),(94,'2026-08-30',2,'6a93cee675de0','INV-0000016','54',NULL,NULL,750.00,'0.00',0.00,0.00,'Outlet','',NULL,NULL,750.00,750.00,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,1,NULL,'2026-08-30 06:34:14','2026-08-30 06:34:14',NULL,NULL),(95,'2026-08-31',2,'6a947c526cc0e','INV-0000017','1',NULL,NULL,1.20,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1.20,1.20,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,2,NULL,'2026-08-30 18:54:10','2026-08-30 18:54:10',NULL,NULL),(96,'2026-09-04',2,'6a99be797c0c6','INV-0000018','1',NULL,NULL,0.70,'0.00',0.00,0.00,'Outlet','',NULL,NULL,0.70,0.70,0.00,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,1,0,NULL,2,NULL,'2026-09-03 18:37:45','2026-09-03 18:37:45',NULL,NULL),(97,'2026-09-06',2,'6a9d8b4b19489','INV-0000019','53',NULL,NULL,0.55,'0.00',0.00,0.00,'Outlet','',NULL,NULL,0.55,0.05,0.50,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,0,0,NULL,2,NULL,'2026-09-06 15:48:27','2026-09-06 16:13:22',NULL,NULL),(98,'2026-09-06',2,'6a9d92cdbf73b','INV-0000020','54',NULL,NULL,1.06,'0.00',0.00,0.00,'Outlet','',NULL,NULL,1.06,0.00,1.06,0.00,NULL,0.00,0.00,0.00,NULL,0.00,0.00,0.00,0.00,'0.00',0.00,'0',NULL,NULL,NULL,0,0,NULL,2,NULL,'2026-09-06 16:20:29','2026-09-06 16:20:30',NULL,NULL);
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leave_applications`
--

DROP TABLE IF EXISTS `leave_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `leave_type_id` bigint unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_days` int NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '0',
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leave_applications`
--

LOCK TABLES `leave_applications` WRITE;
/*!40000 ALTER TABLE `leave_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `leave_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leave_types`
--

DROP TABLE IF EXISTS `leave_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `days` int NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leave_types`
--

LOCK TABLES `leave_types` WRITE;
/*!40000 ALTER TABLE `leave_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `leave_types` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_roles_table',1),(2,'2014_10_12_000000_create_users_table',1),(3,'2014_10_12_100000_create_password_reset_tokens_table',1),(4,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(5,'2019_08_19_000000_create_failed_jobs_table',1),(6,'2019_12_14_000001_create_personal_access_tokens_table',1),(7,'2023_11_15_110900_create_sessions_table',1),(8,'2023_11_16_214259_create_customers_table',1),(9,'2023_11_16_215812_create_suppliers_table',1),(10,'2023_11_29_011938_create_units_table',1),(11,'2023_12_02_190737_create_categories_table',1),(12,'2023_12_02_194434_create_brands_table',1),(13,'2023_12_02_201746_create_products_table',1),(14,'2023_12_08_151429_create_purchases_table',1),(15,'2023_12_08_151442_create_purchase_items_table',1),(16,'2023_12_19_180551_create_bank_accounts_table',1),(17,'2023_12_22_140837_create_expense_categories_table',1),(18,'2023_12_23_065815_create_expenses_table',1),(19,'2024_01_31_201222_create_invoices_table',1),(20,'2024_01_31_201333_create_invoice_items_table',1),(21,'2024_02_10_074206_create_actual_payments_table',1),(22,'2024_02_11_043816_create_transactions_table',1),(23,'2024_02_14_132936_create_bank_transactions_table',1),(24,'2024_02_20_151540_create_business_settings_table',1),(25,'2024_03_13_065218_create_return_tbls_table',1),(26,'2024_03_13_133622_create_return_items_table',1),(27,'2024_03_21_053001_create_damages_table',1),(28,'2024_06_25_103259_create_return_purchases_table',1),(29,'2024_06_25_103357_create_return_purchase_items_table',1),(30,'2024_09_29_113553_create_damage_items_table',1),(31,'2024_11_17_144450_create_used_products_table',1),(32,'2024_11_18_112953_create_used_purchases_table',1),(33,'2024_11_18_113012_create_used_purchase_items_table',1),(34,'2024_11_19_114414_create_useds_table',1),(35,'2024_11_19_114420_create_used_items_table',1),(36,'2025_01_04_110515_create_product_colors_table',1),(37,'2025_01_04_110530_create_product_sizes_table',1),(38,'2025_01_04_130836_create_product_variations_table',1),(39,'2025_01_05_110257_create_variations_table',1),(40,'2025_01_11_190142_create_serial_numbers_table',1),(41,'2025_01_12_120501_create_sale_serial_numbers_table',1),(42,'2025_02_05_112211_create_owner_ships_table',1),(43,'2025_04_28_165142_create_branches_table',1),(44,'2025_04_29_151836_create_branch_categories_table',1),(45,'2025_04_29_172325_create_branch_brands_table',1),(46,'2025_04_30_165915_create_branch_products_table',1),(47,'2025_05_18_122749_create_transfers_table',1),(48,'2025_05_18_123001_create_transfer_items_table',1),(49,'2025_05_21_105041_create_employees_table',1),(50,'2025_05_21_105759_create_employee_payments_table',1),(51,'2025_06_18_190607_create_adjust_stocks_table',1),(52,'2025_06_18_190632_create_adjust_stock_items_table',1),(53,'2026_04_27_111536_add_imei_to_products_table',1),(54,'2026_04_27_121102_add_imei_to_return_purchase_items_table',1),(55,'2026_04_27_141808_add_imei_to_invoice_items_table',1),(56,'2026_04_28_125033_add_imei_to_return_items_table',1),(57,'2026_04_28_131251_add_imei_to_damage_items_table',1),(58,'2026_04_28_132211_add_imei_to_transfer_items_table',1),(59,'2026_04_28_134329_add_branch_id_to_serial_numbers_table',1),(60,'2026_04_28_145158_create_activity_logs_table',1),(61,'2026_04_28_154231_add_data_to_activity_logs_table',1),(62,'2026_04_29_113001_create_service_receives_table',1),(63,'2026_04_29_113002_create_service_invoices_table',1),(64,'2026_04_29_113003_create_service_invoice_items_table',1),(65,'2026_04_29_121001_create_service_centers_table',1),(66,'2026_04_29_121002_create_warranty_claims_table',1),(67,'2026_04_29_121003_create_warranty_deliveries_table',1),(68,'2026_04_29_121004_create_supplier_claims_tables',1),(69,'2026_04_29_122401_add_has_warranty_to_products_table',1),(70,'2026_04_29_122701_add_warranty_to_invoice_items_table',1),(71,'2026_04_29_130000_add_warranty_to_various_tables',1),(72,'2026_04_29_134500_make_serial_no_nullable_in_warranty_claims',1),(73,'2026_05_02_120000_create_payroll_tables',1),(74,'2026_05_02_130000_add_leave_and_attendance_tables',1),(75,'2026_05_24_163348_add_vat_to_purchases_table',1),(76,'2026_06_07_120000_add_imei_to_adjust_stock_items_table',1),(77,'2026_06_14_123904_create_platforms_table',1),(78,'2026_06_14_123917_add_platform_id_to_invoices_table',1),(79,'2026_06_14_124744_add_source_link_to_invoices_table',1),(80,'2026_06_17_123917_create_ad_costs_table',1),(81,'2026_06_17_124500_add_product_id_to_ad_costs_table',1),(82,'2026_06_17_130000_create_assets_table',1),(83,'2026_06_24_112402_add_ref_no_and_description_to_invoices_table',1),(84,'2026_07_02_132431_add_profile_photo_path_to_users_table',1),(85,'2026_07_05_000000_create_quotations_table',1),(86,'2026_07_14_122114_create_installments_table',1),(87,'2026_07_14_122126_create_installment_schedules_table',1),(88,'2026_07_14_150033_add_quotation_id_to_invoices_table',1),(89,'2026_07_14_150210_add_status_to_quotations_table',1),(90,'2026_07_14_150843_add_vehicle_details_to_customers_table',1),(91,'2026_07_14_151546_create_vehicles_table',1),(92,'2026_07_14_152353_add_missing_columns_to_customers_table',1),(93,'2026_07_14_154145_add_vehicle_reg_no_to_invoices_and_quotations',1),(94,'2026_07_19_160429_add_cost_price_to_service_invoice_items_table',1),(95,'2026_07_19_161538_make_delivered_serial_nullable_in_warranty_deliveries_table',1),(96,'2026_08_01_000000_create_pre_orders_table',2),(97,'2026_08_01_153328_add_variation_imei_to_pre_order_items',2),(98,'2026_08_04_120000_create_stock_audits_table',3),(99,'2026_08_06_122922_create_invoice_edit_logs_table',4),(100,'2026_08_08_120000_create_discount_groups_table',5),(101,'2026_08_08_120001_add_discount_group_id_to_customers_table',5),(102,'2026_08_08_160000_create_sub_categories_table',6),(103,'2026_08_08_160001_add_sub_category_id_to_products_table',6),(104,'2026_08_23_110600_create_hold_invoices_table',7),(105,'2026_08_23_130000_create_warranties_table',7),(106,'2026_08_30_120000_create_racks_and_product_racks_tables',8),(107,'2026_08_30_124308_add_edit_status_to_invoices_table',8),(108,'2026_09_04_000001_create_crm_tables',9),(109,'2026_09_04_000002_create_crm_advanced_tables',10),(110,'2026_09_04_000003_create_retail_promotions_and_shifts_tables',11),(111,'2026_09_06_220207_add_receipt_fields_to_installment_schedules_table',12),(112,'2026_09_07_000001_sync_demo_admin_and_clean_branding',13),(113,'2026_09_07_000002_force_update_company_phone_numbers',14);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `owner_ships`
--

DROP TABLE IF EXISTS `owner_ships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `owner_ships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deposit` decimal(10,2) DEFAULT '0.00',
  `withdraw` decimal(10,2) DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `owner_ships_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `owner_ships`
--

LOCK TABLES `owner_ships` WRITE;
/*!40000 ALTER TABLE `owner_ships` DISABLE KEYS */;
INSERT INTO `owner_ships` VALUES (1,'Default Woner','2025-05-19','default@gmail.com','01721551970, 01575424059','Dhaka, Bangladesh',0.00,0.00,'1','2023-11-22 14:29:26','2023-12-01 10:57:40');
/*!40000 ALTER TABLE `owner_ships` ENABLE KEYS */;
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
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `platforms`
--

DROP TABLE IF EXISTS `platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platforms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `platforms_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `platforms`
--

LOCK TABLES `platforms` WRITE;
/*!40000 ALTER TABLE `platforms` DISABLE KEYS */;
/*!40000 ALTER TABLE `platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pre_order_items`
--

DROP TABLE IF EXISTS `pre_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pre_order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pre_order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `imei` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `pre_order_items_pre_order_id_foreign` (`pre_order_id`),
  CONSTRAINT `pre_order_items_pre_order_id_foreign` FOREIGN KEY (`pre_order_id`) REFERENCES `pre_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_order_items`
--

LOCK TABLES `pre_order_items` WRITE;
/*!40000 ALTER TABLE `pre_order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `pre_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pre_orders`
--

DROP TABLE IF EXISTS `pre_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pre_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pre_order_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','converted','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pre_orders_pre_order_no_unique` (`pre_order_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_orders`
--

LOCK TABLES `pre_orders` WRITE;
/*!40000 ALTER TABLE `pre_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `pre_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_colors`
--

DROP TABLE IF EXISTS `product_colors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_colors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_colors`
--

LOCK TABLES `product_colors` WRITE;
/*!40000 ALTER TABLE `product_colors` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_colors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_rack`
--

DROP TABLE IF EXISTS `product_rack`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_rack` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `rack_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_rack_product_id_foreign` (`product_id`),
  KEY `product_rack_rack_id_foreign` (`rack_id`),
  CONSTRAINT `product_rack_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_rack_rack_id_foreign` FOREIGN KEY (`rack_id`) REFERENCES `racks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_rack`
--

LOCK TABLES `product_rack` WRITE;
/*!40000 ALTER TABLE `product_rack` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_rack` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_sizes`
--

DROP TABLE IF EXISTS `product_sizes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_sizes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_sizes`
--

LOCK TABLES `product_sizes` WRITE;
/*!40000 ALTER TABLE `product_sizes` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_sizes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variations`
--

DROP TABLE IF EXISTS `product_variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned DEFAULT NULL,
  `size_id` bigint unsigned DEFAULT NULL,
  `color_id` bigint unsigned DEFAULT NULL,
  `variation_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variations`
--

LOCK TABLES `product_variations` WRITE;
/*!40000 ALTER TABLE `product_variations` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_variations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `sub_category_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `main_qty` decimal(10,2) DEFAULT NULL,
  `sub_qty` decimal(10,2) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `dis_selling_price` decimal(10,2) DEFAULT NULL,
  `discount` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `is_service` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `has_warranty` tinyint NOT NULL DEFAULT '0',
  `warranty_id` bigint unsigned DEFAULT NULL,
  `warranty_value` int DEFAULT NULL,
  `warranty_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `has_serial` tinyint DEFAULT NULL,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_barcode_unique` (`barcode`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_unit_id_foreign` (`unit_id`),
  KEY `products_created_by_foreign` (`created_by`),
  KEY `products_sub_category_id_foreign` (`sub_category_id`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (2,'2026-07-30','38mm X 25mm Direct Thermal Label Sticker (DT','817874',4,NULL,NULL,1,NULL,NULL,0.09,0.15,0.00,0.15,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-07-30 10:58:56','2026-08-04 09:03:47','0'),(3,'2026-08-01','50mm X 75mm Direct Thermal Label Sticker (DT)','366512',4,NULL,NULL,1,NULL,NULL,0.26,0.50,0.00,0.50,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-01 12:50:32','2026-08-27 04:57:01','0'),(4,'2026-08-02','75mm X 100mm Direct Thermal Label Sticker (DT)','934572',4,NULL,NULL,1,NULL,NULL,0.48,0.90,0.00,0.90,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 05:38:40','2026-08-06 05:05:08','0'),(5,'2026-08-02','56mm X 38mm Thermal Pos Roll','852881',3,NULL,NULL,1,NULL,NULL,16.00,30.00,0.00,30.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:03:28','2026-08-06 05:02:41','0'),(6,'2026-08-02','45mm X 32mm Direct Thermal Label Sticker(DT)','712357',4,NULL,NULL,1,NULL,NULL,0.13,0.15,0.00,0.15,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:05:50','2026-08-04 07:51:56','0'),(7,'2026-08-02','45mm X 30mm Direct Thermal Label Sticker(DT)','150142',3,NULL,NULL,1,NULL,NULL,0.13,0.15,0.00,0.15,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:07:05','2026-08-04 09:23:42','0'),(8,'2026-08-02','45mm X 35mm Transferred Thermal Label Sticker (TT)','880076',4,NULL,NULL,1,NULL,NULL,0.11,0.18,0.00,0.18,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:09:01','2026-08-04 09:54:28','0'),(9,'2026-08-02','Sunlux-XL-6500 Barcode Scanner','529239',6,NULL,NULL,1,NULL,NULL,1500.00,2000.00,0.00,2000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:16:13','2026-08-06 05:00:52','1'),(10,'2026-08-02','Sunlux RH10S 2D Handheld Barcode Scanner','022964',6,NULL,NULL,1,NULL,NULL,2300.00,3500.00,0.00,3500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:24:53','2026-08-08 10:17:21','1'),(11,'2026-08-02','Symbol DS9808 USB Barcode Scanner','914396',1,NULL,NULL,1,NULL,NULL,1000.00,4000.00,0.00,4000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:30:13','2026-08-06 04:58:53','1'),(12,'2026-08-02','Sunlux RD10 2D Table/Desktop Barcode Scanner','618804',6,NULL,3,1,NULL,NULL,5000.00,6000.00,0.00,6000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:35:15','2026-08-16 06:22:35','1'),(13,'2026-08-02','Rongta RP582 58mm Thermal Receipt Printer','821532',2,NULL,NULL,1,NULL,NULL,3000.00,3500.00,0.00,3500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:42:35','2026-08-06 04:57:09','1'),(14,'2026-08-02','Todaytec (TDW121) 110mm x 300mtr Premium Wax Ribbon','967347',9,NULL,NULL,1,NULL,NULL,250.00,450.00,0.00,450.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:45:46','2026-08-06 04:55:47','0'),(15,'2026-08-02','Xprinter XP-80T Thermal POS Printer','254583',2,NULL,NULL,1,NULL,NULL,4500.00,5500.00,0.00,5500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:47:26','2026-08-06 04:51:41','1'),(16,'2026-08-02','GPrinter GP-3120TUC Barcode Label Printer (Bluetooth)','389185',5,NULL,NULL,1,NULL,NULL,6000.00,8500.00,0.00,8500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:52:25','2026-08-06 04:48:47','1'),(17,'2026-08-02','Rongta RP328 Thermal Receipt Printer (USB)','528276',2,NULL,NULL,1,NULL,NULL,6500.00,8000.00,0.00,8000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 06:57:33','2026-08-06 04:45:52','1'),(18,'2026-08-02','Sunlux XL-9600 2D Wireless Barcode Scanner','975363',6,NULL,NULL,1,NULL,NULL,4500.00,5700.00,0.00,5700.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:00:48','2026-08-06 05:41:19','1'),(19,'2026-08-02','Yhdaa-8200DW Barcode Scanner','842696',6,NULL,NULL,1,NULL,NULL,2500.00,3500.00,0.00,3500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:03:25','2026-08-06 05:36:04','1'),(20,'2026-08-02','Rongta RT-335 Mini Cash Drawer','950209',7,NULL,NULL,1,NULL,NULL,3500.00,4500.00,0.00,4500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:12:16','2026-08-06 04:43:30','0'),(21,'2026-08-02','78mm X 51mm Thermal Pos Roll','004763',3,NULL,NULL,1,NULL,NULL,37.00,50.00,0.00,50.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:23:07','2026-08-04 07:53:29','0'),(22,'2026-08-02','Rongta RP400H Barcode Label Printer','018496',5,NULL,NULL,1,NULL,NULL,10800.00,12500.00,0.00,12500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:50:00','2026-08-06 04:41:58','1'),(23,'2026-08-02','45mm X 35mm Direct Thermal Label Sticker (DT)','912095',4,NULL,NULL,1,NULL,NULL,0.13,0.22,0.00,0.22,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-02 07:57:40','2026-08-06 07:22:35','0'),(25,'2026-08-04','G-Printer GP-3120TU Barcode Thermal Label Printer','017147',5,NULL,NULL,1,NULL,NULL,6000.00,7500.00,0.00,7500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-04 04:26:59','2026-08-06 04:40:22','1'),(26,'2026-08-04','100mm X 50mm Direct Thermal Label Sticker (DT)','283158',4,NULL,NULL,1,NULL,NULL,0.36,0.60,0.00,0.60,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-04 07:00:36','2026-08-04 08:10:57','0'),(27,'2026-08-04','50mm X 75mm Transferred Thermal Label Sticker (TT)','267535',4,NULL,NULL,1,NULL,NULL,0.23,0.26,0.00,0.26,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-04 09:43:39','2026-08-04 09:43:39','0'),(28,'2026-08-06','75mm X 100mm Transferred Thermal Label Sticker (TT)','542194',4,NULL,NULL,1,NULL,NULL,0.45,0.85,0.00,0.85,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:06:34','2026-08-06 05:06:34','0'),(29,'2026-08-06','Zebra DS2208 Corded 1D/2D Handheld Barcode Scanner','649173',6,NULL,2,1,NULL,NULL,8500.00,9500.00,0.00,9500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:37:54','2026-08-06 05:46:55','1'),(30,'2026-08-06','Sunlux XL-3206 2D Wired Barcode Scanner','249267',6,NULL,3,1,NULL,NULL,1950.00,3000.00,0.00,3000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:39:20','2026-08-06 05:47:13','1'),(31,'2026-08-06','Cash Drawer KER-410S Economical 8 Bills 4 Coins','918574',7,NULL,4,1,NULL,NULL,4600.00,5500.00,0.00,5500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:42:14','2026-08-06 05:47:42','0'),(32,'2026-08-06','Zebra Symbol DS9308 1D-2D-QR USB Barcode Scanner','303087',6,NULL,2,1,NULL,NULL,11000.00,14500.00,0.00,14500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:49:58','2026-08-06 05:49:58','1'),(33,'2026-08-06','GPRINTER GP -802 THERMAL POS PRINTER','527655',2,NULL,8,1,NULL,NULL,10200.00,12500.00,0.00,12500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:51:44','2026-08-06 05:51:44','1'),(34,'2026-08-06','A4 Tech Mouse','992773',10,NULL,9,1,NULL,NULL,1.00,500.00,0.00,500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:53:18','2026-08-06 05:53:18','1'),(35,'2026-08-06','Epson EcoTank L3210 A4 All-in-One Ink Tank Printer','964355',12,NULL,10,1,NULL,NULL,16900.00,20000.00,0.00,20000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:57:51','2026-08-06 05:57:51','1'),(36,'2026-08-06','78mm X 50mm Thermal Pos Roll','588677',3,NULL,NULL,1,NULL,NULL,33.00,36.00,0.00,36.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 05:59:37','2026-08-06 05:59:37','0'),(37,'2026-08-06','30*40mm DT Sticker','932360',4,NULL,NULL,1,NULL,NULL,0.12,0.20,0.00,0.20,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:00:36','2026-08-06 06:00:36','0'),(38,'2026-08-06','G-Printer GP-3120TUD Barcode Label Printer','951330',5,NULL,8,1,NULL,NULL,5340.00,7500.00,0.00,7500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:03:18','2026-08-06 06:03:18','1'),(39,'2026-08-06','M405E Heavy Duty Cash Drawer','544804',7,NULL,NULL,1,NULL,NULL,4500.00,7500.00,0.00,7500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:06:16','2026-08-06 06:06:16','0'),(41,'2026-08-06','C585P i5/10gen POS TERMINAL','547910',13,NULL,NULL,1,NULL,NULL,65000.00,75000.00,0.00,75000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:22:47','2026-08-06 06:22:47','1'),(42,'2026-08-06','Rongta RP335 80mm USB & LAN Thermal Receipt Printer','097314',2,NULL,11,1,NULL,NULL,3200.00,6000.00,0.00,6000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:25:25','2026-08-06 06:25:25','1'),(43,'2026-08-06','XP-t361U Thermal Label Printer','497716',5,NULL,12,1,NULL,NULL,5000.00,8500.00,0.00,8500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:26:59','2026-08-06 06:26:59','1'),(44,'2026-08-06','K28 Wireless Scanner','073119',6,NULL,NULL,1,NULL,NULL,3000.00,4500.00,0.00,4500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:27:45','2026-08-06 06:27:45','1'),(45,'2026-08-06','Computer Setup','827236',14,NULL,NULL,1,NULL,NULL,19500.00,23000.00,0.00,23000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:29:10','2026-08-11 09:10:19','0'),(46,'2026-08-06','100mm X 50mm (500pcs) Direct Thermal Label Sticker(DT)','930346',4,NULL,NULL,1,NULL,NULL,0.48,0.60,0.00,0.60,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:30:48','2026-08-06 06:30:48','0'),(47,'2026-08-06','78mm X 38mm Thermal Pos Roll','043445',3,NULL,NULL,1,NULL,NULL,18.00,25.00,0.00,25.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 06:31:24','2026-08-06 06:31:24','0'),(48,'2026-08-06','Rongta RP80VI Thermal Label Barcode Printer','689683',5,NULL,11,1,NULL,NULL,12500.00,16000.00,0.00,16000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:05:20','2026-08-06 07:05:20','1'),(49,'2026-08-06','Tovi TA2 2D Wired Barcode Scanner','593299',6,NULL,13,1,NULL,NULL,1500.00,2500.00,0.00,2500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:06:56','2026-08-06 07:06:56','1'),(50,'2026-08-06','Syble XB-2055 2D Laser Barcode Scanner','973235',6,NULL,14,1,NULL,NULL,1040.00,2500.00,0.00,2500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:09:08','2026-08-06 07:09:08','1'),(51,'2026-08-06','Syble XB-2055 2D Laser Barcode Scanner With Stand','036330',6,NULL,14,1,NULL,NULL,1040.00,3500.00,0.00,3500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:10:33','2026-08-06 07:10:33','1'),(52,'2026-08-06','Rongta RP335 80mm USB Thermal POS Printer','274427',2,NULL,11,1,NULL,NULL,4800.00,5500.00,0.00,5500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:13:55','2026-08-06 07:13:55','1'),(53,'2026-08-06','38mm X 25mm Transfarred Thermal Label Sticker (TT)','957683',4,NULL,NULL,1,NULL,NULL,0.06,0.12,0.00,0.12,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 07:20:44','2026-08-06 07:20:44','0'),(54,'2026-08-06','50mm X 25mm Direct Thermal Label Sticker (DT)','212779',4,NULL,NULL,1,NULL,NULL,0.12,0.20,0.00,0.20,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 11:21:05','2026-08-06 11:21:05','0'),(55,'2026-08-06','50mm X 20mm Transferred Thermal Label Sticker (TT)','176955',4,NULL,NULL,1,NULL,NULL,0.11,0.17,0.00,0.17,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 11:21:44','2026-08-06 11:21:44','0'),(56,'2026-08-06','50mm X 30mm Transferred Thermal Label Sticker (TT)','017955',4,NULL,NULL,1,NULL,NULL,0.10,0.15,0.00,0.15,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 11:22:19','2026-08-06 11:22:19','0'),(57,'2026-08-06','50mm X 30mm Direct Thermal Label Sticker (DT)','221926',4,NULL,NULL,1,NULL,NULL,0.14,0.22,0.00,0.22,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-06 11:22:55','2026-08-06 11:22:55','0'),(58,'2026-08-08','75mm X 75mm Transferred Thermal Label Sticker (TT)','814409',4,NULL,NULL,1,NULL,NULL,0.36,0.70,0.00,0.70,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:28:22','2026-08-08 04:28:22','0'),(59,'2026-08-08','75mm X 75mm Direct Thermal Label Sticker (DT)','466410',4,NULL,NULL,1,NULL,NULL,0.42,0.80,0.00,0.80,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:29:08','2026-08-08 04:29:08','0'),(60,'2026-08-08','100mm X 100mm Transferred Thermal Label Sticker (TT)','733438',4,NULL,NULL,1,NULL,NULL,0.45,1.20,0.00,1.20,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:30:48','2026-08-08 04:30:48','0'),(61,'2026-08-08','100mm X 100mm Direct Thermal Label Sticker (DT)','911158',4,NULL,NULL,1,NULL,NULL,0.80,1.30,0.00,1.30,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:31:35','2026-08-08 04:31:35','0'),(62,'2026-08-08','100mm X 150mm Direct Thermal Label Sticker (DT)','129326',4,NULL,NULL,1,NULL,NULL,1.05,1.60,0.00,1.60,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:32:28','2026-08-08 04:32:28','0'),(63,'2026-08-08','100mm X 150mm Transferred Thermal Label Sticker (TT)','011576',4,NULL,NULL,1,NULL,NULL,0.88,1.50,0.00,1.50,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:34:11','2026-08-08 04:34:11','0'),(64,'2026-08-08','82mm X 12mm Transferred Thermal Label Sticker (PP)','202945',4,NULL,NULL,1,NULL,NULL,0.60,1.30,0.00,1.30,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 04:35:57','2026-08-08 04:35:57','0'),(65,'2026-08-08','78mm X 56mm Thermal Pos Roll','439265',3,NULL,NULL,1,NULL,NULL,45.00,60.00,0.00,60.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 05:13:07','2026-08-08 05:13:07','0'),(66,'2026-08-08','78mm X 78mm Thermal Pos Roll','891356',3,NULL,NULL,1,NULL,NULL,88.00,120.00,0.00,120.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 05:14:00','2026-08-08 05:14:00','0'),(68,'2026-08-08','75mm X 150mm Direct Thermal Label Sticker (DT)','062581',4,NULL,NULL,1,NULL,NULL,1.15,1.80,0.00,1.80,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 05:16:32','2026-08-08 05:16:32','0'),(69,'2026-08-08','50mm X 100mm Direct Thermal Label Sticker (DT)','994920',4,NULL,NULL,1,NULL,NULL,0.40,0.60,0.00,0.60,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 06:29:33','2026-08-08 06:29:33','0'),(70,'2026-08-08','YUMITE YT-200 WIRELESS Scanner','613909',6,NULL,5,1,NULL,NULL,2800.00,4500.00,0.00,4500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 06:31:14','2026-08-08 06:31:14','1'),(71,'2026-08-08','Only PC','116892',14,NULL,NULL,1,NULL,NULL,1.00,48700.00,0.00,48700.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 07:05:12','2026-08-27 09:24:39','0'),(72,'2026-08-08','Rongta RP336 USB 80mm Thermal Receipt Printer','543020',2,NULL,11,1,NULL,NULL,5700.00,6500.00,0.00,6500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 09:59:56','2026-08-08 09:59:56','1'),(73,'2026-08-08','YUMITE YT-100 2D Scanner','220201',6,NULL,5,1,NULL,NULL,1800.00,2500.00,0.00,2500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:48:24','2026-08-08 10:48:24','1'),(74,'2026-08-08','40mm X 20mm Direct Thermal Label Sticker','671217',4,NULL,NULL,1,NULL,NULL,0.06,0.12,0.00,0.12,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:49:04','2026-08-08 10:49:04','0'),(75,'2026-08-08','Zebra 230 Print Head','524176',16,NULL,2,1,NULL,NULL,400.00,700.00,0.00,700.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:50:53','2026-08-08 10:50:53','0'),(76,'2026-08-08','100mm X 75mm Transferred Thermal Label Sticker (TT)','266204',4,NULL,NULL,1,NULL,NULL,0.45,0.90,0.00,0.90,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:51:38','2026-08-08 10:51:38','0'),(77,'2026-08-08','75mm X 50mm Direct Thermal Label Sticker (DT)','496302',4,NULL,NULL,1,NULL,NULL,0.26,0.60,0.00,0.60,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:52:34','2026-08-08 10:52:34','0'),(78,'2026-08-08','55mm X 30mm Directs Thermal Label Sticker','951986',4,NULL,NULL,1,NULL,NULL,0.08,0.15,0.00,0.15,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:53:21','2026-08-08 10:53:21','0'),(79,'2026-08-08','56mm X 30mm Thermal Pos Roll','039020',3,NULL,NULL,1,NULL,NULL,14.00,25.00,0.00,25.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:54:13','2026-08-08 10:54:13','0'),(80,'2026-08-08','56mm X 40mm Thermal Pos Roll','857279',3,NULL,NULL,1,NULL,NULL,18.00,30.00,0.00,30.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:54:47','2026-08-08 10:54:47','0'),(81,'2026-08-08','78mm X 48mm Thermal Pos Roll','386084',3,NULL,NULL,1,NULL,NULL,36.00,50.00,0.00,50.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 10:55:26','2026-08-08 10:55:26','0'),(82,'2026-08-08','Gprinter GP 1224T Barcode Label Printer','503114',5,NULL,8,1,NULL,NULL,15500.00,16500.00,0.00,16500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:23:35','2026-08-08 11:23:35','1'),(83,'2026-08-08','Maken MK 410 Classic Roller Cash Drawer','404602',7,NULL,4,1,NULL,NULL,5500.00,6000.00,0.00,6000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:24:49','2026-08-08 11:24:49','0'),(84,'2026-08-08','Dahua TM-A Weighing Scale Barcode Scale','057983',17,NULL,15,1,NULL,NULL,32000.00,38000.00,0.00,38000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:26:55','2026-08-08 11:26:55','1'),(85,'2026-08-08','CAS CL5200J Label Printing Weighing Scale','493290',17,NULL,16,1,NULL,NULL,36000.00,40000.00,0.00,40000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:27:40','2026-08-08 11:27:40','1'),(86,'2026-08-08','Rongta RLS1100C 30kg Electronic Weighing Scale','577706',17,NULL,11,1,NULL,NULL,38000.00,46000.00,0.00,46000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:28:30','2026-08-08 11:28:30','1'),(87,'2026-08-08','Rongta RLS1100 30kg Electronic Weighing Scale','988834',17,NULL,11,1,NULL,NULL,38000.00,45000.00,0.00,45000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-08 11:29:22','2026-08-08 11:29:22','1'),(88,'2026-08-10','HI POWER BODERLESS MONITOR 22INCH','456634',15,NULL,NULL,1,NULL,NULL,7500.00,8200.00,0.00,8200.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-10 12:11:51','2026-08-10 12:11:51','1'),(89,'2026-08-16','55*300mm Computer Printer Ribbon Premium Wax','971147',9,NULL,NULL,1,NULL,NULL,130.00,250.00,0.00,250.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-16 05:52:35','2026-08-16 05:52:35','0'),(90,'2026-08-16','Yumite EY-400AH Cash Drawer','353069',7,NULL,5,1,NULL,NULL,6500.00,7500.00,0.00,7500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-16 06:08:48','2026-08-16 06:08:48','0'),(91,'2026-08-20','Xprinter -P502A','817023',2,NULL,12,1,NULL,NULL,2200.00,3500.00,0.00,3500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-20 07:34:55','2026-08-20 07:34:55','1'),(93,'2026-08-25','HENEX ID & 2D USB WIRED SPECIAL BARCODE SCANNER MODEL-H-310','227816',6,NULL,17,1,NULL,NULL,4500.00,6000.00,0.00,6000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-25 04:33:16','2026-08-25 04:33:16','1'),(94,'2026-08-25','G-PRINTER THERMAL RECEIPT PRINTER MODEL-GPD802','387743',2,NULL,8,1,NULL,NULL,10000.00,12000.00,0.00,12000.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-25 04:35:53','2026-08-25 04:35:53','1'),(95,'2026-08-25','BQ400AH 8 Bill & 4 Coin Electric Cash Drawer','145125',7,NULL,NULL,1,NULL,NULL,4600.00,5500.00,0.00,5500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-25 04:43:07','2026-08-25 04:43:07','0'),(96,'2026-08-25','Xprinter XP, T361U-2-IN-01 Printer','136272',18,NULL,12,1,NULL,NULL,5800.00,7500.00,0.00,7500.00,'0',0,NULL,NULL,NULL,NULL,NULL,NULL,'1',1,'2026-08-25 07:06:08','2026-08-25 07:06:08','1');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `purchase_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `warranty_value` int DEFAULT NULL,
  `warranty_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_qty` decimal(10,2) DEFAULT '0.00',
  `rtn_main` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_sub` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_main` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_sub` decimal(10,2) NOT NULL DEFAULT '0.00',
  `actual_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `is_return` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_items_product_id_foreign` (`product_id`),
  CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

LOCK TABLES `purchase_items` WRITE;
/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
INSERT INTO `purchase_items` VALUES (7,'2026-08-02',2,6,4,NULL,200.00,4.00,0.00,800.00,NULL,'Day',0.00,0.00,0.00,0.00,4.00,0.00,800.00,'0','2026-08-02 05:50:17','2026-08-08 06:24:47',NULL),(13,'2026-08-02',2,11,9,NULL,1500.00,3.00,0.00,4500.00,NULL,'Day',0.00,0.00,0.00,0.00,3.00,0.00,4500.00,'0','2026-08-02 06:22:48','2026-08-27 05:41:56','603030003675\n603030004775\n603030003575'),(14,'2026-08-02',2,12,10,NULL,2500.00,1.00,0.00,2500.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,2500.00,'0','2026-08-02 06:26:22','2026-08-08 06:27:34','6030300010R7'),(15,'2026-08-02',2,13,11,NULL,1000.00,1.00,0.00,1000.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,1000.00,'0','2026-08-02 06:32:46','2026-08-02 06:32:46','19287000501471'),(16,'2026-08-02',2,14,12,NULL,1500.00,2.00,0.00,3000.00,NULL,'Day',1.00,0.00,0.00,0.00,2.00,0.00,3000.00,'0','2026-08-02 06:36:17','2026-08-16 06:27:57','5092300007D4\n5092300013D4'),(17,'2026-08-02',2,15,13,NULL,3000.00,3.00,0.00,9000.00,NULL,'Day',3.00,0.00,0.00,0.00,3.00,0.00,9000.00,'0','2026-08-02 06:43:51','2026-08-02 06:43:51','A597010000540088\nA597010000540085\nA597010000540048'),(18,'2026-08-02',2,16,14,NULL,150.00,12.00,0.00,1800.00,NULL,'Day',10.00,0.00,0.00,0.00,12.00,0.00,1800.00,'0','2026-08-02 06:46:16','2026-08-20 08:09:11',NULL),(19,'2026-08-02',2,17,15,NULL,4200.00,1.00,0.00,4200.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,4200.00,'0','2026-08-02 06:50:59','2026-08-02 07:08:38','80TBKUS2CA50293'),(20,'2026-08-02',2,18,16,NULL,6700.00,2.00,0.00,13400.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,13400.00,'0','2026-08-02 06:55:18','2026-08-20 11:12:30','3.02.05.0032456513600905\n3.02.05.0032456513600904'),(21,'2026-08-02',2,19,17,NULL,6500.00,1.00,0.00,6500.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,6500.00,'0','2026-08-02 06:58:17','2026-08-16 06:27:57','328010000480010'),(22,'2026-08-02',2,20,18,NULL,4800.00,1.00,0.00,4800.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,4800.00,'0','2026-08-02 07:02:12','2026-08-13 06:32:57','5121600008A1'),(23,'2026-08-02',2,21,19,NULL,2500.00,2.00,0.00,5000.00,NULL,'Day',2.00,0.00,0.00,0.00,2.00,0.00,5000.00,'0','2026-08-02 07:04:41','2026-08-02 07:04:41','2607033068\n2607033072'),(24,'2026-08-02',2,22,20,NULL,3000.00,6.00,0.00,18000.00,NULL,'Day',3.00,0.00,0.00,0.00,6.00,0.00,18000.00,'0','2026-08-02 07:12:52','2026-08-13 06:32:57',NULL),(25,'2026-08-02',2,23,21,NULL,40.00,200.00,0.00,8000.00,NULL,'Day',0.00,0.00,0.00,0.00,200.00,0.00,8000.00,'0','2026-08-02 07:23:54','2026-08-02 07:24:35',NULL),(26,'2026-08-02',2,24,22,NULL,11000.00,2.00,0.00,22000.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,22000.00,'0','2026-08-02 07:52:09','2026-08-06 06:55:03','A4000100630170\nA4000100630025'),(28,'2026-08-02',2,26,21,NULL,40.00,1000.00,0.00,40000.00,NULL,'Day',0.00,0.00,0.00,0.00,1000.00,0.00,40000.00,'0','2026-08-02 07:58:37','2026-08-08 06:20:44',NULL),(32,'2026-08-04',2,30,15,NULL,4200.00,2.00,0.00,8400.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,8400.00,'0','2026-08-04 06:47:37','2026-08-08 10:39:58','80TBKUS2CA50290\n80TBKUS2CA50289'),(33,'2026-08-04',2,31,4,NULL,200.00,6.00,0.00,1200.00,NULL,'Day',0.00,0.00,0.00,0.00,6.00,0.00,1200.00,'0','2026-08-04 06:58:02','2026-08-11 11:58:11',NULL),(42,'2026-08-04',2,35,26,NULL,0.36,200000.00,0.00,72000.00,NULL,'Day',0.00,0.00,0.00,0.00,200000.00,0.00,72000.00,'0','2026-08-04 08:13:25','2026-08-25 07:12:24',NULL),(43,'2026-08-04',2,35,6,NULL,0.13,200000.00,0.00,26000.00,NULL,'Day',0.00,0.00,0.00,0.00,200000.00,0.00,26000.00,'0','2026-08-04 08:13:25','2026-08-06 06:53:47',NULL),(44,'2026-08-04',2,35,21,NULL,37.00,500.00,0.00,18500.00,NULL,'Day',0.00,0.00,0.00,0.00,500.00,0.00,18500.00,'0','2026-08-04 08:13:25','2026-08-10 05:53:29',NULL),(54,'2026-08-04',2,36,6,NULL,0.13,155000.00,0.00,20150.00,NULL,'Day',109997.00,0.00,0.00,0.00,155000.00,0.00,20150.00,'0','2026-08-04 09:19:44','2026-09-06 16:20:30',NULL),(55,'2026-08-04',2,37,7,NULL,0.13,80000.00,0.00,10400.00,NULL,'Day',69998.00,0.00,0.00,0.00,80000.00,0.00,10400.00,'0','2026-08-04 09:30:18','2026-09-03 18:37:45',NULL),(56,'2026-08-04',2,38,3,NULL,0.26,40000.00,0.00,10400.00,NULL,'Day',0.00,0.00,0.00,0.00,40000.00,0.00,10400.00,'0','2026-08-04 09:35:47','2026-08-27 04:52:32',NULL),(57,'2026-08-04',2,39,23,NULL,0.13,190000.00,0.00,24700.00,NULL,'Day',0.00,0.00,0.00,0.00,190000.00,0.00,24700.00,'0','2026-08-04 09:52:46','2026-08-08 09:26:52',NULL),(58,'2026-08-04',2,40,8,NULL,0.11,144000.00,0.00,15840.00,NULL,'Day',143994.00,0.00,0.00,0.00,144000.00,0.00,15840.00,'0','2026-08-04 09:57:54','2026-09-06 16:20:30',NULL),(59,'2026-08-06',2,41,38,NULL,5800.00,4.00,0.00,23200.00,NULL,'Day',0.00,0.00,0.00,0.00,4.00,0.00,23200.00,'0','2026-08-06 10:29:16','2026-08-17 10:08:26','3.02.05.0036656532300308\n3.02.05.0036656532300282\n3.02.05.0036656532300424\n3.02.05.0036656532300167'),(60,'2026-08-06',2,42,15,NULL,4200.00,2.00,0.00,8400.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,8400.00,'0','2026-08-06 12:13:45','2026-08-30 07:32:12','80TBKUS2CA50298\n80TBKUS2CA50294'),(62,'2026-08-06',2,44,2,NULL,0.09,207000.00,0.00,18630.00,NULL,'Day',44998.00,0.00,0.00,0.00,207000.00,0.00,18630.00,'0','2026-08-06 12:39:51','2026-09-06 16:20:29',NULL),(63,'2026-08-08',2,45,38,NULL,5340.00,1.00,0.00,5340.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,5340.00,'0','2026-08-08 05:53:53','2026-08-17 11:25:36','3.02.05.0036656532300479'),(65,'2026-08-08',2,47,23,NULL,0.13,200000.00,0.00,26000.00,NULL,'Day',167996.00,0.00,0.00,0.00,200000.00,0.00,26000.00,'0','2026-08-08 09:24:28','2026-09-06 16:20:30',NULL),(71,'2026-08-08',2,48,10,NULL,2350.00,10.00,0.00,23500.00,NULL,'Day',8.00,0.00,0.00,0.00,10.00,0.00,23500.00,'0','2026-08-08 10:26:18','2026-08-30 07:32:12','6051900069R7\n6051900077R7\n6051900081R7\n6051900090R7\n6051900074R7\n6051900078R7\n6051900082R7\n6051900076R7\n6051900079R7\n6051900085R7'),(72,'2026-08-08',2,48,72,NULL,5700.00,10.00,0.00,57000.00,NULL,'Day',10.00,0.00,0.00,0.00,10.00,0.00,57000.00,'0','2026-08-08 10:26:18','2026-08-08 10:26:18','A339010000630037\nA339010000630038\nA339010000630039\nA339010000630041\nA339010000630042\nA339010000630043\nA339010000630044\nA339010000630045\nA339010000630046\nA339010000630047'),(73,'2026-08-10',2,49,39,NULL,4500.00,1.00,0.00,4500.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,4500.00,'0','2026-08-10 05:55:20','2026-08-10 05:55:20',NULL),(74,'2026-08-10',2,50,45,NULL,30000.00,1.00,0.00,30000.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,30000.00,'0','2026-08-10 05:55:42','2026-08-10 10:00:20',NULL),(76,'2026-08-10',2,52,21,NULL,37.00,10.00,0.00,370.00,NULL,'Day',0.00,0.00,0.00,0.00,10.00,0.00,370.00,'0','2026-08-10 12:34:32','2026-08-11 09:16:19',NULL),(77,'2026-08-11',2,53,45,NULL,19500.00,1.00,0.00,19500.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,19500.00,'0','2026-08-11 09:12:00','2026-08-16 06:27:57',NULL),(78,'2026-08-11',2,54,4,NULL,0.50,10000.00,0.00,5000.00,NULL,'Day',0.00,0.00,0.00,0.00,10000.00,0.00,5000.00,'0','2026-08-11 11:54:46','2026-08-20 08:17:26',NULL),(79,'2026-08-12',2,55,4,NULL,0.45,50000.00,0.00,22500.00,NULL,'Day',36010.00,0.00,0.00,0.00,50000.00,0.00,22500.00,'0','2026-08-12 09:02:20','2026-08-30 06:45:30',NULL),(80,'2026-08-12',2,55,21,NULL,37.00,1000.00,0.00,37000.00,NULL,'Day',426.00,0.00,0.00,0.00,1000.00,0.00,37000.00,'0','2026-08-12 09:02:20','2026-08-30 07:32:12',NULL),(82,'2026-08-16',2,57,90,NULL,6500.00,1.00,0.00,6500.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,6500.00,'0','2026-08-16 06:19:37','2026-08-16 06:27:57',NULL),(89,'2026-08-08',2,59,72,NULL,5700.00,1.00,0.00,5700.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,5700.00,'0','2026-08-17 10:37:23','2026-08-17 10:37:23','A339010000630048'),(90,'2026-08-08',2,59,10,NULL,2300.00,1.00,0.00,2300.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,2300.00,'0','2026-08-17 10:37:23','2026-08-17 10:37:23','6030300006R7'),(91,'2026-08-17',2,60,38,NULL,5800.00,2.00,0.00,11600.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,11600.00,'0','2026-08-18 04:36:43','2026-08-22 12:30:30','3.02.05.0036656532300133\n3.02.05.0036656532300248'),(92,'2026-08-16',2,56,89,NULL,130.00,10.00,0.00,1300.00,NULL,'Day',0.00,0.00,0.00,0.00,10.00,0.00,1300.00,'0','2026-08-19 11:31:01','2026-08-19 11:31:01',NULL),(94,'2026-08-06',2,61,71,NULL,1.00,1.00,0.00,1.00,NULL,'Day',0.00,0.00,0.00,0.00,1.00,0.00,1.00,'0','2026-08-19 12:54:34','2026-08-19 12:54:34',NULL),(95,'2026-08-20',2,62,91,NULL,2200.00,1.00,0.00,2200.00,NULL,'Day',1.00,0.00,0.00,0.00,1.00,0.00,2200.00,'0','2026-08-20 07:36:09','2026-08-20 07:36:09','P502ABBU53110015'),(97,'2026-08-20',2,64,5,NULL,16.00,350.00,0.00,5600.00,NULL,'Day',330.00,0.00,0.00,0.00,350.00,0.00,5600.00,'0','2026-08-20 08:28:56','2026-08-20 08:29:43',NULL),(98,'2026-08-22',2,65,54,NULL,0.12,110000.00,0.00,13200.00,NULL,'Day',0.00,0.00,0.00,0.00,110000.00,0.00,13200.00,'0','2026-08-22 13:37:45','2026-08-22 13:38:33',NULL),(99,'2026-08-23',2,66,15,NULL,4500.00,2.00,0.00,9000.00,NULL,'Day',2.00,0.00,0.00,0.00,2.00,0.00,9000.00,'0','2026-08-23 07:47:39','2026-08-23 07:47:39','80TBKUS2ES50928\n80TBKUS2ES50921'),(100,'2026-08-23',2,66,49,NULL,1500.00,2.00,0.00,3000.00,NULL,'Day',0.00,0.00,0.00,0.00,2.00,0.00,3000.00,'0','2026-08-23 07:47:39','2026-08-27 09:31:49','26030190\n26030174'),(101,'2026-08-23',2,66,89,NULL,160.00,10.00,0.00,1600.00,NULL,'Day',10.00,0.00,0.00,0.00,10.00,0.00,1600.00,'0','2026-08-23 07:47:39','2026-08-23 07:47:39',NULL),(102,'2026-08-23',2,67,38,NULL,5340.00,3.00,0.00,16020.00,NULL,'Day',2.00,0.00,0.00,0.00,3.00,0.00,16020.00,'0','2026-08-23 09:06:24','2026-08-30 07:32:12','3.02.05.0035955622800398\n3.02.05.0035955622800397\n3.02.05.0035955622800399'),(103,'2026-08-25',2,68,26,NULL,0.36,1000.00,0.00,360.00,NULL,NULL,0.00,0.00,0.00,0.00,1000.00,0.00,360.00,'0','2026-08-25 06:37:02','2026-08-25 07:12:24',NULL),(104,'2026-08-24',2,69,26,NULL,0.36,50000.00,0.00,18000.00,NULL,NULL,0.00,0.00,0.00,0.00,50000.00,0.00,18000.00,'0','2026-08-25 06:38:25','2026-08-25 07:12:24',NULL),(105,'2026-08-24',2,69,21,NULL,37.00,500.00,0.00,18500.00,NULL,NULL,500.00,0.00,0.00,0.00,500.00,0.00,18500.00,'0','2026-08-25 06:38:25','2026-08-25 06:38:25',NULL),(108,'2026-08-24',2,70,93,NULL,4500.00,1.00,0.00,4500.00,NULL,NULL,0.00,0.00,0.00,0.00,1.00,0.00,4500.00,'0','2026-08-25 06:52:22','2026-08-25 07:43:21','S/N31025100048'),(109,'2026-08-24',2,70,94,NULL,10000.00,1.00,0.00,10000.00,NULL,NULL,0.00,0.00,0.00,0.00,1.00,0.00,10000.00,'0','2026-08-25 06:52:22','2026-08-25 07:43:21','3.01.05.0062822101100566'),(110,'2026-08-25',2,71,96,NULL,5800.00,2.00,0.00,11600.00,NULL,NULL,0.00,0.00,0.00,0.00,2.00,0.00,11600.00,'0','2026-08-25 07:10:59','2026-08-27 09:31:49','T361UBWUS2ER30109\nT361UBWUS2ER30111'),(111,'2026-08-25',2,71,95,NULL,4600.00,1.00,0.00,4600.00,NULL,NULL,0.00,0.00,0.00,0.00,1.00,0.00,4600.00,'0','2026-08-25 07:10:59','2026-08-25 07:43:21',NULL),(115,'2026-08-27',2,73,71,NULL,1.00,1.00,0.00,1.00,NULL,NULL,0.00,0.00,0.00,0.00,1.00,0.00,1.00,'0','2026-08-27 09:29:40','2026-08-27 09:31:49',NULL),(118,'2026-08-29',2,75,49,NULL,1500.00,5.00,0.00,7500.00,NULL,NULL,5.00,0.00,0.00,0.00,5.00,0.00,7500.00,'0','2026-08-30 07:26:26','2026-08-30 07:26:26','26030197\n26030184\n25030116\n25030147\n26030194'),(119,'2026-08-29',2,74,2,NULL,0.09,NULL,0.00,0.00,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'0','2026-08-30 19:38:07','2026-08-30 19:38:07',NULL),(120,'2026-08-29',2,74,3,NULL,0.26,25000.00,0.00,6500.00,NULL,NULL,24999.00,0.00,0.00,0.00,25000.00,0.00,6500.00,'0','2026-08-30 19:38:07','2026-08-30 19:38:07',NULL),(121,'2026-08-31',2,76,2,NULL,0.09,10.00,0.00,0.90,NULL,NULL,10.00,0.00,0.00,0.00,10.00,0.00,0.90,'0','2026-08-30 19:53:11','2026-08-30 19:53:11',NULL),(122,'2026-08-31',2,76,6,NULL,0.13,2000.00,0.00,260.00,NULL,NULL,2000.00,0.00,0.00,0.00,2000.00,0.00,260.00,'0','2026-08-30 19:53:11','2026-08-30 19:53:11',NULL);
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_requisition_items`
--

DROP TABLE IF EXISTS `purchase_requisition_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_requisition_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_requisition_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `current_stock` decimal(12,2) NOT NULL DEFAULT '0.00',
  `reorder_quantity` decimal(12,2) NOT NULL DEFAULT '1.00',
  `estimated_unit_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_estimated_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_requisition_items`
--

LOCK TABLES `purchase_requisition_items` WRITE;
/*!40000 ALTER TABLE `purchase_requisition_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_requisition_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_requisitions`
--

DROP TABLE IF EXISTS `purchase_requisitions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_requisitions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `requisition_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `status` enum('Draft','Pending','Approved','Ordered','Rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `requisition_date` date NOT NULL,
  `total_estimated_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchase_requisitions_requisition_no_unique` (`requisition_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_requisitions`
--

LOCK TABLES `purchase_requisitions` WRITE;
/*!40000 ALTER TABLE `purchase_requisitions` DISABLE KEYS */;
/*!40000 ALTER TABLE `purchase_requisitions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `purchase_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transfer_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `estimated_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT NULL,
  `vat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vat_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_due` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `rtn_total_due` decimal(10,2) NOT NULL DEFAULT '0.00',
  `return_amount` decimal(10,2) DEFAULT '0.00',
  `supplier_invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_invoice_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `is_transfer` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchases_supplier_id_foreign` (`supplier_id`),
  KEY `purchases_created_by_foreign` (`created_by`),
  CONSTRAINT `purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (6,'2026-08-02','PUR00004',NULL,2,2,800.00,'0',0.00,'0',0.00,800.00,800.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 05:50:17','2026-08-02 05:50:17'),(11,'2026-08-02','PUR00009',NULL,2,4,4500.00,'0',0.00,'0',0.00,4500.00,4500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:18:22','2026-08-02 06:22:48'),(12,'2026-08-02','PUR00010',NULL,2,4,2500.00,'0',0.00,'0',0.00,2500.00,2500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:26:22','2026-08-02 06:26:22'),(13,'2026-08-02','PUR00011',NULL,2,3,1000.00,'0',0.00,'0',0.00,1000.00,1000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:32:46','2026-08-02 06:32:46'),(14,'2026-08-02','PUR00012',NULL,2,4,3000.00,'0',0.00,'0',0.00,3000.00,3000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:36:17','2026-08-02 06:36:17'),(15,'2026-08-02','PUR00013',NULL,2,4,9000.00,'0',0.00,'0',0.00,9000.00,9000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(16,'2026-08-02','PUR00014',NULL,2,3,1800.00,'0',0.00,'0',0.00,1800.00,1800.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:46:16','2026-08-02 06:46:16'),(17,'2026-08-02','PUR00015',NULL,2,5,4200.00,'0',0.00,'0',0.00,4200.00,4200.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:50:59','2026-08-02 06:50:59'),(18,'2026-08-02','PUR00016',NULL,2,5,13400.00,'0',0.00,'0',0.00,13400.00,13400.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:55:18','2026-08-02 06:55:18'),(19,'2026-08-02','PUR00017',NULL,2,5,6500.00,'0',0.00,'0',0.00,6500.00,6500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 06:58:17','2026-08-02 06:58:17'),(20,'2026-08-02','PUR00018',NULL,2,5,4800.00,'0',0.00,'0',0.00,4800.00,4800.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:02:12','2026-08-02 07:02:12'),(21,'2026-08-02','PUR00019',NULL,2,5,5000.00,'0',0.00,'0',0.00,5000.00,5000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(22,'2026-08-02','PUR00020',NULL,2,3,18000.00,'0',0.00,'0',0.00,18000.00,18000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:12:52','2026-08-02 07:12:52'),(23,'2026-08-02','PUR00021',NULL,2,2,8000.00,'0',0.00,'0',0.00,8000.00,8000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:23:54','2026-08-02 07:23:54'),(24,'2026-08-02','PUR00022',NULL,2,6,22000.00,'0',0.00,'0',0.00,22000.00,22000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:52:09','2026-08-02 07:52:09'),(26,'2026-08-02','PUR00024',NULL,2,7,40000.00,'0',0.00,'0',0.00,40000.00,40000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-02 07:58:37','2026-08-02 07:58:37'),(30,'2026-08-04','PUR00026',NULL,2,5,8400.00,'0',0.00,'0',0.00,8400.00,8400.00,0.00,8400.00,8400.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 06:47:37','2026-08-08 06:01:58'),(31,'2026-08-04','PUR00027',NULL,2,8,1200.00,'0',0.00,'0',0.00,1200.00,1200.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 06:58:02','2026-08-04 06:58:02'),(35,'2026-08-04','PUR00028',NULL,2,7,116500.00,'0',0.00,'0',0.00,116500.00,116500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 08:11:55','2026-08-04 08:13:25'),(36,'2026-08-04','PUR00029',NULL,2,3,20150.00,'0',0.00,'0',0.00,20150.00,20150.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 09:19:44','2026-08-04 09:19:44'),(37,'2026-08-04','PUR00030',NULL,2,3,10400.00,'0',0.00,'0',0.00,10400.00,10400.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 09:30:18','2026-08-04 09:30:18'),(38,'2026-08-04','PUR00031',NULL,2,3,10400.00,'0',0.00,'0',0.00,10400.00,10400.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 09:35:47','2026-08-04 09:35:47'),(39,'2026-08-04','PUR00032',NULL,2,2,24700.00,'0',0.00,'0',0.00,24700.00,24700.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 09:52:46','2026-08-04 09:52:46'),(40,'2026-08-04','PUR00033',NULL,2,2,15840.00,'0',0.00,'0',0.00,15840.00,15840.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-04 09:57:54','2026-08-04 09:57:54'),(41,'2026-08-06','PUR00034',NULL,2,9,23200.00,'0',0.00,'0',0.00,23200.00,23200.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-06 10:29:16','2026-08-06 10:29:16'),(42,'2026-08-06','PUR00035',NULL,2,5,8400.00,'0',0.00,'0',0.00,8400.00,8400.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-06 12:13:45','2026-08-06 12:13:45'),(44,'2026-08-06','PUR00036',NULL,2,2,18630.00,'0',0.00,'0',0.00,18630.00,18630.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-06 12:39:51','2026-08-06 12:39:51'),(45,'2026-08-08','PUR00037',NULL,2,8,5340.00,'0',0.00,'0',0.00,5340.00,5340.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-08 05:53:53','2026-08-08 05:53:53'),(47,'2026-08-08','PUR00039',NULL,2,11,26000.00,'0',0.00,'0',0.00,26000.00,26000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-08 09:24:28','2026-08-08 09:24:28'),(48,'2026-08-08','PUR00040',NULL,2,4,80500.00,'0',0.00,'0',0.00,80500.00,80500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-08 10:07:04','2026-08-08 10:26:18'),(49,'2026-08-10','PUR00041',NULL,2,13,4500.00,'0',0.00,'0',0.00,4500.00,4500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,2,0,1,'2026-08-10 05:55:20','2026-08-10 05:55:20'),(50,'2026-08-10','PUR00042',NULL,2,12,30000.00,'0',0.00,'0',0.00,30000.00,30000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,2,0,1,'2026-08-10 05:55:42','2026-08-10 05:55:42'),(52,'2026-08-10','PUR00044',NULL,2,8,370.00,'0',0.00,'0',0.00,370.00,370.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-10 12:34:32','2026-08-10 12:34:32'),(53,'2026-08-11','PUR00045',NULL,2,14,19500.00,'0',0.00,'0',0.00,19500.00,19500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-11 09:12:00','2026-08-11 09:12:00'),(54,'2026-08-11','PUR00046',NULL,2,11,5000.00,'0',0.00,'0',0.00,5000.00,5000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,2,0,1,'2026-08-11 11:54:46','2026-08-11 11:54:46'),(55,'2026-08-12','PUR00047',NULL,2,7,59500.00,'0',0.00,'0',0.00,59500.00,59500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-12 09:02:20','2026-08-12 09:02:20'),(56,'2026-08-16','PUR00048',NULL,2,5,1300.00,'0',0.00,'0',0.00,1300.00,32500.00,0.00,0.00,0.00,0.00,31200.00,NULL,NULL,NULL,1,0,1,'2026-08-16 05:56:22','2026-08-19 11:31:01'),(57,'2026-08-16','PUR00049',NULL,2,3,6500.00,'0',0.00,'0',0.00,6500.00,6500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-16 06:19:37','2026-08-16 06:19:37'),(59,'2026-08-08','PUR00050',NULL,2,4,8000.00,'0',0.00,'0',0.00,8000.00,8000.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,'free Product',1,0,1,'2026-08-17 10:21:20','2026-08-17 10:37:23'),(60,'2026-08-17','PUR00051',NULL,2,9,11600.00,'0',0.00,'0',0.00,11600.00,11600.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-18 04:36:43','2026-08-18 04:36:43'),(61,'2026-08-06','PUR00052',NULL,2,10,1.00,'0',0.00,'0',0.00,1.00,1.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-19 12:46:10','2026-08-19 12:54:34'),(62,'2026-08-20','PUR00053',NULL,2,3,2200.00,'0',0.00,'0',0.00,2200.00,2200.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-20 07:36:09','2026-08-20 07:36:09'),(64,'2026-08-20','PUR00054',NULL,2,3,5600.00,'0',0.00,'0',0.00,5600.00,5600.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-20 08:28:56','2026-08-20 08:28:56'),(65,'2026-08-22','PUR00055',NULL,2,11,13200.00,'0',0.00,'0',0.00,13200.00,0.00,13200.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,2,0,0,'2026-08-22 13:37:45','2026-08-22 13:37:45'),(66,'2026-08-23','PUR00056',NULL,2,5,13600.00,'0',0.00,'0',0.00,13600.00,13600.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(67,'2026-08-23','PUR00057',NULL,2,9,16020.00,'0',0.00,'0',0.00,16020.00,16020.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(68,'2026-08-25','PUR00058',NULL,2,3,360.00,'0',0.00,'0',0.00,360.00,360.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-25 06:37:02','2026-08-25 06:37:02'),(69,'2026-08-24','PUR00059',NULL,2,7,36500.00,'0',0.00,'0',0.00,36500.00,36500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-25 06:38:25','2026-08-25 06:38:25'),(70,'2026-08-24','PUR00058',NULL,2,15,14500.00,'0',0.00,'0',0.00,14500.00,14500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-25 06:52:00','2026-08-25 06:52:22'),(71,'2026-08-25','PUR00059',NULL,2,16,16200.00,'0',0.00,'0',0.00,16200.00,16200.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(73,'2026-08-27','PUR00060',NULL,2,17,1.00,'0',0.00,'0',0.00,1.00,1.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-27 09:29:40','2026-08-27 09:29:40'),(74,'2026-08-29','PUR00061',NULL,2,11,6500.00,'0',0.00,'0',0.00,6500.00,6500.00,0.46,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-30 06:43:46','2026-08-30 19:38:07'),(75,'2026-08-29','PUR00062',NULL,2,5,7500.00,'0',0.00,'0',0.00,7500.00,7500.00,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,1,0,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(76,'2026-08-31','PUR00063',NULL,2,2,260.90,'10%',26.09,'0',0.00,234.81,234.81,0.00,0.00,0.00,0.00,0.00,NULL,NULL,NULL,2,0,1,'2026-08-30 19:53:11','2026-08-30 19:53:11');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotation_items`
--

DROP TABLE IF EXISTS `quotation_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotation_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `quotation_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `rate` decimal(15,2) NOT NULL,
  `main_qty` decimal(15,2) NOT NULL,
  `sub_qty` decimal(15,2) NOT NULL DEFAULT '0.00',
  `product_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL,
  `product_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imei` text COLLATE utf8mb4_unicode_ci,
  `warranty_value` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quotation_items_quotation_id_foreign` (`quotation_id`),
  CONSTRAINT `quotation_items_quotation_id_foreign` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotation_items`
--

LOCK TABLES `quotation_items` WRITE;
/*!40000 ALTER TABLE `quotation_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `quotation_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotations`
--

DROP TABLE IF EXISTS `quotations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quotations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `quotation_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `vehicle_reg_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `estimated_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `vat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0.00',
  `vat_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `delivery_charge` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '0',
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `quotations_quotation_no_unique` (`quotation_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotations`
--

LOCK TABLES `quotations` WRITE;
/*!40000 ALTER TABLE `quotations` DISABLE KEYS */;
/*!40000 ALTER TABLE `quotations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `racks`
--

DROP TABLE IF EXISTS `racks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `racks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `branch_id` bigint unsigned DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `racks`
--

LOCK TABLES `racks` WRITE;
/*!40000 ALTER TABLE `racks` DISABLE KEYS */;
/*!40000 ALTER TABLE `racks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retail_coupons`
--

DROP TABLE IF EXISTS `retail_coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `retail_coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum('fixed','percent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fixed',
  `discount_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `max_discount_amount` decimal(12,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `usage_limit_total` int DEFAULT NULL,
  `usage_limit_per_customer` int NOT NULL DEFAULT '1',
  `used_count` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `retail_coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retail_coupons`
--

LOCK TABLES `retail_coupons` WRITE;
/*!40000 ALTER TABLE `retail_coupons` DISABLE KEYS */;
INSERT INTO `retail_coupons` VALUES (1,2,'PKG-1784547784','ezrhgrftshsr','fixed',100.00,10000.00,100000.00,NULL,NULL,NULL,1,0,1,'2026-09-03 20:26:24','2026-09-03 20:26:24');
/*!40000 ALTER TABLE `retail_coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retail_promotion_items`
--

DROP TABLE IF EXISTS `retail_promotion_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `retail_promotion_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `promotion_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `role` enum('buy','get_free','bundle_item') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buy',
  `required_qty` decimal(10,2) NOT NULL DEFAULT '1.00',
  `reward_qty` decimal(10,2) NOT NULL DEFAULT '1.00',
  `discount_pct` decimal(5,2) NOT NULL DEFAULT '100.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retail_promotion_items`
--

LOCK TABLES `retail_promotion_items` WRITE;
/*!40000 ALTER TABLE `retail_promotion_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `retail_promotion_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `retail_promotions`
--

DROP TABLE IF EXISTS `retail_promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `retail_promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('bogo','combo','volume','flash_deal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bogo',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `days_of_week` json DEFAULT NULL,
  `min_spend` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount_type` enum('fixed','percent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percent',
  `discount_value` decimal(12,2) NOT NULL DEFAULT '0.00',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `retail_promotions`
--

LOCK TABLES `retail_promotions` WRITE;
/*!40000 ALTER TABLE `retail_promotions` DISABLE KEYS */;
/*!40000 ALTER TABLE `retail_promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_items`
--

DROP TABLE IF EXISTS `return_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `return_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `invoice_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `return_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `purchase_price` decimal(10,2) DEFAULT '0.00',
  `pur_subtotal` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `return_items_return_id_foreign` (`return_id`),
  KEY `return_items_product_id_foreign` (`product_id`),
  CONSTRAINT `return_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `return_items_return_id_foreign` FOREIGN KEY (`return_id`) REFERENCES `return_tbls` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_items`
--

LOCK TABLES `return_items` WRITE;
/*!40000 ALTER TABLE `return_items` DISABLE KEYS */;
INSERT INTO `return_items` VALUES (1,'2026-08-13',2,'5',1,18,NULL,5700.00,1.00,0.00,4800.00,4800.00,5700.00,'2026-08-13 06:32:57','2026-08-13 06:32:57','5121600008A1'),(2,'2026-08-13',2,'5',1,20,NULL,4000.00,1.00,0.00,3000.00,3000.00,4000.00,'2026-08-13 06:32:57','2026-08-13 06:32:57',NULL),(3,'2026-08-13',2,'4',2,15,NULL,5500.00,1.00,0.00,4200.00,4200.00,5500.00,'2026-08-13 06:33:34','2026-08-13 06:33:34','80TBKUS2CA50293');
/*!40000 ALTER TABLE `return_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_purchase_items`
--

DROP TABLE IF EXISTS `return_purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `return_purchase_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `purchase_id` bigint unsigned NOT NULL,
  `rtnPurchase_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `return_purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `return_purchase_items_rtnpurchase_id_foreign` (`rtnPurchase_id`),
  KEY `return_purchase_items_product_id_foreign` (`product_id`),
  CONSTRAINT `return_purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `return_purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  CONSTRAINT `return_purchase_items_rtnpurchase_id_foreign` FOREIGN KEY (`rtnPurchase_id`) REFERENCES `return_purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_purchase_items`
--

LOCK TABLES `return_purchase_items` WRITE;
/*!40000 ALTER TABLE `return_purchase_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `return_purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_purchases`
--

DROP TABLE IF EXISTS `return_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `return_purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `purchase_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimated_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_return` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `return_purchases_created_by_foreign` (`created_by`),
  CONSTRAINT `return_purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_purchases`
--

LOCK TABLES `return_purchases` WRITE;
/*!40000 ALTER TABLE `return_purchases` DISABLE KEYS */;
/*!40000 ALTER TABLE `return_purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_tbls`
--

DROP TABLE IF EXISTS `return_tbls`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `return_tbls` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `invoice_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estimated_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_return` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `return_tbls_created_by_foreign` (`created_by`),
  CONSTRAINT `return_tbls_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_tbls`
--

LOCK TABLES `return_tbls` WRITE;
/*!40000 ALTER TABLE `return_tbls` DISABLE KEYS */;
INSERT INTO `return_tbls` VALUES (1,'2026-08-13',2,'5','8',9700.00,'0',0.00,9700.00,0,1,'2026-08-13 06:32:57','2026-08-13 06:32:57'),(2,'2026-08-13',2,'4','8',5500.00,'0',0.00,5500.00,0,1,'2026-08-13 06:33:34','2026-08-13 06:33:34');
/*!40000 ALTER TABLE `return_tbls` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `permission` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `roles_chk_1` CHECK (json_valid(`permission`))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin','admin',1,'{\"activity-log\":{\"index\":true,\"details\":true,\"clear\":true},\"ad-cost\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"ai-auditor\":{\"index\":true,\"audit\":true,\"fix\":true},\"ai-chatbot\":{\"chat\":true,\"clear\":true},\"asset\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"bank-account\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"brand\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"category\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"color\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"courier\":{\"tracking\":true},\"crm\":{\"dashboard\":true,\"leads\":true,\"deals\":true,\"activities\":true,\"tickets\":true,\"segments\":true,\"loyalty\":true,\"greetings\":true,\"whatsapp\":true,\"due_recovery\":true,\"feedback\":true,\"sales_targets\":true,\"clv\":true,\"campaign_roi\":true},\"customer\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true,\"upcoming-wishlist\":true,\"previous\":true,\"fraud-check\":true,\"vehicles\":true},\"damage\":{\"index\":true,\"create\":true,\"insert\":true,\"delete\":true},\"dashboard\":{\"dashboard\":true,\"filter\":true,\"product-sales-summary\":true},\"debugbar\":{\"openhandler\":true,\"clockwork\":true,\"assets\":true,\"cache\":true,\"queries\":true},\"default\":{\"livewire\":true},\"discount-group\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"due\":{\"invoice\":true},\"employee\":{\"salary\":true,\"payment\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"expense\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"category-index\":true,\"category-store\":true,\"category-update\":true,\"category-destroy\":true},\"financial\":{\"chart-of-accounts\":true,\"profit-loss\":true,\"trial-balance\":true,\"balance-sheet\":true,\"analytics\":true},\"installments\":{\"index\":true,\"today-due\":true,\"today-collection\":true,\"overdue\":true,\"completed\":true,\"show\":true,\"collect\":true,\"receipt\":true},\"inv\":{\"edit\":true},\"invoice\":{\"barcode\":true,\"pay\":true,\"up\":true,\"exchange\":true,\"print\":true,\"return\":true,\"ex\":true,\"online\":true,\"offline-data\":true,\"hold\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"multiple\":{\"barcode\":true,\"barcode-print\":true},\"note\":{\"download\":true},\"otp\":{\"verify\":true},\"ownership\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"pathao\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"order\":true,\"zones\":true,\"areas\":true},\"payment\":{\"pay-customer\":true,\"pay-customer-store\":true,\"pay-supplier\":true,\"pay-supplier-store\":true,\"customer-destroy\":true,\"supplier-destroy\":true},\"payroll\":{\"department\":true,\"designation\":true,\"leave-type\":true,\"leave-application\":true,\"attendance\":true,\"salary-sheet\":true},\"platform\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"pre-orders\":{\"index\":true,\"show\":true,\"store\":true,\"edit\":true,\"update\":true,\"convert\":true,\"cancel\":true,\"destroy\":true},\"product\":{\"update-racks\":true,\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"search\":true,\"update-description\":true},\"purchase\":{\"pay\":true,\"edit\":true,\"updat\":true,\"print\":true,\"return\":true,\"imei-print\":true,\"search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"update\":true,\"destroy\":true},\"quotation\":{\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"rack\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"receipt\":{\"digital\":true},\"report\":{\"stock\":true,\"used-stock\":true,\"daily\":true,\"sale\":true,\"item-sale\":true,\"service\":true,\"product\":true,\"purchase\":true,\"supplier-ledger\":true,\"customer-ledger\":true,\"ownership-ledger\":true,\"account-ledger\":true,\"profit-loss\":true,\"supplier-due\":true,\"customer-due\":true,\"customer\":true,\"low\":true,\"user\":true,\"inventory\":true,\"vat\":true,\"discount\":true,\"top-selling\":true,\"summary\":true},\"retail\":{\"promotions\":true,\"coupons\":true,\"shifts\":true,\"requisitions\":true},\"return\":{\"sale\":true,\"create\":true,\"insert\":true,\"delete\":true,\"purchase\":true},\"roi\":{\"tracking\":true},\"roles-permission\":{\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true},\"rtnPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-center\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-invoice\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-receive\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"setting\":{\"index\":true,\"update\":true},\"size\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"sms\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"status\":{\"update\":true,\"download\":true},\"stock-adjust\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"stock-audit\":{\"product-scan\":true,\"product-suggestions\":true,\"load-category-products\":true,\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"sub-category\":{\"by-category\":true,\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"super-admin\":{\"settings\":true},\"supplier\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"supplier-claim\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"transfer\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"receive\":true,\"cancel\":true,\"print\":true},\"unit\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"used\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedProduct\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"user\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"variation\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"warranty\":{\"get-all\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"warranty-claim\":{\"ajax-search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"check\":true,\"update-check\":true},\"warranty-delivery\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true}}',NULL,'2026-09-06 18:15:24'),(2,'Super Admin','superadmin',1,'{\"bank-account\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"brand\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"category\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"customer\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"expense\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"category-index\":true,\"category-store\":true,\"category-update\":true,\"category-destroy\":true},\"invoice\":{\"pay\":true,\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"payment\":{\"pay-customer\":true,\"pay-customer-store\":true,\"pay-supplier\":true,\"pay-supplier-store\":true,\"customer-destroy\":true,\"supplier-destroy\":true},\"product\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"purchase\":{\"pay\":true,\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"report\":{\"stock\":true,\"supplier-ledger\":true,\"customer-ledger\":true},\"roles-permission\":{\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true},\"setting\":{\"index\":true,\"update\":true},\"status\":{\"update\":true,\"download\":true},\"supplier\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"unit\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"user\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true}}',NULL,'2023-11-22 14:25:57'),(3,'Salesman','salesman',1,'{\"activity-log\":{\"index\":true,\"details\":true,\"clear\":true},\"ad-cost\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"ai-auditor\":{\"index\":true,\"audit\":true,\"fix\":true},\"ai-chatbot\":{\"chat\":true,\"clear\":true},\"asset\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"bank-account\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"brand\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"category\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"color\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"courier\":{\"tracking\":true},\"customer\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true,\"upcoming-wishlist\":true,\"previous\":true,\"fraud-check\":true,\"vehicles\":true},\"damage\":{\"index\":true,\"create\":true,\"insert\":true,\"delete\":true},\"dashboard\":{\"dashboard\":true,\"filter\":true,\"product-sales-summary\":true},\"debugbar\":{\"openhandler\":true,\"clockwork\":true,\"assets\":true,\"cache\":true,\"queries\":true},\"default\":{\"livewire\":true},\"discount-group\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"due\":{\"invoice\":true},\"employee\":{\"salary\":true,\"payment\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"expense\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"category-index\":true,\"category-store\":true,\"category-update\":true,\"category-destroy\":true},\"installments\":{\"index\":true,\"today-due\":true,\"today-collection\":true,\"overdue\":true,\"completed\":true,\"show\":true,\"collect\":true},\"inv\":{\"edit\":true},\"invoice\":{\"barcode\":true,\"pay\":true,\"up\":true,\"exchange\":true,\"print\":true,\"return\":true,\"ex\":true,\"online\":true,\"offline-data\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"multiple\":{\"barcode\":true,\"barcode-print\":true},\"note\":{\"download\":true},\"otp\":{\"verify\":true},\"ownership\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"pathao\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"order\":true,\"zones\":true,\"areas\":true},\"payment\":{\"pay-customer\":true,\"pay-customer-store\":true,\"pay-supplier\":true,\"pay-supplier-store\":true,\"customer-destroy\":true,\"supplier-destroy\":true},\"payroll\":{\"department\":true,\"designation\":true,\"leave-type\":true,\"leave-application\":true,\"attendance\":true,\"salary-sheet\":true},\"platform\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"pre-orders\":{\"index\":true,\"show\":true,\"store\":true,\"edit\":true,\"update\":true,\"convert\":true,\"cancel\":true,\"destroy\":true},\"product\":{\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"search\":true,\"update-description\":true},\"purchase\":{\"pay\":true,\"edit\":true,\"updat\":true,\"print\":true,\"return\":true,\"imei-print\":true,\"search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"update\":true,\"destroy\":true},\"quotation\":{\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"report\":{\"stock\":true,\"used-stock\":true,\"daily\":true,\"sale\":true,\"item-sale\":true,\"service\":true,\"product\":true,\"purchase\":true,\"supplier-ledger\":true,\"customer-ledger\":true,\"ownership-ledger\":true,\"account-ledger\":true,\"profit-loss\":true,\"supplier-due\":true,\"customer-due\":true,\"customer\":true,\"low\":true,\"user\":true,\"inventory\":true},\"return\":{\"sale\":true,\"create\":true,\"insert\":true,\"delete\":true,\"purchase\":true},\"roi\":{\"tracking\":true},\"roles-permission\":{\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true},\"rtnPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-center\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-invoice\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-receive\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"setting\":{\"index\":true,\"update\":true},\"size\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"sms\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"status\":{\"update\":true,\"download\":true},\"stock-adjust\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"stock-audit\":{\"product-scan\":true,\"load-category-products\":true,\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"sub-category\":{\"by-category\":true,\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"super-admin\":{\"settings\":true},\"supplier\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"supplier-claim\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"transfer\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"receive\":true,\"cancel\":true,\"print\":true},\"unit\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"used\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedProduct\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"user\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"variation\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"warranty-claim\":{\"ajax-search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"check\":true,\"update-check\":true},\"warranty-delivery\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true}}',NULL,'2026-08-19 12:06:05'),(4,'Store Manager','store-manager',1,'{\"activity-log\":{\"index\":true,\"details\":true,\"clear\":true},\"ad-cost\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"ai-auditor\":{\"index\":true,\"audit\":true,\"fix\":true},\"ai-chatbot\":{\"chat\":true,\"clear\":true},\"asset\":{\"index\":true,\"create\":true,\"store\":true,\"destroy\":true},\"bank-account\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"barcode\":{\"print\":true},\"brand\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"category\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"color\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"courier\":{\"tracking\":true},\"customer\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true,\"fraud-check\":true,\"previous\":true,\"vehicles\":true},\"damage\":{\"index\":true,\"create\":true,\"insert\":true,\"delete\":true},\"dashboard\":{\"dashboard\":true,\"filter\":true},\"debugbar\":{\"openhandler\":true,\"clockwork\":true,\"assets\":true,\"cache\":true,\"queries\":true},\"default\":{\"livewire\":true},\"due\":{\"invoice\":true},\"employee\":{\"salary\":true,\"payment\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"expense\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"category-index\":true,\"category-store\":true,\"category-update\":true,\"category-destroy\":true},\"installments\":{\"index\":true,\"today-due\":true,\"today-collection\":true,\"overdue\":true,\"completed\":true,\"show\":true,\"collect\":true},\"inv\":{\"edit\":true},\"invoice\":{\"pay\":true,\"up\":true,\"exchange\":true,\"print\":true,\"return\":true,\"ex\":true,\"online\":true,\"offline-data\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"multiple\":{\"barcode\":true},\"note\":{\"download\":true},\"otp\":{\"verify\":true},\"ownership\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"pathao\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"order\":true,\"zones\":true,\"areas\":true},\"payment\":{\"pay-customer\":true,\"pay-customer-store\":true,\"pay-supplier\":true,\"pay-supplier-store\":true,\"customer-destroy\":true,\"supplier-destroy\":true},\"payroll\":{\"department\":true,\"designation\":true,\"leave-type\":true,\"leave-application\":true,\"attendance\":true,\"salary-sheet\":true},\"platform\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"pre-orders\":{\"index\":true,\"show\":true,\"store\":true,\"edit\":true,\"update\":true,\"convert\":true,\"cancel\":true,\"destroy\":true},\"product\":{\"index\":true,\"create\":true,\"store\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"search\":true,\"update-description\":true},\"purchase\":{\"pay\":true,\"edit\":true,\"updat\":true,\"print\":true,\"return\":true,\"imei-print\":true,\"search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"update\":true,\"destroy\":true},\"quotation\":{\"print\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"report\":{\"stock\":true,\"used-stock\":true,\"daily\":true,\"sale\":true,\"item-sale\":true,\"service\":true,\"product\":true,\"purchase\":true,\"supplier-ledger\":true,\"customer-ledger\":true,\"ownership-ledger\":true,\"account-ledger\":true,\"profit-loss\":true,\"supplier-due\":true,\"customer-due\":true,\"customer\":true,\"low\":true,\"user\":true,\"inventory\":true},\"return\":{\"sale\":true,\"create\":true,\"insert\":true,\"delete\":true,\"purchase\":true},\"roi\":{\"tracking\":true},\"roles-permission\":{\"index\":false,\"create\":false,\"store\":false,\"edit\":false,\"update\":false},\"rtnPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-center\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-invoice\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"service-receive\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"setting\":{\"index\":true,\"update\":true},\"size\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"ajaxStore\":true},\"sms\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"status\":{\"update\":true,\"download\":true},\"stock-adjust\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"super-admin\":{\"settings\":true},\"supplier\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"supplier-claim\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"transfer\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"receive\":true,\"cancel\":true,\"print\":true},\"unit\":{\"index\":true,\"store\":true,\"update\":true,\"destroy\":true},\"used\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedProduct\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"usedPurchase\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"user\":{\"index\":false,\"create\":false,\"store\":false,\"show\":false,\"edit\":false,\"update\":false,\"destroy\":false},\"variation\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true},\"warranty-claim\":{\"ajax-search\":true,\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true,\"check\":true,\"update-check\":true},\"warranty-delivery\":{\"index\":true,\"create\":true,\"store\":true,\"show\":true,\"edit\":true,\"update\":true,\"destroy\":true}}','2026-08-03 06:39:50','2026-08-03 06:42:26');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `salary_sheets`
--

DROP TABLE IF EXISTS `salary_sheets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `salary_sheets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_id` bigint unsigned NOT NULL,
  `branch_id` bigint unsigned NOT NULL,
  `month` int NOT NULL,
  `year` int NOT NULL,
  `absent_days` int NOT NULL DEFAULT '0',
  `late_days` int NOT NULL DEFAULT '0',
  `present_days` int NOT NULL DEFAULT '0',
  `leave_days` int NOT NULL DEFAULT '0',
  `overtime_hours` decimal(10,2) NOT NULL DEFAULT '0.00',
  `overtime_rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `overtime_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `present_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gross_salary` decimal(10,2) NOT NULL DEFAULT '0.00',
  `bonus` decimal(10,2) NOT NULL DEFAULT '0.00',
  `deduction` decimal(10,2) NOT NULL DEFAULT '0.00',
  `net_pay` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '0',
  `payment_date` date DEFAULT NULL,
  `bank_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `salary_sheets`
--

LOCK TABLES `salary_sheets` WRITE;
/*!40000 ALTER TABLE `salary_sheets` DISABLE KEYS */;
/*!40000 ALTER TABLE `salary_sheets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_serial_numbers`
--

DROP TABLE IF EXISTS `sale_serial_numbers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sale_serial_numbers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `serial` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_serial_numbers`
--

LOCK TABLES `sale_serial_numbers` WRITE;
/*!40000 ALTER TABLE `sale_serial_numbers` DISABLE KEYS */;
/*!40000 ALTER TABLE `sale_serial_numbers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `serial_numbers`
--

DROP TABLE IF EXISTS `serial_numbers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serial_numbers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `serial` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_value` int DEFAULT NULL,
  `warranty_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `serial_numbers`
--

LOCK TABLES `serial_numbers` WRITE;
/*!40000 ALTER TABLE `serial_numbers` DISABLE KEYS */;
INSERT INTO `serial_numbers` VALUES (4,11,9,2,'603030003675',NULL,'Day',0,'2026-08-02 06:22:48','2026-08-27 05:41:56'),(5,11,9,2,'603030004775',NULL,'Day',0,'2026-08-02 06:22:48','2026-08-20 04:18:58'),(6,11,9,2,'603030003575',NULL,'Day',0,'2026-08-02 06:22:48','2026-08-19 12:50:43'),(7,12,10,2,'6030300010R7',NULL,'Day',0,'2026-08-02 06:26:22','2026-08-08 06:27:34'),(8,13,11,2,'19287000501471',NULL,'Day',1,'2026-08-02 06:32:46','2026-08-02 06:32:46'),(9,14,12,2,'5092300007D4',NULL,'Day',0,'2026-08-02 06:36:17','2026-08-16 06:27:57'),(10,14,12,2,'5092300013D4',NULL,'Day',1,'2026-08-02 06:36:17','2026-08-02 06:36:17'),(11,15,13,2,'A597010000540088',NULL,'Day',1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(12,15,13,2,'A597010000540085',NULL,'Day',1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(13,15,13,2,'A597010000540048',NULL,'Day',1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(14,17,15,2,'80TBKUS2CA50293',NULL,'Day',0,'2026-08-02 06:50:59','2026-08-30 07:32:12'),(15,18,16,2,'3.02.05.0032456513600905',NULL,'Day',0,'2026-08-02 06:55:18','2026-08-20 11:12:30'),(16,18,16,2,'3.02.05.0032456513600904',NULL,'Day',0,'2026-08-02 06:55:18','2026-08-08 06:27:34'),(17,19,17,2,'328010000480010',NULL,'Day',0,'2026-08-02 06:58:17','2026-08-16 06:27:57'),(18,20,18,2,'5121600008A1',NULL,'Day',1,'2026-08-02 07:02:12','2026-08-13 06:32:57'),(19,21,19,2,'2607033068',NULL,'Day',1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(20,21,19,2,'2607033072',NULL,'Day',1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(21,24,22,2,'A4000100630170',NULL,'Day',1,'2026-08-02 07:52:09','2026-08-06 06:54:13'),(22,24,22,2,'A4000100630025',NULL,'Day',1,'2026-08-02 07:52:09','2026-08-06 06:54:13'),(24,30,15,2,'80TBKUS2CA50289',NULL,'Day',0,'2026-08-04 06:47:37','2026-08-20 04:18:58'),(25,30,15,2,'80TBKUS2CA50290',NULL,'Day',0,'2026-08-04 06:47:37','2026-08-08 06:27:34'),(26,41,38,2,'3.02.05.0036656532300308',NULL,'Day',0,'2026-08-06 10:29:16','2026-08-19 12:50:43'),(27,41,38,2,'3.02.05.0036656532300282',NULL,'Day',0,'2026-08-06 10:29:16','2026-08-17 10:08:26'),(28,41,38,2,'3.02.05.0036656532300424',NULL,'Day',0,'2026-08-06 10:29:16','2026-08-17 09:57:11'),(29,41,38,2,'3.02.05.0036656532300167',NULL,'Day',0,'2026-08-06 10:29:16','2026-08-17 11:25:36'),(30,42,15,2,'80TBKUS2CA50298',NULL,'Day',0,'2026-08-06 12:13:45','2026-08-11 09:16:19'),(31,42,15,2,'80TBKUS2CA50294',NULL,'Day',0,'2026-08-06 12:13:45','2026-08-19 12:50:43'),(32,45,38,2,'3.02.05.0036656532300479',NULL,'Day',0,'2026-08-08 05:53:53','2026-08-20 04:18:58'),(83,48,10,2,'6051900069R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(84,48,10,2,'6051900077R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(85,48,10,2,'6051900081R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(86,48,10,2,'6051900090R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(87,48,10,2,'6051900074R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(88,48,10,2,'6051900078R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(89,48,10,2,'6051900082R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(90,48,10,2,'6051900076R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(91,48,10,2,'6051900079R7',NULL,'Day',0,'2026-08-08 10:26:18','2026-08-17 10:08:26'),(92,48,10,2,'6051900085R7',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(93,48,72,2,'A339010000630037',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(94,48,72,2,'A339010000630038',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(95,48,72,2,'A339010000630039',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(96,48,72,2,'A339010000630041',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(97,48,72,2,'A339010000630042',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(98,48,72,2,'A339010000630043',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(99,48,72,2,'A339010000630044',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(100,48,72,2,'A339010000630045',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(101,48,72,2,'A339010000630046',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(102,48,72,2,'A339010000630047',NULL,'Day',1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(107,59,72,2,'A339010000630048',NULL,'Day',1,'2026-08-17 10:37:23','2026-08-17 10:37:23'),(108,59,10,2,'6030300006R7',NULL,'Day',0,'2026-08-17 10:37:23','2026-08-30 07:32:12'),(109,60,38,2,'3.02.05.0036656532300133',NULL,'Day',0,'2026-08-18 04:36:43','2026-08-22 12:30:30'),(110,60,38,2,'3.02.05.0036656532300248',NULL,'Day',0,'2026-08-18 04:36:43','2026-08-30 07:32:12'),(111,62,91,2,'P502ABBU53110015',NULL,'Day',1,'2026-08-20 07:36:09','2026-08-20 07:36:09'),(112,66,15,2,'80TBKUS2ES50928',NULL,'Day',1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(113,66,15,2,'80TBKUS2ES50921',NULL,'Day',0,'2026-08-23 07:47:39','2026-08-27 10:09:53'),(114,66,49,2,'26030190',NULL,'Day',0,'2026-08-23 07:47:39','2026-08-27 09:31:49'),(115,66,49,2,'26030174',NULL,'Day',0,'2026-08-23 07:47:39','2026-08-24 04:36:07'),(116,66,89,2,'26030190',NULL,'Day',1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(117,66,89,2,'26030174',NULL,'Day',1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(118,67,38,2,'3.02.05.0035955622800398',NULL,'Day',0,'2026-08-23 09:06:24','2026-08-24 04:36:07'),(119,67,38,2,'3.02.05.0035955622800397',NULL,'Day',1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(120,67,38,2,'3.02.05.0035955622800399',NULL,'Day',1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(123,70,93,2,'S/N31025100048',NULL,NULL,0,'2026-08-25 06:52:22','2026-08-25 07:43:21'),(124,70,94,2,'3.01.05.0062822101100566',NULL,NULL,0,'2026-08-25 06:52:22','2026-08-25 07:43:21'),(125,71,96,2,'T361UBWUS2ER30109',NULL,NULL,0,'2026-08-25 07:10:59','2026-08-25 07:43:21'),(126,71,96,2,'T361UBWUS2ER30111',NULL,NULL,0,'2026-08-25 07:10:59','2026-08-27 09:31:49'),(127,71,95,2,'T361UBWUS2ER30109',NULL,NULL,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(128,71,95,2,'T361UBWUS2ER30111',NULL,NULL,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(129,75,49,2,'26030197',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(130,75,49,2,'26030184',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(131,75,49,2,'25030116',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(132,75,49,2,'25030147',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(133,75,49,2,'26030194',NULL,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26');
/*!40000 ALTER TABLE `serial_numbers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_centers`
--

DROP TABLE IF EXISTS `service_centers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_centers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_centers`
--

LOCK TABLES `service_centers` WRITE;
/*!40000 ALTER TABLE `service_centers` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_centers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_invoice_items`
--

DROP TABLE IF EXISTS `service_invoice_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_invoice_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_invoice_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `cost_price` double(20,2) NOT NULL DEFAULT '0.00',
  `quantity` double(10,2) NOT NULL DEFAULT '0.00',
  `price` double(20,2) NOT NULL DEFAULT '0.00',
  `subtotal` double(20,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_invoice_items_service_invoice_id_foreign` (`service_invoice_id`),
  KEY `service_invoice_items_product_id_foreign` (`product_id`),
  CONSTRAINT `service_invoice_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_invoice_items_service_invoice_id_foreign` FOREIGN KEY (`service_invoice_id`) REFERENCES `service_invoices` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_invoice_items`
--

LOCK TABLES `service_invoice_items` WRITE;
/*!40000 ALTER TABLE `service_invoice_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_invoice_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_invoices`
--

DROP TABLE IF EXISTS `service_invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `service_receive_id` bigint unsigned DEFAULT NULL,
  `invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_amount` double(20,2) NOT NULL DEFAULT '0.00',
  `discount` double(20,2) NOT NULL DEFAULT '0.00',
  `vat` double(20,2) NOT NULL DEFAULT '0.00',
  `net_amount` double(20,2) NOT NULL DEFAULT '0.00',
  `paid_amount` double(20,2) NOT NULL DEFAULT '0.00',
  `due_amount` double(20,2) NOT NULL DEFAULT '0.00',
  `date` date DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_invoices_invoice_no_unique` (`invoice_no`),
  KEY `service_invoices_branch_id_foreign` (`branch_id`),
  KEY `service_invoices_customer_id_foreign` (`customer_id`),
  KEY `service_invoices_service_receive_id_foreign` (`service_receive_id`),
  KEY `service_invoices_created_by_foreign` (`created_by`),
  CONSTRAINT `service_invoices_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `service_invoices_service_receive_id_foreign` FOREIGN KEY (`service_receive_id`) REFERENCES `service_receives` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_invoices`
--

LOCK TABLES `service_invoices` WRITE;
/*!40000 ALTER TABLE `service_invoices` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_receives`
--

DROP TABLE IF EXISTS `service_receives`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_receives` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `service_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cphone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caddress` text COLLATE utf8mb4_unicode_ci,
  `pname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pmodel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdescription` text COLLATE utf8mb4_unicode_ci,
  `received_date` date DEFAULT NULL,
  `deli_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_receives_service_no_unique` (`service_no`),
  KEY `service_receives_branch_id_foreign` (`branch_id`),
  KEY `service_receives_customer_id_foreign` (`customer_id`),
  KEY `service_receives_created_by_foreign` (`created_by`),
  CONSTRAINT `service_receives_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_receives_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `service_receives_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_receives`
--

LOCK TABLES `service_receives` WRITE;
/*!40000 ALTER TABLE `service_receives` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_receives` ENABLE KEYS */;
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_audit_items`
--

DROP TABLE IF EXISTS `stock_audit_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_audit_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `stock_audit_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `system_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `scanned_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `physical_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `diff_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_audit_items_stock_audit_id_foreign` (`stock_audit_id`),
  KEY `stock_audit_items_product_id_foreign` (`product_id`),
  CONSTRAINT `stock_audit_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_audit_items_stock_audit_id_foreign` FOREIGN KEY (`stock_audit_id`) REFERENCES `stock_audits` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_audit_items`
--

LOCK TABLES `stock_audit_items` WRITE;
/*!40000 ALTER TABLE `stock_audit_items` DISABLE KEYS */;
INSERT INTO `stock_audit_items` VALUES (1,1,25,NULL,0.00,1.00,1.00,1.00,'2026-08-04 08:29:14','2026-08-04 08:29:14');
/*!40000 ALTER TABLE `stock_audit_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_audits`
--

DROP TABLE IF EXISTS `stock_audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock_audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `audit_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `audited_by` bigint unsigned DEFAULT NULL,
  `total_items` int NOT NULL DEFAULT '0',
  `matched_items` int NOT NULL DEFAULT '0',
  `discrepancy_items` int NOT NULL DEFAULT '0',
  `total_deficit_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_surplus_qty` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_audits_audit_no_unique` (`audit_no`),
  KEY `stock_audits_branch_id_foreign` (`branch_id`),
  KEY `stock_audits_audited_by_foreign` (`audited_by`),
  CONSTRAINT `stock_audits_audited_by_foreign` FOREIGN KEY (`audited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `stock_audits_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_audits`
--

LOCK TABLES `stock_audits` WRITE;
/*!40000 ALTER TABLE `stock_audits` DISABLE KEYS */;
INSERT INTO `stock_audits` VALUES (1,'SA-00001','2026-08-04',2,2,1,0,1,0.00,1.00,NULL,'completed','2026-08-04 08:29:14','2026-08-04 08:29:14');
/*!40000 ALTER TABLE `stock_audits` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_categories`
--

DROP TABLE IF EXISTS `sub_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sub_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sub_categories_category_id_foreign` (`category_id`),
  CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_categories`
--

LOCK TABLES `sub_categories` WRITE;
/*!40000 ALTER TABLE `sub_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `sub_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_claim_items`
--

DROP TABLE IF EXISTS `supplier_claim_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplier_claim_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `supplier_claim_id` bigint unsigned NOT NULL,
  `warranty_claim_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `serial_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_claim_items`
--

LOCK TABLES `supplier_claim_items` WRITE;
/*!40000 ALTER TABLE `supplier_claim_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `supplier_claim_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `supplier_claims`
--

DROP TABLE IF EXISTS `supplier_claims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `supplier_claims` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `supplier_id` bigint unsigned NOT NULL,
  `claim_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `supplier_claims_claim_no_unique` (`claim_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `supplier_claims`
--

LOCK TABLES `supplier_claims` WRITE;
/*!40000 ALTER TABLE `supplier_claims` DISABLE KEYS */;
/*!40000 ALTER TABLE `supplier_claims` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `advance_amount` decimal(10,2) DEFAULT '0.00',
  `due_amount` decimal(10,2) DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,NULL,1,'Walk-in Supplier','default@gmail.com','000000000000','mirpur 10,Dhaka.',0.00,0.00,'1','2023-11-22 14:29:26','2023-12-01 10:57:40'),(2,NULL,2,'Walk-in Supplier','default@gmail.com','0000000000001','mirpur 10,Dhaka.',0.00,0.00,'1','2023-11-22 14:29:26','2023-12-01 10:57:40'),(3,'2026-07-30',2,'Office',NULL,'123456789',NULL,0.00,0.00,'1','2026-07-30 11:00:01','2026-07-30 11:00:01'),(4,'2026-08-02',2,'Computer city',NULL,'1234345677',NULL,0.00,0.00,'1','2026-08-02 06:22:18','2026-08-02 06:22:18'),(5,'2026-08-02',2,'Digitech',NULL,'45367677888',NULL,0.00,0.00,'1','2026-08-02 06:48:54','2026-08-02 06:48:54'),(6,'2026-08-02',2,'Binary Logic',NULL,'12233455676',NULL,0.00,0.00,'1','2026-08-02 07:51:06','2026-08-02 07:51:06'),(7,'2026-08-02',2,'Canvas',NULL,'01720242551',NULL,0.00,0.00,'1','2026-08-02 07:55:40','2026-08-02 07:55:40'),(8,'2026-08-04',2,'SKY Technology',NULL,'1223334455',NULL,0.00,0.00,'1','2026-08-04 04:34:24','2026-08-04 04:34:24'),(9,'2026-08-06',2,'Dream Tech',NULL,'09613661010',NULL,0.00,0.00,'1','2026-08-06 10:27:15','2026-08-06 10:27:15'),(10,'2026-08-08',2,'AI Computer',NULL,'1246788999',NULL,0.00,0.00,'1','2026-08-08 07:06:03','2026-08-08 07:06:03'),(11,'2026-08-08',2,'KFN Enterprice',NULL,'01790485768',NULL,0.00,0.00,'1','2026-08-08 09:01:10','2026-08-08 09:01:10'),(12,'2026-08-10',2,'Computer Vista',NULL,'01716540151','44, Elephant Road, Siddique Plaza, Dhanmondi',0.00,0.00,'1','2026-08-10 05:49:38','2026-08-10 05:49:38'),(13,'2026-08-10',2,'Capricorn Computer',NULL,'01711306143','B. S Bhaban, Eliphant Road, Dhaka',0.00,0.00,'1','2026-08-10 05:54:59','2026-08-10 05:54:59'),(14,'2026-08-11',2,'New Future IT',NULL,'01774957219',NULL,0.00,0.00,'1','2026-08-11 09:05:54','2026-08-11 09:05:54'),(15,'2026-08-25',2,'Annex',NULL,'01919148849',NULL,0.00,0.00,'1','2026-08-25 06:14:19','2026-08-25 06:14:19'),(16,'2026-08-25',2,'POS Tech',NULL,'01700769634',NULL,0.00,0.00,'1','2026-08-25 07:07:04','2026-08-25 07:07:04'),(17,'2026-08-27',2,'Three Star Tarding CO',NULL,'01720190178',NULL,0.00,0.00,'1','2026-08-27 06:30:25','2026-08-27 06:30:25'),(18,'2026-09-07',1,'Walk-in Supplier',NULL,'0000000000',NULL,0.00,0.00,'1','2026-09-06 18:29:15','2026-09-06 18:29:15');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaction_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `branch_id` bigint unsigned DEFAULT NULL,
  `bank_id` bigint unsigned DEFAULT NULL,
  `employee_id` bigint unsigned DEFAULT NULL,
  `owner_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `transfer_id` bigint unsigned DEFAULT NULL,
  `purchase_id` bigint unsigned DEFAULT NULL,
  `used_purchase_id` bigint unsigned DEFAULT NULL,
  `used_invoice_id` bigint unsigned DEFAULT NULL,
  `return_id` bigint unsigned DEFAULT NULL,
  `return_pur_id` bigint unsigned DEFAULT NULL,
  `actual_pay_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `supplier_id` bigint unsigned DEFAULT NULL,
  `debit` decimal(10,2) DEFAULT NULL,
  `credit` decimal(10,2) DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `transactions_bank_id_foreign` (`bank_id`),
  KEY `transactions_actual_pay_id_foreign` (`actual_pay_id`),
  KEY `transactions_created_by_foreign` (`created_by`),
  CONSTRAINT `transactions_actual_pay_id_foreign` FOREIGN KEY (`actual_pay_id`) REFERENCES `actual_payments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `bank_accounts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=474 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (4,'Opening Due Amount','2026-08-01',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,0.00,NULL,1,'2026-08-01 12:39:33','2026-08-01 12:39:33'),(10,'Opening Due Amount','2026-08-01',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,0.00,NULL,1,'2026-08-01 12:52:40','2026-08-01 12:52:40'),(14,'Opening Due Amount','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,0.00,NULL,1,'2026-08-02 05:41:14','2026-08-02 05:41:14'),(23,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,800.00,1,'2026-08-02 05:50:17','2026-08-02 05:50:17'),(24,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,NULL,2,800.00,NULL,1,'2026-08-02 05:50:17','2026-08-02 05:50:17'),(37,'Purchase','2026-08-02',NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,4500.00,1,'2026-08-02 06:22:48','2026-08-02 06:22:48'),(38,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,11,NULL,NULL,NULL,NULL,NULL,NULL,4,4500.00,NULL,1,'2026-08-02 06:22:48','2026-08-02 06:22:48'),(39,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,12,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,2500.00,1,'2026-08-02 06:26:22','2026-08-02 06:26:22'),(40,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,12,NULL,NULL,NULL,NULL,NULL,NULL,4,2500.00,NULL,1,'2026-08-02 06:26:22','2026-08-02 06:26:22'),(41,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,13,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,1000.00,1,'2026-08-02 06:32:46','2026-08-02 06:32:46'),(42,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,13,NULL,NULL,NULL,NULL,NULL,NULL,3,1000.00,NULL,1,'2026-08-02 06:32:46','2026-08-02 06:32:46'),(43,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,3000.00,1,'2026-08-02 06:36:17','2026-08-02 06:36:17'),(44,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,4,3000.00,NULL,1,'2026-08-02 06:36:17','2026-08-02 06:36:17'),(45,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,15,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,9000.00,1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(46,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,15,NULL,NULL,NULL,NULL,NULL,NULL,4,9000.00,NULL,1,'2026-08-02 06:43:51','2026-08-02 06:43:51'),(47,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,16,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,1800.00,1,'2026-08-02 06:46:16','2026-08-02 06:46:16'),(48,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,16,NULL,NULL,NULL,NULL,NULL,NULL,3,1800.00,NULL,1,'2026-08-02 06:46:16','2026-08-02 06:46:16'),(49,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,17,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,4200.00,1,'2026-08-02 06:50:59','2026-08-02 06:50:59'),(50,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,17,NULL,NULL,NULL,NULL,NULL,NULL,5,4200.00,NULL,1,'2026-08-02 06:50:59','2026-08-02 06:50:59'),(51,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,13400.00,1,'2026-08-02 06:55:18','2026-08-02 06:55:18'),(52,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,5,13400.00,NULL,1,'2026-08-02 06:55:18','2026-08-02 06:55:18'),(53,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,19,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,6500.00,1,'2026-08-02 06:58:17','2026-08-02 06:58:17'),(54,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,19,NULL,NULL,NULL,NULL,NULL,NULL,5,6500.00,NULL,1,'2026-08-02 06:58:17','2026-08-02 06:58:17'),(55,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,20,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,4800.00,1,'2026-08-02 07:02:12','2026-08-02 07:02:12'),(56,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,20,NULL,NULL,NULL,NULL,NULL,NULL,5,4800.00,NULL,1,'2026-08-02 07:02:12','2026-08-02 07:02:12'),(57,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,21,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,5000.00,1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(58,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,21,NULL,NULL,NULL,NULL,NULL,NULL,5,5000.00,NULL,1,'2026-08-02 07:04:41','2026-08-02 07:04:41'),(59,'Opening Due Amount','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,0.00,NULL,1,'2026-08-02 07:08:11','2026-08-02 07:08:11'),(60,'Invoice','2026-08-02',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,5500.00,NULL,1,'2026-08-02 07:08:38','2026-08-12 04:29:54'),(61,'Received from Customer','2026-08-02',2,1,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,5500.00,1,'2026-08-02 07:08:38','2026-08-12 04:29:54'),(62,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,22,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,18000.00,1,'2026-08-02 07:12:52','2026-08-02 07:12:52'),(63,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,22,NULL,NULL,NULL,NULL,NULL,NULL,3,18000.00,NULL,1,'2026-08-02 07:12:52','2026-08-02 07:12:52'),(64,'Invoice','2026-08-02',2,NULL,NULL,NULL,5,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,9700.00,NULL,1,'2026-08-02 07:16:23','2026-08-02 07:16:23'),(65,'Received from Customer','2026-08-02',2,1,NULL,NULL,5,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,9700.00,1,'2026-08-02 07:16:23','2026-08-02 07:16:23'),(66,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,23,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,8000.00,1,'2026-08-02 07:23:54','2026-08-02 07:23:54'),(67,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,23,NULL,NULL,NULL,NULL,NULL,NULL,2,8000.00,NULL,1,'2026-08-02 07:23:54','2026-08-02 07:23:54'),(68,'Invoice','2026-08-02',2,NULL,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,10000.00,NULL,1,'2026-08-02 07:24:35','2026-08-08 06:20:44'),(69,'Received from Customer','2026-08-02',2,1,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,10000.00,1,'2026-08-02 07:24:35','2026-08-08 06:20:44'),(70,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,6,NULL,22000.00,1,'2026-08-02 07:52:09','2026-08-02 07:52:09'),(71,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,6,22000.00,NULL,1,'2026-08-02 07:52:09','2026-08-02 07:52:09'),(77,'Purchase','2026-08-02',2,NULL,NULL,NULL,NULL,NULL,26,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,40000.00,1,'2026-08-02 07:58:37','2026-08-02 07:58:37'),(78,'Paid to Supplier','2026-08-02',2,1,NULL,NULL,NULL,NULL,26,NULL,NULL,NULL,NULL,NULL,NULL,7,40000.00,NULL,1,'2026-08-02 07:58:37','2026-08-02 07:58:37'),(85,'Opening Due Amount','2026-08-03',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,10,NULL,0.00,NULL,1,'2026-08-03 05:10:28','2026-08-03 05:10:28'),(88,'Opening Due Amount','2026-08-03',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,0.00,NULL,1,'2026-08-03 08:04:31','2026-08-03 08:04:31'),(93,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,8400.00,1,'2026-08-04 06:47:37','2026-08-04 06:47:37'),(94,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,30,NULL,NULL,NULL,NULL,NULL,NULL,5,8400.00,NULL,1,'2026-08-04 06:47:37','2026-08-04 06:47:37'),(95,'Opening Due Amount','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,12,NULL,0.00,NULL,1,'2026-08-04 06:48:40','2026-08-04 06:48:40'),(100,'Opening Due Amount','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,0.00,NULL,1,'2026-08-04 06:55:49','2026-08-04 06:55:49'),(101,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,31,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,1200.00,1,'2026-08-04 06:58:02','2026-08-04 06:58:02'),(102,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,31,NULL,NULL,NULL,NULL,NULL,NULL,8,1200.00,NULL,1,'2026-08-04 06:58:02','2026-08-04 06:58:02'),(103,'Invoice','2026-08-04',2,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,1800.00,NULL,1,'2026-08-04 06:59:07','2026-08-20 08:13:09'),(104,'Received from Customer','2026-08-04',2,1,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,NULL,1800.00,1,'2026-08-04 06:59:07','2026-08-20 08:13:09'),(117,'Purchase','2026-08-04',NULL,NULL,NULL,NULL,NULL,NULL,35,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,116500.00,1,'2026-08-04 08:13:25','2026-08-04 08:13:25'),(118,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,35,NULL,NULL,NULL,NULL,NULL,NULL,7,116500.00,NULL,1,'2026-08-04 08:13:25','2026-08-04 08:13:25'),(137,'Opening Due Amount','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,14,NULL,0.00,NULL,1,'2026-08-04 09:07:31','2026-08-04 09:07:31'),(140,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,36,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,20150.00,1,'2026-08-04 09:19:44','2026-08-04 09:19:44'),(141,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,36,NULL,NULL,NULL,NULL,NULL,NULL,3,20150.00,NULL,1,'2026-08-04 09:19:44','2026-08-04 09:19:44'),(142,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,37,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,10400.00,1,'2026-08-04 09:30:18','2026-08-04 09:30:18'),(143,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,37,NULL,NULL,NULL,NULL,NULL,NULL,3,10400.00,NULL,1,'2026-08-04 09:30:18','2026-08-04 09:30:18'),(144,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,38,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,10400.00,1,'2026-08-04 09:35:47','2026-08-04 09:35:47'),(145,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,38,NULL,NULL,NULL,NULL,NULL,NULL,3,10400.00,NULL,1,'2026-08-04 09:35:47','2026-08-04 09:35:47'),(146,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,39,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,24700.00,1,'2026-08-04 09:52:46','2026-08-04 09:52:46'),(147,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,39,NULL,NULL,NULL,NULL,NULL,NULL,2,24700.00,NULL,1,'2026-08-04 09:52:46','2026-08-04 09:52:46'),(148,'Purchase','2026-08-04',2,NULL,NULL,NULL,NULL,NULL,40,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,15840.00,1,'2026-08-04 09:57:54','2026-08-04 09:57:54'),(149,'Paid to Supplier','2026-08-04',2,1,NULL,NULL,NULL,NULL,40,NULL,NULL,NULL,NULL,NULL,NULL,2,15840.00,NULL,1,'2026-08-04 09:57:54','2026-08-04 09:57:54'),(153,'Invoice','2026-08-04',2,NULL,NULL,NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,108780.00,NULL,2,'2026-08-06 06:53:47','2026-08-06 06:53:47'),(154,'Invoice','2026-08-05',2,NULL,NULL,NULL,19,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,23000.00,NULL,2,'2026-08-06 06:55:03','2026-08-06 06:55:03'),(155,'Purchase','2026-08-06',2,NULL,NULL,NULL,NULL,NULL,41,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,23200.00,1,'2026-08-06 10:29:16','2026-08-06 10:29:16'),(156,'Paid to Supplier','2026-08-06',2,1,NULL,NULL,NULL,NULL,41,NULL,NULL,NULL,NULL,NULL,NULL,9,23200.00,NULL,1,'2026-08-06 10:29:16','2026-08-06 10:29:16'),(157,'Purchase','2026-08-06',2,NULL,NULL,NULL,NULL,NULL,42,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,8400.00,1,'2026-08-06 12:13:45','2026-08-06 12:13:45'),(158,'Paid to Supplier','2026-08-06',2,1,NULL,NULL,NULL,NULL,42,NULL,NULL,NULL,NULL,NULL,NULL,5,8400.00,NULL,1,'2026-08-06 12:13:45','2026-08-06 12:13:45'),(159,'Opening Due Amount','2026-08-06',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,0.00,NULL,1,'2026-08-06 12:15:41','2026-08-06 12:15:41'),(164,'Purchase','2026-08-06',2,NULL,NULL,NULL,NULL,NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,18630.00,1,'2026-08-06 12:39:51','2026-08-06 12:39:51'),(165,'Paid to Supplier','2026-08-06',2,1,NULL,NULL,NULL,NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,2,18630.00,NULL,1,'2026-08-06 12:39:51','2026-08-06 12:39:51'),(166,'Invoice','2026-08-06',2,NULL,NULL,NULL,21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,14,NULL,18500.00,NULL,1,'2026-08-06 12:43:55','2026-08-08 06:27:34'),(167,'Received from Customer','2026-08-06',2,1,NULL,NULL,21,NULL,NULL,NULL,NULL,NULL,NULL,NULL,14,NULL,NULL,18500.00,1,'2026-08-06 12:43:55','2026-08-08 06:27:34'),(171,'Received from Customer (Invoice Edit)','2026-08-07',2,1,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,NULL,1200.00,1,'2026-08-07 04:40:35','2026-08-20 08:13:09'),(172,'Invoice Product Added (Sale Edit)','2026-08-07',2,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,1200.00,NULL,1,'2026-08-07 04:40:35','2026-08-20 08:13:09'),(173,'Invoice Product Removed (Sale Edit)','2026-08-07',2,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,NULL,1200.00,1,'2026-08-07 04:41:34','2026-08-20 08:13:09'),(174,'Invoice','2026-08-08',2,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,3500.00,NULL,1,'2026-08-08 05:40:32','2026-08-29 14:40:14'),(175,'Received from Customer','2026-08-08',2,1,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,3500.00,1,'2026-08-08 05:40:32','2026-08-29 14:40:14'),(176,'Purchase','2026-08-08',2,NULL,NULL,NULL,NULL,NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,5340.00,1,'2026-08-08 05:53:53','2026-08-08 05:53:53'),(177,'Paid to Supplier','2026-08-08',2,1,NULL,NULL,NULL,NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,8,5340.00,NULL,1,'2026-08-08 05:53:53','2026-08-08 05:53:53'),(180,'Invoice Product Removed (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,5500.00,1,'2026-08-08 06:05:34','2026-08-12 04:29:54'),(181,'Invoice','2026-03-08',2,NULL,NULL,NULL,25,NULL,NULL,NULL,NULL,NULL,NULL,NULL,12,NULL,14000.00,NULL,1,'2026-08-08 06:13:17','2026-08-20 04:18:58'),(182,'Received from Customer','2026-03-08',2,1,NULL,NULL,25,NULL,NULL,NULL,NULL,NULL,NULL,NULL,12,NULL,NULL,14000.00,1,'2026-08-08 06:13:17','2026-08-20 04:18:58'),(183,'Invoice Product Added (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,5500.00,NULL,1,'2026-08-08 06:17:17','2026-08-12 04:29:54'),(184,'Invoice Product Removed (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,6,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,1600.00,1,'2026-08-08 06:20:44','2026-08-08 06:20:44'),(186,'Invoice Product Added (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,1.50,NULL,1,'2026-08-08 06:34:33','2026-08-12 04:29:54'),(187,'Invoice Product Removed (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,1.50,1,'2026-08-08 06:35:20','2026-08-12 04:29:54'),(188,'Received from Customer (Invoice Edit)','2026-08-08',2,1,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,0.15,2,'2026-08-08 06:42:58','2026-08-12 04:29:54'),(189,'Invoice Product Added (Sale Edit)','2026-08-08',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,0.15,NULL,2,'2026-08-08 06:42:58','2026-08-12 04:29:54'),(192,'Purchase','2026-08-08',2,NULL,NULL,NULL,NULL,NULL,47,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,26000.00,1,'2026-08-08 09:24:28','2026-08-08 09:24:28'),(193,'Paid to Supplier','2026-08-08',2,1,NULL,NULL,NULL,NULL,47,NULL,NULL,NULL,NULL,NULL,NULL,11,26000.00,NULL,1,'2026-08-08 09:24:28','2026-08-08 09:24:28'),(194,'Invoice','2026-08-08',2,NULL,NULL,NULL,26,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,61200.00,NULL,1,'2026-08-08 09:26:52','2026-08-08 09:26:52'),(195,'Opening Due Amount','2026-08-08',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,16,NULL,0.00,NULL,1,'2026-08-08 09:30:48','2026-08-08 09:30:48'),(196,'Invoice','2026-08-08',2,NULL,NULL,NULL,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,16,NULL,2600.00,NULL,1,'2026-08-08 09:31:57','2026-08-29 14:59:58'),(197,'Received from Customer','2026-08-08',2,1,NULL,NULL,27,NULL,NULL,NULL,NULL,NULL,NULL,NULL,16,NULL,NULL,2600.00,1,'2026-08-08 09:31:57','2026-08-29 14:59:58'),(200,'Opening Due Amount','2026-08-08',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,0.00,NULL,2,'2026-08-08 10:20:38','2026-08-08 10:20:38'),(201,'Invoice','2026-08-08',2,NULL,NULL,NULL,28,NULL,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,12000.00,NULL,2,'2026-08-08 10:21:39','2026-08-08 10:21:39'),(202,'Received from Customer','2026-08-08',2,1,NULL,NULL,28,NULL,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,NULL,1000.00,2,'2026-08-08 10:21:39','2026-08-08 10:21:39'),(207,'Purchase','2026-08-08',NULL,NULL,NULL,NULL,NULL,NULL,48,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,80500.00,1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(208,'Paid to Supplier','2026-08-08',2,1,NULL,NULL,NULL,NULL,48,NULL,NULL,NULL,NULL,NULL,NULL,4,80500.00,NULL,1,'2026-08-08 10:26:18','2026-08-08 10:26:18'),(211,'Opening Due Amount','2026-08-09',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,18,NULL,0.00,NULL,1,'2026-08-09 07:25:22','2026-08-09 07:25:22'),(213,'Received from Customer','2026-08-09',2,1,NULL,NULL,28,NULL,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,NULL,11000.00,1,'2026-08-09 07:30:51','2026-08-09 07:30:51'),(218,'Invoice','2026-08-09',2,NULL,NULL,NULL,30,NULL,NULL,NULL,NULL,NULL,NULL,NULL,18,NULL,1150.00,NULL,1,'2026-08-09 09:53:30','2026-08-09 09:53:30'),(219,'Received from Customer','2026-08-09',2,1,NULL,NULL,30,NULL,NULL,NULL,NULL,NULL,NULL,NULL,18,NULL,NULL,1150.00,1,'2026-08-09 09:53:30','2026-08-09 09:53:30'),(220,'Opening Due Amount','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,19,NULL,0.00,NULL,1,'2026-08-10 04:33:46','2026-08-10 04:33:46'),(221,'Invoice','2026-08-10',2,NULL,NULL,NULL,31,NULL,NULL,NULL,NULL,NULL,NULL,NULL,19,NULL,100.00,NULL,1,'2026-08-10 05:53:29','2026-08-29 14:37:39'),(222,'Received from Customer','2026-08-10',2,1,NULL,NULL,31,NULL,NULL,NULL,NULL,NULL,NULL,NULL,19,NULL,NULL,100.00,1,'2026-08-10 05:53:29','2026-08-29 14:37:39'),(223,'Purchase','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,49,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,4500.00,2,'2026-08-10 05:55:20','2026-08-10 05:55:20'),(224,'Paid to Supplier','2026-08-10',2,1,NULL,NULL,NULL,NULL,49,NULL,NULL,NULL,NULL,NULL,NULL,13,4500.00,NULL,2,'2026-08-10 05:55:20','2026-08-10 05:55:20'),(225,'Purchase','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,50,NULL,NULL,NULL,NULL,NULL,NULL,12,NULL,30000.00,2,'2026-08-10 05:55:42','2026-08-10 05:55:42'),(226,'Paid to Supplier','2026-08-10',2,1,NULL,NULL,NULL,NULL,50,NULL,NULL,NULL,NULL,NULL,NULL,12,30000.00,NULL,2,'2026-08-10 05:55:42','2026-08-10 05:55:42'),(227,'Opening Due Amount','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,20,NULL,0.00,NULL,1,'2026-08-10 09:51:01','2026-08-10 09:51:01'),(229,'Opening Due Amount','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,21,NULL,0.00,NULL,1,'2026-08-10 12:02:45','2026-08-10 12:02:45'),(233,'Purchase','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,52,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,370.00,1,'2026-08-10 12:34:32','2026-08-10 12:34:32'),(234,'Paid to Supplier','2026-08-10',2,1,NULL,NULL,NULL,NULL,52,NULL,NULL,NULL,NULL,NULL,NULL,8,370.00,NULL,1,'2026-08-10 12:34:32','2026-08-10 12:34:32'),(235,'Opening Due Amount','2026-08-10',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,22,NULL,0.00,NULL,1,'2026-08-10 12:36:46','2026-08-10 12:36:46'),(236,'Invoice','2026-08-10',2,NULL,NULL,NULL,34,NULL,NULL,NULL,NULL,NULL,NULL,NULL,22,NULL,1200.00,NULL,1,'2026-08-10 12:37:14','2026-08-10 12:37:14'),(237,'Invoice','2026-08-11',2,NULL,NULL,NULL,35,NULL,NULL,NULL,NULL,NULL,NULL,NULL,20,NULL,1800.00,NULL,1,'2026-08-11 07:42:56','2026-08-11 07:42:56'),(238,'Purchase','2026-08-11',2,NULL,NULL,NULL,NULL,NULL,53,NULL,NULL,NULL,NULL,NULL,NULL,14,NULL,19500.00,1,'2026-08-11 09:12:00','2026-08-11 09:12:00'),(239,'Paid to Supplier','2026-08-11',2,1,NULL,NULL,NULL,NULL,53,NULL,NULL,NULL,NULL,NULL,NULL,14,19500.00,NULL,1,'2026-08-11 09:12:00','2026-08-11 09:12:00'),(240,'Invoice','2026-08-11',2,NULL,NULL,NULL,36,NULL,NULL,NULL,NULL,NULL,NULL,NULL,21,NULL,28000.00,NULL,1,'2026-08-11 09:16:19','2026-08-11 09:16:19'),(241,'Opening Due Amount','2026-08-11',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,23,NULL,0.00,NULL,1,'2026-08-11 11:35:39','2026-08-11 11:35:39'),(243,'Opening Due Amount','2026-08-11',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,25,NULL,0.00,NULL,1,'2026-08-11 11:40:13','2026-08-11 11:40:13'),(244,'Invoice','2026-08-09',2,NULL,NULL,NULL,38,NULL,NULL,NULL,NULL,NULL,NULL,NULL,25,NULL,3600.00,NULL,1,'2026-08-11 11:40:50','2026-08-11 11:43:08'),(245,'Received from Customer','2026-08-09',2,1,NULL,NULL,38,NULL,NULL,NULL,NULL,NULL,NULL,NULL,25,NULL,NULL,3600.00,1,'2026-08-11 11:40:50','2026-08-11 11:43:08'),(246,'Invoice','2026-08-11',2,NULL,NULL,NULL,39,NULL,NULL,NULL,NULL,NULL,NULL,NULL,23,NULL,1500.00,NULL,1,'2026-08-11 11:44:19','2026-08-11 11:44:19'),(247,'Received from Customer','2026-08-11',2,1,NULL,NULL,39,NULL,NULL,NULL,NULL,NULL,NULL,NULL,23,NULL,NULL,1500.00,1,'2026-08-11 11:44:19','2026-08-11 11:44:19'),(248,'Purchase','2026-08-11',2,NULL,NULL,NULL,NULL,NULL,54,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,5000.00,2,'2026-08-11 11:54:46','2026-08-11 11:54:46'),(249,'Paid to Supplier','2026-08-11',2,1,NULL,NULL,NULL,NULL,54,NULL,NULL,NULL,NULL,NULL,NULL,11,5000.00,NULL,2,'2026-08-11 11:54:46','2026-08-11 11:54:46'),(250,'Opening Due Amount','2026-08-11',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,26,NULL,0.00,NULL,2,'2026-08-11 11:56:41','2026-08-11 11:56:41'),(251,'Invoice','2026-08-11',2,NULL,NULL,NULL,40,NULL,NULL,NULL,NULL,NULL,NULL,NULL,26,NULL,1500.00,NULL,2,'2026-08-11 11:58:11','2026-08-11 11:58:11'),(252,'Invoice Product Removed (Sale Edit)','2026-08-12',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,0.15,1,'2026-08-12 04:26:52','2026-08-12 04:29:54'),(253,'Invoice Product Removed (Sale Edit)','2026-08-12',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,NULL,0.15,1,'2026-08-12 04:26:52','2026-08-12 04:29:54'),(254,'Return Money to Customer (Invoice Edit)','2026-08-12',2,1,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,0.15,NULL,1,'2026-08-12 04:29:54','2026-08-12 04:29:54'),(255,'Invoice Product Added (Sale Edit)','2026-08-12',2,NULL,NULL,NULL,4,NULL,NULL,NULL,NULL,NULL,NULL,NULL,8,NULL,0.15,NULL,1,'2026-08-12 04:29:54','2026-08-12 04:29:54'),(256,'Purchase','2026-08-12',2,NULL,NULL,NULL,NULL,NULL,55,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,59500.00,1,'2026-08-12 09:02:20','2026-08-12 09:02:20'),(257,'Paid to Supplier','2026-08-12',2,1,NULL,NULL,NULL,NULL,55,NULL,NULL,NULL,NULL,NULL,NULL,7,59500.00,NULL,1,'2026-08-12 09:02:20','2026-08-12 09:02:20'),(258,'Received from Customer','2026-08-13',2,1,NULL,NULL,36,NULL,NULL,NULL,NULL,NULL,NULL,NULL,21,NULL,NULL,28000.00,1,'2026-08-13 06:08:30','2026-08-13 06:08:30'),(259,'Invoice Return','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,8,NULL,NULL,9700.00,1,'2026-08-13 06:32:57','2026-08-13 06:32:57'),(260,'Return Money to customer','2026-08-13',2,1,NULL,NULL,5,NULL,NULL,NULL,NULL,1,NULL,NULL,8,NULL,9700.00,NULL,1,'2026-08-13 06:32:57','2026-08-13 06:32:57'),(261,'Invoice Return','2026-08-13',2,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,NULL,8,NULL,NULL,5500.00,1,'2026-08-13 06:33:34','2026-08-13 06:33:34'),(262,'Return Money to customer','2026-08-13',2,1,NULL,NULL,4,NULL,NULL,NULL,NULL,2,NULL,NULL,8,NULL,5500.00,NULL,1,'2026-08-13 06:33:34','2026-08-13 06:33:34'),(263,'Opening Due Amount','2026-08-13',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,27,NULL,0.00,NULL,1,'2026-08-13 12:07:02','2026-08-13 12:07:02'),(264,'Invoice','2026-08-13',2,NULL,NULL,NULL,41,NULL,NULL,NULL,NULL,NULL,NULL,NULL,27,NULL,4000.00,NULL,1,'2026-08-13 12:12:19','2026-08-13 12:12:19'),(265,'Received from Customer','2026-08-13',2,1,NULL,NULL,41,NULL,NULL,NULL,NULL,NULL,NULL,NULL,27,NULL,NULL,4000.00,1,'2026-08-13 12:12:19','2026-08-13 12:12:19'),(268,'Purchase','2026-08-16',2,NULL,NULL,NULL,NULL,NULL,57,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,6500.00,1,'2026-08-16 06:19:37','2026-08-16 06:19:37'),(269,'Paid to Supplier','2026-08-16',2,1,NULL,NULL,NULL,NULL,57,NULL,NULL,NULL,NULL,NULL,NULL,3,6500.00,NULL,1,'2026-08-16 06:19:37','2026-08-16 06:19:37'),(270,'Invoice','2026-08-10',2,NULL,NULL,NULL,42,NULL,NULL,NULL,NULL,NULL,NULL,NULL,20,NULL,93000.00,NULL,1,'2026-08-16 06:27:57','2026-08-16 06:27:57'),(271,'Invoice','2026-08-15',2,NULL,NULL,NULL,43,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,2000.00,NULL,1,'2026-08-16 06:34:13','2026-08-16 06:34:13'),(272,'Opening Due Amount','2026-08-16',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,28,NULL,0.00,NULL,1,'2026-08-16 06:35:40','2026-08-16 06:35:40'),(273,'Invoice','2026-08-15',2,NULL,NULL,NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL,28,NULL,5000.00,NULL,1,'2026-08-16 06:36:38','2026-08-16 06:37:08'),(274,'Received from Customer','2026-08-15',2,1,NULL,NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL,28,NULL,NULL,5000.00,1,'2026-08-16 06:36:38','2026-08-16 06:37:08'),(275,'Opening Due Amount','2026-08-16',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,29,NULL,0.00,NULL,1,'2026-08-16 06:37:46','2026-08-16 06:37:46'),(276,'Invoice','2026-08-15',2,NULL,NULL,NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL,29,NULL,500.00,NULL,1,'2026-08-16 06:38:19','2026-08-16 06:38:19'),(277,'Received from Customer','2026-08-15',2,1,NULL,NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL,29,NULL,NULL,500.00,1,'2026-08-16 06:38:19','2026-08-16 06:38:19'),(278,'Opening Due Amount','2026-08-16',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,0.00,NULL,1,'2026-08-16 11:46:45','2026-08-16 11:46:45'),(279,'Invoice','2026-08-16',2,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,1800.00,NULL,1,'2026-08-16 11:47:22','2026-08-29 14:53:30'),(280,'Received from Customer','2026-08-16',2,1,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,1800.00,1,'2026-08-16 11:47:22','2026-08-29 14:53:30'),(285,'Invoice','2026-08-06',2,NULL,NULL,NULL,47,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,7500.00,NULL,1,'2026-08-17 09:57:11','2026-08-17 09:57:11'),(286,'Received from Customer','2026-08-06',2,1,NULL,NULL,47,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,7500.00,1,'2026-08-17 09:57:11','2026-08-17 09:57:11'),(287,'Opening Due Amount','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,31,NULL,0.00,NULL,1,'2026-08-17 09:58:22','2026-08-17 09:58:22'),(288,'Invoice','2026-08-17',2,NULL,NULL,NULL,48,NULL,NULL,NULL,NULL,NULL,NULL,NULL,31,NULL,4600.00,NULL,1,'2026-08-17 09:59:21','2026-08-17 09:59:21'),(289,'Received from Customer','2026-08-17',2,1,NULL,NULL,48,NULL,NULL,NULL,NULL,NULL,NULL,NULL,31,NULL,NULL,4600.00,1,'2026-08-17 09:59:21','2026-08-17 09:59:21'),(290,'Opening Due Amount','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,32,NULL,0.00,NULL,1,'2026-08-17 10:01:51','2026-08-17 10:01:51'),(291,'Invoice','2026-08-17',2,NULL,NULL,NULL,49,NULL,NULL,NULL,NULL,NULL,NULL,NULL,32,NULL,10800.00,NULL,1,'2026-08-17 10:08:26','2026-08-17 10:08:26'),(292,'Received from Customer','2026-08-17',2,1,NULL,NULL,49,NULL,NULL,NULL,NULL,NULL,NULL,NULL,32,NULL,NULL,10800.00,1,'2026-08-17 10:09:27','2026-08-17 10:09:27'),(297,'Purchase','2026-08-08',NULL,NULL,NULL,NULL,NULL,NULL,59,NULL,NULL,NULL,NULL,NULL,NULL,4,NULL,8000.00,1,'2026-08-17 10:37:23','2026-08-17 10:37:23'),(298,'Paid to Supplier','2026-08-08',2,1,NULL,NULL,NULL,NULL,59,NULL,NULL,NULL,NULL,NULL,NULL,4,8000.00,NULL,1,'2026-08-17 10:37:23','2026-08-17 10:37:23'),(299,'Opening Due Amount','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,33,NULL,0.00,NULL,1,'2026-08-17 11:04:28','2026-08-17 11:04:28'),(300,'Opening Due Amount','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,34,NULL,0.00,NULL,1,'2026-08-17 11:15:11','2026-08-17 11:15:11'),(301,'Opening Due Amount','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,35,NULL,0.00,NULL,1,'2026-08-17 11:24:07','2026-08-17 11:24:07'),(302,'Invoice','2026-08-17',2,NULL,NULL,NULL,50,NULL,NULL,NULL,NULL,NULL,NULL,NULL,35,NULL,7700.00,NULL,1,'2026-08-17 11:25:36','2026-08-17 11:25:36'),(303,'Received from Customer','2026-08-17',2,1,NULL,NULL,50,NULL,NULL,NULL,NULL,NULL,NULL,NULL,35,NULL,NULL,7700.00,1,'2026-08-17 11:25:36','2026-08-17 11:25:36'),(304,'Purchase','2026-08-17',2,NULL,NULL,NULL,NULL,NULL,60,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,11600.00,1,'2026-08-18 04:36:43','2026-08-18 04:36:43'),(305,'Paid to Supplier','2026-08-17',2,1,NULL,NULL,NULL,NULL,60,NULL,NULL,NULL,NULL,NULL,NULL,9,11600.00,NULL,1,'2026-08-18 04:36:43','2026-08-18 04:36:43'),(306,'Invoice','2026-08-18',2,NULL,NULL,NULL,51,NULL,NULL,NULL,NULL,NULL,NULL,NULL,34,NULL,14000.00,NULL,1,'2026-08-18 04:44:17','2026-08-30 07:32:12'),(307,'Opening Due Amount','2026-08-18',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,0.00,NULL,1,'2026-08-18 11:45:44','2026-08-18 11:45:44'),(308,'Invoice','2026-08-18',2,NULL,NULL,NULL,52,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,750.00,NULL,1,'2026-08-18 11:47:21','2026-08-18 11:47:21'),(309,'Received from Customer','2026-08-18',2,1,NULL,NULL,52,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,NULL,750.00,1,'2026-08-18 11:47:21','2026-08-18 11:47:21'),(310,'Opening Due Amount','2026-08-18',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,0.00,NULL,1,'2026-08-18 12:50:21','2026-08-18 12:50:21'),(311,'Invoice','2026-08-18',2,NULL,NULL,NULL,53,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,220.00,NULL,1,'2026-08-18 12:50:59','2026-08-29 14:56:01'),(312,'Received from Customer','2026-08-18',2,1,NULL,NULL,53,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,NULL,220.00,1,'2026-08-18 12:50:59','2026-08-29 14:56:01'),(313,'Received from Customer','2026-08-18',2,1,NULL,NULL,51,NULL,NULL,NULL,NULL,NULL,NULL,NULL,34,NULL,NULL,14000.00,1,'2026-08-19 07:57:53','2026-08-30 07:32:12'),(314,'Opening Due Amount','2026-08-19',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,38,NULL,0.00,NULL,1,'2026-08-19 09:21:22','2026-08-19 09:21:22'),(315,'Invoice','2026-08-19',2,NULL,NULL,NULL,54,NULL,NULL,NULL,NULL,NULL,NULL,NULL,38,NULL,1500.00,NULL,1,'2026-08-19 09:21:59','2026-08-19 09:21:59'),(316,'Received from Customer','2026-08-19',2,1,NULL,NULL,54,NULL,NULL,NULL,NULL,NULL,NULL,NULL,38,NULL,NULL,1500.00,1,'2026-08-19 09:21:59','2026-08-19 09:21:59'),(317,'Opening Due Amount','2026-08-19',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,39,NULL,0.00,NULL,1,'2026-08-19 09:23:34','2026-08-19 09:23:34'),(320,'Purchase','2026-08-16',NULL,NULL,NULL,NULL,NULL,NULL,56,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,1300.00,1,'2026-08-19 11:31:01','2026-08-19 11:31:01'),(321,'Paid to Supplier','2026-08-16',2,1,NULL,NULL,NULL,NULL,56,NULL,NULL,NULL,NULL,NULL,NULL,5,32500.00,NULL,1,'2026-08-19 11:31:01','2026-08-19 11:31:01'),(326,'Invoice','2026-08-06',2,NULL,NULL,NULL,57,NULL,NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,29000.00,NULL,1,'2026-08-19 12:50:43','2026-08-19 12:50:43'),(327,'Received from Customer','2026-08-06',2,1,NULL,NULL,57,NULL,NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,NULL,29000.00,1,'2026-08-19 12:50:43','2026-08-19 12:50:43'),(328,'Purchase','2026-08-06',NULL,NULL,NULL,NULL,NULL,NULL,61,NULL,NULL,NULL,NULL,NULL,NULL,10,NULL,1.00,1,'2026-08-19 12:54:34','2026-08-19 12:54:34'),(329,'Paid to Supplier','2026-08-06',2,1,NULL,NULL,NULL,NULL,61,NULL,NULL,NULL,NULL,NULL,NULL,10,1.00,NULL,1,'2026-08-19 12:54:34','2026-08-19 12:54:34'),(330,'Received from Customer','2026-08-20',2,1,NULL,NULL,34,NULL,NULL,NULL,NULL,NULL,NULL,NULL,22,NULL,NULL,1200.00,1,'2026-08-20 03:41:34','2026-08-20 03:41:34'),(331,'Invoice','2026-08-19',2,NULL,NULL,NULL,58,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,1470.00,NULL,1,'2026-08-20 04:45:37','2026-08-20 04:45:37'),(332,'Received from Customer','2026-08-19',2,1,NULL,NULL,58,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,NULL,1470.00,1,'2026-08-20 04:45:37','2026-08-20 04:45:37'),(333,'Purchase','2026-08-20',2,NULL,NULL,NULL,NULL,NULL,62,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,2200.00,1,'2026-08-20 07:36:09','2026-08-20 07:36:09'),(334,'Paid to Supplier','2026-08-20',2,1,NULL,NULL,NULL,NULL,62,NULL,NULL,NULL,NULL,NULL,NULL,3,2200.00,NULL,1,'2026-08-20 07:36:09','2026-08-20 07:36:09'),(337,'Invoice','2026-08-20',2,NULL,NULL,NULL,59,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,600.00,NULL,1,'2026-08-20 08:08:07','2026-08-20 08:08:07'),(338,'Received from Customer','2026-08-20',2,1,NULL,NULL,59,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,600.00,1,'2026-08-20 08:08:07','2026-08-20 08:08:07'),(339,'Invoice','2026-08-20',2,NULL,NULL,NULL,60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,450.00,NULL,1,'2026-08-20 08:09:11','2026-08-20 08:09:11'),(340,'Received from Customer','2026-08-20',2,1,NULL,NULL,60,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,450.00,1,'2026-08-20 08:09:11','2026-08-20 08:09:11'),(341,'Invoice Product Removed (Sale Edit)','2026-08-20',2,NULL,NULL,NULL,14,NULL,NULL,NULL,NULL,NULL,NULL,NULL,13,NULL,NULL,900.00,1,'2026-08-20 08:13:09','2026-08-20 08:13:09'),(342,'Invoice','2026-08-01',2,NULL,NULL,NULL,61,NULL,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,4050.00,NULL,1,'2026-08-20 08:17:26','2026-08-20 08:17:26'),(343,'Received from Customer','2026-08-01',2,1,NULL,NULL,61,NULL,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,NULL,4050.00,1,'2026-08-20 08:17:26','2026-08-20 08:17:26'),(344,'Invoice','2026-07-31',2,NULL,NULL,NULL,62,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,6000.00,NULL,1,'2026-08-20 08:19:34','2026-08-20 08:19:34'),(345,'Received from Customer','2026-07-31',2,1,NULL,NULL,62,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,NULL,6000.00,1,'2026-08-20 08:19:34','2026-08-20 08:19:34'),(346,'Invoice','2026-08-01',2,NULL,NULL,NULL,63,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,4500.00,NULL,1,'2026-08-20 08:21:52','2026-08-20 08:21:52'),(347,'Received from Customer','2026-08-01',2,1,NULL,NULL,63,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,4500.00,1,'2026-08-20 08:21:52','2026-08-20 08:21:52'),(348,'Invoice','2026-08-20',2,NULL,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,9.00,NULL,1,'2026-08-20 08:24:55','2026-08-29 14:57:32'),(349,'Received from Customer','2026-08-20',2,1,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,9.00,1,'2026-08-20 08:24:55','2026-08-29 14:57:32'),(350,'Purchase','2026-08-20',2,NULL,NULL,NULL,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,5600.00,1,'2026-08-20 08:28:56','2026-08-20 08:28:56'),(351,'Paid to Supplier','2026-08-20',2,1,NULL,NULL,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,NULL,3,5600.00,NULL,1,'2026-08-20 08:28:56','2026-08-20 08:28:56'),(352,'Invoice','2026-08-19',2,NULL,NULL,NULL,65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,39,NULL,600.00,NULL,1,'2026-08-20 08:29:43','2026-08-20 08:29:43'),(353,'Received from Customer','2026-08-19',2,1,NULL,NULL,65,NULL,NULL,NULL,NULL,NULL,NULL,NULL,39,NULL,NULL,600.00,1,'2026-08-20 08:29:43','2026-08-20 08:29:43'),(354,'Received from Customer','2026-08-20',2,1,NULL,NULL,40,NULL,NULL,NULL,NULL,NULL,NULL,NULL,26,NULL,NULL,1500.00,1,'2026-08-20 09:05:48','2026-08-20 09:05:48'),(355,'Opening Due Amount','2026-08-20',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,40,NULL,0.00,NULL,1,'2026-08-20 11:11:42','2026-08-20 11:11:42'),(356,'Invoice','2026-08-20',2,NULL,NULL,NULL,66,NULL,NULL,NULL,NULL,NULL,NULL,NULL,40,NULL,7000.00,NULL,1,'2026-08-20 11:12:30','2026-08-20 11:12:30'),(357,'Received from Customer','2026-08-20',2,1,NULL,NULL,66,NULL,NULL,NULL,NULL,NULL,NULL,NULL,40,NULL,NULL,7000.00,1,'2026-08-20 11:12:30','2026-08-20 11:12:30'),(358,'Invoice','2026-08-20',2,NULL,NULL,NULL,67,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,4200.00,NULL,1,'2026-08-20 12:49:54','2026-08-20 12:49:54'),(359,'Received from Customer','2026-08-20',2,1,NULL,NULL,67,NULL,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,NULL,4200.00,1,'2026-08-20 12:49:54','2026-08-20 12:49:54'),(360,'Invoice','2026-08-20',2,NULL,NULL,NULL,68,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,1500.00,NULL,1,'2026-08-20 13:46:35','2026-08-20 13:46:35'),(361,'Received from Customer','2026-08-20',2,1,NULL,NULL,68,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,NULL,1500.00,1,'2026-08-20 13:46:35','2026-08-20 13:46:35'),(362,'Invoice','2026-08-20',2,NULL,NULL,NULL,69,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,1500.00,NULL,1,'2026-08-22 04:42:39','2026-08-22 04:42:39'),(363,'Received from Customer','2026-08-20',2,1,NULL,NULL,69,NULL,NULL,NULL,NULL,NULL,NULL,NULL,36,NULL,NULL,1500.00,1,'2026-08-22 04:42:39','2026-08-22 04:42:39'),(364,'Opening Due Amount','2026-08-22',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,41,NULL,0.00,NULL,1,'2026-08-22 05:29:13','2026-08-22 05:29:13'),(365,'Invoice','2026-08-22',2,NULL,NULL,NULL,70,NULL,NULL,NULL,NULL,NULL,NULL,NULL,41,NULL,2200.00,NULL,1,'2026-08-22 05:30:34','2026-08-22 05:30:34'),(366,'Received from Customer','2026-08-22',2,1,NULL,NULL,70,NULL,NULL,NULL,NULL,NULL,NULL,NULL,41,NULL,NULL,2200.00,1,'2026-08-22 05:30:34','2026-08-22 05:30:34'),(370,'Opening Due Amount','2026-08-22',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,43,NULL,0.00,NULL,1,'2026-08-22 12:28:15','2026-08-22 12:28:15'),(371,'Invoice','2026-08-22',2,NULL,NULL,NULL,72,NULL,NULL,NULL,NULL,NULL,NULL,NULL,43,NULL,8000.00,NULL,1,'2026-08-22 12:30:30','2026-08-22 12:30:30'),(372,'Received from Customer','2026-08-22',2,1,NULL,NULL,72,NULL,NULL,NULL,NULL,NULL,NULL,NULL,43,NULL,NULL,8000.00,1,'2026-08-22 12:30:30','2026-08-22 12:30:30'),(373,'Invoice','2026-08-22',2,NULL,NULL,NULL,73,NULL,NULL,NULL,NULL,NULL,NULL,NULL,42,NULL,4500.00,NULL,2,'2026-08-22 13:22:31','2026-08-22 13:22:31'),(374,'Received from Customer','2026-08-20',2,2,NULL,NULL,43,NULL,NULL,NULL,NULL,NULL,NULL,1,9,NULL,NULL,2000.00,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(375,'Received from Customer','2026-08-20',2,2,NULL,NULL,26,NULL,NULL,NULL,NULL,NULL,NULL,1,9,NULL,NULL,61200.00,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(376,'Received from Customer','2026-08-20',2,2,NULL,NULL,19,NULL,NULL,NULL,NULL,NULL,NULL,1,9,NULL,NULL,23000.00,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(377,'Received from Customer','2026-08-20',2,2,NULL,NULL,18,NULL,NULL,NULL,NULL,NULL,NULL,1,9,NULL,NULL,106780.00,2,'2026-08-22 13:36:35','2026-08-22 13:36:35'),(378,'Purchase','2026-08-22',2,NULL,NULL,NULL,NULL,NULL,65,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,13200.00,2,'2026-08-22 13:37:45','2026-08-22 13:37:45'),(379,'Invoice','2026-08-22',2,NULL,NULL,NULL,74,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,17600.00,NULL,2,'2026-08-22 13:38:33','2026-08-22 13:38:33'),(380,'Purchase','2026-08-23',2,NULL,NULL,NULL,NULL,NULL,66,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,13600.00,1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(381,'Paid to Supplier','2026-08-23',2,1,NULL,NULL,NULL,NULL,66,NULL,NULL,NULL,NULL,NULL,NULL,5,13600.00,NULL,1,'2026-08-23 07:47:39','2026-08-23 07:47:39'),(382,'Purchase','2026-08-23',2,NULL,NULL,NULL,NULL,NULL,67,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,16020.00,1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(383,'Paid to Supplier','2026-08-23',2,1,NULL,NULL,NULL,NULL,67,NULL,NULL,NULL,NULL,NULL,NULL,9,16020.00,NULL,1,'2026-08-23 09:06:24','2026-08-23 09:06:24'),(384,'Opening Due Amount','2026-08-23',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,0.00,NULL,1,'2026-08-23 09:58:33','2026-08-23 09:58:33'),(386,'Invoice','2026-08-24',2,NULL,NULL,NULL,76,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,9000.00,NULL,1,'2026-08-24 04:36:07','2026-08-24 04:36:07'),(387,'Received from Customer','2026-08-24',2,1,NULL,NULL,76,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,NULL,9000.00,1,'2026-08-24 04:36:07','2026-08-24 04:36:07'),(388,'Purchase','2026-08-25',2,NULL,NULL,NULL,NULL,NULL,68,NULL,NULL,NULL,NULL,NULL,NULL,3,NULL,360.00,1,'2026-08-25 06:37:02','2026-08-25 06:37:02'),(389,'Paid to Supplier','2026-08-25',2,1,NULL,NULL,NULL,NULL,68,NULL,NULL,NULL,NULL,NULL,NULL,3,360.00,NULL,1,'2026-08-25 06:37:02','2026-08-25 06:37:02'),(390,'Purchase','2026-08-24',2,NULL,NULL,NULL,NULL,NULL,69,NULL,NULL,NULL,NULL,NULL,NULL,7,NULL,36500.00,1,'2026-08-25 06:38:25','2026-08-25 06:38:25'),(391,'Paid to Supplier','2026-08-24',2,1,NULL,NULL,NULL,NULL,69,NULL,NULL,NULL,NULL,NULL,NULL,7,36500.00,NULL,1,'2026-08-25 06:38:25','2026-08-25 06:38:25'),(394,'Purchase','2026-08-24',NULL,NULL,NULL,NULL,NULL,NULL,70,NULL,NULL,NULL,NULL,NULL,NULL,15,NULL,14500.00,1,'2026-08-25 06:52:22','2026-08-25 06:52:22'),(395,'Paid to Supplier','2026-08-24',2,1,NULL,NULL,NULL,NULL,70,NULL,NULL,NULL,NULL,NULL,NULL,15,14500.00,NULL,1,'2026-08-25 06:52:22','2026-08-25 06:52:22'),(396,'Purchase','2026-08-25',2,NULL,NULL,NULL,NULL,NULL,71,NULL,NULL,NULL,NULL,NULL,NULL,16,NULL,16200.00,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(397,'Paid to Supplier','2026-08-25',2,1,NULL,NULL,NULL,NULL,71,NULL,NULL,NULL,NULL,NULL,NULL,16,16200.00,NULL,1,'2026-08-25 07:10:59','2026-08-25 07:10:59'),(398,'Invoice','2026-08-25',2,NULL,NULL,NULL,77,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,39000.00,NULL,1,'2026-08-25 07:12:24','2026-08-25 07:12:24'),(399,'Opening Due Amount','2026-08-25',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,45,NULL,0.00,NULL,1,'2026-08-25 07:28:29','2026-08-25 07:28:29'),(400,'Opening Due Amount','2026-08-25',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,46,NULL,0.00,NULL,1,'2026-08-25 07:30:57','2026-08-25 07:30:57'),(401,'Invoice','2026-08-25',2,NULL,NULL,NULL,78,NULL,NULL,NULL,NULL,NULL,NULL,NULL,46,NULL,700.00,NULL,1,'2026-08-25 07:33:44','2026-08-25 07:33:44'),(402,'Received from Customer','2026-08-25',2,1,NULL,NULL,78,NULL,NULL,NULL,NULL,NULL,NULL,NULL,46,NULL,NULL,700.00,1,'2026-08-25 07:33:44','2026-08-25 07:33:44'),(405,'Invoice','2026-08-25',2,NULL,NULL,NULL,80,NULL,NULL,NULL,NULL,NULL,NULL,NULL,45,NULL,29300.00,NULL,1,'2026-08-25 07:43:21','2026-08-25 07:43:21'),(406,'Opening Due Amount','2026-08-25',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,47,NULL,0.00,NULL,1,'2026-08-25 12:35:11','2026-08-25 12:35:11'),(407,'Invoice','2026-08-25',2,NULL,NULL,NULL,81,NULL,NULL,NULL,NULL,NULL,NULL,NULL,47,NULL,1250.00,NULL,1,'2026-08-25 12:36:01','2026-08-25 12:36:01'),(408,'Received from Customer','2026-08-25',2,1,NULL,NULL,81,NULL,NULL,NULL,NULL,NULL,NULL,NULL,47,NULL,NULL,1250.00,1,'2026-08-25 12:36:01','2026-08-25 12:36:01'),(409,'Received from Customer','2026-08-27',2,1,NULL,NULL,80,NULL,NULL,NULL,NULL,NULL,NULL,NULL,45,NULL,NULL,29300.00,1,'2026-08-27 04:46:28','2026-08-27 04:46:28'),(410,'Opening Due Amount','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,48,NULL,0.00,NULL,1,'2026-08-27 04:51:13','2026-08-27 04:51:13'),(411,'Invoice','2026-08-27',2,NULL,NULL,NULL,82,NULL,NULL,NULL,NULL,NULL,NULL,NULL,48,NULL,750.00,NULL,1,'2026-08-27 04:52:32','2026-08-27 04:52:32'),(412,'Received from Customer','2026-08-27',2,1,NULL,NULL,82,NULL,NULL,NULL,NULL,NULL,NULL,NULL,48,NULL,NULL,750.00,1,'2026-08-27 04:52:32','2026-08-27 04:52:32'),(413,'Opening Due Amount','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,49,NULL,0.00,NULL,1,'2026-08-27 05:38:05','2026-08-27 05:38:05'),(414,'Invoice','2026-08-27',2,NULL,NULL,NULL,83,NULL,NULL,NULL,NULL,NULL,NULL,NULL,49,NULL,2300.00,NULL,1,'2026-08-27 05:39:32','2026-08-27 05:39:32'),(415,'Received from Customer','2026-08-27',2,1,NULL,NULL,83,NULL,NULL,NULL,NULL,NULL,NULL,NULL,49,NULL,NULL,2300.00,1,'2026-08-27 05:39:32','2026-08-27 05:39:32'),(416,'Opening Due Amount','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,NULL,0.00,NULL,1,'2026-08-27 05:40:18','2026-08-27 05:40:18'),(417,'Invoice','2026-08-27',2,NULL,NULL,NULL,84,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,NULL,2500.00,NULL,1,'2026-08-27 05:41:56','2026-08-27 05:41:56'),(418,'Received from Customer','2026-08-27',2,1,NULL,NULL,84,NULL,NULL,NULL,NULL,NULL,NULL,NULL,50,NULL,NULL,2500.00,1,'2026-08-27 05:41:56','2026-08-27 05:41:56'),(421,'Opening Due Amount','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,51,NULL,0.00,NULL,1,'2026-08-27 06:31:22','2026-08-27 06:31:22'),(424,'Invoice','2026-08-27',2,NULL,NULL,NULL,87,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,4200.00,NULL,1,'2026-08-27 08:19:20','2026-08-27 08:19:20'),(429,'Purchase','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,73,NULL,NULL,NULL,NULL,NULL,NULL,17,NULL,1.00,1,'2026-08-27 09:29:40','2026-08-27 09:29:40'),(430,'Paid to Supplier','2026-08-27',2,1,NULL,NULL,NULL,NULL,73,NULL,NULL,NULL,NULL,NULL,NULL,17,1.00,NULL,1,'2026-08-27 09:29:40','2026-08-27 09:29:40'),(431,'Invoice','2026-08-27',2,NULL,NULL,NULL,88,NULL,NULL,NULL,NULL,NULL,NULL,NULL,51,NULL,60700.00,NULL,1,'2026-08-27 09:31:49','2026-08-27 09:31:49'),(432,'Invoice','2026-08-27',2,NULL,NULL,NULL,89,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,5000.00,NULL,1,'2026-08-27 10:09:53','2026-08-27 10:09:53'),(433,'Opening Due Amount','2026-08-27',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,52,NULL,0.00,NULL,1,'2026-08-27 14:10:24','2026-08-27 14:10:24'),(434,'Invoice','2026-08-27',2,NULL,NULL,NULL,90,NULL,NULL,NULL,NULL,NULL,NULL,NULL,52,NULL,500.00,NULL,1,'2026-08-27 14:10:49','2026-08-27 14:10:49'),(435,'Received from Customer','2026-08-27',2,1,NULL,NULL,90,NULL,NULL,NULL,NULL,NULL,NULL,NULL,52,NULL,NULL,500.00,1,'2026-08-27 14:10:49','2026-08-27 14:10:49'),(436,'Received from Customer','2026-08-27',2,1,NULL,NULL,89,NULL,NULL,NULL,NULL,NULL,NULL,NULL,44,NULL,NULL,5000.00,1,'2026-08-27 14:11:23','2026-08-27 14:11:23'),(437,'Received from Customer (Invoice Edit)','2026-08-29',2,1,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,1500.00,1,'2026-08-29 14:39:03','2026-08-29 14:40:14'),(438,'Invoice Product Added (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,1500.00,NULL,1,'2026-08-29 14:39:03','2026-08-29 14:40:14'),(439,'Received from Customer (Invoice Edit)','2026-08-29',2,1,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,NULL,500.00,1,'2026-08-29 14:40:14','2026-08-29 14:40:14'),(440,'Invoice Product Added (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,24,NULL,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,500.00,NULL,1,'2026-08-29 14:40:14','2026-08-29 14:40:14'),(441,'Received from Customer (Invoice Edit)','2026-08-29',2,1,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,3000.00,1,'2026-08-29 14:45:01','2026-08-29 14:53:30'),(442,'Invoice Product Added (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,3000.00,NULL,1,'2026-08-29 14:45:01','2026-08-29 14:53:30'),(443,'Invoice Product Removed (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,4500.00,1,'2026-08-29 14:45:46','2026-08-29 14:53:30'),(444,'Received from Customer (Invoice Edit)','2026-08-29',2,1,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,NULL,1500.00,1,'2026-08-29 14:50:34','2026-08-29 14:53:30'),(445,'Invoice Product Added (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,1500.00,NULL,1,'2026-08-29 14:50:34','2026-08-29 14:53:30'),(446,'Return Money to Customer (Invoice Edit)','2026-08-29',2,1,NULL,NULL,46,NULL,NULL,NULL,NULL,NULL,NULL,NULL,30,NULL,4500.00,NULL,1,'2026-08-29 14:53:30','2026-08-29 14:53:30'),(447,'Invoice Product Removed (Sale Edit)','2026-08-29',2,NULL,NULL,NULL,64,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,9.00,1,'2026-08-29 14:57:32','2026-08-29 14:57:32'),(448,'Opening Due Amount','2026-08-30',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,0.00,NULL,1,'2026-08-30 06:05:01','2026-08-30 06:05:01'),(449,'Invoice','2026-08-29',2,NULL,NULL,NULL,91,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,1500.00,NULL,1,'2026-08-30 06:05:45','2026-08-30 06:45:30'),(450,'Received from Customer','2026-08-29',2,1,NULL,NULL,91,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,NULL,1500.00,1,'2026-08-30 06:05:45','2026-08-30 06:45:30'),(451,'Invoice','2026-08-29',2,NULL,NULL,NULL,92,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,450.00,NULL,1,'2026-08-30 06:06:22','2026-08-30 06:45:04'),(452,'Received from Customer','2026-08-29',2,1,NULL,NULL,92,NULL,NULL,NULL,NULL,NULL,NULL,NULL,37,NULL,NULL,450.00,1,'2026-08-30 06:06:22','2026-08-30 06:45:04'),(453,'Invoice','2026-08-30',2,NULL,NULL,NULL,93,NULL,NULL,NULL,NULL,NULL,NULL,NULL,9,NULL,3900.00,NULL,1,'2026-08-30 06:07:41','2026-08-30 06:07:41'),(454,'Opening Due Amount','2026-08-30',2,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,54,NULL,0.00,NULL,1,'2026-08-30 06:33:50','2026-08-30 06:33:50'),(455,'Invoice','2026-08-30',2,NULL,NULL,NULL,94,NULL,NULL,NULL,NULL,NULL,NULL,NULL,54,NULL,750.00,NULL,1,'2026-08-30 06:34:14','2026-08-30 06:34:14'),(456,'Received from Customer','2026-08-30',2,1,NULL,NULL,94,NULL,NULL,NULL,NULL,NULL,NULL,NULL,54,NULL,NULL,750.00,1,'2026-08-30 06:34:14','2026-08-30 06:34:14'),(461,'Purchase','2026-08-29',2,NULL,NULL,NULL,NULL,NULL,75,NULL,NULL,NULL,NULL,NULL,NULL,5,NULL,7500.00,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(462,'Paid to Supplier','2026-08-29',2,1,NULL,NULL,NULL,NULL,75,NULL,NULL,NULL,NULL,NULL,NULL,5,7500.00,NULL,1,'2026-08-30 07:26:26','2026-08-30 07:26:26'),(463,'Invoice','2026-08-31',2,NULL,NULL,NULL,95,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,1.20,NULL,2,'2026-08-30 18:54:10','2026-08-30 18:54:10'),(464,'Received from Customer','2026-08-31',2,1,NULL,NULL,95,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,1.20,2,'2026-08-30 18:54:10','2026-08-30 18:54:10'),(465,'Purchase','2026-08-29',NULL,NULL,NULL,NULL,NULL,NULL,74,NULL,NULL,NULL,NULL,NULL,NULL,11,NULL,6500.00,2,'2026-08-30 19:38:07','2026-08-30 19:38:07'),(466,'Paid to Supplier','2026-08-29',2,1,NULL,NULL,NULL,NULL,74,NULL,NULL,NULL,NULL,NULL,NULL,11,6500.00,NULL,2,'2026-08-30 19:38:07','2026-08-30 19:38:07'),(467,'Purchase','2026-08-31',2,NULL,NULL,NULL,NULL,NULL,76,NULL,NULL,NULL,NULL,NULL,NULL,2,NULL,234.81,2,'2026-08-30 19:53:11','2026-08-30 19:53:11'),(468,'Paid to Supplier','2026-08-31',2,1,NULL,NULL,NULL,NULL,76,NULL,NULL,NULL,NULL,NULL,NULL,2,234.81,NULL,2,'2026-08-30 19:53:11','2026-08-30 19:53:11'),(469,'Invoice','2026-09-04',2,NULL,NULL,NULL,96,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,0.70,NULL,2,'2026-09-03 18:37:45','2026-09-03 18:37:45'),(470,'Received from Customer','2026-09-04',2,1,NULL,NULL,96,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,NULL,0.70,2,'2026-09-03 18:37:45','2026-09-03 18:37:45'),(471,'Invoice','2026-09-06',2,NULL,NULL,NULL,97,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,0.55,NULL,2,'2026-09-06 15:48:27','2026-09-06 15:48:27'),(472,'Received from Customer','2026-09-06',2,1,NULL,NULL,97,NULL,NULL,NULL,NULL,NULL,NULL,NULL,53,NULL,NULL,0.05,2,'2026-09-06 16:13:22','2026-09-06 16:13:22'),(473,'Invoice','2026-09-06',2,NULL,NULL,NULL,98,NULL,NULL,NULL,NULL,NULL,NULL,NULL,54,NULL,1.06,NULL,2,'2026-09-06 16:20:30','2026-09-06 16:20:30');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transfer_items`
--

DROP TABLE IF EXISTS `transfer_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transfer_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `transfer_id` bigint unsigned DEFAULT NULL,
  `from_branch_id` bigint unsigned DEFAULT NULL,
  `to_branch_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_variation_id` bigint unsigned DEFAULT NULL,
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `total_qty` decimal(10,2) DEFAULT '0.00',
  `rate` decimal(10,2) DEFAULT '0.00',
  `sub_total` decimal(10,2) DEFAULT '0.00',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `imei` longtext COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transfer_items`
--

LOCK TABLES `transfer_items` WRITE;
/*!40000 ALTER TABLE `transfer_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `transfer_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transfers`
--

DROP TABLE IF EXISTS `transfers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transfers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `transfer_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_branch_id` bigint unsigned DEFAULT NULL,
  `to_branch_id` bigint unsigned DEFAULT NULL,
  `transfer_by` bigint unsigned DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `transfer_receive_by` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transfers`
--

LOCK TABLES `transfers` WRITE;
/*!40000 ALTER TABLE `transfers` DISABLE KEYS */;
/*!40000 ALTER TABLE `transfers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `units`
--

DROP TABLE IF EXISTS `units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_unit_id` int DEFAULT NULL,
  `related_sign` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_value` int DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `units`
--

LOCK TABLES `units` WRITE;
/*!40000 ALTER TABLE `units` DISABLE KEYS */;
INSERT INTO `units` VALUES (1,'pcs',NULL,'*',1,1,'2023-12-08 12:47:03','2023-12-08 12:47:03'),(2,'gm',5,'*',1000,1,'2023-12-08 12:43:36','2023-12-08 12:46:44'),(3,'kg',2,'*',1000,1,'2023-12-08 12:43:51','2023-12-08 12:43:51'),(4,'mg',NULL,'*',1,1,'2023-12-08 12:45:31','2023-12-08 12:45:31'),(5,'dz',1,'*',12,1,'2023-12-08 12:47:29','2023-12-08 12:47:29');
/*!40000 ALTER TABLE `units` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `used_items`
--

DROP TABLE IF EXISTS `used_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `used_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `used_id` bigint unsigned DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `main_qty` bigint DEFAULT '0',
  `sub_qty` bigint DEFAULT '0',
  `rate` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `used_items`
--

LOCK TABLES `used_items` WRITE;
/*!40000 ALTER TABLE `used_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `used_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `used_products`
--

DROP TABLE IF EXISTS `used_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `used_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date DEFAULT NULL,
  `barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint unsigned DEFAULT NULL,
  `brand_id` bigint unsigned DEFAULT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `main_qty` decimal(10,2) DEFAULT NULL,
  `sub_qty` decimal(10,2) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1',
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `used_products_barcode_unique` (`barcode`),
  KEY `used_products_category_id_foreign` (`category_id`),
  KEY `used_products_brand_id_foreign` (`brand_id`),
  KEY `used_products_unit_id_foreign` (`unit_id`),
  KEY `used_products_created_by_foreign` (`created_by`),
  CONSTRAINT `used_products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `used_products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `used_products_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `used_products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `used_products`
--

LOCK TABLES `used_products` WRITE;
/*!40000 ALTER TABLE `used_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `used_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `used_purchase_items`
--

DROP TABLE IF EXISTS `used_purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `used_purchase_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `purchase_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `rate` decimal(10,2) NOT NULL DEFAULT '0.00',
  `main_qty` decimal(10,2) DEFAULT '0.00',
  `sub_qty` decimal(10,2) DEFAULT '0.00',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `used_purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `used_purchase_items_product_id_foreign` (`product_id`),
  CONSTRAINT `used_purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `used_purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `used_purchase_items`
--

LOCK TABLES `used_purchase_items` WRITE;
/*!40000 ALTER TABLE `used_purchase_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `used_purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `used_purchases`
--

DROP TABLE IF EXISTS `used_purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `used_purchases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `purchase_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` bigint unsigned NOT NULL,
  `estimated_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_due` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint unsigned NOT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `used_purchases_purchase_no_unique` (`purchase_no`),
  KEY `used_purchases_supplier_id_foreign` (`supplier_id`),
  KEY `used_purchases_created_by_foreign` (`created_by`),
  CONSTRAINT `used_purchases_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `used_purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `used_purchases`
--

LOCK TABLES `used_purchases` WRITE;
/*!40000 ALTER TABLE `used_purchases` DISABLE KEYS */;
/*!40000 ALTER TABLE `used_purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `useds`
--

DROP TABLE IF EXISTS `useds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `useds` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `useds_created_by_foreign` (`created_by`),
  CONSTRAINT `useds_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `useds`
--

LOCK TABLES `useds` WRITE;
/*!40000 ALTER TABLE `useds` DISABLE KEYS */;
/*!40000 ALTER TABLE `useds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role_id` bigint unsigned NOT NULL DEFAULT '2',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_id` int DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint unsigned DEFAULT NULL,
  `fake_sale_percentage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL DEFAULT '1',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Admin',1,'demopos@smcloud.com','01721551970','Default',NULL,'$2y$12$641.tpNoMp.afO7SdYMPS.7lEqf1EqPiU366U./9BaMronNoCpQgW',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'6n5tWOXsB8lgnV6L38hj8hMORZlZhsOgkYTK7z1EazGchYrusaGFMFADWeBP',1,NULL,'2023-11-15 09:47:05','2026-09-06 18:25:15'),(2,2,'Super Admin',1,'johirulsobuj03@gmail.com','01721551970',NULL,NULL,'$2y$12$L7Wv.4QlgDULYn934VVI9.ejbt6xRrwm7SoKkj1FBEpkLzGc7xIJ6',NULL,NULL,NULL,NULL,NULL,NULL,'0','ZTGUGGWgXRib9hkIYd9CYofnkvQ1y5yL1JRiJfCUqwcl41y7emI84X0aZtgX',3,NULL,'2023-11-15 09:47:05','2026-08-30 12:06:42'),(3,3,'Salesman',2,'johirulsobuj341@gmail.com','01575424059','Default',NULL,'$2y$12$f7McyLI6eS.spUFsMs9X6u1TuUB4E2HAsG2k6BeJTk8zgkuAdKggS',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,NULL,'2023-11-15 09:47:05','2026-08-30 12:06:43'),(4,1,'Admin',1,'demouser@gmail.com','01721551970',NULL,NULL,'$2y$12$wTmGdunCXIQP4FtcUXSHueSN092rO7e2A1bKCf49pdS2081AzUQTG',NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,1,NULL,'2026-09-06 18:53:00','2026-09-06 18:53:00'),(5,1,'Admin',1,'dreampos@smcloud.com','01721551970',NULL,NULL,'$2y$12$k7fkQp1shpcLziVi4HxLdeFsy3cM6J8n8ToWmbIhSm0kidLu0I32W',NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,1,NULL,'2026-09-06 18:53:00','2026-09-06 18:53:00'),(6,1,'Admin',1,'admin@smcloud.com','01721551970',NULL,NULL,'$2y$12$IwIaITG2L.PMrETqOd8vn.n3n5emyt0ZkQG7.8Bj.o4WDm2q8wyIC',NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,1,NULL,'2026-09-06 18:53:01','2026-09-06 18:53:01'),(7,1,'Admin',1,'demopos@smcloudit.top','01721551970',NULL,NULL,'$2y$12$9rsC2xczkhWxsDTX5/265OI85GDUwQykZGce9ibRztBxht3iesq8S',NULL,NULL,NULL,NULL,NULL,NULL,'0',NULL,1,NULL,'2026-09-06 18:53:01','2026-09-06 18:53:01');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `variations`
--

DROP TABLE IF EXISTS `variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `variations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `color_id` bigint unsigned DEFAULT NULL,
  `size_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `variations`
--

LOCK TABLES `variations` WRITE;
/*!40000 ALTER TABLE `variations` DISABLE KEYS */;
/*!40000 ALTER TABLE `variations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned DEFAULT NULL,
  `vehicle_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reg_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `made_in` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `engine_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chassis_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `milage` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warranties`
--

DROP TABLE IF EXISTS `warranties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warranties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` int DEFAULT NULL,
  `period` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Month',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint NOT NULL DEFAULT '1',
  `branch_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warranties`
--

LOCK TABLES `warranties` WRITE;
/*!40000 ALTER TABLE `warranties` DISABLE KEYS */;
/*!40000 ALTER TABLE `warranties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warranty_claims`
--

DROP TABLE IF EXISTS `warranty_claims`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warranty_claims` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `branch_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `invoice_id` bigint unsigned DEFAULT NULL,
  `claim_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` bigint unsigned DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received_condition` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checking_note` text COLLATE utf8mb4_unicode_ci,
  `place_for` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `received_date` date NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `warranty_claims_claim_no_unique` (`claim_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warranty_claims`
--

LOCK TABLES `warranty_claims` WRITE;
/*!40000 ALTER TABLE `warranty_claims` DISABLE KEYS */;
/*!40000 ALTER TABLE `warranty_claims` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warranty_deliveries`
--

DROP TABLE IF EXISTS `warranty_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warranty_deliveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `warranty_claim_id` bigint unsigned NOT NULL,
  `delivered_product_id` bigint unsigned NOT NULL,
  `delivered_serial` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_note` text COLLATE utf8mb4_unicode_ci,
  `delivered_date` date NOT NULL,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warranty_deliveries`
--

LOCK TABLES `warranty_deliveries` WRITE;
/*!40000 ALTER TABLE `warranty_deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `warranty_deliveries` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-09-07  0:55:19
