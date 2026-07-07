<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();
$id = (int) get('id');
$document = ['id' => 0, 'title' => '', 'description' => '', 'category' => 'rapport', 'file_path' => '', 'published_at' => date('Y-m-d')];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM documents WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ($found = $stmt->fetch()) $document = $found;
}

$categoryLabels = ['rapport' => 'Rapport annuel', 'etude' => 'Étude', 'guide' => 'Guide', 'communique' => 'Communiqué'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $title = post('title');
    $description = post('description');
    $category = in_array(post('category'), array_keys($categoryLabels), true) ? post('category') : 'rapport';
    $publishedAt = post('published_at') ?: date('Y-m-d');
    $slug = slugify($title);

    if ($title === '') $errors[] = "Le titre est obligatoire.";

    $filePath = $document['file_path'];
    if (!empty($_FILES['file']['name'])) {
        $uploaded = handle_upload($_FILES['file'], UPLOAD_PDF_PATH, ['pdf'], 15);
        if ($uploaded === false) {
            $errors[] = "Le fichier doit être un PDF de moins de 15 Mo.";
        } else {
            $filePath = $uploaded;
        }
    } elseif (!$id) {
        $errors[] = "Merci de sélectionner un fichier PDF.";
    }

    if (!$errors) {
        $baseSlug = $slug; $i = 1;
        while (true) {
            $check = $pdo->prepare('SELECT id FROM documents WHERE slug = :slug AND id != :id');
            $check->execute(['slug' => $slug, 'id' => $id]);
            if (!$check->fetch()) break;
            $slug = $baseSlug . '-' . (++$i);
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE documents SET title=:title, slug=:slug, description=:description, category=:category, file_path=:file_path, published_at=:published_at WHERE id=:id");
            $stmt->execute(['title' => $title, 'slug' => $slug, 'description' => $description, 'category' => $category, 'file_path' => $filePath, 'published_at' => $publishedAt, 'id' => $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO documents (title, slug, description, category, file_path, published_at) VALUES (:title, :slug, :description, :category, :file_path, :published_at)");
            $stmt->execute(['title' => $title, 'slug' => $slug, 'description' => $description, 'category' => $category, 'file_path' => $filePath, 'published_at' => $publishedAt]);
        }

        set_flash('success', 'Document enregistré avec succès.');
        redirect('documents.php');
    }
}

$adminPageTitle = $id ? 'Modifier un document' : 'Nouveau document';
$activeAdminMenu = 'documents';
require __DIR__ . '/includes/admin-header.php';
?>
<?php if ($errors): ?>
<div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="admin-panel" style="max-width:720px">
    <form method="POST" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <div class="form-group"><label for="title">Titre *</label><input class="form-control" type="text" id="title" name="title" required value="<?= e($document['title']) ?>"></div>
        <div class="form-group"><label for="description">Description</label><textarea class="form-control" id="description" name="description"><?= e($document['description']) ?></textarea></div>
        <div class="form-row">
            <div class="form-group">
                <label for="category">Catégorie</label>
                <select class="form-control" id="category" name="category">
                    <?php foreach ($categoryLabels as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= $document['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label for="published_at">Date de publication</label><input class="form-control" type="date" id="published_at" name="published_at" value="<?= e($document['published_at']) ?>"></div>
        </div>
        <div class="form-group">
            <label for="file">Fichier PDF <?= $id ? '(laisser vide pour conserver le fichier actuel)' : '*' ?></label>
            <?php if ($document['file_path']): ?><p class="form-note"><i class="fa-solid fa-paperclip"></i> Fichier actuel : <?= e($document['file_path']) ?></p><?php endif; ?>
            <div class="form-file"><input type="file" id="file" name="file" accept="application/pdf"><p class="file-name form-note">Aucun fichier sélectionné</p></div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        <a href="documents.php" class="btn btn-outline-dark">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
