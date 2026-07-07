<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Nos Publications — ARAILD";
$metaDescription = "Consultez et téléchargez les rapports annuels, études, guides et communiqués publiés par ARAILD.";
$activeMenu = 'publications';

$search = get('q');
$category = get('category');
$page = max(1, (int) get('page', 1));
$perPage = 9;

$categories = [
    'rapport' => 'Rapports annuels',
    'etude' => 'Études',
    'guide' => 'Guides',
    'communique' => 'Communiqués',
];

$documents = [];
$total = 0;
try {
    $pdo = getDB();
    $where = [];
    $params = [];
    if ($search !== '') {
        $where[] = '(title LIKE :search OR description LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }
    if ($category !== '' && isset($categories[$category])) {
        $where[] = 'category = :category';
        $params['category'] = $category;
    }
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM documents $whereSql");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $pagination = paginate($total, $perPage, $page);

    $stmt = $pdo->prepare("SELECT * FROM documents $whereSql ORDER BY published_at DESC, created_at DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v);
    }
    $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue('offset', $pagination['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $documents = $stmt->fetchAll();
} catch (Throwable $e) {
    $documents = [];
    $pagination = ['totalPages' => 1, 'currentPage' => 1];
}

require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(14,143,87,.85)),url('/assets/images/publications-hero.jpg');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Nos Publications</li></ul>
        <h1>Nos Publications</h1>
        <p style="max-width:680px;margin:0 auto;color:rgba(255,255,255,.9)">Rapports annuels, études, guides et communiqués — toute la documentation officielle de ARAILD.</p>
    </div>
</section>

<section>
    <div class="container">
        <form method="GET" class="filters-bar" role="search">
            <input type="search" name="q" placeholder="Rechercher une publication..." value="<?= e($search) ?>" aria-label="Rechercher une publication">
            <select name="category" aria-label="Filtrer par catégorie">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-magnifying-glass"></i> Rechercher</button>
        </form>

        <?php if ($documents): ?>
        <div class="grid grid-3">
            <?php foreach ($documents as $i => $doc): ?>
            <div class="card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="icon-badge"><i class="fa-solid fa-file-pdf"></i></div>
                <span class="badge badge-blue"><?= e($categories[$doc['category']] ?? $doc['category']) ?></span>
                <h3 style="margin-top:14px;font-size:1.1rem"><?= e($doc['title']) ?></h3>
                <p style="color:var(--gray-600);font-size:.93rem"><?= e(excerpt($doc['description'] ?? '', 110)) ?></p>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px">
                    <span class="form-note" style="margin:0"><i class="fa-solid fa-download"></i> <?= (int) $doc['downloads'] ?> téléchargements</span>
                    <a href="/api/document-download.php?id=<?= (int) $doc['id'] ?>" class="btn btn-outline-dark btn-sm">Télécharger <i class="fa-solid fa-download"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($pagination['totalPages'] > 1): ?>
        <ul class="pagination">
            <?php for ($p = 1; $p <= $pagination['totalPages']; $p++): ?>
            <li class="<?= $p === $pagination['currentPage'] ? 'active' : '' ?>">
                <?php if ($p === $pagination['currentPage']): ?>
                    <span><?= $p ?></span>
                <?php else: ?>
                    <a href="?q=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>&page=<?= $p ?>"><?= $p ?></a>
                <?php endif; ?>
            </li>
            <?php endfor; ?>
        </ul>
        <?php endif; ?>

        <?php else: ?>
        <div class="card text-center" style="padding:60px">
            <i class="fa-solid fa-folder-open" style="font-size:2.4rem;color:var(--gray-400)"></i>
            <p style="margin-top:16px;color:var(--gray-600)">Aucune publication disponible pour le moment. Les rapports, études et guides de ARAILD seront ajoutés prochainement par notre équipe.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
