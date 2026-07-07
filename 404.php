<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$pageTitle = 'Page introuvable — ARAILD';
$metaDescription = "La page que vous recherchez n'existe pas ou a été déplacée.";
$activeMenu = '';
require __DIR__ . '/includes/header.php';
?>
<section class="text-center" style="padding:180px 0 120px">
    <div class="container-narrow">
        <p class="eyebrow">Erreur 404</p>
        <h1 style="font-size:2.4rem">Oups, cette page est introuvable.</h1>
        <p style="color:var(--gray-600);font-size:1.05rem">La page que vous recherchez n'existe pas, a été déplacée ou renommée. Retournez à l'accueil ou explorez nos programmes.</p>
        <div class="hero-actions" style="justify-content:center;margin-top:30px">
            <a href="/index.php" class="btn btn-primary"><i class="fa-solid fa-house"></i> Retour à l'accueil</a>
            <a href="/contact.php" class="btn btn-outline-dark"><i class="fa-solid fa-envelope"></i> Nous contacter</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
