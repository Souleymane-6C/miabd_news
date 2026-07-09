<?php
/**
 * Controller — classe mère de tous les contrôleurs.
 * Fournit le rendu des vues (avec layout) et la redirection.
 */
abstract class Controller
{
    /**
     * Rend une vue enveloppée par le layout (header + footer).
     *
     * @param string $view  Chemin de la vue sans extension, ex. 'home/index'.
     * @param array  $data  Variables mises à disposition de la vue.
     */
    protected function render(string $view, array $data = []): void
    {
        // Catégories pour la navigation (présentes sur toutes les pages)
        $navCategories = (new Categorie())->all();

        // Rend les variables du tableau accessibles par leur nom dans la vue
        extract($data, EXTR_SKIP);

        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/' . $view . '.php';
        require APP_PATH . '/views/layouts/footer.php';
    }

    /** Redirige vers un chemin interne (relatif à BASE_URL) puis stoppe. */
    protected function redirect(string $path = ''): void
    {
        header('Location: ' . url($path));
        exit;
    }
}
