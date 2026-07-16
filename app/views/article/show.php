<?php
/**
 * Vue : détail d'un article.
 * Variables : $article, $related.
 */
if (!isset($article) || !is_array($article)) {
    $article = [
        'categorie_libelle' => null,
        'categorie' => null,
        'titre' => '',
        'dateCreation' => null,
        'contenu' => '',
        'dateModification' => null,
        'id' => null,
    ];
}
[$color, $bg] = categoryColor($article['categorie_libelle']);
?>
<article class="article" style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
    <div class="article-hero">
        <div class="container container-narrow">
            <nav class="breadcrumb">
                <a href="<?= url() ?>">Accueil</a>
                <span>/</span>
                <?php if ($article['categorie_libelle']): ?>
                    <a href="<?= url('categorie/' . (int) $article['categorie']) ?>"><?= e($article['categorie_libelle']) ?></a>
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
            <a class="btn btn-ghost" href="<?= $article['categorie'] ? url('categorie/' . (int) $article['categorie']) : url() ?>">← Retour aux articles</a>
            <a class="btn btn-outline" href="<?= url('admin/article/' . (int) $article['id'] . '/modifier') ?>">✎ Modifier</a>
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
                    <a class="card" href="<?= url('article/' . (int) $r['id']) ?>"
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
