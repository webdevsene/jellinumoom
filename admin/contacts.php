<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Messages';

$success = $error = '';
$pdo = getPDO();

// ===== AJAX API ENDPOINT FOR MODAL DETAIL =====
if (isset($_GET['action']) && $_GET['action'] === 'detail') {
    header('Content-Type: application/json');
    $contactId = (int)$_GET['id'];
    
    try {
        // Mark as read
        $pdo->prepare("UPDATE contacts SET lu=1 WHERE id=?")->execute([$contactId]);
        
        // Get contact details
        $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id=?");
        $stmt->execute([$contactId]);
        $contact = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$contact) throw new Exception('Contact not found');
        
        // Get replies history
        $repliesStmt = $pdo->prepare(
            "SELECT r.*, a.nom AS admin_nom FROM reponses_contacts r 
             JOIN admins a ON r.admin_id=a.id 
             WHERE r.contact_id=? 
             ORDER BY r.date_reponse ASC"
        );
        $repliesStmt->execute([$contactId]);
        $reponses = $repliesStmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['contact' => $contact, 'reponses' => $reponses ?: []]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// ===== POST HANDLERS =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    
    try {
        if ($action === 'lu' && $id) {
            $pdo->prepare("UPDATE contacts SET lu=1 WHERE id=?")->execute([$id]);
            $success = 'Message marqué comme lu.';
        } elseif ($action === 'supprimer' && $id) {
            $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([$id]);
            $success = 'Message supprimé.';
        } elseif ($action === 'tout_lu') {
            $pdo->query("UPDATE contacts SET lu=1");
            $success = 'Tous les messages marqués comme lus.';
        } elseif ($action === 'repondre' && $id) {
            $reponse = trim($_POST['message_reponse'] ?? '');
            if (strlen($reponse) < 3) throw new Exception('Réponse trop courte');
            
            $adminId = $_SESSION['admin_id'];
            $pdo->prepare(
                "INSERT INTO reponses_contacts (contact_id, admin_id, message_reponse) VALUES (?,?,?)"
            )->execute([$id, $adminId, $reponse]);
            
            $success = 'Réponse envoyée avec succès.';
        }
    } catch (Exception $e) {
        $error = 'Erreur : ' . $e->getMessage();
    }
}

// ===== GET DATA WITH FILTERS & PAGINATION =====
$search = trim($_GET['search'] ?? '');
$luFilter = $_GET['lu'] ?? 'tous';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

// Build WHERE clause
$where = [];
$params = [];

if ($search) {
    $where[] = "(nom LIKE ? OR email LIKE ? OR sujet LIKE ? OR message LIKE ?)";
    $searchTerm = '%' . $search . '%';
    $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
}

if ($luFilter === '0') {
    $where[] = "lu = 0";
} elseif ($luFilter === '1') {
    $where[] = "lu = 1";
}

$whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';

// Get total count
$countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM contacts $whereClause");
$countStmt->execute($params);
$total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($total / $perPage);
$page = min($page, max(1, $totalPages));
$offset = ($page - 1) * $perPage;

// Get paginated results
$sql = "SELECT * FROM contacts $whereClause ORDER BY date_envoi DESC LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
$params[] = $perPage;
$params[] = $offset;
$stmt->execute($params);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unread count
$unreadCount = $pdo->query("SELECT COUNT(*) as count FROM contacts WHERE lu=0")->fetch()['count'];

