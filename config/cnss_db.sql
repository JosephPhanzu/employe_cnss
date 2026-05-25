-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 25, 2026 at 02:16 AM
-- Server version: 8.2.0
-- PHP Version: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cnss_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

DROP TABLE IF EXISTS `agents`;
CREATE TABLE IF NOT EXISTS `agents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mdp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `code` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id`, `nom`, `email`, `mdp`, `code`, `create_at`) VALUES
(1, 'cnss congo', 'cnss@cnss.org', '$2y$10$RQgP6/j55QAFl2h8nlLJfeFy/wcmQVnkBK0mtmBIs4.Lhv1ABHsDa', '6a34c886bd24d9e6476075c0546cbb17', '2026-04-09 20:38:03');

-- --------------------------------------------------------

--
-- Table structure for table `bordereaux`
--

DROP TABLE IF EXISTS `bordereaux`;
CREATE TABLE IF NOT EXISTS `bordereaux` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code_employeur` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `code_agent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `date_demande` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `date_validation` timestamp NULL DEFAULT NULL,
  `statut` enum('en_attente','valide','rejete') DEFAULT 'en_attente',
  `code` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `agent_id` (`code_agent`(250)),
  KEY `idx_bordereau` (`code_employeur`(250))
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cotisations`
--

DROP TABLE IF EXISTS `cotisations`;
CREATE TABLE IF NOT EXISTS `cotisations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code_employe` varchar(255) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `date_paiement` date DEFAULT NULL,
  `statut` enum('Payé','Non payé','En attente') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'En attente',
  `numero_paiement` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nom_tit_carte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `code` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_employe` (`code_employe`(250))
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cotisations`
--

INSERT INTO `cotisations` (`id`, `code_employe`, `montant`, `date_paiement`, `statut`, `numero_paiement`, `nom_tit_carte`, `code`, `create_at`) VALUES
(1, '39569226dca8314701c809acae6e29d6', 56250.00, '2026-04-17', 'Payé', '2123 3255 5432 6654', 'Joseph Phanzu', '906962e8c5b8a3be989e2674841a7e9d', '2026-04-10 16:30:29'),
(2, 'dad74a0920151cde687e7d07aae0f766', 30000.00, '2026-04-10', 'Payé', '2761890165437615', 'Joseph Phanzu', '989ff400729dc51ec5d3beff645134c7', '2026-04-10 16:31:34'),
(3, 'e8653908e5b5fe1df2a496bd9b15aa0f', 52500.00, '2026-04-17', 'Payé', '1731 1234 1242 1231', 'Joseph Phanzu', 'bb952d61808baa1077c6e953e660a043', '2026-04-17 17:37:39'),
(4, 'e575f789f509acade0f5bc5d0a7f1a59', 150000.00, '2026-04-17', 'Payé', '1234 5678 9012 3456', 'Joseph Phanzu', '39b6056b873c2e500e9c3a4dbff8dbbc', '2026-04-17 22:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `employes`
--

DROP TABLE IF EXISTS `employes`;
CREATE TABLE IF NOT EXISTS `employes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code_employeur` varchar(255) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `telephone` varchar(255) NOT NULL,
  `sexe` enum('Homme','Femme') NOT NULL,
  `salaire` decimal(10,2) NOT NULL,
  `montant_cotisation` decimal(10,2) DEFAULT NULL,
  `date_embauche` date DEFAULT NULL,
  `statut` enum('actif','inactif') DEFAULT 'actif',
  `code` varchar(255) NOT NULL,
  `matricule` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_employeur` (`code_employeur`(250))
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employes`
--

INSERT INTO `employes` (`id`, `code_employeur`, `nom`, `prenom`, `telephone`, `sexe`, `salaire`, `montant_cotisation`, `date_embauche`, `statut`, `code`, `matricule`, `create_at`) VALUES
(1, 'f80e44fa11b6e6d8dd295bf0c04412bd', 'PHUNDI', 'NADINE', '0856931552', 'Femme', 375000.00, 56250.00, '2026-03-25', 'actif', '39569226dca8314701c809acae6e29d6', '2024AII103', '2026-04-10 16:30:29'),
(2, 'f80e44fa11b6e6d8dd295bf0c04412bd', 'Onatra', 'NAOMIE', '0856931552', 'Femme', 200000.00, 30000.00, '2026-04-01', 'actif', 'dad74a0920151cde687e7d07aae0f766', '2024AII101', '2026-04-10 16:31:34'),
(3, 'f80e44fa11b6e6d8dd295bf0c04412bd', 'TATI', 'Pascal', '0856931766', 'Homme', 350000.00, 52500.00, '2025-10-10', 'actif', 'e8653908e5b5fe1df2a496bd9b15aa0f', '2024AII210', '2026-04-17 17:37:39'),
(4, 'f80e44fa11b6e6d8dd295bf0c04412bd', 'LELO', 'Tan', '0814563259', 'Homme', 1000000.00, 150000.00, '2026-04-01', 'actif', 'e575f789f509acade0f5bc5d0a7f1a59', '2024AII310', '2026-04-17 22:52:55');

-- --------------------------------------------------------

--
-- Table structure for table `employeurs`
--

DROP TABLE IF EXISTS `employeurs`;
CREATE TABLE IF NOT EXISTS `employeurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `adresse` text,
  `telephone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `mdp` varchar(255) NOT NULL,
  `statut` enum('actif','inactif') DEFAULT 'actif',
  `code` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employeurs`
--

INSERT INTO `employeurs` (`id`, `nom`, `adresse`, `telephone`, `email`, `mdp`, `statut`, `code`, `create_at`) VALUES
(1, 'DGDA', 'Kasa-vubu n°1', '0899987654', 'dgdaboma@cnss.org', '$2y$10$jfJltV0VSqUBFgB7OjyBLOm8MdWRpJyB1VUI2GglxWxhwelNYhFZm', 'actif', 'f80e44fa11b6e6d8dd295bf0c04412bd', '2026-04-10 11:14:12'),
(2, 'Onatra', 'Kasa-vubu n°2', '0856931552', 'onatraboma@cnss.org', '$2y$10$mPfEcH.fCEDUmWRF.dDFjOK/mtmFsTrbJezWMXbmrT7udNi7qKqi2', 'actif', '245e347be57f8f8de49fd846019a01ad', '2026-04-10 12:56:26');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `attempt_key` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `identifier` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scope` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'default',
  `attempt_count` int NOT NULL DEFAULT '0',
  `first_attempt_at` datetime DEFAULT NULL,
  `last_attempt_at` datetime DEFAULT NULL,
  `locked_until` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attempt_key` (`attempt_key`),
  KEY `idx_login_attempt_identifier` (`identifier`),
  KEY `idx_login_attempt_scope` (`scope`),
  KEY `idx_login_attempt_locked_until` (`locked_until`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

DROP TABLE IF EXISTS `permission`;
CREATE TABLE IF NOT EXISTS `permission` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` varchar(255) NOT NULL,
  `peut_connecter` int NOT NULL,
  `peut_gerer` int NOT NULL,
  `code_user` varchar(255) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `type`, `peut_connecter`, `peut_gerer`, `code_user`, `create_at`) VALUES
(1, 'cnss', 1, 1, '6a34c886bd24d9e6476075c0546cbb17', '2026-04-09 20:40:17'),
(2, 'Employeur', 1, 1, 'f80e44fa11b6e6d8dd295bf0c04412bd', '2026-04-10 11:14:12'),
(3, 'Employeur', 1, 1, '245e347be57f8f8de49fd846019a01ad', '2026-04-10 12:56:26');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
