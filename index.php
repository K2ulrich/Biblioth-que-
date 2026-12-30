<?php
/**
 * index.php
 * Page d'accueil : présentation de la bibliothèque et formulaire de recherche.
 */
require_once __DIR__ . '/includes/init.php';

$titrePage = 'Accueil';

// Quelques statistiques pour rendre la page d'accueil vivante
$pdo = getPDO();
$nombreLivres = (int) $pdo->query('SELECT COUNT(*) AS total FROM livres')->fetch()['total'];

include __DIR__ . '/includes/header.php';
?>

<section class="section-hero">
    <h1>Bienvenue à la Bibliothèque en Ligne</h1>
    <p class="texte-intro">
        Consultez notre catalogue de <?= $nombreLivres ?> ouvrages, recherchez un livre par titre ou
        par auteur, et constituez votre propre liste de lecture une fois connecté.
    </p>

    <form action="<?= BASE_URL ?>/pages/recherche.php" method="get" class="formulaire-recherche" novalidate>
        <label for="champRecherche" class="etiquette-visible">Rechercher un livre</label>
        <input
            type="text"
            id="champRecherche"
            name="q"
            placeholder="Rechercher un titre ou un auteur..."
            minlength="2"
            maxlength="100"
            required
        >
        <button type="submit">Rechercher</button>
    </form>
</section>

<section class="section-info">
    <h2>Comment utiliser le site ?</h2>
    <div class="grille-etapes">
        <article class="carte-etape">
            <h3>1. Rechercher</h3>
            <p>Utilisez la barre de recherche pour trouver un livre par son titre ou son auteur.</p>
        </article>
        <article class="carte-etape">
            <h3>2. Consulter</h3>
            <p>Ouvrez la fiche détaillée d'un livre pour connaître sa description et sa disponibilité.</p>
        </article>
        <article class="carte-etape">
            <h3>3. Emprunter</h3>
            <p>Connectez-vous à votre compte lecteur et ajoutez le livre à votre liste de lecture.</p>
        </article>
        <article class="carte-etape">
            <h3>4. Suivre</h3>
            <p>Retrouvez à tout moment les livres de votre liste de lecture depuis votre espace personnel.</p>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
