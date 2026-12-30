# CAHIER DES CHARGES
## Projet : Site Web pour une Bibliothèque en Ligne

**Version** : 1.0
**Type de projet** : Projet individuel de fin de formation — niveau intermédiaire
**Durée estimée** : 10 heures
**Modalité de remise** : Archive ZIP ou dépôt GitHub

---

## 1. Présentation

Ce document constitue le cahier des charges du projet "Bibliothèque en Ligne", réalisé
dans le cadre d'une formation en développement web. Il définit précisément le périmètre
fonctionnel, technique et qualité du site à livrer.

## 2. Contexte

Les bibliothèques municipales et associatives ont de plus en plus besoin d'un point
d'accès numérique permettant à leurs usagers de consulter le catalogue à distance,
sans devoir se déplacer pour savoir si un ouvrage est disponible. Ce projet simule la
création d'un tel outil pour une bibliothèque fictive : consultation du catalogue,
recherche, gestion d'une liste de lecture personnelle, et back-office de gestion des
livres pour le personnel de la bibliothèque.

## 3. Objectifs

- Permettre à tout visiteur de rechercher un livre par titre ou par auteur
- Permettre à un lecteur inscrit de constituer une liste de lecture personnelle
- Permettre à un administrateur de gérer le catalogue (ajout, modification, suppression)
- Garantir un site sécurisé, responsive et accessible

## 4. Besoins fonctionnels

### 4.1 Espace public (visiteur / lecteur)
| Fonctionnalité | Description |
|---|---|
| Accueil | Présentation de la bibliothèque + formulaire de recherche |
| Recherche | Recherche par titre OU auteur (partielle, insensible à la casse) |
| Résultats | Liste des livres correspondants avec accès à la fiche détaillée |
| Détails d'un livre | Fiche complète (titre, auteur, description, éditeur, exemplaires) |
| Ajout à la liste de lecture | Depuis la fiche détail, si le lecteur est connecté |
| Liste de lecture | Consultation et retrait des livres de sa liste |
| Connexion / Inscription | Authentification par email (table `lecteurs`) |
| Déconnexion | Fin de session sécurisée |

### 4.2 Espace administration (back-office)
| Fonctionnalité | Description |
|---|---|
| Connexion admin | Authentification séparée, distincte des lecteurs |
| Liste des livres | Vue d'ensemble avec actions Modifier / Supprimer |
| Ajouter un livre | Formulaire complet avec validation serveur |
| Modifier un livre | Formulaire pré-rempli |
| Supprimer un livre | Suppression avec confirmation obligatoire |

## 5. Besoins techniques

- Le site doit fonctionner sur les navigateurs modernes (Chrome, Firefox, Edge)
- Le site doit être responsive : mobile (< 600px), tablette (600–1024px), desktop (> 1024px)
- Toutes les interactions avec la base de données doivent utiliser PDO et des requêtes préparées
- Les mots de passe doivent être hashés (`password_hash`/`password_verify`), jamais stockés en clair
- Le code doit être commenté et organisé selon une architecture séparant logique métier
  et pages publiques

## 6. Technologies utilisées

| Couche | Technologie |
|---|---|
| Structure | HTML5 sémantique |
| Style | CSS3 (Flexbox, Grid, variables CSS, media queries) |
| Interactivité | JavaScript natif (validation, confirmation, UX) |
| Traitement serveur | PHP 8.x (procédural structuré) |
| Base de données | MySQL/MariaDB via PDO |
| Administration BDD | phpMyAdmin |

## 7. Architecture

Le projet suit une architecture à deux niveaux :
- `includes/` : logique métier non exposée au navigateur (connexion DB, validations,
  fonctions utilitaires, authentification)
- `pages/` et `index.php` : points d'entrée du site

Cette séparation empêche l'accès direct aux fichiers de configuration sensibles
(identifiants de base de données notamment) depuis une URL.

## 8. Contraintes

- Respect strict de la structure de base de données imposée par l'énoncé
  (tables `livres`, `lecteurs`, `liste_lecture`), complétée par les clés
  primaires/étrangères nécessaires à son bon fonctionnement, et par une table
  `administrateurs` pour séparer le back-office des comptes lecteurs
- Pas de framework frontend ou backend : code natif exigé
- Écoconception : pages légères, pas de librairies superflues, images optimisées
- Accessibilité : contrastes suffisants, balises sémantiques, labels de formulaire

## 9. Sécurité

- Requêtes préparées PDO systématiques (protection injection SQL)
- Échappement de toute sortie utilisateur avec `htmlspecialchars()` (protection XSS)
- Sessions PHP pour l'authentification (lecteur et administrateur)
- Mots de passe hashés avec `password_hash()` (algorithme bcrypt)
- Suppression d'un livre uniquement en requête POST, avec confirmation
- Jeton CSRF sur tous les formulaires de modification de données
- Validation des données côté serveur (obligatoire) et côté client (confort UX)

## 10. Planning indicatif (10 heures)

| Phase | Durée estimée |
|---|---|
| Analyse + cahier des charges + wireframes | 1h30 |
| Conception base de données | 1h |
| Mise en place architecture + connexion PDO | 1h |
| Développement pages publiques (accueil, recherche, résultats, détails) | 2h30 |
| Développement authentification + liste de lecture | 1h30 |
| Développement back-office administration | 1h30 |
| Design CSS + responsive + JavaScript | 1h |
| Tests + documentation + README | 30 min |

## 11. Livrables

1. Cahier des charges (ce document)
2. Wireframes de toutes les pages (desktop + mobile)
3. Base de données (`schema.sql` + `data.sql`)
4. Code source complet (HTML, CSS, JS, PHP)
5. Documentation technique
6. README d'installation et de test
7. Plan de tests

## 12. Conclusion

Ce cahier des charges encadre un projet volontairement complet : il couvre la totalité
du cycle de vie d'un livre dans une bibliothèque numérique, de sa recherche par un
visiteur jusqu'à sa gestion par un administrateur, en intégrant les exigences de
sécurité et d'ergonomie attendues d'un site professionnel.
