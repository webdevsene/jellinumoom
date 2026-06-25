    </div><!-- /admin-content -->
  </main><!-- /admin-main -->
</div><!-- /admin-layout -->

<script>
// Mobile sidebar toggle
const sidebar = document.getElementById('adminSidebar');
document.getElementById('burgerAdmin')?.addEventListener('click', () => {
  sidebar?.classList.toggle('open');
});

// Auto-close alerts
document.querySelectorAll('.alert').forEach(a => {
  setTimeout(() => { a.style.opacity='0'; a.style.transition='opacity .5s'; setTimeout(()=>a.remove(),500); }, 5000);
});

// Confirm delete
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm || 'Confirmer cette action ?')) e.preventDefault();
  });
});

// Modals
document.querySelectorAll('[data-modal]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById(btn.dataset.modal)?.classList.add('open');
  });
});
document.querySelectorAll('.modal-close, .modal-overlay').forEach(el => {
  el.addEventListener('click', e => {
    if (e.target === el) el.closest('.modal-overlay')?.classList.remove('open');
  });
});
</script>
</body>
</html>
