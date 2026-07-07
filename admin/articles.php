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
    $stmt = $pdo->prepare('DELETE FROM articles WHERE id = :id');
    $stmt->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Article supprimé avec succès.');
    redirect('articles.php');
}

$articles = $pdo->query("SELECT a.*, c.name AS category_name, u.name AS author_name
                          FROM articles a
                          LEFT JOIN categories c ON c.id = a.category_id
                          LEFT JOIN users u ON u.id = a.author_id
                          ORDER BY a.created_at DESC")->fetchAll();

$adminPageTitle = 'Articles / Actualités';
$activeAdminMenu = 'articles';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($articles) ?> article(s)</h2>
        <a href="article-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nouvel article</a>
    </div>
    <div class="table-responsive">
    <table class="admin-table">
        <thead><tr><th></th><th>Titre</th><th>Catégorie</th><th>Auteur</th><th>Statut</th><th>Vues</th><th>Date</th><th></th></tr></thead>
        <tbody>
        <?php if ($articles): foreach ($articles as $a): ?>
        <tr>
            <td><img class="thumb" src="<?= $a['image'] ? '/uploads/photos/' . e($a['image']) : '/assets/images/news-hero.jpg' ?>" alt=""></td>
            <td><strong><?= e(excerpt($a['title'], 45)) ?></strong></td>
            <td><?= e($a['category_name'] ?? '—') ?></td>
            <td><?= e($a['author_name'] ?? '—') ?></td>
            <td><span class="status-pill status-<?= e($a['status']) ?>"><?= $a['status'] === 'published' ? 'Publié' : 'Brouillon' ?></span></td>
            <td><?= (int) $a['views'] ?></td>
            <td><?= e(format_date_fr($a['created_at'])) ?></td>
            <td class="table-actions">
                <a href="article-edit.php?id=<?= (int) $a['id'] ?>" title="Modifier"><i class="fa-solid fa-pen"></i></a>
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $a['id'] ?>">
                    <button type="submit" class="danger" data-confirm="Supprimer cet article définitivement ?" title="Supprimer"><i class="fa-solid fa-trash"></i></button>
                </form>
            </td>
        </tr>
        <?php endforeach; else: ?>
        <tr><td colspan="8" style="text-align:center;color:var(--gray-400)">Aucun article pour le moment.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
