<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Merci pour votre don — ARAILD";
$metaDescription = "Merci pour votre générosité envers ARAILD.";
$activeMenu = 'don';

$methodLabels = [
    'orange_money' => 'Orange Money',
    'mtn_momo' => 'MTN Mobile Money',
    'card' => 'Carte bancaire',
    'paypal' => 'PayPal',
];
$method = get('method');
$status = get('status');
require __DIR__ . '/includes/header.php';
?>
<section class="text-center" style="padding:180px 0 120px">
    <div class="container-narrow">
        <div class="icon-badge" style="margin:0 auto 24px;width:80px;height:80px;font-size:2rem"><i class="fa-solid fa-heart"></i></div>
        <h1>Merci pour votre générosité !</h1>
        <?php if ($status === 'pending' && isset($methodLabels[$method])): ?>
        <p style="color:var(--gray-600);font-size:1.05rem">Votre demande de don via <strong><?= e($methodLabels[$method]) ?></strong> a bien été initiée. Cette intégration de paiement est prête à être connectée à votre compte marchand (voir <code>includes/payments.php</code>) — une fois configurée, vous serez automatiquement redirigé vers la plateforme de paiement pour finaliser la transaction.</p>
        <?php else: ?>
        <p style="color:var(--gray-600);font-size:1.05rem">Votre soutien fait une réelle différence pour les communautés locales accompagnées par ARAILD.</p>
        <?php endif; ?>
        <a href="/index.php" class="btn btn-primary" style="margin-top:20px">Retour à l'accueil</a>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
