<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/generate_card.php';
$adminTitle = 'Paiements & Cartes';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $membre_id = (int)($_POST['membre_id'] ?? 0);

    try {
        $pdo  = getPDO();
        $stmt = $pdo->prepare("SELECT * FROM membres WHERE id=? LIMIT 1");
        $stmt->execute([$membre_id]);
        $membre = $stmt->fetch();
        if (!$membre) throw new Exception('Membre introuvable.');

        if ($action === 'valider_paiement') {
            // Générer la carte image JPG
            $carteJpg  = genererCarteImage($membre);
            // Générer la carte HTML/PDF
            $carteHtml = genererCartePDF($membre);

            // Mettre à jour le membre
            $pdo->prepare("UPDATE membres SET statut='actif', statut_paiement='confirme', carte_image=?, carte_pdf=? WHERE id=?")
                ->execute([$carteJpg, $carteHtml, $membre_id]);

            $success = "✅ Paiement validé ! Carte générée pour <strong>{$membre['prenom']} {$membre['nom']}</strong>.";

        } elseif ($action === 'rejeter_paiement') {
            $pdo->prepare("UPDATE membres SET statut_paiement='rejete', preuve_paiement=NULL WHERE id=?")->execute([$membre_id]);
            $success = 'Paiement rejeté. Le membre a été notifié.';

        } elseif ($action === 'regenerer') {
            $carteJpg  = genererCarteImage($membre);
            $carteHtml = genererCartePDF($membre);
            $pdo->prepare("UPDATE membres SET carte_image=?, carte_pdf=? WHERE id=?")->execute([$carteJpg, $carteHtml, $membre_id]);
            $success = "Carte régénérée pour <strong>{$membre['prenom']} {$membre['nom']}</strong>.";
        }

    } catch(Exception $e) {
        $error = 'Erreur : ' . $e->getMessage();
    }
}

// Membres avec preuve de paiement en attente
try {
    $pdo = getPDO();
    $enAttentePaiement = $pdo->query("SELECT * FROM membres WHERE statut_paiement='en_attente' ORDER BY date_adhesion DESC")->fetchAll();
    $membresAvecCarte  = $pdo->query("SELECT * FROM membres WHERE statut='actif' AND carte_image IS NOT NULL ORDER BY date_adhesion DESC LIMIT 20")->fetchAll();
    $totalCotisations  = 0;
    $rolesMap = ['militant'=>5000,'cadre'=>10000,'responsable_communal'=>10000,'responsable_diaspora'=>10000];
    foreach ($pdo->query("SELECT role, COUNT(*) as nb FROM membres WHERE statut_paiement='confirme' GROUP BY role")->fetchAll() as $r) {
        $totalCotisations += ($rolesMap[$r['role']] ?? 5000) * $r['nb'];
    }
} catch(Exception $e) {
    $enAttentePaiement = $membresAvecCarte = [];
    $totalCotisations = 0;
}

$rolesLabels = ['militant'=>'Militant','cadre'=>'Cadre','responsable_communal'=>'Resp. Communal','responsable_diaspora'=>'Resp. Diaspora'];
include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<!-- Stats cotisations -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="stat-card">
    <div class="stat-icon gold">💰</div>
    <div><div class="stat-num"><?= number_format($totalCotisations,0,',',' ') ?></div><div class="stat-label">FCFA de cotisations</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue">⏳</div>
    <div><div class="stat-num" style="color:<?= count($enAttentePaiement)>0?'#dc2626':'inherit' ?>"><?= count($enAttentePaiement) ?></div><div class="stat-label">Paiements à valider</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green">🪪</div>
    <div><div class="stat-num"><?= count($membresAvecCarte) ?></div><div class="stat-label">Cartes générées</div></div>
  </div>
</div>

