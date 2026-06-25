<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'Documents';
$cat = isset($_GET['cat']) ? clean($_GET['cat']) : '';
$cats_labels = [
  ''          => 'Tous',
  'ideologie' => 'Idéologie',
  'reglement' => 'Règlement',
  'diaspora'  => 'Diaspora',
  'strategie' => 'Stratégie',
  'communique'=> 'Communiqué',
  'autre'     => 'Autre',
];

try {
  $pdo = getPDO();
  if ($cat && array_key_exists($cat, $cats_labels)) {
    $stmt = $pdo->prepare("SELECT * FROM documents WHERE categorie=? ORDER BY date_pub DESC");
    $stmt->execute([$cat]);
  } else {
    $stmt = $pdo->query("SELECT * FROM documents ORDER BY date_pub DESC");
  }
  $docs = $stmt->fetchAll();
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
    <div class="doc-filters reveal">
      <?php foreach ($cats_labels as $key => $label): ?>
        <a href="<?= SITE_URL ?>/documents.php<?= $key ? '?cat='.$key : '' ?>"
           class="filter-btn <?= $cat === $key ? 'active' : '' ?>">
          <?= $label ?>
        </a>
      <?php endforeach; ?>
    </div>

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
                <a href="<?= SITE_URL . '/uploads/' . clean($doc['fichier']) ?>"
                   target="_blank" class="btn btn-outline btn-sm">📄 Télécharger</a>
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

<?php include __DIR__ . '/includes/footer.php'; ?>
