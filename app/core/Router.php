<?php
/**
 * Router — associe une URL + méthode HTTP à un couple contrôleur/action.
 *
 * Les motifs acceptent des paramètres nommés entre accolades, ex. :
 *   article/{id}   ->   ArticleController::show($id)
 */
class Router
{
    /** @var array<int, array{method:string, pattern:string, handler:string}> */
    private array $routes = [];

    public function get(string $pattern, string $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, string $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'pattern' => trim($pattern, '/'),
            'handler' => $handler,
        ];
    }

    /**
     * Cherche la route correspondante et appelle l'action.
     */
    public function dispatch(string $uri, string $method): void
    {
        $uri = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $regex = $this->toRegex($route['pattern']);
            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches); // retire la correspondance globale

                [$controllerName, $action] = explode('@', $route['handler']);
                $controller = new $controllerName();
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        // Aucune route : page 404
        $this->notFound();
    }

    /** Transforme un motif (avec {param}) en expression régulière. */
    private function toRegex(string $pattern): string
    {
        $regex = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    /** Réponse 404. */
    private function notFound(): void
    {
        http_response_code(404);
        (new ArticleController())->notFound();
    }
}
