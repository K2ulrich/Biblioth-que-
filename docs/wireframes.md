# Wireframes — Bibliothèque en Ligne

Ce document présente les maquettes filaires (wireframes) de toutes les pages du site,
en version desktop et en version mobile, avec la description de leur disposition et
de leur navigation.

---

## 1. Accueil (`index.php`)

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne     Accueil  Recherche  Connexion    │
├──────────────────────────────────────────────────────────────┤
│                                                                │
│              Bienvenue à la Bibliothèque en Ligne             │
│        Consultez notre catalogue de X ouvrages...             │
│                                                                │
│        [ Rechercher un titre ou un auteur...  ] [Rechercher]  │
│                                                                │
├──────────────────────────────────────────────────────────────┤
│  Comment utiliser le site ?                                   │
│  ┌───────────┐ ┌───────────┐ ┌───────────┐ ┌───────────┐      │
│  │1.Rechercher│ │2.Consulter│ │3.Emprunter│ │4.Suivre   │      │
│  └───────────┘ └───────────┘ └───────────┘ └───────────┘      │
├──────────────────────────────────────────────────────────────┤
│              © 2026 Bibliothèque en Ligne                     │
└──────────────────────────────────────────────────────────────┘
```

**Navigation** : le champ de recherche envoie vers `pages/recherche.php?q=...`.
Le lien "Connexion" est remplacé par le prénom du lecteur et un lien "Déconnexion"
lorsqu'un lecteur est connecté ; un lien "Administration" apparaît si un
administrateur est connecté.

### Mobile (< 600px)
```
┌────────────────────────┐
│ 📚 Biblio.      [ ☰ ]  │
├────────────────────────┤
│  Bienvenue à la        │
│  Bibliothèque en Ligne │
│  Consultez notre...    │
│                        │
│ [ Rechercher...      ] │
│ [    Rechercher     ]  │
├────────────────────────┤
│ Comment utiliser le    │
│ site ?                 │
│ ┌────────────────────┐ │
│ │ 1. Rechercher      │ │
│ └────────────────────┘ │
│ ┌────────────────────┐ │
│ │ 2. Consulter       │ │
│ └────────────────────┘ │
├────────────────────────┤
│  © 2026 Biblio en Ligne│
└────────────────────────┘
```
Le menu ☰ déplie la navigation en colonne (Accueil, Recherche, Connexion...).

---

## 2. Recherche (`pages/recherche.php`)

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne     Accueil  Recherche  Connexion    │
├──────────────────────────────────────────────────────────────┤
│  Recherche                                                    │
│  [ Rechercher un titre ou un auteur...    ] [Rechercher]      │
│                                                                │
│  3 résultat(s) pour « tolkien »                                │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐              │
│  │ Titre livre │ │ Titre livre │ │ Titre livre │              │
│  │ de Auteur   │ │ de Auteur   │ │ de Auteur   │              │
│  │ 3 exempl.   │ │ 0 exempl.   │ │ 2 exempl.   │              │
│  │[Voir détails]│ │[Voir détails]│ │[Voir détails]│            │
│  └─────────────┘ └─────────────┘ └─────────────┘              │
└──────────────────────────────────────────────────────────────┘
```

**Navigation** : chaque carte mène à `pages/details.php?id=...`.
Si aucun terme n'est saisi, un message invite à lancer une recherche.
Si aucun résultat ne correspond, un message "Aucun livre ne correspond" s'affiche.

### Mobile
Les cartes résultats passent d'une grille à 3 colonnes à une colonne unique,
empilées verticalement, chacune pleine largeur.

---

## 3. Résultats de recherche

La page de résultats est intégrée à `pages/recherche.php` (le formulaire de
recherche et la liste des résultats cohabitent sur la même page, rechargée en
GET), conformément à l'architecture définie dans le cahier des charges.

---

## 4. Détails d'un livre (`pages/details.php`)

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne     Accueil  Recherche  Connexion    │
├──────────────────────────────────────────────────────────────┤
│  ← Retour aux résultats                                       │
│  ┌──────────────────────────────────────────────────────┐    │
│  │ Titre du livre                                         │    │
│  │ de Nom Auteur                                          │    │
│  │                                                          │    │
│  │ Description                                             │    │
│  │ Texte complet de la description...                      │    │
│  │                                                          │    │
│  │ Maison d'édition        Gallimard                       │    │
│  │ Exemplaires disponibles 5                               │    │
│  │                                                          │    │
│  │ [ Ajouter à ma liste de lecture ]                        │    │
│  └──────────────────────────────────────────────────────┘    │
└──────────────────────────────────────────────────────────────┘
```

**Navigation** : le bouton "Ajouter à ma liste de lecture" n'est visible et actif
que si un lecteur est connecté et si le livre a au moins un exemplaire disponible.
Sinon, un lien invite à se connecter.

### Mobile
La fiche occupe toute la largeur de l'écran ; les libellés et valeurs de la liste
de définitions (`dl`) restent empilés verticalement (comportement natif du HTML).

---

## 5. Connexion / Inscription (`pages/connexion.php`)

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne     Accueil  Recherche               │
├──────────────────────────────────────────────────────────────┤
│  ┌─────────────────────┐   ┌─────────────────────────────┐    │
│  │ Connexion           │   │ Inscription                 │    │
│  │ Email    [........] │   │ Nom       [.............]   │    │
│  │ Mot de p.[........] │   │ Prénom    [.............]   │    │
│  │ [ Se connecter ]    │   │ Email     [.............]   │    │
│  │                     │   │ Mot de p. [.............]   │    │
│  │                     │   │ [ S'inscrire ]              │    │
│  └─────────────────────┘   └─────────────────────────────┘    │
└──────────────────────────────────────────────────────────────┘
```

