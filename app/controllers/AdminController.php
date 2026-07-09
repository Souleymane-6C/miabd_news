<?php
/**
 * AdminController — espace de gestion (CRUD articles & catégories).
 */
class AdminController extends Controller
{
    /** Tableau de bord : liste des articles et des catégories. */
    public function index(): void
    {
        $articleModel = new Article();
        $categorieModel = new Categorie();

        $this->render('admin/dashboard', [
            'pageTitle'  => 'Administration — MIABD News',
            'articles'   => $articleModel->all(),
            'categories' => $categorieModel->all(),
            'counts'     => $categorieModel->countArticles(),
            'flash'      => getFlash(),
        ]);
    }

    /* ============================ ARTICLES ============================ */

    /** Formulaire de création (sans id) ou d'édition (avec id). */
    public function articleForm(?string $id = null): void
    {
        $article = null;
        if ($id !== null) {
            $article = (new Article())->find((int) $id);
            if ($article === null) {
                $this->redirect('admin');
            }
        }

        [$old, $errors] = takeOld();

        $this->render('admin/article-form', [
            'pageTitle'   => ($article ? 'Modifier' : 'Nouvel') . ' article — MIABD News',
            'article'     => $article,
            'categories'  => (new Categorie())->all(),
            'old'         => $old,
            'errors'      => $errors,
        ]);
    }

    /** Enregistre un article (création si pas d'id, sinon modification). */
    public function articleSave(): void
    {
        $id        = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $titre     = trim($_POST['titre'] ?? '');
        $contenu   = trim($_POST['contenu'] ?? '');
        $categorie = ($_POST['categorie'] ?? '') !== '' ? (int) $_POST['categorie'] : null;
        $isEdit    = $id > 0;

        // Validation
        $errors = [];
        if ($titre === '') {
            $errors[] = 'Le titre est obligatoire.';
        } elseif (mb_strlen($titre) > 255) {
            $errors[] = 'Le titre ne peut pas dépasser 255 caractères.';
        }
        if ($contenu === '') {
            $errors[] = 'Le contenu est obligatoire.';
        }
        if ($categorie !== null && (new Categorie())->find($categorie) === null) {
            $errors[] = 'La catégorie sélectionnée est invalide.';
        }

        if (!empty($errors)) {
            setOld(compact('titre', 'contenu', 'categorie'), $errors);
            $this->redirect('admin/article/' . ($isEdit ? $id . '/modifier' : 'nouveau'));
        }

        $model = new Article();
        if ($isEdit) {
            $model->update($id, $titre, $contenu, $categorie);
            setFlash('success', 'Article modifié avec succès.');
        } else {
            $model->create($titre, $contenu, $categorie);
            setFlash('success', 'Article publié avec succès.');
        }

        $this->redirect('admin');
    }

    /** Supprime un article. */
    public function articleDelete(string $id): void
    {
        $model = new Article();
        if ($model->find((int) $id) !== null) {
            $model->delete((int) $id);
            setFlash('success', 'Article supprimé.');
        }
        $this->redirect('admin');
    }

    /* =========================== CATÉGORIES =========================== */

    /** Ajoute (sans id) ou renomme (avec id) une catégorie. */
    public function categorieSave(): void
    {
        $id      = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $libelle = trim($_POST['libelle'] ?? '');
        $isEdit  = $id > 0;

        if ($libelle === '') {
            setFlash('error', 'Le nom de la catégorie est obligatoire.');
            $this->redirect('admin');
        }
        if (mb_strlen($libelle) > 50) {
            setFlash('error', 'Le nom est trop long (50 caractères max).');
            $this->redirect('admin');
        }

        $model = new Categorie();
        if ($model->existsByLibelle($libelle, $id)) {
            setFlash('error', 'Cette catégorie existe déjà.');
            $this->redirect('admin');
        }

        if ($isEdit) {
            $model->update($id, $libelle);
            setFlash('success', 'Catégorie renommée.');
        } else {
            $model->create($libelle);
            setFlash('success', 'Catégorie ajoutée.');
        }

        $this->redirect('admin');
    }

    /** Supprime une catégorie. */
    public function categorieDelete(string $id): void
    {
        $model = new Categorie();
        if ($model->find((int) $id) !== null) {
            $model->delete((int) $id);
            setFlash('success', 'Catégorie supprimée.');
        }
        $this->redirect('admin');
    }
}
