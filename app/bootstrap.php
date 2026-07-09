<?php
/**
 * Amorçage de l'application : constantes, configuration, autoloader.
 * Inclus une seule fois par le contrôleur frontal.
 */

// --- Chemins ---
define('ROOT_PATH', dirname(__DIR__));   // …/miabd_news
define('APP_PATH', __DIR__);             // …/miabd_news/app

// --- URL de base (dynamique) ---
// Fonctionne quel que soit le nom du dossier dans htdocs.
// Ex. : /miabd_news/index.php  ->  BASE_URL = /miabd_news/
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($scriptDir, '/') . '/');

// --- Sessions (messages flash, saisies conservées) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- Configuration + fonctions utilitaires ---
require APP_PATH . '/config/config.php';
require APP_PATH . '/helpers/view.php';

// --- Autoloader : charge automatiquement les classes (core, models, controllers) ---
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $folder) {
        $file = APP_PATH . '/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
