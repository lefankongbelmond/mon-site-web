<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();

$pdo = getDB();
$counts = [];
foreach (['articles', 'documents', 'photos', 'volunteers', 'contacts', 'newsletter', 'applications', 'jobs'] as $table) {
    try {
        $counts[$table] = (int) $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
    } catch (Throwable $e) {
        $counts[$table] = 0;
    }
}

$recentContacts = [];
$recentApplications = [];
try {
    $recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
    $recentApplications = $pdo->query("SELECT a.*, j.title AS job_title FROM applications a LEFT JOIN jobs j ON j.id = a.job_id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();
} catch (Throwable $e) {
}

$adminPageTitle = 'Tableau de bord';
$activeAdminMenu = 'dashboard';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="stat-grid">
    <div class="stat-card"><div class="icon-badge"><i class="fa-solid fa-newspaper"></i></div><div><strong><?= $counts['articles'] ?></strong><span>Articles</span></div></div>
    <div class="stat-card"><div class="icon-badge" style="background:var(--blue)"><i class="fa-solid fa-file-pdf"></i></div><div><strong><?= $counts['documents'] ?></strong><span>Documents</span></div></div>
    <div class="stat-card"><div class="icon-badge" style="background:#8b5cf6"><i class="fa-solid fa-images"></i></div><div><strong><?= $counts['photos'] ?></strong><span>Photos</span></div></div>
    <div class="stat-card"><div class="icon-badge" style="background:#f59e0b"><i class="fa-solid fa-hand-holding-heart"></i></div><div><strong><?= $counts['volunteers'] ?></strong><span>Volontaires</span></div></div>
    <div class="stat-card"><div class="icon-badge" style="background:#ef4444"><i class="fa-solid fa-envelope"></i></div><div><strong><?= $counts['contacts'] ?></strong><span>Messages</span></div></div>
</div>

<div class="grid grid-2" style="align-items:flex-start">
    <div class="admin-panel">
        <div class="admin-panel-header">
            <h2>Derniers messages de contact</h2>
            <a href="contacts.php" class="btn btn-outline-dark btn-sm">Voir tout</a>
        </div>
        <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Nom</th><th>Sujet</th><th>Date</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if ($recentContacts): foreach ($recentContacts as $c): ?>
                <tr>
                    <td><?= e($c['name']) ?></td>
                    <td><?= e(excerpt($c['subject'] ?: $c['message'], 30)) ?></td>
                    <td><?= e(format_date_fr($c['created_at'])) ?></td>
                    <td><span class="status-pill status-<?= e($c['status']) ?>"><?= e($c['status']) ?></span></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="4" style="text-align:center;color:var(--gray-400)">Aucun message</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-panel-header">
            <h2>Dernières candidatures</h2>
            <a href="applications.php" class="btn btn-outline-dark btn-sm">Voir tout</a>
        </div>
        <div class="table-responsive">
        <table class="admin-table">
            <thead><tr><th>Candidat</th><th>Offre</th><th>Date</th><th>Statut</th></tr></thead>
            <tbody>
            <?php if ($recentApplications): foreach ($recentApplications as $a): ?>
                <tr>
                    <td><?= e($a['first_name'] . ' ' . $a['last_name']) ?></td>
                    <td><?= e($a['job_title'] ?? '—') ?></td>
                    <td><?= e(format_date_fr($a['created_at'])) ?></td>
                    <td><span class="status-pill status-<?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="4" style="text-align:center;color:var(--gray-400)">Aucune candidature</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
