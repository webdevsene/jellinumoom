<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/don.php'); exit;
}

$nom           = trim($_POST['nom'] ?? '');
$telephone     = trim($_POST['telephone'] ?? '');
$montant       = (float)($_POST['montant'] ?? 0);
$mode_paiement = $_POST['mode_paiement'] ?? '';
$message       = trim($_POST['message'] ?? '');
$anonyme       = isset($_POST['anonyme']) ? 1 : 0;

if ($montant < 100) {
    $_SESSION['don_error'] = 'Le montant minimum est de 100 FCFA.';
    header('Location: ' . SITE_URL . '/don.php'); exit;
}
if (!$mode_paiement) {
    $_SESSION['don_error'] = 'Veuillez choisir un mode de paiement.';
    header('Location: ' . SITE_URL . '/don.php'); exit;
}

try {
    $pdo = getPDO();
    $ref = genererReferenceDon();
    $stmt = $pdo->prepare("
        INSERT INTO dons (reference,nom,telephone,montant,mode_paiement,message,anonyme)
        VALUES (?,?,?,?,?,?,?)
    ");
    $stmt->execute([$ref, $anonyme ? null : ($nom ?: null), $telephone ?: null,
                    $montant, $mode_paiement, $message ?: null, $anonyme]);

    $montantFormat = number_format($montant, 0, ',', ' ');
    $_SESSION['don_success'] = "Merci pour votre don de <strong>$montantFormat FCFA</strong> ! Référence : <strong>$ref</strong>. Veuillez procéder au paiement en indiquant cette référence.";
} catch (Exception $e) {
    $_SESSION['don_error'] = 'Erreur lors de l\'enregistrement. Veuillez réessayer.';
}

header('Location: ' . SITE_URL . '/don.php'); exit;
