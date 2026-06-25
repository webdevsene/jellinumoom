<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Documents';

$success = $error = '';

// Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        $pdo = getPDO();

        if ($action === 'ajouter') {
            $titre    = trim($_POST['titre'] ?? '');
            $cat      = $_POST['categorie'] ?? '';
            $desc     = trim($_POST['description'] ?? '');
            if (!$titre || !$cat) { $error = 'Titre et catégorie sont obligatoires.'; }
            else {
                $fichierName = null;
                if (!empty($_FILES['fichier']['name'])) {
                    $f = $_FILES['fichier'];
                    if ($f['type'] !== 'application/pdf' && pathinfo($f['name'],PATHINFO_EXTENSION) !== 'pdf') {
                        $error = 'Seuls les fichiers PDF sont acceptés.';
                    } elseif ($f['size'] > 20*1024*1024) {
                        $error = 'Fichier trop volumineux (max 20 Mo).';
                    } else {
                        $fichierName = 'doc_'.uniqid().'.pdf';
                        move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $fichierName);
                    }
                }
                if (!$error) {
                    $pdo->prepare("INSERT INTO documents (titre,categorie,description,fichier) VALUES (?,?,?,?)")
                        ->execute([$titre,$cat,$desc ?: null,$fichierName]);
                    $success = 'Document ajouté avec succès.';
                }
            }
        } elseif ($action === 'supprimer') {
            $id = (int)$_POST['id'];
            $row = $pdo->prepare("SELECT fichier FROM documents WHERE id=?"); $row->execute([$id]);
            $f = $row->fetchColumn();
            if ($f && file_exists(UPLOAD_DIR.$f)) unlink(UPLOAD_DIR.$f);
            $pdo->prepare("DELETE FROM documents WHERE id=?")->execute([$id]);
            $success = 'Document supprimé.';
        }
    } catch(Exception $e) { $error = 'Erreur : '.$e->getMessage(); }
}

try {
    $pdo  = getPDO();
    $docs = $pdo->query("SELECT * FROM documents ORDER BY date_pub DESC")->fetchAll();
} catch(Exception $e) { $docs = []; }

$cats = ['ideologie'=>'Idéologie','reglement'=>'Règlement','diaspora'=>'Diaspora','strategie'=>'Stratégie','communique'=>'Communiqué','autre'=>'Autre'];
include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">

  <!-- Liste documents -->
  <div class="card">
    <div class="card-head">
      <h3>Documents officiels</h3>
      <span style="font-size:.82rem;color:var(--gray-500)"><?= count($docs) ?> document(s)</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Titre</th><th>Catégorie</th><th>Fichier</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php if (empty($docs)): ?>
            <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-500)">Aucun document</td></tr>
          <?php else: ?>
            <?php foreach ($docs as $d): ?>
              <tr>
                <td class="cell-name"><?= clean($d['titre']) ?></td>
                <td><span class="badge badge-actif"><?= $cats[$d['categorie']] ?? $d['categorie'] ?></span></td>
                <td>
                  <?php if ($d['fichier']): ?>
                    <a href="<?= UPLOAD_URL . clean($d['fichier']) ?>" target="_blank" class="btn btn-ghost btn-sm">📄 PDF</a>
                  <?php else: ?>
                    <span style="color:var(--gray-500);font-size:.82rem">—</span>
                  <?php endif; ?>
                </td>
                <td style="white-space:nowrap"><?= date('d/m/Y', strtotime($d['date_pub'])) ?></td>
                <td>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <button class="btn btn-danger btn-sm" data-confirm="Supprimer ce document ?">🗑 Supprimer</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Formulaire ajout -->
  <div class="card" style="position:sticky;top:80px">
    <div class="card-head"><h3>➕ Ajouter un document</h3></div>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="ajouter">
      <div style="padding:20px">
        <div class="form-group">
          <label class="form-label">Titre <span style="color:var(--gold-500)">*</span></label>
          <input type="text" name="titre" class="form-control" required placeholder="Nom du document">
        </div>
        <div class="form-group">
          <label class="form-label">Catégorie <span style="color:var(--gold-500)">*</span></label>
          <select name="categorie" class="form-control" required>
            <option value="">— Choisir —</option>
            <?php foreach ($cats as $k=>$v): ?>
              <option value="<?=$k?>"><?=$v?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Brève description…"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Fichier PDF (optionnel, max 20 Mo)</label>
          <input type="file" name="fichier" class="form-control" accept="application/pdf">
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
      </div>
    </form>
  </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
