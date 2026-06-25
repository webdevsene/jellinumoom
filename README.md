# JëL Liñu Moom — Guide d'installation

## ⚡ Installation en 5 étapes

---

### ÉTAPE 1 — Installer XAMPP (développement local)
1. Télécharger XAMPP : https://www.apachefriends.org/
2. Installer et lancer Apache + MySQL
3. Copier le dossier `jlm/` dans : `C:\xampp\htdocs\jlm\`

---

### ÉTAPE 2 — Créer la base de données
1. Ouvrir http://localhost/phpmyadmin
2. Créer une nouvelle base : `jlm_db`
3. Cliquer sur "Importer" → Choisir `database.sql`
4. Cliquer "Exécuter"

---

### ÉTAPE 3 — Configurer le projet
Ouvrir `config.php` et modifier :

```php
define('DB_HOST',  'localhost');
define('DB_NAME',  'jlm_db');
define('DB_USER',  'root');    // Votre utilisateur MySQL
define('DB_PASS',  '');        // Votre mot de passe MySQL
define('SITE_URL', 'http://localhost/jlm');
```

---

### ÉTAPE 4 — Tester en local
Ouvrir : http://localhost/jlm/

**Espace admin :**
- URL : http://localhost/jlm/admin/
- Email : admin@jlm.sn
- Mot de passe : password

---

### ÉTAPE 5 — Déployer en production

#### Option A : o2switch / cPanel
1. Créer un hébergement sur o2switch.fr (~7€/mois)
2. Créer une base MySQL via cPanel → "Bases de données MySQL"
3. Importer `database.sql` via phpMyAdmin
4. Uploader tous les fichiers via FileZilla dans `public_html/`
5. Modifier `config.php` :
   ```php
   define('DB_USER',  'votre_user_cpanel');
   define('DB_PASS',  'votre_mot_de_passe');
   define('SITE_URL', 'https://votre-domaine.com');
   ```

#### Option B : Hostinger
Même procédure qu'o2switch via hPanel.

---

## 📁 Structure du projet

```
jlm/
├── index.php              → Accueil
├── apropos.php            → À propos
├── adhesion.php           → Formulaire d'adhésion
├── don.php                → Page de don
├── verification.php       → Vérifier un membre
├── documents.php          → Bibliothèque
├── contact.php            → Contact
├── config.php             → Configuration (DB, URL)
├── database.sql           → Script SQL de la BDD
├── .htaccess              → Sécurité et perfs
├── assets/
│   ├── css/style.css      → Design global
│   ├── js/main.js         → Scripts frontend
│   └── img/               → Images (ajouter tahirou_sarr.png ici)
├── includes/
│   ├── header.php         → Entête commune
│   └── footer.php         → Pied de page commun
├── api/
│   ├── adhesion.php       → Traitement formulaire adhésion
│   ├── don.php            → Traitement formulaire don
│   ├── verification.php   → API vérification membre (JSON)
│   └── contact.php        → Traitement formulaire contact
├── uploads/               → Photos membres + PDFs
└── admin/
    ├── login.php          → Connexion admin
    ├── logout.php         → Déconnexion
    ├── index.php          → Dashboard
    ├── membres.php        → Gestion membres
    ├── dons.php           → Gestion dons
    ├── documents.php      → Gestion documents
    ├── contacts.php       → Messages reçus
    ├── assets/css/
    │   └── admin.css      → Design admin
    └── includes/
        ├── auth.php       → Vérification session
        ├── header.php     → Header admin
        └── footer.php     → Footer admin
```

---

## 🖼️ Ajouter la photo du Secrétaire Général
Placer la photo dans : `assets/img/tahirou_sarr.png`
(Format recommandé : JPG ou PNG, portrait, 400×600px minimum)

---

## 🔐 Changer le mot de passe admin
Dans phpMyAdmin → table `admins` :
```sql
UPDATE admins SET mot_de_passe = '$2y$10$...' WHERE email = 'admin@jlm.sn';
```
Générer le hash PHP : `echo password_hash('nouveau_mdp', PASSWORD_DEFAULT);`

---

## ❓ Support
Développé par Gorgui Diagne — Expert Digitalisation & Odoo
