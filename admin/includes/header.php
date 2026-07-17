<?php
// admin/includes/header.php
$currentAdmin = basename($_SERVER['PHP_SELF'], '.php');

try {
    $pdo = getPDO();
    $pendingMembres = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='en_attente'")->fetchColumn();
    $pendingDons    = (int)$pdo->query("SELECT COUNT(*) FROM dons WHERE statut='en_attente'")->fetchColumn();
    $unreadContacts = (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn();
} catch(Exception $e) {
    $pendingMembres = $pendingDons = $unreadContacts = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($adminTitle) ? $adminTitle . ' — Admin JLM' : 'Admin — JëL Liñu Moom' ?></title>
  <link rel="stylesheet" href="<?= SITE_URL ?>/admin/assets/css/admin.css">
</head>
<body>
<div class="admin-layout">

  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-logo">
      <div class="sidebar-logo-badge">JLM</div>
      <div>
        <strong>JëL Liñu Moom</strong>
        <span>Administration</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">
        <div class="nav-section-label">Principal</div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/index.php" class="<?= $currentAdmin==='index' ? 'active' : '' ?>">
            <span class="nav-icon">📊</span> Dashboard
            <?php if ($pendingMembres > 0): ?>
              <span class="nav-badge"><?= $pendingMembres ?></span>
            <?php endif; ?>
          </a>
        </div>
      </div>

      <div class="nav-section">
        <div class="nav-section-label">Gestion</div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/membres.php" class="<?= $currentAdmin==='membres' ? 'active' : '' ?>">
            <span class="nav-icon">👥</span> Membres
            <?php if ($pendingMembres > 0): ?>
              <span class="nav-badge"><?= $pendingMembres ?></span>
            <?php endif; ?>
          </a>
        </div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/membres.php?statut=en_attente" class="<?= ($currentAdmin==='membres' && ($_GET['statut']??'')==='en_attente') ? 'active' : '' ?>" style="padding-left:36px;font-size:.82rem">
            <span class="nav-icon">⏳</span> À valider
            <?php if ($pendingMembres > 0): ?>
              <span class="nav-badge" style="background:#dc2626"><?= $pendingMembres ?></span>
            <?php endif; ?>
          </a>
        </div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/membres.php?statut=actif" style="padding-left:36px;font-size:.82rem">
            <span class="nav-icon">✅</span> Actifs
          </a>
        </div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/dons.php" class="<?= $currentAdmin==='dons' ? 'active' : '' ?>">
            <span class="nav-icon">💚</span> Dons
            <?php if ($pendingDons > 0): ?>
              <span class="nav-badge"><?= $pendingDons ?></span>
            <?php endif; ?>
          </a>
        </div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/documents.php" class="<?= $currentAdmin==='documents' ? 'active' : '' ?>">
            <span class="nav-icon">📄</span> Documents
          </a>
        </div>
        <div class="nav-item">
  <a href="<?= SITE_URL ?>/admin/generer-carte.php">
    <span class="nav-icon">🪪</span> Paiements & Cartes
  </a>
</div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/contacts.php" class="<?= $currentAdmin==='contacts' ? 'active' : '' ?>">
            <span class="nav-icon">✉️</span> Messages
            <?php if ($unreadContacts > 0): ?>
              <span class="nav-badge" style="background:#dc2626"><?= $unreadContacts ?> nouveau<?= $unreadContacts > 1 ? 'x' : '' ?></span>
            <?php endif; ?>
          </a>
        </div>
      </div>

      <div class="nav-section">
        <div class="nav-section-label">Paramètres</div>
        <div class="nav-item">
          <a href="<?= SITE_URL ?>/admin/admins.php" class="<?= $currentAdmin==='admins' ? 'active' : '' ?>">
            <span class="nav-icon">🔐</span> Administrateurs
          </a>
        </div>
      </div>
    </nav>

    <div class="sidebar-footer">
      <a href="<?= SITE_URL ?>/" target="_blank">🌐 Voir le site</a>
      <a href="<?= SITE_URL ?>/admin/logout.php" style="color:#fca5a5">🚪 Déconnexion</a>
    </div>
  </aside>

  <!-- Main -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div class="topbar-left">
        <button id="burgerAdmin" style="background:none;border:none;cursor:pointer;font-size:1.3rem;margin-right:8px">☰</button>
        <h1 class="page-title"><?= isset($adminTitle) ? $adminTitle : 'Dashboard' ?></h1>
      </div>
      <div class="topbar-right">
        <?php if ($pendingMembres > 0): ?>
          <a href="<?= SITE_URL ?>/admin/membres.php?statut=en_attente" class="btn btn-gold btn-sm">
            ⏳ <?= $pendingMembres ?> en attente
          </a>
        <?php endif; ?>
        <span class="admin-badge">👑 <?= clean($_SESSION['admin_nom']) ?></span>
      </div>
    </header>

    <div class="admin-content">
