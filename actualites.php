<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Actualités — ARAILD";
$metaDescription = "Suivez les actualités, activités de terrain et événements de ARAILD au Cameroun.";
$activeMenu = 'actualites';

$search = get('q');
$categorySlug = get('category');
$page = max(1, (int) get('page', 1));
$perPage = 6;

$articles = [];
$categories = [];
$pagination = ['totalPages' => 1, 'currentPage' => 1];

try {
    $pdo = getDB();
    $categories = $pdo->query("SELECT * FROM categories WHERE type = 'article' ORDER BY name ASC")->fetchAll();

    $where = ["a.status = 'published'"];
    $params = [];
    if ($search !== '') {
        $where[] = '(a.title LIKE :search OR a.excerpt LIKE :search OR a.content LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }
    if ($categorySlug !== '') {
        $where[] = 'c.slug = :cat';
        $params['cat'] = $categorySlug;
    }
    $whereSql = 'WHERE ' . implode(' AND ', $where);

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM articles a LEFT JOIN categories c ON c.id = a.category_id $whereSql");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();
    $pagination = paginate($total, $perPage, $page);

    $stmt = $pdo->prepare("SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                            FROM articles a
                            LEFT JOIN categories c ON c.id = a.category_id
                            LEFT JOIN users u ON u.id = a.author_id
                            $whereSql
                            ORDER BY a.published_at DESC, a.created_at DESC
                            LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
    $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue('offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll();
} catch (Throwable $e) {
    $articles = [];
    $categories = [];
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('/assets/images/news-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Actualités</li></ul>
        <h1>Actualités</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Toute l'actualité de ARAILD : activités de terrain, événements et vie associative.</p>
    </div>
</section>

<section>
    <div class="container">
        <form method="GET" class="filters-bar" role="search">
            <input type="search" name="q" placeholder="Rechercher un article..." value="<?= e($search) ?>" aria-label="Rechercher un article">
            <select name="category" aria-label="Filtrer par catégorie" onchange="this.form.submit()">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat['slug']) ?>" <?= $categorySlug === $cat['slug'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button>
        </form>

        <?php if ($articles): ?>
        <div class="grid grid-3">
            <?php foreach ($articles as $i => $article): ?>
            <div class="post-card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="post-img" style="background-image:url('<?= $article['image'] ? '/uploads/photos/' . e($article['image']) : '/assets/images/news-hero.jpg' ?>')">
                    <?php if ($article['category_name']): ?><span class="category-badge"><?= e($article['category_name']) ?></span><?php endif; ?>
                </div>
                <div class="post-body">
                    <span class="post-date"><i class="fa-regular fa-calendar"></i> <?= e(format_date_fr($article['published_at'] ?? $article['created_at'])) ?></span>
                    <h3><a href="/article.php?slug=<?= e($article['slug']) ?>"><?= e($article['title']) ?></a></h3>
                    <p><?= e(excerpt($article['excerpt'] ?: $article['content'], 110)) ?></p>
                    <a href="/article.php?slug=<?= e($article['slug']) ?>" class="read-more">Lire l'article <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($pagination['totalPages'] > 1): ?>
        <ul class="pagination">
            <?php for ($p = 1; $p <= $pagination['totalPages']; $p++): ?>
            <li class="<?= $p === $pagination['currentPage'] ? 'active' : '' ?>">
                <?php if ($p === $pagination['currentPage']): ?><span><?= $p ?></span>
                <?php else: ?><a href="?q=<?= urlencode($search) ?>&category=<?= urlencode($categorySlug) ?>&page=<?= $p ?>"><?= $p ?></a><?php endif; ?>
            </li>
            <?php endfor; ?>
        </ul>
        <?php endif; ?>

        <?php else: ?>
        <div class="card text-center" style="padding:60px">
            <i class="fa-solid fa-newspaper" style="font-size:2.4rem;color:var(--gray-400)"></i>
            <p style="margin-top:16px;color:var(--gray-600)">Aucun article publié pour le moment. Revenez bientôt pour suivre nos actualités !</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
