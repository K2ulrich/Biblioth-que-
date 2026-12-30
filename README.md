# Bibliothèque en Ligne

Site web permettant de rechercher, consulter, emprunter (liste de lecture) et
gérer un catalogue de livres pour une bibliothèque fictive. Projet de fin de
formation, niveau intermédiaire, réalisé en HTML5, CSS3, JavaScript natif,
PHP 8 et MySQL.

## Présentation

- Espace public : recherche de livres, fiche détaillée, connexion/inscription
  des lecteurs, gestion d'une liste de lecture personnelle.
- Espace administration : connexion séparée, gestion complète du catalogue
  (ajout, modification, suppression).
- Sécurité : PDO + requêtes préparées, hachage bcrypt des mots de passe,
  protection XSS et CSRF, sessions distinctes lecteur/administrateur.

## Prérequis

- PHP 8.0 ou supérieur, avec l'extension `pdo_mysql` activée.
- MySQL ou MariaDB.
- Un serveur web local (WAMP, MAMP, XAMPP, ou le serveur intégré de PHP).
- phpMyAdmin (recommandé pour l'import des scripts SQL).

## Installation

1. Copier le dossier `bibliotheque-en-ligne/` dans le répertoire servi par
   votre serveur local (par exemple `htdocs/` pour WAMP/XAMPP, ou `www/` pour
   MAMP).

2. Créer la base de données et les tables en important le script
   `sql/schema.sql` :
   - Via phpMyAdmin : onglet **Importer** → sélectionner `sql/schema.sql` → **Exécuter**.
   - Ou en ligne de commande :
     ```
     mysql -u root -p < sql/schema.sql
     ```

3. Importer les données de démonstration :
   ```
   mysql -u root -p bibliotheque_en_ligne < sql/data.sql
   ```

4. Configurer l'accès à la base de données dans `includes/config.php` si vos
   identifiants MySQL diffèrent des valeurs par défaut (`root` sans mot de
   passe) :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'bibliotheque_en_ligne');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. Vérifier la constante `BASE_URL` dans `includes/config.php` : elle doit
   correspondre au chemin d'accès au dossier du projet depuis la racine de
   votre serveur (par exemple `/bibliotheque-en-ligne` si le dossier est
   servi à l'adresse `http://localhost/bibliotheque-en-ligne/`).

6. Ouvrir le site dans un navigateur à l'adresse correspondante, par exemple :
   ```
   http://localhost/bibliotheque-en-ligne/index.php
   ```

## Arborescence du projet

```
bibliotheque-en-ligne/
├── index.php
├── pages/
│   ├── recherche.php
│   ├── details.php
│   ├── connexion.php
│   ├── deconnexion.php
│   ├── liste-lecture.php
│   ├── ajouter.php
│   ├── modifier.php
│   ├── supprimer.php
│   └── admin.php
├── includes/
│   ├── init.php
│   ├── config.php
│   ├── db.php
│   ├── functions.php
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── uploads/covers/
├── sql/
│   ├── schema.sql
│   └── data.sql
├── docs/
│   ├── wireframes.md
│   ├── documentation.md
│   └── plan-de-tests.md
└── README.md
```

## Fonctionnalités

- Recherche de livres par titre ou par auteur (recherche partielle, insensible
  à la casse).
- Fiche détaillée d'un livre : description, maison d'édition, disponibilité.
- Inscription et connexion des lecteurs (mots de passe hachés en bcrypt).
- Ajout et retrait de livres dans une liste de lecture personnelle.
- Espace administration avec authentification distincte :
  - Vue d'ensemble du catalogue.
  - Ajout d'un nouveau livre.
  - Modification d'un livre existant.
  - Suppression d'un livre (avec confirmation et jeton CSRF).
- Design responsive (mobile, tablette, desktop) et messages flash pour toutes
  les actions (succès, erreur, information).

## Comptes de test

| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Lecteur | marie.dupont@example.com | motdepasse123 |
| Lecteur | lucas.martin@example.com | motdepasse123 |
| Administrateur | admin | admin123 |

## Procédure de test

1. Se rendre sur `index.php` et lancer une recherche (par exemple "Tolkien").
2. Ouvrir la fiche d'un résultat et vérifier l'affichage des informations.
3. Se connecter avec un compte lecteur de test, puis ajouter un livre à la
   liste de lecture depuis sa fiche détaillée.
4. Consulter `pages/liste-lecture.php` et retirer le livre ajouté.
5. Se déconnecter, puis se connecter à `pages/admin.php` avec le compte
   administrateur de test.
6. Ajouter un nouveau livre, le modifier, puis le supprimer depuis le tableau
   de bord, en validant à chaque étape le message de confirmation affiché.
7. Se déconnecter de l'espace administration et vérifier que l'accès à
   `pages/admin.php`, `pages/ajouter.php`, `pages/modifier.php` redirige bien
   vers la connexion lorsqu'on n'est plus authentifié.

Le détail complet des cas de test se trouve dans `docs/plan-de-tests.md`.

## Captures attendues

Lors du dépôt du projet, les captures d'écran suivantes sont à joindre :
page d'accueil, résultats de recherche, fiche détail d'un livre, formulaire de
connexion, liste de lecture d'un lecteur connecté, tableau de bord
administrateur, et formulaire d'ajout d'un livre.

## Auteur

Projet réalisé dans le cadre d'une formation en développement web,
niveau intermédiaire — module "Création d'un Site Web pour une Bibliothèque
en Ligne".
