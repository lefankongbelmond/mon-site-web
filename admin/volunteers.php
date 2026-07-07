<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    csrf_require();
    $status = in_array($_POST['status'], ['pending', 'approved', 'rejected'], true) ? $_POST['status'] : 'pending';
    $pdo->prepare('UPDATE volunteers SET status = :status WHERE id = :id')->execute(['status' => $status, 'id' => (int) $_POST['id']]);
    set_flash('success', 'Statut mis à jour.');
    redirect('volunteers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    $pdo->prepare('DELETE FROM volunteers WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Volontaire supprimé.');
    redirect('volunteers.php');
}

$search = get('q');
$statusFilter = get('status');
$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(first_name LIKE :s OR last_name LIKE :s OR email LIKE :s)';
    $params['s'] = '%' . $search . '%';
}
if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
    $where[] = 'status = :status';
    $params['status'] = $statusFilter;
}
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$stmt = $pdo->prepare("SELECT * FROM volunteers $whereSql ORDER BY created_at DESC");
$stmt->execute($params);
$volunteers = $stmt->fetchAll();

$adminPageTitle = 'Volontaires';
$activeAdminMenu = 'volunteers';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($volunteers) ?> volontaire(s)</h2>
        <a href="export-volunteers.php?q=<?= urlencode($search) ?>&status=<?= urlencode($statusFilter) ?>" class="btn btn-outline-dark btn-sm"><i class="fa-solid fa-file-excel"></i> Exporter Excel</a>
    </div>
    <form method="GET" class="filters-bar">
        <input type="search" name="q" class="form-control" placeholder="Rechercher..." value="<?= e($search) ?>" style="max-width:260px">
        <select name="status" class="form-control" style="max-width:200px" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>En attente</option>
            <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approuvé</option>
            <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Refusé</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    </form>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>Nom</th><th>Contact</th><th>Domaine</th><th>CV</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php if ($volunteers): foreach ($volunteers as $v): ?>
        <tr>
            <td><strong><?= e($v['first_name'] . ' ' . $v['last_name']) ?></strong></td>
            <td><?= e($v['email']) ?><?php if ($v['phone']): ?><br><span class="form-note"><?= e($v['phone']) ?></span><?php endif; ?></td>
            <td><?= e($v['domain_interest'] ?: '—') ?></td>
            <td><?php if ($v['cv_path']): ?><a href="/uploads/cv/<?= e($v['cv_path']) ?>" target="_blank">Télécharger</a><?php else: ?>—<?php endif; ?></td>
            <td><?= e(format_date_fr($v['created_at'])) ?></td>
            <td>
                <form method="POST" style="display:flex;gap:6px">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                    <input type="hidden" name="update_status" value="1">
                    <select name="status" class="form-control" style="padding:6px 10px;font-size:.82rem" onchange="this.form.submit()">
                        <option value="pending" <?= $v['status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                        <option value="approved" <?= $v['status'] === 'approved' ? 'selected' : '' ?>>Approuvé</option>
                        <option value="rejected" <?= $v['status'] === 'rejected' ? 'selected' : '' ?>>Refusé</option>
                    </select>
                </form>
            </td>
            <td class="table-actions">
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $v['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer ce volontaire ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" style="text-align:center;color:var(--gray-400)">Aucun volontaire.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
