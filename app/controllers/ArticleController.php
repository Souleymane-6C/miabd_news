<?php
/**
 * ArticleController — page de détail d'un article + page 404.
 */
class ArticleController extends Controller
{
    /** Détail d'un article. */
    public function show(string $id): void
    {
        $article = (new Article())->find((int) $id);

        if ($article === null) {
            $this->notFound();
            return;
        }

        $categorieId = $article['categorie'] !== null ? (int) $article['categorie'] : null;
        $related = (new Article())->related($categorieId, (int) $article['id']);

        $this->render('article/show', [
            'pageTitle'      => $article['titre'] . ' — MIABD News',
            'activeCategory' => $categorieId,
            'article'        => $article,
            'related'        => $related,
        ]);
    }

    /** Page « article introuvable » (404). */
    public function notFound(): void
    {
        http_response_code(404);
        $this->render('article/not-found', [
            'pageTitle' => 'Page introuvable — MIABD News',
        ]);
    }
}
