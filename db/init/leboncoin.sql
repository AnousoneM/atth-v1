-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Base de données : `atth`
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `atth` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `atth`;

-- --------------------------------------------------------
-- Table `users` (utilisateur)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `u_id` int(11) NOT NULL AUTO_INCREMENT,
  `u_email` varchar(50) NOT NULL,
  `u_password` varchar(255) NOT NULL,
  `u_firstname` varchar(50) NOT NULL,
  `u_lastname` varchar(50) NOT NULL,
  `u_role` varchar(20) NOT NULL DEFAULT 'user',
  `u_username` varchar(120) NOT NULL,
  `u_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`u_id`),
  UNIQUE KEY `u_email` (`u_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Tables retrouvées dans Loopingatth.loo (QR code, abonnement, match, entrée match)
-- --------------------------------------------------------

-- `match` est un mot réservé/fonction (MATCH ... AGAINST) : on utilise `matches`
CREATE TABLE IF NOT EXISTS `matches` (
  `m_id` int(11) NOT NULL AUTO_INCREMENT,
  `m_competition` varchar(100) NOT NULL,
  `m_adversaire` varchar(100) NOT NULL,
  `m_date_match` datetime NOT NULL,
  `m_lieu` varchar(120) NOT NULL,
  PRIMARY KEY (`m_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `abonnements` (
  `ab_id` int(11) NOT NULL AUTO_INCREMENT,
  `ab_type_abonnement` varchar(60) NOT NULL,
  `ab_date_debut` date NOT NULL,
  `ab_date_fin` date NOT NULL,
  `u_id` int(11) NOT NULL,
  PRIMARY KEY (`ab_id`),
  KEY `u_id` (`u_id`),
  CONSTRAINT `abonnements_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table de liaison User <-> Match + scan
CREATE TABLE IF NOT EXISTS `entrees_match` (
  `em_id` int(11) NOT NULL AUTO_INCREMENT,
  `u_id` int(11) NOT NULL,
  `m_id` int(11) NOT NULL,
  `em_date_scan` datetime DEFAULT NULL,
  `em_est_valide` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`em_id`),
  KEY `u_id` (`u_id`),
  KEY `m_id` (`m_id`),
  UNIQUE KEY `uniq_user_match` (`u_id`, `m_id`),
  CONSTRAINT `entrees_match_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE,
  CONSTRAINT `entrees_match_ibfk_2` FOREIGN KEY (`m_id`) REFERENCES `matches` (`m_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `qr_codes` (
  `qr_id` int(11) NOT NULL AUTO_INCREMENT,
  `qr_code` varchar(255) NOT NULL,
  `u_id` int(11) NOT NULL,
  `m_id` int(11) NOT NULL,
  `qr_created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`qr_id`),
  UNIQUE KEY `uniq_qr_code` (`qr_code`),
  KEY `u_id` (`u_id`),
  KEY `m_id` (`m_id`),
  CONSTRAINT `qr_codes_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `users` (`u_id`) ON DELETE CASCADE,
  CONSTRAINT `qr_codes_ibfk_2` FOREIGN KEY (`m_id`) REFERENCES `matches` (`m_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =========================
-- Media (photos / galerie)
-- =========================
CREATE TABLE IF NOT EXISTS `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page` varchar(60) NOT NULL DEFAULT 'home',
  `rubrique_slug` varchar(100) DEFAULT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_filename` (`filename`),
  KEY `idx_page` (`page`),
  KEY `idx_rubrique_slug` (`rubrique_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



-- =========================
-- Rubriques (mini CMS)
-- =========================
CREATE TABLE IF NOT EXISTS `rubriques` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `contenu` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
