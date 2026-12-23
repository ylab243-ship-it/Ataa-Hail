-- MariaDB dump 10.19  Distrib 10.4.28-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: ataa_hail
-- ------------------------------------------------------
-- Server version	10.4.28-MariaDB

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
-- Current Database: `ataa_hail`
--

/*!40000 DROP DATABASE IF EXISTS `ataa_hail`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ataa_hail` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `ataa_hail`;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `opportunity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','accepted','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_app` (`opportunity_id`,`user_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,1,4,'أرغب في المشاركة كمدربة مساعدة في دورة العمل الحر.','completed','2026-10-31 02:22:57');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `associations`
--

DROP TABLE IF EXISTS `associations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `associations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_ar` varchar(200) NOT NULL,
  `name_en` varchar(200) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `city` varchar(100) DEFAULT 'حائل',
  `status` enum('pending','active','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `logo` varchar(255) DEFAULT NULL,
  `field_ar` varchar(150) DEFAULT NULL,
  `field_en` varchar(150) DEFAULT NULL,
  `address_ar` varchar(255) DEFAULT NULL,
  `address_en` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `associations`
--

LOCK TABLES `associations` WRITE;
/*!40000 ALTER TABLE `associations` DISABLE KEYS */;
INSERT INTO `associations` VALUES (1,'جمعية دليل للعمل الحر','Daleel Association for Freelancing','daleel','جمعية وطنية تدعم العمل الحر والمستقلين في منطقة حائل، وتتيح فرصاً تطوعية رقمية وتدريبية.','A national association supporting freelancers in Hail through digital and training volunteer opportunities.','daleel@ataa-hail.sa','0160000001','حائل','active','2026-10-31 02:22:57','associations/daleel.png','تأهيل للعمل الحر والتدريب الرقمي','Freelance readiness & digital training','حائل، المملكة العربية السعودية','Hail, Saudi Arabia'),(2,'جمعية إنسان','Ensan Association','ensan','جمعية خيرية تقدم برامج مجتمعية ورعائية في منطقة حائل.','A charity delivering community and care programs in Hail.','ensan@ataa-hail.sa','0160000002','حائل','active','2026-10-31 02:22:57',NULL,'العمل الخيري والرعاية المجتمعية','Charity and community care','حائل، المملكة العربية السعودية','Hail, Saudi Arabia');
/*!40000 ALTER TABLE `associations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance`
--

DROP TABLE IF EXISTS `attendance`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `application_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `attend_date` date NOT NULL,
  `hours` decimal(6,1) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `application_id` (`application_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance`
--

LOCK TABLES `attendance` WRITE;
/*!40000 ALTER TABLE `attendance` DISABLE KEYS */;
INSERT INTO `attendance` VALUES (1,1,1,4,'2026-10-31',12.0,'إتمام دورة أساسيات العمل الحر',2,'2026-10-31 02:22:57');
/*!40000 ALTER TABLE `attendance` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `certificates`
--

DROP TABLE IF EXISTS `certificates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `certificates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `application_id` int(11) NOT NULL,
  `volunteer_name` varchar(150) NOT NULL,
  `certificate_code` varchar(32) NOT NULL,
  `hours` decimal(6,1) NOT NULL,
  `issued_at` date NOT NULL,
  `issued_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificate_code` (`certificate_code`),
  KEY `user_id` (`user_id`),
  KEY `opportunity_id` (`opportunity_id`),
  CONSTRAINT `certificates_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificates_ibfk_2` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `certificates`
--

LOCK TABLES `certificates` WRITE;
/*!40000 ALTER TABLE `certificates` DISABLE KEYS */;
INSERT INTO `certificates` VALUES (1,4,1,1,'سارة العلي','ATAH2026SA',12.0,'2026-10-31',2,'2026-10-31 02:22:57');
/*!40000 ALTER TABLE `certificates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `opportunity_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_fav` (`user_id`,`opportunity_id`),
  KEY `opportunity_id` (`opportunity_id`),
  CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `opportunity_id` int(11) DEFAULT NULL,
  `rating` tinyint(4) DEFAULT NULL,
  `type` enum('review','suggestion','complaint') DEFAULT 'review',
  `message` text NOT NULL,
  `status` enum('new','reviewed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `opportunity_id` (`opportunity_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`opportunity_id`) REFERENCES `opportunities` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `body_ar` text DEFAULT NULL,
  `body_en` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `type` varchar(40) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `opportunities`
--

DROP TABLE IF EXISTS `opportunities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `opportunities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `association_id` int(11) NOT NULL,
  `title_ar` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `description_ar` text DEFAULT NULL,
  `description_en` text DEFAULT NULL,
  `category` varchar(80) DEFAULT 'community',
  `location` varchar(200) DEFAULT 'حائل',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `hours_required` decimal(6,1) DEFAULT 8.0,
  `volunteers_needed` int(11) DEFAULT 10,
  `status` enum('open','closed','completed') DEFAULT 'open',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `goals_ar` text DEFAULT NULL,
  `goals_en` text DEFAULT NULL,
  `tasks_ar` text DEFAULT NULL,
  `tasks_en` text DEFAULT NULL,
  `requirements_ar` text DEFAULT NULL,
  `requirements_en` text DEFAULT NULL,
  `apply_deadline` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `duration_ar` varchar(120) DEFAULT NULL,
  `duration_en` varchar(120) DEFAULT NULL,
  `skills` varchar(255) DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `qr_token` varchar(64) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `association_id` (`association_id`),
  CONSTRAINT `opportunities_ibfk_1` FOREIGN KEY (`association_id`) REFERENCES `associations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `opportunities`
--

LOCK TABLES `opportunities` WRITE;
/*!40000 ALTER TABLE `opportunities` DISABLE KEYS */;
INSERT INTO `opportunities` VALUES (1,1,'دورة أساسيات العمل الحر','Freelance Fundamentals Course','دورة تطوعية لتدريب المستفيدين على أساسيات العمل الحر، إعداد الملف الشخصي، والتقديم على المشاريع. بعد إتمام الدورة يحصل المتطوع على شهادة باسمه.','A volunteer course that trains beneficiaries on freelance basics, profiles, and applying to projects. Completing the course issues a named certificate.','digital','حائل - مقر جمعية دليل','2026-11-03','2026-11-17',12.0,15,'open',2,'2026-10-31 02:22:57','تمكين الشباب من أساسيات العمل الحر وبناء ملف مهني جاهز للسوق.','Empower youth with freelance basics and a market-ready profile.','المساعدة في التدريب، دعم المتدربين، وتنظيم الأنشطة العملية داخل القاعة.','Assist training, support attendees, and organize classroom activities.','الالتزام بالمواعيد، مهارات تواصل جيدة، ويفضل معرفة أساسية بالعمل الحر.','Commitment to schedule, good communication, and preferably basic freelance knowledge.','2026-11-02','16:00:00','20:00:00','أسبوعان (12 ساعة)','Two weeks (12 hours)','تواصل,تدريب,عمل حر',27.5180000,41.7055000,'89dc002dff633eab364574607add3bda'),(2,1,'تنظيم ملتقى المستقلين بحائل','Hail Freelancers Meetup','فرصة تطوعية لتنظيم ملتقى المستقلين: الاستقبال، التنسيق، وتوثيق الفعالية.','A volunteer opportunity to organize the freelancers meetup: reception, coordination, and event documentation.','events','حائل - قاعة المؤتمرات','2026-11-10','2026-11-11',8.0,20,'open',2,'2026-10-31 02:22:57','إنجاح ملتقى المستقلين وتقديم تجربة منظمة للمشاركين.','Deliver a well-organized freelancers meetup experience.','استقبال الضيوف، تنظيم التسجيل، والتنسيق مع المتحدثين.','Guest reception, registration, and speaker coordination.','القدرة على العمل ضمن فريق والحضور المبكر يوم الفعالية.','Teamwork skills and early attendance on the event day.','2026-11-08','09:00:00','17:00:00','يومان','Two days','تنظيم فعاليات,استقبال,تصوير',27.5235000,41.6950000,'8b830eaff6ee20e86dd2cb809a0abc62'),(3,1,'إرشاد رقمي للمستقلين الجدد','Digital Mentoring for New Freelancers','مرافقة المستقلين الجدد وتقديم ساعات إرشاد تطوعية عن بُعد.','Mentor new freelancers and provide remote volunteer advisory hours.','education','عن بُعد','2026-11-01','2026-11-30',10.0,8,'open',2,'2026-10-31 02:22:57','دعم المستقلين الجدد لتجاوز بداية مسارهم المهني.','Support new freelancers at the start of their career path.','جلسات إرشاد عن بُعد، مراجعة الملفات، والإجابة على الاستفسارات.','Remote mentoring sessions, profile reviews, and Q&A support.','خبرة مناسبة في مجال رقمي، اتصال إنترنت مستقر، والالتزام بالمواعيد.','Relevant digital experience, stable internet, and schedule commitment.','2026-11-21','18:00:00','21:00:00','شهر مرن','Flexible month','إرشاد,رقمي,كتابة',27.5114000,41.7208000,'caaf9d50a48f777ceff25755eaf5d091'),(4,2,'حملة تشجير أحياء حائل','Hail Neighborhood Tree Planting','مشاركة مجتمعية في زراعة الأشجار وتوعية السكان بأهمية الغطاء النباتي.','A community campaign to plant trees and raise awareness about green cover.','environment','أحياء حائل','2026-11-07','2026-11-08',6.0,30,'open',1,'2026-10-31 02:22:57','زيادة الغطاء النباتي وتعزيز الوعي البيئي في أحياء حائل.','Increase green cover and environmental awareness in Hail neighborhoods.','زراعة الأشجار، توزيع الشتلات، والمشاركة في التوعية الميدانية.','Tree planting, seedling distribution, and field awareness.','اللياقة المناسبة للعمل الميداني والالتزام بتعليمات السلامة.','Fitness for field work and adherence to safety instructions.','2026-11-05','07:00:00','12:00:00','يوم واحد','One day','بيئة,عمل ميداني,توعية',27.5402000,41.6820000,'e73d26a5043607b1529c9c0e98ba320e');
/*!40000 ALTER TABLE `opportunities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `role` enum('volunteer','association','admin') NOT NULL DEFAULT 'volunteer',
  `association_id` int(11) DEFAULT NULL,
  `permission` varchar(40) DEFAULT NULL,
  `city` varchar(100) DEFAULT 'حائل',
  `bio` text DEFAULT NULL,
  `status` enum('active','pending','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `association_id` (`association_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`association_id`) REFERENCES `associations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'مدير المنصة','admin@ataa-hail.sa','$2y$10$ZW8BlEL2cCtmiavJI9f1E.N4UkJim.q1GuxIp.wFWHSylOGdnYEZW','0500000001','admin',NULL,NULL,'حائل','مدير منصة عطاء حائل','active','2026-10-31 02:22:57'),(2,'مدير جمعية دليل','daleel@ataa-hail.sa','$2y$10$57dvMl7XhVHtvlvH/oKvVOE4MFeYPlZLPu.dZtDECgpaC0uL3TKhm','0500000002','association',1,'manager','حائل','حساب جمعية دليل للعمل الحر','active','2026-10-31 02:22:57'),(3,'منسق الحضور','attendance@ataa-hail.sa','$2y$10$lfFHSA4Det.GL6ApjfctJORY7RGuT9qU5c6qLyUeBARPpCMJrIJc2','0500000003','association',1,'attendance','حائل','مسؤول تسجيل الحضور في دليل','active','2026-10-31 02:22:57'),(4,'سارة العلي','volunteer@ataa-hail.sa','$2y$10$GAY1MM6/HAWh9D.ghbPSyOqp5MKlFWGSQhRdPJ21ahXnsCWcz8bES','0500000004','volunteer',NULL,NULL,'حائل','متطوعة مهتمة بالمحتوى الرقمي والتعليم','active','2026-10-31 02:22:57');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ataa_hail'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-31  5:58:15
