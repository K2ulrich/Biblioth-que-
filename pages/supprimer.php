<?php
/**
 * supprimer.php
 * Supprime un livre du catalogue. Accessible uniquement en POST, avec un jeton
 * CSRF valide, et après confirmation côté client (voir assets/js/main.js).
 */
require_once __DIR__ . '/../includes/init.php';

exigerAdminConnecte();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigerVers(BASE_URL . '/pages/admin.php');
}

if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
    ajouterMessageFlash('erreur', 'Requête invalide, merci de réessayer.');
    redirigerVers(BASE_URL . '/pages/admin.php');
}

$idLivre = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$idLivre) {
    ajouterMessageFlash('erreur', 'Livre introuvable.');
    redirigerVers(BASE_URL . '/pages/admin.php');
}

$pdo = getPDO();

$requete = $pdo->prepare('SELECT titre FROM livres WHERE id = :id');
$requete->execute(['id' => $idLivre]);
$livre = $requete->fetch();

if (!$livre) {
    ajouterMessageFlash('erreur', 'Ce livre a déjà été supprimé.');
    redirigerVers(BASE_URL . '/pages/admin.php');
}

$suppression = $pdo->prepare('DELETE FROM livres WHERE id = :id');
$suppression->execute(['id' => $idLivre]);

ajouterMessageFlash('succes', 'Le livre « ' . $livre['titre'] . ' » a été supprimé du catalogue.');
redirigerVers(BASE_URL . '/pages/admin.php');
