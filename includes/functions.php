<?php
/**
 * Fonctions utilitaires : accès aux données + helpers d'affichage.
 */

require_once __DIR__ . '/../config/database.php';

/* =====================================================================
 *  CATÉGORIES
 * ===================================================================== */

/** Toutes les catégories, triées par libellé. */
function getCategories(): array
{
    return getPDO()->query('SELECT * FROM Categorie ORDER BY libelle ASC')->fetchAll();
}

/** Une catégorie par son id. */
function getCategorieById(int $id): ?array
{
    $stmt = getPDO()->prepare('SELECT * FROM Categorie WHERE id = ?');
    $stmt->execute([$id]);
    $cat = $stmt->fetch();
    return $cat ?: null;
}

/** Nombre d'articles par catégorie (id => nombre). */
function getArticleCountByCategorie(): array
{
    $rows = getPDO()->query(
        'SELECT categorie, COUNT(*) AS n FROM Article GROUP BY categorie'
    )->fetchAll();

    $counts = [];
    foreach ($rows as $r) {
        $counts[(int) $r['categorie']] = (int) $r['n'];
    }
    return $counts;
}

function addCategorie(string $libelle): void
{
    $stmt = getPDO()->prepare('INSERT INTO Categorie (libelle) VALUES (?)');
    $stmt->execute([$libelle]);
}

function updateCategorie(int $id, string $libelle): void
{
    $stmt = getPDO()->prepare('UPDATE Categorie SET libelle = ? WHERE id = ?');
    $stmt->execute([$libelle, $id]);
}

function deleteCategorie(int $id): void
{
    // Grâce à ON DELETE SET NULL, les articles liés ne sont pas supprimés.
    $stmt = getPDO()->prepare('DELETE FROM Categorie WHERE id = ?');
    $stmt->execute([$id]);
}

/* =====================================================================
 *  ARTICLES
 * ===================================================================== */

/**
 * Liste des articles, avec le libellé de la catégorie joint.
 * @param int|null $categorieId  Filtre optionnel par catégorie.
 */
function getArticles(?int $categorieId = null): array
{
    $sql = 'SELECT a.*, c.libelle AS categorie_libelle
            FROM Article a
            LEFT JOIN Categorie c ON a.categorie = c.id';
    $params = [];

    if ($categorieId !== null) {
        $sql .= ' WHERE a.categorie = ?';
        $params[] = $categorieId;
    }

    $sql .= ' ORDER BY a.dateCreation DESC';

    $stmt = getPDO()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Un article avec sa catégorie. */
function getArticleById(int $id): ?array
{
    $stmt = getPDO()->prepare(
        'SELECT a.*, c.libelle AS categorie_libelle
         FROM Article a
         LEFT JOIN Categorie c ON a.categorie = c.id
         WHERE a.id = ?'
    );
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    return $article ?: null;
}

/** Articles de la même catégorie (hors article courant). */
function getRelatedArticles(?int $categorieId, int $excludeId, int $limit = 3): array
{
    if ($categorieId === null) {
        return [];
    }
    $stmt = getPDO()->prepare(
        'SELECT a.*, c.libelle AS categorie_libelle
         FROM Article a
         LEFT JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = ? AND a.id <> ?
         ORDER BY a.dateCreation DESC
         LIMIT ' . (int) $limit
    );
    $stmt->execute([$categorieId, $excludeId]);
    return $stmt->fetchAll();
}

function addArticle(string $titre, string $contenu, ?int $categorie): void
{
    $stmt = getPDO()->prepare(
        'INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)'
    );
    $stmt->execute([$titre, $contenu, $categorie]);
}

function updateArticle(int $id, string $titre, string $contenu, ?int $categorie): void
{
    $stmt = getPDO()->prepare(
        'UPDATE Article SET titre = ?, contenu = ?, categorie = ? WHERE id = ?'
    );
    $stmt->execute([$titre, $contenu, $categorie, $id]);
}

function deleteArticle(int $id): void
{
    $stmt = getPDO()->prepare('DELETE FROM Article WHERE id = ?');
    $stmt->execute([$id]);
}

/* =====================================================================
 *  HELPERS D'AFFICHAGE
 * ===================================================================== */

/** Échappement HTML court. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Extrait de texte (résumé) sans couper un mot. */
function excerpt(string $text, int $length = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text));
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    $cut = mb_substr($text, 0, $length);
    $lastSpace = mb_strrpos($cut, ' ');
    if ($lastSpace !== false) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }
    return $cut . '…';
}

/** Date en français : « 6 février 2026 ». */
function formatDate(?string $datetime): string
{
    if (!$datetime) {
        return '';
    }
    $mois = [
        1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
        'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre',
    ];
    $ts = strtotime($datetime);
    return (int) date('j', $ts) . ' ' . $mois[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

/** Temps de lecture estimé. */
function readingTime(string $text): int
{
    $words = str_word_count(strip_tags($text));
    return max(1, (int) ceil($words / 200));
}

/**
 * Couleur stable dérivée d'un libellé de catégorie.
 * Permet de colorer dynamiquement même les nouvelles catégories.
 * @return array{0:string,1:string}  [couleur, couleur claire de fond]
 */
function categoryColor(?string $libelle): array
{
    $palette = [
        ['#e11d48', '#fff1f2'], // rose/rouge
        ['#0d9488', '#f0fdfa'], // teal
        ['#d97706', '#fffbeb'], // ambre
        ['#4f46e5', '#eef2ff'], // indigo
        ['#16a34a', '#f0fdf4'], // vert
        ['#0284c7', '#f0f9ff'], // bleu
        ['#9333ea', '#faf5ff'], // violet
        ['#db2777', '#fdf2f8'], // magenta
    ];
    if ($libelle === null || $libelle === '') {
        return ['#64748b', '#f1f5f9'];
    }
    $hash = crc32(mb_strtolower($libelle));
    return $palette[$hash % count($palette)];
}

/** Initiale d'une catégorie (pour les vignettes). */
function categoryInitial(?string $libelle): string
{
    return $libelle ? mb_strtoupper(mb_substr($libelle, 0, 1)) : '•';
}
