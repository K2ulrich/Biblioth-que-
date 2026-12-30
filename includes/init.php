<?php
/**
 * init.php
 * Fichier d'amorçage inclus en première ligne de chaque page du site.
 * Il démarre la session, charge la configuration, la connexion à la base
 * de données, les fonctions utilitaires et les fonctions d'authentification.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
