<?php
require_once __DIR__ . '/config.php';
$pageTitle = 'À propos';
$pageDesc  = 'Notre vision, nos engagements — JëL Liñu Moom';
include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <p class="breadcrumb">À propos du Parti</p>
    <h1>Notre vision, nos <em>engagements</em></h1>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="about-grid">

      <div class="about-img-wrap reveal">
        <img src="<?= SITE_URL ?>/assets/img/tahirou_sarr.webp"
             alt="Tahirou Sarr" class="about-img"
             onerror="this.style.background='var(--green-100)'">
        <div class="about-img-accent">
          <strong>JLM</strong>
          <span>Charte Fondatrice</span>
        </div>
      </div>

      <div class="about-content reveal">
        <span class="section-label">Qui sommes-nous</span>
        <h2>JëL Liñu Moom / <em>Les Nationalistes</em></h2>
        <div class="divider-gold"></div>

        <p>JËL LIÑU MOOM / LES NATIONALISTES est un parti engagé pour la <strong>souveraineté intégrale</strong> du peuple sénégalais. Notre combat repose sur une conviction forte : la liberté politique d'une Nation ne peut être réelle sans dignité citoyenne, sans maîtrise de ses choix, sans justice sociale et sans indépendance dans l'organisation de son avenir.</p>

        <p>Notre projet s'inscrit dans une <strong>vision républicaine exigeante</strong>, fondée sur la primauté de l'intérêt général, le respect de la volonté populaire, l'unité nationale et la responsabilité civique. Nous croyons en un Sénégal fort par ses citoyens, fort par son État, fort par ses valeurs et fort par sa capacité à définir lui-même son modèle de développement.</p>

        <p>Le Parti rassemble des femmes et des hommes décidés à servir la Nation avec discipline, loyauté, rigueur et engagement. Il se veut à la fois un instrument de <strong>transformation politique</strong>, un cadre de <strong>formation civique</strong> et une force organisée au service du peuple sénégalais.</p>

        <blockquote class="about-quote">
          "La souveraineté d'un peuple ne se négocie pas, elle se conquiert par l'engagement de chacun, la formation des militants et la force d'une organisation unie et disciplinée."
          <br><br><strong>— Jël Liñu Moom, Charte fondatrice</strong>
        </blockquote>

        <div class="about-actions">
          <a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-primary">Adhérer au Parti</a>
          <a href="<?= SITE_URL ?>/documents.php" class="btn btn-outline">Lire nos documents</a>
          <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline">Écrire au Président</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Engagements détaillés -->
<section class="section engagements">
  <div class="container">
    <div class="section-head">
      <span class="section-label" style="color:var(--gold-300)">Nos engagements fondamentaux</span>
      <h2 style="color:var(--white)">Les <em>piliers</em> de notre action</h2>
      <div class="divider-gold centered"></div>
    </div>

    <div class="engage-grid reveal">
      <div class="engage-card">
        <div class="engage-icon">🏛️</div>
        <h4>Souveraineté nationale</h4>
        <p>Défendre l'indépendance intégrale du Sénégal face à toute ingérence extérieure, économique, militaire ou politique. Le peuple sénégalais est seul maître de son destin.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">⚖️</div>
        <h4>Justice sociale</h4>
        <p>Promouvoir l'équité, l'égalité des chances et la redistribution juste des richesses nationales au profit de tous les Sénégalais, sans exclusion.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">🗳️</div>
        <h4>État et citoyenneté</h4>
        <p>Renforcer les institutions républicaines et former des citoyens responsables, conscients de leurs droits et de leurs devoirs envers la Nation.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">📚</div>
        <h4>Formation militante</h4>
        <p>Développer des cadres disciplinés, loyaux et idéologiquement formés, capables de porter le projet national avec rigueur et cohérence.</p>
      </div>
      <div class="engage-card">
        <div class="engage-icon">🌍</div>
        <h4>Mobilisation de la diaspora</h4>
        <p>Mobiliser les compétences, les ressources et l'énergie de la diaspora sénégalaise comme levier de développement et de rayonnement national.</p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
