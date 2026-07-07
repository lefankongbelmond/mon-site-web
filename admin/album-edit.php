<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();
$id = (int) get('id');
$album = ['id' => 0, 'title' => '', 'slug' => '', 'cover_image' => ''];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM albums WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ($found = $stmt->fetch()) $album = $found;
}

$errors = [];

// Enregistrement des informations de l'album
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_album'])) {
    csrf_require();
    $title = post('title');
    if ($title === '') $errors[] = "Le titre de l'album est obligatoire.";

    $coverImage = $album['cover_image'];
    if (!empty($_FILES['cover_image']['name'])) {
        $uploaded = handle_upload($_FILES['cover_image'], UPLOAD_PHOTOS_PATH, ['jpg', 'jpeg', 'png', 'webp'], 5);
        if ($uploaded !== false) $coverImage = $uploaded;
    }

    if (!$errors) {
        $slug = slugify($title);
        if ($id) {
            $stmt = $pdo->prepare('UPDATE albums SET title=:title, slug=:slug, cover_image=:cover WHERE id=:id');
            $stmt->execute(['title' => $title, 'slug' => $slug, 'cover' => $coverImage, 'id' => $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO albums (title, slug, cover_image) VALUES (:title, :slug, :cover)');
            $stmt->execute(['title' => $title, 'slug' => $slug, 'cover' => $coverImage]);
            $id = (int) $pdo->lastInsertId();
        }
        set_flash('success', 'Album enregistré avec succès.');
        redirect('album-edit.php?id=' . $id);
    }
}

// Ajout d'une photo à l'album
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_photo']) && $id) {
    csrf_require();
    if (!empty($_FILES['photo']['name'])) {
        $uploaded = handle_upload($_FILES['photo'], UPLOAD_PHOTOS_PATH, ['jpg', 'jpeg', 'png', 'webp'], 5);
        if ($uploaded !== false) {
            $isCarousel = isset($_POST['is_carousel']) ? 1 : 0;
            $stmt = $pdo->prepare('INSERT INTO photos (album_id, image_path, caption, is_carousel) VALUES (:album_id, :image_path, :caption, :is_carousel)');
            $stmt->execute(['album_id' => $id, 'image_path' => $uploaded, 'caption' => post('caption'), 'is_carousel' => $isCarousel]);
            set_flash('success', 'Photo ajoutée avec succès.');
        } else {
            set_flash('error', "Format d'image invalide (JPG, PNG, WEBP — 5 Mo max).");
        }
    }
    redirect('album-edit.php?id=' . $id);
}

// Suppression d'une photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_photo_id'])) {
    csrf_require();
    $stmt = $pdo->prepare('SELECT image_path FROM photos WHERE id = :id');
    $stmt->execute(['id' => (int) $_POST['delete_photo_id']]);
    if ($photo = $stmt->fetch()) {
        $file = UPLOAD_PHOTOS_PATH . basename($photo['image_path']);
        if (is_file($file)) unlink($file);
    }
    $pdo->prepare('DELETE FROM photos WHERE id = :id')->execute(['id' => (int) $_POST['delete_photo_id']]);
    redirect('album-edit.php?id=' . $id);
}

$photos = [];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM photos WHERE album_id = :id ORDER BY sort_order ASC, created_at DESC');
    $stmt->execute(['id' => $id]);
    $photos = $stmt->fetchAll();
}

$adminPageTitle = $id ? 'Modifier un album' : 'Nouvel album';
$activeAdminMenu = 'gallery';
require __DIR__ . '/includes/admin-header.php';
?>
<?php if ($errors): ?>
<div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="admin-panel" style="max-width:720px">
    <h2 style="font-size:1.05rem;margin-bottom:16px">Informations de l'album</h2>
    <form method="POST" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="save_album" value="1">
        <div class="form-group"><label for="title">Titre de l'album *</label><input class="form-control" type="text" id="title" name="title" required value="<?= e($album['title']) ?>"></div>
        <div class="form-group">
            <label for="cover_image">Image de couverture (utilisée sur l'accueil)</label>
            <?php if ($album['cover_image']): ?><img src="/uploads/photos/<?= e($album['cover_image']) ?>" class="thumb" style="width:100%;height:140px;margin-bottom:10px"><?php endif; ?>
            <div class="form-file"><input type="file" id="cover_image" name="cover_image" accept="image/*"><p class="file-name form-note">Aucun fichier sélectionné</p></div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer l'album</button>
        <a href="gallery.php" class="btn btn-outline-dark">Retour</a>
    </form>
</div>

<?php if ($id): ?>
<div class="admin-panel" style="max-width:720px">
    <h2 style="font-size:1.05rem;margin-bottom:16px">Ajouter une photo</h2>
    <form method="POST" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="add_photo" value="1">
        <div class="form-group"><label for="photo">Photo *</label><div class="form-file"><input type="file" id="photo" name="photo" accept="image/*" required><p class="file-name form-note">Aucun fichier sélectionné</p></div></div>
        <div class="form-group"><label for="caption">Légende</label><input class="form-control" type="text" id="caption" name="caption"></div>
        <div class="form-group"><label><input type="checkbox" name="is_carousel" value="1"> Afficher dans le carrousel de l'accueil</label></div>
        <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-plus"></i> Ajouter la photo</button>
    </form>
</div>

<div class="admin-panel">
    <h2 style="font-size:1.05rem;margin-bottom:16px"><?= count($photos) ?> photo(s) dans cet album</h2>
    <div class="grid grid-4">
        <?php foreach ($photos as $photo): ?>
        <div class="card" style="padding:12px">
            <img src="/uploads/photos/<?= e($photo['image_path']) ?>" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin-bottom:10px">
            <?php if ($photo['is_carousel']): ?><span class="badge badge-green" style="margin-bottom:8px;display:inline-block">Carrousel</span><?php endif; ?>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="delete_photo_id" value="<?= (int) $photo['id'] ?>">
                <button type="submit" class="btn btn-outline-dark btn-sm btn-block" data-confirm="Supprimer cette photo ?"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
