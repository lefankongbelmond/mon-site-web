<?php
/**
 * Connexion PDO à la base de données (singleton)
 */

require_once __DIR__ . '/../config/database.php';

function getDB(): PDO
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
            if (APP_ENV === 'development') {
                die('Erreur de connexion à la base de données : ' . $e->getMessage());
            }
            die('Le site est momentanément indisponible. Merci de réessayer plus tard.');
        }
    }

    return $pdo;
}
