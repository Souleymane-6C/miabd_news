<?php
/**
 * En-tête commun : <head>, barre de navigation avec catégories dynamiques.
 * Variables attendues (optionnelles) :
 *   $pageTitle      : titre de la page
 *   $activeCategory : id de la catégorie active (pour surligner l'onglet)
 *   $activeHome     : true si l'onglet « Accueil » est actif
 */
require_once __DIR__ . '/functions.php';

$navCategories = getCategories();
$pageTitle     = $pageTitle      ?? 'MIABD News — L\'actualité au Sénégal et dans le monde';
$activeCategory = $activeCategory ?? null;
$activeHome     = $activeHome     ?? false;

// Chemin de base (les pages admin sont dans un sous-dossier)
$baseUrl = ($basePath ?? '');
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
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/style.css">
</head>
<body>

<header class="site-header" id="siteHeader">
    <div class="header-inner">
        <a href="<?= $baseUrl ?>index.php" class="brand">
            <span class="brand-mark">M</span>
            <span class="brand-text">MIABD<span class="brand-accent">News</span></span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="<?= $baseUrl ?>index.php" class="nav-link <?= $activeHome ? 'is-active' : '' ?>">Accueil</a>
            <?php foreach ($navCategories as $cat):
                [$color] = categoryColor($cat['libelle']);
                $isActive = ($activeCategory !== null && (int) $activeCategory === (int) $cat['id']);
            ?>
                <a href="<?= $baseUrl ?>index.php?categorie=<?= (int) $cat['id'] ?>"
                   class="nav-link <?= $isActive ? 'is-active' : '' ?>"
                   style="--cat-color: <?= $color ?>">
                    <?= e($cat['libelle']) ?>
                </a>
            <?php endforeach; ?>
            <a href="<?= $baseUrl ?>admin/index.php" class="nav-link nav-admin">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                Gérer
            </a>
        </nav>
    </div>
</header>

<main class="page">
