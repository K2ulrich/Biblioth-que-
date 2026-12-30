<?php
/**
 * recherche.php
 * Recherche de livres par titre ou auteur (recherche partielle, insensible à la casse)
 * et affichage des résultats correspondants.
 */
require_once __DIR__ . '/../includes/init.php';

$titrePage = 'Recherche';
$terme     = nettoyerEntree($_GET['q'] ?? '');
$resultats = [];

if ($terme !== '') {
    if (!estTexteValide($terme, 100)) {
        ajouterMessageFlash('erreur', 'Le terme de recherche est invalide.');
    } else {
        $pdo    = getPDO();
        $motCle = '%' . $terme . '%';

        $requete = $pdo->prepare(
            'SELECT id, titre, auteur, nombre_exemplaire
             FROM livres
             WHERE titre LIKE :motCle1 OR auteur LIKE :motCle2
             ORDER BY titre ASC'
        );
        $requete->execute(['motCle1' => $motCle,'motCle2' => $motCle]);
        $resultats = $requete->fetchAll();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section-recherche">
    <h1>Recherche</h1>

    <form action="<?= BASE_URL ?>/pages/recherche.php" method="get" class="formulaire-recherche" novalidate>
        <label for="champRecherche" class="etiquette-visible">Rechercher un livre</label>
        <input
            type="text"
            id="champRecherche"
            name="q"
            value="<?= e($terme) ?>"
            placeholder="Rechercher un titre ou un auteur..."
            minlength="2"
            maxlength="100"
            required
        >
        <button type="submit">Rechercher</button>
    </form>

    <?php if ($terme !== ''): ?>
        <h2 class="titre-resultats">
            <?= count($resultats) ?> résultat(s) pour « <?= e($terme) ?> »
        </h2>

        <?php if (empty($resultats)): ?>
            <p class="message-vide">Aucun livre ne correspond à votre recherche.</p>
        <?php else: ?>
            <ul class="liste-livres">
                <?php foreach ($resultats as $livre): ?>
                    <li class="carte-livre">
                        <h3><?= e($livre['titre']) ?></h3>
                        <p class="auteur-livre">de <?= e($livre['auteur']) ?></p>
                        <p class="disponibilite <?= $livre['nombre_exemplaire'] > 0 ? 'disponible' : 'indisponible' ?>">
                            <?= $livre['nombre_exemplaire'] > 0
                                ? $livre['nombre_exemplaire'] . ' exemplaire(s) disponible(s)'
                                : 'Aucun exemplaire disponible' ?>
                        </p>
                        <a href="<?= BASE_URL ?>/pages/details.php?id=<?= (int) $livre['id'] ?>" class="bouton">
                            Voir les détails
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php else: ?>
        <p class="message-vide">Saisissez un titre ou un nom d'auteur pour lancer une recherche.</p>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
