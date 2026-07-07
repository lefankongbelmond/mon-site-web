<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Carrières — ARAILD";
$metaDescription = "Découvrez les offres d'emploi, de stage et de volontariat disponibles chez ARAILD.";
$activeMenu = 'carrieres';

$typeFilter = get('type');
$typeLabels = ['emploi' => 'Emploi', 'stage' => 'Stage', 'volontariat' => 'Volontariat'];

$jobs = [];
try {
    $pdo = getDB();
    if ($typeFilter !== '' && isset($typeLabels[$typeFilter])) {
        $stmt = $pdo->prepare("SELECT * FROM jobs WHERE status = 'open' AND type = :type ORDER BY created_at DESC");
        $stmt->execute(['type' => $typeFilter]);
    } else {
        $stmt = $pdo->query("SELECT * FROM jobs WHERE status = 'open' ORDER BY created_at DESC");
    }
    $jobs = $stmt->fetchAll();
} catch (Throwable $e) {
    $jobs = [];
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('/assets/images/careers-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Carrières</li></ul>
        <h1>Rejoignez l'équipe ARAILD</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Offres d'emploi, stages et missions de volontariat pour contribuer au développement local du Cameroun.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="filters-bar">
            <a href="/carrieres.php" class="btn <?= $typeFilter === '' ? 'btn-primary' : 'btn-outline-dark' ?> btn-sm">Toutes les offres</a>
            <?php foreach ($typeLabels as $key => $label): ?>
            <a href="/carrieres.php?type=<?= $key ?>" class="btn <?= $typeFilter === $key ? 'btn-primary' : 'btn-outline-dark' ?> btn-sm"><?= e($label) ?></a>
            <?php endforeach; ?>
        </div>

        <?php if ($jobs): ?>
        <div class="grid grid-2">
            <?php foreach ($jobs as $i => $job): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= ($i % 2) * 100 ?>">
                <span class="badge badge-green"><?= e($typeLabels[$job['type']] ?? $job['type']) ?></span>
                <h3 style="margin-top:14px"><?= e($job['title']) ?></h3>
                <p style="color:var(--gray-600);font-size:.94rem"><?= e(excerpt($job['description'], 140)) ?></p>
                <div style="display:flex;gap:16px;flex-wrap:wrap;font-size:.85rem;color:var(--gray-400);margin-bottom:18px">
                    <?php if ($job['location']): ?><span><i class="fa-solid fa-location-dot"></i> <?= e($job['location']) ?></span><?php endif; ?>
                    <?php if ($job['deadline']): ?><span><i class="fa-regular fa-clock"></i> Date limite : <?= e(format_date_fr($job['deadline'])) ?></span><?php endif; ?>
                </div>
                <a href="/candidature.php?job=<?= (int) $job['id'] ?>" class="btn btn-secondary btn-sm">Postuler <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="card text-center" style="padding:60px">
            <i class="fa-solid fa-briefcase" style="font-size:2.4rem;color:var(--gray-400)"></i>
            <p style="margin-top:16px;color:var(--gray-600)">Aucune offre active pour le moment. Vous pouvez néanmoins nous adresser une candidature spontanée ou vous inscrire comme volontaire.</p>
            <a href="/devenir-volontaire.php" class="btn btn-primary" style="margin-top:10px">Devenir volontaire</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="bg-light text-center">
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Volontariat</p>
        <h2>Envie de vous engager sans poste précis ?</h2>
        <p style="color:var(--gray-600)">Rejoignez notre vivier de volontaires et soyez mobilisé selon vos compétences et vos disponibilités.</p>
        <a href="/devenir-volontaire.php" class="btn btn-primary">Devenir volontaire <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
