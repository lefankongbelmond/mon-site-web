<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Notre équipe — ARAILD";
$metaDescription = "L'équipe ARAILD : des professionnels et volontaires engagés dans quatre antennes régionales au Cameroun.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Notre équipe</li></ul>
        <h1>Notre équipe</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Des femmes et des hommes engagés au service des communautés locales.</p>
    </div>
</section>

<section>
    <div class="container-narrow text-center" data-aos="fade-up">
        <p class="eyebrow">Une équipe de terrain</p>
        <h2>Répartie sur quatre antennes régionales</h2>
        <p style="color:var(--gray-600);font-size:1.05rem">L'équipe ARAILD réunit des professionnels du développement local et des volontaires mobilisés depuis le siège social de Bafoussam et les antennes de Yaoundé, Bamenda et Dschang. Ensemble, ils pilotent la mise en œuvre des quatre axes d'intervention de l'association, en lien direct avec les communautés bénéficiaires.</p>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="grid grid-4">
            <div class="card text-center" data-aos="fade-up">
                <div class="icon-badge" style="margin:0 auto 18px"><i class="fa-solid fa-building-flag"></i></div>
                <h3 style="font-size:1.05rem">Siège social</h3>
                <p style="color:var(--gray-600);font-size:.92rem;margin:0">Bafoussam</p>
            </div>
            <?php foreach ($content['contacts']['antennes'] as $i => $antenne): ?>
            <div class="card text-center" data-aos="fade-up" data-aos-delay="<?= ($i + 1) * 80 ?>">
                <div class="icon-badge" style="margin:0 auto 18px"><i class="fa-solid fa-map-pin"></i></div>
                <h3 style="font-size:1.05rem">Antenne de <?= e($antenne['ville']) ?></h3>
                <p style="color:var(--gray-600);font-size:.92rem;margin:0"><?= e($antenne['adresse']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="text-center">
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Rejoignez-nous</p>
        <h2>Envie de mettre vos compétences au service des communautés ?</h2>
        <p style="color:var(--gray-600)">ARAILD recrute régulièrement des collaborateurs, stagiaires et volontaires pour renforcer ses équipes de terrain.</p>
        <div class="hero-actions" style="justify-content:center">
            <a href="/carrieres.php" class="btn btn-primary">Voir les offres <i class="fa-solid fa-arrow-right"></i></a>
            <a href="/devenir-volontaire.php" class="btn btn-outline-dark">Devenir volontaire</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
