<?php
/**
 * Suppression d'une catégorie.
 * Les articles liés ne sont pas supprimés (categorie passe à NULL).
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    if ($id > 0 && getCategorieById($id)) {
        deleteCategorie($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Catégorie supprimée.'];
    }
}

header('Location: index.php');
exit;
