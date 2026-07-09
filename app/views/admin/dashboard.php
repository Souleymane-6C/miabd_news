<?php
/**
 * Vue : tableau de bord d'administration.
 * Variables : $articles, $categories, $counts, $flash.
 */
?>
<div class="container">
    <div class="admin-header">
        <div>
            <span class="hero-eyebrow">Espace de gestion</span>
            <h1 class="admin-title">Tableau de bord</h1>
        </div>
        <a href="<?= url('admin/article/nouveau') ?>" class="btn btn-primary">＋ Nouvel article</a>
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
            <a href="<?= url('admin/article/nouveau') ?>" class="btn btn-sm btn-outline">＋ Ajouter</a>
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
                                <a href="<?= url('article/' . (int) $a['id']) ?>" class="row-title"><?= e($a['titre']) ?></a>
                            </td>
                            <td>
                                <span class="tag" style="--cat-color: <?= $color ?>;">
                                    <?= e($a['categorie_libelle'] ?? 'Non classé') ?>
                                </span>
                            </td>
                            <td class="muted nowrap"><?= formatDate($a['dateCreation']) ?></td>
                            <td class="col-actions">
                                <a href="<?= url('admin/article/' . (int) $a['id'] . '/modifier') ?>" class="btn-icon" title="Modifier">✎</a>
                                <form action="<?= url('admin/article/' . (int) $a['id'] . '/supprimer') ?>" method="post" class="inline-form"
                                      onsubmit="return confirm('Supprimer définitivement cet article ?');">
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
            <form action="<?= url('admin/categorie/enregistrer') ?>" method="post" class="cat-add-form">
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
                                <form action="<?= url('admin/categorie/' . (int) $c['id'] . '/supprimer') ?>" method="post" class="inline-form"
                                      onsubmit="return confirm('Supprimer la catégorie « <?= e($c['libelle']) ?> » ? Les articles liés ne seront pas supprimés.');">
                                    <button type="submit" class="btn-icon btn-icon-danger" title="Supprimer">🗑</button>
                                </form>
                            </div>
                        </div>
                        <!-- Édition inline -->
                        <form action="<?= url('admin/categorie/enregistrer') ?>" method="post" class="cat-edit" id="cat-edit-<?= (int) $c['id'] ?>" hidden>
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
