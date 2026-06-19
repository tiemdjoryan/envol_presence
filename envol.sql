-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 19 juin 2026 à 11:46
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `envol`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

DROP TABLE IF EXISTS `administrateur`;
CREATE TABLE IF NOT EXISTS `administrateur` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `nom_admin` varchar(20) NOT NULL,
  `prenom_admin` varchar(20) NOT NULL,
  `sexe_admin` char(1) NOT NULL,
  `email_admin` varchar(200) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `email_admin` (`email_admin`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `administrateur`
--

INSERT INTO `administrateur` (`id_admin`, `nom_admin`, `prenom_admin`, `sexe_admin`, `email_admin`, `mot_de_passe`) VALUES
(1, 'FANKEM', 'MICHAEL', 'M', 'fankemmichael@gmail.com', '$2y$10$ClcrZXTrObrg95yGvm.iO.xMqpl7OJTTO1J6cWqnKQJWd4Bh.ZCdi');

-- --------------------------------------------------------

--
-- Structure de la table `arrivee`
--

DROP TABLE IF EXISTS `arrivee`;
CREATE TABLE IF NOT EXISTS `arrivee` (
  `id_arrivee` int NOT NULL AUTO_INCREMENT,
  `heure` time NOT NULL,
  `date_jour` date NOT NULL,
  `id_stagiaire` int DEFAULT NULL,
  `statut` varchar(50) DEFAULT 'present',
  PRIMARY KEY (`id_arrivee`),
  KEY `fk_stagiaire` (`id_stagiaire`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `arrivee`
--

INSERT INTO `arrivee` (`id_arrivee`, `heure`, `date_jour`, `id_stagiaire`, `statut`) VALUES
(1, '12:09:36', '2026-06-08', 36, 'absent'),
(2, '08:21:05', '2026-06-09', 36, 'present'),
(3, '00:00:00', '2026-06-11', 36, 'absent_permission'),
(4, '15:06:32', '2026-06-10', 36, 'absent'),
(5, '16:50:57', '2026-06-10', 37, 'absent'),
(6, '10:40:03', '2026-06-11', 37, 'absent'),
(7, '22:56:13', '2026-06-12', 37, 'absent'),
(8, '22:57:40', '2026-06-12', 36, 'absent'),
(9, '12:10:49', '2026-06-16', 36, 'absent');

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

DROP TABLE IF EXISTS `demande`;
CREATE TABLE IF NOT EXISTS `demande` (
  `id_demande` int NOT NULL AUTO_INCREMENT,
  `jour_demande` date DEFAULT NULL,
  `id_stagiaire` int DEFAULT NULL,
  `id_permission` int DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'en_attente',
  PRIMARY KEY (`id_demande`),
  KEY `fk_stagiaire` (`id_stagiaire`),
  KEY `fk_permission` (`id_permission`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`id_demande`, `jour_demande`, `id_stagiaire`, `id_permission`, `statut`) VALUES
(12, '2026-06-08', 36, 14, 'acceptee'),
(13, '2026-06-10', 36, 15, 'Acceptée'),
(14, '2026-06-10', 36, 16, 'en_attente '),
(15, '2026-06-10', 36, 17, 'en_attente '),
(16, '2026-06-10', 36, 18, 'Acceptée');

-- --------------------------------------------------------

--
-- Structure de la table `formateur`
--

DROP TABLE IF EXISTS `formateur`;
CREATE TABLE IF NOT EXISTS `formateur` (
  `id_formateur` int NOT NULL AUTO_INCREMENT,
  `nom_formateur` varchar(20) NOT NULL,
  `prenom_formateur` varchar(20) NOT NULL,
  `sexe` char(1) NOT NULL,
  `specialite` varchar(20) NOT NULL,
  `email_formateur` varchar(200) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` decimal(10,0) DEFAULT NULL,
  PRIMARY KEY (`id_formateur`),
  UNIQUE KEY `email_formateur` (`email_formateur`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

DROP TABLE IF EXISTS `formation`;
CREATE TABLE IF NOT EXISTS `formation` (
  `id_formation` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(20) NOT NULL,
  `description_f` varchar(20) NOT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `id_formateur` int DEFAULT NULL,
  PRIMARY KEY (`id_formation`),
  KEY `fk_formateur` (`id_formateur`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `formation`
--

INSERT INTO `formation` (`id_formation`, `libelle`, `description_f`, `date_debut`, `date_fin`, `id_formateur`) VALUES
(32, 'Développement d\'appl', '', '0000-00-00', '0000-00-00', 11),
(30, 'INFORMATIQUE', 'orff', '2026-06-18', '2026-06-18', 0),
(26, 'INFORMATIQUE', 'orfd', '2026-05-06', '2026-06-01', 0),
(27, '', '', '0000-00-00', '0000-00-00', 0),
(28, 'ss', '', '0000-00-00', '0000-00-00', 0),
(29, 'INFOGRAPHIE', '', '2026-06-25', '2026-06-27', 0);

-- --------------------------------------------------------

--
-- Structure de la table `permission`
--

DROP TABLE IF EXISTS `permission`;
CREATE TABLE IF NOT EXISTS `permission` (
  `id_permission` int NOT NULL AUTO_INCREMENT,
  `motif` varchar(50) NOT NULL,
  `date_permission` date DEFAULT NULL,
  `estimation_duree` varchar(30) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_permission`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `permission`
--

INSERT INTO `permission` (`id_permission`, `motif`, `date_permission`, `estimation_duree`, `description`) VALUES
(14, 'permis de conduire', '2026-06-11', ' 2 jours', 'j\'ai un examen de permis a passé ce jeudi '),
(15, 'permis de conduire', '2026-06-12', ' 2 jours', 'j\'ai un examen de conduite'),
(16, 'urgence familiale', '2026-06-15', '3 jours', 'reunion au village'),
(17, 'urgence familiale', '2026-06-15', '3 jours', 'reunion au village'),
(18, 'urgence familiale', '2026-06-12', '3 jours', 'bb');

-- --------------------------------------------------------

--
-- Structure de la table `secretaire`
--

DROP TABLE IF EXISTS `secretaire`;
CREATE TABLE IF NOT EXISTS `secretaire` (
  `id_secretaire` int NOT NULL AUTO_INCREMENT,
  `nom_secretaire` varchar(20) NOT NULL,
  `prenom_secretaire` varchar(20) NOT NULL,
  `email_secretaire` varchar(200) NOT NULL,
  `id_permission` int DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  PRIMARY KEY (`id_secretaire`),
  UNIQUE KEY `email_secretaire` (`email_secretaire`),
  KEY `fk_permission` (`id_permission`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `secretaire`
--

INSERT INTO `secretaire` (`id_secretaire`, `nom_secretaire`, `prenom_secretaire`, `email_secretaire`, `id_permission`, `mot_de_passe`) VALUES
(12, 'METIEDAM', 'HELENE', 'helene@gmail.com', NULL, '$2y$10$3dVNyMildJVYfVqcnsvJC.gjVUBCBGjLhdXx6XesKdysFO30b5CUy');

-- --------------------------------------------------------

--
-- Structure de la table `stagiaire`
--

DROP TABLE IF EXISTS `stagiaire`;
CREATE TABLE IF NOT EXISTS `stagiaire` (
  `id_stagiaire` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(20) NOT NULL,
  `prenom` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `date_naissance` date NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `etablissement` varchar(20) DEFAULT NULL,
  `id_formation` int DEFAULT NULL,
  PRIMARY KEY (`id_stagiaire`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_stagiaire_formation` (`id_formation`)
) ENGINE=MyISAM AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `stagiaire`
--

INSERT INTO `stagiaire` (`id_stagiaire`, `nom`, `prenom`, `email`, `date_naissance`, `mot_de_passe`, `etablissement`, `id_formation`) VALUES
(36, 'TIEMDJO', 'BRANDOLPH', 'brandolphryan@gmail.com', '2008-01-26', '$2y$10$eRvqE5SpUpUK.rE54.lCQuPYzo6hfciMIyW/9ieEI0oK0Qlj3cyfC', NULL, 30),
(37, 'TEWALO', 'ANGE', 'ange@gmail.com', '2006-05-05', '$2y$10$2EAH5YUDGFwGoIkBj2CkOucCOY8O7tRopTz.x4.JWEEejXQoT6qse', NULL, 30);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
