<?php
/**
 * Vue : formulaire d'ajout / modification d'un article.
 * Variables : $article (null si création), $categories, $old, $errors.
 */
$isEdit = $article !== null;

// Valeur d'un champ : ancienne saisie > valeur de l'article > défaut
$val = function (string $field, $default = '') use ($old, $article) {
    if (array_key_exists($field, $old)) return $old[$field];
    if ($article && isset($article[$field])) return $article[$field];
    return $default;
};
?>
<div class="container container-narrow">
    <a href="<?= url('admin') ?>" class="back-link">← Retour au tableau de bord</a>

    <div class="form-header">
        <span class="hero-eyebrow"><?= $isEdit ? 'Édition' : 'Création' ?></span>
        <h1 class="admin-title"><?= $isEdit ? 'Modifier l\'article' : 'Rédiger un article' ?></h1>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">
            <?php foreach ($errors as $err): ?>
                <div><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?= url('admin/article/enregistrer') ?>" method="post" class="form-card" novalidate>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
        <?php endif; ?>

        <div class="field">
            <label for="titre">Titre de l'article</label>
            <input type="text" id="titre" name="titre" maxlength="255"
                   value="<?= e($val('titre')) ?>" placeholder="Un titre accrocheur…" required>
        </div>

        <div class="field">
            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie">
                <option value="">— Non classé —</option>
                <?php foreach ($categories as $c):
                    $selected = ((string) $val('categorie') === (string) $c['id']) ? 'selected' : ''; ?>
                    <option value="<?= (int) $c['id'] ?>" <?= $selected ?>><?= e($c['libelle']) ?></option>
                <?php endforeach; ?>
            </select>
            <p class="field-hint">Astuce : gérez les catégories depuis le tableau de bord.</p>
        </div>

        <div class="field">
            <label for="contenu">Contenu</label>
            <textarea id="contenu" name="contenu" rows="14"
                      placeholder="Rédigez votre article… (laissez une ligne vide entre les paragraphes)" required><?= e($val('contenu')) ?></textarea>
        </div>

        <div class="form-actions">
            <a href="<?= url('admin') ?>" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? '✓ Enregistrer les modifications' : '✓ Publier l\'article' ?>
            </button>
        </div>
    </form>
</div>
