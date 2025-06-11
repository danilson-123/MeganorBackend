-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: meganor
-- ------------------------------------------------------
-- Server version	8.0.40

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
-- Table structure for table `auth_assignment`
--

DROP TABLE IF EXISTS `auth_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_assignment` (
  `item_name` varchar(64) NOT NULL,
  `user_id` varchar(64) NOT NULL,
  `created_at` int DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`),
  CONSTRAINT `auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_assignment`
--

LOCK TABLES `auth_assignment` WRITE;
/*!40000 ALTER TABLE `auth_assignment` DISABLE KEYS */;
INSERT INTO `auth_assignment` VALUES ('cliente','cliente_1',1749492755),('cliente','cliente_17',1748948539),('cliente','cliente_18',1749034206),('cliente','cliente_19',1749034692),('cliente','cliente_7',1748939227),('cliente_profissional','7',1748960944),('cliente_profissional','cliente_20',1749051187),('cliente_profissional','cliente_24',1749473071),('cliente_profissional','cliente_profissional_17',1748957927),('cliente_profissional','cliente_profissional_20',1749035888),('cliente_profissional','cliente_profissional_7',1748963204),('gerente','2',1748961490),('gerente','gerente_2',1749475486),('secretario','secretario_1',1749492259);
/*!40000 ALTER TABLE `auth_assignment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item`
--

DROP TABLE IF EXISTS `auth_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item` (
  `name` varchar(64) NOT NULL,
  `type` int NOT NULL,
  `description` text,
  `rule_name` varchar(64) DEFAULT NULL,
  `data` blob,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `rule_name` (`rule_name`),
  CONSTRAINT `auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item`
--

LOCK TABLES `auth_item` WRITE;
/*!40000 ALTER TABLE `auth_item` DISABLE KEYS */;
INSERT INTO `auth_item` VALUES ('avaliacao/create',2,'avaliacao/create',NULL,NULL,1748878763,1748878763),('avaliacao/index',2,'avaliacao/index',NULL,NULL,1748878763,1748878763),('avaliacao/update',2,'avaliacao/update',NULL,NULL,1748878763,1748878763),('avaliacao/view',2,'avaliacao/view',NULL,NULL,1748878763,1748878763),('carrinho/create',2,'carrinho/create',NULL,NULL,1748878763,1748878763),('carrinho/delete',2,'carrinho/delete',NULL,NULL,1748878763,1748878763),('carrinho/index',2,'carrinho/index',NULL,NULL,1748878763,1748878763),('categoria/create',2,'categoria/create',NULL,NULL,1748878763,1748878763),('categoria/delete',2,'categoria/delete',NULL,NULL,1748878763,1748878763),('categoria/index',2,'categoria/index',NULL,NULL,1748878763,1748878763),('categoria/produtos-por-categoria',2,'categoria/produtos-por-categoria',NULL,NULL,1748878763,1748878763),('categoria/publica',2,'categoria/publica',NULL,NULL,1748878763,1748878763),('categoria/update',2,'categoria/update',NULL,NULL,1748878763,1748878763),('categoria/view',2,'categoria/view',NULL,NULL,1748878763,1748878763),('cliente',1,NULL,NULL,NULL,1748878763,1748878763),('cliente_profissional',1,NULL,NULL,NULL,1748878763,1748878763),('cliente/create',2,'cliente/create',NULL,NULL,1748878763,1748878763),('cliente/delete',2,'cliente/delete',NULL,NULL,1748878763,1748878763),('cliente/index',2,'cliente/index',NULL,NULL,1748878763,1748878763),('cliente/update',2,'cliente/update',NULL,NULL,1748878763,1748878763),('cliente/view',2,'cliente/view',NULL,NULL,1748878763,1748878763),('configuracao/envio',2,'configuracao/envio',NULL,NULL,1748878764,1748878764),('configuracao/index',2,'configuracao/index',NULL,NULL,1748878763,1748878763),('configuracao/pagamento',2,'configuracao/pagamento',NULL,NULL,1748878764,1748878764),('endereco/create',2,'endereco/create',NULL,NULL,1748878763,1748878763),('endereco/delete',2,'endereco/delete',NULL,NULL,1748878763,1748878763),('endereco/index',2,'endereco/index',NULL,NULL,1748878763,1748878763),('endereco/update',2,'endereco/update',NULL,NULL,1748878763,1748878763),('endereco/view',2,'endereco/view',NULL,NULL,1748878763,1748878763),('funcionario/create',2,'funcionario/create',NULL,NULL,1748878763,1748878763),('funcionario/delete',2,'funcionario/delete',NULL,NULL,1748878763,1748878763),('funcionario/index',2,'funcionario/index',NULL,NULL,1748878763,1748878763),('funcionario/update',2,'funcionario/update',NULL,NULL,1748878763,1748878763),('funcionario/view',2,'funcionario/view',NULL,NULL,1748878763,1748878763),('gerente',1,NULL,NULL,NULL,1748878763,1748878763),('instalacao/create',2,'instalacao/create',NULL,NULL,1748878763,1748878763),('instalacao/delete',2,'instalacao/delete',NULL,NULL,1748878763,1748878763),('instalacao/index',2,'instalacao/index',NULL,NULL,1748878763,1748878763),('instalacao/update',2,'instalacao/update',NULL,NULL,1748878763,1748878763),('instalacao/view',2,'instalacao/view',NULL,NULL,1748878763,1748878763),('itemcarrinho/create',2,'itemcarrinho/create',NULL,NULL,1748878763,1748878763),('itemcarrinho/delete',2,'itemcarrinho/delete',NULL,NULL,1748878763,1748878763),('itemcarrinho/index',2,'itemcarrinho/index',NULL,NULL,1748878763,1748878763),('itemcarrinho/update',2,'itemcarrinho/update',NULL,NULL,1748878763,1748878763),('itemcarrinho/view',2,'itemcarrinho/view',NULL,NULL,1748878763,1748878763),('itempedido/index',2,'itempedido/index',NULL,NULL,1748878763,1748878763),('itempedido/view',2,'itempedido/view',NULL,NULL,1748878763,1748878763),('logalteracoes/create',2,'logalteracoes/create',NULL,NULL,1748878764,1748878764),('logalteracoes/delete',2,'logalteracoes/delete',NULL,NULL,1748878764,1748878764),('logalteracoes/index',2,'logalteracoes/index',NULL,NULL,1748878763,1748878763),('logalteracoes/update',2,'logalteracoes/update',NULL,NULL,1748878764,1748878764),('logalteracoes/view',2,'logalteracoes/view',NULL,NULL,1748878763,1748878763),('mensagem/create',2,'mensagem/create',NULL,NULL,1748878763,1748878763),('mensagem/delete',2,'mensagem/delete',NULL,NULL,1748878763,1748878763),('mensagem/index',2,'mensagem/index',NULL,NULL,1748878763,1748878763),('mensagem/update',2,'mensagem/update',NULL,NULL,1748878763,1748878763),('mensagem/view',2,'mensagem/view',NULL,NULL,1748878763,1748878763),('notificacao/create',2,'notificacao/create',NULL,NULL,1748878763,1748878763),('notificacao/delete',2,'notificacao/delete',NULL,NULL,1748878763,1748878763),('notificacao/index',2,'notificacao/index',NULL,NULL,1748878763,1748878763),('notificacao/update',2,'notificacao/update',NULL,NULL,1748878763,1748878763),('notificacao/view',2,'notificacao/view',NULL,NULL,1748878763,1748878763),('pedido/create',2,'pedido/create',NULL,NULL,1748878763,1748878763),('pedido/delete',2,'pedido/delete',NULL,NULL,1748878763,1748878763),('pedido/index',2,'pedido/index',NULL,NULL,1748878763,1748878763),('pedido/update',2,'pedido/update',NULL,NULL,1748878763,1748878763),('pedido/view',2,'pedido/view',NULL,NULL,1748878763,1748878763),('permissao/create',2,'permissao/create',NULL,NULL,1748878764,1748878764),('permissao/delete',2,'permissao/delete',NULL,NULL,1748878764,1748878764),('permissao/index',2,'permissao/index',NULL,NULL,1748878764,1748878764),('permissao/update',2,'permissao/update',NULL,NULL,1748878764,1748878764),('permissao/view',2,'permissao/view',NULL,NULL,1748878764,1748878764),('produto/create',2,'produto/create',NULL,NULL,1748878763,1748878763),('produto/delete',2,'produto/delete',NULL,NULL,1748878763,1748878763),('produto/index',2,'produto/index',NULL,NULL,1748878763,1748878763),('produto/update',2,'produto/update',NULL,NULL,1748878763,1748878763),('produto/view',2,'produto/view',NULL,NULL,1748878763,1748878763),('secretario',1,NULL,NULL,NULL,1748878763,1748878763),('site/login',2,'site/login',NULL,NULL,1748878763,1748878763),('site/registro',2,'site/registro',NULL,NULL,1748878763,1748878763),('variacaoproduto/index',2,'variacaoproduto/index',NULL,NULL,1748878763,1748878763),('variacaoproduto/view',2,'variacaoproduto/view',NULL,NULL,1748878763,1748878763);
/*!40000 ALTER TABLE `auth_item` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_item_child`
--

DROP TABLE IF EXISTS `auth_item_child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item_child` (
  `parent` varchar(64) NOT NULL,
  `child` varchar(64) NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`),
  CONSTRAINT `auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_item_child`
--

LOCK TABLES `auth_item_child` WRITE;
/*!40000 ALTER TABLE `auth_item_child` DISABLE KEYS */;
INSERT INTO `auth_item_child` VALUES ('cliente','avaliacao/create'),('cliente','avaliacao/index'),('secretario','avaliacao/index'),('secretario','avaliacao/update'),('cliente','avaliacao/view'),('secretario','avaliacao/view'),('cliente','carrinho/create'),('cliente','carrinho/delete'),('cliente','carrinho/index'),('secretario','categoria/create'),('secretario','categoria/delete'),('secretario','categoria/index'),('cliente','categoria/produtos-por-categoria'),('cliente','categoria/publica'),('secretario','categoria/update'),('secretario','categoria/view'),('cliente_profissional','cliente'),('secretario','cliente'),('gerente','cliente/create'),('gerente','cliente/delete'),('secretario','cliente/index'),('gerente','cliente/update'),('secretario','cliente/view'),('gerente','configuracao/envio'),('secretario','configuracao/index'),('gerente','configuracao/pagamento'),('cliente','endereco/create'),('cliente','endereco/delete'),('cliente','endereco/index'),('cliente','endereco/update'),('cliente','endereco/view'),('gerente','funcionario/create'),('gerente','funcionario/delete'),('secretario','funcionario/index'),('gerente','funcionario/update'),('secretario','funcionario/view'),('gerente','instalacao/create'),('secretario','instalacao/create'),('gerente','instalacao/delete'),('secretario','instalacao/index'),('secretario','instalacao/update'),('secretario','instalacao/view'),('cliente','itemcarrinho/create'),('cliente','itemcarrinho/delete'),('cliente','itemcarrinho/index'),('cliente','itemcarrinho/update'),('cliente','itemcarrinho/view'),('cliente','itempedido/index'),('cliente','itempedido/view'),('gerente','logalteracoes/create'),('gerente','logalteracoes/delete'),('secretario','logalteracoes/index'),('gerente','logalteracoes/update'),('secretario','logalteracoes/view'),('cliente','mensagem/create'),('secretario','mensagem/create'),('secretario','mensagem/delete'),('cliente','mensagem/index'),('secretario','mensagem/index'),('secretario','mensagem/update'),('cliente','mensagem/view'),('secretario','mensagem/view'),('secretario','notificacao/create'),('secretario','notificacao/delete'),('cliente','notificacao/index'),('secretario','notificacao/index'),('secretario','notificacao/update'),('cliente','notificacao/view'),('secretario','notificacao/view'),('cliente','pedido/create'),('secretario','pedido/create'),('secretario','pedido/delete'),('cliente','pedido/index'),('secretario','pedido/index'),('secretario','pedido/update'),('cliente','pedido/view'),('secretario','pedido/view'),('gerente','permissao/create'),('gerente','permissao/delete'),('gerente','permissao/index'),('gerente','permissao/update'),('gerente','permissao/view'),('secretario','produto/create'),('secretario','produto/delete'),('cliente','produto/index'),('secretario','produto/index'),('secretario','produto/update'),('cliente','produto/view'),('secretario','produto/view'),('gerente','secretario'),('cliente','site/login'),('cliente','site/registro'),('cliente','variacaoproduto/index'),('secretario','variacaoproduto/index'),('cliente','variacaoproduto/view'),('secretario','variacaoproduto/view');
/*!40000 ALTER TABLE `auth_item_child` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `auth_rule`
--

DROP TABLE IF EXISTS `auth_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_rule` (
  `name` varchar(64) NOT NULL,
  `data` blob,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `auth_rule`
--

LOCK TABLES `auth_rule` WRITE;
/*!40000 ALTER TABLE `auth_rule` DISABLE KEYS */;
/*!40000 ALTER TABLE `auth_rule` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `avaliacao`
--

DROP TABLE IF EXISTS `avaliacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avaliacao` (
  `id_avaliacao` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `id_variacao` int DEFAULT NULL,
  `comentario` text,
  `nota` int DEFAULT NULL,
  `data_avaliacao` datetime DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_avaliacao`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_variacao` (`id_variacao`),
  CONSTRAINT `avaliacao_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `avaliacao_ibfk_2` FOREIGN KEY (`id_variacao`) REFERENCES `variacaoproduto` (`id_variacao`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avaliacao`
--

LOCK TABLES `avaliacao` WRITE;
/*!40000 ALTER TABLE `avaliacao` DISABLE KEYS */;
INSERT INTO `avaliacao` VALUES (8,1,1,'teste pontos 4',5,NULL,NULL),(9,1,NULL,'teste ponto 8',5,'2025-05-01 00:00:00',NULL),(10,1,NULL,'hehehhhehehvhjvcdda',5,'2025-05-08 00:00:00','uploads/avaliacao/avaliacao_681cc7387aa7c.webp'),(11,1,1,'Excelente produto!',3,'2025-05-26 00:00:00',NULL),(12,1,5,'Excelente produto!',3,'2025-05-26 00:00:00',NULL);
/*!40000 ALTER TABLE `avaliacao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `avaliacao_visualizada`
--

DROP TABLE IF EXISTS `avaliacao_visualizada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avaliacao_visualizada` (
  `id_avaliacao` int NOT NULL,
  `id_funcionario` int NOT NULL,
  `data_visualizacao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_avaliacao`,`id_funcionario`),
  KEY `fk_avaliacao_visualizada_funcionario` (`id_funcionario`),
  CONSTRAINT `fk_avaliacao_visualizada_avaliacao` FOREIGN KEY (`id_avaliacao`) REFERENCES `avaliacao` (`id_avaliacao`) ON DELETE CASCADE,
  CONSTRAINT `fk_avaliacao_visualizada_funcionario` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avaliacao_visualizada`
--

LOCK TABLES `avaliacao_visualizada` WRITE;
/*!40000 ALTER TABLE `avaliacao_visualizada` DISABLE KEYS */;
INSERT INTO `avaliacao_visualizada` VALUES (8,1,'2025-06-02 16:51:19'),(8,2,'2025-05-24 14:57:33'),(9,2,'2025-05-24 14:49:47'),(10,2,'2025-05-24 14:57:38');
/*!40000 ALTER TABLE `avaliacao_visualizada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carrinho`
--

DROP TABLE IF EXISTS `carrinho`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrinho` (
  `id_carrinho` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_carrinho`),
  KEY `id_cliente` (`id_cliente`),
  CONSTRAINT `carrinho_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carrinho`
--

LOCK TABLES `carrinho` WRITE;
/*!40000 ALTER TABLE `carrinho` DISABLE KEYS */;
INSERT INTO `carrinho` VALUES (1,1,'2025-04-07 00:00:00','2024-04-01 00:00:00'),(5,24,'2025-06-04 16:53:59','2025-06-04 16:53:59');
/*!40000 ALTER TABLE `carrinho` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria`
--

DROP TABLE IF EXISTS `categoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoria` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `descricao` text,
  `views` int NOT NULL DEFAULT '0',
  `promo_ativa` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria`
--

LOCK TABLES `categoria` WRITE;
/*!40000 ALTER TABLE `categoria` DISABLE KEYS */;
INSERT INTO `categoria` VALUES (1,'Comandos Automatizados','\"Pressione o botão para abrir a porta da garagem. Comandos Automatizados ativados!\"',146,0),(2,'Portas e Grades','São elementos usados para segurança e divisão de espaços. As portas permitem acesso controlado, enquanto as grades protegem sem bloquear a ventilação ou a visão.',93,0),(9,'Promoções','Aproveita nossos descontos e garanta a felecidade com sua porta segura',210,0),(12,'Comandos ','Fonte de alimentação para dispositivos 12Vdc, com uma capacidade,máxima para fornecimento de energia até 5A.',0,0),(24,'toldos e cortinas','qwerfcdxz',0,0);
/*!40000 ALTER TABLE `categoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cliente`
--

DROP TABLE IF EXISTS `cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cliente` (
  `id_cliente` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `token_redefinir_senha` varchar(255) DEFAULT NULL,
  `expira_em` int DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `data_registo` datetime DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `ultimo_acesso` datetime DEFAULT NULL,
  `perfil` varchar(20) DEFAULT 'cliente',
  `desconto_percentual` decimal(5,2) DEFAULT '0.00',
  `solicita_perfil_profissional` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_cliente`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `token_redefinir_senha` (`token_redefinir_senha`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente`
--

LOCK TABLES `cliente` WRITE;
/*!40000 ALTER TABLE `cliente` DISABLE KEYS */;
INSERT INTO `cliente` VALUES (1,'Danilson','danilsonmmoreno@gmail.com','$2y$13$wsXCK4DYyYkArNj18OXI7ulhLv5ZJkVZGvmd.npsDnNQmcLlgnm6S',NULL,NULL,'923654789','2025-04-07 00:00:00',1,'2025-06-09 19:12:35','cliente',0.00,0),(2,'Companheiro','companheiro@gmail.com','companheiro','Pwc-NjVoSz0-fgEp22hhjCcAry7W58Ls_1746806830',1746810430,'78945623','2025-04-17 00:00:00',1,'2025-05-25 20:55:14','cliente',0.00,0),(24,'Cliente','ravyalcione@gmail.com','$2y$13$c1VS52CmauFPrX9g6z9ZKep8hrlNYokS/h/zBhMKAOd256GhWzDGK',NULL,NULL,'963985962','2025-06-04 00:00:00',1,'2025-06-09 13:44:31','cliente_profissional',15.00,0);
/*!40000 ALTER TABLE `cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cliente_visualizado`
--

DROP TABLE IF EXISTS `cliente_visualizado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cliente_visualizado` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int NOT NULL,
  `funcionario_id` int NOT NULL,
  `visualizado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx-cliente_visualizado-unique` (`cliente_id`,`funcionario_id`),
  KEY `fk-cliente_visualizado-funcionario_id` (`funcionario_id`),
  CONSTRAINT `fk-cliente_visualizado-cliente_id` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE,
  CONSTRAINT `fk-cliente_visualizado-funcionario_id` FOREIGN KEY (`funcionario_id`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cliente_visualizado`
--

LOCK TABLES `cliente_visualizado` WRITE;
/*!40000 ALTER TABLE `cliente_visualizado` DISABLE KEYS */;
INSERT INTO `cliente_visualizado` VALUES (3,1,2,'2025-05-21 16:09:42'),(4,2,1,'2025-05-23 11:47:33'),(5,1,1,'2025-05-23 11:48:15'),(6,2,2,'2025-05-23 12:03:39'),(16,24,2,'2025-06-04 17:01:03');
/*!40000 ALTER TABLE `cliente_visualizado` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `endereco`
--

DROP TABLE IF EXISTS `endereco`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `endereco` (
  `id_endereco` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `rua` varchar(150) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `codigo_postal` varchar(20) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_endereco`),
  KEY `id_cliente` (`id_cliente`),
  CONSTRAINT `endereco_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `endereco`
--

LOCK TABLES `endereco` WRITE;
/*!40000 ALTER TABLE `endereco` DISABLE KEYS */;
INSERT INTO `endereco` VALUES (1,1,'Antonio Menezes Coredeiro ','Braganca','5300-199','França'),(2,2,'Alameda','Bragança','5300','Portugal'),(6,24,'cliente prof','cliente','200','Portugal'),(7,24,'cliente prof','cliente','200','Portugal');
/*!40000 ALTER TABLE `endereco` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fatura`
--

DROP TABLE IF EXISTS `fatura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fatura` (
  `id_fatura` int NOT NULL AUTO_INCREMENT,
  `id_pedido` int NOT NULL,
  `data_emissao` datetime NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `desconto_aplicado` decimal(5,2) DEFAULT '0.00',
  `status` enum('emitida','paga','cancelada') COLLATE utf8mb4_unicode_ci DEFAULT 'emitida',
  `pdf_gerado` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  `atualizado_em` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_fatura`),
  UNIQUE KEY `id_pedido` (`id_pedido`),
  CONSTRAINT `fk-fatura-pedido` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fatura`
--

LOCK TABLES `fatura` WRITE;
/*!40000 ALTER TABLE `fatura` DISABLE KEYS */;
INSERT INTO `fatura` VALUES (1,21,'2025-06-05 10:09:40',64.68,15.00,'paga',NULL,'2025-06-05 10:09:40','2025-06-05 10:16:53'),(2,22,'2025-06-06 09:35:59',623.49,0.00,'emitida',NULL,'2025-06-06 09:35:59','2025-06-06 09:35:59'),(3,23,'2025-06-09 00:14:57',57.20,0.00,'emitida',NULL,'2025-06-09 00:14:57','2025-06-09 00:14:57'),(4,24,'2025-06-09 00:25:28',21.45,0.00,'emitida',NULL,'2025-06-09 00:25:28','2025-06-09 00:25:28'),(5,25,'2025-06-09 00:35:43',21.45,0.00,'emitida',NULL,'2025-06-09 00:35:43','2025-06-09 00:35:43'),(6,26,'2025-06-09 00:46:27',21.45,0.00,'emitida',NULL,'2025-06-09 00:46:27','2025-06-09 00:46:27'),(7,27,'2025-06-09 00:51:15',21.45,0.00,'emitida',NULL,'2025-06-09 00:51:15','2025-06-09 00:51:15'),(8,28,'2025-06-09 00:52:12',21.45,0.00,'emitida',NULL,'2025-06-09 00:52:12','2025-06-09 00:52:12'),(9,29,'2025-06-09 00:52:59',21.45,0.00,'emitida',NULL,'2025-06-09 00:52:59','2025-06-09 00:52:59'),(10,30,'2025-06-09 00:53:42',21.45,0.00,'emitida',NULL,'2025-06-09 00:53:42','2025-06-09 00:53:42'),(11,31,'2025-06-09 00:54:21',21.45,0.00,'emitida',NULL,'2025-06-09 00:54:21','2025-06-09 00:54:21'),(12,32,'2025-06-09 01:00:37',21.45,0.00,'emitida',NULL,'2025-06-09 01:00:37','2025-06-09 01:00:37'),(13,33,'2025-06-09 13:43:50',21.45,0.00,'emitida',NULL,'2025-06-09 13:43:50','2025-06-09 13:43:50'),(14,34,'2025-06-09 13:45:30',65.50,15.00,'paga',NULL,'2025-06-09 13:45:30','2025-06-09 18:42:18'),(15,35,'2025-06-09 14:00:49',21.45,0.00,'paga',NULL,'2025-06-09 14:00:49','2025-06-09 18:40:17');
/*!40000 ALTER TABLE `fatura` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `funcionario`
--

DROP TABLE IF EXISTS `funcionario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `funcionario` (
  `id_funcionario` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(255) DEFAULT NULL,
  `perfil` enum('secretario','gerente') DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `tema` enum('claro','escuro') NOT NULL DEFAULT 'claro',
  PRIMARY KEY (`id_funcionario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `funcionario`
--

LOCK TABLES `funcionario` WRITE;
/*!40000 ALTER TABLE `funcionario` DISABLE KEYS */;
INSERT INTO `funcionario` VALUES (1,'Paulo','danidani050722@gmail.com','$2y$13$fI.rCh2PlMbwYYYxmfNbJevMD/RuZHauCiIaF2IaDc6QEnaCj3v9S','secretario',1,'claro'),(2,'Rui','danidani050721@gmail.com','$2y$13$5l7wIumlUIbN.K6jn3kffu16S9B4khnjDf4KuqLpDd1o.fBr7nice','gerente',1,'claro');
/*!40000 ALTER TABLE `funcionario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `instalacao`
--

DROP TABLE IF EXISTS `instalacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `instalacao` (
  `id_instalacao` int NOT NULL AUTO_INCREMENT,
  `id_pedido` int DEFAULT NULL,
  `data_agendada` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `concluida` tinyint(1) DEFAULT '0',
  `imagem` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_instalacao`),
  KEY `id_pedido` (`id_pedido`),
  CONSTRAINT `instalacao_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `instalacao`
--

LOCK TABLES `instalacao` WRITE;
/*!40000 ALTER TABLE `instalacao` DISABLE KEYS */;
INSERT INTO `instalacao` VALUES (1,1,'2025-05-03 00:00:00','concluida',1,'uploads/instalacao/instalacao_681cd17d62f4c.webp'),(2,2,'2025-05-08 00:00:00','concluida',1,NULL),(3,5,'2025-05-01 00:00:00','concluida',1,'uploads/instalacao/instalacao_681cd224d0437.webp');
/*!40000 ALTER TABLE `instalacao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `interesse_produto`
--

DROP TABLE IF EXISTS `interesse_produto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `interesse_produto` (
  `id_interesse` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_cliente` int NOT NULL,
  `id_produto` int NOT NULL,
  `data_interesse` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `notificado` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_interesse`),
  UNIQUE KEY `id_interesse` (`id_interesse`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_produto` (`id_produto`),
  CONSTRAINT `interesse_produto_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `interesse_produto_ibfk_2` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `interesse_produto`
--

LOCK TABLES `interesse_produto` WRITE;
/*!40000 ALTER TABLE `interesse_produto` DISABLE KEYS */;
INSERT INTO `interesse_produto` VALUES (1,2,1,'2025-04-23 16:44:00',1),(2,1,1,'2025-04-23 17:03:13',1);
/*!40000 ALTER TABLE `interesse_produto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `itemcarrinho`
--

DROP TABLE IF EXISTS `itemcarrinho`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `itemcarrinho` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `id_carrinho` int DEFAULT NULL,
  `id_variacao` int DEFAULT NULL,
  `quantidade` int DEFAULT NULL,
  PRIMARY KEY (`id_item`),
  KEY `id_carrinho` (`id_carrinho`),
  KEY `id_variacao` (`id_variacao`),
  CONSTRAINT `itemcarrinho_ibfk_1` FOREIGN KEY (`id_carrinho`) REFERENCES `carrinho` (`id_carrinho`),
  CONSTRAINT `itemcarrinho_ibfk_2` FOREIGN KEY (`id_variacao`) REFERENCES `variacaoproduto` (`id_variacao`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `itemcarrinho`
--

LOCK TABLES `itemcarrinho` WRITE;
/*!40000 ALTER TABLE `itemcarrinho` DISABLE KEYS */;
/*!40000 ALTER TABLE `itemcarrinho` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `itempedido`
--

DROP TABLE IF EXISTS `itempedido`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `itempedido` (
  `id_item` int NOT NULL AUTO_INCREMENT,
  `id_pedido` int DEFAULT NULL,
  `id_variacao` int DEFAULT NULL,
  `quantidade` int DEFAULT NULL,
  `preco_unitario` decimal(10,2) DEFAULT NULL,
  `preco_com_iva` decimal(10,2) DEFAULT NULL,
  `subtotal_com_iva` decimal(10,2) DEFAULT NULL,
  `desconto_aplicado` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_item`),
  KEY `id_pedido` (`id_pedido`),
  KEY `id_variacao` (`id_variacao`),
  CONSTRAINT `itempedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedido` (`id_pedido`),
  CONSTRAINT `itempedido_ibfk_2` FOREIGN KEY (`id_variacao`) REFERENCES `variacaoproduto` (`id_variacao`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `itempedido`
--

LOCK TABLES `itempedido` WRITE;
/*!40000 ALTER TABLE `itempedido` DISABLE KEYS */;
INSERT INTO `itempedido` VALUES (7,1,1,29,69.00,NULL,NULL,NULL),(8,1,1,1,69.00,NULL,NULL,NULL),(11,11,1,48,988.00,NULL,NULL,NULL),(12,12,1,8,28.00,NULL,NULL,NULL),(13,13,1,8,28.00,NULL,NULL,NULL),(14,13,1,1,28.00,NULL,NULL,NULL),(15,14,1,3,28.00,NULL,NULL,NULL),(16,14,5,1,25.83,NULL,NULL,NULL),(17,15,1,1,28.00,NULL,NULL,NULL),(18,16,1,2,28.00,NULL,NULL,NULL),(19,17,5,1,25.83,NULL,NULL,NULL),(20,18,14,1,15.00,NULL,NULL,NULL),(21,19,5,1,25.83,NULL,NULL,NULL),(22,19,15,1,15.00,NULL,NULL,NULL),(23,20,34,1,500.00,NULL,NULL,NULL),(24,21,15,2,15.00,NULL,NULL,NULL),(25,21,1,1,29.00,NULL,NULL,NULL),(26,22,34,1,500.00,NULL,NULL,NULL),(27,22,31,1,40.00,NULL,NULL,NULL),(28,23,31,1,40.00,NULL,NULL,NULL),(29,24,15,1,15.00,NULL,NULL,NULL),(30,25,15,1,15.00,NULL,NULL,NULL),(31,26,15,1,15.00,NULL,NULL,NULL),(32,27,15,1,15.00,NULL,NULL,NULL),(33,28,15,1,15.00,NULL,NULL,NULL),(34,29,15,1,15.00,NULL,NULL,NULL),(35,30,15,1,15.00,NULL,NULL,NULL),(36,31,15,1,15.00,NULL,NULL,NULL),(37,32,15,1,15.00,NULL,NULL,NULL),(38,33,15,1,15.00,18.45,18.45,0.00),(39,34,31,1,40.00,41.82,41.82,15.00),(40,34,15,1,15.00,15.68,15.68,15.00),(41,35,15,1,15.00,18.45,18.45,0.00);
/*!40000 ALTER TABLE `itempedido` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lembrete_carrinho`
--

DROP TABLE IF EXISTS `lembrete_carrinho`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lembrete_carrinho` (
  `id_lembrete` int NOT NULL AUTO_INCREMENT,
  `id_carrinho` int NOT NULL,
  `id_cliente` int NOT NULL,
  `enviado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_lembrete`),
  UNIQUE KEY `unq_carrinho_cliente` (`id_carrinho`,`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lembrete_carrinho`
--

LOCK TABLES `lembrete_carrinho` WRITE;
/*!40000 ALTER TABLE `lembrete_carrinho` DISABLE KEYS */;
INSERT INTO `lembrete_carrinho` VALUES (1,1,1,'2025-04-22 12:39:59');
/*!40000 ALTER TABLE `lembrete_carrinho` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logalteracoes`
--

DROP TABLE IF EXISTS `logalteracoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logalteracoes` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `entidade` varchar(50) DEFAULT NULL,
  `entidade_afetada` varchar(100) DEFAULT NULL,
  `id_entidade` int DEFAULT NULL,
  `descricao` text,
  `data` datetime DEFAULT NULL,
  `id_funcionario` int DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `id_funcionario` (`id_funcionario`),
  CONSTRAINT `logalteracoes_ibfk_1` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`)
) ENGINE=InnoDB AUTO_INCREMENT=304 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logalteracoes`
--

LOCK TABLES `logalteracoes` WRITE;
/*!40000 ALTER TABLE `logalteracoes` DISABLE KEYS */;
INSERT INTO `logalteracoes` VALUES (2,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-19 10:50:06',2),(3,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-19 16:56:17',1),(4,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-19 17:01:07',2),(5,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-19 18:04:43',1),(6,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-19 18:05:08',1),(7,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-19 18:16:28',2),(8,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-19 18:20:50',1),(9,'Desconhecido',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-20 09:56:42',1),(10,'administrativa',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-20 10:22:04',2),(11,'logistica',NULL,NULL,'Logout | Usuário: danilsonmmoreno@gmail.com (cliente)','2025-05-20 10:22:40',1),(12,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 7','2025-05-20 11:14:01',2),(13,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-20 11:14:43',2),(14,'Logs de Logística',NULL,NULL,'Envio de mensagem | ID Cliente: 1 | Assunto: Pedido de Instalação','2025-05-20 11:16:24',NULL),(15,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-20 11:16:44',NULL),(16,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-20 18:24:25',2),(17,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-20 18:49:48',1),(18,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-20 18:55:28',2),(19,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 15:24:42',2),(20,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 15:46:34',1),(21,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 16:01:04',2),(22,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 16:04:09',1),(23,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 17:10:08',2),(24,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 17:32:53',1),(25,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 17:32:53',1),(26,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 17:58:27',2),(27,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 17:59:55',2),(28,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 18:02:09',1),(29,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 18:07:41',1),(30,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-21 18:21:03',2),(31,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-21 18:28:56',1),(32,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 14:08:27',2),(33,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-22 15:01:58',1),(34,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 15:44:56',2),(35,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f32721c0f2.webp','2025-05-22 16:19:30',2),(36,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f32729fab4.webp','2025-05-22 16:19:30',2),(37,'administrativa',NULL,NULL,'Criação de categoria | ID: 15','2025-05-22 16:21:42',2),(38,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 16:26:39',2),(39,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 12','2025-05-22 16:27:54',1),(40,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-22 16:32:43',1),(41,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 1','2025-05-22 16:36:48',NULL),(42,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-22 16:38:14',NULL),(43,'administrativa',NULL,NULL,'Criação de instalaçãp | ID: 4','2025-05-22 16:43:42',1),(44,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-22 16:48:16',1),(45,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-22 17:03:40',NULL),(46,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 19','2025-05-22 17:12:46',2),(47,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f3f79e7cb0.webp','2025-05-22 17:15:05',2),(48,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f466e2a82d.webp','2025-05-22 17:44:46',2),(49,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f46923524c.webp','2025-05-22 17:45:22',2),(50,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f46d9877bb.webp','2025-05-22 17:46:33',2),(51,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4a5e6f518.webp','2025-05-22 18:01:34',2),(52,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4a8529f5f.webp','2025-05-22 18:02:13',2),(53,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4b36cfdf8.webp','2025-05-22 18:05:10',2),(54,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4b6920657.webp','2025-05-22 18:06:01',2),(55,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4c10f26f2.webp','2025-05-22 18:08:49',2),(56,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4d92202a3.webp','2025-05-22 18:15:14',2),(57,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 33','2025-05-22 18:15:14',2),(58,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 33','2025-05-22 18:16:03',2),(59,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 32','2025-05-22 18:17:18',2),(60,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 29','2025-05-22 18:17:27',2),(61,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 31','2025-05-22 18:17:35',2),(62,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 21','2025-05-22 18:18:04',2),(63,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 22','2025-05-22 18:18:16',2),(64,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 23','2025-05-22 18:18:25',2),(65,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 24','2025-05-22 18:18:34',2),(66,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 30','2025-05-22 18:18:44',2),(67,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 28','2025-05-22 18:18:52',2),(68,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 27','2025-05-22 18:19:00',2),(69,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 26','2025-05-22 18:19:08',2),(70,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 25','2025-05-22 18:19:17',2),(71,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_682f4ed0d0592.webp','2025-05-22 18:20:32',2),(72,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 34','2025-05-22 18:20:32',2),(73,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 34','2025-05-22 18:20:39',2),(74,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 18:24:03',2),(75,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-05-22 18:25:28',1),(76,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-22 18:39:11',1),(77,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 12','2025-05-22 18:46:25',2),(78,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 18:48:47',2),(79,'administrativa',NULL,NULL,'Remoção de categoria | ID: 15','2025-05-22 18:53:54',1),(80,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-22 18:57:25',1),(81,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 19:09:14',2),(82,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 1','2025-05-22 19:09:52',NULL),(83,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-22 19:12:56',NULL),(84,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-22 19:49:35',2),(85,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-22 19:52:54',NULL),(86,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 6','2025-05-22 20:04:05',NULL),(87,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-22 20:08:49',NULL),(88,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 12:33:00',2),(89,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-23 12:36:22',NULL),(90,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 12:57:43',1),(91,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-23 12:57:57',NULL),(92,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 12:16:22',2),(93,'Logs do Sistema',NULL,NULL,'Logout | Usuário: cliente - danilsonmmoreno)','2025-05-23 15:15:18',NULL),(94,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 15:26:58',1),(95,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 15:28:43',2),(96,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 16:04:52',1),(97,'administrativa',NULL,NULL,'Remoção de permissão | ID: 2','2025-05-23 16:07:16',2),(98,'administrativa',NULL,NULL,'Remoção de permissão | ID: 2','2025-05-23 16:14:20',2),(99,'administrativa',NULL,NULL,'Remoção de permissão | ID: 1','2025-05-23 16:15:35',2),(100,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 16:20:50',2),(101,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 16:22:21',1),(102,'administrativa',NULL,NULL,'Criação de permissão | ID: 3','2025-05-23 16:23:18',2),(103,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 16:23:32',2),(104,'administrativa',NULL,NULL,'Atualização de funcionário | ID: 2','2025-05-23 17:15:31',1),(105,'administrativa',NULL,NULL,'Atualização de funcionário | ID: 2','2025-05-23 17:16:06',1),(106,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:16:29',1),(107,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:19:33',1),(108,'administrativa',NULL,NULL,'Atualização de funcionário | ID: 2','2025-05-23 17:21:25',1),(109,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:21:36',1),(110,'administrativa',NULL,NULL,'Atualização de permissão | ID: 3','2025-05-23 17:22:49',2),(111,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 17:23:12',2),(112,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:25:35',1),(113,'administrativa',NULL,NULL,'Atualização de permissão | ID: 3','2025-05-23 17:26:41',2),(114,'administrativa',NULL,NULL,'Criação de permissão | ID: 4','2025-05-23 17:26:54',2),(115,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 17:27:02',2),(116,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:45:44',1),(117,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 17:49:26',2),(118,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-23 17:55:40',1),(119,'administrativa',NULL,NULL,'Remoção de funcionário | ID: 3','2025-05-23 17:56:13',2),(120,'administrativa',NULL,NULL,'Remoção de permissão | ID: 3','2025-05-23 17:56:32',2),(121,'administrativa',NULL,NULL,'Remoção de permissão | ID: 4','2025-05-23 17:56:38',2),(122,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-23 17:56:44',2),(123,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-24 12:12:29',1),(124,'administrativa',NULL,NULL,'Criação de permissão | ID: 5','2025-05-24 12:13:37',2),(125,'administrativa',NULL,NULL,'Criação de permissão | ID: 6','2025-05-24 12:13:51',2),(126,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-24 12:14:36',2),(127,'administrativa',NULL,NULL,'Criação de método de envio | ID: 3','2025-05-24 12:15:22',1),(128,'administrativa',NULL,NULL,'Atualização de método de envio | ID: 3','2025-05-24 12:16:01',1),(129,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050722@gmail.com (secretario)','2025-05-24 12:18:59',1),(130,'administrativa',NULL,NULL,'Remoção de permissão | ID: 5','2025-05-24 12:19:38',2),(131,'administrativa',NULL,NULL,'Remoção de permissão | ID: 6','2025-05-24 12:19:46',2),(132,'Logs do Sistema',NULL,NULL,'Logout | Usuário: danidani050721@gmail.com (gerente)','2025-05-24 12:24:42',2),(133,'Logs de Logística',NULL,NULL,'Envio de mensagem | ID Cliente: 1 | Assunto: Pedido de Instalação','2025-05-24 12:26:09',NULL),(136,'administrativa',NULL,NULL,'Criação de instalaçãp | ID: 5','2025-05-24 13:18:35',2),(137,'administrativa',NULL,NULL,'Criação de instalaçãp | ID: 6','2025-05-24 13:18:36',2),(138,'Logs de Logística',NULL,NULL,'Remoção de instalação | ID: 6','2025-05-24 13:18:47',2),(139,'Logs de Logística',NULL,NULL,'Remoção de instalação | ID: 5','2025-05-24 13:32:09',2),(140,'Logs de Logística',NULL,NULL,'Remoção de instalação | ID: 4','2025-05-24 13:32:16',2),(141,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-05-26 16:25:20',1),(142,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 20','2025-05-26 16:25:44',1),(143,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 20','2025-05-26 16:25:49',1),(144,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 6','2025-05-26 16:26:27',1),(145,'Logs de Logística',NULL,NULL,'API - Cliente adicionou produto ao carrinho | Produto ID: 6 | Variação ID: 6 | Cliente ID: 1','2025-05-26 16:26:36',NULL),(146,'Logs de Logística',NULL,NULL,'API - Cliente adicionou produto ao carrinho | Produto ID: 6 | Variação ID: 6 | Cliente ID: 1','2025-05-26 16:29:43',NULL),(147,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 18','2025-05-27 14:38:54',1),(148,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 13','2025-05-27 14:40:18',1),(149,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 10','2025-05-29 11:05:57',2),(150,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 10','2025-05-29 11:06:02',2),(151,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6838337075e18.webp','2025-05-29 11:14:08',2),(152,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6838370805fc2.webp','2025-05-29 11:29:29',2),(153,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 36','2025-05-29 11:29:38',2),(154,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 9','2025-05-29 11:33:18',2),(155,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 8','2025-05-29 11:38:13',2),(156,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_683839cb7c75e.webp','2025-05-29 11:41:16',2),(157,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 37','2025-05-29 11:41:23',2),(158,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-05-29 11:44:53',2),(159,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 6','2025-05-29 11:56:30',2),(160,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 18','2025-05-29 12:14:15',2),(161,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 6','2025-05-29 12:21:51',2),(162,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 6','2025-05-29 12:22:41',2),(163,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 37','2025-05-29 14:58:43',2),(164,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 37','2025-05-29 15:00:34',2),(165,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 36','2025-05-29 15:05:01',2),(166,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 36','2025-05-29 15:05:21',2),(167,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-05-29 15:06:39',2),(168,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_68386ac39a532.webp','2025-05-29 15:10:11',2),(169,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 38','2025-05-29 15:10:12',2),(170,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 14','2025-05-29 15:40:01',2),(171,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 15','2025-05-29 16:18:18',2),(172,'administrativa',NULL,NULL,'Criação de categoria | ID: 16','2025-05-29 16:37:37',2),(173,'administrativa',NULL,NULL,'Criação de categoria | ID: 17','2025-05-29 16:38:05',2),(174,'administrativa',NULL,NULL,'Criação de categoria | ID: 18','2025-05-29 16:38:17',2),(175,'administrativa',NULL,NULL,'Criação de categoria | ID: 19','2025-05-29 16:38:28',2),(176,'administrativa',NULL,NULL,'Criação de categoria | ID: 20','2025-05-29 16:38:42',2),(177,'administrativa',NULL,NULL,'Criação de categoria | ID: 21','2025-05-29 16:38:52',2),(178,'administrativa',NULL,NULL,'Criação de categoria | ID: 22','2025-05-29 16:39:05',2),(179,'administrativa',NULL,NULL,'Criação de categoria | ID: 23','2025-05-29 16:39:24',2),(180,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-05-29 17:02:21',NULL),(181,'administrativa',NULL,NULL,'Criação de permissão | ID: 7','2025-05-30 10:34:15',2),(182,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 16','2025-05-30 11:15:15',1),(183,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 17','2025-05-30 11:16:58',1),(184,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 18','2025-05-30 11:18:15',1),(185,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 19','2025-05-30 11:57:06',2),(186,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 19','2025-05-30 12:00:55',2),(187,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 20','2025-05-30 16:50:54',2),(188,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-05-30 17:04:33',2),(189,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 21','2025-05-30 17:10:54',2),(190,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 22','2025-05-30 17:11:17',2),(191,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 23','2025-05-30 17:17:23',2),(192,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-05-30 17:18:12',2),(193,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-05-30 17:22:38',2),(194,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-05-30 17:22:54',2),(195,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 4','2025-05-30 17:24:17',2),(196,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 13','2025-05-30 17:24:46',2),(197,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-05-30 17:31:53',2),(198,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 24','2025-05-30 17:39:22',2),(199,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6839e70ec5ce5.webp','2025-05-30 18:12:47',2),(200,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 39','2025-05-30 18:12:47',2),(201,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6839e72dd6ebd.webp','2025-05-30 18:13:17',2),(202,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 40','2025-05-30 18:13:24',2),(203,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6839e75b7cc59.webp','2025-05-30 18:14:03',2),(204,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 41','2025-05-30 18:14:03',2),(205,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6839e7837735c.webp','2025-05-30 18:14:43',2),(206,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 42','2025-05-30 18:14:43',2),(207,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 25','2025-05-30 18:55:23',2),(208,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 26','2025-05-30 18:56:27',2),(209,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 30','2025-05-30 19:11:09',2),(210,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 31','2025-05-30 19:11:36',2),(211,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 32','2025-05-30 19:11:56',2),(212,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 33','2025-05-30 19:12:22',2),(213,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 34','2025-05-30 19:12:49',2),(214,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 35','2025-05-30 19:13:14',2),(215,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 36','2025-05-30 19:13:42',2),(216,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 37','2025-05-30 19:14:05',2),(217,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 38','2025-05-30 19:14:28',2),(218,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 39','2025-05-30 19:15:01',2),(219,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 40','2025-05-30 19:15:29',2),(220,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 39','2025-05-30 19:39:10',2),(221,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 37','2025-05-30 19:39:18',2),(222,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 36','2025-05-30 19:39:27',2),(223,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 26','2025-05-30 19:39:37',2),(224,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 40','2025-05-30 19:39:59',2),(225,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 41','2025-05-30 19:40:09',2),(226,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 39','2025-05-30 19:40:38',2),(227,'Logs de Logística',NULL,NULL,'Remoção de variação de produto | ID: 35','2025-05-30 19:40:56',2),(228,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 42','2025-05-30 19:41:09',2),(229,'administrativa',NULL,NULL,'Remoção de categoria | ID: 23','2025-05-30 19:41:26',2),(230,'administrativa',NULL,NULL,'Remoção de categoria | ID: 22','2025-05-30 19:41:33',2),(231,'administrativa',NULL,NULL,'Remoção de categoria | ID: 21','2025-05-30 19:41:39',2),(232,'administrativa',NULL,NULL,'Remoção de categoria | ID: 20','2025-05-30 19:41:46',2),(233,'administrativa',NULL,NULL,'Remoção de categoria | ID: 19','2025-05-30 19:41:52',2),(234,'administrativa',NULL,NULL,'Remoção de categoria | ID: 18','2025-05-30 19:41:59',2),(235,'administrativa',NULL,NULL,'Remoção de categoria | ID: 17','2025-05-30 19:42:05',2),(236,'administrativa',NULL,NULL,'Remoção de categoria | ID: 16','2025-05-30 19:42:13',2),(237,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 1','2025-06-02 10:31:39',2),(238,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-06-02 10:44:22',2),(239,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-06-02 10:54:07',2),(240,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 38','2025-06-02 10:55:55',2),(241,'administrativa',NULL,NULL,'Remoção de categoria | ID: 10','2025-06-02 10:56:20',2),(242,'administrativa',NULL,NULL,'Criação de categoria | ID: 24','2025-06-02 10:56:36',2),(243,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 1','2025-06-02 10:57:58',2),(244,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-02 11:00:48',2),(245,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-02 11:01:06',2),(246,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-02 16:54:36',2),(247,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-06-04 09:06:30',2),(248,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 38','2025-06-04 09:06:59',2),(249,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 1','2025-06-04 09:07:44',2),(250,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 5','2025-06-04 09:08:04',2),(251,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-04 09:08:22',2),(252,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 6','2025-06-04 09:23:45',NULL),(253,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-04 09:25:38',NULL),(254,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 36','2025-06-04 17:02:41',NULL),(255,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 36','2025-06-04 17:05:27',NULL),(256,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 38','2025-06-04 22:41:04',2),(257,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 38','2025-06-05 10:07:11',NULL),(258,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 38, 1','2025-06-05 10:07:16',NULL),(259,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 1','2025-06-05 10:07:30',NULL),(260,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 8','2025-06-05 20:54:28',2),(261,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 8','2025-06-05 20:54:33',2),(262,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 6','2025-06-05 21:28:30',2),(263,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 8','2025-06-05 21:28:50',2),(264,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 9','2025-06-05 21:29:07',2),(265,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 18','2025-06-05 21:29:43',2),(266,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 35','2025-06-05 21:30:47',2),(267,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 36','2025-06-05 21:31:09',2),(268,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 37','2025-06-05 21:31:24',2),(269,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 8','2025-06-06 09:33:49',NULL),(270,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 8','2025-06-06 09:35:08',NULL),(271,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 8','2025-06-06 09:37:41',2),(272,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 8','2025-06-06 09:38:36',NULL),(273,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 1','2025-06-08 23:41:12',2),(274,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 38','2025-06-08 23:41:41',2),(275,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 36','2025-06-08 23:41:58',2),(276,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 00:24:50',NULL),(277,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 00:35:23',NULL),(278,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 00:45:53',NULL),(279,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 00:50:48',NULL),(280,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 01:00:17',NULL),(281,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 13:43:23',NULL),(282,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 24 | Produto ID: 38','2025-06-09 13:44:38',NULL),(283,'Logs de Logística',NULL,NULL,'Cliente adicionou produto ao carrinho | Cliente ID: 1 | Produto ID: 38','2025-06-09 14:00:15',NULL),(284,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_684716dd975f0.webp','2025-06-09 18:16:13',2),(285,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 43','2025-06-09 18:16:13',2),(286,'Logs de Logística',NULL,NULL,'Atualização de produto | ID: 43','2025-06-09 18:17:43',2),(287,'Logs de Logística',NULL,NULL,'Remoção de produto | ID: 43','2025-06-09 18:19:59',2),(288,'Logs de Logística',NULL,NULL,'Upload de imagem do produto | Produto temporário | Ficheiro: uploads/produto/produto_6847184bb1c1e.webp','2025-06-09 18:22:19',2),(289,'Logs de Logística',NULL,NULL,'Criação de produto | ID: 44','2025-06-09 18:22:24',2),(290,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 34','2025-06-09 18:23:38',2),(291,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 34','2025-06-09 18:23:54',2),(292,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-09 18:24:10',2),(293,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 14','2025-06-09 18:24:37',2),(294,'Logs de Logística',NULL,NULL,'Inativação de variação de produto com avaliações | ID: 1','2025-06-09 18:25:29',2),(295,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 1','2025-06-09 18:25:58',2),(296,'Logs de Logística',NULL,NULL,'Atualização de variação de produto | ID: 1','2025-06-09 18:26:16',2),(297,'Logs de Logística',NULL,NULL,'Criação de variação de produto | ID: 41','2025-06-09 18:28:10',2),(298,'administrativa',NULL,NULL,'Criação de categoria | ID: 25','2025-06-09 18:29:24',2),(299,'administrativa',NULL,NULL,'Atualização de categoria | ID: 25','2025-06-09 18:29:37',2),(300,'administrativa',NULL,NULL,'Remoção de categoria | ID: 25','2025-06-09 18:29:57',2),(301,'administrativa',NULL,NULL,'Remoção de funcionário | ID: 4','2025-06-09 18:44:47',2),(302,'administrativa',NULL,NULL,'Criação de instalaçãp | ID: 7','2025-06-09 18:46:32',2),(303,'Logs de Logística',NULL,NULL,'Remoção de instalação | ID: 7','2025-06-09 18:47:12',2);
/*!40000 ALTER TABLE `logalteracoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensagem`
--

DROP TABLE IF EXISTS `mensagem`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensagem` (
  `id_mensagem` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `id_funcionario_respondeu` int DEFAULT NULL,
  `assunto` varchar(100) DEFAULT NULL,
  `conteudo` text,
  `resposta` text,
  `data_envio` datetime DEFAULT NULL,
  `data_resposta` date DEFAULT NULL,
  `respondido` tinyint(1) DEFAULT '0',
  `imagem` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_mensagem`),
  KEY `id_cliente` (`id_cliente`),
  CONSTRAINT `mensagem_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensagem`
--

LOCK TABLES `mensagem` WRITE;
/*!40000 ALTER TABLE `mensagem` DISABLE KEYS */;
INSERT INTO `mensagem` VALUES (2,1,NULL,'Instalação','teste ponto 4\r\n\r\nrespondido',NULL,NULL,NULL,1,NULL),(3,1,2,'Instalação','teste email','wedfvbn mdjnhbg','2025-04-21 00:00:00','2025-04-21',1,NULL),(4,1,1,'Instalação','teste email','epppaaaaaa','2025-04-21 00:00:00','2025-04-21',1,NULL),(5,1,1,'Instalação','teste email','feito paaaa','2025-04-21 00:00:00','2025-04-21',1,NULL),(6,1,1,'Instalação','teste email','feito pa','2025-04-21 00:00:00','2025-04-21',1,NULL),(7,1,1,'qwer','teste  email\r\n\r\n','esta a dfuncionar heheh','2025-04-21 00:00:00','2025-04-21',1,NULL),(8,1,2,'Pedido de Apoio ao Cliente','testehehededebhmee','coloca imagemduiwwiurwd','2025-05-08 00:00:00','2025-05-08',1,'uploads/mensagem/mensagem_681cc0245de6a.webp'),(9,1,2,'Pedido de Instalação','qwertyuiop+´~','tryuik','2025-05-20 00:00:00','2025-05-22',1,NULL),(10,1,1,'Pedido de Instalação','bom dia caros cçfv,wrv','iy,fuhdgndfbs','2025-05-24 00:00:00','2025-05-24',1,NULL),(12,NULL,NULL,'Dúvida sobre o produto','Gostaria de saber mais sobre as garantias.',NULL,NULL,NULL,0,NULL);
/*!40000 ALTER TABLE `mensagem` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensagem_oculta_cliente`
--

DROP TABLE IF EXISTS `mensagem_oculta_cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensagem_oculta_cliente` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_mensagem` int NOT NULL,
  `id_cliente` int NOT NULL,
  `ocultada_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_mensagem_oculta_mensagem` (`id_mensagem`),
  KEY `fk_mensagem_oculta_cliente` (`id_cliente`),
  CONSTRAINT `fk_mensagem_oculta_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE,
  CONSTRAINT `fk_mensagem_oculta_mensagem` FOREIGN KEY (`id_mensagem`) REFERENCES `mensagem` (`id_mensagem`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensagem_oculta_cliente`
--

LOCK TABLES `mensagem_oculta_cliente` WRITE;
/*!40000 ALTER TABLE `mensagem_oculta_cliente` DISABLE KEYS */;
INSERT INTO `mensagem_oculta_cliente` VALUES (1,2,1,'2025-05-28 17:51:29');
/*!40000 ALTER TABLE `mensagem_oculta_cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensagem_visualizada`
--

DROP TABLE IF EXISTS `mensagem_visualizada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mensagem_visualizada` (
  `id_mensagem` int NOT NULL,
  `id_funcionario` int NOT NULL,
  `data_visualizacao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_mensagem`,`id_funcionario`),
  KEY `fk-mensagem_visualizada-id_funcionario` (`id_funcionario`),
  CONSTRAINT `fk-mensagem_visualizada-id_funcionario` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE,
  CONSTRAINT `fk-mensagem_visualizada-id_mensagem` FOREIGN KEY (`id_mensagem`) REFERENCES `mensagem` (`id_mensagem`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensagem_visualizada`
--

LOCK TABLES `mensagem_visualizada` WRITE;
/*!40000 ALTER TABLE `mensagem_visualizada` DISABLE KEYS */;
INSERT INTO `mensagem_visualizada` VALUES (2,1,'2025-05-23 15:36:20'),(2,2,'2025-05-22 11:56:48'),(3,2,'2025-05-22 11:57:20'),(9,1,'2025-05-24 12:18:33'),(9,2,'2025-05-24 14:27:39'),(10,1,'2025-05-24 12:27:39'),(12,1,'2025-05-30 10:29:46');
/*!40000 ALTER TABLE `mensagem_visualizada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodoenvio`
--

DROP TABLE IF EXISTS `metodoenvio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodoenvio` (
  `id_envio` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `prazo_estimado` varchar(100) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_envio`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodoenvio`
--

LOCK TABLES `metodoenvio` WRITE;
/*!40000 ALTER TABLE `metodoenvio` DISABLE KEYS */;
INSERT INTO `metodoenvio` VALUES (1,'empresa de transportes qualificada','1 a 5 dias uteis',1),(2,'CttExpresso','1 a 5 dias uteis',1);
/*!40000 ALTER TABLE `metodoenvio` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metodopagamento`
--

DROP TABLE IF EXISTS `metodopagamento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodopagamento` (
  `id_metodo` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_metodo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodopagamento`
--

LOCK TABLES `metodopagamento` WRITE;
/*!40000 ALTER TABLE `metodopagamento` DISABLE KEYS */;
INSERT INTO `metodopagamento` VALUES (1,'Mbway',1),(2,'Tranferencia Bancaria',1);
/*!40000 ALTER TABLE `metodopagamento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migration`
--

LOCK TABLES `migration` WRITE;
/*!40000 ALTER TABLE `migration` DISABLE KEYS */;
INSERT INTO `migration` VALUES ('m000000_000000_base',1744099951),('m140506_102106_rbac_init',1744100098),('m170907_052038_rbac_add_index_on_auth_assignment_user_id',1744100098),('m180523_151638_rbac_updates_indexes_without_prefix',1744100098),('m200409_110543_rbac_update_mssql_trigger',1744649456),('m240509_000000_adicionar_campos_redefinicao_senha_cliente',1746803366),('m250509_092959_create_auth_assignment_table',1746786342),('m250509_093007_create_auth_item_table',1746786349),('m250509_093010_create_auth_item_child_table',1746786351),('m250509_093012_create_auth_rule_table',1746786352),('m250509_093013_create_avaliacao_table',1746786353),('m250509_093014_create_carrinho_table',1746786354),('m250509_093015_create_categoria_table',1746786355),('m250509_093016_create_cliente_table',1746786357),('m250509_093018_create_endereco_table',1746786358),('m250509_093019_create_funcionario_table',1746786359),('m250509_093020_create_instalacao_table',1746786360),('m250509_093021_create_interesse_produto_table',1746786361),('m250509_093022_create_itemcarrinho_table',1746786362),('m250509_093023_create_itempedido_table',1746786364),('m250509_093024_create_lembrete_carrinho_table',1746786365),('m250509_093025_create_logalteracoes_table',1746786366),('m250509_093026_create_mensagem_table',1746786367),('m250509_093027_create_metodoenvio_table',1746786369),('m250509_093028_create_metodopagamento_table',1746786371),('m250509_093030_create_notificacao_table',1746786373),('m250509_093030_create_pedido_table',1746786375),('m250509_093031_create_permissao_table',1746786377),('m250509_093032_create_produto_table',1746786378),('m250509_093033_create_variacaoproduto_table',1746786380),('m250512_160711_add_tema_column_to_funcionario_table',1747066246),('m250515_092833_rename_motor_to_marca_in_variacaoproduto',1747301424),('m250520_095304_m25052025_renomear_stock_para_disponivel_em_produto',1747734980),('m250521_142105_create_cliente_visualizado_table',1747839914),('m250521_180000_create_notificacao_visualizada_table',1747841964),('m250522_104419_create_mensagem_visualizada_table',1747910752),('m250522_110241_create_avaliacao_visualizada_table',1747911922),('m250522_173300_drop_tamanho_e_marca_from_variacaoproduto',1747935231),('m250523_151246_add_entidade_afetada_to_logalteracoes',1748013252),('m250527_143501_create_tabela_notificacao_oculta_cliente',1748356601),('m250528_162759_create_mensagem_oculta_cliente_table',1748449927),('m250530_095902_add_manual_and_video_to_variacaoproduto',1748599207),('m250602_083231_add_ativo_to_variacaoproduto',1748856379),('m250603_105125_add_camposfiscais_to_itempedido',1748947978),('m250604_091034_add_peso_to_produto',1749028301),('m250604_104524_add_solicita_perfil_profissional_to_cliente',1749033977),('m250604_140451_add_desconto_percentual_to_cliente',1749045945),('m250605_075707_create_fatura_table',1749110643),('m250605_170106_add_promocao_fields_to_categoria_produto',1749143081);
/*!40000 ALTER TABLE `migration` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificacao`
--

DROP TABLE IF EXISTS `notificacao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacao` (
  `id_notificacao` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensagem` text COLLATE utf8mb4_unicode_ci,
  `tipo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_envio` datetime DEFAULT NULL,
  `lida` tinyint(1) DEFAULT '0',
  `id_cliente` int DEFAULT NULL,
  `id_funcionario` int DEFAULT NULL,
  `id_referencia` int DEFAULT NULL,
  PRIMARY KEY (`id_notificacao`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_funcionario` (`id_funcionario`),
  CONSTRAINT `notificacao_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `notificacao_ibfk_2` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`)
) ENGINE=InnoDB AUTO_INCREMENT=222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacao`
--

LOCK TABLES `notificacao` WRITE;
/*!40000 ALTER TABLE `notificacao` DISABLE KEYS */;
INSERT INTO `notificacao` VALUES (2,'Produto Comprado','teste ponto 4','encomenda','2025-04-19 00:00:00',1,1,1,NULL),(3,'Mensagem Respondida','Sua mensagem \"Instalação\" foi respondida. Clique para ver o conteúdo.','mensagem','2025-04-21 13:26:11',1,1,NULL,3),(4,'Atualização do Pedido','O status do seu pedido foi atualizado para: Pendente.','encomenda','2025-04-21 16:06:50',1,1,NULL,NULL),(5,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-04-21 16:59:59',1,1,1,1),(6,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-04-21 17:07:15',1,1,1,1),(7,'Atualização do Pedido','O status do seu pedido foi atualizado para: Cancelado.','encomenda','2025-04-21 17:14:49',1,1,1,1),(8,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-04-21 17:37:30',0,1,1,2),(9,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-04-21 17:38:41',1,1,1,2),(10,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-04-21 18:14:33',0,1,NULL,NULL),(11,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-04-21 18:14:36',0,2,NULL,NULL),(12,'Atualização da Instalação','Sua instalação foi agendada.','instalacao','2025-04-23 16:16:38',0,1,NULL,1),(13,'Atualização da Instalação','Sua instalação foi marcada como \'concluida\'.','instalacao','2025-04-23 16:43:09',0,1,NULL,1),(17,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #7 no valor de €69, efetuado em 2025-04-23.','encomenda','2025-04-23 16:57:50',1,NULL,2,7),(22,' Produto Esgotado','O cliente Rui demonstrou interesse no produto \"MX93\".','interesse','2025-04-23 18:54:09',0,2,NULL,1),(23,' Produto Esgotado','O cliente Paulo demonstrou interesse no produto \"MX93\".','interesse','2025-04-23 19:03:13',0,1,NULL,1),(24,'Produto Disponível!','O produto \'MX93\' voltou ao stock! Aproveite e finalize sua compra.','produto','2025-04-24 10:20:18',0,2,NULL,1),(25,'Produto Disponível!','O produto \'MX93\' voltou ao stock! Aproveite e finalize sua compra.','produto','2025-04-24 10:20:22',0,1,NULL,1),(26,'Atualização da Instalação','Sua instalação foi marcada como \'agendada\'.','instalacao','2025-05-07 16:00:46',1,1,NULL,2),(27,'Atualização da Instalação','Sua instalação foi marcada como \'concluida\'.','instalacao','2025-05-07 16:04:07',1,1,NULL,2),(28,'Mensagem Respondida','Sua mensagem \"Pedido de Apoio ao Cliente\" foi respondida. Clique para ver o conteúdo.','mensagem','2025-05-08 16:33:52',1,1,NULL,8),(29,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-08 17:46:40',1,1,2,5),(30,'Atualização da Instalação','Sua instalação foi marcada como \'concluida\'.','instalacao','2025-05-08 17:47:50',0,1,NULL,3),(31,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #8 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:02',1,NULL,1,8),(32,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #8 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:09',0,NULL,2,8),(33,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #9 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:10',0,NULL,1,9),(34,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #9 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:13',0,NULL,2,9),(35,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #10 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:14',0,NULL,1,10),(36,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #10 no valor de €666, efetuado em 2025-05-13.','encomenda','2025-05-13 12:02:17',0,NULL,2,10),(37,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #11 no valor de €1, efetuado em 2025-05-13.','encomenda','2025-05-13 12:11:25',1,NULL,1,11),(38,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #11 no valor de €1, efetuado em 2025-05-13.','encomenda','2025-05-13 12:11:27',0,NULL,2,11),(41,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #12 no valor de €252, efetuado em 2025-05-13.','encomenda','2025-05-13 17:26:53',0,NULL,1,12),(42,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #12 no valor de €252, efetuado em 2025-05-13.','encomenda','2025-05-13 17:27:00',0,NULL,2,12),(43,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #13 no valor de €252, efetuado em 2025-05-13.','encomenda','2025-05-13 17:27:02',1,NULL,1,13),(44,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #13 no valor de €252, efetuado em 2025-05-13.','encomenda','2025-05-13 17:27:04',1,NULL,2,13),(45,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-13 17:35:01',0,1,2,13),(46,'⚠️ Stock Baixo','O produto \'h\' está com apenas 1 unidades em stock.','sistema','2025-05-13 20:39:10',0,NULL,1,7),(47,'⚠️ Stock Baixo','O produto \'h\' está com apenas 1 unidades em stock.','sistema','2025-05-13 20:39:14',0,NULL,2,7),(48,'⚠️ Stock Baixo','O produto \'h\' está com apenas 1 unidades em stock.','sistema','2025-05-13 20:39:15',0,NULL,1,8),(49,'⚠️ Stock Baixo','O produto \'h\' está com apenas 1 unidades em stock.','sistema','2025-05-13 20:39:18',0,NULL,2,8),(52,'⚠️ Stock Baixo','O produto \' Portões de Batente\' está com apenas 3 unidades em stock.','sistema','2025-05-15 12:56:52',0,NULL,1,12),(53,'⚠️ Stock Baixo','O produto \' Portões de Batente\' está com apenas 3 unidades em stock.','sistema','2025-05-15 12:56:59',1,NULL,2,12),(54,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:45',0,NULL,1,13),(55,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:47',1,NULL,2,13),(56,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:52',0,NULL,1,14),(57,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:55',1,NULL,2,14),(58,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:57',0,NULL,1,15),(59,'⚠️ Stock Baixo','O produto \'cxc\' está com apenas 0 unidades em stock.','sistema','2025-05-15 12:58:59',1,NULL,2,15),(60,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-15 13:03:02',0,1,NULL,NULL),(61,'⚠️ Stock Baixo','O produto \'dfv\' está com apenas 2 unidades em stock.','sistema','2025-05-15 13:04:06',0,NULL,1,17),(62,'⚠️ Stock Baixo','O produto \'dfv\' está com apenas 2 unidades em stock.','sistema','2025-05-15 13:04:09',1,NULL,2,17),(63,'⚠️ Stock Baixo','O produto \' Portões de Batente\' está com apenas 2 unidades em stock.','sistema','2025-05-15 13:13:10',0,NULL,1,18),(64,'⚠️ Stock Baixo','O produto \' Portões de Batente\' está com apenas 2 unidades em stock.','sistema','2025-05-15 13:13:13',1,NULL,2,18),(65,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #14 no valor de €109.83, efetuado em 2025-05-15.','encomenda','2025-05-15 17:43:30',1,NULL,1,14),(66,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #14 no valor de €109.83, efetuado em 2025-05-15.','encomenda','2025-05-15 17:43:34',1,NULL,2,14),(67,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-19 17:13:13',0,1,1,5),(68,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-19 17:13:21',0,1,1,5),(69,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-21 15:25:57',0,1,1,11),(70,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-21 15:27:14',0,1,1,11),(71,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-21 15:27:58',0,1,1,11),(72,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-21 16:02:24',1,1,1,13),(73,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-21 18:38:55',1,1,2,12),(74,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-21 18:39:00',1,1,2,12),(75,'Mensagem Respondida','Sua mensagem \"Pedido de Instalação\" foi respondida. Clique para ver o conteúdo.','mensagem','2025-05-22 16:26:22',0,1,NULL,9),(76,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:29:00',0,1,1,14),(77,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:29:04',0,1,1,14),(78,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:29:08',0,1,1,14),(79,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:29:11',0,1,1,14),(80,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:29:14',0,1,1,14),(81,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #15 no valor de €28, efetuado em 2025-05-22.','encomenda','2025-05-22 16:37:46',1,NULL,1,15),(82,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #15 no valor de €28, efetuado em 2025-05-22.','encomenda','2025-05-22 16:37:49',0,NULL,2,15),(83,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-22 16:40:53',0,1,1,15),(84,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-22 16:41:23',0,1,1,15),(85,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-22 16:42:03',0,1,1,15),(86,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-22 16:42:07',0,1,1,15),(87,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-22 16:42:10',0,1,1,15),(88,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-22 16:42:13',0,1,1,15),(89,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-22 16:42:16',0,1,1,15),(90,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #16 no valor de €56, efetuado em 2025-05-22.','encomenda','2025-05-22 19:10:51',0,NULL,1,16),(91,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #16 no valor de €56, efetuado em 2025-05-22.','encomenda','2025-05-22 19:10:55',0,NULL,2,16),(94,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #17 no valor de €25.83, efetuado em 2025-05-22.','encomenda','2025-05-22 20:08:11',0,NULL,1,17),(95,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #17 no valor de €25.83, efetuado em 2025-05-22.','encomenda','2025-05-22 20:08:14',0,NULL,2,17),(98,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-23 12:21:20',0,1,2,17),(99,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-23 12:21:52',0,1,2,17),(100,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-23 12:22:04',1,1,2,17),(101,'Atualização do Pedido','O status do seu pedido foi atualizado para: Enviado.','encomenda','2025-05-23 12:31:41',0,1,2,17),(102,'Atualização do Pedido','O status do seu pedido foi atualizado para: Entregue.','encomenda','2025-05-23 12:37:15',1,1,1,17),(103,'Mensagem Respondida','Sua mensagem \"Pedido de Instalação\" foi respondida. Clique para ver o conteúdo.','mensagem','2025-05-24 12:27:55',0,1,NULL,10),(104,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 11:14:08',0,1,NULL,NULL),(105,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 11:29:30',0,1,NULL,NULL),(106,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 11:29:35',0,2,NULL,NULL),(109,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 11:41:16',0,1,NULL,NULL),(110,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 11:41:20',0,2,NULL,NULL),(113,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 15:05:10',0,1,NULL,NULL),(114,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-05-29 15:05:17',0,2,NULL,NULL),(119,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #18 no valor de €15, efetuado em 2025-05-29.','encomenda','2025-05-29 17:03:27',0,NULL,1,18),(120,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #18 no valor de €15, efetuado em 2025-05-29.','encomenda','2025-05-29 17:03:32',0,NULL,2,18),(123,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-05-30 10:18:51',0,1,1,18),(124,'? Produto Esgotado','O produto \'1n \' está esgotado.','sistema','2025-05-30 18:13:18',0,NULL,1,40),(125,'? Produto Esgotado','O produto \'1n \' está esgotado.','sistema','2025-05-30 18:13:23',0,NULL,2,40),(130,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #19 no valor de €53.22, efetuado em 2025-06-04.','encomenda','2025-06-04 10:44:19',0,NULL,1,19),(131,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #19 no valor de €53.22, efetuado em 2025-06-04.','encomenda','2025-06-04 10:44:25',0,NULL,2,19),(132,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-04 10:44:26',0,1,NULL,NULL),(133,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-04 10:44:28',0,2,NULL,NULL),(138,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #20 no valor de €527.75, efetuado em 2025-06-04.','encomenda','2025-06-04 17:15:52',0,NULL,1,20),(139,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #20 no valor de €527.75, efetuado em 2025-06-04.','encomenda','2025-06-04 17:15:55',0,NULL,2,20),(140,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-04 17:15:56',0,1,NULL,NULL),(141,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-04 17:15:57',0,2,NULL,NULL),(142,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-04 17:15:57',0,24,NULL,NULL),(145,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #21 no valor de €64.68, efetuado em 2025-06-05.','encomenda','2025-06-05 10:09:28',0,NULL,1,21),(146,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #21 no valor de €64.68, efetuado em 2025-06-05.','encomenda','2025-06-05 10:09:35',0,NULL,2,21),(151,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-06-05 10:16:53',0,24,2,21),(152,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:19',0,1,NULL,NULL),(153,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:26',0,2,NULL,NULL),(154,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:27',0,24,NULL,NULL),(155,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:28',0,1,NULL,NULL),(156,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:31',0,2,NULL,NULL),(157,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 20:54:32',0,24,NULL,NULL),(158,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:13',0,1,NULL,NULL),(159,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:16',0,2,NULL,NULL),(160,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:17',0,24,NULL,NULL),(161,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:18',0,1,NULL,NULL),(162,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:19',0,2,NULL,NULL),(163,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:20',0,24,NULL,NULL),(164,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:21',0,1,NULL,NULL),(165,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:21',0,2,NULL,NULL),(166,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:23',0,24,NULL,NULL),(167,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:23',0,1,NULL,NULL),(168,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:24',0,2,NULL,NULL),(169,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:25',0,24,NULL,NULL),(170,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:26',0,1,NULL,NULL),(171,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:27',0,2,NULL,NULL),(172,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:28',0,24,NULL,NULL),(173,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:29',0,1,NULL,NULL),(174,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:30',0,2,NULL,NULL),(175,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:31',0,24,NULL,NULL),(176,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:32',0,1,NULL,NULL),(177,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:33',0,2,NULL,NULL),(178,'Novas Promoções!','Foram lançadas novas promoções! Clique para ver os produtos com desconto.','promoção','2025-06-05 21:08:34',0,24,NULL,NULL),(179,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-05 21:32:43',0,1,NULL,NULL),(180,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-05 21:32:46',0,2,NULL,NULL),(181,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-05 21:32:47',0,24,NULL,NULL),(182,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #22 no valor de €623.49, efetuado em 2025-06-06.','encomenda','2025-06-06 09:35:58',0,NULL,1,22),(183,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #22 no valor de €623.49, efetuado em 2025-06-06.','encomenda','2025-06-06 09:35:59',0,NULL,2,22),(186,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-08 23:47:08',0,1,NULL,NULL),(187,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-08 23:47:15',0,2,NULL,NULL),(188,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-08 23:47:17',0,24,NULL,NULL),(189,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #23 no valor de €57.2, efetuado em 2025-06-09.','encomenda','2025-06-09 00:14:51',0,NULL,1,23),(190,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #23 no valor de €57.2, efetuado em 2025-06-09.','encomenda','2025-06-09 00:14:55',0,NULL,2,23),(191,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #24 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:25:24',0,NULL,1,24),(192,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #24 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:25:27',0,NULL,2,24),(193,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #25 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:35:39',0,NULL,1,25),(194,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #25 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:35:42',0,NULL,2,25),(195,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #26 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:46:23',0,NULL,1,26),(196,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #26 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:46:26',0,NULL,2,26),(197,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #27 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:51:10',0,NULL,1,27),(198,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #27 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:51:14',0,NULL,2,27),(199,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #28 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:52:08',0,NULL,1,28),(200,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #28 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:52:11',0,NULL,2,28),(201,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #29 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:52:55',0,NULL,1,29),(202,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #29 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:52:58',0,NULL,2,29),(203,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #30 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:53:38',0,NULL,1,30),(204,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #30 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:53:41',0,NULL,2,30),(205,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #31 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:54:16',0,NULL,1,31),(206,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #31 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 00:54:19',0,NULL,2,31),(207,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #32 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 01:00:32',0,NULL,1,32),(208,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #32 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 01:00:36',0,NULL,2,32),(209,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-09 11:23:56',0,1,NULL,NULL),(210,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-09 11:23:59',0,2,NULL,NULL),(211,'? Novas Promoções Ativadas!','Acesse agora os produtos em promoção!','promoção','2025-06-09 11:24:00',0,24,NULL,NULL),(212,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #33 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 13:43:44',0,NULL,1,33),(213,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #33 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 13:43:49',0,NULL,2,33),(214,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #34 no valor de €65.5, efetuado em 2025-06-09.','encomenda','2025-06-09 13:45:26',0,NULL,1,34),(215,'Nova Encomenda','Um novo pedido foi realizado por Cliente (ID Cliente: 24).\nPedido #34 no valor de €65.5, efetuado em 2025-06-09.','encomenda','2025-06-09 13:45:29',0,NULL,2,34),(216,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #35 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 14:00:42',0,NULL,1,35),(217,'Nova Encomenda','Um novo pedido foi realizado por Danilson (ID Cliente: 1).\nPedido #35 no valor de €21.45, efetuado em 2025-06-09.','encomenda','2025-06-09 14:00:48',0,NULL,2,35),(218,'? Produto Esgotado','O produto \'DYNAMOS\' está esgotado.','sistema','2025-06-09 18:22:20',0,NULL,1,44),(219,'? Produto Esgotado','O produto \'DYNAMOS\' está esgotado.','sistema','2025-06-09 18:22:23',0,NULL,2,44),(220,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-06-09 18:40:17',0,1,2,35),(221,'Atualização do Pedido','O status do seu pedido foi atualizado para: Confirmado.','encomenda','2025-06-09 18:42:18',1,24,2,34);
/*!40000 ALTER TABLE `notificacao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificacao_oculta_cliente`
--

DROP TABLE IF EXISTS `notificacao_oculta_cliente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacao_oculta_cliente` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_notificacao` int NOT NULL,
  `id_cliente` int NOT NULL,
  `ocultada_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx-unique-notificacao-cliente` (`id_notificacao`,`id_cliente`),
  KEY `fk_oculta_cliente` (`id_cliente`),
  CONSTRAINT `fk_oculta_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE,
  CONSTRAINT `fk_oculta_notificacao` FOREIGN KEY (`id_notificacao`) REFERENCES `notificacao` (`id_notificacao`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacao_oculta_cliente`
--

LOCK TABLES `notificacao_oculta_cliente` WRITE;
/*!40000 ALTER TABLE `notificacao_oculta_cliente` DISABLE KEYS */;
INSERT INTO `notificacao_oculta_cliente` VALUES (1,103,1,'2025-05-27 15:21:09'),(2,102,1,'2025-05-27 15:21:20'),(3,101,1,'2025-05-27 15:21:25'),(4,89,1,'2025-05-27 15:21:47'),(5,88,1,'2025-05-27 15:22:03'),(6,71,1,'2025-05-27 15:23:49'),(7,2,1,'2025-05-27 15:41:49'),(8,72,1,'2025-05-27 15:57:13'),(9,85,1,'2025-05-27 16:02:00'),(10,86,1,'2025-05-27 16:02:00'),(11,87,1,'2025-05-27 16:02:00'),(12,76,1,'2025-05-27 16:09:19');
/*!40000 ALTER TABLE `notificacao_oculta_cliente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notificacao_visualizada`
--

DROP TABLE IF EXISTS `notificacao_visualizada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notificacao_visualizada` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_notificacao` int NOT NULL,
  `id_funcionario` int NOT NULL,
  `visualizado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx-notificacao_funcionario-unique` (`id_notificacao`,`id_funcionario`),
  KEY `fk-notificacao_visualizada-funcionario` (`id_funcionario`),
  CONSTRAINT `fk-notificacao_visualizada-funcionario` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`) ON DELETE CASCADE,
  CONSTRAINT `fk-notificacao_visualizada-notificacao` FOREIGN KEY (`id_notificacao`) REFERENCES `notificacao` (`id_notificacao`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notificacao_visualizada`
--

LOCK TABLES `notificacao_visualizada` WRITE;
/*!40000 ALTER TABLE `notificacao_visualizada` DISABLE KEYS */;
INSERT INTO `notificacao_visualizada` VALUES (1,72,2,'2025-05-21 16:54:05'),(2,66,1,'2025-05-21 17:01:11'),(3,17,1,'2025-05-21 17:01:20'),(4,64,1,'2025-05-21 17:01:34'),(5,44,1,'2025-05-21 17:06:07'),(6,29,1,'2025-05-21 17:06:30'),(7,62,1,'2025-05-21 17:07:04'),(8,59,1,'2025-05-21 17:07:10'),(9,57,1,'2025-05-21 17:07:16'),(10,55,1,'2025-05-21 17:07:23'),(11,53,1,'2025-05-21 17:07:29'),(12,6,2,'2025-05-22 10:46:54'),(13,7,2,'2025-05-22 11:01:47'),(14,74,2,'2025-05-22 11:34:42'),(15,73,2,'2025-05-22 15:25:36'),(16,81,1,'2025-05-22 15:40:25'),(17,102,1,'2025-05-24 14:08:11'),(18,100,2,'2025-05-24 14:26:48'),(19,221,2,'2025-06-09 18:47:46');
/*!40000 ALTER TABLE `notificacao_visualizada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pedido`
--

DROP TABLE IF EXISTS `pedido`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pedido` (
  `id_pedido` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `data_pedido` datetime DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `id_endereco` int DEFAULT NULL,
  `id_metodo` int DEFAULT NULL,
  `id_envio` int DEFAULT NULL,
  `pagamento_confirmado` tinyint(1) DEFAULT '0',
  `data_confirmacao_pagamento` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pedido`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_endereco` (`id_endereco`),
  KEY `id_metodo` (`id_metodo`),
  KEY `id_envio` (`id_envio`),
  CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  CONSTRAINT `pedido_ibfk_2` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id_endereco`),
  CONSTRAINT `pedido_ibfk_3` FOREIGN KEY (`id_metodo`) REFERENCES `metodopagamento` (`id_metodo`),
  CONSTRAINT `pedido_ibfk_4` FOREIGN KEY (`id_envio`) REFERENCES `metodoenvio` (`id_envio`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pedido`
--

LOCK TABLES `pedido` WRITE;
/*!40000 ALTER TABLE `pedido` DISABLE KEYS */;
INSERT INTO `pedido` VALUES (1,1,'2025-04-07 00:00:00','Cancelado',69.00,1,1,1,0,NULL,'2024-01-01 00:00:00','2025-04-22 11:05:41'),(2,1,'2025-04-17 00:00:00','Entregue',69.00,1,1,1,1,'2025-04-21 16:46:05','2024-01-01 00:00:00','2025-04-22 11:06:05'),(5,1,'2025-04-23 00:00:00','Enviado',255.00,1,1,1,1,'2025-05-08 17:46:40','2025-04-23 16:52:02','2025-05-19 17:13:21'),(11,1,'2025-05-13 00:00:00','Entregue',1.00,1,1,1,1,'2025-05-21 15:25:57','2025-05-13 12:11:25','2025-05-21 15:27:58'),(12,1,'2025-05-13 00:00:00','Confirmado',252.00,1,1,1,1,'2025-05-21 18:39:00','2025-05-13 17:26:53','2025-05-21 18:39:00'),(13,1,'2025-05-13 00:00:00','Enviado',252.00,1,1,1,1,'2025-05-13 17:35:01','2025-05-13 17:27:02','2025-05-21 16:02:24'),(14,1,'2025-05-15 00:00:00','Confirmado',109.83,1,1,1,1,'2025-05-22 16:29:14','2025-05-15 17:43:30','2025-05-22 16:29:14'),(15,1,'2025-05-22 00:00:00','Entregue',28.00,1,1,1,1,'2025-05-22 16:40:53','2025-05-22 16:37:46','2025-05-22 16:42:16'),(16,1,'2025-05-22 00:00:00','Pendente',56.00,2,1,1,0,NULL,'2025-05-22 19:10:51','2025-05-22 19:10:51'),(17,1,'2025-05-22 00:00:00','Entregue',25.83,1,1,1,1,'2025-05-23 12:21:20','2025-05-22 20:08:10','2025-05-23 12:37:15'),(18,1,'2025-05-29 00:00:00','Confirmado',15.00,1,1,2,1,'2025-05-30 10:18:51','2025-05-29 17:03:27','2025-05-30 10:18:51'),(19,1,'2025-06-04 00:00:00','Pendente',53.22,1,2,NULL,0,NULL,'2025-06-04 10:44:19','2025-06-04 10:44:19'),(20,24,'2025-06-04 00:00:00',NULL,527.75,6,2,NULL,0,NULL,'2025-06-04 17:15:52','2025-06-04 17:15:52'),(21,24,'2025-06-05 00:00:00','Confirmado',64.68,6,2,2,1,'2025-06-05 10:16:53','2025-06-05 10:09:28','2025-06-05 10:16:53'),(22,1,'2025-06-06 00:00:00','Pendente',623.49,1,1,NULL,0,NULL,'2025-06-06 09:35:58','2025-06-06 09:35:58'),(23,1,'2025-06-09 00:00:00','Pendente',57.20,1,1,NULL,0,NULL,'2025-06-09 00:14:51','2025-06-09 00:14:51'),(24,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:25:23','2025-06-09 00:25:23'),(25,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:35:39','2025-06-09 00:35:39'),(26,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:46:23','2025-06-09 00:46:23'),(27,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:51:10','2025-06-09 00:51:10'),(28,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:52:08','2025-06-09 00:52:08'),(29,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:52:55','2025-06-09 00:52:55'),(30,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:53:38','2025-06-09 00:53:38'),(31,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 00:54:16','2025-06-09 00:54:16'),(32,1,'2025-06-09 00:00:00','Pendente',21.45,1,2,NULL,0,NULL,'2025-06-09 01:00:32','2025-06-09 01:00:32'),(33,1,'2025-06-09 00:00:00','Pendente',21.45,1,1,NULL,0,NULL,'2025-06-09 13:43:44','2025-06-09 13:43:44'),(34,24,'2025-06-09 00:00:00','Confirmado',65.50,6,1,2,1,'2025-06-09 18:42:18','2025-06-09 13:45:26','2025-06-09 18:42:18'),(35,1,'2025-06-09 00:00:00','Confirmado',21.45,1,1,1,1,'2025-06-09 18:40:17','2025-06-09 14:00:42','2025-06-09 18:40:17');
/*!40000 ALTER TABLE `pedido` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissao`
--

DROP TABLE IF EXISTS `permissao`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissao` (
  `id_permissao` int NOT NULL AUTO_INCREMENT,
  `id_funcionario` int DEFAULT NULL,
  `descricao` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_permissao`),
  KEY `id_funcionario` (`id_funcionario`),
  CONSTRAINT `permissao_ibfk_1` FOREIGN KEY (`id_funcionario`) REFERENCES `funcionario` (`id_funcionario`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissao`
--

LOCK TABLES `permissao` WRITE;
/*!40000 ALTER TABLE `permissao` DISABLE KEYS */;
INSERT INTO `permissao` VALUES (7,1,'funcionarioCriar','2025-05-30 09:34:15');
/*!40000 ALTER TABLE `permissao` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produto`
--

DROP TABLE IF EXISTS `produto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produto` (
  `id_produto` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `descricao` text,
  `marca` varchar(100) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `peso` decimal(6,2) NOT NULL DEFAULT '0.00',
  `disponivel` tinyint(1) NOT NULL DEFAULT '1',
  `id_categoria` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `imagem` varchar(255) DEFAULT NULL,
  `em_promocao` tinyint(1) DEFAULT '0',
  `percentual_desconto` decimal(5,2) DEFAULT NULL,
  `preco_promocional` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id_produto`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `produto_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produto`
--

LOCK TABLES `produto` WRITE;
/*!40000 ALTER TABLE `produto` DISABLE KEYS */;
INSERT INTO `produto` VALUES (1,'MX93s','Comando preto sem fios para estores e grades de enrolar - MX93.','motorlinee',29.00,0.15,1,1,'2025-04-07 16:01:00','2025-06-09 11:28:23','uploads/produto/produto_6823963d74f85.webp',0,NULL,NULL),(6,'MP205','Pirilampo universal LED com suporte adaptável a instalação vertical e horizontal, Compatível com todo tipo de centrais Motorline; Alimentação desde 12V a 230V AC e DC; Programável com luz intermitente e fixa.','Pirilampo Universal LED - MP205',25.83,0.50,1,1,NULL,'2025-06-09 11:28:23','uploads/produto/produto_682396b610201.webp',0,NULL,NULL),(8,'ROLLS','KIT automático até 12m2 , calhe 3mts\r\n(Limitado ao STOCK e sob consulta)','Meganor',40.00,8.00,1,1,NULL,'2025-06-09 11:28:23','uploads/produto/produto_682398edb7840.webp',0,NULL,NULL),(9,'Spray Super Detergente P210','O Spray Super Detergente P 210 limpa e desengordura todo o tipo de superfícies','PECOL',20.00,0.50,1,24,NULL,'2025-06-09 11:28:23','uploads/produto/produto_68239f04167c6.webp',0,NULL,NULL),(18,' Portões de Batente','Dispomos de uma gama completa de motores para portões de batente com design único e matérias-primas inovadoras. Este tipo de automatismos, eletromecânicos, articulados ou soterrados, permitem abertura rotativa através do eixo ou de\r\ndobradiças, com 1 ou 2 folhas de vários pesos e com ou sem fim-de-curso elétrico.\r\nExplore as nossas soluções e encontre o automatismo ideal para si.','Meganor',200.00,8.00,1,2,'2025-05-15 13:13:10','2025-06-09 11:28:23','uploads/produto/produto_6825cc462bb0a.webp',0,NULL,NULL),(35,'Turbo Barreira Automática','Garanta um controlo de acessos eficiente com a barreira automática TURBO. Equipada com um motor sem escovas (brushless) de 24Vdc, esta barreira proporciona rapidez, resistência e durabilidade.','motorline',1500.00,51.00,1,12,'2025-05-29 11:14:08','2025-06-09 11:28:23','uploads/produto/produto_6838337075e18.webp',0,NULL,NULL),(36,'MCS01 / MS01','Central desenvolvida para trabalhar em conjunto com semáforos de controlo de passagem de veículos em locais estreitos com duplo sentido, como por exemplo, entradas e saídas de garagens, túneis ou pontes.','motorline',500.00,1.95,1,12,'2025-05-29 11:29:30','2025-06-09 11:28:23','uploads/produto/produto_6838370805fc2.webp',0,NULL,NULL),(37,'KFM','Automatismo para portões de fole, correr, seccionados e outras aplicações de grande porte.','motorline',10.00,10.00,1,2,'2025-05-29 11:41:16','2025-06-09 11:28:23','uploads/produto/produto_683839cb7c75e.webp',0,NULL,NULL),(38,'SENSOR DE PORTA','Sensor Wireless de segurança para  porta de serviço.','Meganor',15.00,0.20,1,2,'2025-05-29 15:10:12','2025-06-09 11:28:23','uploads/produto/produto_68386ac39a532.webp',0,NULL,NULL),(44,'DYNAMOS','dynamo tttttttwvhjdc,flwknj<b asc asca.ekufwekjf','Meganor',500.00,4.00,0,12,'2025-06-09 18:22:19','2025-06-09 18:22:19','uploads/produto/produto_6847184bb1c1e.webp',0,NULL,NULL);
/*!40000 ALTER TABLE `produto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `variacaoproduto`
--

DROP TABLE IF EXISTS `variacaoproduto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `variacaoproduto` (
  `id_variacao` int NOT NULL AUTO_INCREMENT,
  `id_produto` int DEFAULT NULL,
  `cor` varchar(50) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT '1',
  `manual_instrucao` varchar(255) DEFAULT NULL,
  `video_instalacao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_variacao`),
  KEY `id_produto` (`id_produto`),
  CONSTRAINT `variacaoproduto_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `variacaoproduto`
--

LOCK TABLES `variacaoproduto` WRITE;
/*!40000 ALTER TABLE `variacaoproduto` DISABLE KEYS */;
INSERT INTO `variacaoproduto` VALUES (1,1,'cinza',1,NULL,''),(2,1,'castanho',0,NULL,NULL),(3,1,'azul',0,NULL,NULL),(5,6,'k',1,'uploads/manuals/manual_1748622158.pdf','https://vimeo.com/138304008'),(6,6,'vermelho',1,NULL,NULL),(7,6,'vermelho',1,NULL,NULL),(8,6,'azul',1,NULL,NULL),(9,6,'azul',1,NULL,NULL),(10,6,'azul',1,NULL,NULL),(11,6,'violeta',1,NULL,NULL),(14,38,'vermelho',0,'uploads/manuals/manual_1748622713.pdf','https://vimeo.com/138304008'),(15,38,'castanho',0,NULL,NULL),(16,NULL,NULL,1,NULL,''),(17,38,NULL,0,NULL,''),(18,38,'qazd',0,NULL,'https://vimeo.com/138304008'),(20,35,'castanho',1,'uploads/manuals/manual_1748620254.pdf','https://vimeo.com/138304008'),(21,NULL,'',1,'',''),(22,35,'',1,'uploads/manuals/manual_1748621477.pdf','https://vimeo.com/138304008'),(23,35,'ca',1,'',''),(24,35,'fgvbn',1,'',''),(25,38,'verde',1,'','https://vimeo.com/138304008'),(30,6,'castanho',1,'uploads/manuals/manual_1748628669.pdf','https://vimeo.com/138304008'),(31,8,'castanho',1,'uploads/manuals/manual_1748628696.pdf','https://vimeo.com/138304008'),(32,9,'vermelho',1,'uploads/manuals/manual_1748628716.pdf','https://vimeo.com/138304008'),(33,35,'Preto',1,'uploads/manuals/manual_1748628742.pdf','https://vimeo.com/138304008'),(34,36,'Preto',1,'uploads/manuals/manual_1748628769.pdf','https://vimeo.com/138304008'),(38,18,'Preto',1,'uploads/manuals/manual_1748628868.pdf','https://vimeo.com/138304008'),(40,37,'castanho',1,'uploads/manuals/manual_1748628929.pdf','https://vimeo.com/138304008'),(41,44,'rosa',1,'uploads/manuals/manual_1749490090.pdf','https://vimeo.com/138304008');
/*!40000 ALTER TABLE `variacaoproduto` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-06-10 19:27:48
