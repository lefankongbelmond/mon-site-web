<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();
$id = (int) get('id');
$article = ['id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'image' => '', 'video_youtube' => '', 'category_id' => '', 'status' => 'draft'];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $found = $stmt->fetch();
    if ($found) {
        $article = $found;
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $title = post('title');
    $content = $_POST['content'] ?? '';
    $excerpt = post('excerpt');
    $categoryId = post('category_id') ?: null;
    $videoYoutube = post('video_youtube');
    $status = in_array(post('status'), ['published', 'draft'], true) ? post('status') : 'draft';
    $slug = post('slug') !== '' ? slugify(post('slug')) : slugify($title);

    if ($title === '') $errors[] = "Le titre est obligatoire.";
    if (strip_tags($content) === '') $errors[] = "Le contenu de l'article ne peut pas être vide.";

    $imageName = $article['image'];
    if (!empty($_FILES['image']['name'])) {
        $uploaded = handle_upload($_FILES['image'], UPLOAD_PHOTOS_PATH, ['jpg', 'jpeg', 'png', 'webp'], 5);
        if ($uploaded === false) {
            $errors[] = "L'image doit être au format JPG, PNG ou WEBP (5 Mo max).";
        } else {
            $imageName = $uploaded;
        }
    }

    if (!$errors) {
        // Garantir l'unicité du slug
        $baseSlug = $slug;
        $i = 1;
        while (true) {
            $check = $pdo->prepare('SELECT id FROM articles WHERE slug = :slug AND id != :id');
            $check->execute(['slug' => $slug, 'id' => $id]);
            if (!$check->fetch()) break;
            $slug = $baseSlug . '-' . (++$i);
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE articles SET title=:title, slug=:slug, excerpt=:excerpt, content=:content, image=:image,
                                    video_youtube=:video, category_id=:category_id, status=:status,
                                    published_at = CASE WHEN status != 'published' AND :status2 = 'published' THEN NOW() ELSE published_at END
                                    WHERE id=:id");
            $stmt->execute([
                'title' => $title, 'slug' => $slug, 'excerpt' => $excerpt, 'content' => $content, 'image' => $imageName,
                'video' => $videoYoutube, 'category_id' => $categoryId, 'status' => $status, 'status2' => $status, 'id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO articles (title, slug, excerpt, content, image, video_youtube, category_id, author_id, status, published_at)
                                    VALUES (:title, :slug, :excerpt, :content, :image, :video, :category_id, :author_id, :status, :published_at)");
            $stmt->execute([
                'title' => $title, 'slug' => $slug, 'excerpt' => $excerpt, 'content' => $content, 'image' => $imageName,
                'video' => $videoYoutube, 'category_id' => $categoryId, 'author_id' => $_SESSION['admin_id'],
                'status' => $status, 'published_at' => $status === 'published' ? date('Y-m-d H:i:s') : null,
            ]);
        }

        set_flash('success', 'Article enregistré avec succès.');
        redirect('articles.php');
    }
}

$categories = $pdo->query("SELECT * FROM categories WHERE type = 'article' ORDER BY name ASC")->fetchAll();

$adminPageTitle = $id ? 'Modifier un article' : 'Nouvel article';
$activeAdminMenu = 'articles';
require __DIR__ . '/includes/admin-header.php';
?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">

<?php if ($errors): ?>
<div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" id="articleForm" data-validate>
    <?= csrf_field() ?>
    <div class="grid" style="grid-template-columns:2fr 1fr;gap:24px;align-items:flex-start">
        <div class="admin-panel">
            <div class="form-group">
                <label for="title">Titre *</label>
                <input class="form-control" type="text" id="title" name="title" required value="<?= e($article['title']) ?>">
            </div>
            <div class="form-group">
                <label for="slug">Slug (URL)</label>
                <input class="form-control" type="text" id="slug" name="slug" placeholder="généré automatiquement si vide" value="<?= e($article['slug']) ?>">
            </div>
            <div class="form-group">
                <label for="excerpt">Résumé court</label>
                <textarea class="form-control" id="excerpt" name="excerpt" style="min-height:80px"><?= e($article['excerpt']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="editor">Contenu de l'article *</label>
                <div id="toolbar-container">
                    <span class="ql-formats">
                        <select class="ql-header"><option value="2"></option><option value="3"></option><option selected></option></select>
                    </span>
                    <span class="ql-formats">
                        <button class="ql-bold"></button><button class="ql-italic"></button><button class="ql-underline"></button>
                    </span>
                    <span class="ql-formats">
                        <button class="ql-list" value="ordered"></button><button class="ql-list" value="bullet"></button>
                    </span>
                    <span class="ql-formats">
                        <button class="ql-link"></button><button class="ql-image"></button><button class="ql-clean"></button>
                    </span>
                </div>
                <div id="editor-container"><?= $article['content'] ?></div>
                <input type="hidden" name="content" id="content-input">
            </div>
        </div>

        <div>
            <div class="admin-panel">
                <div class="form-group">
                    <label for="status">Statut</label>
                    <select class="form-control" id="status" name="status">
                        <option value="draft" <?= $article['status'] === 'draft' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="published" <?= $article['status'] === 'published' ? 'selected' : '' ?>>Publié</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="category_id">Catégorie</label>
                    <select class="form-control" id="category_id" name="category_id">
                        <option value="">— Aucune —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $article['category_id'] === (string) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
                <a href="articles.php" class="btn btn-outline-dark btn-block" style="margin-top:10px">Annuler</a>
            </div>

            <div class="admin-panel">
                <div class="form-group">
                    <label for="image">Image de couverture</label>
                    <?php if ($article['image']): ?><img src="/uploads/photos/<?= e($article['image']) ?>" class="thumb" style="width:100%;height:140px;margin-bottom:10px"><?php endif; ?>
                    <div class="form-file"><input type="file" id="image" name="image" accept="image/*"><p class="file-name form-note">Aucun fichier sélectionné</p></div>
                </div>
                <div class="form-group">
                    <label for="video_youtube">ID vidéo YouTube (optionnel)</label>
                    <input class="form-control" type="text" id="video_youtube" name="video_youtube" placeholder="ex : dQw4w9WgXcQ" value="<?= e($article['video_youtube']) ?>">
                </div>
            </div>
        </div>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: { toolbar: '#toolbar-container' }
    });
    document.getElementById('articleForm').addEventListener('submit', function () {
        document.getElementById('content-input').value = quill.root.innerHTML;
    });
</script>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
