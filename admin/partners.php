<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_partner'])) {
    csrf_require();
    $name = post('name');
    $websiteUrl = post('website_url');
    $sortOrder = (int) post('sort_order', 0);
    $errors = [];

    if ($name === '') $errors[] = "Le nom du partenaire est obligatoire.";
    $logoPath = null;
    if (!empty($_FILES['logo']['name'])) {
        $logoPath = handle_upload($_FILES['logo'], UPLOAD_PHOTOS_PATH, ['jpg', 'jpeg', 'png', 'webp', 'svg'], 3);
        if ($logoPath === false) $errors[] = "Le logo doit être une image (JPG, PNG, WEBP, SVG — 3 Mo max).";
    } else {
        $errors[] = "Merci de sélectionner un logo.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO partners (name, logo_path, website_url, sort_order) VALUES (:name, :logo, :url, :sort)');
        $stmt->execute(['name' => $name, 'logo' => $logoPath, 'url' => $websiteUrl, 'sort' => $sortOrder]);
        set_flash('success', 'Partenaire ajouté avec succès.');
    } else {
        set_flash('error', implode(' ', $errors));
    }
    redirect('partners.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    csrf_require();
    $pdo->prepare('DELETE FROM partners WHERE id = :id')->execute(['id' => (int) $_POST['delete_id']]);
    set_flash('success', 'Partenaire supprimé.');
    redirect('partners.php');
}

$partners = $pdo->query("SELECT * FROM partners ORDER BY sort_order ASC")->fetchAll();

$adminPageTitle = 'Partenaires';
$activeAdminMenu = 'partners';
require __DIR__ . '/includes/admin-header.php';
?>
<div class="admin-panel" style="max-width:600px">
    <h2 style="font-size:1.05rem;margin-bottom:16px">Ajouter un partenaire</h2>
    <form method="POST" enctype="multipart/form-data" data-validate>
        <?= csrf_field() ?>
        <input type="hidden" name="add_partner" value="1">
        <div class="form-group"><label for="name">Nom *</label><input class="form-control" type="text" id="name" name="name" required></div>
        <div class="form-group"><label for="website_url">Site web</label><input class="form-control" type="url" id="website_url" name="website_url" placeholder="https://"></div>
        <div class="form-group"><label for="sort_order">Ordre d'affichage</label><input class="form-control" type="number" id="sort_order" name="sort_order" value="0"></div>
        <div class="form-group"><label for="logo">Logo *</label><div class="form-file"><input type="file" id="logo" name="logo" accept="image/*" required><p class="file-name form-note">Aucun fichier sélectionné</p></div></div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ajouter</button>
    </form>
</div>

<div class="admin-panel">
    <h2 style="font-size:1.05rem;margin-bottom:16px"><?= count($partners) ?> partenaire(s)</h2>
    <div class="grid grid-4">
        <?php foreach ($partners as $p): ?>
        <div class="card" style="padding:16px;text-align:center">
            <img src="/uploads/photos/<?= e($p['logo_path']) ?>" style="height:60px;margin:0 auto 12px;object-fit:contain">
            <p style="font-weight:600;font-size:.9rem;margin:0 0 10px"><?= e($p['name']) ?></p>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="delete_id" value="<?= (int) $p['id'] ?>">
                <button type="submit" class="btn btn-outline-dark btn-sm btn-block" data-confirm="Supprimer ce partenaire ?"><i class="fa-solid fa-trash"></i></button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
