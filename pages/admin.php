<?php
/**
 * admin.php
 * Point d'entrée de l'espace d'administration.
 * Affiche le formulaire de connexion administrateur si non connecté,
 * ou le tableau de bord du catalogue si connecté.
 */
require_once __DIR__ . '/../includes/init.php';

$titrePage = 'Administration';
$pdo       = getPDO();
$erreurs   = [];

// --- Connexion administrateur ---
if (!estAdminConnecte() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_connexion_admin'])) {
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        $erreurs[] = 'Requête invalide, merci de réessayer.';
    } else {
        $identifiant = nettoyerEntree($_POST['identifiant'] ?? '');
        $motDePasse  = (string) ($_POST['mot_de_passe'] ?? '');

        if ($identifiant === '' || $motDePasse === '') {
            $erreurs[] = 'Identifiant et mot de passe sont obligatoires.';
        } elseif (connecterAdmin($pdo, $identifiant, $motDePasse)) {
            ajouterMessageFlash('succes', 'Connexion administrateur réussie.');
            redirigerVers(BASE_URL . '/pages/admin.php');
        } else {
            $erreurs[] = 'Identifiant ou mot de passe incorrect.';
        }
    }
}

include __DIR__ . '/../includes/header.php';

if (!estAdminConnecte()):
?>
    <section class="section-authentification">
        <div class="carte-auth carte-auth-centree">
            <h1>Connexion administrateur</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <p class="message message-erreur"><?= e($erreur) ?></p>
            <?php endforeach; ?>

            <form action="<?= BASE_URL ?>/pages/admin.php" method="post" novalidate>
                <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">

                <label for="identifiant">Identifiant</label>
                <input type="text" id="identifiant" name="identifiant" required maxlength="100">

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>

                <button type="submit" name="action_connexion_admin" value="1" class="bouton">Se connecter</button>
            </form>
        </div>
    </section>
<?php
else:
    $livres = $pdo->query('SELECT id, titre, auteur, nombre_exemplaire FROM livres ORDER BY titre ASC')->fetchAll();
?>
    <section class="section-admin">
        <div class="entete-admin">
            <h1>Tableau de bord — Catalogue</h1>
            <a href="<?= BASE_URL ?>/pages/ajouter.php" class="bouton">+ Ajouter un livre</a>
        </div>

        <table class="tableau-admin">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Exemplaires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr>
                        <td><?= e($livre['titre']) ?></td>
                        <td><?= e($livre['auteur']) ?></td>
                        <td><?= (int) $livre['nombre_exemplaire'] ?></td>
                        <td class="actions-tableau">
                            <a href="<?= BASE_URL ?>/pages/modifier.php?id=<?= (int) $livre['id'] ?>" class="bouton bouton-secondaire">Modifier</a>
                            <form action="<?= BASE_URL ?>/pages/supprimer.php" method="post" class="formulaire-inline">
                                <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $livre['id'] ?>">
                                <button type="submit" class="bouton bouton-danger"
                                    data-confirmation="Supprimer définitivement « <?= e($livre['titre']) ?> » ?">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
