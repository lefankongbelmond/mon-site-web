<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Nos partenaires — ARAILD";
$metaDescription = "ARAILD collabore avec des collectivités locales, des ONG, des institutions académiques et des bailleurs de fonds nationaux et internationaux.";
$activeMenu = 'apropos';

$partners = [];
try {
    $pdo = getDB();
    $partners = $pdo->query("SELECT * FROM partners ORDER BY sort_order ASC")->fetchAll();
} catch (Throwable $e) {
    $partners = [];
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/about-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/a-propos.php">À propos</a></li><li>Nos partenaires</li></ul>
        <h1>Nos partenaires</h1>
    </div>
</section>

<section>
    <div class="container-narrow text-center" data-aos="fade-up">
        <p class="eyebrow">Collaborations</p>
        <h2>Un réseau de partenaires engagés</h2>
        <p style="color:var(--gray-600);font-size:1.05rem"><?= e($content['partenariats_texte']) ?></p>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="grid grid-4">
            <?php if ($partners): foreach ($partners as $i => $p): ?>
            <div class="card text-center" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <img src="/uploads/photos/<?= e($p['logo_path']) ?>" alt="<?= e($p['name']) ?>" style="height:60px;margin:0 auto 14px;object-fit:contain">
                <p style="margin:0;font-weight:600;font-family:var(--font-heading);font-size:.92rem"><?= e($p['name']) ?></p>
            </div>
            <?php endforeach; else:
                for ($i = 1; $i <= 6; $i++): ?>
            <div class="card text-center" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
                <img src="/assets/images/partners/partner-<?= $i ?>.png" alt="Logo partenaire ARAILD" style="height:60px;margin:0 auto;object-fit:contain">
            </div>
            <?php endfor; endif; ?>
        </div>
        <p class="text-center form-note" style="margin-top:30px">Les logos ci-dessus sont des emplacements réservés — à remplacer par les logos réels de vos partenaires via le back-office (Gestion Partenaires).</p>
    </div>
</section>

<section class="text-center">
    <div class="container-narrow" data-aos="fade-up">
        <p class="eyebrow">Devenir partenaire</p>
        <h2>Construisons ensemble l'avenir des communautés locales</h2>
        <p style="color:var(--gray-600)"><?= e($content['perspectives_texte']) ?></p>
        <a href="/contact.php" class="btn btn-primary">Devenir partenaire <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
