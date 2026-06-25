<?php

// Détection automatique local vs production
define('DB_HOST',     '127.0.0.1');
define('DB_NAME',     'jellinumoombd');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET', 'utf8mb4');



/* define('DB_HOST',    'localhost');
define('DB_NAME',    'u881788520_jlmsemtec_bd');
define('DB_USER',    'u881788520_Gorgui');
define('DB_PASS',    'Semtec@1502');
define('DB_CHARSET', 'utf8mb4'); */

# define('SITE_URL',   'http://gray-dove-554347.hostingersite.com');
define('SITE_URL',   'http://localhost:8000');
define('SITE_NAME',  'JëL Liñu Moom');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
function genererNumeroMembre(): string { return 'JLM-'.strtoupper(substr(md5(uniqid()),0,8)); }
function genererReferenceDon(): string { return 'DON-'.date('Ymd').'-'.strtoupper(substr(md5(uniqid()),0,6)); }
function clean(string $val): string { return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8'); }
function getStats(): array {
    $pdo = getPDO();
    $total = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='actif'")->fetchColumn();
    return ['regions'=>14,'departements'=>46,'partisans'=>$total,'continents'=>3];
}
session_start();