<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    $pdo->prepare('DELETE FROM newsletter WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Abonné supprimé.');
    redirect('newsletter.php');
}

$subscribers = $pdo->query("SELECT * FROM newsletter ORDER BY subscribed_at DESC")->fetchAll();

$adminPageTitle = 'Newsletter';
$activeAdminMenu = 'newsletter';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($subscribers) ?> abonné(s)</h2>
        <a href="export-newsletter.php" class="btn btn-outline-dark btn-sm"><i class="fa-solid fa-file-csv"></i> Exporter CSV</a>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>E-mail</th><th>Statut</th><th>Date d'inscription</th><th></th></tr></thead>
        <tbody>
        <?php if ($subscribers): foreach ($subscribers as $s): ?>
        <tr>
            <td><?= e($s['email']) ?></td>
            <td><span class="status-pill status-<?= e($s['status']) ?>"><?= $s['status'] === 'active' ? 'Actif' : 'Désabonné' ?></span></td>
            <td><?= e(format_date_fr($s['subscribed_at'])) ?></td>
            <td class="table-actions">
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer cet abonné ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="4" style="text-align:center;color:var(--gray-400)">Aucun abonné.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
