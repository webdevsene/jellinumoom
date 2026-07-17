<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Faire un don';
$success = $error = '';
if (isset($_SESSION['don_success'])) { $success = $_SESSION['don_success']; unset($_SESSION['don_success']); }
if (isset($_SESSION['don_error']))   { $error   = $_SESSION['don_error'];   unset($_SESSION['don_error']); }

if (isset($_GET['wave_success'])) {
    $success = 'Paiement Wave confirmé. Merci pour votre soutien !';
}
if (isset($_GET['wave_cancel'])) {
    $error = 'Paiement Wave annulé ou interrompu. Vous pouvez réessayer ou choisir un autre mode.';
}

// Total des dons confirmés
try {
  $pdo = getPDO();
  $totalDons = (float) $pdo->query("SELECT COALESCE(SUM(montant),0) FROM dons WHERE statut='confirme'")->fetchColumn();
  $objectif  = 50000000;
  $pct       = $objectif > 0 ? min(100, round(($totalDons / $objectif) * 100, 1)) : 0;
} catch(Exception $e) { $totalDons = 0; $objectif = 50000000; $pct = 0; }

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">Soutien financier</p>
    <h1>Faire un <em>don</em> au Parti</h1>
  </div>
</div>

<section class="section-sm">
  <div class="container">
    <div class="don-layout">

      <!-- Formulaire -->
      <div class="form-card reveal">
        <h3 class="form-title">Effectuer un don</h3>

        <?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

        <form method="POST" action="<?= SITE_URL ?>/api/don.php">

          <div class="form-group" style="margin-bottom:24px">
            <label>Choisissez un montant ou saisissez le vôtre</label>
            <div class="amounts-grid" style="margin-top:10px">
              <button type="button" class="amount-btn" data-amount="2000">2 000<br><small>FCFA</small></button>
              <button type="button" class="amount-btn" data-amount="5000">5 000<br><small>FCFA</small></button>
              <button type="button" class="amount-btn" data-amount="10000">10 000<br><small>FCFA</small></button>
              <button type="button" class="amount-btn" data-amount="25000">25 000<br><small>FCFA</small></button>
              <button type="button" class="amount-btn" data-amount="50000">50 000<br><small>FCFA</small></button>
              <button type="button" class="amount-btn" data-amount="autre">Autre</button>
            </div>
            <input type="number" name="montant" id="montantInput" class="form-control"
                   placeholder="Montant en FCFA" min="100" required style="margin-top:10px">
          </div>

          <div class="form-grid">

            <div class="form-group">
              <label>Votre nom</label>
              <input type="text" name="nom" class="form-control" placeholder="Votre nom (optionnel)">
            </div>

            <div class="form-group">
              <label>Téléphone</label>
              <input type="tel" name="telephone" class="form-control" placeholder="+221 77 000 00 00">
            </div>

            <div class="form-group full">
              <label>Mode de paiement <span class="req">*</span></label>
              <div class="pay-modes" style="margin-top:8px">
                <label class="pay-label">
                  <input type="radio" name="mode_paiement" class="pay-option" value="wave" id="payWave">
                  <span class="pay-icon">📱</span> Wave
                </label>
                <label class="pay-label">
                  <input type="radio" name="mode_paiement" class="pay-option" value="orange_money" id="payOrange">
                  <span class="pay-icon">🟠</span> Orange Money
                </label>
                <label class="pay-label">
                  <input type="radio" name="mode_paiement" class="pay-option" value="free_money" id="payFree">
                  <span class="pay-icon">🔵</span> Free Money
                </label>
                <label class="pay-label">
                  <input type="radio" name="mode_paiement" class="pay-option" value="virement" id="payVirement">
                  <span class="pay-icon">🏦</span> Virement bancaire
                </label>
              </div>
            </div>

            <div class="form-group full">
              <label>Message (optionnel)</label>
              <textarea name="message" class="form-control" rows="3" placeholder="Un message à joindre à votre don…"></textarea>
            </div>

            <div class="form-group full">
              <label class="checkbox-label">
                <input type="checkbox" name="anonyme" value="1">
                Je souhaite rester anonyme
              </label>
            </div>

            <div class="full">
              <button type="submit" class="btn btn-gold btn-lg" style="width:100%">
                💚 Procéder au don
              </button>
            </div>

          </div>
        </form>
      </div>

      <!-- Sidebar -->
      <div>
        <!-- Objectif -->
        <div class="form-card reveal" style="margin-bottom:24px">
          <h4 style="color:var(--green-800);font-family:var(--ff-head);margin-bottom:16px">Objectif 2025</h4>
          <div class="progress-wrap">
            <div class="progress-bar-outer">
              <div class="progress-bar-inner" style="width:<?= $pct ?>%"></div>
            </div>
            <div class="progress-labels">
              <span><?= number_format($totalDons, 0, ',', ' ') ?> FCFA</span>
              <span><?= $pct ?>%</span>
            </div>
            <div style="font-size:.8rem;color:var(--gray-500);margin-top:4px">Objectif : <?= number_format($objectif, 0, ',', ' ') ?> FCFA</div>
          </div>
        </div>

        <!-- Raisons -->
        <div class="form-card reveal">
          <h4 style="color:var(--green-800);font-family:var(--ff-head);margin-bottom:20px">Pourquoi votre don compte</h4>
          <?php
          $raisons = [
            ['📚','Formation','Financer les sessions de formation dans toutes les régions.'],
            ['📢','Communication','Diffuser le message souverainiste et organiser des rassemblements.'],
            ['🏢','Structures locales','Renforcer les bureaux locaux dans les communes.'],
            ['🌍','Diaspora','Structurer les cellules du Parti à travers le monde.'],
          ];
          foreach ($raisons as [$icon, $titre, $desc]): ?>
            <div style="display:flex;gap:14px;margin-bottom:16px">
              <div style="font-size:1.4rem;flex-shrink:0"><?= $icon ?></div>
              <div>
                <strong style="color:var(--green-800);font-size:.9rem"><?= $titre ?></strong>
                <p style="font-size:.82rem;margin-top:2px"><?= $desc ?></p>
              </div>
            </div>
          <?php endforeach; ?>

          <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--gray-100)">
            <p style="font-size:.8rem;font-weight:600;color:var(--green-800);margin-bottom:8px">Numéros de paiement</p>
            <p style="font-size:.82rem">📱 <strong>Wave</strong> : +221 77 343 48 55</p>
            <p style="font-size:.82rem">🟠 <strong>Orange Money</strong> : +221 77 343 48 55</p>
            <p style="font-size:.78rem;color:var(--gray-500);margin-top:8px">Indiquez la référence de votre don lors du paiement.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
