<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Dashboard';

try {
    $pdo = getPDO();
    $totalMembres   = (int)$pdo->query("SELECT COUNT(*) FROM membres")->fetchColumn();
    $actifMembres   = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='actif'")->fetchColumn();
    $pendingMembres = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='en_attente'")->fetchColumn();
    $suspendus      = (int)$pdo->query("SELECT COUNT(*) FROM membres WHERE statut='suspendu'")->fetchColumn();
    $totalDons      = (float)$pdo->query("SELECT COALESCE(SUM(montant),0) FROM dons WHERE statut='confirme'")->fetchColumn();
    $donsPending    = (float)$pdo->query("SELECT COALESCE(SUM(montant),0) FROM dons WHERE statut='en_attente'")->fetchColumn();
    $totalDocs      = (int)$pdo->query("SELECT COUNT(*) FROM documents")->fetchColumn();
    $unreadContacts = (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE lu=0")->fetchColumn();
    $totalAdmins    = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

    // Membres en attente de validation
    $aValider = $pdo->query("SELECT * FROM membres WHERE statut='en_attente' ORDER BY date_adhesion DESC LIMIT 10")->fetchAll();

    // Derniers membres actifs
    $derniersMembres = $pdo->query("SELECT * FROM membres ORDER BY date_adhesion DESC LIMIT 6")->fetchAll();

    // Stats par région
    $statsRegions = $pdo->query("SELECT region, COUNT(*) as nb FROM membres WHERE statut='actif' GROUP BY region ORDER BY nb DESC LIMIT 5")->fetchAll();

    // Derniers dons
    $derniersDons = $pdo->query("SELECT * FROM dons ORDER BY date_don DESC LIMIT 5")->fetchAll();
    
    // Derniers messages non-lus
    $dernierMessagesNonLus = $pdo->query("SELECT * FROM contacts WHERE lu=0 ORDER BY date_envoi DESC LIMIT 5")->fetchAll();

} catch(Exception $e) {
    $totalMembres = $actifMembres = $pendingMembres = $suspendus = 0;
    $totalDons = $donsPending = 0;
    $totalDocs = $unreadContacts = $totalAdmins = 0;
    $aValider = $derniersMembres = $statsRegions = $derniersDons = $dernierMessagesNonLus = [];
}
$roles = ['militant'=>'Militant','cadre'=>'Cadre local','responsable_communal'=>'Resp. Communal','responsable_diaspora'=>'Resp. Diaspora'];

// Traitement validation rapide
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    try {
        if ($action === 'valider')   $pdo->prepare("UPDATE membres SET statut='actif' WHERE id=?")->execute([$id]);
        if ($action === 'rejeter')   $pdo->prepare("UPDATE membres SET statut='suspendu' WHERE id=?")->execute([$id]);
        header('Location: ' . SITE_URL . '/admin/index.php'); exit;
    } catch(Exception $e) {}
}

include __DIR__ . '/includes/header.php';
?>

<!-- ── KPI Cards ── -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">👥</div>
        <div><div class="stat-num"><?= $totalMembres ?></div><div class="stat-label">Total membres</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold">✅</div>
        <div><div class="stat-num"><?= $actifMembres ?></div><div class="stat-label">Membres actifs</div></div>
    </div>
    <div class="stat-card" style="cursor:pointer" onclick="location='<?= SITE_URL ?>/admin/membres.php?statut=en_attente'">
        <div class="stat-icon blue">⏳</div>
        <div><div class="stat-num" style="color:<?= $pendingMembres > 0 ? '#dc2626' : 'inherit' ?>"><?= $pendingMembres ?></div><div class="stat-label">En attente</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">💚</div>
        <div><div class="stat-num"><?= number_format($totalDons,0,',',' ') ?></div><div class="stat-label">FCFA confirmés</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">⌛</div>
        <div><div class="stat-num"><?= number_format($donsPending,0,',',' ') ?></div><div class="stat-label">FCFA en attente</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">✉️</div>
        <div><div class="stat-num"><?= $unreadContacts ?></div><div class="stat-label">Messages non lus</div></div>
    </div>
</div>

