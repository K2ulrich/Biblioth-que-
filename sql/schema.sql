-- ============================================================
-- schema.sql
-- Bibliothèque en Ligne - Structure de la base de données
-- SGBD : MySQL / MariaDB
-- ============================================================

CREATE DATABASE IF NOT EXISTS bibliotheque_en_ligne
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bibliotheque_en_ligne;

-- ------------------------------------------------------------
-- Table : livres
-- Catalogue des ouvrages de la bibliothèque
-- ------------------------------------------------------------
CREATE TABLE livres (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    titre              VARCHAR(100) NOT NULL,
    auteur             VARCHAR(100) NOT NULL,
    description        TEXT NOT NULL,
    maison_edition     VARCHAR(100) NOT NULL,
    nombre_exemplaire  INT NOT NULL DEFAULT 0,
    image_couverture   VARCHAR(255) DEFAULT NULL,
    date_ajout         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_titre (titre),
    INDEX idx_auteur (auteur)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : lecteurs
-- Comptes des lecteurs inscrits (espace public)
-- ------------------------------------------------------------
CREATE TABLE lecteurs (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    email            VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe     VARCHAR(255) NOT NULL,
    date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : administrateurs
-- Comptes du personnel de la bibliothèque (back-office)
-- ------------------------------------------------------------
CREATE TABLE administrateurs (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    identifiant    VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe   VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Table : liste_lecture
-- Association lecteur <-> livre (emprunts / liste de lecture)
-- ------------------------------------------------------------
CREATE TABLE liste_lecture (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    id_livre       INT NOT NULL,
    id_lecteur     INT NOT NULL,
    date_emprunt   DATE NOT NULL,
    date_retour    DATE DEFAULT NULL,
    CONSTRAINT fk_liste_lecture_livre
        FOREIGN KEY (id_livre) REFERENCES livres(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_liste_lecture_lecteur
        FOREIGN KEY (id_lecteur) REFERENCES lecteurs(id)
        ON DELETE CASCADE,
    INDEX idx_lecteur (id_lecteur),
    INDEX idx_livre (id_livre)
) ENGINE=InnoDB;
