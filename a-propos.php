<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Qui sommes-nous ? — ARAILD";
$metaDescription = "Découvrez ARAILD : une ONG camerounaise apolitique, laïque et à but non lucratif, créée en 2018 pour l'appui aux initiatives locales de développement.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Qui sommes-nous ?</li></ul>
        <h1>Qui sommes-nous ?</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)"><?= e($content['nom_complet']) ?></p>
    </div>
</section>

<section>
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Présentation</p>
        <h2>Une ONG au service des communautés locales</h2>
        <p style="font-size:1.08rem;color:var(--gray-600)"><?= e($content['creation']['texte']) ?></p>

        <div class="grid grid-2" style="margin-top:20px">
            <div class="card">
                <i class="fa-solid fa-file-signature" style="color:var(--green);font-size:1.4rem"></i>
                <p style="margin-top:12px;margin-bottom:4px"><strong>Récépissé de légalisation</strong></p>
                <p style="color:var(--gray-600);margin:0"><?= e($content['creation']['recepisse']) ?></p>
            </div>
            <div class="card">
                <i class="fa-solid fa-id-card" style="color:var(--blue);font-size:1.4rem"></i>
                <p style="margin-top:12px;margin-bottom:4px"><strong>Numéro Unique d'Identification (NUI)</strong></p>
                <p style="color:var(--gray-600);margin:0"><?= e($content['creation']['nui']) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="grid grid-2" style="align-items:center">
            <div data-aos="fade-right">
                <p class="eyebrow">Notre vision</p>
                <h2>Une société inclusive, résiliente et équitable</h2>
                <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['vision']) ?></p>
            </div>
            <div data-aos="fade-left">
                <p class="eyebrow">Notre mission</p>
                <h2>Appuyer les initiatives locales de développement</h2>
                <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['mission']) ?></p>
            </div>
        </div>
        <div class="text-center" style="margin-top:30px">
            <a href="/notre-mission-vision.php" class="btn btn-outline-dark">Mission &amp; Vision en détail <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Nos objectifs</p>
            <h2>Ce qu'ARAILD souhaite accomplir</h2>
        </div>
        <div class="grid grid-2">
            <?php foreach ($content['objectifs'] as $i => $obj): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>" style="display:flex;flex-direction:row;gap:18px;align-items:flex-start">
                <div class="icon-badge" style="flex-shrink:0;width:48px;height:48px;font-size:1.1rem"><i class="fa-solid fa-check"></i></div>
                <p style="margin:0;color:var(--gray-600)"><?= e($obj) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container text-center" data-aos="fade-up">
        <p class="eyebrow">Explorer</p>
        <h2>En savoir plus sur ARAILD</h2>
        <div class="grid grid-4" style="margin-top:30px">
            <a href="/notre-histoire.php" class="card"><i class="fa-solid fa-timeline" style="color:var(--green);font-size:1.6rem"></i><h3 style="margin-top:14px;font-size:1.05rem">Notre histoire</h3></a>
            <a href="/nos-valeurs.php" class="card"><i class="fa-solid fa-star" style="color:var(--green);font-size:1.6rem"></i><h3 style="margin-top:14px;font-size:1.05rem">Nos valeurs</h3></a>
            <a href="/notre-gouvernance.php" class="card"><i class="fa-solid fa-sitemap" style="color:var(--green);font-size:1.6rem"></i><h3 style="margin-top:14px;font-size:1.05rem">Notre gouvernance</h3></a>
            <a href="/nos-partenaires.php" class="card"><i class="fa-solid fa-handshake" style="color:var(--green);font-size:1.6rem"></i><h3 style="margin-top:14px;font-size:1.05rem">Nos partenaires</h3></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
