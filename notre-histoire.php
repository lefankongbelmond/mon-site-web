<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Notre histoire — ARAILD";
$metaDescription = "Retour sur la création et le développement de ARAILD, depuis sa fondation en 2018 jusqu'à son ancrage dans quatre régions du Cameroun.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';

$timeline = [
    ['date' => '10 septembre 2018', 'titre' => 'Création de ARAILD', 'texte' => "Fondation de l'association Action pour la Recherche et l'Appui aux Initiatives Locales de Développement, avec la volonté de soutenir les dynamiques locales de développement durable."],
    ['date' => '13 mai 2019', 'titre' => 'Légalisation officielle', 'texte' => "ARAILD est légalisée à la préfecture du Département de la Mifi (Cameroun), sous le récépissé " . $content['creation']['recepisse'] . ", conformément à la loi n° 90/053 du 19 décembre 1990."],
    ['date' => 'Depuis 2019', 'titre' => 'Ancrage à Bafoussam', 'texte' => "Installation du siège social à l'entrée du CCO, Bafoussam, point de départ des interventions de l'association."],
    ['date' => 'Expansion régionale', 'titre' => 'Ouverture de trois antennes', 'texte' => "ARAILD étend sa présence avec l'ouverture d'antennes à Yaoundé (Mvog-Ada), Bamenda (Mile Six, Nkwen) et Dschang, renforçant sa proximité avec les communautés locales."],
    ['date' => 'Aujourd\'hui', 'titre' => 'Quatre axes d\'intervention structurés', 'texte' => "ARAILD structure son action autour de quatre axes : autonomisation économique, accès aux services sociaux, résilience climatique et gouvernance participative."],
];
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Notre histoire</li></ul>
        <h1>Notre histoire</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Un parcours guidé par l'engagement envers les communautés locales.</p>
    </div>
</section>

<section>
    <div class="container-narrow">
        <?php foreach ($timeline as $i => $step): ?>
        <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>" style="margin-bottom:22px;display:flex;gap:24px;align-items:flex-start">
            <div class="icon-badge" style="flex-shrink:0"><i class="fa-solid fa-flag"></i></div>
            <div>
                <span class="badge badge-green"><?= e($step['date']) ?></span>
                <h3 style="margin-top:12px"><?= e($step['titre']) ?></h3>
                <p style="color:var(--gray-600);margin:0"><?= e($step['texte']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="bg-light text-center">
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Perspectives</p>
        <h2>Vers de nouveaux horizons</h2>
        <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['perspectives_texte']) ?></p>
        <a href="/nos-partenaires.php" class="btn btn-primary" style="margin-top:10px">Découvrir nos partenaires <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
