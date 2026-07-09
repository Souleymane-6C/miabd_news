<?php
/**
 * =====================================================================
 *  MIABD News — Contrôleur frontal (Front Controller)
 * =====================================================================
 *  Point d'entrée UNIQUE de l'application (architecture MVC).
 *  Toutes les requêtes sont réécrites vers ce fichier par .htaccess,
 *  puis distribuées au bon contrôleur par le routeur.
 */

require __DIR__ . '/app/bootstrap.php';

// Le routeur et les routes
$router = new Router();
require APP_PATH . '/routes.php';

// URL demandée (fournie par la réécriture .htaccess : index.php?url=...)
$url = $_GET['url'] ?? '';

// On distribue la requête au bon contrôleur / action
$router->dispatch($url, $_SERVER['REQUEST_METHOD']);
