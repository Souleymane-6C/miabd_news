<?php
/**
 * Suppression d'un article.
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];
    if ($id > 0 && getArticleById($id)) {
        deleteArticle($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Article supprimé.'];
    }
}

header('Location: index.php');
exit;
