<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Contact';
$success = $error = '';
if (isset($_SESSION['contact_success'])) { $success = $_SESSION['contact_success']; unset($_SESSION['contact_success']); }
if (isset($_SESSION['contact_error']))   { $error   = $_SESSION['contact_error'];   unset($_SESSION['contact_error']); }
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">Nous contacter</p>
    <h1>Écrire au <em>Président</em></h1>
  </div>
</div>

<section class="section-sm">
  <div class="container" style="max-width:700px">

    <?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

    <div class="form-card reveal">
      <h3 class="form-title">Prendre contact</h3>

      <form method="POST" action="<?= SITE_URL ?>/api/contact.php">
        <div class="form-grid">

          <div class="form-group">
            <label>Nom complet <span class="req">*</span></label>
            <input type="text" name="nom" class="form-control" required placeholder="Votre nom">
          </div>

          <div class="form-group">
            <label>Email <span class="req">*</span></label>
            <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
          </div>

          <div class="form-group full">
            <label>Sujet</label>
            <input type="text" name="sujet" class="form-control" placeholder="L'objet de votre message">
          </div>

          <div class="form-group full">
            <label>Message <span class="req">*</span></label>
            <textarea name="message" class="form-control" rows="6" required placeholder="Votre message…"></textarea>
          </div>

          <div class="full">
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%">
              ✉️ Envoyer le message
            </button>
          </div>

        </div>
      </form>
    </div>

    <!-- Infos contact -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:24px">
      <div class="form-card" style="padding:24px;text-align:center">
        <div style="font-size:2rem;margin-bottom:10px">📧</div>
        <h5 style="color:var(--green-800)">Email</h5>
        <a href="mailto:contact@jlm.sn" style="color:var(--gold-500);font-size:.9rem">contact@jlm.sn</a>
      </div>
      <div class="form-card" style="padding:24px;text-align:center">
        <div style="font-size:2rem;margin-bottom:10px">📞</div>
        <h5 style="color:var(--green-800)">Téléphone</h5>
        <a href="tel:+221773434855" style="color:var(--gold-500);font-size:.9rem">+221 77 343 48 55</a>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
