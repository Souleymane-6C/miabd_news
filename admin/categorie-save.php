<?php
/**
 * Traitement des catégories (ajout ou renommage).
 *  - Sans id : ajout.
 *  - Avec id : modification.
 */
require_once __DIR__ . '/../includes/functions.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id      = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$libelle = trim($_POST['libelle'] ?? '');
$isEdit  = $id > 0;

if ($libelle === '') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Le nom de la catégorie est obligatoire.'];
    header('Location: index.php');
    exit;
}
if (mb_strlen($libelle) > 50) {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Le nom est trop long (50 caractères max).'];
    header('Location: index.php');
    exit;
}

// Doublon ?
foreach (getCategories() as $c) {
    if (mb_strtolower($c['libelle']) === mb_strtolower($libelle) && (int) $c['id'] !== $id) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Cette catégorie existe déjà.'];
        header('Location: index.php');
        exit;
    }
}

if ($isEdit) {
    updateCategorie($id, $libelle);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Catégorie renommée.'];
} else {
    addCategorie($libelle);
    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Catégorie ajoutée.'];
}

header('Location: index.php');
exit;
