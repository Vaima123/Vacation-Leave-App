-- MySQL dump 10.13  Distrib 8.0.27, for Win64 (x86_64)
--
-- Host: localhost    Database: hr_system
-- ------------------------------------------------------
-- Server version	8.0.39-0ubuntu0.20.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `promotion_applications_nonacademics`
--

DROP TABLE IF EXISTS `promotion_applications_nonacademics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotion_applications_nonacademics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `year` int NOT NULL,
  `emp_no` int NOT NULL,
  `current_desigantion_id` int NOT NULL DEFAULT '0',
  `promotion_designation_id` int NOT NULL DEFAULT '0',
  `ref_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `effective_date` date DEFAULT NULL,
  `effect_date_note` text COLLATE utf8mb4_unicode_ci,
  `test_language` int NOT NULL DEFAULT '0',
  `apply_date` date DEFAULT NULL,
  `check_status` int NOT NULL DEFAULT '0',
  `check_remark` text COLLATE utf8mb4_unicode_ci,
  `check_user_id` int DEFAULT NULL,
  `check_date` date DEFAULT NULL,
  `ar_accept_status` int NOT NULL DEFAULT '0',
  `ar_accept_remark` text COLLATE utf8mb4_unicode_ci,
  `ar_user_id` int DEFAULT NULL,
  `ar_position` int NOT NULL DEFAULT '0',
  `ar_accept_date` date DEFAULT NULL,
  `head_status` int NOT NULL DEFAULT '0',
  `head_user_id` int DEFAULT NULL,
  `head_position` int NOT NULL DEFAULT '0',
  `head_date` date DEFAULT NULL,
  `performance` int DEFAULT NULL,
  `skills` int DEFAULT NULL,
  `skill_details` text COLLATE utf8mb4_unicode_ci,
  `weaknesses` int DEFAULT NULL,
  `weakness_details` text COLLATE utf8mb4_unicode_ci,
  `head_remark` text COLLATE utf8mb4_unicode_ci,
  `not_rec_reason` text COLLATE utf8mb4_unicode_ci,
  `exam_status` int NOT NULL DEFAULT '0',
  `exam_id` int NOT NULL DEFAULT '0',
  `exam_marks1` double NOT NULL DEFAULT '10000',
  `exam_marks2` double NOT NULL DEFAULT '10000',
  `exam_result_date` date DEFAULT NULL,
  `exam_results_enter_user_id` int DEFAULT NULL,
  `exam_results_enter_date` date DEFAULT NULL,
  `exam_remark` text COLLATE utf8mb4_unicode_ci,
  `interview_status` int NOT NULL DEFAULT '0',
  `interview_board_no` int DEFAULT NULL,
  `interview_date` date DEFAULT NULL,
  `initial_bSal` double DEFAULT NULL,
  `current_bSal` double DEFAULT NULL,
  `increment_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inter_results_inter_user_id` int DEFAULT NULL,
  `inter_results_enter_date` date DEFAULT NULL,
  `interview_remark` text COLLATE utf8mb4_unicode_ci,
  `duty_assumed_status` int NOT NULL DEFAULT '0',
  `duty_assumed_date` date DEFAULT NULL,
  `last_working_date` date DEFAULT NULL,
  `duty_assumed_received_date` date DEFAULT NULL,
  `duty_assumed_user_id` int DEFAULT NULL,
  `duty_assumed_enter_date` date DEFAULT NULL,
  `confirm_status` int NOT NULL DEFAULT '0',
  `confirm_user_id` int DEFAULT NULL,
  `confirm_user_position` int NOT NULL DEFAULT '0',
  `confirm_date` date DEFAULT NULL,
  `registrar_status` int NOT NULL DEFAULT '0',
  `registrar_user_id` int DEFAULT NULL,
  `registrar_date` date DEFAULT NULL,
  `vc_status` int NOT NULL DEFAULT '0',
  `vc_user_id` int DEFAULT NULL,
  `vc_date` date DEFAULT NULL,
  `council_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `council_date` date DEFAULT NULL,
  `status` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotion_unique` (`year`,`emp_no`)
) ENGINE=InnoDB AUTO_INCREMENT=414 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-04 14:18:55
