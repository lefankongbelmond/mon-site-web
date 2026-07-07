<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$content = araild_content();
$pageTitle = "Mentions légales — ARAILD";
$metaDescription = "Mentions légales du site web de ARAILD.";
$activeMenu = '';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="padding-top:calc(var(--header-height) + 50px);padding-bottom:50px">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Mentions légales</li></ul>
        <h1>Mentions légales</h1>
    </div>
</section>

<section>
    <div class="container-narrow">
        <div style="color:var(--gray-800);font-size:1rem">
            <h2>Éditeur du site</h2>
            <p>Le présent site est édité par l'association <strong>ARAILD</strong> (<?= e($content['nom_complet']) ?>), association apolitique, laïque et à but non lucratif, légalisée sous le récépissé <?= e($content['creation']['recepisse']) ?>, conformément à la loi n° 90/053 du 19 décembre 1990 relative à la liberté d'association au Cameroun.</p>
            <ul>
                <li><strong>Siège social :</strong> <?= ORG_ADDRESS ?>, <?= ORG_BP ?></li>
                <li><strong>Numéro Unique d'Identification (NUI) :</strong> <?= e($content['creation']['nui']) ?></li>
                <li><strong>Téléphone :</strong> <?= ORG_PHONE ?></li>
                <li><strong>E-mail :</strong> <?= ORG_EMAIL ?></li>
            </ul>

            <h2>Hébergement</h2>
            <p>Le site est hébergé par LWS (Ligne Web Services), dont le siège social est situé en France. Pour toute information complémentaire, consultez <a href="https://www.lws.fr" target="_blank" rel="noopener">www.lws.fr</a>.</p>

            <h2>Propriété intellectuelle</h2>
            <p>L'ensemble des contenus présents sur ce site (textes, images, logos, documents) sont la propriété de ARAILD, sauf mention contraire. Toute reproduction, représentation, modification ou exploitation, totale ou partielle, sans autorisation préalable est interdite.</p>

            <h2>Responsabilité</h2>
            <p>ARAILD s'efforce d'assurer l'exactitude et la mise à jour des informations diffusées sur ce site, mais ne saurait être tenue responsable des erreurs, omissions ou de l'indisponibilité temporaire des informations.</p>

            <h2>Liens externes</h2>
            <p>Ce site peut contenir des liens vers des sites tiers. ARAILD n'exerce aucun contrôle sur ces sites et décline toute responsabilité quant à leur contenu.</p>

            <h2>Contact</h2>
            <p>Pour toute question relative aux présentes mentions légales, vous pouvez nous contacter à l'adresse <a href="mailto:<?= ORG_EMAIL ?>"><?= ORG_EMAIL ?></a>.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
