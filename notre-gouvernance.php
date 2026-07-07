<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Notre gouvernance — ARAILD";
$metaDescription = "La structure organisationnelle de ARAILD : Assemblée Générale, Conseil d'Administration, Direction Exécutive et Commissions techniques.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';

$icons = ['fa-users', 'fa-landmark', 'fa-user-tie', 'fa-diagram-project'];
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Notre gouvernance</li></ul>
        <h1>Notre gouvernance</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Une structure organisationnelle claire, garante de la transparence et de l'efficacité de nos actions.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-2">
            <?php foreach ($content['gouvernance'] as $i => $organe): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>" style="display:flex;gap:20px;align-items:flex-start">
                <div class="icon-badge" style="flex-shrink:0"><i class="fa-solid <?= e($icons[$i % count($icons)]) ?>"></i></div>
                <div>
                    <h3><?= e($organe['nom']) ?></h3>
                    <p style="color:var(--gray-600);margin:0"><?= e($organe['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light text-center">
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Transparence</p>
        <h2>Un fonctionnement démocratique et participatif</h2>
        <p style="color:var(--gray-600);font-size:1.05rem">De l'Assemblée Générale, organe suprême de décision, jusqu'aux Commissions et Cellules Techniques chargées de la mise en œuvre opérationnelle, chaque organe de ARAILD contribue à une gouvernance transparente, responsable et proche des communautés.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
