<?php // includes/footer.php ?>

<footer>
  <div class="container">
    <div class="footer-grid">

      <div class="footer-brand">
        <div class="navbar-logo" style="margin-bottom:16px;">
          <div class="logo-badge">JLM</div>
          <div class="logo-text">
            <strong>JëL Liñu Moom</strong>
            <span>Les Nationalistes</span>
          </div>
        </div>
        <p>Bëgg Réew mi, Bëgg wa Réew mi<br>Pour un Sénégal souverain, digne, juste et maître de son destin.</p>
        <div class="footer-cta-row">
          <a href="<?= SITE_URL ?>/adhesion.php" class="btn btn-gold btn-sm">Rejoindre le Parti</a>
          <a href="<?= SITE_URL ?>/don.php" class="btn btn-outline-white btn-sm">Faire un don</a>
        </div>
      </div>

      <div class="footer-col">
        <h5>Navigation</h5>
        <ul>
          <li><a href="<?= SITE_URL ?>/">Accueil</a></li>
          <li><a href="<?= SITE_URL ?>/apropos.php">À propos</a></li>
          <li><a href="<?= SITE_URL ?>/adhesion.php">Adhésion</a></li>
          <li><a href="<?= SITE_URL ?>/don.php">Faire un don</a></li>
          <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Documents</h5>
        <ul>
          <li><a href="<?= SITE_URL ?>/documents.php?cat=ideologie">Idéologie</a></li>
          <li><a href="<?= SITE_URL ?>/documents.php?cat=reglement">Règlement</a></li>
          <li><a href="<?= SITE_URL ?>/documents.php?cat=diaspora">Diaspora</a></li>
          <li><a href="<?= SITE_URL ?>/documents.php?cat=strategie">Stratégie</a></li>
        </ul>
      </div>

      <div class="footer-col footer-contact">
        <h5>Contact</h5>
        <p>📧 <a href="mailto:contact@jlm.sn">contact@jlm.sn</a></p>
        <p>📞 <a href="tel:+221773004862">+221 77 300 48 62</a></p>
        <div class="footer-contact-meta">
          <p style="font-size:.72rem;color:rgba(255,255,255,.35);margin-bottom:8px;letter-spacing:.05em;text-transform:uppercase">Développé par</p>
          <a href="https://semtec.sn" target="_blank">
            <img src="<?= SITE_URL ?>/assets/img/logo_mns.jpeg" alt="Nationalistes du Sénégal"
                 style="height:38px;opacity:.75;transition:opacity .2s"
                 onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=.75">
          </a>
          <p style="font-size:.72rem;color:rgba(255,255,255,.3);margin-top:6px">Bureau · Digital · & des Stratégies Numériques</p>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> JëL Liñu Moom — Les Nationalistes. Tous droits réservés.</span>
      <div class="footer-links">
        <a href="<?= SITE_URL ?>/admin/">Espace Admin</a>
        <span class="footer-divider">|</span>
        <a href="#" target="_blank" class="footer-credit-link">Site créé par BUDiSN</a>
      </div>
    </div>
  </div>
</footer>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
