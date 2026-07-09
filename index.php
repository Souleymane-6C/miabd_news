<?php
/**
 * Page d'accueil.
 *  - Sans paramètre         : tous les articles, toutes catégories.
 *  - Avec ?categorie=<id>   : articles d'une catégorie précise.
 */
require_once __DIR__ . '/includes/functions.php';

$basePath = '';

// Catégorie sélectionnée (onglet dynamique)
$categorieId = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;
$categorie   = $categorieId ? getCategorieById($categorieId) : null;

// Si l'id de catégorie est invalide, on revient à l'accueil
if ($categorieId !== null && $categorie === null) {
    header('Location: index.php');
    exit;
}

$articles = getArticles($categorieId);
$counts   = getArticleCountByCategorie();

$activeHome     = ($categorieId === null);
$activeCategory = $categorieId;
$pageTitle = $categorie
    ? $categorie['libelle'] . ' — MIABD News'
    : 'MIABD News — L\'actualité au Sénégal et dans le monde';

require __DIR__ . '/includes/header.php';

// Article vedette (le plus récent) uniquement sur l'accueil globale
$featured = null;
$rest = $articles;
if ($categorieId === null && count($articles) > 0) {
    $featured = $articles[0];
    $rest = array_slice($articles, 1);
}
?>

<?php if ($categorie): ?>
    <?php [$catColor, $catBg] = categoryColor($categorie['libelle']); ?>
    <section class="section-hero" style="--cat-color: <?= $catColor ?>; --cat-bg: <?= $catBg ?>;">
        <div class="container">
            <a href="index.php" class="back-link">← Toutes les actualités</a>
            <span class="hero-eyebrow">Catégorie</span>
            <h1 class="hero-heading"><?= e($categorie['libelle']) ?></h1>
            <p class="hero-sub"><?= count($articles) ?> article<?= count($articles) > 1 ? 's' : '' ?> dans cette rubrique</p>
        </div>
    </section>
<?php else: ?>
    <section class="home-intro">
        <div class="container">
            <span class="hero-eyebrow">Édition du <?= formatDate(date('Y-m-d')) ?></span>
            <h1 class="home-title">Toute l'actualité,<br><em>au même endroit.</em></h1>
            <p class="home-lead">Sport, santé, éducation, politique et économie,  les faits qui comptent, au Sénégal et dans le monde.</p>
        </div>
    </section>
<?php endif; ?>

<div class="container">

    <?php if (empty($articles)): ?>
        <div class="empty-state">
            <div class="empty-icon">📰</div>
            <h2>Aucun article pour le moment</h2>
            <p>Cette rubrique est encore vide. Revenez bientôt !</p>
            <a class="btn btn-primary" href="admin/article-form.php">Rédiger un article</a>
        </div>
    <?php else: ?>

        <?php if ($featured):
            [$fColor, $fBg] = categoryColor($featured['categorie_libelle']); ?>
            <a class="featured-card" href="article.php?id=<?= (int) $featured['id'] ?>"
               style="--cat-color: <?= $fColor ?>; --cat-bg: <?= $fBg ?>;">
                <div class="featured-cover">
                    <span class="cover-initial"><?= categoryInitial($featured['categorie_libelle']) ?></span>
                    <span class="featured-badge">À la une</span>
                </div>
                <div class="featured-body">
                    <span class="card-cat"><?= e($featured['categorie_libelle'] ?? 'Non classé') ?></span>
                    <h2 class="featured-title"><?= e($featured['titre']) ?></h2>
                    <p class="featured-excerpt"><?= e(excerpt($featured['contenu'], 220)) ?></p>
                    <div class="card-meta">
                        <span><?= formatDate($featured['dateCreation']) ?></span>
                        <span class="dot">•</span>
                        <span><?= readingTime($featured['contenu']) ?> min de lecture</span>
                    </div>
                </div>
            </a>
        <?php endif; ?>

        <div class="section-head">
            <h2 class="section-title"><?= $categorie ? 'Les articles' : 'Dernières actualités' ?></h2>
            <span class="section-count"><?= count($rest) ?> article<?= count($rest) > 1 ? 's' : '' ?></span>
        </div>

        <div class="cards-grid">
            <?php foreach ($rest as $article):
                [$color, $bg] = categoryColor($article['categorie_libelle']); ?>
                <a class="card" href="article.php?id=<?= (int) $article['id'] ?>"
                   style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
                    <div class="card-cover">
                        <span class="cover-initial"><?= categoryInitial($article['categorie_libelle']) ?></span>
                    </div>
                    <div class="card-body">
                        <span class="card-cat"><?= e($article['categorie_libelle'] ?? 'Non classé') ?></span>
                        <h3 class="card-title"><?= e($article['titre']) ?></h3>
                        <p class="card-excerpt"><?= e(excerpt($article['contenu'], 120)) ?></p>
                        <div class="card-meta">
                            <span><?= formatDate($article['dateCreation']) ?></span>
                            <span class="dot">•</span>
                            <span><?= readingTime($article['contenu']) ?> min</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
