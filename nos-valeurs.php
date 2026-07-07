<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Nos valeurs — ARAILD";
$metaDescription = "Solidarité, Équité, Responsabilité, Innovation et Engagement communautaire : les valeurs qui guident chaque action de ARAILD.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Nos valeurs</li></ul>
        <h1>Nos valeurs</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Solidarité – Équité – Responsabilité – Innovation – Engagement communautaire</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-3">
            <?php foreach ($content['valeurs'] as $i => $valeur): ?>
            <div class="card value-card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                <div class="icon-badge"><i class="fa-solid <?= e($valeur['icone']) ?>"></i></div>
                <h3><?= e($valeur['nom']) ?></h3>
                <p><?= e($valeur['texte']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
