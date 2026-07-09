<?php
/**
 * Layout — en-tête commun (<head> + navigation dynamique).
 * Variables optionnelles : $pageTitle, $activeHome, $activeCategory.
 * $navCategories est fourni par Controller::render().
 */
$pageTitle      = $pageTitle      ?? 'MIABD News — L\'actualité au Sénégal et dans le monde';
$activeHome     = $activeHome     ?? false;
$activeCategory = $activeCategory ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="MIABD News, votre source d'actualités au Sénégal et dans le monde : sport, santé, éducation, politique, économie.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700;9..144,900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<header class="site-header" id="siteHeader">
    <div class="header-inner">
        <a href="<?= url() ?>" class="brand">
            <span class="brand-mark">M</span>
            <span class="brand-text">MIABD<span class="brand-accent">News</span></span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= url() ?>" class="nav-link <?= $activeHome ? 'is-active' : '' ?>">Accueil</a>
            <?php foreach ($navCategories as $cat):
                [$color] = categoryColor($cat['libelle']);
                $isActive = ($activeCategory !== null && (int) $activeCategory === (int) $cat['id']);
            ?>
                <a href="<?= url('categorie/' . (int) $cat['id']) ?>"
                   class="nav-link <?= $isActive ? 'is-active' : '' ?>"
                   style="--cat-color: <?= $color ?>">
                    <?= e($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
            <a href="<?= url('admin') ?>" class="nav-link nav-admin">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                Gérer
            </a>
        </nav>
    </div>
</header>

<main class="page">
