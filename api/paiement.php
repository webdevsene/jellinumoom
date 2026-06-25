<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

$membre_id = (int)($_POST['membre_id'] ?? 0);
if (!$membre_id) {
    $_SESSION['paiement_error'] = 'Identifiant membre manquant.';
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

try {
    $pdo  = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE id=? LIMIT 1");
    $stmt->execute([$membre_id]);
    $membre = $stmt->fetch();
    if (!$membre) throw new Exception('Membre introuvable.');

    // Upload preuve
    if (empty($_FILES['preuve']['name'])) throw new Exception('Aucun fichier sélectionné.');
    $file = $_FILES['preuve'];
    $allowed = ['image/jpeg','image/png','image/jpg','image/webp'];
    if (!in_array($file['type'], $allowed)) throw new Exception('Format non autorisé (JPG ou PNG uniquement).');
    if ($file['size'] > 5 * 1024 * 1024) throw new Exception('Fichier trop volumineux (max 5 Mo).');

    $ext    = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fname  = 'preuve_' . $membre['numero_membre'] . '_' . time() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $fname)) throw new Exception('Erreur lors de l\'upload.');

    // Sauvegarder en base
    $pdo->prepare("UPDATE membres SET preuve_paiement=?, statut_paiement='en_attente' WHERE id=?")
        ->execute([$fname, $membre_id]);

    $_SESSION['paiement_success'] = 'Preuve de paiement envoyée avec succès ! Notre équipe valide sous 24h.';
    header('Location: ' . SITE_URL . '/paiement.php?id=' . $membre_id); exit;

} catch(Exception $e) {
    $_SESSION['paiement_error'] = $e->getMessage();
    header('Location: ' . SITE_URL . '/paiement.php?id=' . $membre_id); exit;
}
