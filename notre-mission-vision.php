<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Notre mission et notre vision — ARAILD";
$metaDescription = "La mission, la vision et les objectifs de ARAILD pour l'appui aux initiatives locales de développement au Cameroun.";
$activeMenu = 'apropos';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Mission &amp; Vision</li></ul>
        <h1>Mission &amp; Vision</h1>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-2">
            <div class="card" data-aos="fade-right">
                <div class="icon-badge"><i class="fa-solid fa-eye"></i></div>
                <h2>Notre vision</h2>
                <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['vision']) ?></p>
            </div>
            <div class="card" data-aos="fade-left">
                <div class="icon-badge"><i class="fa-solid fa-bullseye"></i></div>
                <h2>Notre mission</h2>
                <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['mission']) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Nos objectifs</p>
            <h2>Les objectifs poursuivis par ARAILD</h2>
        </div>
        <div class="grid grid-2">
            <?php foreach ($content['objectifs'] as $i => $obj): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>" style="display:flex;gap:18px;align-items:flex-start">
                <div class="icon-badge" style="flex-shrink:0;width:48px;height:48px;font-size:1.1rem"><i class="fa-solid fa-check"></i></div>
                <p style="margin:0;color:var(--gray-600)"><?= e($obj) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
