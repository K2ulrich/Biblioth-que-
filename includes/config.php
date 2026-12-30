<?php
/**
 * config.php
 * Constantes de configuration du site.
 * Ce fichier est situé hors du dossier public accessible par le navigateur,
 * afin qu'il ne puisse jamais être téléchargé ou lu directement via une URL.
 */

// --- Base de données ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'bibliotheque_en_ligne');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// --- Application ---
define('SITE_NOM', 'Bibliothèque en Ligne');
define('BASE_URL', '/projets/bibliotheque-en-ligne'); // dossier racine du projet sur le serveur local

// --- Sécurité ---
define('SESSION_DUREE', 3600); // durée de session en secondes (1h)
