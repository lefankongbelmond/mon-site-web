<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();

$pageTitle = "ARAILD — Bâtir des communautés autonomes et prospères";
$metaDescription = "ARAILD œuvre depuis 2018 au Cameroun pour l'autonomisation économique, la santé communautaire, la résilience écologique et la gouvernance locale participative.";
$activeMenu = 'accueil';

// Actualités récentes
$latestArticles = [];
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT a.*, c.name AS category_name FROM articles a
                          LEFT JOIN categories c ON c.id = a.category_id
                          WHERE a.status = 'published'
                          ORDER BY a.published_at DESC, a.created_at DESC LIMIT 3");
    $latestArticles = $stmt->fetchAll();
} catch (Throwable $e) {
    $latestArticles = [];
}

// Partenaires
$partners = [];
try {
    $pdo = getDB();
    $partners = $pdo->query("SELECT * FROM partners ORDER BY sort_order ASC")->fetchAll();
} catch (Throwable $e) {
    $partners = [];
}

// Statistiques d'impact (base si disponible, sinon contenu statique)
$stats = [];
try {
    $pdo = getDB();
    $stats = $pdo->query("SELECT * FROM site_statistics ORDER BY sort_order ASC")->fetchAll();
} catch (Throwable $e) {
    $stats = [];
}
if (!$stats) {
    $stats = array_map(function ($item) {
        return ['label' => $item['label'], 'value' => $item['valeur'], 'icon' => $item['icone']];
    }, $content['impact']);
}

require __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container hero-content">
        <p class="eyebrow"><i class="fa-solid fa-hand-holding-heart"></i> ONG camerounaise — depuis 2018</p>
        <h1><?= e($content['slogan_fr']) ?></h1>
        <p class="lead">ARAILD accompagne les communautés locales du Cameroun vers l'autonomie économique, l'accès équitable aux services essentiels, la résilience écologique et une gouvernance locale participative.</p>
        <div class="hero-actions">
            <a href="/a-propos.php" class="btn btn-secondary btn-lg">Découvrir ARAILD <i class="fa-solid fa-arrow-right"></i></a>
            <a href="/faire-un-don.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-heart"></i> Faire un Don</a>
        </div>
        <div class="hero-stats">
            <div><strong>2018</strong><span>Année de création</span></div>
            <div><strong>4</strong><span>Antennes régionales</span></div>
            <div><strong>4</strong><span>Axes d'intervention</span></div>
        </div>
    </div>
    <a href="#mission" class="hero-scroll" aria-label="Défiler vers le bas"><i class="fa-solid fa-chevron-down"></i></a>
</section>

<!-- ================= MISSION / VALEURS ================= -->
<section id="mission">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Notre raison d'être</p>
            <h2>Notre mission</h2>
            <p><?= e($content['mission']) ?></p>
        </div>

        <div class="section-header" data-aos="fade-up" style="margin-bottom:40px">
            <p class="eyebrow">Ce qui nous guide</p>
            <h2>Nos valeurs</h2>
        </div>

        <div class="grid grid-5">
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

<!-- ================= AXES D'INTERVENTION ================= -->
<section class="bg-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Notre action</p>
            <h2>Nos 4 axes d'intervention</h2>
            <p>Quatre leviers complémentaires pour un développement local durable, inclusif et participatif.</p>
        </div>
        <div class="grid grid-4">
            <?php foreach ($content['axes'] as $i => $axe): ?>
            <a href="/programme-detail.php?slug=<?= e($axe['slug']) ?>" class="axis-card" style="background-image:url('/assets/images/programs/<?= e($axe['image']) ?>')" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                <div class="axis-body">
                    <span class="axis-number">Axe 0<?= $axe['numero'] ?></span>
                    <h3><?= e($axe['titre_court']) ?></h3>
                    <span class="axis-link">En savoir plus <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= IMPACT ================= -->
