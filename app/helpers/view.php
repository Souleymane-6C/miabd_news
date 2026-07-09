<?php
/**
 * Fonctions utilitaires globales : génération d'URL, échappement,
 * mise en forme, messages flash. Utilisées principalement par les vues.
 */

/* =====================================================================
 *  URL & NAVIGATION
 * ===================================================================== */

/** Construit une URL absolue interne à partir de BASE_URL. */
function url(string $path = ''): string
{
    return BASE_URL . ltrim($path, '/');
}

/** URL vers un fichier d'assets (css, js…). */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/* =====================================================================
 *  ÉCHAPPEMENT & TEXTE
 * ===================================================================== */

/** Échappement HTML. */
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

/** Temps de lecture estimé (en minutes). */
function readingTime(string $text): int
{
    $words = str_word_count(strip_tags($text));
    return max(1, (int) ceil($words / 200));
}

/* =====================================================================
 *  COULEURS DE CATÉGORIE (dynamiques)
 * ===================================================================== */

/**
 * Couleur stable dérivée d'un libellé de catégorie.
 * @return array{0:string,1:string}  [couleur, fond clair]
 */
function categoryColor(?string $libelle): array
{
    $palette = [
        ['#e11d48', '#fff1f2'],
        ['#0d9488', '#f0fdfa'],
        ['#d97706', '#fffbeb'],
        ['#4f46e5', '#eef2ff'],
        ['#16a34a', '#f0fdf4'],
        ['#0284c7', '#f0f9ff'],
        ['#9333ea', '#faf5ff'],
        ['#db2777', '#fdf2f8'],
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

/* =====================================================================
 *  MESSAGES FLASH & SAISIES CONSERVÉES (formulaires)
 * ===================================================================== */

/** Enregistre un message flash affiché à la prochaine page. */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/** Récupère (et efface) le message flash courant. */
function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Conserve les saisies d'un formulaire en cas d'erreur de validation. */
function setOld(array $data, array $errors): void
{
    $_SESSION['old'] = $data;
    $_SESSION['errors'] = $errors;
}

/** Récupère (et efface) les saisies conservées. */
function takeOld(): array
{
    $old = $_SESSION['old'] ?? [];
    $errors = $_SESSION['errors'] ?? [];
    unset($_SESSION['old'], $_SESSION['errors']);
    return [$old, $errors];
}
