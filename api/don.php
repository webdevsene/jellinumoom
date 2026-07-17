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

    $donId = $pdo->lastInsertId();
    $montantFormat = number_format($montant, 0, ',', ' ');

    if ($mode_paiement === 'wave') {
        if (!$telephone) {
            throw new Exception('Le numéro de téléphone est requis pour le paiement Wave.');
        }

        $checkoutPayload = [
            'amount' => (int) round($montant),
            'currency' => WAVE_DEFAULT_CURRENCY,
            'reference' => $ref,
            'description' => "Don au Parti JëL Liñu Moom — ref $ref",
            'success_url' => WAVE_PAYMENT_SUCCESS_URL . '&ref=' . urlencode($ref),
            'cancel_url' => WAVE_PAYMENT_CANCEL_URL . '&ref=' . urlencode($ref),
            'metadata' => ['don_reference' => $ref, 'don_id' => $donId],
            'customer' => ['phone' => $telephone, 'name' => $nom ?: 'Donateur'],
        ];

        $session = waveCreateCheckoutSession($checkoutPayload);
        $checkoutUrl = $session['url'] ?? $session['checkout_url'] ?? $session['payment_url'] ?? $session['data']['url'] ?? $session['data']['payment_url'] ?? null;
        if (!$checkoutUrl) {
            throw new Exception('Impossible de récupérer l\'URL de paiement Wave.');
        }

        header('Location: ' . $checkoutUrl);
        exit;
    }

    $_SESSION['don_success'] = "Merci pour votre don de <strong>$montantFormat FCFA</strong> ! Référence : <strong>$ref</strong>. Veuillez procéder au paiement en indiquant cette référence.";
} catch (Exception $e) {
    if (!empty($pdo) && isset($donId) && $mode_paiement === 'wave') {
        $pdo->prepare("DELETE FROM dons WHERE id=?")->execute([$donId]);
    }
    $_SESSION['don_error'] = $e->getMessage() ?: 'Erreur lors de l\'enregistrement. Veuillez réessayer.';
}

header('Location: ' . SITE_URL . '/don.php'); exit;
