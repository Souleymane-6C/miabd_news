<?php
/**
 * Database — fournit une connexion PDO unique (patron Singleton).
 * Couche d'accès bas niveau utilisée par les modèles.
 */
class Database
{
    private static ?PDO $pdo = null;

    /** Retourne l'instance PDO partagée. */
    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                http_response_code(500);
                die(
                    '<div style="font-family:sans-serif;max-width:600px;margin:80px auto;padding:24px;'
                    . 'border:1px solid #e2001a;border-radius:12px;background:#fff5f5;color:#333">'
                    . '<h2 style="color:#e2001a;margin-top:0">Connexion à la base impossible</h2>'
                    . '<p>Vérifiez que <strong>MySQL est démarré dans XAMPP</strong> et que la base '
                    . '<code>' . DB_NAME . '</code> a bien été importée.</p>'
                    . '<p style="color:#888;font-size:13px">Détail : ' . htmlspecialchars($e->getMessage()) . '</p>'
                    . '</div>'
                );
            }
        }

        return self::$pdo;
    }
}
