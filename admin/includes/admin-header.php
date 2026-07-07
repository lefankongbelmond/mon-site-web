<?php
/**
 * En-tête commun du back-office (sidebar + topbar).
 * Variables attendues : $adminPageTitle, $activeAdminMenu
 * Nécessite que config.php, db.php, auth.php, csrf.php, functions.php soient déjà chargés.
 */
auth_require();

$adminPageTitle = $adminPageTitle ?? 'Tableau de bord';
$activeAdminMenu = $activeAdminMenu ?? '';

$menuItems = [
    'dashboard'   => ['icon' => 'fa-gauge-high', 'label' => 'Tableau de bord', 'href' => 'index.php'],
    'articles'    => ['icon' => 'fa-newspaper', 'label' => 'Articles / Actualités', 'href' => 'articles.php'],
    'documents'   => ['icon' => 'fa-file-pdf', 'label' => 'Documents', 'href' => 'documents.php'],
    'gallery'     => ['icon' => 'fa-images', 'label' => 'Galerie photos', 'href' => 'gallery.php'],
    'jobs'        => ['icon' => 'fa-briefcase', 'label' => "Offres d'emploi", 'href' => 'jobs.php'],
    'applications'=> ['icon' => 'fa-file-lines', 'label' => 'Candidatures', 'href' => 'applications.php'],
    'volunteers'  => ['icon' => 'fa-hand-holding-heart', 'label' => 'Volontaires', 'href' => 'volunteers.php'],
    'contacts'    => ['icon' => 'fa-envelope-open-text', 'label' => 'Messages de contact', 'href' => 'contacts.php'],
    'newsletter'  => ['icon' => 'fa-paper-plane', 'label' => 'Newsletter', 'href' => 'newsletter.php'],
    'partners'    => ['icon' => 'fa-handshake', 'label' => 'Partenaires', 'href' => 'partners.php'],
    'users'       => ['icon' => 'fa-user-shield', 'label' => 'Utilisateurs', 'href' => 'users.php'],
    'settings'    => ['icon' => 'fa-gear', 'label' => 'Paramètres', 'href' => 'settings.php'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($adminPageTitle) ?> — Administration ARAILD</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/assets/css/admin.css">
<link rel="icon" type="image/png" href="/assets/images/favicon-32.png">
</head>
<body class="admin-body">
<div class="admin-wrapper">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <img src="/assets/images/logo.png" alt="ARAILD">
            <span>Administration</span>
        </div>
        <ul class="admin-nav">
            <?php foreach ($menuItems as $key => $item): ?>
            <li class="<?= $activeAdminMenu === $key ? 'active' : '' ?>">
                <a href="<?= e($item['href']) ?>"><i class="fa-solid <?= e($item['icon']) ?>"></i> <?= e($item['label']) ?></a>
            </li>
            <?php endforeach; ?>
            <li style="margin-top:10px;border-top:1px solid rgba(255,255,255,.08);padding-top:10px">
                <a href="/index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Voir le site</a>
                <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </li>
        </ul>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center;gap:14px">
                <button id="sidebarToggle" class="nav-toggle" style="display:none" aria-label="Ouvrir le menu"><span></span><span></span><span></span></button>
                <h1><?= e($adminPageTitle) ?></h1>
            </div>
            <div class="admin-user">
                <span><?= e(current_admin_name()) ?> <span class="badge badge-green" style="margin-left:6px"><?= e(current_admin_role()) ?></span></span>
                <div class="avatar"><?= e(mb_strtoupper(mb_substr(current_admin_name(), 0, 1))) ?></div>
            </div>
        </header>
        <div class="admin-content">
        <?php $flash = get_flash(); if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
