<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Documents';

$success = $error = '';
$editDoc = null;

$cats = ['ideologie'=>'Idéologie','reglement'=>'Règlement','diaspora'=>'Diaspora','strategie'=>'Stratégie','communique'=>'Communiqué','autre'=>'Autre'];
$filterCat = isset($_GET['cat']) ? clean($_GET['cat']) : '';
$search    = trim($_GET['search'] ?? '');
$editId    = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;

// Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        $pdo = getPDO();

        if ($action === 'ajouter' || $action === 'modifier') {
            $titre    = trim($_POST['titre'] ?? '');
            $cat      = $_POST['categorie'] ?? '';
            $desc     = trim($_POST['description'] ?? '');
            $id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;

            if (!$titre || !$cat) {
                $error = 'Titre et catégorie sont obligatoires.';
            } else {
                $fichierName = null;
                $oldFile = null;

                if ($action === 'modifier') {
                    $row = $pdo->prepare("SELECT fichier FROM documents WHERE id=?");
                    $row->execute([$id]);
                    $oldFile = $row->fetchColumn();
                    $fichierName = $oldFile;
                }

                if (!empty($_FILES['fichier']['name'])) {
                    $f = $_FILES['fichier'];
                    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                    if ($f['type'] !== 'application/pdf' && $ext !== 'pdf') {
                        $error = 'Seuls les fichiers PDF sont acceptés.';
                    } elseif ($f['size'] > 20*1024*1024) {
                        $error = 'Fichier trop volumineux (max 20 Mo).';
                    } else {
                        $fichierName = 'doc_'.uniqid().'.pdf';
                        if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $fichierName)) {
                            if ($oldFile && file_exists(UPLOAD_DIR . $oldFile)) {
                                unlink(UPLOAD_DIR . $oldFile);
                            }
                        } else {
                            $error = 'Impossible d\'enregistrer le fichier.';
                        }
                    }
                }

                if (!$error) {
                    if ($action === 'ajouter') {
                        $pdo->prepare("INSERT INTO documents (titre,categorie,description,fichier) VALUES (?,?,?,?)")
                            ->execute([$titre,$cat,$desc ?: null,$fichierName]);
                        $success = 'Document ajouté avec succès.';
                    } else {
                        $pdo->prepare("UPDATE documents SET titre=?,categorie=?,description=?,fichier=? WHERE id=?")
                            ->execute([$titre,$cat,$desc ?: null,$fichierName,$id]);
                        $success = 'Document modifié avec succès.';
                        $editId = $id;
                    }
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
    $pdo = getPDO();
    if ($editId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM documents WHERE id=?");
        $stmt->execute([$editId]);
        $editDoc = $stmt->fetch();
        if (!$editDoc) {
            $editId = 0;
            $editDoc = null;
        }
    }

    $where = [];
    $params = [];
    if ($filterCat && isset($cats[$filterCat])) {
        $where[] = 'categorie = ?';
        $params[] = $filterCat;
    }
    if ($search) {
        $where[] = 'titre LIKE ?';
        $params[] = '%'.$search.'%';
    }

    $sql = 'SELECT * FROM documents' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY date_pub DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $docs = $stmt->fetchAll();
} catch(Exception $e) { $docs = []; }

include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">

  <!-- Liste documents -->
  <div class="card">
    <div class="card-head">
      <div>
        <h3>Documents officiels</h3>
        <span style="font-size:.82rem;color:var(--gray-500)"><?= count($docs) ?> document(s)</span>
      </div>
      <a href="<?= SITE_URL ?>/admin/documents.php" class="btn btn-ghost btn-sm">Réinitialiser</a>
    </div>
    <div class="filters-bar">
      <form method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;width:100%">
        <input type="text" name="search" value="<?= clean($search) ?>" placeholder="Rechercher un titre" class="form-control" style="max-width:260px;" />
        <select name="cat" class="form-control" style="max-width:220px;">
          <option value="">Toutes les catégories</option>
          <?php foreach ($cats as $k => $v): ?>
            <option value="<?= $k ?>" <?= $filterCat === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-gold btn-sm">Filtrer</button>
      </form>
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
                  <a href="<?= SITE_URL ?>/admin/documents.php?edit=<?= $d['id'] ?>" class="btn btn-outline btn-sm">✏️ Modifier</a>
                  <form method="POST" style="display:inline">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= $d['id'] ?>">
                    <button class="btn btn-danger btn-sm" data-confirm="Supprimer ce document ?">🗑</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Formulaire ajout / modification -->
  <div class="card" style="position:sticky;top:80px">
    <div class="card-head"><h3><?= $editDoc ? '✏️ Modifier un document' : '➕ Ajouter un document' ?></h3></div>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="<?= $editDoc ? 'modifier' : 'ajouter' ?>">
      <?php if ($editDoc): ?><input type="hidden" name="id" value="<?= $editDoc['id'] ?>"><?php endif; ?>
      <div style="padding:20px">
        <div class="form-group">
          <label class="form-label">Titre <span style="color:var(--gold-500)">*</span></label>
          <input type="text" name="titre" class="form-control" required placeholder="Nom du document" value="<?= clean($editDoc['titre'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Catégorie <span style="color:var(--gold-500)">*</span></label>
          <select name="categorie" class="form-control" required>
            <option value="">— Choisir —</option>
            <?php foreach ($cats as $k=>$v): ?>
              <option value="<?= $k ?>" <?= (isset($editDoc['categorie']) && $editDoc['categorie'] === $k) ? 'selected' : '' ?>><?= $v ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Brève description…"><?= clean($editDoc['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $editDoc ? 'Remplacer le fichier PDF' : 'Fichier PDF (optionnel, max 20 Mo)' ?></label>
          <input type="file" name="fichier" class="form-control" accept="application/pdf">
          <?php if ($editDoc && $editDoc['fichier']): ?>
            <p style="margin-top:8px;font-size:.85rem;color:var(--gray-500)">Fichier actuel : <a href="<?= UPLOAD_URL . clean($editDoc['fichier']) ?>" target="_blank"><?= clean($editDoc['fichier']) ?></a></p>
          <?php endif; ?>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary"><?= $editDoc ? '💾 Mettre à jour' : '💾 Enregistrer' ?></button>
        <?php if ($editDoc): ?>
          <a href="<?= SITE_URL ?>/admin/documents.php" class="btn btn-ghost btn-sm">Annuler</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
