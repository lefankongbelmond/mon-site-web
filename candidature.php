<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';

$jobId = (int) get('job');
$pdo = getDB();

$job = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = :id AND status = 'open' LIMIT 1");
    $stmt->execute(['id' => $jobId]);
    $job = $stmt->fetch();
} catch (Throwable $e) {
    $job = null;
}

if (!$job) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    $firstName = post('first_name');
    $lastName = post('last_name');
    $email = post('email');
    $phone = post('phone');
    $message = post('message');

    if ($firstName === '' || $lastName === '') $errors[] = "Le nom et le prénom sont obligatoires.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Adresse e-mail invalide.";

    $cvPath = null;
    $coverPath = null;

    if (!empty($_FILES['cv']['name'])) {
        $cvPath = handle_upload($_FILES['cv'], UPLOAD_CV_PATH, ['pdf', 'doc', 'docx'], 5);
        if ($cvPath === false) $errors[] = "Le CV doit être un fichier PDF, DOC ou DOCX de moins de 5 Mo.";
    } else {
        $errors[] = "Merci de joindre votre CV.";
    }

    if (!empty($_FILES['cover_letter']['name'])) {
        $coverPath = handle_upload($_FILES['cover_letter'], UPLOAD_CV_PATH, ['pdf', 'doc', 'docx'], 5);
        if ($coverPath === false) $errors[] = "La lettre de motivation doit être un fichier PDF, DOC ou DOCX de moins de 5 Mo.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO applications (job_id, first_name, last_name, email, phone, cv_path, cover_letter_path, message)
                                VALUES (:job_id, :first_name, :last_name, :email, :phone, :cv_path, :cover_letter_path, :message)");
        $stmt->execute([
            'job_id' => $job['id'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'cv_path' => $cvPath,
            'cover_letter_path' => $coverPath,
            'message' => $message,
        ]);
        $success = true;
    }
}

$pageTitle = "Postuler — " . $job['title'] . " — ARAILD";
$metaDescription = "Formulaire de candidature pour l'offre : " . $job['title'];
$activeMenu = 'carrieres';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('/assets/images/careers-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/carrieres.php">Carrières</a></li><li>Postuler</li></ul>
        <h1>Postuler à cette offre</h1>
    </div>
</section>

<section>
    <div class="container-narrow">
        <div class="card" style="margin-bottom:34px">
            <span class="badge badge-green"><?= e(ucfirst($job['type'])) ?></span>
            <h2 style="margin-top:12px"><?= e($job['title']) ?></h2>
            <p style="color:var(--gray-600)"><?= nl2br(e($job['description'])) ?></p>
            <?php if ($job['requirements']): ?>
            <p style="font-weight:600;margin-top:16px">Profil recherché</p>
            <p style="color:var(--gray-600)"><?= nl2br(e($job['requirements'])) ?></p>
            <?php endif; ?>
        </div>

        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Votre candidature a bien été envoyée. Notre équipe l'examinera dans les meilleurs délais. Merci pour votre intérêt envers ARAILD !</div>
        <?php else: ?>
        <?php if ($errors): ?>
        <div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" data-validate>
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group"><label for="first_name">Prénom *</label><input class="form-control" type="text" id="first_name" name="first_name" required value="<?= e(post('first_name')) ?>"></div>
                <div class="form-group"><label for="last_name">Nom *</label><input class="form-control" type="text" id="last_name" name="last_name" required value="<?= e(post('last_name')) ?>"></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label for="email">E-mail *</label><input class="form-control" type="email" id="email" name="email" required value="<?= e(post('email')) ?>"></div>
                <div class="form-group"><label for="phone">Téléphone</label><input class="form-control" type="tel" id="phone" name="phone" value="<?= e(post('phone')) ?>"></div>
            </div>
            <div class="form-group"><label for="message">Message (optionnel)</label><textarea class="form-control" id="message" name="message"><?= e(post('message')) ?></textarea></div>
            <div class="form-row">
                <div class="form-group">
                    <label for="cv">CV (PDF, DOC — 5 Mo max) *</label>
                    <div class="form-file"><input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required><p class="file-name form-note">Aucun fichier sélectionné</p></div>
                </div>
                <div class="form-group">
                    <label for="cover_letter">Lettre de motivation (PDF, DOC — 5 Mo max)</label>
                    <div class="form-file"><input type="file" id="cover_letter" name="cover_letter" accept=".pdf,.doc,.docx"><p class="file-name form-note">Aucun fichier sélectionné</p></div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-paper-plane"></i> Envoyer ma candidature</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
