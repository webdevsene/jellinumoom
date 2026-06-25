-- ============================================================
--  JëL Liñu Moom — Base de données
--  Créé pour MySQL 5.7+ / MariaDB 10+
-- ============================================================

CREATE DATABASE IF NOT EXISTS jlm_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jlm_db;

-- -----------------------------------------------
-- Table : membres
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS membres (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  numero_membre   VARCHAR(20) UNIQUE,
  prenom          VARCHAR(100) NOT NULL,
  nom             VARCHAR(100) NOT NULL,
  photo           VARCHAR(255) DEFAULT NULL,
  telephone       VARCHAR(25) NOT NULL UNIQUE,
  email           VARCHAR(150) DEFAULT NULL,
  genre           ENUM('Homme','Femme') DEFAULT NULL,
  region          VARCHAR(60) NOT NULL,
  departement     VARCHAR(120) DEFAULT NULL,
  commune         VARCHAR(120) DEFAULT NULL,
  pays            VARCHAR(100) DEFAULT NULL,
  profession      VARCHAR(150) DEFAULT NULL,
  motivation      TEXT DEFAULT NULL,
  role            ENUM('militant','cadre','responsable_communal','responsable_diaspora') DEFAULT 'militant',
  statut          ENUM('en_attente','actif','suspendu') DEFAULT 'en_attente',
  date_adhesion   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table : dons
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS dons (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  reference       VARCHAR(30) UNIQUE,
  nom             VARCHAR(150) DEFAULT NULL,
  telephone       VARCHAR(25) DEFAULT NULL,
  montant         DECIMAL(12,2) NOT NULL,
  mode_paiement   ENUM('wave','orange_money','free_money','virement') NOT NULL,
  message         TEXT DEFAULT NULL,
  anonyme         TINYINT(1) DEFAULT 0,
  statut          ENUM('en_attente','confirme','annule') DEFAULT 'en_attente',
  date_don        DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table : documents
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS documents (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  titre           VARCHAR(255) NOT NULL,
  categorie       ENUM('ideologie','reglement','diaspora','strategie','communique','autre') NOT NULL,
  description     TEXT DEFAULT NULL,
  fichier         VARCHAR(255) DEFAULT NULL,
  date_pub        DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table : contacts
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS contacts (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  nom             VARCHAR(150) NOT NULL,
  email           VARCHAR(150) NOT NULL,
  sujet           VARCHAR(255) DEFAULT NULL,
  message         TEXT NOT NULL,
  lu              TINYINT(1) DEFAULT 0,
  date_envoi      DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Table : admins
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  nom             VARCHAR(100) NOT NULL,
  email           VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe    VARCHAR(255) NOT NULL,
  date_creation   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Données initiales
-- -----------------------------------------------

-- Admin par défaut : admin@jlm.sn / password
INSERT INTO admins (nom, email, mot_de_passe) VALUES
('Administrateur', 'admin@jlm.sn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Document exemple
INSERT INTO documents (titre, categorie, description) VALUES
('Idéologie du Parti', 'ideologie', 'Les fondements philosophiques et politiques du nationalisme sénégalais.'),
('Règlement intérieur', 'reglement', 'Les règles de fonctionnement et de discipline du Parti.'),
('Charte de la Diaspora', 'diaspora', 'Le rôle stratégique de la diaspora dans la construction nationale.'),
('Stratégie nationale 2025-2030', 'strategie', 'La feuille de route politique et programmatique du Parti.');
