<?php
/**
 * details.php
 * Affiche la fiche complète d'un livre et permet à un lecteur connecté
 * de l'ajouter à sa liste de lecture.
 */
require_once __DIR__ . '/../includes/init.php';

$idLivre = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idLivre) {
    ajouterMessageFlash('erreur', 'Livre introuvable.');
    redirigerVers(BASE_URL . '/pages/recherche.php');
}

$pdo = getPDO();

$requete = $pdo->prepare('SELECT * FROM livres WHERE id = :id');
$requete->execute(['id' => $idLivre]);
$livre = $requete->fetch();

if (!$livre) {
    ajouterMessageFlash('erreur', 'Ce livre n\'existe pas ou a été supprimé.');
    redirigerVers(BASE_URL . '/pages/recherche.php');
}

// Traitement de l'ajout à la liste de lecture (formulaire POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_liste'])) {
    exigerLecteurConnecte();

    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        ajouterMessageFlash('erreur', 'Requête invalide, merci de réessayer.');
        redirigerVers(BASE_URL . '/pages/details.php?id=' . $idLivre);
    }

    if ((int) $livre['nombre_exemplaire'] <= 0) {
        ajouterMessageFlash('erreur', 'Ce livre n\'a actuellement aucun exemplaire disponible.');
        redirigerVers(BASE_URL . '/pages/details.php?id=' . $idLivre);
    }

    $verification = $pdo->prepare(
        'SELECT id FROM liste_lecture WHERE id_livre = :idLivre AND id_lecteur = :idLecteur AND date_retour IS NULL'
    );
    $verification->execute(['idLivre' => $idLivre, 'idLecteur' => $_SESSION['lecteur_id']]);

    if ($verification->fetch()) {
        ajouterMessageFlash('info', 'Ce livre est déjà dans votre liste de lecture.');
    } else {
        $insertion = $pdo->prepare(
            'INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt) VALUES (:idLivre, :idLecteur, :dateEmprunt)'
        );
        $insertion->execute([
            'idLivre'     => $idLivre,
            'idLecteur'   => $_SESSION['lecteur_id'],
            'dateEmprunt' => date('Y-m-d'),
        ]);
        ajouterMessageFlash('succes', 'Le livre a été ajouté à votre liste de lecture.');
    }

    redirigerVers(BASE_URL . '/pages/details.php?id=' . $idLivre);
}

$titrePage = $livre['titre'];
include __DIR__ . '/../includes/header.php';
?>

<section class="section-details">
    <a href="javascript:history.back()" class="lien-retour">&larr; Retour aux résultats</a>

    <article class="fiche-livre">
        <h1><?= e($livre['titre']) ?></h1>
        <p class="auteur-livre">de <?= e($livre['auteur']) ?></p>

        <dl class="details-livre">
            <dt>Description</dt>
            <dd><?= nl2br(e($livre['description'])) ?></dd>

            <dt>Maison d'édition</dt>
            <dd><?= e($livre['maison_edition']) ?></dd>

            <dt>Exemplaires disponibles</dt>
            <dd class="<?= $livre['nombre_exemplaire'] > 0 ? 'disponible' : 'indisponible' ?>">
                <?= (int) $livre['nombre_exemplaire'] ?>
            </dd>
        </dl>

        <?php if (estLecteurConnecte()): ?>
            <form action="<?= BASE_URL ?>/pages/details.php?id=<?= (int) $livre['id'] ?>" method="post">
                <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">
                <button type="submit" name="ajouter_liste" value="1" class="bouton"
                    <?= $livre['nombre_exemplaire'] <= 0 ? 'disabled' : '' ?>>
                    Ajouter à ma liste de lecture
                </button>
            </form>
        <?php else: ?>
            <p class="message-info">
                <a href="<?= BASE_URL ?>/pages/connexion.php">Connectez-vous</a>
                pour ajouter ce livre à votre liste de lecture.
            </p>
        <?php endif; ?>
    </article>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
