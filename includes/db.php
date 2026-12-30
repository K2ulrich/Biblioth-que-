<?php
/**
 * db.php
 * Établit une connexion PDO unique et réutilisable à la base de données.
 * L'utilisation de PDO avec des requêtes préparées protège l'application
 * contre les injections SQL sur toutes les pages du site.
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
            // On ne renvoie jamais le message d'erreur brut au navigateur
            // pour éviter de divulguer des informations sur la configuration serveur.
            error_log('Erreur de connexion BDD : ' . $e->getMessage());
            die('Une erreur est survenue lors de la connexion à la base de données. Merci de réessayer plus tard.');
        }
    }

    return $pdo;
}
