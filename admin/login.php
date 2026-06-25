<?php
require_once __DIR__ . '/../config.php';

// Déjà connecté → dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: ' . SITE_URL . '/admin/index.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = trim($_POST['mot_de_passe'] ?? '');
    if ($email && $mdp) {
        try {
            $pdo  = getPDO();
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email=? LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
                $_SESSION['admin_id']  = $admin['id'];
                $_SESSION['admin_nom'] = $admin['nom'];
                header('Location: ' . SITE_URL . '/admin/index.php'); exit;
            } else {
                $error = 'Email ou mot de passe incorrect.';
            }
        } catch (Exception $e) {
            $error = 'Erreur de connexion à la base de données.';
        }
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration — JëL Liñu Moom</title>
  <link rel="stylesheet" href="<?= SITE_URL ?>/admin/assets/css/admin.css">
</head>
<body>

<div class="login-page">
  <div class="login-card">

    <div class="login-logo">
      <div class="logo-badge">JLM</div>
      <h2>Espace Administration</h2>
      <p>JëL Liñu Moom — Les Nationalistes</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger">⚠️ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               placeholder="admin@jlm.sn" required autofocus
               value="<?= isset($_POST['email']) ? clean($_POST['email']) : '' ?>">
      </div>
      <div class="form-group" style="margin-bottom:24px">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="mot_de_passe" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
        🔐 Se connecter
      </button>
    </form>

    <div style="text-align:center;margin-top:20px">
      <a href="<?= SITE_URL ?>/" style="font-size:.82rem;color:var(--gray-500)">← Retour au site</a>
    </div>

  </div>
</div>

</body>
</html>
