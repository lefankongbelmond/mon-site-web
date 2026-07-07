<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$slug = get('slug');
if ($slug === '') {
    redirect('/actualites.php');
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT a.*, c.name AS category_name, c.slug AS category_slug, u.name AS author_name
                            FROM articles a
                            LEFT JOIN categories c ON c.id = a.category_id
                            LEFT JOIN users u ON u.id = a.author_id
                            WHERE a.slug = :slug AND a.status = 'published' LIMIT 1");
    $stmt->execute(['slug' => $slug]);
    $article = $stmt->fetch();
} catch (Throwable $e) {
    $article = null;
}

if (!$article) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Compteur de vues
try {
    $pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = :id')->execute(['id' => $article['id']]);
} catch (Throwable $e) {
}

// Articles similaires
$related = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE status = 'published' AND id != :id ORDER BY published_at DESC LIMIT 3");
    $stmt->execute(['id' => $article['id']]);
    $related = $stmt->fetchAll();
} catch (Throwable $e) {
    $related = [];
}

$pageTitle = $article['title'] . ' — ARAILD';
$metaDescription = excerpt($article['excerpt'] ?: $article['content'], 160);
$ogImage = $article['image'] ? SITE_URL . '/uploads/photos/' . $article['image'] : (SITE_URL . '/assets/images/news-hero.jpg');
$activeMenu = 'actualites';
require __DIR__ . '/includes/header.php';

$shareUrl = urlencode(current_url());
$shareTitle = urlencode($article['title']);
?>
<section class="page-banner" style="background-image:linear-gradient(160deg,rgba(10,37,64,.88),rgba(0,102,204,.82)),url('<?= $article['image'] ? '/uploads/photos/' . e($article['image']) : '/assets/images/news-hero.jpg' ?>');background-size:cover;background-position:center">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li><a href="/actualites.php">Actualités</a></li><li><?= e(excerpt($article['title'], 40)) ?></li></ul>
        <?php if ($article['category_name']): ?><span class="badge" style="background:rgba(255,255,255,.18);color:#fff;margin-bottom:14px;display:inline-block"><?= e($article['category_name']) ?></span><?php endif; ?>
        <h1 style="max-width:820px;margin:0 auto"><?= e($article['title']) ?></h1>
    </div>
</section>

<section>
    <div class="container">
        <div class="grid" style="grid-template-columns:2.4fr 1fr;gap:60px;align-items:flex-start">
            <article>
                <div style="display:flex;gap:20px;flex-wrap:wrap;color:var(--gray-400);font-size:.9rem;margin-bottom:30px;border-bottom:1px solid var(--gray-100);padding-bottom:20px">
                    <span><i class="fa-regular fa-calendar"></i> <?= e(format_date_fr($article['published_at'] ?? $article['created_at'])) ?></span>
                    <?php if ($article['author_name']): ?><span><i class="fa-regular fa-user"></i> <?= e($article['author_name']) ?></span><?php endif; ?>
                    <span><i class="fa-regular fa-eye"></i> <?= (int) $article['views'] ?> vues</span>
                </div>

                <?php if ($article['image']): ?>
                <img src="/uploads/photos/<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>" style="border-radius:var(--radius);margin-bottom:30px;width:100%">
                <?php endif; ?>

                <div class="article-content" style="font-size:1.05rem;color:var(--gray-800)">
                    <?= $article['content'] ?>
                </div>

                <?php if ($article['video_youtube']): ?>
                <div style="margin-top:30px;border-radius:var(--radius);overflow:hidden;aspect-ratio:16/9">
                    <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?= e($article['video_youtube']) ?>" title="Vidéo ARAILD" frameborder="0" allowfullscreen loading="lazy"></iframe>
                </div>
                <?php endif; ?>

                <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--gray-100)">
                    <p style="font-family:var(--font-heading);font-weight:600;margin-bottom:14px">Partager cet article</p>
                    <div class="social-icons" style="justify-content:flex-start">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Partager sur Facebook" style="background:var(--gray-100);color:var(--gray-800)"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://twitter.com/intent/tweet?url=<?= $shareUrl ?>&text=<?= $shareTitle ?>" target="_blank" rel="noopener" aria-label="Partager sur X" style="background:var(--gray-100);color:var(--gray-800)"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Partager sur LinkedIn" style="background:var(--gray-100);color:var(--gray-800)"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="https://wa.me/?text=<?= $shareTitle ?>%20<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Partager sur WhatsApp" style="background:var(--gray-100);color:var(--gray-800)"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </article>

            <aside>
                <div class="card">
                    <h3 style="font-size:1.05rem">Articles similaires</h3>
                    <?php if ($related): foreach ($related as $r): ?>
                    <a href="/article.php?slug=<?= e($r['slug']) ?>" style="display:flex;gap:12px;align-items:center;margin-bottom:16px">
                        <img src="<?= $r['image'] ? '/uploads/photos/' . e($r['image']) : '/assets/images/news-hero.jpg' ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:8px;flex-shrink:0">
                        <span style="font-size:.88rem;font-weight:600;color:var(--gray-800);line-height:1.4"><?= e(excerpt($r['title'], 55)) ?></span>
                    </a>
                    <?php endforeach; else: ?>
                    <p style="color:var(--gray-600);font-size:.9rem">Aucun autre article pour le moment.</p>
                    <?php endif; ?>
                </div>

                <div class="card" style="margin-top:20px;background:var(--green-light);border:none">
                    <i class="fa-solid fa-hand-holding-heart" style="color:var(--green);font-size:1.6rem"></i>
                    <h3 style="font-size:1.05rem;margin-top:14px">Soutenez nos actions</h3>
                    <p style="font-size:.9rem;color:var(--gray-600)">Votre don contribue directement à nos programmes de terrain.</p>
                    <a href="/faire-un-don.php" class="btn btn-primary btn-sm btn-block">Faire un don</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
