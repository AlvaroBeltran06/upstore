CREATE DATABASE  IF NOT EXISTS `upstore` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `upstore`;
-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: upstore
-- ------------------------------------------------------
-- Server version	8.4.0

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
-- Table structure for table `compras`
--

DROP TABLE IF EXISTS `compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras` (
  `id` int NOT NULL AUTO_INCREMENT,
  `folio` varchar(20) DEFAULT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `proveedor_id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `total_compra` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `folio` (`folio`),
  KEY `proveedor_id` (`proveedor_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`),
  CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras`
--

LOCK TABLES `compras` WRITE;
/*!40000 ALTER TABLE `compras` DISABLE KEYS */;
/*!40000 ALTER TABLE `compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compras_detalle`
--

DROP TABLE IF EXISTS `compras_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras_detalle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `compra_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `compra_id` (`compra_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `compras_detalle_ibfk_1` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`),
  CONSTRAINT `compras_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras_detalle`
--

LOCK TABLES `compras_detalle` WRITE;
/*!40000 ALTER TABLE `compras_detalle` DISABLE KEYS */;
/*!40000 ALTER TABLE `compras_detalle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `devoluciones`
--

DROP TABLE IF EXISTS `devoluciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `devoluciones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `venta_id` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` int NOT NULL,
  `total_devuelto` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_id` (`venta_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `devoluciones_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`),
  CONSTRAINT `devoluciones_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devoluciones`
--

LOCK TABLES `devoluciones` WRITE;
/*!40000 ALTER TABLE `devoluciones` DISABLE KEYS */;
INSERT INTO `devoluciones` VALUES (1,4,'2025-12-02 20:32:03',2,116.00),(2,9,'2025-12-04 17:06:35',2,25.00),(3,9,'2025-12-04 17:07:48',2,25.00),(4,9,'2025-12-04 17:08:06',2,25.00),(5,4,'2025-12-04 17:12:42',2,116.00),(6,8,'2025-12-04 17:15:44',2,173.00),(7,3,'2025-12-04 17:19:59',2,44.00),(8,3,'2025-12-04 17:21:24',2,66.00),(9,2,'2025-12-04 17:22:44',2,44.00),(10,11,'2025-12-04 17:34:59',2,22.00),(11,7,'2025-12-04 18:53:51',6,22.00),(12,5,'2025-12-04 19:00:00',6,20.00),(13,1,'2025-12-04 19:30:43',2,22.00),(14,6,'2025-12-04 21:34:40',2,20.00);
/*!40000 ALTER TABLE `devoluciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `devoluciones_detalle`
--

DROP TABLE IF EXISTS `devoluciones_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `devoluciones_detalle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `devolucion_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `devolucion_id` (`devolucion_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `devoluciones_detalle_ibfk_1` FOREIGN KEY (`devolucion_id`) REFERENCES `devoluciones` (`id`),
  CONSTRAINT `devoluciones_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `devoluciones_detalle`
--

LOCK TABLES `devoluciones_detalle` WRITE;
/*!40000 ALTER TABLE `devoluciones_detalle` DISABLE KEYS */;
INSERT INTO `devoluciones_detalle` VALUES (1,7,2,2,22.00,44.00),(2,8,2,3,22.00,66.00),(3,9,2,2,22.00,44.00),(4,10,10,1,22.00,22.00),(5,11,2,1,22.00,22.00),(6,12,5,1,20.00,20.00),(7,13,2,1,22.00,22.00),(8,14,5,1,20.00,20.00);
/*!40000 ALTER TABLE `devoluciones_detalle` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `existencias`
--

DROP TABLE IF EXISTS `existencias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `existencias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `producto_id` int NOT NULL,
  `cantidad` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `producto_id` (`producto_id`),
  CONSTRAINT `existencias_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `existencias`
--

LOCK TABLES `existencias` WRITE;
/*!40000 ALTER TABLE `existencias` DISABLE KEYS */;
INSERT INTO `existencias` VALUES (3,2,12),(5,4,5),(6,5,1),(7,6,10),(8,7,5),(9,8,10),(10,9,8),(11,10,3),(12,11,3),(13,12,7),(14,13,4),(15,14,3),(16,15,38);
/*!40000 ALTER TABLE `existencias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio_compra` decimal(10,2) NOT NULL DEFAULT '0.00',
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  UNIQUE KEY `codigo_2` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (2,'123456789','Sabritas Original','sabritas originales con sal',18.00,22.00,'product-images/1764730080_sabritas.webp',1),(4,'987654321','Emperador de chocolate','',20.00,25.00,'product-images/1764731285_emperador-chocolate.webp',1),(5,'7501030427506','Tartas Mix','',13.00,20.00,'',1),(6,'7506129435103','Libreta ','Libreta de Raya',20.00,45.00,'',1),(7,'782353174163','Lib Gloss ','Brillo labial ',50.00,80.00,'',1),(8,'7501428724026','Marcador Rojo','Marcador pintarron ',18.00,30.00,'',1),(9,'78924338','Rexona','Desodorante Rexona',60.00,80.00,'',1),(10,'777666','Galletas maria','',15.00,22.00,'',1),(11,'12346','Maruchan','',10.00,18.00,NULL,1),(12,'145651','Cocacola','',15.00,22.00,NULL,1),(13,'2518952','Fanta de Fresa','',15.00,22.00,NULL,1),(14,'1820136871','Leche LALA','',25.00,33.00,NULL,1),(15,'1028627191918','Cigarros','',5.00,10.00,NULL,1);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `proveedores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `empresa` varchar(100) NOT NULL,
  `contacto` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proveedores`
--

LOCK TABLES `proveedores` WRITE;
/*!40000 ALTER TABLE `proveedores` DISABLE KEYS */;
INSERT INTO `proveedores` VALUES (1,'Proveedor General','Sin contacto',NULL,NULL);
/*!40000 ALTER TABLE `proveedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `contraseña` varchar(255) DEFAULT NULL,
  `rol` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (2,'Eduardo Toledo','jetvjjtv@gmail.com','$2y$10$Zk3/lb5Bi/jxjd7n6JBliuQ6biaKEIUU/h86/4b6stn0E3iZhDlIO','admin',NULL),(6,'Alvaro Beltran Cañedo','Alvaro@gmail.com','$2y$10$YcCnHET4tDTAZurxbTwAzumhgjXwsDAiVbBKVpZEGH9Gb1dzlL.l.','vendedor',NULL),(8,'Maria Lopez','Maria@gmail.com','$2y$10$ZnHH/WVhY37IFh7gIap2Au2J0eVYoH3mfg/zvG79PHlGF0DjKSzYm','vendedor','user-photo/1764723945_ejemplo9.jfif'),(9,'Paulina Guevara','Paulina@gmail.com','$2y$10$gsaeeCvfm7tbNM1Ok9zuF.raINHXhXOUWDmL8ta9zBxZ4Oh.zBn8q','vendedor',NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ventas`
--

DROP TABLE IF EXISTS `ventas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ventas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `folio` varchar(20) DEFAULT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  `usuario_id` int NOT NULL,
  `estado` enum('COMPLETADA','DEVOLUCION','PARCIAL') DEFAULT 'COMPLETADA',
  PRIMARY KEY (`id`),
  UNIQUE KEY `folio` (`folio`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventas`
--

LOCK TABLES `ventas` WRITE;
/*!40000 ALTER TABLE `ventas` DISABLE KEYS */;
INSERT INTO `ventas` VALUES (1,'V-20251203-031649','2025-12-02 19:16:49',22.00,2,'DEVOLUCION'),(2,'V-20251203-032349','2025-12-02 19:23:49',88.00,2,'PARCIAL'),(3,'V-20251203-032418','2025-12-02 19:24:18',110.00,2,'DEVOLUCION'),(4,'V-20251203-041543','2025-12-02 20:15:43',116.00,2,'DEVOLUCION'),(5,'V-20251203-175430','2025-12-03 09:54:30',20.00,2,'DEVOLUCION'),(6,'V-20251203-180645','2025-12-03 10:06:45',20.00,2,'DEVOLUCION'),(7,'V-20251203-180844','2025-12-03 10:08:44',22.00,2,'DEVOLUCION'),(8,'V-20251203-184257','2025-12-03 10:42:57',173.00,2,'DEVOLUCION'),(9,'V-20251203-185015','2025-12-03 10:50:15',25.00,6,'DEVOLUCION'),(10,'V-20251205-013333','2025-12-04 17:33:33',91.00,2,'COMPLETADA'),(11,'V-20251205-013425','2025-12-04 17:34:25',111.00,2,'PARCIAL'),(12,'V-20251205-052705','2025-12-04 21:27:05',64.00,2,'COMPLETADA'),(13,'V-20251205-053338','2025-12-04 21:33:38',88.00,2,'COMPLETADA'),(14,'V-20251205-165454','2025-12-05 08:54:54',102.00,2,'COMPLETADA'),(15,'V-20251205-170845','2025-12-05 09:08:45',133.00,2,'COMPLETADA'),(16,'V-20251205-171435','2025-12-05 09:14:35',22.00,2,'COMPLETADA');
/*!40000 ALTER TABLE `ventas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ventas_detalle`
--

DROP TABLE IF EXISTS `ventas_detalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ventas_detalle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `venta_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  `cantidad_devuelta` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `venta_id` (`venta_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `ventas_detalle_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`),
  CONSTRAINT `ventas_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventas_detalle`
--

LOCK TABLES `ventas_detalle` WRITE;
/*!40000 ALTER TABLE `ventas_detalle` DISABLE KEYS */;
INSERT INTO `ventas_detalle` VALUES (1,1,2,1,22.00,22.00,1),(2,2,2,4,22.00,88.00,2),(3,3,2,5,22.00,110.00,5),(4,4,4,2,25.00,50.00,0),(5,4,2,3,22.00,66.00,0),(6,5,5,1,20.00,20.00,1),(7,6,5,1,20.00,20.00,1),(8,7,2,1,22.00,22.00,1),(9,8,9,1,45.00,45.00,0),(10,8,8,1,30.00,30.00,0),(11,8,7,1,80.00,80.00,0),(12,8,6,1,18.00,18.00,0),(13,9,4,1,25.00,25.00,0),(14,10,10,2,22.00,44.00,0),(15,10,4,1,25.00,25.00,0),(16,10,2,1,22.00,22.00,0),(17,11,2,2,22.00,44.00,0),(18,11,10,1,22.00,22.00,1),(19,11,9,1,45.00,45.00,0),(20,12,10,2,22.00,44.00,0),(21,12,5,1,20.00,20.00,0),(22,13,2,3,22.00,66.00,0),(23,13,12,1,22.00,22.00,0),(24,14,10,1,22.00,22.00,0),(25,14,9,1,80.00,80.00,0),(26,15,2,2,22.00,44.00,0),(27,15,4,1,25.00,25.00,0),(28,15,12,2,22.00,44.00,0),(29,15,15,2,10.00,20.00,0),(30,16,2,1,22.00,22.00,0);
/*!40000 ALTER TABLE `ventas_detalle` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-05 18:49:23
