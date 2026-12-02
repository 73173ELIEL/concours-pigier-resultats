-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 21 mai 2026 à 17:15
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `vericationresultat`
--

-- --------------------------------------------------------

--
-- Structure de la table `candidtas`
--

DROP TABLE IF EXISTS `candidtas`;
CREATE TABLE IF NOT EXISTS `candidtas` (
  `MatCandidat` varchar(7) COLLATE utf8mb4_general_ci NOT NULL,
  `NomCandidat` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `PrenCandidat` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `DateNaissCandidat` date NOT NULL,
  `FiliereCandidat` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`MatCandidat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- (Données retirées : base livrée vide)
--


-- --------------------------------------------------------

--
-- Structure de la table `note`
--

DROP TABLE IF EXISTS `note`;
CREATE TABLE IF NOT EXISTS `note` (
  `idNote` int NOT NULL AUTO_INCREMENT,
  `infooralNote` decimal(4,2) NOT NULL,
  `infoecritNote` decimal(4,2) NOT NULL,
  `AnglecritNote` decimal(4,2) NOT NULL,
  `AngloralNote` decimal(4,2) NOT NULL,
  `MatCandidat` varchar(7) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idNote`),
  KEY `MatCandidat` (`MatCandidat`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- (Données retirées : base livrée vide)
--

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
