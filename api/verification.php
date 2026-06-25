<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

$tel = trim($_GET['tel'] ?? '');
if (!$tel) {
    echo json_encode(['found' => false]);
    exit;
}

try {
    $pdo  = getPDO();
    $stmt = $pdo->prepare("SELECT * FROM membres WHERE telephone=? AND statut='actif' LIMIT 1");
    $stmt->execute([$tel]);
    $m = $stmt->fetch();

    if (!$m) {
        echo json_encode(['found' => false]);
        exit;
    }

    $roles = [
        'militant'             => 'Militant de base',
        'cadre'                => 'Cadre local',
        'responsable_communal' => 'Responsable communal',
        'responsable_diaspora' => 'Responsable diaspora',
    ];

    echo json_encode([
        'found'  => true,
        'membre' => [
            'numero_membre' => $m['numero_membre'],
            'prenom'        => clean($m['prenom']),
            'nom'           => clean($m['nom']),
            'photo'         => $m['photo'] ? UPLOAD_URL . $m['photo'] : null,
            'region'        => clean($m['region']),
            'departement'   => $m['departement'] ? clean($m['departement']) : null,
            'commune'       => $m['commune']     ? clean($m['commune'])     : null,
            'role_label'    => $roles[$m['role']] ?? $m['role'],
            'date_adhesion' => date('M Y', strtotime($m['date_adhesion'])),
        ]
    ]);
} catch (Exception $e) {
    echo json_encode(['found' => false, 'error' => 'Erreur serveur']);
}