<section class="impact-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow" style="background:rgba(255,255,255,.15);color:#d6ffe9">Notre impact</p>
            <h2>Des résultats concrets sur le terrain</h2>
        </div>
        <div class="impact-grid">
            <?php foreach ($stats as $i => $stat): ?>
            <div class="impact-item" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="icon-badge"><i class="fa-solid <?= e($stat['icon']) ?>"></i></div>
                <div class="counter" data-target="<?= (int) $stat['value'] ?>">0</div>
                <span class="label"><?= e($stat['label']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= PROGRAMMES ================= -->
<section>
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Nos programmes</p>
            <h2>Des programmes concrets pour des communautés autonomes</h2>
            <p>Chaque axe d'intervention se traduit par des activités précises, conçues avec et pour les communautés locales.</p>
        </div>
        <div class="grid grid-4">
            <?php foreach ($content['axes'] as $i => $axe): ?>
            <div class="program-card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="program-img" style="background-image:url('/assets/images/programs/<?= e($axe['image']) ?>')">
                    <span class="tag">Axe 0<?= $axe['numero'] ?></span>
                </div>
                <div class="program-body">
                    <h3><?= e($axe['titre_court']) ?></h3>
                    <p><?= e(excerpt($axe['objectif'], 110)) ?></p>
                    <a href="/programme-detail.php?slug=<?= e($axe['slug']) ?>" class="read-more">Découvrir le programme <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= ACTUALITÉS ================= -->
<section class="bg-light">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <p class="eyebrow">Actualités</p>
            <h2>Les dernières nouvelles d'ARAILD</h2>
        </div>
        <div class="grid grid-3">
            <?php if ($latestArticles): foreach ($latestArticles as $i => $article): ?>
            <div class="post-card" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="post-img" style="background-image:url('<?= $article['image'] ? '/uploads/photos/' . e($article['image']) : '/assets/images/news-hero.jpg' ?>')">
                    <?php if ($article['category_name']): ?><span class="category-badge"><?= e($article['category_name']) ?></span><?php endif; ?>
                </div>
                <div class="post-body">
                    <span class="post-date"><i class="fa-regular fa-calendar"></i> <?= e(format_date_fr($article['published_at'] ?? $article['created_at'])) ?></span>
                    <h3><a href="/article.php?slug=<?= e($article['slug']) ?>"><?= e($article['title']) ?></a></h3>
                    <p><?= e(excerpt($article['excerpt'] ?: $article['content'], 100)) ?></p>
                    <a href="/article.php?slug=<?= e($article['slug']) ?>" class="read-more">Lire l'article <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; else: ?>
            <div class="card text-center" style="grid-column:1/-1">
                <p style="margin:0;color:var(--gray-600)">Aucune actualité publiée pour le moment. Revenez bientôt !</p>
            </div>
            <?php endif; ?>
        </div>
        <div class="text-center" style="margin-top:44px">
            <a href="/actualites.php" class="btn btn-outline-dark">Toutes nos actualités <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ================= PARTENAIRES ================= -->
<section class="tight">
    <div class="container">
        <div class="section-header" data-aos="fade-up" style="margin-bottom:40px">
            <p class="eyebrow">Ils nous font confiance</p>
            <h2>Nos partenaires</h2>
        </div>
        <div class="partners-track">
            <div class="track-inner">
                <?php if ($partners): foreach ($partners as $p): ?>
                    <a href="<?= e($p['website_url'] ?: '#') ?>" target="_blank" rel="noopener"><img src="/uploads/photos/<?= e($p['logo_path']) ?>" alt="<?= e($p['name']) ?>" loading="lazy"></a>
                <?php endforeach; else:
                    for ($i = 1; $i <= 6; $i++): ?>
                    <img src="/assets/images/partners/partner-<?= $i ?>.png" alt="Logo partenaire ARAILD" loading="lazy">
                <?php endfor; endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= APPEL AUX DONS ================= -->
<section class="bg-light">
    <div class="container">
        <div class="donate-cta" data-aos="fade-up">
            <i class="fa-solid fa-hand-holding-heart cta-icon"></i>
            <div>
                <h2>Votre don change des vies</h2>
                <p>Chaque contribution permet à ARAILD de renforcer l'autonomie économique, la santé, la résilience écologique et la gouvernance participative des communautés locales du Cameroun. Ensemble, bâtissons des communautés autonomes et prospères.</p>
                <a href="/faire-un-don.php" class="btn btn-outline"><i class="fa-solid fa-heart"></i> Faire un Don maintenant</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