<!-- Paiements en attente -->
<?php if (!empty($enAttentePaiement)): ?>
<div class="card" style="margin-bottom:24px;border:2px solid #fbbf24">
  <div class="card-head" style="background:#fef9c3">
    <h3>⏳ Paiements à valider — Générer les cartes (<?= count($enAttentePaiement) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Membre</th><th>Rôle</th><th>Cotisation</th><th>Preuve</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($enAttentePaiement as $m): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <?php if ($m['photo']): ?>
                <img src="<?= UPLOAD_URL . clean($m['photo']) ?>" class="member-photo" alt="">
              <?php else: ?>
                <div class="member-photo-placeholder">👤</div>
              <?php endif; ?>
              <div>
                <div class="cell-name"><?= clean($m['prenom'].' '.$m['nom']) ?></div>
                <div class="cell-mono"><?= clean($m['telephone']) ?></div>
              </div>
            </div>
          </td>
          <td><?= $rolesLabels[$m['role']] ?? $m['role'] ?></td>
          <td>
            <strong style="color:var(--green-800);font-size:1.1rem">
              <?= number_format((['militant'=>5000,'cadre'=>10000,'responsable_communal'=>10000,'responsable_diaspora'=>10000][$m['role']] ?? 5000),0,',',' ') ?> F
            </strong>
          </td>
          <td>
            <?php if ($m['preuve_paiement']): ?>
              <a href="<?= UPLOAD_URL . clean($m['preuve_paiement']) ?>" target="_blank" class="btn btn-ghost btn-sm">👁 Voir preuve</a>
            <?php else: ?>
              <span style="color:var(--gray-500);font-size:.82rem">Pas de preuve</span>
            <?php endif; ?>
          </td>
          <td><?= date('d/m/Y H:i', strtotime($m['date_adhesion'])) ?></td>
          <td style="white-space:nowrap">
            <form method="POST" style="display:inline">
              <input type="hidden" name="membre_id" value="<?= $m['id'] ?>">
              <input type="hidden" name="action" value="valider_paiement">
              <button class="btn btn-primary btn-sm" data-confirm="Valider le paiement et générer la carte de <?= clean($m['prenom']) ?> ?">
                🪪 Valider + Générer carte
              </button>
            </form>
            <form method="POST" style="display:inline">
              <input type="hidden" name="membre_id" value="<?= $m['id'] ?>">
              <input type="hidden" name="action" value="rejeter_paiement">
              <button class="btn btn-danger btn-sm" data-confirm="Rejeter ce paiement ?">❌ Rejeter</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php else: ?>
<div class="alert alert-info" style="margin-bottom:24px">✅ Aucun paiement en attente de validation.</div>
<?php endif; ?>

<!-- Membres avec cartes -->
<div class="card">
  <div class="card-head">
    <h3>🪪 Cartes générées</h3>
    <span style="font-size:.82rem;color:var(--gray-500)"><?= count($membresAvecCarte) ?> carte(s)</span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Membre</th><th>N° Membre</th><th>Rôle</th><th>Carte JPG</th><th>Carte PDF</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php if (empty($membresAvecCarte)): ?>
          <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--gray-500)">Aucune carte générée</td></tr>
        <?php else: ?>
          <?php foreach ($membresAvecCarte as $m): ?>
          <tr>
            <td class="cell-name"><?= clean($m['prenom'].' '.$m['nom']) ?></td>
            <td class="cell-mono"><?= clean($m['numero_membre']) ?></td>
            <td><?= $rolesLabels[$m['role']] ?? $m['role'] ?></td>
            <td>
              <?php if ($m['carte_image']): ?>
                <a href="<?= UPLOAD_URL . clean($m['carte_image']) ?>" target="_blank" class="btn btn-ghost btn-sm">📥 JPG</a>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td>
              <?php if ($m['carte_pdf']): ?>
                <a href="<?= UPLOAD_URL . clean($m['carte_pdf']) ?>" target="_blank" class="btn btn-ghost btn-sm">🖨️ PDF</a>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td>
              <form method="POST" style="display:inline">
                <input type="hidden" name="membre_id" value="<?= $m['id'] ?>">
                <input type="hidden" name="action" value="regenerer">
                <button class="btn btn-outline btn-sm">🔄 Régénérer</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
