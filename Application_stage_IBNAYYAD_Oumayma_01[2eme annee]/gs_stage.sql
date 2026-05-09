-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 26 juin 2024 à 00:55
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
-- Base de données : `gs_stage`
--

-- --------------------------------------------------------

--
-- Structure de la table `demande_stage`
--

CREATE TABLE `demande_stage` (
  `id_demande` int(11) NOT NULL,
  `specailite` varchar(255) NOT NULL,
  `date_deput` date NOT NULL,
  `date_fin` date NOT NULL,
  `cv` varchar(255) NOT NULL,
  `type_satge` varchar(50) DEFAULT NULL,
  `id_stagaire` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demande_stage`
--

INSERT INTO `demande_stage` (`id_demande`, `specailite`, `date_deput`, `date_fin`, `cv`, `type_satge`, `id_stagaire`) VALUES
(16, 'Systemes Informatiques', '2024-06-12', '2024-07-12', 'uploads/', 'Pratique accompagné', 44),
(17, 'Systemes Informatiques', '2024-06-12', '2024-06-12', 'uploads/', 'Pratique accompagné', 47),
(18, 'Services Communautaires', '2024-06-13', '2024-06-13', 'uploads/', 'Pratique accompagné', 49),
(19, 'Systemes Informatiques', '2024-06-13', '2024-06-13', 'uploads/', 'D&#039;observation et d&#039;initiation', 51),
(20, 'Systemes Informatiques', '2024-06-13', '2024-06-13', 'uploads/', 'D&#039;observation et d&#039;initiation', 52),
(21, 'Systemes Informatiques', '2024-06-19', '2024-06-19', 'uploads/', 'D&#039;observation et d&#039;initiation', 57),
(22, 'Systemes Informatiques', '2024-07-01', '2024-07-30', 'uploads/', 'Pratique accompagné', 58),
(23, 'Systemes Informatiques', '2024-07-01', '2024-07-31', 'uploads/', 'Pratique accompagné', 59),
(26, 'Services Communautaires', '2024-06-30', '2024-07-31', 'uploads/', 'Pratique accompagné', 63);

-- --------------------------------------------------------

--
-- Structure de la table `log_user`
--

CREATE TABLE `log_user` (
  `id_log` int(11) NOT NULL,
  `nom_utilisateur` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(100) NOT NULL,
  `date_log` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reponse`
--

CREATE TABLE `reponse` (
  `id_reponse` int(11) NOT NULL,
  `id_stagaire` int(11) DEFAULT NULL,
  `reponse` varchar(50) NOT NULL,
  `commentaire` text DEFAULT NULL,
  `date_reponse` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reponse`
--

INSERT INTO `reponse` (`id_reponse`, `id_stagaire`, `reponse`, `commentaire`, `date_reponse`) VALUES
(10, 44, 'Accepte', '', '2024-06-11'),
(11, 47, 'Accepte', 'j&#039;ai accepter votre demande', '2024-06-11'),
(12, 49, 'En attente', '&lt;p&gt;la demande est en attente&lt;/p&gt;', '2024-06-12'),
(13, 51, 'En attente', '&lt;p&gt;la demande est en attente&lt;/p&gt;', '2024-06-12'),
(14, 51, 'Accepte', '&lt;p&gt;la demande et accepter&lt;/p&gt;', '2024-06-12'),
(15, 52, 'Refuser', '', '2024-06-22'),
(16, 63, 'Accepte', '&lt;p&gt;La demande est accepte&lt;/p&gt;', '2024-06-22');

-- --------------------------------------------------------

--
-- Structure de la table `stagaire`
--

CREATE TABLE `stagaire` (
  `id_stagaire` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `telephone` varchar(10) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mdp` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stagaire`
--

INSERT INTO `stagaire` (`id_stagaire`, `nom`, `prenom`, `telephone`, `email`, `mdp`) VALUES
(43, 'oumayma', 'oumaima', '', 'labobati@gmail.com', '$2y$10$e6sPDVnLWoAKkaQVMorbG.7D12wYUJ83ciiZh8q9U08'),
(44, 'oumayma', 'oumaima', '0703626637', 'labobati@gmail.com', NULL),
(45, 'ibnayyad', 'oumayma', '', 'oumayma_ibnayyad@yahoo.com', '$2y$10$nchL3qhYt2OCn2bDX03UtuUEA6elIwtUJdeG368EHvu'),
(46, 'oumayma', 'oumaima', '', 'oumayma@gmail.com', '$2y$10$Nn5ZWieUo/AsDPe3iNzeR.sZJL7n9ALDF/90uYP2MtY'),
(47, 'ibnayyad', 'oumayma', '0703626637', 'oumayma@gmail.com', NULL),
(48, 'lahlou', 'hala', '', 'hala@gmail.com', '$2y$10$W67m4QeArzek3X3HWnglAu2d0nTTSvir5vg2coJixmn'),
(49, 'lahlou', 'hala', '0798434756', 'hala@gmail.com', NULL),
(50, 'slawiya', 'fatima', '', 'admin@admin.com', '$2y$10$NrY/bspaVumUaVerTwOnNeRIHyyOM8mCkUgA5sV756C'),
(51, 'slawiya', 'fatima', '0705948575', 'admin@admin.com', NULL),
(52, 'aize', 'yassmin', '0705948575', 'admin@admin.com', NULL),
(53, 'ibnayyad', 'dounia', '', 'dounia@gmail.com', '$2y$10$oXb3WjZCBxKMMwduU7zDpuWCWbGS9KyZWM3WdtCkQYx'),
(54, 'ibnayyad', 'dounia', '0799596466', 'dounia@gmail.com', NULL),
(55, 'ibnayyad', 'dounia', '0799596466', 'dounia@gmail.com', NULL),
(56, 'ibnayyad', 'dounia', '0799596466', 'dounia@gmail.com', NULL),
(57, 'ibnayyad', 'dounia', '0799596466', 'dounia@gmail.com', NULL),
(58, 'ibnayyad', 'oumayma', '0799596466', 'dounia@gmail.com', NULL),
(59, 'ibnayyad', 'oumayma', '0799596466', 'oumayma_ibnayyad@yahoo.com', NULL),
(60, 'ibnayyad', 'oumayma', '0799596466', 'oumayma_ibnayyad@yahoo.com', NULL),
(61, 'ibnayyad', 'oumayma', '0799596466', 'oumayma_ibnayyad@yahoo.com', NULL),
(62, 'farah', 'farah', '', 'farah@gmail.com', '$2y$10$X9kRswjmLTdQwRezseqzG.9V6LUgTLPPhY22q94tepn'),
(63, 'salmi', 'farah', '0799596466', 'farah@gmail.com', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `prenom` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mdp` varchar(20) NOT NULL,
  `permission` varchar(50) NOT NULL,
  `specialite` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id_utilisateur`, `nom`, `prenom`, `email`, `mdp`, `permission`, `specialite`) VALUES
(13, 'ibnayyad', 'oumayma', 'oumayma_ibnayyad@yahoo.com', '$2y$10$ciKydNFWA0yLV', 'directeur', 'CHOIX'),
(14, 'ibnayyad', 'dounia', 'dounia_ibnayyad@yahoo.com', '$2y$10$haG.EfdTa4nk0', 'agent', 'Systemes Informatiques'),
(15, 'lahlou', 'hala', 'hala@gmail.com', '$2y$10$3cVlKEpXyyFVN', 'agent', 'Systemes Informatiques');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `demande_stage`
--
ALTER TABLE `demande_stage`
  ADD PRIMARY KEY (`id_demande`),
  ADD KEY `id_stagaire` (`id_stagaire`);

--
-- Index pour la table `log_user`
--
ALTER TABLE `log_user`
  ADD PRIMARY KEY (`id_log`);

--
-- Index pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`id_reponse`),
  ADD KEY `id_stagaire` (`id_stagaire`);

--
-- Index pour la table `stagaire`
--
ALTER TABLE `stagaire`
  ADD PRIMARY KEY (`id_stagaire`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `demande_stage`
--
ALTER TABLE `demande_stage`
  MODIFY `id_demande` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `log_user`
--
ALTER TABLE `log_user`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reponse`
--
ALTER TABLE `reponse`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `stagaire`
--
ALTER TABLE `stagaire`
  MODIFY `id_stagaire` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demande_stage`
--
ALTER TABLE `demande_stage`
  ADD CONSTRAINT `demande_stage_ibfk_1` FOREIGN KEY (`id_stagaire`) REFERENCES `stagaire` (`id_stagaire`);

--
-- Contraintes pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD CONSTRAINT `reponse_ibfk_1` FOREIGN KEY (`id_stagaire`) REFERENCES `stagaire` (`id_stagaire`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
