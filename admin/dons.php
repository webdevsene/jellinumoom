<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Dons';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    try {
        $pdo = getPDO();
        if ($action === 'confirmer' && $id) {
            $pdo->prepare("UPDATE dons SET statut='confirme' WHERE id=?")->execute([$id]);
            $success = 'Don confirmé.';
        } elseif ($action === 'annuler' && $id) {
            $pdo->prepare("UPDATE dons SET statut='annule' WHERE id=?")->execute([$id]);
            $success = 'Don annulé.';
        } elseif ($action === 'supprimer' && $id) {
            $pdo->prepare("DELETE FROM dons WHERE id=?")->execute([$id]);
            $success = 'Don supprimé.';
        }
    } catch(Exception $e) { $error = 'Erreur : ' . $e->getMessage(); }
}

$filtreStatut = $_GET['statut'] ?? '';
$filtrePay    = $_GET['mode'] ?? '';
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 20;

try {
    $pdo = getPDO();
    $where = []; $params = [];
    if ($filtreStatut) { $where[] = "statut=?"; $params[] = $filtreStatut; }
    if ($filtrePay)    { $where[] = "mode_paiement=?"; $params[] = $filtrePay; }
    $sql = "SELECT * FROM dons" . ($where ? " WHERE ".implode(" AND ",$where) : "") . " ORDER BY date_don DESC";
    $all = $pdo->prepare($sql); $all->execute($params);
    $tous = $all->fetchAll();
    $total = count($tous);
    $dons  = array_slice($tous, ($page-1)*$perPage, $perPage);
    $pages = max(1, ceil($total/$perPage));

    $totalConfirme = (float)$pdo->query("SELECT COALESCE(SUM(montant),0) FROM dons WHERE statut='confirme'")->fetchColumn();
    $totalAttente  = (float)$pdo->query("SELECT COALESCE(SUM(montant),0) FROM dons WHERE statut='en_attente'")->fetchColumn();
} catch(Exception $e) { $dons = []; $total = 0; $pages = 1; $totalConfirme = $totalAttente = 0; }

include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<!-- Totaux -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="stat-card">
    <div class="stat-icon green">✅</div>
    <div><div class="stat-num"><?= number_format($totalConfirme,0,',',' ') ?></div><div class="stat-label">FCFA confirmés</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon blue">⏳</div>
    <div><div class="stat-num"><?= number_format($totalAttente,0,',',' ') ?></div><div class="stat-label">FCFA en attente</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon gold">📊</div>
    <div><div class="stat-num"><?= $total ?></div><div class="stat-label">Total transactions</div></div>
  </div>
</div>

<div class="card">
  <form method="GET" class="filters-bar">
    <select name="statut">
      <option value="">Tous statuts</option>
      <option value="en_attente" <?= $filtreStatut==='en_attente'?'selected':'' ?>>En attente</option>
      <option value="confirme"   <?= $filtreStatut==='confirme'?'selected':'' ?>>Confirmés</option>
      <option value="annule"     <?= $filtreStatut==='annule'?'selected':'' ?>>Annulés</option>
    </select>
    <select name="mode">
      <option value="">Tous modes</option>
      <option value="wave"         <?= $filtrePay==='wave'?'selected':'' ?>>Wave</option>
      <option value="orange_money" <?= $filtrePay==='orange_money'?'selected':'' ?>>Orange Money</option>
      <option value="free_money"   <?= $filtrePay==='free_money'?'selected':'' ?>>Free Money</option>
      <option value="virement"     <?= $filtrePay==='virement'?'selected':'' ?>>Virement</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    <a href="<?= SITE_URL ?>/admin/dons.php" class="btn btn-ghost btn-sm">Réinitialiser</a>
    <span style="margin-left:auto;font-size:.82rem;color:var(--gray-500)"><?= $total ?> don(s)</span>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Référence</th><th>Nom</th><th>Téléphone</th><th>Montant</th><th>Mode</th><th>Anonyme</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php if (empty($dons)): ?>
          <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--gray-500)">Aucun don</td></tr>
        <?php else: ?>
          <?php foreach ($dons as $d): ?>
            <tr>
              <td class="cell-mono"><?= clean($d['reference']) ?></td>
              <td><?= $d['nom'] ? clean($d['nom']) : '<em style="color:var(--gray-500)">Anonyme</em>' ?></td>
              <td><?= $d['telephone'] ? clean($d['telephone']) : '—' ?></td>
              <td><strong style="color:var(--green-800)"><?= number_format($d['montant'],0,',',' ') ?> F</strong></td>
              <td><?= ucfirst(str_replace('_',' ',$d['mode_paiement'])) ?></td>
              <td><?= $d['anonyme'] ? '✓' : '—' ?></td>
              <td><span class="badge badge-<?= $d['statut'] ?>"><?= ucfirst($d['statut']) ?></span></td>
              <td style="white-space:nowrap"><?= date('d/m/Y', strtotime($d['date_don'])) ?></td>
              <td style="white-space:nowrap">
                <?php if ($d['statut'] === 'en_attente'): ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <input type="hidden" name="action" value="confirmer">
                    <button class="btn btn-primary btn-sm">✅</button>
                  </form>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <input type="hidden" name="action" value="annuler">
                    <button class="btn btn-ghost btn-sm" data-confirm="Annuler ce don ?">✗</button>
                  </form>
                <?php endif; ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="id" value="<?= $d['id'] ?>">
                  <input type="hidden" name="action" value="supprimer">
                  <button class="btn btn-danger btn-sm" data-confirm="Supprimer ce don ?">🗑</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($i=1;$i<=$pages;$i++): ?>
        <a href="?page=<?=$i?>&statut=<?=$filtreStatut?>&mode=<?=$filtrePay?>" class="page-btn <?=$i===$page?'active':''?>"><?=$i?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
