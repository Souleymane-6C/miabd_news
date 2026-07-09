<?php
/**
 * HomeController — page d'accueil et filtrage par catégorie.
 */
class HomeController extends Controller
{
    /** Accueil : tous les articles, toutes catégories. */
    public function index(): void
    {
        $articles = (new Article())->all();

        // Article « à la une » = le plus récent
        $featured = null;
        $rest = $articles;
        if (!empty($articles)) {
            $featured = $articles[0];
            $rest = array_slice($articles, 1);
        }

        $this->render('home/index', [
            'pageTitle'  => 'MIABD News — L\'actualité au Sénégal et dans le monde',
            'activeHome' => true,
            'categorie'  => null,
            'articles'   => $articles,
            'featured'   => $featured,
            'rest'       => $rest,
        ]);
    }

    /** Articles d'une catégorie précise (onglet dynamique). */
    public function categorie(string $id): void
    {
        $categorie = (new Categorie())->find((int) $id);
        if ($categorie === null) {
            $this->redirect(); // catégorie inconnue -> accueil
        }

        $articles = (new Article())->all((int) $id);

        $this->render('home/index', [
            'pageTitle'      => $categorie['libelle'] . ' — MIABD News',
            'activeCategory' => (int) $id,
            'categorie'      => $categorie,
            'articles'       => $articles,
            'featured'       => null,
            'rest'           => $articles,
        ]);
    }
}
