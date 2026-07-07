<?php
/**
 * Sitemap XML généré dynamiquement (pages statiques + contenus de la base)
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: application/xml; charset=UTF-8');

$staticPages = [
    ['loc' => '/index.php', 'priority' => '1.0'],
    ['loc' => '/a-propos.php', 'priority' => '0.9'],
    ['loc' => '/notre-histoire.php', 'priority' => '0.6'],
    ['loc' => '/notre-mission-vision.php', 'priority' => '0.6'],
    ['loc' => '/nos-valeurs.php', 'priority' => '0.6'],
    ['loc' => '/notre-equipe.php', 'priority' => '0.6'],
    ['loc' => '/notre-gouvernance.php', 'priority' => '0.6'],
    ['loc' => '/nos-partenaires.php', 'priority' => '0.6'],
    ['loc' => '/programmes.php', 'priority' => '0.9'],
    ['loc' => '/publications.php', 'priority' => '0.8'],
    ['loc' => '/actualites.php', 'priority' => '0.8'],
    ['loc' => '/carrieres.php', 'priority' => '0.7'],
    ['loc' => '/devenir-volontaire.php', 'priority' => '0.7'],
    ['loc' => '/faire-un-don.php', 'priority' => '0.9'],
    ['loc' => '/contact.php', 'priority' => '0.7'],
    ['loc' => '/mentions-legales.php', 'priority' => '0.3'],
    ['loc' => '/politique-confidentialite.php', 'priority' => '0.3'],
];

$content = require __DIR__ . '/includes/content.php';
foreach ($content['axes'] as $axe) {
    $staticPages[] = ['loc' => '/programme-detail.php?slug=' . $axe['slug'], 'priority' => '0.8'];
}

$dynamicUrls = [];
try {
    $pdo = getDB();
    $articles = $pdo->query("SELECT slug, updated_at FROM articles WHERE status = 'published'")->fetchAll();
    foreach ($articles as $a) {
        $dynamicUrls[] = ['loc' => '/article.php?slug=' . $a['slug'], 'lastmod' => $a['updated_at'], 'priority' => '0.6'];
    }
} catch (Throwable $e) {
    // Base de données non disponible lors de la génération : on ignore les URLs dynamiques.
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $page): ?>
    <url>
        <loc><?= SITE_URL . e($page['loc']) ?></loc>
        <priority><?= $page['priority'] ?></priority>
    </url>
<?php endforeach; ?>
<?php foreach ($dynamicUrls as $url): ?>
    <url>
        <loc><?= SITE_URL . e($url['loc']) ?></loc>
        <lastmod><?= date('Y-m-d', strtotime($url['lastmod'])) ?></lastmod>
        <priority><?= $url['priority'] ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
