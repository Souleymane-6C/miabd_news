<?php
/**
 * Traitement du formulaire d'article (création ou modification).
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id        = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$titre     = trim($_POST['titre'] ?? '');
$contenu   = trim($_POST['contenu'] ?? '');
$categorie = ($_POST['categorie'] ?? '') !== '' ? (int) $_POST['categorie'] : null;
$isEdit    = $id > 0;

// --- Validation ---
$errors = [];
if ($titre === '') {
    $errors[] = 'Le titre est obligatoire.';
} elseif (mb_strlen($titre) > 255) {
    $errors[] = 'Le titre ne peut pas dépasser 255 caractères.';
}
if ($contenu === '') {
    $errors[] = 'Le contenu est obligatoire.';
}
if ($categorie !== null && getCategorieById($categorie) === null) {
    $errors[] = 'La catégorie sélectionnée est invalide.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['titre' => $titre, 'contenu' => $contenu, 'categorie' => $categorie];
    header('Location: article-form.php' . ($isEdit ? '?id=' . $id : ''));
    exit;
}

// --- Enregistrement ---
if ($isEdit) {
    updateArticle($id, $titre, $contenu, $categorie);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Article modifié avec succès.'];
} else {
    addArticle($titre, $contenu, $categorie);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Article publié avec succès.'];
}

header('Location: index.php');
exit;
