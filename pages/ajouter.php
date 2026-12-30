<?php
/**
 * ajouter.php
 * Formulaire d'ajout d'un nouveau livre au catalogue (réservé à l'administrateur).
 */
require_once __DIR__ . '/../includes/init.php';

exigerAdminConnecte();

$titrePage = 'Ajouter un livre';
$erreurs   = [];
$valeurs   = ['titre' => '', 'auteur' => '', 'description' => '', 'maison_edition' => '', 'nombre_exemplaire' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        $erreurs[] = 'Requête invalide, merci de réessayer.';
    } else {
        $valeurs = [
            'titre'             => nettoyerEntree($_POST['titre'] ?? ''),
            'auteur'            => nettoyerEntree($_POST['auteur'] ?? ''),
            'description'       => nettoyerEntree($_POST['description'] ?? ''),
            'maison_edition'    => nettoyerEntree($_POST['maison_edition'] ?? ''),
            'nombre_exemplaire' => nettoyerEntree($_POST['nombre_exemplaire'] ?? ''),
        ];

        if (!estTexteValide($valeurs['titre'], 100)) {
            $erreurs[] = 'Le titre est obligatoire (100 caractères maximum).';
        }
        if (!estTexteValide($valeurs['auteur'], 100)) {
            $erreurs[] = 'L\'auteur est obligatoire (100 caractères maximum).';
        }
        if (mb_strlen($valeurs['description']) === 0) {
            $erreurs[] = 'La description est obligatoire.';
        }
        if (!estTexteValide($valeurs['maison_edition'], 100)) {
            $erreurs[] = 'La maison d\'édition est obligatoire (100 caractères maximum).';
        }
        if (!ctype_digit($valeurs['nombre_exemplaire']) || (int) $valeurs['nombre_exemplaire'] < 0) {
            $erreurs[] = 'Le nombre d\'exemplaires doit être un entier positif ou nul.';
        }

        if (empty($erreurs)) {
            $pdo      = getPDO();
            $insertion = $pdo->prepare(
                'INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire)
                 VALUES (:titre, :auteur, :description, :maison_edition, :nombre_exemplaire)'
            );
            $insertion->execute([
                'titre'             => $valeurs['titre'],
                'auteur'            => $valeurs['auteur'],
                'description'       => $valeurs['description'],
                'maison_edition'    => $valeurs['maison_edition'],
                'nombre_exemplaire' => (int) $valeurs['nombre_exemplaire'],
            ]);

            ajouterMessageFlash('succes', 'Le livre « ' . $valeurs['titre'] . ' » a été ajouté au catalogue.');
            redirigerVers(BASE_URL . '/pages/admin.php');
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section-formulaire-livre">
    <h1>Ajouter un livre</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p class="message message-erreur"><?= e($erreur) ?></p>
    <?php endforeach; ?>

    <form action="<?= BASE_URL ?>/pages/ajouter.php" method="post" class="formulaire-livre" novalidate>
        <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">

        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" required maxlength="100" value="<?= e($valeurs['titre']) ?>">

        <label for="auteur">Auteur</label>
        <input type="text" id="auteur" name="auteur" required maxlength="100" value="<?= e($valeurs['auteur']) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" required rows="5"><?= e($valeurs['description']) ?></textarea>

        <label for="maison_edition">Maison d'édition</label>
        <input type="text" id="maison_edition" name="maison_edition" required maxlength="100" value="<?= e($valeurs['maison_edition']) ?>">

        <label for="nombre_exemplaire">Nombre d'exemplaires</label>
        <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" required min="0" step="1" value="<?= e($valeurs['nombre_exemplaire']) ?>">

        <div class="actions-formulaire">
            <button type="submit" class="bouton">Ajouter le livre</button>
            <a href="<?= BASE_URL ?>/pages/admin.php" class="bouton bouton-secondaire">Annuler</a>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
