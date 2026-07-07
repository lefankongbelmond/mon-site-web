<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$slug = get('slug');

$axe = null;
$index = 0;
foreach ($content['axes'] as $i => $a) {
    if ($a['slug'] === $slug) {
        $axe = $a;
        $index = $i;
        break;
    }
}

if (!$axe) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$prev = $content['axes'][($index - 1 + 4) % 4];
$next = $content['axes'][($index + 1) % 4];

$pageTitle = $axe['titre_court'] . ' — Nos Programmes — ARAILD';
$metaDescription = e(excerpt($axe['objectif'], 160));
$activeMenu = 'programmes';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.85),rgba(14,143,87,.82)),url('/assets/images/programs/<?= e($axe['image']) ?>');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/programmes.php">Nos Programmes</a></li><li><?= e($axe['titre_court']) ?></li></ul>
        <span class="badge" style="background:rgba(255,255,255,.18);color:#fff;margin-bottom:14px;display:inline-block">Axe 0<?= $axe['numero'] ?></span>
        <h1><?= e($axe['titre']) ?></h1>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-2" style="align-items:flex-start;gap:60px">
            <div data-aos="fade-right">
                <p class="eyebrow">Objectif</p>
                <h2>Ce que nous cherchons à accomplir</h2>
                <p style="color:var(--gray-600);font-size:1.05rem"><?= e($axe['objectif']) ?></p>

                <p class="eyebrow" style="margin-top:40px">Résultats globaux d'ARAILD</p>
                <h2>Un impact mesurable sur le terrain</h2>
                <div class="grid grid-2" style="gap:16px">
                    <?php foreach ($content['impact'] as $stat): ?>
                    <div class="card" style="padding:20px;display:flex;gap:14px;align-items:center">
                        <div class="icon-badge" style="width:44px;height:44px;font-size:1rem;margin:0"><i class="fa-solid <?= e($stat['icone']) ?>"></i></div>
                        <div>
                            <strong style="font-family:var(--font-heading);font-size:1.2rem;display:block"><?= (int) $stat['valeur'] ?>+</strong>
                            <span style="font-size:.82rem;color:var(--gray-600)"><?= e($stat['label']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div data-aos="fade-left">
                <p class="eyebrow">Actions clés</p>
                <h2>Nos activités sur cet axe</h2>
                <div>
                    <?php foreach ($axe['activites'] as $i => $activite): ?>
                    <div class="card" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>" style="margin-bottom:14px;display:flex;gap:16px;align-items:flex-start;padding:20px 24px">
                        <div class="icon-badge" style="width:38px;height:38px;font-size:.9rem;flex-shrink:0;margin:2px 0 0"><i class="fa-solid fa-check"></i></div>
                        <p style="margin:0;color:var(--gray-600)"><?= e($activite) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Galerie</p>
            <h2>Ce programme en images</h2>
        </div>
        <div class="grid grid-3">
            <?php for ($g = 1; $g <= 3; $g++): ?>
            <div class="card" style="padding:0;overflow:hidden" data-aos="zoom-in" data-aos-delay="<?= $g * 80 ?>">
                <img src="/assets/images/gallery/axe-<?= $axe['numero'] ?>-<?= $g ?>.jpg" alt="Illustration du programme <?= e($axe['titre_court']) ?>" loading="lazy" style="height:220px;width:100%;object-fit:cover">
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid grid-2">
            <a href="/programme-detail.php?slug=<?= e($prev['slug']) ?>" class="card" data-aos="fade-right" style="display:flex;gap:16px;align-items:center">
                <i class="fa-solid fa-arrow-left" style="color:var(--green);font-size:1.3rem"></i>
                <div><span style="font-size:.8rem;color:var(--gray-400)">Programme précédent</span><h3 style="margin:4px 0 0;font-size:1.05rem"><?= e($prev['titre_court']) ?></h3></div>
            </a>
            <a href="/programme-detail.php?slug=<?= e($next['slug']) ?>" class="card" data-aos="fade-left" style="display:flex;gap:16px;align-items:center;justify-content:flex-end;text-align:right">
                <div><span style="font-size:.8rem;color:var(--gray-400)">Programme suivant</span><h3 style="margin:4px 0 0;font-size:1.05rem"><?= e($next['titre_court']) ?></h3></div>
                <i class="fa-solid fa-arrow-right" style="color:var(--green);font-size:1.3rem"></i>
            </a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
