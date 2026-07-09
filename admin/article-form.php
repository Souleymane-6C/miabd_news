<?php
/**
 * Formulaire d'ajout / modification d'un article.
 *  - Sans id : création.
 *  - Avec ?id=<id> : modification.
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

$basePath = '../';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isEdit = $id > 0;
$article = $isEdit ? getArticleById($id) : null;

if ($isEdit && !$article) {
    header('Location: index.php');
    exit;
}

$categories = getCategories();

// Valeurs d'anciennes saisies (si erreur de validation)
$old = $_SESSION['old'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);

$val = function (string $field, $default = '') use ($old, $article) {
    if ($old && isset($old[$field])) return $old[$field];
    if ($article && isset($article[$field])) return $article[$field];
    return $default;
};

$pageTitle = ($isEdit ? 'Modifier' : 'Nouvel') . ' article — MGLSI News';
require __DIR__ . '/../includes/header.php';
?>

<div class="container container-narrow">
    <a href="index.php" class="back-link">← Retour au tableau de bord</a>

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

    <form action="article-save.php" method="post" class="form-card" novalidate>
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
            <a href="index.php" class="btn btn-ghost">Annuler</a>
            <button type="submit" class="btn btn-primary">
                <?= $isEdit ? '✓ Enregistrer les modifications' : '✓ Publier l\'article' ?>
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
