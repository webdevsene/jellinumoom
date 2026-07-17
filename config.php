<?php

// Détection automatique local vs production
define('DB_HOST',     '127.0.0.1');
define('DB_NAME',     'jellinumoombd');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET', 'utf8mb4');

# define('SITE_URL',   'http://gray-dove-554347.hostingersite.com');
define('SITE_URL',   'http://localhost:8000');
define('SITE_NAME',  'JëL Liñu Moom');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// ===== Wave Business API =====
define('WAVE_SANDBOX', true);
define('WAVE_API_BASE', WAVE_SANDBOX ? 'https://sandbox.wave.com/v1' : 'https://api.wave.com/v1');
define('WAVE_API_KEY', 'REMPLACEZ_PAR_VOTRE_CLE_API_WAVE');
define('WAVE_WEBHOOK_SECRET', 'REMPLACEZ_PAR_VOTRE_SECRET_WEBHOOK');

define('WAVE_DEFAULT_CURRENCY', 'XOF');
define('WAVE_CHECKOUT_ENDPOINT', WAVE_API_BASE . '/checkout_sessions');
define('WAVE_PAYMENT_SUCCESS_URL', SITE_URL . '/don.php?wave_success=1');
define('WAVE_PAYMENT_CANCEL_URL', SITE_URL . '/don.php?wave_cancel=1');

/* define('DB_HOST',    'localhost');
define('DB_NAME',    'u881788520_jlmsemtec_bd');
define('DB_USER',    'u881788520_Gorgui');
define('DB_PASS',    'Semtec@1502');
define('DB_CHARSET', 'utf8mb4'); */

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
function waveCreateCheckoutSession(array $payload): array {
    $json = json_encode($payload);
    $ch = curl_init(WAVE_CHECKOUT_ENDPOINT);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . WAVE_API_KEY,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS     => $json,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT        => 30,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('Erreur réseau Wave: ' . $curlErr);
    }

    $result = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new RuntimeException('Réponse Wave invalide : ' . json_last_error_msg());
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        $message = $result['message'] ?? $result['error'] ?? 'Erreur de création de session Wave.';
        throw new RuntimeException($message);
    }

    return $result;
}

function waveVerifyWebhookSignature(string $payload, ?string $signature): bool {
    if (!$signature || !WAVE_WEBHOOK_SECRET) {
        return false;
    }
    $expected = hash_hmac('sha256', $payload, WAVE_WEBHOOK_SECRET);
    return hash_equals($expected, $signature);
}

function getWaveHeader(string $name): ?string {
    $name = strtoupper(str_replace('-', '_', $name));
    if (isset($_SERVER['HTTP_' . $name])) {
        return $_SERVER['HTTP_' . $name];
    }
    return null;
}

function getStats(): array {
    $pdo = getPDO();
    $total = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='actif'")->fetchColumn();
    return ['regions'=>14,'departements'=>46,'partisans'=>$total,'continents'=>3];
}
session_start();