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
    $stmt = $pdo->prepare('SELECT file_path FROM documents WHERE id = :id');
    $stmt->execute(['id' => (int) $_POST['delete_id']]);
    if ($doc = $stmt->fetch()) {
        $file = UPLOAD_PDF_PATH . basename($doc['file_path']);
        if (is_file($file)) unlink($file);
    }
    $pdo->prepare('DELETE FROM documents WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Document supprimé avec succès.');
    redirect('documents.php');
}

$documents = $pdo->query("SELECT * FROM documents ORDER BY created_at DESC")->fetchAll();
$categoryLabels = ['rapport' => 'Rapport annuel', 'etude' => 'Étude', 'guide' => 'Guide', 'communique' => 'Communiqué'];

$adminPageTitle = 'Documents / Publications';
$activeAdminMenu = 'documents';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($documents) ?> document(s)</h2>
        <a href="document-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nouveau document</a>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th>Titre</th><th>Catégorie</th><th>Téléchargements</th><th>Date</th><th></th></tr></thead>
        <tbody>
        <?php if ($documents): foreach ($documents as $d): ?>
        <tr>
            <td><i class="fa-solid fa-file-pdf" style="color:var(--blue);margin-right:8px"></i><strong><?= e($d['title']) ?></strong></td>
            <td><span class="badge badge-blue"><?= e($categoryLabels[$d['category']] ?? $d['category']) ?></span></td>
            <td><?= (int) $d['downloads'] ?></td>
            <td><?= e(format_date_fr($d['created_at'])) ?></td>
            <td class="table-actions">
                <a href="/uploads/pdf/<?= e($d['file_path']) ?>" target="_blank" title="Voir"><i class="fa-solid fa-eye"></i></a>
                <a href="document-edit.php?id=<?= (int) $d['id'] ?>" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $d['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer ce document définitivement ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="5" style="text-align:center;color:var(--gray-400)">Aucun document pour le moment.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
