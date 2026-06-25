-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 23 juin 2026 à 11:25
-- Version du serveur : 11.8.6-MariaDB-log
-- Version de PHP : 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `u881788520_jlmsemtec_bd`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `nom`, `email`, `mot_de_passe`, `date_creation`) VALUES
(1, 'Administrateur', 'admin@jlm.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '2026-04-24 20:51:19'),
(4, 'youssoupha', 'youssoupha313@gmail.com', '$2y$10$OvJmMuzO8bignLk1dbw37Ot/N5ogWLeAI7AveKvQnCn0a4G2nAkOe', '2026-05-02 01:17:30'),
(5, 'omar sene', 'omar90.sene@gmail.com', '$2y$10$ulPg8D/ywu2cMXlq6thQZe76HCmmSshJoxLPuGdsBEME8jxzo0L7u', '2026-05-02 01:18:12');

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `sujet` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `date_envoi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reponses_contacts`
--

CREATE TABLE `reponses_contacts` (
  `id` int(11) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `message_reponse` text NOT NULL,
  `date_reponse` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cotisations`
--

CREATE TABLE `cotisations` (
  `id` int(11) NOT NULL,
  `membre_id` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `mode_paiement` enum('wave','orange_money','free_money') NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `preuve` varchar(255) DEFAULT NULL,
  `statut` enum('en_attente','confirme','rejete') DEFAULT 'en_attente',
  `date_paiement` datetime DEFAULT current_timestamp(),
  `date_validation` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `categorie` enum('ideologie','reglement','diaspora','strategie','communique','autre') NOT NULL,
  `description` text DEFAULT NULL,
  `fichier` varchar(255) DEFAULT NULL,
  `date_pub` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `documents`
--

INSERT INTO `documents` (`id`, `titre`, `categorie`, `description`, `fichier`, `date_pub`) VALUES
(1, 'Idéologie du Parti', 'ideologie', 'Les fondements philosophiques et politiques du nationalisme sénégalais.', NULL, '2026-04-24 20:51:19'),
(2, 'Règlement intérieur', 'reglement', 'Les règles de fonctionnement et de discipline du Parti.', NULL, '2026-04-24 20:51:19'),
(3, 'Charte de la Diaspora', 'diaspora', 'Le rôle stratégique de la diaspora dans la construction nationale.', NULL, '2026-04-24 20:51:19'),
(4, 'Idéologie du Parti', 'ideologie', 'Les fondements philosophiques et politiques du nationalisme sénégalais.', NULL, '2026-04-24 20:55:33'),
(5, 'Règlement intérieur', 'reglement', 'Les règles de fonctionnement et de discipline du Parti.', NULL, '2026-04-24 20:55:33'),
(6, 'Charte de la Diaspora', 'diaspora', 'Le rôle stratégique de la diaspora dans la construction nationale.', NULL, '2026-04-24 20:55:33');

-- --------------------------------------------------------

--
-- Structure de la table `dons`
--

CREATE TABLE `dons` (
  `id` int(11) NOT NULL,
  `reference` varchar(30) DEFAULT NULL,
  `nom` varchar(150) DEFAULT NULL,
  `telephone` varchar(25) DEFAULT NULL,
  `montant` decimal(12,2) NOT NULL,
  `mode_paiement` enum('wave','orange_money','free_money','virement') NOT NULL,
  `message` text DEFAULT NULL,
  `anonyme` tinyint(1) DEFAULT 0,
  `statut` enum('en_attente','confirme','annule') DEFAULT 'en_attente',
  `date_don` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `dons`
--

INSERT INTO `dons` (`id`, `reference`, `nom`, `telephone`, `montant`, `mode_paiement`, `message`, `anonyme`, `statut`, `date_don`) VALUES
(1, 'DON-20260424-5131C7', NULL, '+221773004862', 2000.00, 'wave', 'j,,', 1, 'confirme', '2026-04-24 22:47:42'),
(2, 'DON-20260613-8FFB0E', NULL, '773107599', 2000.00, 'wave', 'Soutien', 1, 'en_attente', '2026-06-13 13:19:59'),
(3, 'DON-20260613-71FB72', 'Sileye ba sarr', '774428793', 100.00, 'wave', 'Aide- (simulation phase teste)', 0, 'en_attente', '2026-06-13 13:22:50');

-- --------------------------------------------------------

--
-- Structure de la table `membres`
--

CREATE TABLE `membres` (
  `id` int(11) NOT NULL,
  `numero_membre` varchar(20) DEFAULT NULL,
  `prenom` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `telephone` varchar(25) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `genre` enum('Homme','Femme') DEFAULT NULL,
  `region` varchar(60) NOT NULL,
  `departement` varchar(120) DEFAULT NULL,
  `commune` varchar(120) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `profession` varchar(150) DEFAULT NULL,
  `motivation` text DEFAULT NULL,
  `role` enum('militant','cadre','responsable_communal','responsable_diaspora') DEFAULT 'militant',
  `statut` enum('en_attente','actif','suspendu') DEFAULT 'en_attente',
  `date_adhesion` datetime DEFAULT current_timestamp(),
  `preuve_paiement` varchar(255) DEFAULT NULL,
  `statut_paiement` enum('non_paye','en_attente','confirme','rejete') DEFAULT 'non_paye',
  `carte_image` varchar(255) DEFAULT NULL,
  `carte_pdf` varchar(255) DEFAULT NULL,
  `montant_cotisation` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `membres`
--

INSERT INTO `membres` (`id`, `numero_membre`, `prenom`, `nom`, `photo`, `telephone`, `email`, `genre`, `region`, `departement`, `commune`, `pays`, `profession`, `motivation`, `role`, `statut`, `date_adhesion`, `preuve_paiement`, `statut_paiement`, `carte_image`, `carte_pdf`, `montant_cotisation`) VALUES
(1, 'JLM-875E3870', 'Gorgui', 'diagne', 'membre_69ebee9dc25bc.png', '+221773004862', 'semtec2014@gmail.com', 'Homme', 'Dakar', 'Rufisque', 'rufisque', NULL, 'CHEF D\'entreprise', 'merci', 'cadre', 'actif', '2026-04-24 22:28:45', NULL, 'non_paye', NULL, NULL, NULL),
(2, 'JLM-442464B0', 'Youssoupha', 'Gueye', 'membre_69ebfabbca80c.png', '773107599', 'youssoupha313@gmail.com', 'Homme', 'Dakar', 'Danar', 'Gueule Tapée - Fass - Colobane', NULL, 'Web master', 'Begg reew mi begg waa reewmi', 'militant', 'actif', '2026-04-24 23:20:27', NULL, 'non_paye', NULL, NULL, NULL),
(3, 'JLM-F42AB8CA', 'Gorgui', 'DIAGNE', 'membre_69ec084692d0b.jpg', '700004707', 'mamadoudiop1991@gmail.com', NULL, 'Kaolack', 'Rufisque', 'rufisque', NULL, 'chauffaure', 'eee', 'responsable_diaspora', 'actif', '2026-04-25 00:18:14', 'preuve_JLM-F42AB8CA_1777076327.png', 'confirme', 'carte_JLM-F42AB8CA.jpg', 'carte_JLM-F42AB8CA.html', 10000.00),
(4, 'JLM-61E4F7FC', 'Arona', 'Diop', 'membre_6a2ab42c18664.jpg', '771335018', 'thiers.arona@gmail.com', 'Homme', 'Dakar', 'Dakar', 'Dakar', NULL, 'Informaticien Analyste programmeur', 'Être performant dans mon rôle de manager au sein du Bureau Digital et Stratégies', 'militant', 'actif', '2026-06-11 13:12:12', NULL, 'non_paye', NULL, NULL, 5000.00),
(5, 'JLM-FDBEBDE1', 'Sileye ba', 'Sarr', 'membre_6a2d5803dc3a5.png', '774428793', 'sileyesarr96@gmail.com', 'Homme', 'Dakar', 'Pikine', 'Tivaouane Diack Sao', NULL, 'Juriste fiscaliste', NULL, 'militant', 'actif', '2026-06-13 13:15:47', NULL, 'non_paye', NULL, NULL, 5000.00),
(6, 'JLM-BC8E6CD1', 'Cheikh ibrahima fall', 'Ndime', 'membre_6a332f4b9f848.jpg', '785829374', 'lampfallndime8@gmail.com', 'Homme', 'Dakar', 'Dakar', 'Cambérène', NULL, 'Étudiant', 'Je suis étudiant en santé. Je souhaite contribuer au développement du Sénégal et participer aux activités de sensibilisation auprès des jeunes.', 'militant', 'en_attente', '2026-06-17 23:35:39', NULL, 'non_paye', NULL, NULL, 5000.00);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `reponses_contacts`
--
ALTER TABLE `reponses_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_id` (`contact_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Index pour la table `cotisations`
--
ALTER TABLE `cotisations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `dons`
--
ALTER TABLE `dons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`);

--
-- Index pour la table `membres`
--
ALTER TABLE `membres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `telephone` (`telephone`),
  ADD UNIQUE KEY `numero_membre` (`numero_membre`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reponses_contacts`
--
ALTER TABLE `reponses_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `cotisations`
--
ALTER TABLE `cotisations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `dons`
--
ALTER TABLE `dons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `membres`
--
ALTER TABLE `membres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour la table `reponses_contacts`
--
ALTER TABLE `reponses_contacts`
  ADD CONSTRAINT `fk_reponses_contacts_id` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reponses_admin_id` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
