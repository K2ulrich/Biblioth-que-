<?php
/**
 * functions.php
 * Fonctions utilitaires réutilisées sur l'ensemble du site :
 * nettoyage des sorties, gestion des messages flash, jetons CSRF, redirections.
 */

/**
 * Échappe une chaîne pour un affichage HTML sûr (protection XSS).
 */
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige vers une URL donnée et arrête l'exécution du script.
 */
function redirigerVers(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Enregistre un message flash affiché une seule fois à la prochaine page.
 * Types possibles : 'succes', 'erreur', 'info'.
 */
function ajouterMessageFlash(string $type, string $message): void
{
    $_SESSION['messages_flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Récupère et vide les messages flash en attente.
 */
function recupererMessagesFlash(): array
{
    $messages = $_SESSION['messages_flash'] ?? [];
    unset($_SESSION['messages_flash']);
    return $messages;
}

/**
 * Génère (ou réutilise) un jeton CSRF stocké en session.
 */
function genererJetonCSRF(): string
{
    if (empty($_SESSION['jeton_csrf'])) {
        $_SESSION['jeton_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['jeton_csrf'];
}

/**
 * Vérifie qu'un jeton CSRF soumis correspond à celui stocké en session.
 */
function verifierJetonCSRF(?string $jeton): bool
{
    return !empty($_SESSION['jeton_csrf'])
        && !empty($jeton)
        && hash_equals($_SESSION['jeton_csrf'], $jeton);
}

/**
 * Nettoie une chaîne reçue d'un formulaire (espaces superflus).
 */
function nettoyerEntree(?string $valeur): string
{
    return trim($valeur ?? '');
}

/**
 * Valide qu'une chaîne n'est pas vide et ne dépasse pas une longueur maximale.
 */
function estTexteValide(string $valeur, int $longueurMax = 100): bool
{
    $longueur = mb_strlen($valeur);
    return $longueur > 0 && $longueur <= $longueurMax;
}
