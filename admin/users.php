<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';

auth_require_role([ROLE_SUPER_ADMIN]);
$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    if ((int) $_POST['delete_id'] === (int) $_SESSION['admin_id']) {
        set_flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
    } else {
        $pdo->prepare('DELETE FROM users WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
        set_flash('success', 'Utilisateur supprimé.');
    }
    redirect('users.php');
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$roleLabels = ['super_admin' => 'Super Admin', 'editor' => 'Éditeur', 'moderator' => 'Modérateur'];

$adminPageTitle = 'Utilisateurs';
$activeAdminMenu = 'users';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($users) ?> utilisateur(s)</h2>
        <a href="user-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nouvel utilisateur</a>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Identifiant</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><strong><?= e($u['name']) ?></strong></td>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge badge-blue"><?= e($roleLabels[$u['role']] ?? $u['role']) ?></span></td>
            <td><span class="status-pill status-<?= e($u['status']) ?>"><?= $u['status'] === 'active' ? 'Actif' : 'Inactif' ?></span></td>
            <td><?= $u['last_login'] ? e(format_date_fr($u['last_login'])) : 'Jamais' ?></td>
            <td class="table-actions">
                <a href="user-edit.php?id=<?= (int) $u['id'] ?>" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <?php if ((int) $u['id'] !== (int) $_SESSION['admin_id']): ?>
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer cet utilisateur ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
