<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
auth_require();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = getDB();
$id = (int) get('id');
$job = ['id' => 0, 'title' => '', 'type' => 'emploi', 'description' => '', 'requirements' => '', 'location' => '', 'deadline' => '', 'status' => 'open'];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = :id');
    $stmt->execute(['id' => $id]);
    if ($found = $stmt->fetch()) $job = $found;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $title = post('title');
    $type = in_array(post('type'), ['emploi', 'stage', 'volontariat'], true) ? post('type') : 'emploi';
    $description = post('description');
    $requirements = post('requirements');
    $location = post('location');
    $deadline = post('deadline') ?: null;
    $status = post('status') === 'closed' ? 'closed' : 'open';

    if ($title === '') $errors[] = "Le titre est obligatoire.";
    if ($description === '') $errors[] = "La description est obligatoire.";

    if (!$errors) {
        $slug = slugify($title);
        if ($id) {
            $stmt = $pdo->prepare("UPDATE jobs SET title=:title, slug=:slug, type=:type, description=:description, requirements=:requirements, location=:location, deadline=:deadline, status=:status WHERE id=:id");
            $stmt->execute(compact('title', 'slug', 'type', 'description', 'requirements', 'location', 'deadline', 'status', 'id'));
        } else {
            $stmt = $pdo->prepare("INSERT INTO jobs (title, slug, type, description, requirements, location, deadline, status) VALUES (:title, :slug, :type, :description, :requirements, :location, :deadline, :status)");
            $stmt->execute(compact('title', 'slug', 'type', 'description', 'requirements', 'location', 'deadline', 'status'));
        }
        set_flash('success', 'Offre enregistrée avec succès.');
        redirect('jobs.php');
    }
}

$adminPageTitle = $id ? "Modifier l'offre" : 'Nouvelle offre';
$activeAdminMenu = 'jobs';
require __DIR__ . '/includes/admin-header.php';
?>
<?php if ($errors): ?>
<div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="admin-panel" style="max-width:760px">
    <form method="POST" data-validate>
        <?= csrf_field() ?>
        <div class="form-group"><label for="title">Titre de l'offre *</label><input class="form-control" type="text" id="title" name="title" required value="<?= e($job['title']) ?>"></div>
        <div class="form-row">
            <div class="form-group">
                <label for="type">Type</label>
                <select class="form-control" id="type" name="type">
                    <option value="emploi" <?= $job['type'] === 'emploi' ? 'selected' : '' ?>>Emploi</option>
                    <option value="stage" <?= $job['type'] === 'stage' ? 'selected' : '' ?>>Stage</option>
                    <option value="volontariat" <?= $job['type'] === 'volontariat' ? 'selected' : '' ?>>Volontariat</option>
                </select>
            </div>
            <div class="form-group">
                <label for="status">Statut</label>
                <select class="form-control" id="status" name="status">
                    <option value="open" <?= $job['status'] === 'open' ? 'selected' : '' ?>>Ouverte</option>
                    <option value="closed" <?= $job['status'] === 'closed' ? 'selected' : '' ?>>Fermée</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group"><label for="location">Lieu</label><input class="form-control" type="text" id="location" name="location" value="<?= e($job['location']) ?>"></div>
            <div class="form-group"><label for="deadline">Date limite</label><input class="form-control" type="date" id="deadline" name="deadline" value="<?= e($job['deadline']) ?>"></div>
        </div>
        <div class="form-group"><label for="description">Description *</label><textarea class="form-control" id="description" name="description" required style="min-height:160px"><?= e($job['description']) ?></textarea></div>
        <div class="form-group"><label for="requirements">Profil recherché</label><textarea class="form-control" id="requirements" name="requirements"><?= e($job['requirements']) ?></textarea></div>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
        <a href="jobs.php" class="btn btn-outline-dark">Annuler</a>
    </form>
</div>
<?php require __DIR__ . '/includes/admin-footer.php'; ?>
