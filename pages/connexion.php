<?php
/**
 * connexion.php
 * Connexion et inscription des lecteurs (espace public).
 * L'authentification administrateur est totalement distincte (voir admin.php).
 */
require_once __DIR__ . '/../includes/init.php';

if (estLecteurConnecte()) {
    redirigerVers(BASE_URL . '/index.php');
}

$titrePage    = 'Connexion';
$erreursConnexion  = [];
$erreursInscription = [];
$valeursInscription = ['nom' => '', 'prenom' => '', 'email' => ''];

$pdo = getPDO();

// --- Traitement du formulaire de connexion ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_connexion'])) {
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        $erreursConnexion[] = 'Requête invalide, merci de réessayer.';
    } else {
        $email      = nettoyerEntree($_POST['email'] ?? '');
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreursConnexion[] = 'Adresse e-mail invalide.';
        } elseif ($motDePasse === '') {
            $erreursConnexion[] = 'Le mot de passe est obligatoire.';
        } elseif (connecterLecteur($pdo, $email, $motDePasse)) {
            ajouterMessageFlash('succes', 'Connexion réussie. Bienvenue !');
            redirigerVers(BASE_URL . '/index.php');
        } else {
            $erreursConnexion[] = 'Adresse e-mail ou mot de passe incorrect.';
        }
    }
}

// --- Traitement du formulaire d'inscription ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_inscription'])) {
    if (!verifierJetonCSRF($_POST['jeton_csrf'] ?? null)) {
        $erreursInscription[] = 'Requête invalide, merci de réessayer.';
    } else {
        $nom        = nettoyerEntree($_POST['nom'] ?? '');
        $prenom     = nettoyerEntree($_POST['prenom'] ?? '');
        $email      = nettoyerEntree($_POST['email_inscription'] ?? '');
        $motDePasse = (string) ($_POST['mot_de_passe_inscription'] ?? '');

        $valeursInscription = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email];

        if (!estTexteValide($nom, 100)) {
            $erreursInscription[] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if (!estTexteValide($prenom, 100)) {
            $erreursInscription[] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreursInscription[] = 'Adresse e-mail invalide.';
        }
        if (mb_strlen($motDePasse) < 8) {
            $erreursInscription[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if (empty($erreursInscription)) {
            $resultat = inscrireLecteur($pdo, $nom, $prenom, $email, $motDePasse);
            if ($resultat['succes']) {
                ajouterMessageFlash('succes', $resultat['message']);
                redirigerVers(BASE_URL . '/pages/connexion.php');
            } else {
                $erreursInscription[] = $resultat['message'];
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section-authentification">
    <div class="colonnes-auth">
        <div class="carte-auth">
            <h1>Connexion</h1>

            <?php foreach ($erreursConnexion as $erreur): ?>
                <p class="message message-erreur"><?= e($erreur) ?></p>
            <?php endforeach; ?>

            <form action="<?= BASE_URL ?>/pages/connexion.php" method="post" novalidate>
                <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required maxlength="100">

                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required>

                <button type="submit" name="action_connexion" value="1" class="bouton">Se connecter</button>
            </form>
        </div>

        <div class="carte-auth">
            <h1>Inscription</h1>

            <?php foreach ($erreursInscription as $erreur): ?>
                <p class="message message-erreur"><?= e($erreur) ?></p>
            <?php endforeach; ?>

            <form action="<?= BASE_URL ?>/pages/connexion.php" method="post" novalidate>
                <input type="hidden" name="jeton_csrf" value="<?= e(genererJetonCSRF()) ?>">

                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required maxlength="100" value="<?= e($valeursInscription['nom']) ?>">

                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required maxlength="100" value="<?= e($valeursInscription['prenom']) ?>">

                <label for="email_inscription">Adresse e-mail</label>
                <input type="email" id="email_inscription" name="email_inscription" required maxlength="100" value="<?= e($valeursInscription['email']) ?>">

                <label for="mot_de_passe_inscription">Mot de passe (8 caractères minimum)</label>
                <input type="password" id="mot_de_passe_inscription" name="mot_de_passe_inscription" required minlength="8">

                <button type="submit" name="action_inscription" value="1" class="bouton">S'inscrire</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
