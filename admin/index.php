<?php
/**
 * Tableau de bord d'administration.
 * Liste les articles et les catégories avec les actions CRUD.
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

$basePath = '../';

$articles = getArticles();
$categories = getCategories();
$counts = getArticleCountByCategorie();

// Message flash (succès/erreur après une action)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pageTitle = 'Administration — MIABD News';
require __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="admin-header">
        <div>
            <span class="hero-eyebrow">Espace de gestion</span>
            <h1 class="admin-title">Tableau de bord</h1>
        </div>
        <a href="article-form.php" class="btn btn-primary">＋ Nouvel article</a>
    </div>

    <?php if ($flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>" id="flash">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>

    <div class="stats-row">
        <div class="stat-card">
            <span class="stat-num"><?= count($articles) ?></span>
            <span class="stat-label">Articles</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= count($categories) ?></span>
            <span class="stat-label">Catégories</span>
        </div>
    </div>

    <!-- ============ ARTICLES ============ -->
    <section class="admin-section">
        <div class="section-head">
            <h2 class="section-title">Articles</h2>
            <a href="article-form.php" class="btn btn-sm btn-outline">＋ Ajouter</a>
        </div>

        <?php if (empty($articles)): ?>
            <p class="muted">Aucun article. Cliquez sur « Nouvel article » pour commencer.</p>
        <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $a):
                        [$color, $bg] = categoryColor($a['categorie_libelle']); ?>
                        <tr>
                            <td>
                                <a href="../article.php?id=<?= (int) $a['id'] ?>" class="row-title"><?= e($a['titre']) ?></a>
                            </td>
                            <td>
                                <span class="tag" style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
                                    <?= e($a['categorie_libelle'] ?? 'Non classé') ?>
                                </span>
                            </td>
                            <td class="muted nowrap"><?= formatDate($a['dateCreation']) ?></td>
                            <td class="col-actions">
                                <a href="article-form.php?id=<?= (int) $a['id'] ?>" class="btn-icon" title="Modifier">✎</a>
                                <form action="article-delete.php" method="post" class="inline-form"
                                      onsubmit="return confirm('Supprimer définitivement cet article ?');">
                                    <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                    <button type="submit" class="btn-icon btn-icon-danger" title="Supprimer">🗑</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

    <!-- ============ CATÉGORIES ============ -->
    <section class="admin-section">
        <div class="section-head">
            <h2 class="section-title">Catégories</h2>
        </div>

        <div class="cat-manager">
            <!-- Formulaire d'ajout -->
            <form action="categorie-save.php" method="post" class="cat-add-form">
                <input type="text" name="libelle" placeholder="Nom de la nouvelle catégorie"
                       maxlength="50" required>
                <button type="submit" class="btn btn-primary">＋ Ajouter</button>
            </form>

            <ul class="cat-list">
                <?php foreach ($categories as $c):
                    [$color, $bg] = categoryColor($c['libelle']);
                    $nb = $counts[(int) $c['id']] ?? 0; ?>
                    <li class="cat-item" style="--cat-color: <?= $color ?>; --cat-bg: <?= $bg ?>;">
                        <!-- Affichage -->
                        <div class="cat-view">
                            <span class="cat-dot"></span>
                            <span class="cat-name"><?= e($c['libelle']) ?></span>
                            <span class="cat-count"><?= $nb ?> article<?= $nb > 1 ? 's' : '' ?></span>
                            <div class="cat-actions">
                                <button type="button" class="btn-icon" title="Renommer"
                                        onclick="toggleCatEdit(<?= (int) $c['id'] ?>)">✎</button>
                                <form action="categorie-delete.php" method="post" class="inline-form"
                                      onsubmit="return confirm('Supprimer la catégorie « <?= e($c['libelle']) ?> » ? Les articles liés ne seront pas supprimés.');">
                                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                    <button type="submit" class="btn-icon btn-icon-danger" title="Supprimer">🗑</button>
                                </form>
                            </div>
                        </div>
                        <!-- Edition inline -->
                        <form action="categorie-save.php" method="post" class="cat-edit" id="cat-edit-<?= (int) $c['id'] ?>" hidden>
                            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                            <input type="text" name="libelle" value="<?= e($c['libelle']) ?>" maxlength="50" required>
                            <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                            <button type="button" class="btn btn-sm btn-ghost" onclick="toggleCatEdit(<?= (int) $c['id'] ?>)">Annuler</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
