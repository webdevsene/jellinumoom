<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

$prenom     = trim($_POST['prenom'] ?? '');
$nom        = trim($_POST['nom'] ?? '');
$telephone  = trim($_POST['telephone'] ?? '');
$email      = trim($_POST['email'] ?? '');
$genre      = $_POST['genre'] ?? null;
$region     = trim($_POST['region'] ?? '');
$role       = $_POST['role'] ?? 'militant';
$departement= trim($_POST['departement'] ?? '');
$commune    = trim($_POST['commune'] ?? '');
$pays       = trim($_POST['pays'] ?? '');
$profession = trim($_POST['profession'] ?? '');
$motivation = trim($_POST['motivation'] ?? '');

// Validation
if (!$prenom || !$nom || !$telephone || !$region) {
    $_SESSION['adhesion_error'] = 'Veuillez remplir tous les champs obligatoires.';
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}
if (!isset($_POST['engagement'])) {
    $_SESSION['adhesion_error'] = 'Vous devez accepter les engagements du Parti.';
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

// Upload photo
$photoName = null;
if (!empty($_FILES['photo']['name'])) {
    $file = $_FILES['photo'];
    $allowed = ['image/jpeg','image/png'];
    if (!in_array($file['type'], $allowed)) {
        $_SESSION['adhesion_error'] = 'Format de photo non autorisé (jpg ou png uniquement).';
        header('Location: ' . SITE_URL . '/adhesion.php'); exit;
    }
    if ($file['size'] > 3 * 1024 * 1024) {
        $_SESSION['adhesion_error'] = 'Photo trop volumineuse (max 3 Mo).';
        header('Location: ' . SITE_URL . '/adhesion.php'); exit;
    }
    $ext       = $file['type'] === 'image/png' ? 'png' : 'jpg';
    $photoName = 'membre_' . uniqid() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $photoName)) {
        $photoName = null;
    }
}

// Tarif selon rôle
$tarifs = [
    'militant'             => 5000,
    'cadre'                => 10000,
    'responsable_communal' => 10000,
    'responsable_diaspora' => 10000,
];
$montant = $tarifs[$role] ?? 5000;

$lastId = null;

try {
    $pdo = getPDO();

    // Vérifier doublon téléphone
    $check = $pdo->prepare("SELECT id FROM membres WHERE telephone=?");
    $check->execute([$telephone]);
    if ($check->fetch()) {
        $_SESSION['adhesion_error'] = 'Ce numéro de téléphone est déjà enregistré.';
        header('Location: ' . SITE_URL . '/adhesion.php'); exit;
    }

    $numero = genererNumeroMembre();

    $stmt = $pdo->prepare("
        INSERT INTO membres
        (numero_membre, prenom, nom, photo, telephone, email, genre, region,
         departement, commune, pays, profession, motivation, role, montant_cotisation)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $numero, $prenom, $nom, $photoName, $telephone,
        $email ?: null, $genre, $region,
        $departement ?: null, $commune ?: null, $pays ?: null,
        $profession ?: null, $motivation ?: null, $role, $montant
    ]);

    $lastId = $pdo->lastInsertId();
    $_SESSION['adhesion_id'] = $lastId;

} catch (Exception $e) {
    $_SESSION['adhesion_error'] = 'Une erreur est survenue. Veuillez réessayer.';
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

// Redirection vers la page de paiement
header('Location: ' . SITE_URL . '/paiement.php?id=' . $lastId); exit;
