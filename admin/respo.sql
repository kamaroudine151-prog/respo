-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 05 jan. 2026 à 11:58
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `respo`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id_admin` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id_admin`, `nom`, `prenom`, `email`, `mot_de_passe`) VALUES
(1, 'KOUDORO', 'kamarou Dine', 'kamaroudine151@gmail.com', '$2y$10$UF1vLvC9MUQ.wO1nhxJENeS0Sq0lSLtLsUXBnFw9ZgEfd54.w7U32'),
(4, 'Momo', 'Toto', 'kamaroudine@gmail.com', '$2y$10$hRvky/nXE/q9frPIY5vRYub3tEVR2v4iQ/hyTvg29WpA7M33SqizO');

-- --------------------------------------------------------

--
-- Structure de la table `candidatures`
--

CREATE TABLE `candidatures` (
  `id_candidature` int(11) NOT NULL,
  `etudiant_id` int(11) DEFAULT NULL,
  `id_classe` int(11) NOT NULL,
  `poste` enum('1er','2e') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `candidatures`
--

INSERT INTO `candidatures` (`id_candidature`, `etudiant_id`, `id_classe`, `poste`) VALUES
(1, 1, 1, '1er'),
(2, 1, 1, '2e'),
(3, 2, 1, '1er'),
(4, 5, 1, '1er');

-- --------------------------------------------------------

--
-- Structure de la table `classes`
--

CREATE TABLE `classes` (
  `id_classe` int(11) NOT NULL,
  `nom_classe` varchar(50) NOT NULL,
  `statut_vote` enum('en_cours','termine','resultat_proclame') DEFAULT 'en_cours'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `classes`
--

INSERT INTO `classes` (`id_classe`, `nom_classe`, `statut_vote`) VALUES
(1, 'L2 IRT G4', 'en_cours'),
(2, 'L2 IRT G5', 'en_cours');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `id_etudiant` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `prenom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `classe_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`id_etudiant`, `nom`, `prenom`, `email`, `classe_id`) VALUES
(1, 'KOUDORO', 'Kamarou Dine', 'kamaroudine151@gmail.com', 2),
(2, 'kamarou', 'Dine', 'kamaroudine@gmail.com', 1),
(5, 'toto', 'momo', 'totomomo@gmail.com', 1),
(6, 'dodo', 'dodo', 'dodo@gmail.com', 1),
(7, 'imi', 'imi', 'imi@gmail.com', 1),
(8, 'kamarou', 'Dine', 'kamaroudine@gmai.com', 1);

-- --------------------------------------------------------

--
-- Structure de la table `logs`
--

CREATE TABLE `logs` (
  `id_log` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `parametres_systeme`
--

CREATE TABLE `parametres_systeme` (
  `id` int(11) NOT NULL,
  `nom_systeme` varchar(100) NOT NULL DEFAULT 'Sɔ́mí Sɔ́mí'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parametres_systeme`
--

INSERT INTO `parametres_systeme` (`id`, `nom_systeme`) VALUES
(1, 'Sɔ́mí Sɔ́mí');

-- --------------------------------------------------------

--
-- Structure de la table `parametres_vote`
--

CREATE TABLE `parametres_vote` (
  `id_param` int(11) NOT NULL,
  `id_classe` int(11) NOT NULL,
  `debut_vote` datetime NOT NULL,
  `fin_vote` datetime NOT NULL,
  `actif` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parametres_vote`
--

INSERT INTO `parametres_vote` (`id_param`, `id_classe`, `debut_vote`, `fin_vote`, `actif`) VALUES
(1, 1, '2026-01-04 22:13:00', '2026-01-04 22:20:00', 1);

-- --------------------------------------------------------

--
-- Structure de la table `systeme_vote`
--

CREATE TABLE `systeme_vote` (
  `id` int(11) NOT NULL DEFAULT 1,
  `statut` enum('ouvert','resultats','ferme') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `systeme_vote`
--

INSERT INTO `systeme_vote` (`id`, `statut`) VALUES
(1, 'ouvert');

-- --------------------------------------------------------

--
-- Structure de la table `vote`
--

CREATE TABLE `vote` (
  `id_vote` int(11) NOT NULL,
  `votant_id` int(11) NOT NULL,
  `candidat_1er_id` int(11) NOT NULL,
  `candidat_2e_id` int(11) NOT NULL,
  `date_vote` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vote`
--

INSERT INTO `vote` (`id_vote`, `votant_id`, `candidat_1er_id`, `candidat_2e_id`, `date_vote`) VALUES
(1, 1, 1, 2, '2026-01-04 02:27:28'),
(2, 2, 1, 2, '2026-01-04 21:55:33');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `candidatures`
--
ALTER TABLE `candidatures`
  ADD PRIMARY KEY (`id_candidature`),
  ADD KEY `etudiant_id` (`etudiant_id`),
  ADD KEY `fk_candidatures_classe` (`id_classe`);

--
-- Index pour la table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id_classe`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`id_etudiant`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `classe_id` (`classe_id`);

--
-- Index pour la table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `parametres_systeme`
--
ALTER TABLE `parametres_systeme`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `parametres_vote`
--
ALTER TABLE `parametres_vote`
  ADD PRIMARY KEY (`id_param`),
  ADD KEY `id_classe` (`id_classe`);

--
-- Index pour la table `systeme_vote`
--
ALTER TABLE `systeme_vote`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `vote`
--
ALTER TABLE `vote`
  ADD PRIMARY KEY (`id_vote`),
  ADD UNIQUE KEY `votant_id` (`votant_id`),
  ADD KEY `candidat_1er_id` (`candidat_1er_id`),
  ADD KEY `candidat_2e_id` (`candidat_2e_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `candidatures`
--
ALTER TABLE `candidatures`
  MODIFY `id_candidature` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `classes`
--
ALTER TABLE `classes`
  MODIFY `id_classe` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `id_etudiant` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `logs`
--
ALTER TABLE `logs`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `parametres_systeme`
--
ALTER TABLE `parametres_systeme`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `parametres_vote`
--
ALTER TABLE `parametres_vote`
  MODIFY `id_param` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `vote`
--
ALTER TABLE `vote`
  MODIFY `id_vote` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `candidatures`
--
ALTER TABLE `candidatures`
  ADD CONSTRAINT `candidatures_ibfk_1` FOREIGN KEY (`etudiant_id`) REFERENCES `etudiants` (`id_etudiant`),
  ADD CONSTRAINT `fk_candidatures_classe` FOREIGN KEY (`id_classe`) REFERENCES `classes` (`id_classe`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD CONSTRAINT `etudiants_ibfk_1` FOREIGN KEY (`classe_id`) REFERENCES `classes` (`id_classe`);

--
-- Contraintes pour la table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `admins` (`id_admin`) ON DELETE CASCADE;

--
-- Contraintes pour la table `parametres_vote`
--
ALTER TABLE `parametres_vote`
  ADD CONSTRAINT `parametres_vote_ibfk_1` FOREIGN KEY (`id_classe`) REFERENCES `classes` (`id_classe`) ON DELETE CASCADE;

--
-- Contraintes pour la table `vote`
--
ALTER TABLE `vote`
  ADD CONSTRAINT `vote_ibfk_1` FOREIGN KEY (`votant_id`) REFERENCES `etudiants` (`id_etudiant`),
  ADD CONSTRAINT `vote_ibfk_2` FOREIGN KEY (`candidat_1er_id`) REFERENCES `candidatures` (`id_candidature`),
  ADD CONSTRAINT `vote_ibfk_3` FOREIGN KEY (`candidat_2e_id`) REFERENCES `candidatures` (`id_candidature`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