### Mobile
Les deux cartes (connexion / inscription) passent en une seule colonne, la
carte "Connexion" au-dessus de la carte "Inscription".

---

## 6. Liste de lecture (`pages/liste-lecture.php`)

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne  ... Ma liste de lecture  Bonjour... │
├──────────────────────────────────────────────────────────────┤
│  Ma liste de lecture                                          │
│  ┌─────────────┐ ┌─────────────┐                              │
│  │ Titre livre │ │ Titre livre │                              │
│  │ de Auteur   │ │ de Auteur   │                              │
│  │ Emprunté le │ │ Emprunté le │                              │
│  │[Voir][Retirer]│ │[Voir][Retirer]│                          │
│  └─────────────┘ └─────────────┘                              │
└──────────────────────────────────────────────────────────────┘
```
Accès réservé : redirection vers `pages/connexion.php` si aucun lecteur n'est
connecté.

### Mobile
Une seule carte par ligne, boutons "Voir la fiche" et "Retirer" empilés ou
côte à côte selon la largeur disponible.

---

## 7. Ajouter un livre (`pages/ajouter.php`) — Administration

### Desktop
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne              ... Administration      │
├──────────────────────────────────────────────────────────────┤
│  Ajouter un livre                                              │
│  Titre              [.......................]                 │
│  Auteur             [.......................]                 │
│  Description        [.......................]                 │
│                      [.......................]                 │
│  Maison d'édition    [.......................]                 │
│  Nombre d'exemplaires[...]                                     │
│  [ Ajouter le livre ]  [ Annuler ]                             │
└──────────────────────────────────────────────────────────────┘
```
Accès réservé à l'administrateur connecté (redirection sinon vers `admin.php`).

### Mobile
Formulaire pleine largeur, un champ par ligne, boutons empilés.

---

## 8. Modifier un livre (`pages/modifier.php`) — Administration

Même disposition que la page "Ajouter un livre", avec les champs pré-remplis
à partir des données existantes du livre, et le bouton "Enregistrer les
modifications" à la place de "Ajouter le livre".

---

## 9. Supprimer un livre — Administration

La suppression n'a pas de page dédiée : elle est déclenchée depuis le tableau
de bord (`pages/admin.php`) par un bouton "Supprimer" dans chaque ligne du
tableau. Une boîte de confirmation JavaScript s'affiche avant l'envoi du
formulaire POST vers `pages/supprimer.php`.

```
┌────────────────────────────────────────┐
│  Supprimer définitivement « Titre » ?   │
│              [Annuler]  [OK]            │
└────────────────────────────────────────┘
```

---

## 10. Administration (`pages/admin.php`)

### Desktop — non connecté
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne                                       │
├──────────────────────────────────────────────────────────────┤
│           Connexion administrateur                             │
│           Identifiant   [...................]                  │
│           Mot de passe  [...................]                  │
│           [ Se connecter ]                                     │
└──────────────────────────────────────────────────────────────┘
```

### Desktop — connecté (tableau de bord)
```
┌──────────────────────────────────────────────────────────────┐
│ 📚 Bibliothèque en Ligne          ... Administration           │
├──────────────────────────────────────────────────────────────┤
│  Tableau de bord — Catalogue        [ + Ajouter un livre ]     │
│  ┌────────────────────────────────────────────────────────┐   │
│  │ Titre        │ Auteur      │ Exempl. │ Actions          │   │
│  ├────────────────────────────────────────────────────────┤   │
│  │ Le Petit...  │ Saint-Exup. │   5     │ [Modifier][Supp.]│   │
│  │ 1984         │ Orwell      │   3     │ [Modifier][Supp.]│   │
│  └────────────────────────────────────────────────────────┘   │
└──────────────────────────────────────────────────────────────┘
```

### Mobile
Le tableau devient défilable horizontalement (`overflow-x: auto`) pour rester
lisible sans casser la mise en page sur petit écran.
