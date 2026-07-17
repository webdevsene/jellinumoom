<?php
// includes/header.php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$bodyClass = $currentPage === 'index' ? 'homepage' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' . SITE_NAME : SITE_NAME . ' — Les Nationalistes' ?></title>
  <meta name="description" content="<?= isset($pageDesc) ? clean($pageDesc) : 'JëL Liñu Moom — Pour un Sénégal souverain, digne, juste et maître de son destin.' ?>">
  <link rel="icon" href="<?= SITE_URL ?>/assets/img/favicon.png" type="image/png">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body<?= $bodyClass ? ' class="' . $bodyClass . '"' : '' ?> >

<nav class="navbar">
  <div class="container">
    <div class="navbar-inner">

      <a href="<?= SITE_URL ?>/" class="navbar-logo">
        <img src="<?= SITE_URL ?>/assets/img/logo_mns.jpeg" alt="JëL Liñu Moom" class="navbar-logo-img">
      </a>

      <ul class="nav-links" id="navLinks">
        <li><a href="<?= SITE_URL ?>/" class="<?= $currentPage==='index' ? 'active' : '' ?>">Accueil</a></li>
        <li><a href="<?= SITE_URL ?>/apropos.php" class="<?= $currentPage==='apropos' ? 'active' : '' ?>">À propos</a></li>
        <li class="nav-dropdown">
          <a href="<?= SITE_URL ?>/documents.php" class="<?= $currentPage==='documents' ? 'active' : '' ?>">Documents</a>
          <ul class="dropdown-menu">
            <li><a href="<?= SITE_URL ?>/documents.php?cat=ideologie">Idéologie</a></li>
            <li><a href="<?= SITE_URL ?>/documents.php?cat=reglement">Règlements</a></li>
            <li><a href="<?= SITE_URL ?>/documents.php?cat=diaspora">Diaspora</a></li>
            <li><a href="<?= SITE_URL ?>/documents.php?cat=strategie">Rôle stratégique de la diaspora</a></li>
          </ul>
        </li>
        <li><a href="<?= SITE_URL ?>/adhesion.php" class="<?= $currentPage==='adhesion' ? 'active' : '' ?>">Adhésion</a></li>
        <li><a href="<?= SITE_URL ?>/don.php" class="<?= $currentPage==='don' ? 'active' : '' ?>">Don</a></li>
        <li><a href="<?= SITE_URL ?>/verification.php" class="<?= $currentPage==='verification' ? 'active' : '' ?>">Vérifier un membre</a></li>
        <li class="nav-cta"><a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-gold btn-sm">Adhérer au Parti</a></li>
      </ul>

      <button class="burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="navLinks">
        <span></span><span></span><span></span>
      </button>

    </div>
  </div>
</nav>
