<?php
require_once __DIR__ . '/../config.php';

// Wave webhook endpoint
$payload = file_get_contents('php://input');
$signature = getWaveHeader('x-wave-signature') ?? getWaveHeader('x-signature');

if (!$payload || !waveVerifyWebhookSignature($payload, $signature)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Signature invalide']);
    exit;
}

$data = json_decode($payload, true);
if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Payload JSON invalide']);
    exit;
}

$eventType = $data['event'] ?? $data['type'] ?? $data['event_type'] ?? null;
$object = $data['data']['object'] ?? $data['data'] ?? $data;

$reference = null;
$donId = null;
$status = null;

if (is_array($object)) {
    $reference = $object['metadata']['don_reference'] ?? $object['reference'] ?? $object['payment_reference'] ?? null;
    $donId    = $object['metadata']['don_id'] ?? null;
    $status   = $object['status'] ?? $object['payment_status'] ?? $object['checkout_status'] ?? null;
}

if (!$reference && !$donId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Référence de don manquante']);
    exit;
}

$statut = 'en_attente';
if ($status) {
    $status = strtolower($status);
    if (in_array($status, ['success', 'succeeded', 'paid', 'completed', 'confirmed', 'charge.succeeded'])) {
        $statut = 'confirme';
    } elseif (in_array($status, ['failed', 'cancelled', 'canceled', 'expired', 'rejected'])) {
        $statut = 'annule';
    } else {
        $statut = 'en_attente';
    }
} elseif ($eventType) {
    $eventType = strtolower($eventType);
    if (str_contains($eventType, 'success') || str_contains($eventType, 'paid')) {
        $statut = 'confirme';
    } elseif (str_contains($eventType, 'failed') || str_contains($eventType, 'cancel')) {
        $statut = 'annule';
    }
}

try {
    $pdo = getPDO();
    if ($donId) {
        $stmt = $pdo->prepare('SELECT * FROM dons WHERE id=? LIMIT 1');
        $stmt->execute([$donId]);
    } else {
        $stmt = $pdo->prepare('SELECT * FROM dons WHERE reference=? LIMIT 1');
        $stmt->execute([$reference]);
    }
    $don = $stmt->fetch();
    if (!$don) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Don non trouvé']);
        exit;
    }

    if ($don['statut'] !== $statut) {
        $update = $pdo->prepare('UPDATE dons SET statut=? WHERE id=?');
        $update->execute([$statut, $don['id']]);
    }

    http_response_code(200);
    echo json_encode(['success' => true, 'statut' => $statut]);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur']);
    exit;
}
