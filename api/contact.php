<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

$nom             = trim($_POST['nom'] ?? '');
$email           = trim($_POST['email'] ?? '');
$sujet           = trim($_POST['sujet'] ?? '');
$message         = trim($_POST['message'] ?? '');
$downloadDocId   = isset($_POST['download_doc_id']) ? (int) $_POST['download_doc_id'] : 0;
$isAjax          = isset($_POST['ajax']) && $_POST['ajax'] == '1';
$responseFormat = (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

$downloadDoc = null;
if ($downloadDocId > 0) {
    try {
        $pdo = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM documents WHERE id = ? LIMIT 1");
        $stmt->execute([$downloadDocId]);
        $downloadDoc = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$downloadDoc) {
            throw new Exception('Document introuvable.');
        }
    } catch (Exception $e) {
        $errorMsg = 'Document demandé invalide.';
        if ($isAjax || $responseFormat) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $errorMsg]);
            exit;
        }
        $_SESSION['contact_error'] = $errorMsg;
        header('Location: ' . SITE_URL . '/contact.php'); exit;
    }
}

if (!$nom || !$email || !$message) {
    $errorMsg = 'Veuillez remplir tous les champs obligatoires.';
    if ($isAjax || $responseFormat) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errorMsg]);
        exit;
    }
    $_SESSION['contact_error'] = $errorMsg;
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errorMsg = 'Adresse email invalide.';
    if ($isAjax || $responseFormat) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errorMsg]);
        exit;
    }
    $_SESSION['contact_error'] = $errorMsg;
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

try {
    $pdo = getPDO();
    $pdo->prepare("INSERT INTO contacts (nom,email,sujet,message) VALUES (?,?,?,?)")
        ->execute([$nom, $email, $sujet ?: null, $message]);

    $successMsg = 'Votre message a bien été envoyé. Nous vous répondrons dans les plus brefs délais.';
    if ($downloadDoc) {
        $successMsg = 'Merci, votre demande a été prise en compte. Vous pouvez maintenant télécharger le document.';
    }

    if ($isAjax || $responseFormat) {
        header('Content-Type: application/json');
        $response = ['success' => true, 'message' => $successMsg];
        if ($downloadDoc) {
            $response['downloadUrl'] = UPLOAD_URL . $downloadDoc['fichier'];
            $response['downloadName'] = $downloadDoc['titre'];
        }
        echo json_encode($response);
        exit;
    }

    $_SESSION['contact_success'] = $successMsg;
    if ($downloadDoc) {
        $_SESSION['contact_download_ready'] = true;
        $_SESSION['contact_download_file'] = UPLOAD_URL . $downloadDoc['fichier'];
        $_SESSION['contact_download_name'] = $downloadDoc['titre'];
        header('Location: ' . SITE_URL . '/documents.php'); exit;
    }
} catch (Exception $e) {
    $errorMsg = 'Erreur lors de l\'envoi. Veuillez réessayer.';
    if ($isAjax || $responseFormat) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errorMsg]);
        exit;
    }
    $_SESSION['contact_error'] = $errorMsg;
    header('Location: ' . SITE_URL . '/contact.php'); exit;
}

header('Location: ' . SITE_URL . '/contact.php'); exit;
