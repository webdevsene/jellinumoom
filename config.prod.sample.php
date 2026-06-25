<?php
// ============================================================
//  JëL Liñu Moom — Configuration PRODUCTION (Hostinger)
//  ⚠️  Renommer ce fichier en "config.php" UNE FOIS uploadé
// ============================================================

// -------- BASE DE DONNÉES (à récupérer dans hPanel → Bases de données) --------
define('DB_HOST',     'localhost');             // Hostinger = localhost
define('DB_NAME',     'u123456789_jlm');        // ← remplacer
define('DB_USER',     'u123456789_admin');      // ← remplacer
define('DB_PASS',     'MOT_DE_PASSE_BDD');      // ← remplacer
define('DB_CHARSET',  'utf8mb4');

// -------- DOMAINE --------
define('SITE_URL',    'https://votre-domaine.com');   // ← remplacer (avec https)
define('SITE_NAME',   'JëL Liñu Moom');
define('UPLOAD_DIR',  __DIR__ . '/uploads/');
define('UPLOAD_URL',  SITE_URL . '/uploads/');

// -------- MODE PRODUCTION (n'affiche pas les erreurs aux visiteurs) --------
define('ENV', 'production'); // 'development' pour debug local
if (ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/php-errors.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// -------- SÉCURITÉ SESSION --------
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_secure',   '1');   // HTTPS uniquement
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');

// -------- CONNEXION PDO --------
function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

function genererNumeroMembre(): string {
    return 'JLM-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));
}
function genererReferenceDon(): string {
    return 'DON-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));
}
function clean(string $val): string {
    return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
}
function getStats(): array {
    try {
        $pdo = getPDO();
        $total = (int) $pdo->query("SELECT COUNT(*) FROM membres WHERE statut='actif'")->fetchColumn();
    } catch (Throwable $e) { $total = 0; }
    return [
        'regions'     => 14,
        'departements'=> 46,
        'partisans'   => $total,
        'continents'  => 3,
    ];
}

session_start();
