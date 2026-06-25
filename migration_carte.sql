-- ============================================================
--  JëL Liñu Moom — Migration : Système Paiement + Carte
--  À exécuter dans phpMyAdmin → onglet SQL
-- ============================================================

-- Ajouter les colonnes paiement et carte dans la table membres
ALTER TABLE membres
  ADD COLUMN IF NOT EXISTS preuve_paiement   VARCHAR(255) DEFAULT NULL AFTER motivation,
  ADD COLUMN IF NOT EXISTS statut_paiement   ENUM('non_paye','en_attente','confirme','rejete') DEFAULT 'non_paye' AFTER preuve_paiement,
  ADD COLUMN IF NOT EXISTS carte_image       VARCHAR(255) DEFAULT NULL AFTER statut_paiement,
  ADD COLUMN IF NOT EXISTS carte_pdf         VARCHAR(255) DEFAULT NULL AFTER carte_image,
  ADD COLUMN IF NOT EXISTS montant_cotisation DECIMAL(10,2) DEFAULT NULL AFTER carte_pdf;

-- Table cotisations (historique des paiements)
CREATE TABLE IF NOT EXISTS cotisations (
  id              INT AUTO_INCREMENT PRIMARY KEY,
  membre_id       INT NOT NULL,
  montant         DECIMAL(10,2) NOT NULL,
  mode_paiement   ENUM('wave','orange_money','free_money') NOT NULL,
  reference       VARCHAR(50) DEFAULT NULL,
  preuve          VARCHAR(255) DEFAULT NULL,
  statut          ENUM('en_attente','confirme','rejete') DEFAULT 'en_attente',
  confirme_par    INT DEFAULT NULL,
  date_paiement   DATETIME DEFAULT CURRENT_TIMESTAMP,
  date_validation DATETIME DEFAULT NULL,
  FOREIGN KEY (membre_id) REFERENCES membres(id) ON DELETE CASCADE
) ENGINE=InnoDB;
