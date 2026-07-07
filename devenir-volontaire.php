<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/csrf.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();
    $pdo = getDB();

    $firstName = post('first_name');
    $lastName = post('last_name');
    $email = post('email');
    $phone = post('phone');
    $domain = post('domain_interest');
    $motivation = post('motivation');

    if ($firstName === '' || $lastName === '') $errors[] = "Le nom et le prénom sont obligatoires.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Adresse e-mail invalide.";

    $cvPath = null;
    if (!empty($_FILES['cv']['name'])) {
        $cvPath = handle_upload($_FILES['cv'], UPLOAD_CV_PATH, ['pdf', 'doc', 'docx'], 5);
        if ($cvPath === false) $errors[] = "Le CV doit être un fichier PDF, DOC ou DOCX de moins de 5 Mo.";
    }

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO volunteers (first_name, last_name, email, phone, domain_interest, motivation, cv_path)
                                VALUES (:first_name, :last_name, :email, :phone, :domain, :motivation, :cv_path)");
        $stmt->execute([
            'first_name' => $firstName, 'last_name' => $lastName, 'email' => $email,
            'phone' => $phone, 'domain' => $domain, 'motivation' => $motivation, 'cv_path' => $cvPath,
        ]);
        $success = true;
    }
}

$pageTitle = "Devenir volontaire — ARAILD";
$metaDescription = "Rejoignez le réseau de volontaires ARAILD et engagez-vous pour le développement local au Cameroun.";
$activeMenu = 'carrieres';
require __DIR__ . '/includes/header.php';

$axes = araild_content()['axes'];
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/careers-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/carrieres.php">Carrières</a></li><li>Devenir volontaire</li></ul>
        <h1>Devenir volontaire</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Mettez vos compétences et votre temps au service des communautés locales.</p>
    </div>
</section>

<section>
    <div class="container-narrow">
        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Merci pour votre engagement ! Votre inscription a été enregistrée, notre équipe vous contactera prochainement.</div>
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
            <div class="form-group">
                <label for="domain_interest">Domaine d'intérêt</label>
                <select class="form-control" id="domain_interest" name="domain_interest">
                    <?php foreach ($axes as $axe): ?>
                    <option value="<?= e($axe['titre_court']) ?>"><?= e($axe['titre_court']) ?></option>
                    <?php endforeach; ?>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            <div class="form-group"><label for="motivation">Votre motivation</label><textarea class="form-control" id="motivation" name="motivation"><?= e(post('motivation')) ?></textarea></div>
            <div class="form-group">
                <label for="cv">CV (facultatif — PDF, DOC, 5 Mo max)</label>
                <div class="form-file"><input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx"><p class="file-name form-note">Aucun fichier sélectionné</p></div>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-hand-holding-heart"></i> Envoyer mon inscription</button>
        </form>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
