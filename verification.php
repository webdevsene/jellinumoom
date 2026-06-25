<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Vérification de membre';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container" style="text-align:center">
    <div class="badge badge-gold" style="margin-bottom:16px">JLM · Espace public</div>
    <h1>Vérification de <em>membre</em></h1>
    <p style="color:rgba(255,255,255,.7);margin-top:12px">Entrez votre numéro de téléphone pour afficher votre carte de membre.</p>
  </div>
</div>

<section class="section-sm">
  <div class="container" style="max-width:480px">

    <div class="form-card reveal">
      <form id="verifForm">
        <div class="form-group" style="margin-bottom:16px">
          <label>Numéro de téléphone</label>
          <input type="tel" id="telVerif" class="form-control"
                 placeholder="+221 77 000 00 00" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%">
          🔍 Vérifier
        </button>
      </form>
      <p style="font-size:.78rem;color:var(--gray-500);text-align:center;margin-top:14px">
        🔒 Seuls les membres actifs sont visibles. Données protégées.
      </p>
    </div>

    <div id="verifResult" style="margin-top:24px"></div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
