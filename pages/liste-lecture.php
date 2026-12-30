<?php
/**
 * liste-lecture.php
 * Affiche la liste de lecture du lecteur connecté et permet de retirer un livre.
 */
require_once __DIR__ . '/../includes/init.php';

exigerLecteurConnecte();

$titrePage = 'Ma liste de lecture';
$pdo       = getPDO();

// Retrait d'un livre de la liste de lecture (retour du livre)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['retirer'])) {
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        ajouterMessageFlash('erreur', 'Requête invalide, merci de réessayer.');
    } else {
        $idEntree = filter_input(INPUT_POST, 'id_entree', FILTER_VALIDATE_INT);

        $requete = $pdo->prepare(
            'DELETE FROM liste_lecture WHERE id = :id AND id_lecteur = :idLecteur'
        );
        $requete->execute(['id' => $idEntree, 'idLecteur' => $_SESSION['lecteur_id']]);

        ajouterMessageFlash('succes', 'Le livre a été retiré de votre liste de lecture.');
    }
    redirigerVers(BASE_URL . '/pages/liste-lecture.php');
}

$requete = $pdo->prepare(
    'SELECT ll.id, ll.date_emprunt, ll.date_retour, l.id AS id_livre, l.titre, l.auteur
     FROM liste_lecture ll
     INNER JOIN livres l ON l.id = ll.id_livre
     WHERE ll.id_lecteur = :idLecteur
     ORDER BY ll.date_emprunt DESC'
);
$requete->execute(['idLecteur' => $_SESSION['lecteur_id']]);
$entrees = $requete->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<section class="section-liste-lecture">
    <h1>Ma liste de lecture</h1>

    <?php if (empty($entrees)): ?>
        <p class="message-vide">
            Votre liste de lecture est vide pour le moment.
            <a href="<?= BASE_URL ?>/pages/recherche.php">Recherchez un livre</a> à ajouter.
        </p>
    <?php else: ?>
        <ul class="liste-livres">
            <?php foreach ($entrees as $entree): ?>
                <li class="carte-livre">
                    <h3><?= e($entree['titre']) ?></h3>
                    <p class="auteur-livre">de <?= e($entree['auteur']) ?></p>
                    <p class="info-emprunt">Emprunté le <?= e(date('d/m/Y', strtotime($entree['date_emprunt']))) ?></p>

                    <?php if ($entree['date_retour']): ?>
                        <p class="info-emprunt">Rendu le <?= e(date('d/m/Y', strtotime($entree['date_retour']))) ?></p>
                    <?php endif; ?>

                    <div class="actions-carte">
                        <a href="<?= BASE_URL ?>/pages/details.php?id=<?= (int) $entree['id_livre'] ?>" class="bouton bouton-secondaire">
                            Voir la fiche
                        </a>
                        <form action="<?= BASE_URL ?>/pages/liste-lecture.php" method="post" class="formulaire-inline">
                            <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">
                            <input type="hidden" name="id_entree" value="<?= (int) $entree['id'] ?>">
                            <button type="submit" name="retirer" value="1" class="bouton bouton-danger"
                                data-confirmation="Retirer ce livre de votre liste de lecture ?">
                                Retirer
                            </button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
