// ============================================================
//  JëL Liñu Moom — main.js
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  /* ── Burger menu ── */
  const burger    = document.getElementById('burger');
  const navLinks  = document.getElementById('navLinks');
  
  if (burger && navLinks) {
    // Fonction pour ouvrir/fermer le menu
    const toggleMenu = (isOpen) => {
      if (isOpen) {
        navLinks.classList.add('open');
        burger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
      } else {
        navLinks.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
      
      // Animation du burger icon
      const spans = burger.querySelectorAll('span');
      spans[0].style.transform = isOpen ? 'rotate(45deg) translate(6px, 6px)' : 'none';
      spans[1].style.opacity = isOpen ? '0' : '1';
      spans[2].style.transform = isOpen ? 'rotate(-45deg) translate(5px, -5px)' : 'none';
    };

    // Clic sur le burger button
    burger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = navLinks.classList.contains('open');
      toggleMenu(!isOpen);
    });

    // Fermer le menu quand on clique sur un lien
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', (e) => {
        // Si c'est un dropdown toggle, ne pas fermer
        const isDropdown = link.parentElement.classList.contains('nav-dropdown');
        const parentMenu = link.closest('.dropdown-menu');
        
        if (!isDropdown || !parentMenu) {
          // Fermer après un délai pour permettre la navigation
          setTimeout(() => {
            toggleMenu(false);
          }, 100);
        }
      });
    });

    // Fermer le menu quand on clique en dehors
    document.addEventListener('click', (e) => {
      if (navLinks.classList.contains('open')) {
        if (!navLinks.contains(e.target) && !burger.contains(e.target)) {
          toggleMenu(false);
        }
      }
    });

    // Fermer le menu avec la touche Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navLinks.classList.contains('open')) {
        toggleMenu(false);
      }
    });

    // Fermer le menu au redimensionnement
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768 && navLinks.classList.contains('open')) {
        toggleMenu(false);
      }
    });
  }

  /* ── Counter animation ── */
  function animateCounters() {
    document.querySelectorAll('.stat-num[data-target]').forEach(el => {
      const target  = parseInt(el.dataset.target);
      const suffix  = el.dataset.suffix || '';
      const duration = 1400;
      const step    = target / (duration / 16);
      let current   = 0;
      const timer   = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = Math.floor(current).toLocaleString('fr') + suffix;
        if (current >= target) clearInterval(timer);
      }, 16);
    });
  }
  const statsSection = document.querySelector('.hero-stats');
  if (statsSection) {
    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) { animateCounters(); observer.disconnect(); }
    }, { threshold: 0.3 });
    observer.observe(statsSection);
  }

  /* ── Amount buttons (don.php) ── */
  document.querySelectorAll('.amount-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const val = btn.dataset.amount;
      const input = document.getElementById('montantInput');
      if (!input) return;
      if (val === 'autre') {
        input.value = '';
        input.focus();
      } else {
        input.value = val;
      }
    });
  });

  /* ── Payment label selection sync ── */
  const payLabels = document.querySelectorAll('.pay-label');
  if (payLabels.length) {
    function updatePaySelection() {
      payLabels.forEach(label => {
        const input = label.querySelector('input.pay-option');
        if (!input) return;
        if (input.checked) label.classList.add('selected'); else label.classList.remove('selected');
      });
    }
    payLabels.forEach(label => {
      const input = label.querySelector('input.pay-option');
      if (!input) return;
      // clicking the label should check the input and update visuals
      label.addEventListener('click', (e) => {
        if (e.target.tagName.toLowerCase() === 'input') return;
        input.checked = true;
        updatePaySelection();
      });
      // update on change (keyboard navigation)
      input.addEventListener('change', updatePaySelection);
    });
    // init
    updatePaySelection();
  }

  /* ── Photo preview (adhesion.php) ── */
  const photoInput = document.getElementById('photoInput');
  const photoPreview = document.getElementById('photoPreview');
  if (photoInput && photoPreview) {
    photoInput.addEventListener('change', e => {
      const file = e.target.files[0];
      if (!file) return;
      if (file.size > 3 * 1024 * 1024) {
        alert('Photo trop lourde. Maximum 3 Mo.'); photoInput.value = ''; return;
      }
      const reader = new FileReader();
      reader.onload = ev => {
        photoPreview.src = ev.target.result;
        photoPreview.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });
  }

  /* ── Région → afficher/masquer champ Pays diaspora ── */
  const regionSel = document.getElementById('regionSel');
  const paysRow   = document.getElementById('paysRow');
  if (regionSel && paysRow) {
    function togglePays() {
      paysRow.style.display = regionSel.value === 'Diaspora' ? '' : 'none';
    }
    regionSel.addEventListener('change', togglePays);
    togglePays();
  }

  /* ── Scroll reveal ── */
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    const revealObserver = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); revealObserver.unobserve(e.target); } });
    }, { threshold: 0.12 });
    revealEls.forEach(el => revealObserver.observe(el));
  }

  /* ── Flash message auto-dismiss ── */
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  /* ── Download contact modal (documents.php) ── */
  const downloadModal = document.getElementById('downloadModal');
  if (downloadModal) {
    const downloadButtons = document.querySelectorAll('.download-document');
    const downloadDocIdInput = document.getElementById('download_doc_id');
    const downloadTitle = downloadModal.querySelector('.modal-head h3');
    const downloadForm = document.getElementById('downloadContactForm');
    const downloadFormMessage = document.getElementById('downloadFormMessage');

    const openModal = (title, id) => {
      if (!downloadModal || !downloadDocIdInput) return;
      downloadDocIdInput.value = id;
      if (downloadTitle) {
        downloadTitle.textContent = `Contact requis pour télécharger « ${title} »`;
      }
      downloadFormMessage.style.display = 'none';
      downloadFormMessage.textContent = '';
      downloadModal.classList.add('open');
      downloadModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
      if (!downloadModal) return;
      downloadModal.classList.remove('open');
      downloadModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    };

    downloadButtons.forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        openModal(btn.dataset.docTitle, btn.dataset.docId);
      });
    });

    downloadModal.querySelectorAll('.modal-close').forEach(btn => {
      btn.addEventListener('click', closeModal);
    });

    downloadModal.addEventListener('click', e => {
      if (e.target === downloadModal) closeModal();
    });

    if (downloadForm) {
      downloadForm.addEventListener('submit', async e => {
        e.preventDefault();
        if (!downloadForm.checkValidity()) {
          downloadForm.reportValidity();
          return;
        }
        const formData = new FormData(downloadForm);
        try {
          const res = await fetch(downloadForm.action, {
            method: 'POST',
            body: formData,
            headers: { 'Accept': 'application/json' }
          });
          const data = await res.json();
          if (!data.success) {
            downloadFormMessage.textContent = data.error || 'Erreur lors de l\'envoi.';
            downloadFormMessage.style.display = 'block';
            return;
          }
          if (data.downloadUrl) {
            closeModal();
            window.location.href = data.downloadUrl;
            return;
          }
          closeModal();
          alert(data.message || 'Message envoyé.');
        } catch (err) {
          downloadFormMessage.textContent = 'Erreur de connexion. Réessayez.';
          downloadFormMessage.style.display = 'block';
        }
      });
    }
  }

  /* ── Vérification membre (verification.php) ── */
  const verifForm = document.getElementById('verifForm');
  const verifResult = document.getElementById('verifResult');
  if (verifForm && verifResult) {
    verifForm.addEventListener('submit', async e => {
      e.preventDefault();
      const tel = document.getElementById('telVerif').value.trim();
      if (!tel) return;
      verifResult.innerHTML = '<p style="color:var(--gray-500);text-align:center">Recherche en cours…</p>';
      try {
        const res  = await fetch(`api/verification.php?tel=${encodeURIComponent(tel)}`);
        const data = await res.json();
        if (data.found) {
          const photo = data.membre.photo
            ? `<img src="${data.membre.photo}" alt="Photo" class="member-card-photo">`
            : `<div class="member-card-photo-placeholder">👤</div>`;
          verifResult.innerHTML = `
            <div class="member-card anim-up">
              <div class="member-card-header">
                ${photo}
                <div>
                  <h3>${data.membre.prenom} ${data.membre.nom}</h3>
                  <div class="member-card-role">${data.membre.role_label}</div>
                </div>
              </div>
              <div class="member-card-info">
                <div class="member-info-item"><strong>Région</strong><span>${data.membre.region}</span></div>
                <div class="member-info-item"><strong>Département</strong><span>${data.membre.departement || '—'}</span></div>
                <div class="member-info-item"><strong>Commune</strong><span>${data.membre.commune || '—'}</span></div>
                <div class="member-info-item"><strong>Membre depuis</strong><span>${data.membre.date_adhesion}</span></div>
              </div>
              <div class="member-card-footer">
                <span class="member-num">${data.membre.numero_membre}</span>
                <span class="status-badge status-actif">✓ Actif</span>
              </div>
            </div>`;
        } else {
          verifResult.innerHTML = `<div class="alert alert-danger">Aucun membre actif trouvé pour ce numéro.</div>`;
        }
      } catch {
        verifResult.innerHTML = `<div class="alert alert-danger">Erreur de connexion. Réessayez.</div>`;
      }
    });
  }

});

/* ── Reveal CSS ── */
const style = document.createElement('style');
style.textContent = `.reveal{opacity:0;transform:translateY(28px);transition:opacity .6s ease,transform .6s ease}.reveal.visible{opacity:1;transform:none}`;
document.head.appendChild(style);
