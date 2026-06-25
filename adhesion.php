<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Adhésion';
$success = $error = '';
if (isset($_SESSION['adhesion_success'])) { $success = $_SESSION['adhesion_success']; unset($_SESSION['adhesion_success']); }
if (isset($_SESSION['adhesion_error']))   { $error   = $_SESSION['adhesion_error'];   unset($_SESSION['adhesion_error']); }
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">Rejoindre le Parti</p>
    <h1>Formulaire d'<em>adhésion</em></h1>
  </div>
</div>

<section class="section-sm">
  <div class="container" style="max-width:820px">

    <!-- Étapes -->
    <div class="steps">
      <div class="step done">
        <div class="step-num">1</div>
        <div class="step-info"><strong>Remplir le formulaire</strong><span>Vos informations</span></div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div class="step-info"><strong>Choisir votre rôle</strong><span>Militant, cadre…</span></div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div class="step-info"><strong>Validation</strong><span>Bureau local</span></div>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <div class="step-info"><strong>Carte de membre</strong><span>Carte officielle</span></div>
      </div>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success">✅ <?= $success ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-danger">❌ <?= $error ?></div>
    <?php endif; ?>

    <div class="form-card reveal">
      <h3 class="form-title">Demande d'adhésion</h3>
      <p style="font-size:.85rem;color:var(--gray-500);margin-bottom:24px">Les champs marqués <span style="color:var(--gold-500)">*</span> sont obligatoires.</p>

      <form method="POST" action="<?= SITE_URL ?>/api/adhesion.php" enctype="multipart/form-data">

        <div class="form-grid">

          <div class="form-group">
            <label>Prénom <span class="req">*</span></label>
            <input type="text" name="prenom" class="form-control" required placeholder="Votre prénom">
          </div>

          <div class="form-group">
            <label>Nom <span class="req">*</span></label>
            <input type="text" name="nom" class="form-control" required placeholder="Votre nom">
          </div>

          <div class="form-group full">
            <label>Photo d'identité <span style="color:var(--gray-500);font-weight:400">(optionnelle — jpg, png, max 3 Mo)</span></label>
            <label class="photo-upload">
              <img id="photoPreview" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" style="display:none;width:100px;height:100px;border-radius:8px;object-fit:cover;border:2px solid var(--green-600)">
              <div class="photo-preview" id="photoPlaceholder" style="width:100px;height:100px;border-radius:8px;border:2px dashed var(--gray-300);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:2rem;color:var(--gray-300)">📷</div>
              <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/png" style="display:none">
            </label>
            <small style="color:var(--gray-500);font-size:.78rem">Photo de face, fond uni de préférence. Elle figurera sur votre carte de membre.</small>
          </div>

          <div class="form-group">
            <label>Téléphone <span class="req">*</span></label>
            <input type="tel" name="telephone" class="form-control" required placeholder="+221 77 000 00 00">
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="votre@email.com">
          </div>

          <div class="form-group">
            <label>Genre</label>
            <div class="radio-group" style="margin-top:8px">
              <label class="radio-option"><input type="radio" name="genre" value="Homme"> Homme</label>
              <label class="radio-option"><input type="radio" name="genre" value="Femme"> Femme</label>
            </div>
          </div>

          <div class="form-group">
            <label>Région <span class="req">*</span></label>
            <select name="region" id="regionSel" class="form-control" required>
              <option value="">— Sélectionner —</option>
              <?php
              $regions = ['Dakar','Thiès','Saint-Louis','Ziguinchor','Kaolack','Diourbel',
                          'Tambacounda','Fatick','Kolda','Matam','Kaffrine','Kédougou','Sédhiou','Louga','Diaspora'];
              foreach ($regions as $r): ?>
                <option value="<?= $r ?>"><?= $r ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Rôle souhaité</label>
            <select name="role" class="form-control">
              <option value="militant">Militant de base</option>
              <option value="cadre">Cadre local</option>
              <option value="responsable_communal">Responsable communal</option>
              <option value="responsable_diaspora">Responsable diaspora</option>
            </select>
          </div>

          <div class="form-group">
            <label>Département</label>
            <input type="text" name="departement" class="form-control" placeholder="Votre département">
          </div>

          <div class="form-group">
            <label>Commune / Ville</label>
            <input type="text" name="commune" class="form-control" placeholder="Votre commune">
          </div>

          <div class="form-group" id="paysRow" style="display:none">
            <label>Pays (diaspora)</label>
            <input type="text" name="pays" class="form-control" placeholder="France, USA, Canada…">
          </div>

          <div class="form-group">
            <label>Profession</label>
            <input type="text" name="profession" class="form-control" placeholder="Votre profession">
          </div>

          <div class="form-group full">
            <label>Compétences / Motivation</label>
            <textarea name="motivation" class="form-control" rows="4" placeholder="Exprimez votre motivation et vos compétences au service du Parti…"></textarea>
          </div>

          <div class="form-group full">
            <label class="checkbox-label">
              <input type="checkbox" name="engagement" required>
              J'adhère aux valeurs et engagements du Parti JëL Liñu Moom et je m'engage à respecter son règlement intérieur.
            </label>
          </div>

          <div class="full">
            <button type="submit" class="btn btn-gold btn-lg" style="width:100%">
              ✊ Soumettre ma demande d'adhésion
            </button>
          </div>

        </div>
      </form>
    </div>
  </div>
</section>

<script>
// Photo preview enhancement
document.getElementById('photoPreview').addEventListener('load', function(){
  if(this.src && this.src.length > 50){
    this.style.display = 'block';
    document.getElementById('photoPlaceholder').style.display = 'none';
  }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
