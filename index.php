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
        <div class="hero-logo-badge">
          <img src="<?= SITE_URL ?>/assets/img/logo_mns.jpeg" alt="Logo Jël Liñu Moom">
        </div>
        <span class="hero-label">LES NATIONALISTES</span>
        <h1 class="hero-title">JëL Liñu Moom</h1>
        <!--h1 class="hero-title">JËL LIÑU MOOM</h1-->
        <p class="hero-text">BÈGG RÈEW MI BÈGG WA RÈEW MI</p>

        <div class="hero-actions anim-up anim-delay-2">
          <a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-gold btn-lg">Adhérer au Parti</a>
          <a href="<?= SITE_URL ?>/don.php" class="btn btn-outline">Faire un don</a>
        </div>

        <div class="hero-note anim-up anim-delay-3">
          <span>Rejoignez le parti pour bâtir une Nation libre, forte et solidaire.</span>
        </div>
      </div>

      <div class="hero-visual anim-up anim-delay-2">
        <div class="hero-visual-bg"></div>
        <div class="hero-photo-card">
          <img src="<?= SITE_URL ?>/assets/img/Photo-President-Tahirou-SARR%202.png"
               alt="Président Jël Liñu Moom" class="hero-photo"
               onerror="this.style.display='none'">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ════════════════════════════════════════════
     INSIGHTS
═════════════════════════════════════════════ -->
<section class="insights" aria-labelledby="insights-title">
  <div class="container">
    <div class="insights-panel reveal">
      <div class="insights-heading">
        <span class="insights-kicker">Notre impact</span>
        <h2 id="insights-title">Une mobilisation qui <em>grandit</em></h2>
        <p>Une organisation nationale, portée par l'engagement de nos militants.</p>
      </div>

      <div class="insights-grid">
        <article class="insight-card insight-card-featured">
          <strong><?= number_format($stats['partisans'], 0, ',', ' ') ?></strong>
          <span>Militants actifs</span>
          <small>Engagés pour la souveraineté du Sénégal.</small>
        </article>
        <article class="insight-card">
          <strong><?= $stats['regions'] ?></strong>
          <span>Régions</span>
          <small>Une présence qui couvre le territoire national.</small>
        </article>
        <article class="insight-card">
          <strong><?= $stats['departements'] ?></strong>
          <span>Départements</span>
          <small>Des relais locaux au plus près des citoyens.</small>
        </article>
        <article class="insight-card">
          <strong><?= $stats['continents'] ?></strong>
          <span>Continents</span>
          <small>Une diaspora mobilisée autour du projet national.</small>
        </article>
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
        <img src="<?= SITE_URL ?>/assets/img/tahirou_sarr.webp"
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

    <div class="engage-panel reveal">
      <div class="engage-grid">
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
</div>
</section>

<!-- ════════════════════════════════════════════
     ACTIONS RAPIDES
═════════════════════════════════════════════ -->
<section class="section quick-actions">
  <div class="container">
    <div class="section-head">
      <span class="section-label">Agir maintenant</span>
      <h2>Rejoignez le <em>parti</em></h2>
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