<!-- ── Validation rapide ── -->
<?php if (!empty($aValider)): ?>
<div class="card" style="margin-bottom:24px;border:2px solid #fbbf24">
    <div class="card-head" style="background:#fef9c3">
        <h3>⏳ Membres en attente de validation (<?= count($aValider) ?>)</h3>
        <a href="<?= SITE_URL ?>/admin/membres.php?statut=en_attente" class="btn btn-ghost btn-sm">Voir tout →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Photo</th><th>Nom complet</th><th>Téléphone</th><th>Région</th><th>Rôle</th><th>Date</th><th>Validation rapide</th></tr>
            </thead>
            <tbody>
                <?php foreach ($aValider as $m): ?>
                <tr>
                    <td>
                        <?php if ($m['photo']): ?>
                            <img src="<?= UPLOAD_URL . clean($m['photo']) ?>" class="member-photo" alt="">
                        <?php else: ?>
                            <div class="member-photo-placeholder">👤</div>
                        <?php endif; ?>
                    </td>
                    <td class="cell-name"><?= clean($m['prenom'].' '.$m['nom']) ?></td>
                    <td><?= clean($m['telephone']) ?></td>
                    <td><?= clean($m['region']) ?></td>
                    <td><span class="badge badge-en_attente"><?= $roles[$m['role']] ?? $m['role'] ?></span></td>
                    <td><?= date('d/m/Y', strtotime($m['date_adhesion'])) ?></td>
                    <td style="white-space:nowrap">
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <input type="hidden" name="action" value="valider">
                            <button class="btn btn-primary btn-sm">✅ Valider</button>
                        </form>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <input type="hidden" name="action" value="rejeter">
                            <button class="btn btn-danger btn-sm" data-confirm="Rejeter ce membre ?">❌ Rejeter</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- ── Grille principale ── -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:24px">

    <!-- Derniers membres -->
    <div class="card">
        <div class="card-head">
            <h3>👥 Dernières adhésions</h3>
            <a href="<?= SITE_URL ?>/admin/membres.php" class="btn btn-ghost btn-sm">Voir tout →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Membre</th><th>Région</th><th>Statut</th></tr></thead>
                <tbody>
                    <?php if (empty($derniersMembres)): ?>
                        <tr><td colspan="3" style="text-align:center;padding:24px;color:var(--gray-500)">Aucune adhésion</td></tr>
                    <?php else: ?>
                        <?php foreach ($derniersMembres as $m): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:8px">
                                    <?php if ($m['photo']): ?>
                                        <img src="<?= UPLOAD_URL . clean($m['photo']) ?>" class="member-photo" alt="">
                                    <?php else: ?>
                                        <div class="member-photo-placeholder">👤</div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="cell-name"><?= clean($m['prenom'].' '.$m['nom']) ?></div>
                                        <div class="cell-mono"><?= clean($m['numero_membre'] ?? '') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= clean($m['region']) ?></td>
                            <td><span class="badge badge-<?= $m['statut'] ?>"><?= ucfirst(str_replace('_',' ',$m['statut'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stats régions -->
    <div class="card">
        <div class="card-head"><h3>🗺️ Membres par région</h3></div>
        <div style="padding:20px">
            <?php if (empty($statsRegions)): ?>
                <p style="color:var(--gray-500);text-align:center;padding:20px">Aucun membre actif</p>
            <?php else: ?>
                <?php
                $maxNb = $statsRegions[0]['nb'] ?? 1;
                foreach ($statsRegions as $r):
                    $pct = round(($r['nb'] / $maxNb) * 100);
                ?>
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:4px">
                        <span style="font-weight:600;color:var(--green-800)"><?= clean($r['region']) ?></span>
                        <span style="color:var(--gray-500)"><?= $r['nb'] ?> membre(s)</span>
                    </div>
                    <div style="background:var(--gray-100);border-radius:100px;height:8px;overflow:hidden">
                        <div style="width:<?= $pct ?>%;background:linear-gradient(90deg,var(--green-600),var(--gold-500));height:100%;border-radius:100px;transition:width 1s ease"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- ── Dons récents ── -->
<div class="card">
    <div class="card-head">
        <h3>💚 Dons récents</h3>
        <a href="<?= SITE_URL ?>/admin/dons.php" class="btn btn-ghost btn-sm">Voir tout →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Référence</th><th>Nom</th><th>Montant</th><th>Mode</th><th>Statut</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php if (empty($derniersDons)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:24px;color:var(--gray-500)">Aucun don</td></tr>
                <?php else: ?>
                    <?php foreach ($derniersDons as $d): ?>
                    <tr>
                        <td class="cell-mono"><?= clean($d['reference']) ?></td>
                        <td><?= $d['nom'] ? clean($d['nom']) : '<em style="color:var(--gray-500)">Anonyme</em>' ?></td>
                        <td><strong style="color:var(--green-800)"><?= number_format($d['montant'],0,',',' ') ?> F</strong></td>
                        <td><?= ucfirst(str_replace('_',' ',$d['mode_paiement'])) ?></td>
                        <td><span class="badge badge-<?= $d['statut'] ?>"><?= ucfirst($d['statut']) ?></span></td>
                        <td><?= date('d/m/Y', strtotime($d['date_don'])) ?></td>
                        <td>
                            <?php if ($d['statut'] === 'en_attente'): ?>
                            <form method="POST" action="<?= SITE_URL ?>/admin/dons.php" style="display:inline">
                                <input type="hidden" name="id" value="<?= $d['id'] ?>">
                                <input type="hidden" name="action" value="confirmer">
                                <button class="btn btn-primary btn-sm">✅ Confirmer</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Derniers messages non-lus ── -->
<?php if ($unreadContacts > 0): ?>
<div class="card" style="margin-bottom:24px">
    <div class="card-head">
        <h3>✉️ Messages non-lus <span class="badge" style="background:#dc2626;color:white"><?= $unreadContacts ?></span></h3>
        <a href="<?= SITE_URL ?>/admin/contacts.php?lu=0" class="btn btn-ghost btn-sm">Voir tous →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>De</th><th>Email</th><th>Sujet</th><th>Préview</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php if (empty($dernierMessagesNonLus)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--gray-500)">Aucun message non-lu</td></tr>
                <?php else: ?>
                    <?php foreach ($dernierMessagesNonLus as $msg): ?>
                    <tr style="background:var(--gold-100);font-weight:500">
                        <td class="cell-name"><?= clean($msg['nom']) ?></td>
                        <td>
                            <a href="mailto:<?= clean($msg['email']) ?>" style="color:var(--green-700)">
                                <?= clean($msg['email']) ?>
                            </a>
                        </td>
                        <td><?= $msg['sujet'] ? clean($msg['sujet']) : '—' ?></td>
                        <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="<?= clean($msg['message']) ?>">
                            <?= clean(substr($msg['message'], 0, 80)) ?>...
                        </td>
                        <td style="font-size:0.9rem;white-space:nowrap"><?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?></td>
                        <td>
                            <a href="<?= SITE_URL ?>/admin/contacts.php#msg-<?= $msg['id'] ?>" class="btn btn-primary btn-sm">📖 Lire</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- ── Accès rapides ── -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:24px">
    <a href="<?= SITE_URL ?>/admin/membres.php" class="stat-card" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon green">👥</div>
        <div><div style="font-weight:600;color:var(--green-800)">Membres</div><div class="stat-label">Gérer les militants</div></div>
    </a>
    <a href="<?= SITE_URL ?>/admin/dons.php" class="stat-card" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon gold">💚</div>
        <div><div style="font-weight:600;color:var(--green-800)">Dons</div><div class="stat-label">Gérer les dons</div></div>
    </a>
    <a href="<?= SITE_URL ?>/admin/contacts.php" class="stat-card" style="text-decoration:none;cursor:pointer<?= $unreadContacts > 0 ? ';border:2px solid #dc2626' : '' ?>">
        <div class="stat-icon" style="<?= $unreadContacts > 0 ? 'background:var(--red-100);color:var(--red-600)' : 'background:var(--blue-100);color:var(--blue-600)' ?>">✉️</div>
        <div><div style="font-weight:600;color:var(--green-800)">Messages</div><div class="stat-label"><?= $unreadContacts > 0 ? $unreadContacts . ' à lire' : 'Tous les messages' ?></div></div>
    </a>
    <a href="<?= SITE_URL ?>/admin/admins.php" class="stat-card" style="text-decoration:none;cursor:pointer">
        <div class="stat-icon red">🔐</div>
        <div><div style="font-weight:600;color:var(--green-800)">Admins</div><div class="stat-label"><?= $totalAdmins ?> administrateur(s)</div></div>
    </a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
