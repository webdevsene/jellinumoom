<?php
require_once __DIR__ . '/config.php';
$stats = getStats();
$pageTitle = 'Accueil';
$pageDesc  = 'JëL Liñu Moom — Pour un Sénégal souverain, digne, juste et maître de son destin.';
include __DIR__ . '/includes/header.php';
?>

<!-- ════════════════════════════════════════════
     HERO
═════════════════════════════════════════════ -->
<section class="hero">
  <div class="container">
    <div class="hero-inner">

      <div class="hero-content">
        <div class="hero-badge anim-up">
          <span class="badge badge-gold">🇸🇳 Parti politique · Sénégal</span>
        </div>

        <h1 class="hero-title anim-up anim-delay-1">
          Jël Liñu Moom
          <em>Les Nationalistes</em>
        </h1>

        <p class="hero-sub anim-up anim-delay-2">
          Bëgg Réew mi, Bëgg wa Réew mi — Pour un Sénégal souverain,
          digne, juste et maître de son destin.
        </p>

        <div class="hero-actions anim-up anim-delay-3">
          <a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-gold btn-lg">Adhérer au Parti</a>
          <a href="<?= SITE_URL ?>/apropos.php"  class="btn btn-outline-white">Découvrir notre vision</a>
          <a href="<?= SITE_URL ?>/don.php"       class="btn btn-outline-white">Faire un don</a>
        </div>

        <div class="hero-stats anim-up">
          <div class="stat-item">
            <div class="stat-num" data-target="14"><?= $stats['regions'] ?></div>
            <div class="stat-label">Régions</div>
          </div>
          <div class="stat-item">
            <div class="stat-num" data-target="46"><?= $stats['departements'] ?></div>
            <div class="stat-label">Départements</div>
          </div>
          <div class="stat-item">
            <div class="stat-num" data-target="<?= $stats['partisans'] ?>"><?= $stats['partisans'] ?></div>
            <div class="stat-label">Partisans inscrits</div>
          </div>
          <div class="stat-item">
            <div class="stat-num" data-target="3"><?= $stats['continents'] ?></div>
            <div class="stat-label">Continents</div>
          </div>
        </div>
      </div>

      <div class="hero-card anim-up anim-delay-2">
        <img src="<?= SITE_URL ?>/assets/img/tahirou_sarr.jpg"
             alt="Tahirou Sarr" class="hero-card-img"
             onerror="this.style.display='none'">
        <h4>Tahirou Sarr</h4>
        <p>Secrétaire Général</p>
        <div class="hero-card-role">JëL Liñu Moom</div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     QUI SOMMES-NOUS
═════════════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="about-grid">

      <div class="about-img-wrap reveal">
        <img src="<?= SITE_URL ?>/assets/img/tahirou_sarr.jpg"
             alt="Tahirou Sarr — Secrétaire Général" class="about-img"
             onerror="this.style.background='var(--green-100)'">
        <div class="about-img-accent">
          <strong>JLM</strong>
          <span>Secrétaire Général</span>
        </div>
      </div>

      <div class="about-content reveal">
        <span class="section-label">Qui sommes-nous</span>
        <h2>Un parti au service de la <em>Nation sénégalaise</em></h2>
        <div class="divider-gold"></div>

        <p>JËL LIÑU MOOM est un parti engagé pour la <strong>souveraineté intégrale</strong> du peuple sénégalais. Notre combat repose sur une conviction forte : la liberté politique d'une Nation ne peut être réelle sans dignité citoyenne, sans maîtrise de ses choix, sans justice sociale et sans indépendance dans l'organisation de son avenir.</p>

        <p>Notre projet s'inscrit dans une <strong>vision républicaine exigeante</strong>, fondée sur la primauté de l'intérêt général, le respect de la volonté populaire, l'unité nationale et la responsabilité civique.</p>

        <blockquote class="about-quote">
          "La souveraineté d'un peuple ne se négocie pas — elle se conquiert par l'engagement de chacun et la force d'une organisation unie."
        </blockquote>

        <div class="about-actions">
          <a href="<?= SITE_URL ?>/apropos.php"  class="btn btn-primary">Notre vision complète</a>
          <a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-outline">Devenir membre</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     ENGAGEMENTS
═════════════════════════════════════════════ -->
<section class="section engagements">
  <div class="container">
    <div class="section-head">
      <span class="section-label" style="color:var(--gold-300)">Nos engagements fondamentaux</span>
      <h2 style="color:var(--white)">Ce pour quoi nous <em>nous battons</em></h2>
      <div class="divider-gold centered"></div>
    </div>

    <div class="engage-grid reveal">
      <div class="engage-card">
        <div class="engage-icon">🏛️</div>
        <h4>Souveraineté nationale</h4>
        <p>Défendre l'indépendance intégrale du Sénégal face à toute ingérence extérieure, économique, militaire ou politique.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">⚖️</div>
        <h4>Justice sociale</h4>
        <p>Promouvoir l'équité et la redistribution juste des richesses nationales au profit de tous les Sénégalais.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">🗳️</div>
        <h4>État et citoyenneté</h4>
        <p>Renforcer les institutions républicaines et former des citoyens responsables, conscients de leurs droits et devoirs.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">📚</div>
        <h4>Formation militante</h4>
        <p>Développer des cadres disciplinés, loyaux et idéologiquement formés, capables de porter le projet national.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">🌍</div>
        <h4>Diaspora stratégique</h4>
        <p>Mobiliser les compétences, les ressources et l'énergie de la diaspora comme levier de développement national.</p>
      </div>
    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     ACTIONS RAPIDES
═════════════════════════════════════════════ -->
<section class="section quick-actions">
  <div class="container">
    <div class="section-head">
      <span class="section-label">Agir maintenant</span>
      <h2>Rejoignez le <em>mouvement</em></h2>
      <div class="divider-gold centered"></div>
    </div>

    <div class="actions-grid reveal">
      <a href="<?= SITE_URL ?>/adhesion.php" class="action-card">
        <div class="action-icon">✊</div>
        <h4>Adhérer</h4>
        <p>Rejoindre le Parti et recevoir votre carte de membre officielle.</p>
      </a>
      <a href="<?= SITE_URL ?>/don.php" class="action-card">
        <div class="action-icon">💚</div>
        <h4>Faire un don</h4>
        <p>Soutenir financièrement le Parti et ses actions sur le terrain.</p>
      </a>
      <a href="<?= SITE_URL ?>/documents.php" class="action-card">
        <div class="action-icon">📄</div>
        <h4>Documents</h4>
        <p>Consulter les textes officiels, l'idéologie et la stratégie du Parti.</p>
      </a>
      <a href="<?= SITE_URL ?>/contact.php" class="action-card">
        <div class="action-icon">✉️</div>
        <h4>Écrire au Président</h4>
        <p>Prendre contact directement avec la direction du Parti.</p>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
