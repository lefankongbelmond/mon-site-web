<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Politique de confidentialité — ARAILD";
$metaDescription = "Politique de confidentialité et de protection des données personnelles du site ARAILD.";
$activeMenu = '';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner" style="padding-top:calc(var(--header-height) + 50px);padding-bottom:50px">
    <div class="container">
        <ul class="breadcrumb"><li><a href="/index.php">Accueil</a></li><li>Politique de confidentialité</li></ul>
        <h1>Politique de confidentialité</h1>
    </div>
</section>

<section>
    <div class="container-narrow">
        <div style="color:var(--gray-800);font-size:1rem">
            <h2>Données collectées</h2>
            <p>Dans le cadre de l'utilisation de ce site, ARAILD peut être amenée à collecter les données suivantes : nom, prénom, adresse e-mail, numéro de téléphone, message, CV et lettre de motivation (formulaires de contact, candidature, volontariat, newsletter et don).</p>

            <h2>Finalités du traitement</h2>
            <p>Ces données sont utilisées exclusivement pour :</p>
            <ul>
                <li>Répondre à vos demandes via le formulaire de contact ;</li>
                <li>Traiter les candidatures aux offres d'emploi, de stage et de volontariat ;</li>
                <li>Vous envoyer notre newsletter, si vous y avez souscrit ;</li>
                <li>Traiter les dons effectués via le site.</li>
            </ul>

            <h2>Conservation des données</h2>
            <p>Les données collectées sont conservées pour la durée nécessaire au traitement de votre demande, et au maximum 3 ans à compter du dernier contact, sauf obligation légale contraire.</p>

            <h2>Sécurité</h2>
            <p>ARAILD met en œuvre des mesures techniques appropriées (mots de passe chiffrés, connexions sécurisées, requêtes préparées, protection contre les injections SQL et les attaques CSRF) afin de protéger vos données personnelles contre tout accès non autorisé.</p>

            <h2>Vos droits</h2>
            <p>Conformément à la réglementation applicable en matière de protection des données, vous disposez d'un droit d'accès, de rectification et de suppression de vos données personnelles. Pour exercer ces droits, contactez-nous à <a href="mailto:<?= ORG_EMAIL ?>"><?= ORG_EMAIL ?></a>.</p>

            <h2>Cookies</h2>
            <p>Ce site peut utiliser des cookies techniques nécessaires à son bon fonctionnement (session, préférences de langue). Aucun cookie publicitaire tiers n'est utilisé sans votre consentement préalable.</p>

            <h2>Contact</h2>
            <p>Pour toute question relative à cette politique de confidentialité, contactez ARAILD à <a href="mailto:<?= ORG_EMAIL ?>"><?= ORG_EMAIL ?></a> ou au <?= ORG_PHONE ?>.</p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