include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<div class="card">
  <div class="card-head">
    <h3>Messages reçus <span class="badge" style="background:var(--red-500);color:white;margin-left:10px;font-size:0.8rem;padding:4px 8px"><?= $unreadCount ?> nouveau<?= $unreadCount > 1 ? 'x' : '' ?></span></h3>
    <form method="POST" style="display:inline">
      <input type="hidden" name="action" value="tout_lu">
      <button class="btn btn-ghost btn-sm">✓ Tout marquer lu</button>
    </form>
  </div>
  
  <!-- Filters Bar -->
  <form method="GET" style="padding:16px;border-bottom:1px solid var(--gray-200);display:grid;grid-template-columns:1fr 200px auto;gap:12px;align-items:end">
    <div>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Chercher par nom, email, sujet ou message..." class="form-control" style="width:100%">
    </div>
    <select name="lu" class="form-control">
      <option value="tous" <?= $luFilter === 'tous' ? 'selected' : '' ?>>Tous les messages</option>
      <option value="0" <?= $luFilter === '0' ? 'selected' : '' ?>>🔴 Nouveaux seulement</option>
      <option value="1" <?= $luFilter === '1' ? 'selected' : '' ?>>✅ Lus seulement</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">🔍 Filtrer</button>
  </form>
  
  <!-- Table -->
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nom</th>
          <th>Email</th>
          <th>Sujet</th>
          <th>Message</th>
          <th style="width:80px">État</th>
          <th style="width:140px">Date</th>
          <th style="width:80px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($messages)): ?>
          <tr>
            <td colspan="7" style="text-align:center;padding:48px;color:var(--gray-500)">
              📭 Aucun message
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($messages as $msg): ?>
            <tr style="<?= !$msg['lu'] ? 'background:var(--gold-100);font-weight:500' : '' ?>;cursor:pointer;hover:background:var(--gray-50)" onclick="openDetail(<?= $msg['id'] ?>)">
              <td class="cell-name"><?= clean($msg['nom']) ?></td>
              <td>
                <a href="mailto:<?= clean($msg['email']) ?>" onclick="event.stopPropagation()" style="color:var(--green-700)">
                  <?= clean($msg['email']) ?>
                </a>
              </td>
              <td><?= $msg['sujet'] ? clean($msg['sujet']) : '—' ?></td>
              <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= clean($msg['message']) ?>">
                <?= clean(substr($msg['message'], 0, 100)) ?>
              </td>
              <td style="text-align:center">
                <?php if ($msg['lu']): ?>
                  <span style="color:var(--green-600);font-size:1.2rem">✅</span>
                <?php else: ?>
                  <span style="display:inline-block;width:8px;height:8px;background:var(--red-500);border-radius:50%"></span>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap;font-size:0.9rem">
                <?= date('d/m/y H:i', strtotime($msg['date_envoi'])) ?>
              </td>
              <td style="white-space:nowrap" onclick="event.stopPropagation()">
                <form method="POST" style="display:inline">
                  <input type="hidden" name="action" value="supprimer">
                  <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                  <button class="btn btn-danger btn-sm" data-confirm="Supprimer ce message ?">🗑</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  
  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <div style="padding:16px;text-align:center;border-top:1px solid var(--gray-200);display:flex;justify-content:center;gap:8px;align-items:center">
      <?php if ($page > 1): ?>
        <a href="?page=1&search=<?= urlencode($search) ?>&lu=<?= $luFilter ?>" class="page-btn">« Début</a>
        <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&lu=<?= $luFilter ?>" class="page-btn">‹ Précédent</a>
      <?php endif; ?>
      
      <span style="padding:8px 16px;background:var(--gray-100);border-radius:4px;font-size:0.9rem">
        Page <strong><?= $page ?></strong> sur <strong><?= $totalPages ?></strong>
      </span>
      
      <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&lu=<?= $luFilter ?>" class="page-btn">Suivant ›</a>
        <a href="?page=<?= $totalPages ?>&search=<?= urlencode($search) ?>&lu=<?= $luFilter ?>" class="page-btn">Fin »</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<!-- Modal Detail -->
<div id="modalDetail" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);z-index:2000;display:flex;align-items:center;justify-content:center">
  <div style="background:white;border-radius:8px;box-shadow:0 10px 40px rgba(0,0,0,0.2);max-width:650px;width:95%;max-height:85vh;overflow-y:auto;animation:slideUp 0.3s ease">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:20px;border-bottom:1px solid var(--gray-200);background:var(--gray-50)">
      <h3 style="margin:0">Détail du message</h3>
      <button onclick="closeDetail()" style="background:none;border:none;font-size:24px;cursor:pointer;color:var(--gray-600);padding:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center">×</button>
    </div>
    
    <div style="padding:20px">
      <!-- Contact Details -->
      <div id="contactDetail" style="background:var(--blue-50);padding:16px;border-radius:6px;border-left:4px solid var(--blue-500)"></div>
      
      <!-- Replies History -->
      <div id="repliesHistory" style="margin-top:24px"></div>
      
      <!-- Reply Form -->
      <form id="replyForm" method="POST" style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gray-200)">
        <input type="hidden" name="action" value="repondre">
        <input type="hidden" name="id" id="contactId">
        <label style="display:block;margin-bottom:8px;font-weight:500">Votre réponse</label>
        <textarea name="message_reponse" class="form-control" rows="4" placeholder="Écrivez votre réponse..." required></textarea>
        <button type="submit" class="btn btn-primary" style="margin-top:12px;width:100%">📤 Envoyer la réponse</button>
      </form>
    </div>
  </div>
</div>

<style>
@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

#modalDetail {
  display: none !important;
}

#modalDetail.active {
  display: flex !important;
}

