<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Membres';

$success = $error = '';
// Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    try {
        $pdo = getPDO();
        if ($action === 'valider' && $id) {
            $pdo->prepare("UPDATE membres SET statut='actif' WHERE id=?")->execute([$id]);
            $success = 'Membre validé avec succès.';
        } elseif ($action === 'suspendre' && $id) {
            $pdo->prepare("UPDATE membres SET statut='suspendu' WHERE id=?")->execute([$id]);
            $success = 'Membre suspendu.';
        } elseif ($action === 'supprimer' && $id) {
            // Supprimer photo si existe
            $row = $pdo->prepare("SELECT photo FROM membres WHERE id=?");
            $row->execute([$id]);
            $photo = $row->fetchColumn();
            if ($photo && file_exists(UPLOAD_DIR . $photo)) unlink(UPLOAD_DIR . $photo);
            $pdo->prepare("DELETE FROM membres WHERE id=?")->execute([$id]);
            $success = 'Membre supprimé.';
        } elseif ($action === 'attente' && $id) {
            $pdo->prepare("UPDATE membres SET statut='en_attente' WHERE id=?")->execute([$id]);
            $success = 'Membre remis en attente.';
        }
    } catch(Exception $e) { $error = 'Erreur : ' . $e->getMessage(); }
}

// Filtres
$filtreStatut = $_GET['statut'] ?? '';
$filtreRegion = $_GET['region'] ?? '';
$recherche    = trim($_GET['q'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 20;

try {
    $pdo = getPDO();
    $where = []; $params = [];
    if ($filtreStatut) { $where[] = "statut=?"; $params[] = $filtreStatut; }
    if ($filtreRegion) { $where[] = "region=?"; $params[] = $filtreRegion; }
    if ($recherche)    { $where[] = "(prenom LIKE ? OR nom LIKE ? OR telephone LIKE ? OR numero_membre LIKE ?)"; $q="%$recherche%"; $params = array_merge($params,[$q,$q,$q,$q]); }
    $sql = "SELECT * FROM membres" . ($where ? " WHERE ".implode(" AND ",$where) : "") . " ORDER BY date_adhesion DESC";
    $stmtAll = $pdo->prepare($sql); $stmtAll->execute($params);
    $tous = $stmtAll->fetchAll();
    $total = count($tous);
    $membres = array_slice($tous, ($page-1)*$perPage, $perPage);
    $pages = max(1, ceil($total/$perPage));

    $regions = ['Dakar','Thiès','Saint-Louis','Ziguinchor','Kaolack','Diourbel','Tambacounda','Fatick','Kolda','Matam','Kaffrine','Kédougou','Sédhiou','Louga','Diaspora'];
} catch(Exception $e) { $membres = []; $total = 0; $pages = 1; $regions = []; }

$roles = ['militant'=>'Militant','cadre'=>'Cadre local','responsable_communal'=>'Resp. Communal','responsable_diaspora'=>'Resp. Diaspora'];

include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<div class="card">
  <!-- Filtres -->
  <form method="GET" class="filters-bar">
    <input type="text" name="q" placeholder="🔍 Rechercher…" value="<?= clean($recherche) ?>" style="flex:1;min-width:180px">
    <select name="statut">
      <option value="">Tous statuts</option>
      <option value="en_attente" <?= $filtreStatut==='en_attente' ? 'selected' : '' ?>>En attente</option>
      <option value="actif"      <?= $filtreStatut==='actif'      ? 'selected' : '' ?>>Actifs</option>
      <option value="suspendu"   <?= $filtreStatut==='suspendu'   ? 'selected' : '' ?>>Suspendus</option>
    </select>
    <select name="region">
      <option value="">Toutes régions</option>
      <?php foreach ($regions as $r): ?>
        <option value="<?= $r ?>" <?= $filtreRegion===$r ? 'selected' : '' ?>><?= $r ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    <a href="<?= SITE_URL ?>/admin/membres.php" class="btn btn-ghost btn-sm">Réinitialiser</a>
    <span style="margin-left:auto;font-size:.82rem;color:var(--gray-500)"><?= $total ?> résultat(s)</span>
  </form>

  <!-- Table -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Photo</th><th>Nom complet</th><th>N° Membre</th>
          <th>Téléphone</th><th>Région</th><th>Rôle</th>
          <th>Statut</th><th>Date</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($membres)): ?>
          <tr><td colspan="9" style="text-align:center;padding:32px;color:var(--gray-500)">Aucun membre trouvé</td></tr>
        <?php else: ?>
          <?php foreach ($membres as $m): ?>
            <tr>
              <td>
                <?php if ($m['photo']): ?>
                  <img src="<?= UPLOAD_URL . clean($m['photo']) ?>" class="member-photo" alt="">
                <?php else: ?>
                  <div class="member-photo-placeholder">👤</div>
                <?php endif; ?>
              </td>
              <td class="cell-name"><?= clean($m['prenom'].' '.$m['nom']) ?></td>
              <td class="cell-mono"><?= clean($m['numero_membre'] ?? '—') ?></td>
              <td><?= clean($m['telephone']) ?></td>
              <td><?= clean($m['region']) ?></td>
              <td><?= $roles[$m['role']] ?? $m['role'] ?></td>
              <td><span class="badge badge-<?= $m['statut'] ?>"><?= ucfirst(str_replace('_',' ',$m['statut'])) ?></span></td>
              <td style="white-space:nowrap"><?= date('d/m/Y', strtotime($m['date_adhesion'])) ?></td>
              <td style="white-space:nowrap">
                <?php if ($m['statut'] === 'en_attente'): ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <input type="hidden" name="action" value="valider">
                    <button type="submit" class="btn btn-primary btn-sm">✅ Valider</button>
                  </form>
                <?php elseif ($m['statut'] === 'actif'): ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <input type="hidden" name="action" value="suspendre">
                    <button type="submit" class="btn btn-ghost btn-sm" data-confirm="Suspendre ce membre ?">⏸ Suspendre</button>
                  </form>
                <?php else: ?>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                    <input type="hidden" name="action" value="valider">
                    <button type="submit" class="btn btn-primary btn-sm">♻️ Réactiver</button>
                  </form>
                <?php endif; ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="id" value="<?= $m['id'] ?>">
                  <input type="hidden" name="action" value="supprimer">
                  <button type="submit" class="btn btn-danger btn-sm" data-confirm="Supprimer définitivement ce membre ?">🗑</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php for ($i=1; $i<=$pages; $i++): ?>
        <a href="?page=<?= $i ?>&statut=<?= $filtreStatut ?>&region=<?= $filtreRegion ?>&q=<?= urlencode($recherche) ?>"
           class="page-btn <?= $i===$page ? 'active' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
