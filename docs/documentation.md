# Documentation technique — Bibliothèque en Ligne

## 1. Architecture générale

Le projet suit une architecture à deux niveaux qui sépare la logique métier des
pages accessibles publiquement :

```
bibliotheque-en-ligne/
├── index.php              Page d'accueil (point d'entrée)
├── pages/                 Toutes les pages fonctionnelles du site
├── includes/              Logique métier, non destinée à être appelée directement
├── assets/                Ressources statiques (CSS, JS, images)
├── sql/                   Scripts de création et de peuplement de la base
└── docs/                  Documentation, wireframes, plan de tests
```

Cette séparation limite la surface d'attaque : les fichiers de `includes/`
contiennent la configuration et les identifiants de connexion à la base de
données, mais aucun d'entre eux ne produit de sortie HTML utilisable seul ; ils
sont conçus pour être inclus par les pages de `pages/` et par `index.php`, et
non appelés directement par une URL.

## 2. Rôle de chaque fichier

### Racine
- `index.php` : page d'accueil, formulaire de recherche, statistiques du catalogue.

### `includes/`
- `init.php` : point d'entrée commun (démarrage de session, chargement des
  autres fichiers `includes/`). Inclus en première ligne de chaque page.
- `config.php` : constantes de configuration (accès base de données, nom du
  site, URL de base).
- `db.php` : fonction `getPDO()` qui retourne une instance PDO unique
  (patron singleton simple via variable statique), configurée en mode
  exceptions et avec les requêtes préparées natives.
- `functions.php` : fonctions transverses — échappement (`e()`), gestion des
  messages flash, génération/vérification du jeton CSRF, nettoyage et
  validation basique des entrées utilisateur.
- `auth.php` : toute la logique d'authentification — connexion, inscription,
  déconnexion, vérifications d'accès pour les lecteurs et les administrateurs.
- `header.php` / `footer.php` : gabarit HTML commun (en-tête, navigation
  dynamique, pied de page), pour éviter la duplication de code sur chaque page.

### `pages/`
- `recherche.php` : recherche par titre ou auteur (requête `LIKE` insensible à
  la casse grâce à la collation `utf8mb4_unicode_ci`) et affichage des
  résultats sur la même page.
- `details.php` : fiche complète d'un livre, ajout à la liste de lecture.
- `connexion.php` : formulaires de connexion et d'inscription des lecteurs.
- `deconnexion.php` : destruction de la session en cours.
- `liste-lecture.php` : consultation et retrait des livres de la liste de
  lecture du lecteur connecté.
- `admin.php` : connexion administrateur puis tableau de bord du catalogue.
- `ajouter.php` : formulaire d'ajout d'un livre (réservé à l'administrateur).
- `modifier.php` : formulaire pré-rempli de modification d'un livre.
- `supprimer.php` : suppression d'un livre, accessible uniquement en POST.

### `assets/`
- `css/style.css` : feuille de style unique, organisée par section, avec
  variables CSS pour les couleurs et deux points de rupture responsives
  (`600px` et `1024px`).
- `js/main.js` : menu mobile, confirmation avant suppression/retrait, et
  validation de confort des formulaires.

### `sql/`
- `schema.sql` : création de la base et des quatre tables avec clés primaires,
  clés étrangères et index.
- `data.sql` : données de démonstration (10 livres, 3 lecteurs, 1
  administrateur, 4 entrées de liste de lecture).

## 3. Fonctionnement de la base de données

Quatre tables composent le modèle :

- `livres` : catalogue des ouvrages.
- `lecteurs` : comptes des usagers du site.
- `administrateurs` : comptes du personnel de la bibliothèque, totalement
  séparés des lecteurs (table distincte, session distincte).
- `liste_lecture` : table d'association entre `livres` et `lecteurs`, portant
  les dates d'emprunt et de retour. Les clés étrangères sont déclarées avec
  `ON DELETE CASCADE` afin qu'une suppression de livre ou de lecteur nettoie
  automatiquement les entrées de liste de lecture associées, garantissant
  l'intégrité référentielle.

Des index sont posés sur `titre` et `auteur` (recherche fréquente), sur
`email` (recherche à la connexion) et sur les deux clés étrangères de
`liste_lecture` (jointures fréquentes).

## 4. Sécurité mise en œuvre

| Mesure | Où | Détail |
|---|---|---|
| Requêtes préparées PDO | toutes les pages accédant à la base | aucune concaténation de variables dans une requête SQL |
| Échappement des sorties | fonction `e()` | protection XSS systématique avant tout affichage de donnée utilisateur |
| Hachage des mots de passe | `auth.php` | `password_hash()` (bcrypt) / `password_verify()`, jamais de mot de passe en clair stocké |
| Jeton CSRF | tous les formulaires POST | jeton aléatoire de 32 octets vérifié avec `hash_equals()` (comparaison à temps constant) |
| Suppression sécurisée | `supprimer.php` | uniquement en POST, jeton CSRF obligatoire, confirmation JavaScript côté client |
| Sessions distinctes | `auth.php` | clés de session différentes pour lecteur (`lecteur_id`) et administrateur (`admin_id`) |
| Regénération d'ID de session | `connecterLecteur()`, `connecterAdmin()` | `session_regenerate_id(true)` après authentification, contre la fixation de session |
| Validation serveur | chaque page de formulaire | contrôle systématique des champs avant toute écriture en base, indépendamment de la validation JavaScript |
| Validation client | `main.js` | confort UX uniquement, jamais la seule ligne de défense |

## 5. Choix techniques

- **PHP procédural structuré**, sans framework, conformément à la contrainte
  du cahier des charges. La structure en fonctions (`includes/functions.php`,
  `includes/auth.php`) apporte néanmoins une séparation claire des
  responsabilités sans la complexité d'un framework MVC complet.
- **PDO plutôt que MySQLi** : API orientée objet, portable vers d'autres
  SGBD, et gestion homogène des requêtes préparées.
- **CSS natif avec variables** plutôt qu'un framework CSS, pour respecter la
  contrainte d'écoconception (aucune librairie externe chargée) et garder un
  poids de page minimal.
- **JavaScript natif (vanilla)** : aucune dépendance externe, code
  directement lisible et pédagogique.
- **Recherche combinée titre/auteur** avec un seul champ `LIKE` sur les deux
  colonnes, pour une expérience de recherche simple et intuitive côté
  utilisateur.

## 6. Améliorations possibles

- Ajout d'une pagination sur les résultats de recherche et le tableau
  d'administration pour un catalogue de grande taille.
- Gestion d'un rôle "réservation" avec file d'attente lorsque tous les
  exemplaires d'un livre sont empruntés.
- Upload d'une image de couverture pour chaque livre (le champ
  `image_couverture` est déjà prévu dans le schéma de base de données).
- Envoi d'un e-mail de confirmation lors de l'inscription d'un lecteur.
- Ajout d'un système de limitation des tentatives de connexion (protection
  contre les attaques par force brute).
- Mise en place de tests automatisés (PHPUnit) pour les fonctions de
  `includes/`.
