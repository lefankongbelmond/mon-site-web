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
    $statuses = ['new', 'reviewed', 'accepted', 'rejected'];
    $status = in_array($_POST['status'], $statuses, true) ? $_POST['status'] : 'new';
    $pdo->prepare('UPDATE applications SET status = :status WHERE id = :id')->execute(['status' => $status, 'id' => (int) $_POST['id']]);
    set_flash('success', 'Statut mis à jour.');
    redirect('applications.php' . (get('job_id') ? '?job_id=' . (int) get('job_id') : ''));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    $pdo->prepare('DELETE FROM applications WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Candidature supprimée.');
    redirect('applications.php');
}

$jobId = (int) get('job_id');
if ($jobId) {
    $stmt = $pdo->prepare("SELECT a.*, j.title AS job_title FROM applications a LEFT JOIN jobs j ON j.id = a.job_id WHERE a.job_id = :job_id ORDER BY a.created_at DESC");
    $stmt->execute(['job_id' => $jobId]);
} else {
    $stmt = $pdo->query("SELECT a.*, j.title AS job_title FROM applications a LEFT JOIN jobs j ON j.id = a.job_id ORDER BY a.created_at DESC");
}
$applications = $stmt->fetchAll();

$adminPageTitle = 'Candidatures';
$activeAdminMenu = 'applications';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($applications) ?> candidature(s)<?= $jobId ? ' pour cette offre' : '' ?></h2>
        <?php if ($jobId): ?><a href="applications.php" class="btn btn-outline-dark btn-sm">Voir toutes les candidatures</a><?php endif; ?>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>Candidat</th><th>Offre</th><th>Contact</th><th>Fichiers</th><th>Date</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        <?php if ($applications): foreach ($applications as $a): ?>
        <tr>
            <td><strong><?= e($a['first_name'] . ' ' . $a['last_name']) ?></strong></td>
            <td><?= e($a['job_title'] ?? '—') ?></td>
            <td><?= e($a['email']) ?><?php if ($a['phone']): ?><br><span class="form-note"><?= e($a['phone']) ?></span><?php endif; ?></td>
            <td>
                <?php if ($a['cv_path']): ?><a href="/uploads/cv/<?= e($a['cv_path']) ?>" target="_blank">CV</a><?php endif; ?>
                <?php if ($a['cover_letter_path']): ?> · <a href="/uploads/cv/<?= e($a['cover_letter_path']) ?>" target="_blank">Lettre</a><?php endif; ?>
            </td>
            <td><?= e(format_date_fr($a['created_at'])) ?></td>
            <td>
                <form method="POST" style="display:flex;gap:6px;align-items:center">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                    <input type="hidden" name="update_status" value="1">
                    <select name="status" class="form-control" style="padding:6px 10px;font-size:.82rem" onchange="this.form.submit()">
                        <option value="new" <?= $a['status'] === 'new' ? 'selected' : '' ?>>Nouvelle</option>
                        <option value="reviewed" <?= $a['status'] === 'reviewed' ? 'selected' : '' ?>>Examinée</option>
                        <option value="accepted" <?= $a['status'] === 'accepted' ? 'selected' : '' ?>>Acceptée</option>
                        <option value="rejected" <?= $a['status'] === 'rejected' ? 'selected' : '' ?>>Refusée</option>
                    </select>
                </form>
            </td>
            <td class="table-actions">
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $a['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer cette candidature ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="7" style="text-align:center;color:var(--gray-400)">Aucune candidature.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
