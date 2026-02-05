-- MySQL dump 10.13  Distrib 8.0.44, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: symfony_tz
-- ------------------------------------------------------
-- Server version	8.4.8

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
-- Table structure for table `api_token`
--

DROP TABLE IF EXISTS `api_token`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_token` (
  `id` int NOT NULL AUTO_INCREMENT,
  `token` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `expired_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `IDX_7BA2F5EBA76ED395` (`user_id`),
  CONSTRAINT `FK_7BA2F5EBA76ED395` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_token`
--

LOCK TABLES `api_token` WRITE;
/*!40000 ALTER TABLE `api_token` DISABLE KEYS */;
INSERT INTO `api_token` VALUES (1,'83027e5dd0b13d5323b62cb2549d9055ce4c059afa699f2a9455b24fa988de45',1,'2026-03-05 15:46:37'),(2,'8396c07c702e22d577ecc5206056a338e26437ffd92aea505ac3b309c1faae8d',2,'2026-03-05 15:46:37'),(3,'21c4413e728f84b6875672054f153795d285298aee24354ac24753260d319dae',3,'2026-03-05 15:46:38'),(4,'511d11d309f78c70b1e2ca79e6d271923f2b87be720dc9f27dab46430bc4ce05',4,'2026-03-05 15:46:38'),(5,'4c5a076dcc5e1ee9d2b409e5dc9acd804b287d7fbfcf657b68589b7d9bb44a3e',5,'2026-03-05 15:46:38'),(6,'b034d8e8d7c6da4e1f0899a4a81927d5b92c8d9bad98b81ac4ab16a11cba59d4',6,'2026-03-05 15:46:39'),(7,'f19670e7c66389024ddf3eba1c6e12ae7a246aa8f0ee2572d154e1cf875e462d',7,'2026-03-05 15:46:39'),(8,'76891499da1eb3201e21e1c9edde43465ef6def3463ab754c33997425ca458f9',8,'2026-03-05 15:46:40'),(9,'367d3c3ab3523bd8f6054b4c3b17dff0f9a76e67edeb11c5aba8e7c0fc8d1c52',9,'2026-03-05 15:46:40'),(10,'69f03c9868926452f97dba8a31b7212876a47ec039cb3cecb42dcb5dc4ec5948',10,'2026-03-05 15:46:40');
/*!40000 ALTER TABLE `api_token` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctrine_migration_versions`
--

DROP TABLE IF EXISTS `doctrine_migration_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctrine_migration_versions`
--

LOCK TABLES `doctrine_migration_versions` WRITE;
/*!40000 ALTER TABLE `doctrine_migration_versions` DISABLE KEYS */;
INSERT INTO `doctrine_migration_versions` VALUES ('DoctrineMigrations\\Version20260203110841','2026-02-05 15:46:33',253),('DoctrineMigrations\\Version20260204130021','2026-02-05 15:46:33',105),('DoctrineMigrations\\Version20260204130747','2026-02-05 15:46:33',59);
/*!40000 ALTER TABLE `doctrine_migration_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role`
--

LOCK TABLES `role` WRITE;
/*!40000 ALTER TABLE `role` DISABLE KEYS */;
INSERT INTO `role` VALUES (1,'root','ROLE_ROOT'),(2,'user','ROLE_USER');
/*!40000 ALTER TABLE `role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role`
--

DROP TABLE IF EXISTS `user_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_role` (
  `user_id` int NOT NULL,
  `role_id` int NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `IDX_2DE8C6A3A76ED395` (`user_id`),
  KEY `IDX_2DE8C6A3D60322AC` (`role_id`),
  CONSTRAINT `FK_2DE8C6A3A76ED395` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_2DE8C6A3D60322AC` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role`
--

LOCK TABLES `user_role` WRITE;
/*!40000 ALTER TABLE `user_role` DISABLE KEYS */;
INSERT INTO `user_role` VALUES (1,1),(2,1),(3,1),(4,1),(5,1),(6,2),(7,2),(8,2),(9,2),(10,2);
/*!40000 ALTER TABLE `user_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'user1','33279888','$2y$13$AuZYFgBhnFhoQyrMkR4hI.EzhT.PPndOyFokPIyV.GK8aHfEs8DO.'),(2,'user2','41728207','$2y$13$kzzn9Nb5T/Dlx05MEcHI5eniSsu7nzaoubirZtWpNdiaj6p6MT8Xq'),(3,'user3','33503752','$2y$13$DPOOPQLSiuKnjPXIdHIxeeVxFvFPUqgI2T.0cMNtV3EpQ46U98BVG'),(4,'user4','10484675','$2y$13$MpC5mdaR6UZMtNTBCZ2DieZ7nL/EB0aPnRz4mwMdPMkNxGCarwfaS'),(5,'user5','60137502','$2y$13$.7.AG4YwTlOt1184Ng7Qt.aWBjORfMk3Mg5o5ntqDwRCS.efnhczO'),(6,'user6','75174259','$2y$13$1y0Ximv4ie8kchUSIPzw0OtSxl1u0XbKsje.mz4NoJvV2uuea4wy.'),(7,'user7','79821597','$2y$13$lV35xk15d/EWtys6VRkDTON2xQ.cojn9u2on619CNfy8vP21Ibu1e'),(8,'user8','69525659','$2y$13$4ZXed4RzndkzrUskTLhJv.cGBy3eWPzKFQvw9lITnDjF4pIyvtWNC'),(9,'user9','78093873','$2y$13$3X52nIPDyOz.7jKC/haKjOldpo/uWmJ0ISzqYE2mX1M3RbLJaOqpa'),(10,'user10','58991498','$2y$13$OOBrejXxhzscgfdwCFAM8uxePJJrYl34qV31Agt4LE9o5R9QQj2Zy');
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

-- Dump completed on 2026-02-05 17:47:11
