<?php
/**
 * En-tête commun à toutes les pages publiques.
 * Variables attendues (optionnelles) avant inclusion :
 *   $pageTitle, $metaDescription, $ogImage, $bodyClass, $activeMenu
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/../config/config.php';
}
require_once __DIR__ . '/functions.php';

$pageTitle       = $pageTitle ?? 'ARAILD — Action pour la Recherche et l\'Appui aux Initiatives Locales de Développement';
$metaDescription = $metaDescription ?? "ARAILD est une ONG camerounaise qui œuvre pour l'autonomisation économique, la santé communautaire, la résilience écologique et la gouvernance locale participative.";
$ogImage         = $ogImage ?? SITE_URL . '/assets/images/og-cover.jpg';
$bodyClass       = $bodyClass ?? '';
$activeMenu      = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= e(current_url()) ?>">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="ARAILD">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($metaDescription) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:url" content="<?= e(current_url()) ?>">
<meta property="og:locale" content="fr_FR">
<meta name="twitter:card" content="summary_large_image">

<!-- Favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon-16.png">
<link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">

<!-- Polices -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">

<!-- Styles -->
<link rel="stylesheet" href="/assets/css/style.css">

<!-- Schema.org -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NGO",
  "name": "ARAILD",
  "alternateName": "Action pour la Recherche et l'Appui aux Initiatives Locales de Développement",
  "url": "<?= SITE_URL ?>",
  "logo": "<?= SITE_URL ?>/assets/images/logo.png",
  "email": "<?= ORG_EMAIL ?>",
  "telephone": "<?= ORG_PHONE ?>",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "<?= ORG_ADDRESS ?>",
    "addressLocality": "Bafoussam",
    "addressCountry": "CM"
  },
  "sameAs": ["<?= SOCIAL_FACEBOOK ?>", "<?= SOCIAL_LINKEDIN ?>", "<?= SOCIAL_INSTAGRAM ?>", "<?= SOCIAL_YOUTUBE ?>"]
}
</script>
</head>
<body class="<?= e($bodyClass) ?>">
<a href="#main-content" class="skip-link">Aller au contenu principal</a>

<header class="site-header" id="siteHeader">
    <div class="container navbar">
        <a href="/index.php" class="brand" aria-label="ARAILD — Accueil">
            <img src="/assets/images/logo.png" alt="Logo ARAILD">
        </a>

        <nav aria-label="Navigation principale">
            <ul class="nav-menu" id="navMenu">
                <li class="<?= $activeMenu === 'accueil' ? 'active' : '' ?>"><a href="/index.php">Accueil</a></li>
                <li class="has-dropdown <?= $activeMenu === 'apropos' ? 'active' : '' ?>">
                    <a href="/a-propos.php">À propos <i class="fa-solid fa-chevron-down" style="font-size:.7em"></i></a>
                    <ul class="dropdown">
                        <li><a href="/a-propos.php">Qui sommes-nous ?</a></li>
                        <li><a href="/notre-histoire.php">Notre histoire</a></li>
                        <li><a href="/notre-mission-vision.php">Mission &amp; Vision</a></li>
                        <li><a href="/nos-valeurs.php">Nos valeurs</a></li>
                        <li><a href="/notre-equipe.php">Notre équipe</a></li>
                        <li><a href="/notre-gouvernance.php">Notre gouvernance</a></li>
                        <li><a href="/nos-partenaires.php">Nos partenaires</a></li>
                    </ul>
                </li>
                <li class="has-dropdown <?= $activeMenu === 'programmes' ? 'active' : '' ?>">
                    <a href="/programmes.php">Nos Programmes <i class="fa-solid fa-chevron-down" style="font-size:.7em"></i></a>
                    <ul class="dropdown">
                        <li><a href="/programme-detail.php?slug=autonomisation-economique">Autonomisation économique</a></li>
                        <li><a href="/programme-detail.php?slug=sante-communautaire">Santé communautaire</a></li>
                        <li><a href="/programme-detail.php?slug=resilience-ecologique">Résilience écologique</a></li>
                        <li><a href="/programme-detail.php?slug=gouvernance-locale">Gouvernance locale</a></li>
                    </ul>
                </li>
                <li class="<?= $activeMenu === 'publications' ? 'active' : '' ?>"><a href="/publications.php">Nos Publications</a></li>
                <li class="<?= $activeMenu === 'actualites' ? 'active' : '' ?>"><a href="/actualites.php">Actualités</a></li>
                <li class="<?= $activeMenu === 'carrieres' ? 'active' : '' ?>"><a href="/carrieres.php">Carrières</a></li>
                <li class="<?= $activeMenu === 'contact' ? 'active' : '' ?>"><a href="/contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="nav-actions">
            <a href="/faire-un-don.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-heart"></i> Faire un Don</a>
            <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="navMenu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

<main id="main-content">
<?php $flash = get_flash(); if ($flash): ?>
<div class="container" style="padding-top:calc(var(--header-height) + 24px)">
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
</div>
<?php endif; ?>