.page-btn {
  display: inline-block;
  padding: 8px 12px;
  background: var(--gray-200);
  border: 1px solid var(--gray-300);
  border-radius: 4px;
  cursor: pointer;
  text-decoration: none;
  color: var(--gray-800);
  font-size: 0.9rem;
  transition: all 0.2s;
}

.page-btn:hover {
  background: var(--gray-300);
  border-color: var(--gray-400);
}
</style>

<script>
function openDetail(contactId) {
  fetch('<?= SITE_URL ?>/admin/contacts.php?action=detail&id=' + contactId)
    .then(r => {
      if (!r.ok) throw new Error('Network error');
      return r.json();
    })
    .then(data => {
      if (data.error) throw new Error(data.error);
      
      const contact = data.contact;
      const replies = data.reponses || [];
      
      // Format contact details
      const detailHtml = `
        <div>
          <p style="margin:0 0 12px 0"><strong>De:</strong> ${escapeHtml(contact.nom)}</p>
          <p style="margin:0 0 12px 0"><strong>Email:</strong> <a href="mailto:${escapeHtml(contact.email)}" style="color:var(--green-600)">${escapeHtml(contact.email)}</a></p>
          ${contact.sujet ? `<p style="margin:0 0 12px 0"><strong>Sujet:</strong> ${escapeHtml(contact.sujet)}</p>` : ''}
          <p style="margin:0 0 12px 0"><strong>Date:</strong> ${new Date(contact.date_envoi).toLocaleString('fr-FR', {year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit'})}</p>
          <hr style="border:none;border-top:1px solid rgba(0,0,0,0.1);margin:12px 0">
          <p style="margin:0;line-height:1.6;white-space:pre-wrap">${escapeHtml(contact.message)}</p>
        </div>
      `;
      document.getElementById('contactDetail').innerHTML = detailHtml;
      
      // Format replies history
      let repliesHtml = '';
      if (replies.length > 0) {
        repliesHtml = '<h4 style="margin:0 0 16px 0;padding-bottom:8px;border-bottom:2px solid var(--green-300)">📋 Historique des réponses</h4>';
        replies.forEach((reply, idx) => {
          repliesHtml += `
            <div style="background:var(--green-50);padding:12px;border-radius:6px;margin-bottom:12px;border-left:3px solid var(--green-500)">
              <p style="margin:0 0 8px 0;font-size:0.85rem;color:var(--gray-700)">
                <strong>${escapeHtml(reply.admin_nom)}</strong> • 
                ${new Date(reply.date_reponse).toLocaleString('fr-FR', {year:'numeric',month:'2-digit',day:'2-digit',hour:'2-digit',minute:'2-digit'})}
              </p>
              <p style="margin:0;line-height:1.5;white-space:pre-wrap">${escapeHtml(reply.message_reponse)}</p>
            </div>
          `;
        });
      } else {
        repliesHtml = '<p style="color:var(--gray-500);font-size:0.9rem;font-style:italic">Aucune réponse pour le moment.</p>';
      }
      document.getElementById('repliesHistory').innerHTML = repliesHtml;
      
      // Update form
      document.getElementById('contactId').value = contactId;
      document.getElementById('replyForm').reset();
      
      // Show modal
      const modal = document.getElementById('modalDetail');
      modal.classList.add('active');
      modal.style.display = 'flex';
    })
    .catch(e => {
      console.error('Error:', e);
      alert('❌ Erreur lors du chargement du détail: ' + e.message);
    });
}

function closeDetail() {
  const modal = document.getElementById('modalDetail');
  modal.classList.remove('active');
  modal.style.display = 'none';
}

function escapeHtml(text) {
  if (!text) return '';
  const map = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
  };
  return text.replace(/[&<>"']/g, m => map[m]);
}

// Handle form submission
document.getElementById('replyForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const formData = new FormData(this);
  const btn = this.querySelector('button[type="submit"]');
  const originalText = btn.textContent;
  btn.disabled = true;
  btn.textContent = '⏳ Envoi...';
  
  fetch('', {
    method: 'POST',
    body: formData
  })
  .then(r => r.text())
  .then(() => {
    btn.textContent = '✅ Envoyé!';
    setTimeout(() => {
      closeDetail();
      location.reload();
    }, 1000);
  })
  .catch(e => {
    btn.disabled = false;
    btn.textContent = originalText;
    alert('❌ Erreur: ' + e.message);
  });
});

// Close modal when clicking outside
document.getElementById('modalDetail').addEventListener('click', function(e) {
  if (e.target === this) closeDetail();
});

// Keyboard support
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeDetail();
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
