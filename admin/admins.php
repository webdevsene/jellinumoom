<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/includes/auth.php';
$adminTitle = 'Administrateurs';

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        $pdo = getPDO();

        if ($action === 'ajouter') {
            $nom   = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $mdp   = trim($_POST['mot_de_passe'] ?? '');
            if (!$nom || !$email || !$mdp) { $error = 'Tous les champs sont obligatoires.'; }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = 'Email invalide.'; }
            elseif (strlen($mdp) < 6) { $error = 'Mot de passe trop court (min 6 caractères).'; }
            else {
                $hash = password_hash($mdp, PASSWORD_DEFAULT);
                $pdo->prepare("INSERT INTO admins (nom, email, mot_de_passe) VALUES (?,?,?)")->execute([$nom, $email, $hash]);
                $success = "Administrateur <strong>$nom</strong> ajouté avec succès.";
            }
        }

        elseif ($action === 'supprimer') {
            $id = (int)$_POST['id'];
            if ($id === (int)$_SESSION['admin_id']) { $error = 'Vous ne pouvez pas supprimer votre propre compte.'; }
            else {
                $pdo->prepare("DELETE FROM admins WHERE id=?")->execute([$id]);
                $success = 'Administrateur supprimé.';
            }
        }

        elseif ($action === 'changer_mdp') {
            $id    = (int)$_POST['id'];
            $mdp   = trim($_POST['nouveau_mdp'] ?? '');
            if (strlen($mdp) < 6) { $error = 'Mot de passe trop court (min 6 caractères).'; }
            else {
                $hash = password_hash($mdp, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE admins SET mot_de_passe=? WHERE id=?")->execute([$hash, $id]);
                $success = 'Mot de passe modifié avec succès.';
            }
        }

    } catch(Exception $e) {
        $error = 'Erreur : ' . $e->getMessage();
    }
}

try {
    $pdo    = getPDO();
    $admins = $pdo->query("SELECT * FROM admins ORDER BY date_creation ASC")->fetchAll();
} catch(Exception $e) { $admins = []; }

include __DIR__ . '/includes/header.php';
?>

<?php if ($success): ?><div class="alert alert-success">✅ <?= $success ?></div><?php endif; ?>
<?php if ($error):   ?><div class="alert alert-danger">❌ <?= $error ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;align-items:start">

    <!-- Liste admins -->
    <div class="card">
        <div class="card-head">
            <h3>🔐 Administrateurs du site</h3>
            <span style="font-size:.82rem;color:var(--gray-500)"><?= count($admins) ?> admin(s)</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nom</th><th>Email</th><th>Créé le</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $a): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div style="width:38px;height:38px;border-radius:50%;background:var(--green-50);border:2px solid var(--green-100);display:flex;align-items:center;justify-content:center;font-size:1rem">
                                    <?= $a['id'] === (int)$_SESSION['admin_id'] ? '👑' : '👤' ?>
                                </div>
                                <div>
                                    <div class="cell-name"><?= clean($a['nom']) ?></div>
                                    <?php if ($a['id'] === (int)$_SESSION['admin_id']): ?>
                                        <div style="font-size:.72rem;color:var(--green-600);font-weight:600">Vous</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><?= clean($a['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($a['date_creation'])) ?></td>
                        <td style="white-space:nowrap">
                            <!-- Changer mot de passe -->
                            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('mdp-modal-<?= $a['id'] ?>').classList.add('open')">
                                🔑 MDP
                            </button>
                            <!-- Supprimer -->
                            <?php if ($a['id'] !== (int)$_SESSION['admin_id']): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                <button class="btn btn-danger btn-sm" data-confirm="Supprimer l'admin <?= clean($a['nom']) ?> ?">🗑</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Modal changement MDP -->
                    <div class="modal-overlay" id="mdp-modal-<?= $a['id'] ?>">
                        <div class="modal">
                            <div class="modal-head">
                                <h3>🔑 Changer le MDP — <?= clean($a['nom']) ?></h3>
                                <button class="modal-close" onclick="document.getElementById('mdp-modal-<?= $a['id'] ?>').classList.remove('open')">✕</button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="changer_mdp">
                                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                    <div class="form-group">
                                        <label class="form-label">Nouveau mot de passe (min 6 caractères)</label>
                                        <input type="password" name="nouveau_mdp" class="form-control" required minlength="6" placeholder="Nouveau mot de passe">
                                    </div>
                                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">💾 Enregistrer</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Ajouter admin -->
    <div class="card" style="position:sticky;top:80px">
        <div class="card-head"><h3>➕ Ajouter un admin</h3></div>
        <form method="POST">
            <input type="hidden" name="action" value="ajouter">
            <div style="padding:20px">
                <div class="form-group">
                    <label class="form-label">Nom complet <span style="color:var(--gold-500)">*</span></label>
                    <input type="text" name="nom" class="form-control" required placeholder="Prénom Nom">
                </div>
                <div class="form-group">
                    <label class="form-label">Email <span style="color:var(--gold-500)">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="admin@jlm.sn">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe <span style="color:var(--gold-500)">*</span></label>
                    <input type="password" name="mot_de_passe" class="form-control" required minlength="6" placeholder="Min 6 caractères">
                </div>
                <div class="alert alert-info" style="font-size:.82rem">
                    💡 L'admin aura accès à tout le panneau d'administration.
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">➕ Créer l'admin</button>
            </div>
        </form>
    </div>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
