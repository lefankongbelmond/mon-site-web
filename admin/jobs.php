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
    $pdo->prepare('DELETE FROM jobs WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Offre supprimée avec succès.');
    redirect('jobs.php');
}

$jobs = $pdo->query("SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id = j.id) AS application_count
                      FROM jobs j ORDER BY j.created_at DESC")->fetchAll();
$typeLabels = ['emploi' => 'Emploi', 'stage' => 'Stage', 'volontariat' => 'Volontariat'];

$adminPageTitle = "Offres d'emploi";
$activeAdminMenu = 'jobs';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($jobs) ?> offre(s)</h2>
        <a href="job-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nouvelle offre</a>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Type</th><th>Statut</th><th>Candidatures</th><th>Date limite</th><th></th></tr></thead>
        <tbody>
        <?php if ($jobs): foreach ($jobs as $j): ?>
        <tr>
            <td><strong><?= e($j['title']) ?></strong></td>
            <td><?= e($typeLabels[$j['type']] ?? $j['type']) ?></td>
            <td><span class="status-pill status-<?= e($j['status']) ?>"><?= $j['status'] === 'open' ? 'Ouverte' : 'Fermée' ?></span></td>
            <td><a href="applications.php?job_id=<?= (int) $j['id'] ?>"><?= (int) $j['application_count'] ?></a></td>
            <td><?= $j['deadline'] ? e(format_date_fr($j['deadline'])) : '—' ?></td>
            <td class="table-actions">
                <a href="job-edit.php?id=<?= (int) $j['id'] ?>" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $j['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer cette offre définitivement ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="6" style="text-align:center;color:var(--gray-400)">Aucune offre pour le moment.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
