<?php
/**
 * Page de détail d'un article.
 * Paramètre : ?id=<id>
 */
require_once __DIR__ . '/includes/functions.php';

$basePath = '';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$article = $id ? getArticleById($id) : null;

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Article introuvable — MIABD News';
    require __DIR__ . '/includes/header.php';
    echo '<div class="container"><div class="empty-state">'
       . '<div class="empty-icon">🔍</div>'
       . '<h2>Article introuvable</h2>'
       . '<p>L\'article que vous cherchez n\'existe pas ou a été supprimé.</p>'
       . '<a class="btn btn-primary" href="index.php">Retour à l\'accueil</a>'
       . '</div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

[$color, $bg] = categoryColor($article['categorie_libelle']);
$related = getRelatedArticles(
    $article['categorie'] !== null ? (int) $article['categorie'] : null,
    (int) $article['id']
);

$activeCategory = $article['categorie'] !== null ? (int) $article['categorie'] : null;
$pageTitle = $article['titre'] . ' — MIABD News';

require __DIR__ . '/includes/header.php';
?>

<article class="article" style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
    <div class="article-hero">
        <div class="container container-narrow">
            <nav class="breadcrumb">
                <a href="index.php">Accueil</a>
                <span>/</span>
                <?php if ($article['categorie_libelle']): ?>
                    <a href="index.php?categorie=<?= (int) $article['categorie'] ?>"><?= e($article['categorie_libelle']) ?></a>
                <?php else: ?>
                    <span>Non classé</span>
                <?php endif; ?>
            </nav>

            <span class="card-cat"><?= e($article['categorie_libelle'] ?? 'Non classé') ?></span>
            <h1 class="article-title"><?= e($article['titre']) ?></h1>

            <div class="article-meta">
                <span class="author">
                    <span class="author-avatar"><?= categoryInitial($article['categorie_libelle']) ?></span>
                    Rédaction MIABD
                </span>
                <span class="dot">•</span>
                <span><?= formatDate($article['dateCreation']) ?></span>
                <span class="dot">•</span>
                <span><?= readingTime($article['contenu']) ?> min de lecture</span>
            </div>
        </div>
    </div>

    <div class="article-cover">
        <span class="cover-initial"><?= categoryInitial($article['categorie_libelle']) ?></span>
    </div>

    <div class="container container-narrow">
        <div class="article-content">
            <?php
            // Le contenu est stocké en texte : on respecte les paragraphes.
            $paragraphs = preg_split('/\n\s*\n/', trim($article['contenu']));
            foreach ($paragraphs as $p) {
                echo '<p>' . nl2br(e($p)) . '</p>';
            }
            ?>
        </div>

        <?php if ($article['dateModification'] && $article['dateModification'] !== $article['dateCreation']): ?>
            <p class="article-updated">Mis à jour le <?= formatDate($article['dateModification']) ?></p>
        <?php endif; ?>

        <div class="article-actions">
            <a class="btn btn-ghost" href="index.php<?= $article['categorie'] ? '?categorie=' . (int) $article['categorie'] : '' ?>">← Retour aux articles</a>
            <a class="btn btn-outline" href="admin/article-form.php?id=<?= (int) $article['id'] ?>">✎ Modifier</a>
        </div>
    </div>
</article>

<?php if (!empty($related)): ?>
    <section class="related">
        <div class="container">
            <div class="section-head">
                <h2 class="section-title">À lire aussi</h2>
            </div>
            <div class="cards-grid">
                <?php foreach ($related as $r):
                    [$rColor, $rBg] = categoryColor($r['categorie_libelle']); ?>
                    <a class="card" href="article.php?id=<?= (int) $r['id'] ?>"
                       style="--cat-color: <?= $rColor ?>; --cat-bg: <?= $rBg ?>;">
                        <div class="card-cover">
                            <span class="cover-initial"><?= categoryInitial($r['categorie_libelle']) ?></span>
                        </div>
                        <div class="card-body">
                            <span class="card-cat"><?= e($r['categorie_libelle'] ?? 'Non classé') ?></span>
                            <h3 class="card-title"><?= e($r['titre']) ?></h3>
                            <div class="card-meta">
                                <span><?= formatDate($r['dateCreation']) ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
