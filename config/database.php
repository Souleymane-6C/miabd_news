<?php
/**
 * Connexion à la base de données MySQL (via PDO).
 *
 * Par défaut on se connecte avec l'utilisateur root sans mot de passe,
 * ce qui correspond à la configuration standard de XAMPP et garantit
 * que l'application fonctionne immédiatement.
 *
 * Si vous préférez utiliser l'utilisateur dédié créé dans le script SQL
 * (MIABD_user / passer), modifiez DB_USER et DB_PASS ci-dessous.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'MIABD_news');
define('DB_USER', 'root');   // ou 'MIABD_user'
define('DB_PASS', '');       // ou 'passer'
define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une instance PDO unique (singleton).
 *
 * @return PDO
 */
function getPDO(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            die(
                '<div style="font-family:sans-serif;max-width:600px;margin:80px auto;padding:24px;'
                . 'border:1px solid #e2001a;border-radius:12px;background:#fff5f5;color:#333">'
                . '<h2 style="color:#e2001a;margin-top:0">Connexion à la base impossible</h2>'
                . '<p>Vérifiez que <strong>MySQL est démarré dans XAMPP</strong> et que la base '
                . '<code>MIABD_news</code> a bien été importée.</p>'
                . '<p style="color:#888;font-size:13px">Détail : ' . htmlspecialchars($e->getMessage()) . '</p>'
                . '</div>'
            );
        }
    }

    return $pdo;
}
