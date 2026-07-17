<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Documents';
$cat = isset($_GET['cat']) ? clean($_GET['cat']) : '';
$search = trim($_GET['search'] ?? '');
$cats_labels = [
  ''          => 'Tous',
  'ideologie' => 'Idéologie',
  'reglement' => 'Règlement',
  'diaspora'  => 'Diaspora',
  'strategie' => 'Stratégie',
  'communique'=> 'Communiqué',
  'autre'     => 'Autre',
];

$downloadReady = false;
$downloadFile = '';
$downloadTitle = '';

try {
  $pdo = getPDO();

  $where = [];
  $params = [];
  if ($cat && array_key_exists($cat, $cats_labels)) {
    $where[] = 'categorie = ?';
    $params[] = $cat;
  }
  if ($search !== '') {
    $where[] = 'titre LIKE ?';
    $params[] = '%'.$search.'%';
  }

  $sql = 'SELECT * FROM documents' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY date_pub DESC';
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $docs = $stmt->fetchAll();

  if (isset($_SESSION['contact_download_ready']) && $_SESSION['contact_download_ready']) {
    $downloadReady = true;
    $downloadFile = $_SESSION['contact_download_file'] ?? '';
    $downloadTitle = $_SESSION['contact_download_name'] ?? 'Télécharger le document';
    unset($_SESSION['contact_download_ready'], $_SESSION['contact_download_file'], $_SESSION['contact_download_name']);
  }
} catch(Exception $e) { $docs = []; }

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">Bibliothèque du Parti</p>
    <h1>Nos <em>documents</em> officiels</h1>
  </div>
</div>

<section class="section-sm">
  <div class="container">

    <!-- Filtres -->
    <div class="doc-filters reveal" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between">
      <div style="display:flex;flex-wrap:wrap;gap:10px;">
        <?php foreach ($cats_labels as $key => $label): ?>
          <a href="<?= SITE_URL ?>/documents.php<?= $key ? '?cat='.$key : '' ?>"
             class="filter-btn <?= $cat === $key ? 'active' : '' ?>">
            <?= $label ?>
          </a>
        <?php endforeach; ?>
      </div>
      <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <?php if ($cat): ?><input type="hidden" name="cat" value="<?= clean($cat) ?>"><?php endif; ?>
        <input type="text" name="search" class="form-control" placeholder="Rechercher un document" value="<?= clean($search) ?>" style="max-width:240px;">
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
      </form>
    </div>

    <?php if ($downloadReady && $downloadFile): ?>
      <div class="alert alert-success" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <span>Merci ! Vous pouvez maintenant télécharger le document.</span>
        <a href="<?= $downloadFile ?>" class="btn btn-gold btn-sm" download><?= clean($downloadTitle) ?></a>
      </div>
    <?php endif; ?>

    <!-- Grille documents -->
    <?php if (empty($docs)): ?>
      <div class="alert alert-info" style="text-align:center">Aucun document disponible dans cette catégorie pour le moment.</div>
    <?php else: ?>
      <div class="docs-grid">
        <?php foreach ($docs as $doc): ?>
          <div class="doc-card reveal">
            <div class="doc-cat"><?= $cats_labels[$doc['categorie']] ?? $doc['categorie'] ?></div>
            <h4><?= clean($doc['titre']) ?></h4>
            <?php if ($doc['description']): ?>
              <p><?= clean($doc['description']) ?></p>
            <?php endif; ?>
            <div class="doc-card-footer">
              <span class="doc-date"><?= date('d/m/Y', strtotime($doc['date_pub'])) ?></span>
              <?php if ($doc['fichier']): ?>
                <a href="#" class="btn btn-outline btn-sm download-document" data-doc-id="<?= $doc['id'] ?>" data-doc-title="<?= clean($doc['titre']) ?>">📄 Télécharger</a>
              <?php else: ?>
                <span class="badge badge-green">Document texte</span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<!-- Popup contact requis pour téléchargement -->
<div id="downloadModal" class="modal-overlay" aria-hidden="true">
  <div class="modal">
    <div class="modal-head">
      <h3>Contact requis pour télécharger</h3>
      <button type="button" class="modal-close" aria-label="Fermer">✕</button>
    </div>
    <div class="modal-body">
      <p>Veuillez remplir ce formulaire de contact pour recevoir le lien de téléchargement du document.</p>
      <form method="POST" action="<?= SITE_URL ?>/api/contact.php" id="downloadContactForm">
        <input type="hidden" name="download_doc_id" id="download_doc_id" value="">
        <input type="hidden" name="ajax" value="1">
        <div id="downloadFormMessage" class="alert alert-danger" style="display:none;margin-bottom:16px"></div>
        <div class="form-group">
          <label>Nom complet <span class="req">*</span></label>
          <input type="text" name="nom" class="form-control" required placeholder="Votre nom">
        </div>
        <div class="form-group">
          <label>Email <span class="req">*</span></label>
          <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
        </div>
        <div class="form-group">
          <label>Sujet</label>
          <input type="text" name="sujet" class="form-control" placeholder="Pourquoi vous souhaitez ce document ?">
        </div>
        <div class="form-group">
          <label>Message <span class="req">*</span></label>
          <textarea name="message" class="form-control" rows="4" required placeholder="Votre message…"></textarea>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:16px">
          <button type="submit" class="btn btn-primary">Envoyer et obtenir le lien</button>
          <button type="button" class="btn btn-ghost btn-sm modal-close">Annuler</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
