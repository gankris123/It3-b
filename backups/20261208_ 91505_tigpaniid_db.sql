-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: tigpaniid_db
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
-- Current Database: `tigpaniid_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `tigpaniid_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `tigpaniid_db`;

--
-- Table structure for table `accomplishments`
--

DROP TABLE IF EXISTS `accomplishments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `accomplishments` (
  `accomplishment_id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_id` int(11) NOT NULL,
  `assignment_id` int(11) DEFAULT NULL,
  `accomplishment_description` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`accomplishment_id`),
  KEY `fk_accomplishments_agent` (`agent_id`),
  KEY `fk_accomplishments_assignment` (`assignment_id`),
  CONSTRAINT `fk_accomplishments_agent` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`agent_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_accomplishments_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accomplishments`
--

LOCK TABLES `accomplishments` WRITE;
/*!40000 ALTER TABLE `accomplishments` DISABLE KEYS */;
INSERT INTO `accomplishments` VALUES (1,2,2,'Completed assignment #2','2026-12-08 00:08:46'),(2,1,1,'Completed assignment #1','2026-12-08 00:08:59');
/*!40000 ALTER TABLE `accomplishments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `activity_log` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(50) DEFAULT NULL,
  `user_email` varchar(50) DEFAULT NULL,
  `activity_log_action` varchar(50) NOT NULL,
  `activity_log_status` enum('success','failed') DEFAULT 'success',
  `activity_log_ip_address` varchar(45) DEFAULT NULL,
  `activity_log_user_agent` varchar(255) DEFAULT NULL,
  `activity_log_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`activity_log`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,'2','manager@example.com','login','success','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36','2026-12-07 23:59:00');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `agents`
--

DROP TABLE IF EXISTS `agents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `agents` (
  `agent_id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_code` varchar(20) NOT NULL,
  `agent_first_name` varchar(50) NOT NULL,
  `agent_middle_name` varchar(50) DEFAULT NULL,
  `agent_last_name` varchar(50) NOT NULL,
  `agent_position` varchar(50) NOT NULL,
  `agent_contact_number` varchar(15) NOT NULL,
  `agent_email` varchar(100) DEFAULT NULL,
  `agent_address` varchar(150) DEFAULT NULL,
  `agent_status` enum('available','assigned','on_leave','inactive') NOT NULL DEFAULT 'available',
  `agent_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`agent_id`),
  UNIQUE KEY `agent_code` (`agent_code`),
  KEY `fk_agents_user` (`user_id`),
  CONSTRAINT `fk_agents_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agents`
--

LOCK TABLES `agents` WRITE;
/*!40000 ALTER TABLE `agents` DISABLE KEYS */;
INSERT INTO `agents` VALUES (1,'AGT-001','Jelbier','','Bibing','Barangay Tanod','09181234561','jelbier@gmail.com','Dahilayan, North District','available','2026-12-07 23:58:04',4),(2,'AGT-002','Junber','','Bers','Barangay Tanod','09181234562','junbers@gmail.com','Sankanan, South District','available','2026-12-07 23:58:04',5),(3,'AGT-003','Matt','','Dong','Barangay Tanod','09181234563','matt@gmail.com','Ticala, East District','available','2026-12-07 23:58:04',6),(4,'AGT-004','JV','','Espinosa','Barangay Tanod','09181234564','jv@gmail.com','Lindaban, West District','available','2026-12-07 23:58:04',7),(5,'AGT-005','Neric','','Bahaynon','Barangay Tanod','09181234565','neric@gmail.com','Dahilayan, North District','assigned','2026-12-07 23:58:04',8),(6,'AGT-006','Gankris','','Modesto','Barangay Tanod','09181234566','ajadja@gmail.com','Sankanan, South District','available','2026-12-07 23:58:04',9);
/*!40000 ALTER TABLE `agents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL AUTO_INCREMENT,
  `agent_id` int(11) NOT NULL,
  `baranggay_id` int(11) NOT NULL,
  `shift_name` enum('morning','afternoon','night','whole_day') NOT NULL,
  `assignment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `assignment_end_date` timestamp NULL DEFAULT NULL,
  `assignment_status` enum('active','completed','cancelled') NOT NULL DEFAULT 'active',
  `assignment_cancel_reason` varchar(255) DEFAULT NULL,
  `assignment_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `active_agent_id` int(11) GENERATED ALWAYS AS (if(`assignment_status` = 'active',`agent_id`,NULL)) VIRTUAL,
  PRIMARY KEY (`assignment_id`),
  UNIQUE KEY `uq_one_active_assignment` (`active_agent_id`),
  KEY `fk_assignment_agent` (`agent_id`),
  KEY `fk_assignment_baranggay` (`baranggay_id`),
  CONSTRAINT `fk_assignment_agent` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`agent_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_assignment_baranggay` FOREIGN KEY (`baranggay_id`) REFERENCES `baranggay` (`baranggay_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES (1,1,1,'morning','2026-12-02 00:00:00','2026-12-08 00:08:59','completed',NULL,'2026-12-08 00:08:59',NULL),(2,2,2,'afternoon','2026-12-02 05:00:00','2026-12-08 00:08:46','completed',NULL,'2026-12-08 00:08:46',NULL),(3,3,3,'night','2026-12-01 12:00:00','2026-12-01 15:00:00','completed',NULL,'2026-12-07 23:58:04',NULL),(4,5,1,'morning','2026-12-08 00:07:00','2026-12-09 12:08:00','active',NULL,'2026-12-08 00:08:37',5);
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `baranggay`
--

DROP TABLE IF EXISTS `baranggay`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `baranggay` (
  `baranggay_id` int(11) NOT NULL AUTO_INCREMENT,
  `baranggay_name` varchar(50) NOT NULL,
  `baranggay_location` varchar(100) NOT NULL,
  `area_description` varchar(100) NOT NULL,
  `baranggay_captain` varchar(100) DEFAULT NULL,
  `baranggay_contact_number` varchar(15) DEFAULT NULL,
  `baranggay_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`baranggay_id`),
  UNIQUE KEY `baranggay_name` (`baranggay_name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `baranggay`
--

LOCK TABLES `baranggay` WRITE;
/*!40000 ALTER TABLE `baranggay` DISABLE KEYS */;
INSERT INTO `baranggay` VALUES (1,'dahilayan','North District','Residential area','Cap. Sagonlay','09181234561','2026-12-07 23:58:04'),(2,'Sankanan','South District','Commercial area','Cap. Salvo','09181234562','2026-12-07 23:58:04'),(3,'ticala','East District','Industrial area','Cap. barzaga','09181234563','2026-12-07 23:58:04'),(4,'lindaban','West District','Agricultural area','Cap. Tolentino','09181234564','2026-12-07 23:58:04');
/*!40000 ALTER TABLE `baranggay` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_sessions`
--

DROP TABLE IF EXISTS `user_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_sessions` (
  `session_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `session_start` datetime NOT NULL DEFAULT current_timestamp(),
  `session_end` datetime DEFAULT NULL,
  `session_duration` int(11) DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `fk_user_sessions_user_id` (`user_id`),
  CONSTRAINT `fk_user_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_sessions`
--

LOCK TABLES `user_sessions` WRITE;
/*!40000 ALTER TABLE `user_sessions` DISABLE KEYS */;
INSERT INTO `user_sessions` VALUES (1,2,'2026-12-08 07:59:00',NULL,NULL);
/*!40000 ALTER TABLE `user_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_email` varchar(50) NOT NULL,
  `user_username` varchar(20) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_role` enum('admin','manager','user') NOT NULL DEFAULT 'user',
  `user_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `user_email` (`user_email`),
  UNIQUE KEY `user_username` (`user_username`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@example.com','admin','$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO','admin','2026-12-07 23:57:44','2026-12-07 23:57:44'),(2,'manager@example.com','manager','$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO','manager','2026-12-07 23:57:44','2026-12-07 23:57:44'),(3,'user@example.com','user','$2y$10$HNfhClczEWBxcFuJwP53iu2Y75Tba7IEtmX8vX.1tp0dZ5EVt9CbO','user','2026-12-07 23:57:44','2026-12-07 23:57:44'),(4,'jelbier@gmail.com','bibing','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14'),(5,'junbers@gmail.com','junber','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14'),(6,'matt@gmail.com','mattdong','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14'),(7,'jv@gmail.com','jv','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14'),(8,'neric@gmail.com','neric','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14'),(9,'ajadja@gmail.com','gankris','$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG','user','2026-12-07 23:58:14','2026-12-07 23:58:14');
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

-- Dump completed on 2026-12-08  9:15:06
