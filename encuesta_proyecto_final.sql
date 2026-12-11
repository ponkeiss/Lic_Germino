CREATE DATABASE  IF NOT EXISTS `encuesta` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `encuesta`;
-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: encuesta
-- ------------------------------------------------------
-- Server version	8.0.41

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
-- Table structure for table `administradores`
--

DROP TABLE IF EXISTS `administradores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `administradores` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(45) NOT NULL,
  `contrasena` varchar(225) NOT NULL,
  `imagen` varchar(225) DEFAULT '../img/gato_german.jpg',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administradores`
--

LOCK TABLES `administradores` WRITE;
/*!40000 ALTER TABLE `administradores` DISABLE KEYS */;
INSERT INTO `administradores` VALUES (1,'admin123','$2y$10$KFBg.qetVfJdj2xjqSP3K.V9BIEN9d7JsJIk.eV/wqP7bLSctYP5C','../img/gato_german.jpg');
/*!40000 ALTER TABLE `administradores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `aplicaciones`
--

DROP TABLE IF EXISTS `aplicaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `aplicaciones` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `zona_productiva` enum('productivo','no productivo') NOT NULL,
  `descripcion` text,
  `agregado` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aplicaciones`
--

LOCK TABLES `aplicaciones` WRITE;
/*!40000 ALTER TABLE `aplicaciones` DISABLE KEYS */;
INSERT INTO `aplicaciones` VALUES (1,'Instragram','no productivo','Una app de redes sociales',1),(2,'Duolingo','productivo','Una app para aprender idiomas',1),(3,'Epic game','no productivo','Una app para descargar juegos',1);
/*!40000 ALTER TABLE `aplicaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_encuesta`
--

DROP TABLE IF EXISTS `detalle_encuesta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalle_encuesta` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `encuesta_ID` int NOT NULL,
  `aplicaciones_ID` int NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `encuesta_ID` (`encuesta_ID`),
  KEY `aplicaciones_ID` (`aplicaciones_ID`),
  CONSTRAINT `detalle_encuesta_ibfk_1` FOREIGN KEY (`encuesta_ID`) REFERENCES `encuesta` (`ID`),
  CONSTRAINT `detalle_encuesta_ibfk_2` FOREIGN KEY (`aplicaciones_ID`) REFERENCES `aplicaciones` (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_encuesta`
--

LOCK TABLES `detalle_encuesta` WRITE;
/*!40000 ALTER TABLE `detalle_encuesta` DISABLE KEYS */;
/*!40000 ALTER TABLE `detalle_encuesta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `encuesta`
--

DROP TABLE IF EXISTS `encuesta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `encuesta` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `edad` tinyint NOT NULL,
  `sexo` enum('femenino','masculino') NOT NULL,
  `grado_escolar` enum('ninguno','secundaria','preparatoria','universidad') NOT NULL,
  `horas_general` tinyint NOT NULL,
  `cant_app_pro` tinyint NOT NULL,
  `cant_app_no_pro` tinyint NOT NULL,
  `edad_pri_tel` tinyint NOT NULL,
  `afecta_escuela` enum('si','medianamente','no','no aplica') NOT NULL,
  `sin_telefono` enum('mal','normal','bien') NOT NULL,
  `uso_telefono` enum('entretenimiento','estudio','trabajo') NOT NULL,
  `moderacion` enum('saludable','moderada','excesivo') NOT NULL,
  `uso_dormir` enum('si','a veces','no') NOT NULL,
  `afecta_dormir` enum('nada','poco','mucho') NOT NULL,
  `horas_produc` tinyint NOT NULL,
  `horas_no_produc` tinyint NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `encuesta`
--

LOCK TABLES `encuesta` WRITE;
/*!40000 ALTER TABLE `encuesta` DISABLE KEYS */;
/*!40000 ALTER TABLE `encuesta` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11 14:08:53
