<?php
/**
 * Vue : accueil / liste des articles (globale ou par catégorie).
 * Variables : $categorie, $articles, $featured, $rest.
 */
?>
<?php if ($categorie): ?>
    <?php [$catColor, $catBg] = categoryColor($categorie['libelle']); ?>
    <section class="section-hero" style="--cat-color: <?= $catColor ?>; --cat-bg: <?= $catBg ?>;">
        <div class="container">
            <a href="<?= url() ?>" class="back-link">← Toutes les actualités</a>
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
            <p class="home-lead">Sport, santé, éducation, politique et économie — les faits qui comptent, au Sénégal et dans le monde.</p>
        </div>
    </section>
<?php endif; ?>

<div class="container">

    <?php if (empty($articles)): ?>
        <div class="empty-state">
            <div class="empty-icon">📰</div>
            <h2>Aucun article pour le moment</h2>
            <p>Cette rubrique est encore vide. Revenez bientôt !</p>
            <a class="btn btn-primary" href="<?= url('admin/article/nouveau') ?>">Rédiger un article</a>
        </div>
    <?php else: ?>

        <?php if ($featured):
            [$fColor, $fBg] = categoryColor($featured['categorie_libelle']); ?>
            <a class="featured-card" href="<?= url('article/' . (int) $featured['id']) ?>"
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
            <?php foreach ($rest as $item):
                [$color, $bg] = categoryColor($item['categorie_libelle']); ?>
                <a class="card" href="<?= url('article/' . (int) $item['id']) ?>"
                   style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
                    <div class="card-cover">
                        <span class="cover-initial"><?= categoryInitial($item['categorie_libelle']) ?></span>
                    </div>
                    <div class="card-body">
                        <span class="card-cat"><?= e($item['categorie_libelle'] ?? 'Non classé') ?></span>
                        <h3 class="card-title"><?= e($item['titre']) ?></h3>
                        <p class="card-excerpt"><?= e(excerpt($item['contenu'], 120)) ?></p>
                        <div class="card-meta">
                            <span><?= formatDate($item['dateCreation']) ?></span>
                            <span class="dot">•</span>
                            <span><?= readingTime($item['contenu']) ?> min</span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>
