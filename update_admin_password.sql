-- À exécuter dans phpMyAdmin Hostinger APRÈS import de database.sql
-- Remplace le mot de passe admin par une version forte.
UPDATE admins SET mot_de_passe='$2y$10$2ET/TeMdl4CoDHBc5ehrLufyC1jh.vIDV71SulByCkad1MJ1sZLgu' WHERE email='admin@jlm.sn';
