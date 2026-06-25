<?php
require_once __DIR__ . '/config.php';

// Vérifier que le membre existe en session
$membre_id  = $_GET['id'] ?? $_SESSION['adhesion_id'] ?? null;
$membre_tel = $_GET['tel'] ?? $_SESSION['adhesion_tel'] ?? null;

if (!$membre_id && !$membre_tel) {
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

try {
    $pdo = getPDO();
    if ($membre_id) {
        $stmt = $pdo->prepare("SELECT * FROM membres WHERE id=? LIMIT 1");
        $stmt->execute([$membre_id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM membres WHERE telephone=? LIMIT 1");
        $stmt->execute([$membre_tel]);
    }
    $membre = $stmt->fetch();
    if (!$membre) { header('Location: ' . SITE_URL . '/adhesion.php'); exit; }
} catch(Exception $e) {
    header('Location: ' . SITE_URL . '/adhesion.php'); exit;
}

// Tarif selon rôle
$tarifsCotisation = [
    'militant'             => 5000,
    'cadre'                => 10000,
    'responsable_communal' => 10000,
    'responsable_diaspora' => 10000,
];
$montant = $tarifsCotisation[$membre['role']] ?? 5000;
$montantFormat = number_format($montant, 0, ',', ' ');

$rolesLabels = [
    'militant'             => 'Militant de Base',
    'cadre'                => 'Cadre Local',
    'responsable_communal' => 'Responsable Communal',
    'responsable_diaspora' => 'Responsable Diaspora',
];
$roleLabel = $rolesLabels[$membre['role']] ?? $membre['role'];

$success = $error = '';
if (isset($_SESSION['paiement_success'])) { $success = $_SESSION['paiement_success']; unset($_SESSION['paiement_success']); }
if (isset($_SESSION['paiement_error']))   { $error   = $_SESSION['paiement_error'];   unset($_SESSION['paiement_error']); }

$pageTitle = 'Paiement de la cotisation';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">Adhésion → Paiement de la cotisation</p>
    <h1>Finaliser votre <em>adhésion</em></h1>
  </div>
</div>

<section class="section-sm">
  <div class="container" style="max-width:900px">

    <!-- Étapes -->
    <div class="steps" style="margin-bottom:40px">
      <div class="step done"><div class="step-num">✓</div><div class="step-info"><strong>Formulaire</strong><span>Complété</span></div></div>
      <div class="step done"><div class="step-num">2</div><div class="step-info"><strong>Paiement</strong><span>En cours</span></div></div>
      <div class="step"><div class="step-num">3</div><div class="step-info"><strong>Validation</strong><span>Admin</span></div></div>
      <div class="step"><div class="step-num">4</div><div class="step-info"><strong>Carte membre</strong><span>Automatique</span></div></div>
    </div>

    <?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

    <?php if ($membre['statut'] === 'actif' && $membre['carte_image']): ?>
      <!-- Carte déjà générée -->
      <div class="form-card" style="text-align:center;padding:48px">
        <div style="font-size:4rem;margin-bottom:16px">🎉</div>
        <h2 style="color:var(--green-800);font-family:var(--ff-head);margin-bottom:8px">Votre adhésion est confirmée !</h2>
        <p style="color:var(--gray-500);margin-bottom:32px">Votre carte de membre est prête.</p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
          <a href="<?= UPLOAD_URL . clean($membre['carte_image']) ?>" download class="btn btn-gold btn-lg">📥 Télécharger la carte JPG</a>
          <?php if ($membre['carte_pdf']): ?>
            <a href="<?= UPLOAD_URL . clean($membre['carte_pdf']) ?>" target="_blank" class="btn btn-primary btn-lg">🖨️ Version PDF imprimable</a>
          <?php endif; ?>
        </div>
      </div>

    <?php elseif ($membre['preuve_paiement']): ?>
      <!-- Preuve envoyée, en attente -->
      <div class="form-card" style="text-align:center;padding:48px">
        <div style="font-size:4rem;margin-bottom:16px">⏳</div>
        <h2 style="color:var(--green-800);font-family:var(--ff-head);margin-bottom:8px">Preuve de paiement reçue !</h2>
        <p style="color:var(--gray-500);margin-bottom:16px">Notre équipe vérifie votre paiement. Votre carte sera générée dans les <strong>24h</strong>.</p>
        <div class="alert alert-info">📱 Vous recevrez votre carte sur <strong><?= clean($membre['telephone']) ?></strong></div>
      </div>

    <?php else: ?>

    <div style="display:grid;grid-template-columns:1fr 340px;gap:32px">

      <!-- Instructions paiement -->
      <div>

        <!-- Résumé membre -->
        <div class="form-card" style="margin-bottom:24px">
          <h3 class="form-title">Votre adhésion</h3>
          <div style="display:flex;align-items:center;gap:20px">
            <?php if ($membre['photo']): ?>
              <img src="<?= UPLOAD_URL . clean($membre['photo']) ?>" style="width:70px;height:70px;border-radius:50%;object-fit:cover;border:3px solid var(--gold-500)">
            <?php else: ?>
              <div style="width:70px;height:70px;border-radius:50%;background:var(--green-50);border:3px solid var(--gold-500);display:flex;align-items:center;justify-content:center;font-size:2rem">👤</div>
            <?php endif; ?>
            <div>
              <h4 style="color:var(--green-800);font-family:var(--ff-head);font-size:1.3rem"><?= clean($membre['prenom'].' '.$membre['nom']) ?></h4>
              <p style="color:var(--gold-500);font-size:.85rem;font-weight:600"><?= $roleLabel ?></p>
              <p style="color:var(--gray-500);font-size:.82rem"><?= clean($membre['region']) ?> · <?= clean($membre['numero_membre']) ?></p>
            </div>
          </div>
        </div>

        <!-- Modes de paiement -->
        <div class="form-card">
          <h3 class="form-title">💳 Choisissez votre mode de paiement</h3>

          <!-- Tabs -->
          <div style="display:flex;gap:8px;margin-bottom:24px">
            <button class="btn btn-primary btn-sm pay-tab active" onclick="showTab('wave',this)">📱 Wave</button>
            <button class="btn btn-ghost btn-sm pay-tab" onclick="showTab('orange',this)">🟠 Orange Money</button>
            <button class="btn btn-ghost btn-sm pay-tab" onclick="showTab('free',this)">🔵 Free Money</button>
          </div>

          <!-- Wave -->
          <div id="tab-wave" class="pay-content">
            <div style="background:var(--green-50);border-radius:var(--radius);padding:24px;margin-bottom:20px">
              <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
                <div style="font-size:2.5rem">📱</div>
                <div>
                  <h4 style="color:var(--green-800)">Paiement Wave</h4>
                  <p style="font-size:.85rem;color:var(--gray-500)">Envoyez exactement</p>
                </div>
              </div>
              <div style="background:var(--green-800);color:#fff;border-radius:var(--radius);padding:16px;text-align:center;margin-bottom:16px">
                <div style="font-size:2rem;font-family:var(--ff-head);color:var(--gold-300)"><?= $montantFormat ?> FCFA</div>
                <div style="font-size:.85rem;opacity:.7">Montant exact requis</div>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid var(--gray-100)">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">NUMÉRO WAVE</div>
                  <div style="font-weight:700;color:var(--green-800);font-size:1.1rem">+221 77 300 48 62</div>
                </div>
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid var(--gray-100)">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">RÉFÉRENCE</div>
                  <div style="font-weight:700;color:var(--gold-500);font-size:1rem"><?= $membre['numero_membre'] ?></div>
                </div>
              </div>
              <div class="alert alert-info" style="margin-top:12px;font-size:.82rem">
                ⚠️ Indiquez <strong><?= $membre['numero_membre'] ?></strong> comme motif du paiement
              </div>
            </div>
          </div>

          <!-- Orange Money -->
          <div id="tab-orange" class="pay-content" style="display:none">
            <div style="background:#fff7ed;border-radius:var(--radius);padding:24px;margin-bottom:20px;border:1px solid #fed7aa">
              <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
                <div style="font-size:2.5rem">🟠</div>
                <div>
                  <h4 style="color:#9a3412">Paiement Orange Money</h4>
                  <p style="font-size:.85rem;color:var(--gray-500)">Composez *144# ou utilisez l'appli</p>
                </div>
              </div>
              <div style="background:#ea580c;color:#fff;border-radius:var(--radius);padding:16px;text-align:center;margin-bottom:16px">
                <div style="font-size:2rem;font-family:var(--ff-head)"><?= $montantFormat ?> FCFA</div>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid #fed7aa">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">NUMÉRO OM</div>
                  <div style="font-weight:700;color:#9a3412;font-size:1.1rem">+221 77 300 48 62</div>
                </div>
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid #fed7aa">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">RÉFÉRENCE</div>
                  <div style="font-weight:700;color:var(--gold-500);font-size:1rem"><?= $membre['numero_membre'] ?></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Free Money -->
          <div id="tab-free" class="pay-content" style="display:none">
            <div style="background:#eff6ff;border-radius:var(--radius);padding:24px;margin-bottom:20px;border:1px solid #bfdbfe">
              <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
                <div style="font-size:2.5rem">🔵</div>
                <div>
                  <h4 style="color:#1e40af">Paiement Free Money</h4>
                </div>
              </div>
              <div style="background:#2563eb;color:#fff;border-radius:var(--radius);padding:16px;text-align:center;margin-bottom:16px">
                <div style="font-size:2rem;font-family:var(--ff-head)"><?= $montantFormat ?> FCFA</div>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid #bfdbfe">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">NUMÉRO FREE</div>
                  <div style="font-weight:700;color:#1e40af;font-size:1.1rem">+221 77 300 48 62</div>
                </div>
                <div style="background:#fff;padding:12px;border-radius:8px;text-align:center;border:1px solid #bfdbfe">
                  <div style="font-size:.72rem;color:var(--gray-500);margin-bottom:4px">RÉFÉRENCE</div>
                  <div style="font-weight:700;color:var(--gold-500);font-size:1rem"><?= $membre['numero_membre'] ?></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Upload preuve -->
          <div style="border-top:1px solid var(--gray-100);padding-top:24px;margin-top:8px">
            <h4 style="color:var(--green-800);margin-bottom:12px">📸 Envoyez la preuve de paiement</h4>
            <form method="POST" action="<?= SITE_URL ?>/api/paiement.php" enctype="multipart/form-data">
              <input type="hidden" name="membre_id" value="<?= $membre['id'] ?>">
              <div class="form-group">
                <label class="form-control" style="cursor:pointer;display:flex;align-items:center;gap:12px;padding:16px">
                  <span style="font-size:1.5rem">📷</span>
                  <div>
                    <div style="font-weight:600;color:var(--green-800)">Capture d'écran du paiement</div>
                    <div style="font-size:.82rem;color:var(--gray-500)" id="file-label">Cliquez pour sélectionner (JPG, PNG, max 5Mo)</div>
                  </div>
                  <input type="file" name="preuve" accept="image/*" required style="display:none" onchange="document.getElementById('file-label').textContent=this.files[0]?.name||'Fichier sélectionné'">
                </label>
              </div>
              <button type="submit" class="btn btn-gold btn-lg" style="width:100%;justify-content:center">
                ✅ Confirmer mon paiement
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Aperçu carte -->
      <div>
        <div class="form-card" style="text-align:center">
          <h4 style="color:var(--green-800);font-family:var(--ff-head);margin-bottom:16px">🪪 Votre future carte</h4>
          <div style="background:linear-gradient(135deg,#071a0e,#154d30);border-radius:12px;padding:20px;border:2px solid #c8962c;margin-bottom:16px">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
              <div style="width:32px;height:32px;border-radius:7px;background:rgba(200,150,44,.2);border:1.5px solid #c8962c;display:flex;align-items:center;justify-content:center;font-size:.75rem;color:#e8c97a;font-weight:700">JLM</div>
              <div style="text-align:left">
                <div style="font-size:.75rem;color:#fff;font-weight:600">JëL Liñu Moom</div>
                <div style="font-size:.6rem;color:#c8962c">Les Nationalistes</div>
              </div>
            </div>
            <?php if ($membre['photo']): ?>
              <img src="<?= UPLOAD_URL . clean($membre['photo']) ?>" style="width:70px;height:70px;border-radius:8px;object-fit:cover;border:2px solid #c8962c;margin-bottom:12px">
            <?php else: ?>
              <div style="width:70px;height:70px;border-radius:8px;background:rgba(255,255,255,.1);border:2px solid #c8962c;margin:0 auto 12px;display:flex;align-items:center;justify-content:center;font-size:2rem">👤</div>
            <?php endif; ?>
            <div style="color:#fff;font-weight:700;font-size:.95rem"><?= clean(strtoupper($membre['prenom'].' '.$membre['nom'])) ?></div>
            <div style="color:#e8c97a;font-size:.72rem;margin:4px 0"><?= strtoupper($roleLabel) ?></div>
            <div style="color:rgba(255,255,255,.5);font-size:.7rem"><?= clean($membre['numero_membre']) ?></div>
            <div style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(200,150,44,.2)">
              <span style="background:rgba(21,77,48,.5);color:#6ee79b;padding:3px 10px;border-radius:100px;font-size:.65rem;font-weight:700">✓ MEMBRE ACTIF</span>
            </div>
          </div>
          <p style="font-size:.78rem;color:var(--gray-500)">Disponible après validation du paiement</p>

          <div style="margin-top:20px;padding:16px;background:var(--gold-100);border-radius:var(--radius);text-align:left">
            <p style="font-size:.82rem;font-weight:700;color:var(--gold-700);margin-bottom:8px">📋 Récapitulatif</p>
            <div style="font-size:.82rem;color:var(--gray-700)">
              <div style="display:flex;justify-content:space-between;margin-bottom:4px">
                <span>Cotisation</span><span><?= $roleLabel ?></span>
              </div>
              <div style="display:flex;justify-content:space-between;font-weight:700;color:var(--green-800);font-size:.95rem;border-top:1px solid var(--gold-300);padding-top:8px;margin-top:8px">
                <span>Total</span><span><?= $montantFormat ?> FCFA</span>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <?php endif; ?>

  </div>
</section>

<script>
function showTab(tab, btn) {
  document.querySelectorAll('.pay-content').forEach(el => el.style.display='none');
  document.querySelectorAll('.pay-tab').forEach(el => { el.className='btn btn-ghost btn-sm pay-tab'; });
  document.getElementById('tab-'+tab).style.display='block';
  btn.className='btn btn-primary btn-sm pay-tab active';
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
