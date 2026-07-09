<?php
/**
 * Déclaration des routes de l'application.
 * $router est fourni par le contrôleur frontal (index.php).
 *
 * @var Router $router
 */

/* ------------------------- Espace public ------------------------- */
$router->get('',                'HomeController@index');       // accueil : tous les articles
$router->get('categorie/{id}',  'HomeController@categorie');   // articles d'une catégorie
$router->get('article/{id}',    'ArticleController@show');     // détail d'un article

/* ---------------------- Espace d'administration ------------------ */
$router->get('admin',                        'AdminController@index');           // tableau de bord

// Articles (CRUD)
$router->get('admin/article/nouveau',        'AdminController@articleForm');     // formulaire création
$router->get('admin/article/{id}/modifier',  'AdminController@articleForm');     // formulaire édition
$router->post('admin/article/enregistrer',   'AdminController@articleSave');     // création + modification
$router->post('admin/article/{id}/supprimer','AdminController@articleDelete');   // suppression

// Catégories (CRUD)
$router->post('admin/categorie/enregistrer',    'AdminController@categorieSave');   // ajout + renommage
$router->post('admin/categorie/{id}/supprimer', 'AdminController@categorieDelete'); // suppression
