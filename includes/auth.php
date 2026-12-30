<?php
/**
 * auth.php
 * Fonctions de gestion de l'authentification des lecteurs et des administrateurs.
 * Les deux espaces utilisent des clés de session distinctes afin de garantir
 * une séparation stricte entre le compte lecteur et le compte administrateur.
 */

function estLecteurConnecte(): bool
{
    return !empty($_SESSION['lecteur_id']);
}

function estAdminConnecte(): bool
{
    return !empty($_SESSION['admin_id']);
}

/**
 * Bloque l'accès à une page si le lecteur n'est pas connecté.
 */
function exigerLecteurConnecte(): void
{
    if (!estLecteurConnecte()) {
        ajouterMessageFlash('erreur', 'Vous devez être connecté pour accéder à cette page.');
        redirigerVers(BASE_URL . '/pages/connexion.php');
    }
}

/**
 * Bloque l'accès à une page si l'administrateur n'est pas connecté.
 */
function exigerAdminConnecte(): void
{
    if (!estAdminConnecte()) {
        ajouterMessageFlash('erreur', 'Accès réservé à l\'administration. Merci de vous connecter.');
        redirigerVers(BASE_URL . '/pages/admin.php');
    }
}

/**
 * Tente de connecter un lecteur à partir de son email et mot de passe.
 * Retourne true en cas de succès, false sinon.
 */
function connecterLecteur(PDO $pdo, string $email, string $motDePasse): bool
{
    $requete = $pdo->prepare('SELECT id, nom, prenom, mot_de_passe FROM lecteurs WHERE email = :email');
    $requete->execute(['email' => $email]);
    $lecteur = $requete->fetch();

    if ($lecteur && password_verify($motDePasse, $lecteur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['lecteur_id']     = $lecteur['id'];
        $_SESSION['lecteur_nom']    = $lecteur['nom'];
        $_SESSION['lecteur_prenom'] = $lecteur['prenom'];
        return true;
    }

    return false;
}

/**
 * Tente de connecter un administrateur à partir de son identifiant et mot de passe.
 */
function connecterAdmin(PDO $pdo, string $identifiant, string $motDePasse): bool
{
    $requete = $pdo->prepare('SELECT id, identifiant, mot_de_passe FROM administrateurs WHERE identifiant = :identifiant');
    $requete->execute(['identifiant' => $identifiant]);
    $admin = $requete->fetch();

    if ($admin && password_verify($motDePasse, $admin['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']         = $admin['id'];
        $_SESSION['admin_identifiant'] = $admin['identifiant'];
        return true;
    }

    return false;
}

/**
 * Crée un nouveau compte lecteur. Retourne un tableau ['succes' => bool, 'message' => string].
 */
function inscrireLecteur(PDO $pdo, string $nom, string $prenom, string $email, string $motDePasse): array
{
    $requete = $pdo->prepare('SELECT id FROM lecteurs WHERE email = :email');
    $requete->execute(['email' => $email]);

    if ($requete->fetch()) {
        return ['succes' => false, 'message' => 'Un compte existe déjà avec cette adresse e-mail.'];
    }

    $hash = password_hash($motDePasse, PASSWORD_BCRYPT);

    $insertion = $pdo->prepare(
        'INSERT INTO lecteurs (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe)'
    );
    $insertion->execute([
        'nom'          => $nom,
        'prenom'       => $prenom,
        'email'        => $email,
        'mot_de_passe' => $hash,
    ]);

    return ['succes' => true, 'message' => 'Inscription réussie. Vous pouvez maintenant vous connecter.'];
}

/**
 * Détruit complètement la session en cours.
 */
function deconnecterUtilisateur(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametres = session_get_cookie_params();
        setcookie('PHPSESSID', '', time() - 42000, $parametres['path'], $parametres['domain'], $parametres['secure'], $parametres['httponly']);
    }

    session_destroy();
}
