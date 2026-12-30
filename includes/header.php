<?php
/**
 * header.php
 * En-tête HTML commun à toutes les pages : balises meta, feuille de style,
 * barre de navigation adaptée selon l'état de connexion du visiteur.
 * La variable $titrePage doit être définie avant l'inclusion de ce fichier.
 */
$titrePage = $titrePage ?? SITE_NOM;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> — <?= e(SITE_NOM) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="entete">
    <div class="conteneur entete-interieur">
        <a href="<?= BASE_URL ?>/index.php" class="logo">📚 <?= e(SITE_NOM) ?></a>

        <button class="menu-mobile" id="boutonMenu" aria-label="Ouvrir le menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="navigation" id="navigationPrincipale">
            <a href="<?= BASE_URL ?>/index.php">Accueil</a>
            <a href="<?= BASE_URL ?>/pages/recherche.php">Recherche</a>

            <?php if (estLecteurConnecte()): ?>
                <a href="<?= BASE_URL ?>/pages/liste-lecture.php">Ma liste de lecture</a>
                <span class="info-utilisateur">Bonjour, <?= e($_SESSION['lecteur_prenom']) ?></span>
                <a href="<?= BASE_URL ?>/pages/deconnexion.php" class="bouton-nav">Déconnexion</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/pages/connexion.php" class="bouton-nav">Connexion</a>
            <?php endif; ?>

            <?php if (estAdminConnecte()): ?>
                <a href="<?= BASE_URL ?>/pages/admin.php" class="bouton-nav bouton-admin">Administration</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="conteneur contenu-principal">
    <?php foreach (recupererMessagesFlash() as $flash): ?>
        <div class="message message-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
