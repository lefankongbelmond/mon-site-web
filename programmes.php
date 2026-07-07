<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Nos Programmes — ARAILD";
$metaDescription = "Découvrez les 4 axes d'intervention de ARAILD : autonomisation économique, santé communautaire, résilience écologique et gouvernance locale.";
$activeMenu = 'programmes';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/programs-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Nos Programmes</li></ul>
        <h1>Nos Programmes</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Quatre axes d'intervention complémentaires pour un développement local durable et inclusif.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-2">
            <?php foreach ($content['axes'] as $i => $axe): ?>
            <div class="program-card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="program-img" style="height:280px;background-image:url('/assets/images/programs/<?= e($axe['image']) ?>')">
                    <span class="tag"><i class="fa-solid <?= e($axe['icone']) ?>"></i> Axe 0<?= $axe['numero'] ?></span>
                </div>
                <div class="program-body">
                    <h3 style="font-size:1.35rem"><?= e($axe['titre']) ?></h3>
                    <p><?= e(excerpt($axe['objectif'], 160)) ?></p>
                    <a href="/programme-detail.php?slug=<?= e($axe['slug']) ?>" class="btn btn-outline-dark btn-sm">Découvrir le programme <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="donate-cta" data-aos="fade-up" style="background:linear-gradient(120deg,#0a2540,#0066CC 60%,#0E8F57 130%)">
            <i class="fa-solid fa-hands-holding-child cta-icon"></i>
            <div>
                <h2>Soutenez nos programmes</h2>
                <p>Votre engagement, financier ou humain, permet à ARAILD de démultiplier son impact sur le terrain, au plus près des communautés.</p>
                <div class="hero-actions" style="margin-top:20px">
                    <a href="/faire-un-don.php" class="btn btn-outline">Faire un don</a>
                    <a href="/devenir-volontaire.php" class="btn btn-primary">Devenir volontaire</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
