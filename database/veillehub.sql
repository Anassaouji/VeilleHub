-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: veillehub
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Current Database: `veillehub`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `veillehub` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `veillehub`;

--
-- Table structure for table `apprenants`
--

DROP TABLE IF EXISTS `apprenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `apprenants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `classe` varchar(50) DEFAULT 'A1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `apprenants`
--

LOCK TABLES `apprenants` WRITE;
/*!40000 ALTER TABLE `apprenants` DISABLE KEYS */;
INSERT INTO `apprenants` VALUES (6,'Mansouri','Yassine','yassine.mansouri@example.com','A1'),(7,'Naciri','Aya','aya.naciri@example.com','A1'),(8,'Chafai','Mehdi','mehdi.chafai@example.com','A1'),(9,'Bouzid','Oumaima','oumaima.bouzid@example.com','A1'),(10,'Karimi','Amine','amine.karimi@example.com','A1'),(11,'Rami','Hajar','hajar.rami@example.com','A1'),(12,'Sabri','Zakaria','zakaria.sabri@example.com','A1'),(13,'ana','AO','an@mail.ma','A1');
/*!40000 ALTER TABLE `apprenants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `formateurs`
--

DROP TABLE IF EXISTS `formateurs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `formateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `formateurs`
--

LOCK TABLES `formateurs` WRITE;
/*!40000 ALTER TABLE `formateurs` DISABLE KEYS */;
INSERT INTO `formateurs` VALUES (1,'Amrani','Youssef','youssef.amrani@example.com'),(2,'Bennani','Salma','salma.bennani@example.com'),(3,'Idrissi','Omar','omar.idrissi@example.com');
/*!40000 ALTER TABLE `formateurs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `presentations`
--

DROP TABLE IF EXISTS `presentations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `presentations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `apprenant_id` int NOT NULL,
  `sujet_id` int NOT NULL,
  `date_presentation` date NOT NULL,
  `note` decimal(4,2) DEFAULT NULL,
  `feedback` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `apprenant_id` (`apprenant_id`,`sujet_id`),
  KEY `sujet_id` (`sujet_id`),
  CONSTRAINT `presentations_ibfk_1` FOREIGN KEY (`apprenant_id`) REFERENCES `apprenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `presentations_ibfk_2` FOREIGN KEY (`sujet_id`) REFERENCES `sujets` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `presentations_chk_1` CHECK ((`note` between 0 and 20))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presentations`
--

LOCK TABLES `presentations` WRITE;
/*!40000 ALTER TABLE `presentations` DISABLE KEYS */;
INSERT INTO `presentations` VALUES (10,10,2,'2026-12-14',17.00,'Bravo                       '),(16,6,1,'2026-12-31',14.12,'merci         '),(17,8,9,'2026-07-22',19.00,'Bravo les gas'),(20,10,9,'2026-07-20',NULL,NULL);
/*!40000 ALTER TABLE `presentations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sujets`
--

DROP TABLE IF EXISTS `sujets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sujets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(100) NOT NULL,
  `categorie` enum('front','back','bdd','outils','soft_skills') NOT NULL,
  `difficulte` int NOT NULL,
  `description` text,
  `date_creation` date DEFAULT (curdate()),
  `formateur_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `formateur_id` (`formateur_id`),
  CONSTRAINT `sujets_ibfk_1` FOREIGN KEY (`formateur_id`) REFERENCES `formateurs` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `sujets_chk_1` CHECK ((`difficulte` between 1 and 3))
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sujets`
--

LOCK TABLES `sujets` WRITE;
/*!40000 ALTER TABLE `sujets` DISABLE KEYS */;
INSERT INTO `sujets` VALUES (1,'Flexbox et CSS Grid','outils',2,'Les techniques de mise en page CSS','2026-12-21',2),(2,'JavaScript','front',3,'Manipulation dynamique du DOM','2026-12-21',3),(3,'Les Promises en JavaScript','front',3,'Gestion des opÃ©rations asynchrones','2026-12-21',1),(4,'PHP et PDO','back',2,'Connexion PHP Ã  une base de donnÃ©es','2026-12-21',2),(5,'Les API REST','back',3,'Principes et fonctionnement des API REST','2026-12-21',2),(6,'Les jointures SQL','bdd',2,'Comprendre INNER JOIN et LEFT JOIN','2026-12-21',2),(7,'Docker et les conteneurs','outils',2,'Introduction Ã  la conteneurisation','2026-12-21',3),(8,'Git et Git Flow','outils',1,'Gestion des versions et des branches','2026-12-21',3),(9,'La communication en Ã©quipe','soft_skills',1,'AmÃ©liorer la communication professionnelle','2026-12-21',3),(10,'Les transactions SQL','bdd',3,'Comprendre les transactions et les propriÃ©tÃ©s ACID','2026-12-21',2);
/*!40000 ALTER TABLE `sujets` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-25 16:22:34
