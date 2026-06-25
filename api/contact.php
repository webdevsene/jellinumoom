<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

$nom     = trim($_POST['nom'] ?? '');
$email   = trim($_POST['email'] ?? '');
$sujet   = trim($_POST['sujet'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$nom || !$email || !$message) {
    $_SESSION['contact_error'] = 'Veuillez remplir tous les champs obligatoires.';
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['contact_error'] = 'Adresse email invalide.';
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

try {
    $pdo = getPDO();
    $pdo->prepare("INSERT INTO contacts (nom,email,sujet,message) VALUES (?,?,?,?)")
        ->execute([$nom, $email, $sujet ?: null, $message]);
    $_SESSION['contact_success'] = 'Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.';
} catch (Exception $e) {
    $_SESSION['contact_error'] = 'Erreur lors de l\'envoi. Veuillez réessayer.';
}

header('Location: ' . SITE_URL . '/contact.php'); exit;
