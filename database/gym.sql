-- MySQL dump 10.13  Distrib 5.7.24, for Win64 (x86_64)
--
-- Host: localhost    Database: gym
-- ------------------------------------------------------
-- Server version	5.7.24

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `gym`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `gym` /*!40100 DEFAULT CHARACTER SET utf8 */;

USE `gym`;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `class_name` varchar(250) NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `classes`
--

LOCK TABLES `classes` WRITE;
/*!40000 ALTER TABLE `classes` DISABLE KEYS */;
INSERT INTO `classes` VALUES (1,'fitblast','This class focuses on multiple stations dedicated to specific areas of the body (i.e., shoulders, core, glutes) giving you maximum burn in a short amount of time!'),(2,'ZUMBA','Zumba Fitness is a Latin-inspired cardio-dance workout that uses music and choreographed steps to form a fitness party atmosphere. While many of the types of dance and music featured in the program are Latin American inspired, classes can also contain everything from jazz to African beats to country to hip-hop and pop.'),(4,'HIIT & SLIM','Each exercise in each HIIT workout lasts only four minutes, but it’s likely to be one of the longest four minutes you’ve ever endured. HIIT is great to get a quick workout in if you’re short on time, you need to switch up your routine, or you want improve endurance and speed. Incorporate this type of workout into your fitness routine and produce results.'),(5,'YOGA','Yoga cultivates health and wellbeing (physical, emotional, mental and social) through the regular practice of a range of many different techniques, including postures and movement, breath awareness and breathing exercises, relaxation and concentration, self-inquiry and meditation. Yoga is an approach to life that values appropriate effort, based on balance and harmony, within each person and with each other.'),(6,'aaaaa','aaaaaaaa');
/*!40000 ALTER TABLE `classes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `routines`
--

DROP TABLE IF EXISTS `routines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `routines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exercises` text NOT NULL,
  `equipament` text NOT NULL,
  `sets` text NOT NULL,
  `reps` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `routines`
--

LOCK TABLES `routines` WRITE;
/*!40000 ALTER TABLE `routines` DISABLE KEYS */;
INSERT INTO `routines` VALUES (1,'dumbbell bench press','bench, dumbbells','3','8, 10, 12'),(2,'lat pulldown','adjustable cable machine, lat pulldown bar','3','8, 10, 12'),(4,'overhead dumbell press','dumbells','3','8, 10, 12'),(5,'Leg press','Leg press','3','8, 10, 12'),(6,'Lying leg curl','Lying leg curl','3','8, 10, 12'),(7,'Rope press down','Adjustable cable machine, rope attachment','3','8, 10, 12'),(8,'Barbell biceps curl','	\r\nBarbell','3','8, 10, 12'),(9,'Standing calf raise','	\r\nBox','3','8, 10, 12'),(10,'crunch','no equipament','5','20');
/*!40000 ALTER TABLE `routines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `routines_old`
--

DROP TABLE IF EXISTS `routines_old`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `routines_old` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `muscle_group` varchar(200) NOT NULL,
  `difficult` varchar(200) NOT NULL,
  `week_day` varchar(200) NOT NULL,
  `exercises` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `routines_old`
--

LOCK TABLES `routines_old` WRITE;
/*!40000 ALTER TABLE `routines_old` DISABLE KEYS */;
INSERT INTO `routines_old` VALUES (1,'chest and triceps','elementary','monday','push-ups 3x10;\r\ndumbbell bench press 3x10; \r\ndumbbell fly 3x12; \r\ntriceps dips 3x10; \r\noverhead dumbbell 3x10; '),(2,'back and biceps','elementary','tuesday','lat pulldown 3x12\r\nseated cable row 3x10\r\ndumbbell row 3x10\r\ndumbbell bicep curl 3x12\r\nhammer curl 3x10'),(4,'leg','elementary','wednesday','bodyweightsquat 3x15;\r\nleg press 3x12;\r\nlunges 3x10;\r\nleg curl 3x12'),(5,'sean hero','extreme hard','saturday','200 - pushups;\r\n400 - squats;\r\n1000 - abs;\r\n10km - running;');
/*!40000 ALTER TABLE `routines_old` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `time_table`
--

DROP TABLE IF EXISTS `time_table`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `time_table` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `time_table`
--

LOCK TABLES `time_table` WRITE;
/*!40000 ALTER TABLE `time_table` DISABLE KEYS */;
INSERT INTO `time_table` VALUES (7,'timetable_3.png');
/*!40000 ALTER TABLE `time_table` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_class`
--

DROP TABLE IF EXISTS `user_class`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_class` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `classid` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_class`
--

LOCK TABLES `user_class` WRITE;
/*!40000 ALTER TABLE `user_class` DISABLE KEYS */;
INSERT INTO `user_class` VALUES (1,5,2),(3,3,1),(4,6,1),(5,3,2),(6,3,3),(7,2,3),(8,4,2),(10,5,1),(11,5,3),(12,3,5),(13,8,2),(15,12,5),(16,14,1);
/*!40000 ALTER TABLE `user_class` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_routine`
--

DROP TABLE IF EXISTS `user_routine`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_routine` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userid` int(11) NOT NULL,
  `routineid` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_routine`
--

LOCK TABLES `user_routine` WRITE;
/*!40000 ALTER TABLE `user_routine` DISABLE KEYS */;
INSERT INTO `user_routine` VALUES (5,4,1),(9,15,1),(10,14,1),(11,15,2),(12,14,1),(13,14,1),(14,15,10);
/*!40000 ALTER TABLE `user_routine` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (13,'admin2','$2y$10$LIXkzAgUWviE2rnDdsfZNOJqzud9JleFJak9XH.5vYOi8xWMCHlX.','admin'),(14,'trainer1','$2y$10$if66IhUmjwUxHCAbWWQ7bu6utPq4U4tl0XTCjl5uayWEYJM0jiB/y','staff'),(15,'client','$2y$10$2v87pGKj7NBaYVGNHjqF9uuLpDDIj7gVWg51lczY9UAowAKqQIdCK','client');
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

-- Dump completed
