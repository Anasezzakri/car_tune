-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: carmaintenance_database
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
-- Current Database: `carmaintenance_database`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `carmaintenance_database` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `carmaintenance_database`;

--
-- Table structure for table `logs_activite`
--

DROP TABLE IF EXISTS `logs_activite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logs_activite` (
  `log_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`log_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_date_action` (`date_action`),
  CONSTRAINT `logs_activite_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs_activite`
--

LOCK TABLES `logs_activite` WRITE;
/*!40000 ALTER TABLE `logs_activite` DISABLE KEYS */;
INSERT INTO `logs_activite` VALUES (1,6,'Ajout véhicule','Nouveau véhicule ajouté: MCLAREN SUPER EDITION 2099 (99999-Z-2)',NULL,NULL,'2026-02-28 16:37:42'),(2,6,'Ajout de véhicule','Nouveau véhicule: MCLAREN SUPER EDITION 2099 (99999-Z-2)',NULL,NULL,'2026-02-28 16:37:42'),(3,6,'Mise à jour du profil','',NULL,NULL,'2026-02-28 16:57:02'),(4,6,'Mise à jour du profil','',NULL,NULL,'2026-02-28 17:00:25'),(5,6,'Modification de véhicule','Véhicule mis à jour: MCLAREN SUPER EDITION 2099 (99999-Z-2)',NULL,NULL,'2026-02-28 17:01:25'),(6,6,'Modification de véhicule','Véhicule mis à jour: MCLAREN SUPER EDITION 2099 (99999-Z-2)',NULL,NULL,'2026-02-28 17:04:25'),(7,6,'Mise à jour du profil','',NULL,NULL,'2026-02-28 17:05:08'),(8,8,'Mise à jour du profil','',NULL,NULL,'2026-03-02 11:23:46'),(9,7,'Ajout véhicule','Nouveau véhicule ajouté: Mercedes E63S (14266-A-4)',NULL,NULL,'2026-03-02 11:26:07'),(10,7,'Ajout de véhicule','Nouveau véhicule: Mercedes E63S (14266-A-4)',NULL,NULL,'2026-03-02 11:26:07'),(11,7,'Modification de véhicule','Véhicule mis à jour: Mercedes E63S (14266-A-4)',NULL,NULL,'2026-03-02 11:26:28'),(12,7,'Nouvelle opération','Opération créée: 10000.00 MAD - Assurance',NULL,NULL,'2026-03-02 11:27:05'),(13,7,'Ajout de dépense','Dépense de 10000 MAD sur le véhicule #8',NULL,NULL,'2026-03-02 11:27:05'),(14,7,'Mise à jour du profil','',NULL,NULL,'2026-03-02 11:32:02'),(15,7,'FAILED_LOGIN_ATTEMPT','Tentative de connexion échouée avec l\'identifiant: admin2@carmaintenance.com','::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36','2026-03-06 20:00:30'),(16,7,'Nouvelle opération','Opération créée: 300.00 MAD - Lavage',NULL,NULL,'2026-03-09 10:00:33'),(17,7,'Ajout de dépense','Dépense de 300 MAD sur le véhicule #8',NULL,NULL,'2026-03-09 10:00:33'),(18,7,'Nouvelle opération','Opération créée: 100.00 MAD - Péage',NULL,NULL,'2026-03-09 10:01:10'),(19,7,'Ajout de dépense','Dépense de 100 MAD sur le véhicule #8',NULL,NULL,'2026-03-09 10:01:10'),(20,7,'Nouvelle opération','Opération créée: 5000.00 MAD - Pneus',NULL,NULL,'2026-03-09 10:01:40'),(21,7,'Ajout de dépense','Dépense de 5000 MAD sur le véhicule #8',NULL,NULL,'2026-03-09 10:01:40'),(22,7,'Nouvelle opération','Opération créée: 1000.00 MAD - Entretien',NULL,NULL,'2026-03-09 10:02:30'),(23,7,'Ajout de dépense','Dépense de 1000 MAD sur le véhicule #8',NULL,NULL,'2026-03-09 10:02:30'),(24,8,'Mise à jour du profil','',NULL,NULL,'2026-03-09 11:30:15'),(25,7,'Nouvelle opération','Opération créée: 20.00 MAD - Parking',NULL,NULL,'2026-03-09 12:23:50'),(26,7,'Ajout de dépense','Dépense de 20 MAD sur le véhicule #8',NULL,NULL,'2026-03-09 12:23:50'),(27,7,'Mise à jour du profil','',NULL,NULL,'2026-03-09 12:27:59'),(28,7,'Modification de véhicule','Véhicule mis à jour: Mercedes E63S (14266-A-4)',NULL,NULL,'2026-03-15 15:02:25'),(29,7,'Mise à jour du profil','',NULL,NULL,'2026-03-15 15:02:32'),(30,12,'Ajout véhicule','Nouveau véhicule ajouté: transport 1 MErcedes (A-14-23465)',NULL,NULL,'2026-03-15 15:32:39'),(31,12,'Ajout de véhicule','Nouveau véhicule: transport 1 MErcedes (A-14-23465)',NULL,NULL,'2026-03-15 15:32:39'),(32,12,'Ajout véhicule','Nouveau véhicule ajouté: transport 2 MErcedes (A-14-234999)',NULL,NULL,'2026-03-15 15:33:30'),(33,12,'Ajout de véhicule','Nouveau véhicule: transport 2 MErcedes (A-14-234999)',NULL,NULL,'2026-03-15 15:33:30'),(34,12,'Ajout véhicule','Nouveau véhicule ajouté: transport 3 MErcedes (A-14-234433)',NULL,NULL,'2026-03-15 15:34:32'),(35,12,'Ajout de véhicule','Nouveau véhicule: transport 3 MErcedes (A-14-234433)',NULL,NULL,'2026-03-15 15:34:32'),(36,12,'Ajout véhicule','Nouveau véhicule ajouté: Toyota Hilux (54321-B-12)',NULL,NULL,'2026-03-15 15:41:06'),(37,12,'Ajout de véhicule','Nouveau véhicule: Toyota Hilux (54321-B-12)',NULL,NULL,'2026-03-15 15:41:06'),(38,12,'Ajout véhicule','Nouveau véhicule ajouté: Mercedes Sprinter (67890-C-34)',NULL,NULL,'2026-03-15 15:41:40'),(39,12,'Ajout de véhicule','Nouveau véhicule: Mercedes Sprinter (67890-C-34)',NULL,NULL,'2026-03-15 15:41:40'),(40,12,'Nouvelle opération','Opération créée: 300.00 MAD - Lavage',NULL,NULL,'2026-03-15 15:42:26'),(41,12,'Ajout de dépense','Dépense de 300 MAD sur le véhicule #12',NULL,NULL,'2026-03-15 15:42:26'),(42,12,'Nouvelle opération','Opération créée: 5000.00 MAD - Assurance',NULL,NULL,'2026-03-15 15:43:04'),(43,12,'Ajout de dépense','Dépense de 5000 MAD sur le véhicule #10',NULL,NULL,'2026-03-15 15:43:04'),(44,12,'Nouvelle opération','Opération créée: 500.00 MAD - Assurance',NULL,NULL,'2026-03-15 15:48:15'),(45,12,'Ajout de dépense','Dépense de 500 MAD sur le véhicule #9',NULL,NULL,'2026-03-15 15:48:15'),(46,12,'Nouvelle opération','Opération créée: 9000.00 MAD - Réparation',NULL,NULL,'2026-03-15 16:08:53'),(47,12,'Ajout de dépense','Dépense de 9000 MAD sur le véhicule #11',NULL,NULL,'2026-03-15 16:08:53'),(48,12,'Mise à jour du profil','',NULL,NULL,'2026-03-16 13:11:20'),(49,14,'Mise à jour du profil','',NULL,NULL,'2026-03-25 23:41:06'),(50,14,'Mise à jour du profil','',NULL,NULL,'2026-03-25 23:41:22'),(51,12,'Nouvelle opération','Opération créée: 100.00 MAD - Carburant',NULL,NULL,'2026-04-21 14:35:14'),(52,12,'Ajout de dépense','Dépense de 100 MAD sur le véhicule #9',NULL,NULL,'2026-04-21 14:35:14'),(53,12,'Nouvelle opération','Opération créée: 1000.03 MAD - Assurance',NULL,NULL,'2026-04-21 15:22:35'),(54,12,'Ajout de dépense','Dépense de 1000.03 MAD sur le véhicule #9',NULL,NULL,'2026-04-21 15:22:35');
/*!40000 ALTER TABLE `logs_activite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `notif_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT 'system',
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `icon` varchar(10) DEFAULT '?',
  `is_read` tinyint(1) DEFAULT 0,
  `target_role` varchar(20) DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`notif_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(2,2,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(3,3,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(4,4,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(5,5,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(6,6,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(7,7,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(8,8,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(9,9,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(10,10,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(11,11,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(12,12,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',1,'user','2026-03-26 00:34:34'),(13,13,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',0,'user','2026-03-26 00:34:34'),(14,14,'system','Bienvenue!','Les notifications sont maintenant activées sur votre compte.','🎉',1,'user','2026-03-26 00:34:34'),(15,NULL,'system','Système de notifications activé','Le système de notifications est maintenant opérationnel.','🛡️',1,'admin','2026-03-26 00:34:34'),(16,NULL,'profile','Profil mis à jour','Med Taha a modifié son profil','👤',1,'admin','2026-03-26 00:41:06'),(17,NULL,'profile','Profil mis à jour','Med Taha a modifié son profil','👤',1,'admin','2026-03-26 00:41:22'),(18,12,'expense','Dépense enregistrée','100 MAD - Carburant (transport 1 MErcedes)','💰',1,'user','2026-04-21 15:35:14'),(19,NULL,'expense','Nouvelle opération','Karim El Fassi: 100 MAD - Carburant','📊',1,'admin','2026-04-21 15:35:14'),(20,12,'expense','Dépense enregistrée','1000.03 MAD - Assurance (transport 1 MErcedes)','💰',1,'user','2026-04-21 16:22:35'),(21,NULL,'expense','Nouvelle opération','Karim El Fassi: 1000.03 MAD - Assurance','📊',1,'admin','2026-04-21 16:22:35');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `operations`
--

DROP TABLE IF EXISTS `operations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `operations` (
  `operation_id` int(11) NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `devise` varchar(3) DEFAULT 'MAD',
  `kilometrage` int(11) DEFAULT NULL,
  `date_operation` date NOT NULL,
  `notes` text DEFAULT NULL,
  `facture` varchar(255) DEFAULT NULL,
  `lieu` varchar(100) DEFAULT NULL,
  `statut` enum('validé','en_attente','annulé') DEFAULT 'validé',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modification` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`operation_id`),
  KEY `idx_vehicle_id` (`vehicle_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_date_operation` (`date_operation`),
  KEY `idx_type_id` (`type_id`),
  KEY `idx_statut` (`statut`),
  KEY `idx_operations_date_statut` (`date_operation`,`statut`),
  CONSTRAINT `operations_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE,
  CONSTRAINT `operations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `operations_ibfk_3` FOREIGN KEY (`type_id`) REFERENCES `types_operations` (`type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `operations`
--

LOCK TABLES `operations` WRITE;
/*!40000 ALTER TABLE `operations` DISABLE KEYS */;
INSERT INTO `operations` VALUES (1,1,2,1,450.00,'MAD',45230,'2024-12-25','Plein d\'essence à la station Total',NULL,NULL,'validé','2026-02-28 15:27:28','2026-02-28 15:27:28'),(2,1,2,2,800.00,'MAD',44800,'2024-12-18','Vidange moteur + filtre',NULL,NULL,'validé','2026-02-28 15:27:28','2026-02-28 15:27:28'),(3,1,2,4,50.00,'MAD',NULL,'2024-12-15','Parking centre commercial',NULL,NULL,'validé','2026-02-28 15:27:28','2026-02-28 15:27:28'),(4,1,2,1,420.00,'MAD',44450,'2024-12-10','Plein d\'essence',NULL,NULL,'validé','2026-02-28 15:27:28','2026-02-28 15:27:28'),(5,1,2,8,2400.00,'MAD',44200,'2024-12-05','Changement des 4 pneus Michelin',NULL,NULL,'validé','2026-02-28 15:27:28','2026-02-28 15:27:28'),(6,8,7,5,10000.00,'MAD',45000,'2026-03-02','',NULL,NULL,'validé','2026-03-02 11:27:05','2026-03-02 11:27:05'),(7,8,7,7,300.00,'MAD',0,'2026-03-09','trop belle ',NULL,NULL,'validé','2026-03-09 10:00:33','2026-03-09 10:00:33'),(8,8,7,6,100.00,'MAD',0,'2026-03-09','casa to marrakech',NULL,NULL,'validé','2026-03-09 10:01:10','2026-03-09 10:01:10'),(9,8,7,8,5000.00,'MAD',0,'2026-03-09','michlen',NULL,NULL,'validé','2026-03-09 10:01:40','2026-03-09 10:01:40'),(10,8,7,2,1000.00,'MAD',130000,'2026-03-09','',NULL,NULL,'validé','2026-03-09 10:02:30','2026-03-09 10:02:30'),(11,8,7,4,20.00,'MAD',0,'2026-03-09','agdal',NULL,NULL,'validé','2026-03-09 12:23:50','2026-03-09 12:23:50'),(12,12,12,7,300.00,'MAD',15000,'2026-03-15','nqiya ',NULL,NULL,'validé','2026-03-15 15:42:26','2026-03-15 15:42:26'),(13,10,12,5,5000.00,'MAD',90000,'2026-03-15','tout risque',NULL,NULL,'validé','2026-03-15 15:43:04','2026-03-15 15:43:04'),(14,9,12,5,500.00,'MAD',95000,'2026-03-15','',NULL,NULL,'validé','2026-03-15 15:48:15','2026-03-15 15:48:15'),(15,11,12,3,9000.00,'MAD',0,'2026-03-15','carenage',NULL,NULL,'validé','2026-03-15 16:08:53','2026-03-15 16:08:53'),(16,9,12,1,100.00,'MAD',0,'2026-04-21','mazot',NULL,NULL,'validé','2026-04-21 14:35:14','2026-04-21 14:35:14'),(17,9,12,5,1000.03,'MAD',90000,'2026-04-24','',NULL,NULL,'validé','2026-04-21 15:22:35','2026-04-21 15:22:35');
/*!40000 ALTER TABLE `operations` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `tr_log_operation` AFTER INSERT ON `operations` FOR EACH ROW BEGIN
    DECLARE v_type VARCHAR(50);
    SELECT nom_type INTO v_type FROM types_operations WHERE type_id = NEW.type_id;
    
    INSERT INTO logs_activite (user_id, action, description)
    VALUES (NEW.user_id, 'Nouvelle opération', 
            CONCAT('Opération créée: ', NEW.montant, ' MAD - ', v_type));
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `rappels`
--

DROP TABLE IF EXISTS `rappels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rappels` (
  `rappel_id` int(11) NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `type_rappel` enum('kilometrage','date','les_deux') NOT NULL,
  `kilometrage_cible` int(11) DEFAULT NULL,
  `date_cible` date DEFAULT NULL,
  `statut` enum('actif','complété','annulé') DEFAULT 'actif',
  `priorite` enum('basse','moyenne','haute') DEFAULT 'moyenne',
  `notification_envoyee` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`rappel_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_vehicle_id` (`vehicle_id`),
  KEY `idx_statut` (`statut`),
  KEY `idx_date_cible` (`date_cible`),
  CONSTRAINT `rappels_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`vehicle_id`) ON DELETE CASCADE,
  CONSTRAINT `rappels_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rappels`
--

LOCK TABLES `rappels` WRITE;
/*!40000 ALTER TABLE `rappels` DISABLE KEYS */;
INSERT INTO `rappels` VALUES (1,9,12,'VIDANGE','','les_deux',90000,'2026-04-23','complété','haute',0,'2026-04-21 16:12:23'),(2,12,12,'assurance','lkhlass','date',NULL,'2026-04-23','complété','moyenne',0,'2026-04-22 08:09:57'),(3,12,12,'VIDANGE','pour que le moteur reste porpre','date',140000,'2026-04-30','actif','haute',0,'2026-04-27 11:53:13');
/*!40000 ALTER TABLE `rappels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subscriptions` (
  `subscription_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `plan_type` enum('mensuel','annuel','entreprise') NOT NULL,
  `statut` enum('active','cancelled','expired','past_due') DEFAULT 'active',
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`subscription_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
INSERT INTO `subscriptions` VALUES (1,12,'entreprise','active','2026-03-15','2027-03-15','2026-03-15 15:17:03');
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `types_operations`
--

DROP TABLE IF EXISTS `types_operations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `types_operations` (
  `type_id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `icone` varchar(10) DEFAULT NULL,
  `couleur` varchar(7) DEFAULT NULL,
  PRIMARY KEY (`type_id`),
  UNIQUE KEY `nom_type` (`nom_type`),
  KEY `idx_nom_type` (`nom_type`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `types_operations`
--

LOCK TABLES `types_operations` WRITE;
/*!40000 ALTER TABLE `types_operations` DISABLE KEYS */;
INSERT INTO `types_operations` VALUES (1,'Carburant','Pleins d\'essence ou diesel','⛽','#FF6B35'),(2,'Entretien','Révisions et maintenances régulières','🔧','#088395'),(3,'Réparation','Réparations et pannes','🔨','#FF6B6B'),(4,'Parking','Frais de stationnement','🅿️','#FFB26B'),(5,'Assurance','Paiements d\'assurance','🛡️','#0A4D68'),(6,'Péage','Frais d\'autoroute','🚧','#6C757D'),(7,'Lavage','Nettoyage du véhicule','🚿','#05BFDB'),(8,'Pneus','Achat et changement de pneus','🛞','#1C2833'),(9,'Contrôle technique','Visite technique obligatoire','📋','#088395'),(10,'Autre','Autres dépenses','📝','#6C757D');
/*!40000 ALTER TABLE `types_operations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `nom_complet` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `ville` varchar(50) DEFAULT NULL,
  `pays` varchar(50) DEFAULT 'Maroc',
  `role` enum('user','admin') DEFAULT 'user',
  `statut` enum('actif','inactif','suspendu') DEFAULT 'actif',
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `derniere_connexion` timestamp NULL DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `account_type` enum('particulier','entreprise') NOT NULL DEFAULT 'particulier',
  `nom_entreprise` varchar(255) DEFAULT NULL,
  `ice_entreprise` varchar(50) DEFAULT NULL,
  `adresse_entreprise` text DEFAULT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `photo_url` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_statut` (`statut`),
  KEY `idx_role` (`role`),
  KEY `idx_google_id` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Mohammed Admin','admin@carmaintenance.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',NULL,'Rabat','Maroc','admin','actif','2026-02-28 15:27:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(2,'Mohammed El Amrani','mohammed@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','+212 6 12 34 56 78','Rabat','Maroc','user','actif','2026-02-28 15:27:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(3,'Fatima Zahra','fatima@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','+212 6 11 22 33 44','Casablanca','Maroc','user','actif','2026-02-28 15:27:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(4,'Rania Elmrabet','Raniael67@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','+212 6 55 66 77 88','Fès','Maroc','user','actif','2026-02-28 15:27:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(5,'Anvs Oumass','Anvs55@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','+212 6 99 88 77 66','Marrakech','Maroc','user','actif','2026-02-28 15:27:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(6,'leo messi','messi@gmail.com','$2y$10$Wp6yetQWs6n7pldxH8V22.TjxIl/d0g0son9oshKsPsbHtbLLje6a','0752909878','Salé','Maroc','user','actif','2026-02-28 16:36:04','2026-03-01 15:55:30','uploads/avatars/avatar_6_1772298025.webp','particulier',NULL,NULL,NULL,NULL,NULL),(7,'anas ezzakri','test2@gmail.com','$2y$10$hEzo/e/OkJvqxSS3QnPpyu/gekwMYmGUGLnPscJ7JZSMp97I/Y5DC','0630332731','Rabat','Maroc','user','actif','2026-03-01 15:55:57','2026-05-10 15:28:07','uploads/avatars/avatar_7_1772451122.png','particulier',NULL,NULL,NULL,NULL,NULL),(8,'compte admin','admin2@carmaintenance.com','admin123','0630332731','Rabat','Maroc','admin','actif','2026-03-01 16:05:07','2026-05-16 14:17:30','uploads/avatars/avatar_8_1773055815.png','particulier',NULL,NULL,NULL,NULL,NULL),(9,'Test User','test@example.com','$2y$10$gDTfnMYcJjlsS4Z15CGr9e5ryVY3bGKacCIL8r9nOD3fL6shXvFbS',NULL,NULL,'Maroc','user','actif','2026-03-09 10:20:12','2026-03-09 10:20:25',NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(10,'Ahmed Benani','ahmed.benani@fleetmanager.ma','$2y$10$AaVRf3IdweWtXyxdTTgwretFQmrgdXBQUhGKVY70ezqtKTycnnS9C',NULL,NULL,'Maroc','user','actif','2026-03-15 15:03:06',NULL,NULL,'entreprise','FleetManager Maroc SARL','001567890000012','45 Boulevard Zerktouni, Casablanca',NULL,NULL),(11,'Ahmed Benani','benani@gmail.com','$2y$10$CAuOsAPGEe7FhkyxncDUZeZEAGrLedMDKHkRWUVqG3VdG9ZeGc3.W',NULL,NULL,'Maroc','user','actif','2026-03-15 15:13:20','2026-03-15 15:13:34',NULL,'entreprise','FleetManager Maroc SARL','001567890000012','45 Boulevard Zerktouni, Casablanca',NULL,NULL),(12,'Karim El Fassi','entreprise.test@cartune.ma','$2y$10$6fL1u9l7RDL3fOldQedL6eWYYXOn2MUFQjR3/S1xUYO6QTfSch1ze','0666497890','casablanca','Maroc','user','actif','2026-03-15 15:17:03','2026-05-16 14:35:58',NULL,'entreprise','AutoFleet Maroc SARL','001234567000089','123 Boulevard Mohammed V, Casablanca',NULL,NULL),(13,'Test User','testfleet1@gmail.com','$2y$10$sk3yGS5.stAvBsJVZGH.FeeudfRtOf8Tbhth3uvQ/DhSmBAP8npcq',NULL,NULL,'Maroc','user','actif','2026-03-23 21:38:21','2026-03-23 21:38:33',NULL,'entreprise','Test Fleet','123456789012345','Test Street 1, Casablanca',NULL,NULL),(14,'Med Taha','taha@gmail.com','$2y$10$4z3GFwBe8P.EW59GvXqyoOrulyZhqqSA9CqU2l2XpTNcBQy5AeZGG','','','Maroc','user','actif','2026-03-25 23:06:17','2026-03-25 23:40:23','uploads/avatars/avatar_14_1774482082.jpg','particulier',NULL,NULL,NULL,NULL,NULL),(15,'Admin User','admin@admin.com','$2y$10$8nsKaR6hGfzJZzWtnt1U7OxF48eC3GJJ0WT/Iy5akGZHT2N/cnNqi',NULL,NULL,'Maroc','user','actif','2026-03-25 23:37:26',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(16,'Verifier User','verifier@test.com','$2y$10$Ty1CkuoT1ljVYTQG8Ue6o.EcWk17tG2MRjNZ1U/kwFkWy6i/hzXfS',NULL,NULL,'Maroc','user','actif','2026-03-25 23:38:28',NULL,NULL,'particulier',NULL,NULL,NULL,NULL,NULL),(17,'anas_ez','anas.ezzakri03@gmail.com','$2y$10$.cYHhsr0UGXj6PXgRI7Xz.L2WbOJGoJ9uDaIX1AudmAIJnel.YtcO',NULL,NULL,'Maroc','user','actif','2026-05-10 15:29:16','2026-05-10 15:36:47',NULL,'particulier',NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vehicles` (
  `vehicle_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `marque` varchar(50) NOT NULL,
  `modele` varchar(50) NOT NULL,
  `annee` year(4) NOT NULL,
  `immatriculation` varchar(20) NOT NULL,
  `type_carburant` enum('Essence','Diesel','Hybride','Électrique','GPL') NOT NULL,
  `couleur` varchar(30) DEFAULT NULL,
  `kilometrage_actuel` int(11) DEFAULT 0,
  `consommation_moyenne` decimal(4,2) DEFAULT NULL,
  `date_acquisition` date DEFAULT NULL,
  `numero_chassis` varchar(50) DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modification` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` enum('actif','vendu','archivé') DEFAULT 'actif',
  `photo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`vehicle_id`),
  UNIQUE KEY `immatriculation` (`immatriculation`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_immatriculation` (`immatriculation`),
  KEY `idx_statut` (`statut`),
  KEY `idx_vehicles_user_statut` (`user_id`,`statut`),
  CONSTRAINT `vehicles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,2,'Toyota','Corolla',2020,'12345-A-67','Essence','Blanc',45230,12.50,'2020-03-15',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(2,2,'Renault','Clio',2019,'67890-B-12','Diesel','Gris',38500,10.20,'2019-06-20',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(3,3,'Dacia','Duster',2021,'11111-C-22','Diesel','Noir',22000,11.80,'2021-01-10',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(4,4,'BMW','X5',2022,'22222-D-33','Hybride','Bleu',15000,9.50,'2022-05-01',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(5,4,'Mercedes','Classe A',2020,'33333-E-44','Essence','Rouge',30000,13.00,'2020-08-15',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(6,5,'Peugeot','208',2023,'44444-F-55','Essence','Blanc',5000,11.50,'2023-02-01',NULL,'2026-02-28 15:27:28','2026-02-28 15:27:28','actif',NULL),(7,6,'MCLAREN','SUPER EDITION 2099',2099,'99999-Z-2','GPL',NULL,9999,NULL,NULL,NULL,'2026-02-28 16:37:42','2026-02-28 17:01:25','actif','uploads/vehicles/vehicle_6_1772298085.jpg'),(8,7,'Mercedes','E63S',2018,'14266-A-4','Essence',NULL,130000,NULL,NULL,NULL,'2026-03-02 11:26:07','2026-03-09 10:02:30','actif','uploads/vehicles/vehicle_7_1772450767.jpg'),(9,12,'transport 1','MErcedes',2022,'A-14-23465','Diesel',NULL,95000,NULL,NULL,NULL,'2026-03-15 15:32:39','2026-03-15 15:48:15','actif',NULL),(10,12,'transport 2','MErcedes',2025,'A-14-234999','Diesel',NULL,90000,NULL,NULL,NULL,'2026-03-15 15:33:30','2026-03-15 15:43:04','actif',NULL),(11,12,'transport 3','MErcedes',2023,'A-14-234433','Diesel',NULL,120000,NULL,NULL,NULL,'2026-03-15 15:34:32','2026-03-15 15:34:32','actif',NULL),(12,12,'Toyota','Hilux',2023,'54321-B-12','Essence',NULL,35000,NULL,NULL,NULL,'2026-03-15 15:41:06','2026-03-15 15:41:06','actif',NULL),(13,12,'Mercedes','Sprinter',2022,'67890-C-34','Essence',NULL,85000,NULL,NULL,NULL,'2026-03-15 15:41:40','2026-03-15 15:41:40','actif',NULL);
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `tr_log_ajout_vehicule` AFTER INSERT ON `vehicles` FOR EACH ROW BEGIN
    INSERT INTO logs_activite (user_id, action, description)
    VALUES (NEW.user_id, 'Ajout véhicule', 
            CONCAT('Nouveau véhicule ajouté: ', NEW.marque, ' ', NEW.modele, ' (', NEW.immatriculation, ')'));
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Temporary table structure for view `vue_depenses_mensuelles`
--

DROP TABLE IF EXISTS `vue_depenses_mensuelles`;
/*!50001 DROP VIEW IF EXISTS `vue_depenses_mensuelles`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vue_depenses_mensuelles` AS SELECT
 1 AS `user_id`,
  1 AS `nom_complet`,
  1 AS `annee`,
  1 AS `mois`,
  1 AS `total_mois`,
  1 AS `nombre_operations` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vue_rappels_actifs`
--

DROP TABLE IF EXISTS `vue_rappels_actifs`;
/*!50001 DROP VIEW IF EXISTS `vue_rappels_actifs`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vue_rappels_actifs` AS SELECT
 1 AS `rappel_id`,
  1 AS `nom_complet`,
  1 AS `marque`,
  1 AS `modele`,
  1 AS `titre`,
  1 AS `date_cible`,
  1 AS `kilometrage_cible`,
  1 AS `kilometrage_actuel`,
  1 AS `jours_restants` */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vue_stats_vehicules`
--

DROP TABLE IF EXISTS `vue_stats_vehicules`;
/*!50001 DROP VIEW IF EXISTS `vue_stats_vehicules`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE VIEW `vue_stats_vehicules` AS SELECT
 1 AS `vehicle_id`,
  1 AS `marque`,
  1 AS `modele`,
  1 AS `immatriculation`,
  1 AS `nombre_operations`,
  1 AS `total_depenses`,
  1 AS `depense_moyenne`,
  1 AS `derniere_operation` */;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'carmaintenance_database'
--

--
-- Dumping routines for database 'carmaintenance_database'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_depenses_vehicule` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_depenses_vehicule`(IN `p_vehicle_id` INT)
BEGIN
    SELECT 
        t.nom_type,
        COUNT(o.operation_id) as nombre,
        SUM(o.montant) as total,
        AVG(o.montant) as moyenne
    FROM operations o
    JOIN types_operations t ON o.type_id = t.type_id
    WHERE o.vehicle_id = p_vehicle_id AND o.statut = 'validé'
    GROUP BY t.nom_type
    ORDER BY total DESC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_recap_utilisateur` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_recap_utilisateur`(IN `p_user_id` INT)
BEGIN
    SELECT 
        COUNT(DISTINCT v.vehicle_id) as nombre_vehicules,
        COUNT(o.operation_id) as nombre_operations,
        COALESCE(SUM(o.montant), 0) as total_depenses,
        COALESCE(AVG(o.montant), 0) as depense_moyenne
    FROM users u
    LEFT JOIN vehicles v ON u.user_id = v.user_id AND v.statut = 'actif'
    LEFT JOIN operations o ON v.vehicle_id = o.vehicle_id AND o.statut = 'validé'
    WHERE u.user_id = p_user_id;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Current Database: `carmaintenance_database`
--

USE `carmaintenance_database`;

--
-- Final view structure for view `vue_depenses_mensuelles`
--

/*!50001 DROP VIEW IF EXISTS `vue_depenses_mensuelles`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vue_depenses_mensuelles` AS select `u`.`user_id` AS `user_id`,`u`.`nom_complet` AS `nom_complet`,year(`o`.`date_operation`) AS `annee`,month(`o`.`date_operation`) AS `mois`,sum(`o`.`montant`) AS `total_mois`,count(`o`.`operation_id`) AS `nombre_operations` from (`users` `u` join `operations` `o` on(`u`.`user_id` = `o`.`user_id`)) group by `u`.`user_id`,year(`o`.`date_operation`),month(`o`.`date_operation`) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vue_rappels_actifs`
--

/*!50001 DROP VIEW IF EXISTS `vue_rappels_actifs`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vue_rappels_actifs` AS select `r`.`rappel_id` AS `rappel_id`,`u`.`nom_complet` AS `nom_complet`,`v`.`marque` AS `marque`,`v`.`modele` AS `modele`,`r`.`titre` AS `titre`,`r`.`date_cible` AS `date_cible`,`r`.`kilometrage_cible` AS `kilometrage_cible`,`v`.`kilometrage_actuel` AS `kilometrage_actuel`,case when `r`.`type_rappel` = 'date' then to_days(`r`.`date_cible`) - to_days(curdate()) when `r`.`type_rappel` = 'kilometrage' then `r`.`kilometrage_cible` - `v`.`kilometrage_actuel` else least(to_days(`r`.`date_cible`) - to_days(curdate()),`r`.`kilometrage_cible` - `v`.`kilometrage_actuel`) end AS `jours_restants` from ((`rappels` `r` join `users` `u` on(`r`.`user_id` = `u`.`user_id`)) join `vehicles` `v` on(`r`.`vehicle_id` = `v`.`vehicle_id`)) where `r`.`statut` = 'actif' */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vue_stats_vehicules`
--

/*!50001 DROP VIEW IF EXISTS `vue_stats_vehicules`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vue_stats_vehicules` AS select `v`.`vehicle_id` AS `vehicle_id`,`v`.`marque` AS `marque`,`v`.`modele` AS `modele`,`v`.`immatriculation` AS `immatriculation`,count(`o`.`operation_id`) AS `nombre_operations`,sum(`o`.`montant`) AS `total_depenses`,avg(`o`.`montant`) AS `depense_moyenne`,max(`o`.`date_operation`) AS `derniere_operation` from (`vehicles` `v` left join `operations` `o` on(`v`.`vehicle_id` = `o`.`vehicle_id`)) where `v`.`statut` = 'actif' group by `v`.`vehicle_id` */;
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

-- Dump completed on 2026-05-17 16:32:33
