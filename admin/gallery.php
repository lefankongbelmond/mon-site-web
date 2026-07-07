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
    $pdo->prepare('DELETE FROM albums WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Album supprimé avec succès.');
    redirect('gallery.php');
}

$albums = $pdo->query("SELECT al.*, COUNT(p.id) AS photo_count FROM albums al
                        LEFT JOIN photos p ON p.album_id = al.id
                        GROUP BY al.id ORDER BY al.created_at DESC")->fetchAll();

$adminPageTitle = 'Galerie photos';
$activeAdminMenu = 'gallery';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel">
    <div class="admin-panel-header">
        <h2><?= count($albums) ?> album(s)</h2>
        <a href="album-edit.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Nouvel album</a>
    </div>
    <div class="grid grid-4">
        <?php if ($albums): foreach ($albums as $album): ?>
        <div class="card">
            <img src="<?= $album['cover_image'] ? '/uploads/photos/' . e($album['cover_image']) : '/assets/images/news-hero.jpg' ?>" style="width:100%;height:140px;object-fit:cover;border-radius:var(--radius-sm);margin-bottom:14px">
            <h3 style="font-size:1rem"><?= e($album['title']) ?></h3>
            <p class="form-note"><?= (int) $album['photo_count'] ?> photo(s)</p>
            <div style="display:flex;gap:8px;margin-top:10px">
                <a href="album-edit.php?id=<?= (int) $album['id'] ?>" class="btn btn-outline-dark btn-sm">Gérer</a>
                <form method="POST" style="display:inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="delete_id" value="<?= (int) $album['id'] ?>">
                    <button type="submit" class="btn btn-outline-dark btn-sm" data-confirm="Supprimer cet album et toutes ses photos ?"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
        <?php endforeach; else: ?>
        <p style="color:var(--gray-400)">Aucun album pour le moment.</p>
        <?php endif; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
