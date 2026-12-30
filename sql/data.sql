-- ============================================================
-- data.sql
-- Bibliothèque en Ligne - Données de test
-- À exécuter après schema.sql
-- ============================================================

USE bibliotheque_en_ligne;

-- ------------------------------------------------------------
-- Livres
-- ------------------------------------------------------------
INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupéry',
 'Un aviateur en panne dans le désert rencontre un jeune prince venu d''une autre planète. Un conte poétique sur l''amitié, l''amour et le sens de la vie.',
 'Gallimard', 5),

('1984', 'George Orwell',
 'Dans une société totalitaire surveillée par Big Brother, Winston Smith tente de préserver sa liberté de pensée. Un roman d''anticipation devenu culte.',
 'Secker & Warburg', 3),

('Les Misérables', 'Victor Hugo',
 'L''histoire de Jean Valjean, ancien bagnard en quête de rédemption, dans la France du XIXe siècle marquée par la misère sociale et les révoltes populaires.',
 'A. Lacroix', 4),

('L''Étranger', 'Albert Camus',
 'Meursault, employé à Alger, mène une existence indifférente jusqu''à ce qu''un meurtre commis sous le soleil bouleverse son destin.',
 'Gallimard', 6),

('Harry Potter à l''école des sorciers', 'J.K. Rowling',
 'Harry Potter découvre à onze ans qu''il est un sorcier et intègre l''école de Poudlard, où l''attendent magie, amitié et un terrible secret.',
 'Bloomsbury', 8),

('Le Seigneur des Anneaux', 'J.R.R. Tolkien',
 'Frodon Sacquet doit détruire l''Anneau Unique pour sauver la Terre du Milieu de l''emprise du seigneur des ténèbres Sauron.',
 'Allen & Unwin', 2),

('Vingt mille lieues sous les mers', 'Jules Verne',
 'Le professeur Aronnax embarque à bord du Nautilus, sous-marin visionnaire commandé par le mystérieux capitaine Nemo.',
 'Hetzel', 3),

('Notre-Dame de Paris', 'Victor Hugo',
 'Dans le Paris médiéval, les destins de Quasimodo, Esmeralda et Frollo se croisent autour de la cathédrale Notre-Dame.',
 'Gosselin', 0),

('Dune', 'Frank Herbert',
 'Sur la planète désertique Arrakis, Paul Atréides doit affronter son destin au cœur d''un conflit pour le contrôle de l''épice la plus précieuse de l''univers.',
 'Chilton Books', 4),

('Le Comte de Monte-Cristo', 'Alexandre Dumas',
 'Edmond Dantès, injustement emprisonné, s''évade et se venge méthodiquement de ceux qui ont brisé sa vie, devenu immensément riche sous une nouvelle identité.',
 'Pétion', 3);

-- ------------------------------------------------------------
-- Lecteurs (mot de passe en clair pour tous : "motdepasse123")
-- Hash généré avec password_hash('motdepasse123', PASSWORD_BCRYPT)
-- ------------------------------------------------------------
INSERT INTO lecteurs (nom, prenom, email, mot_de_passe) VALUES
('Dupont', 'Ulrich', 'ulrich.dupont@example.com', '$2b$12$D6.G9JMwMMDSTvw.LjsQs.lnlfxLjDZl6fvyy5cx29XDyKNyB/sVO'),
('Martin', 'Lucas', 'lucas.martin@example.com', '$2b$12$D6.G9JMwMMDSTvw.LjsQs.lnlfxLjDZl6fvyy5cx29XDyKNyB/sVO'),
('Bernard', 'Sophie', 'sophie.bernard@example.com', '$2b$12$D6.G9JMwMMDSTvw.LjsQs.lnlfxLjDZl6fvyy5cx29XDyKNyB/sVO');

-- ------------------------------------------------------------
-- Administrateur (mot de passe : "admin123")
-- ------------------------------------------------------------
INSERT INTO administrateurs (identifiant, mot_de_passe) VALUES
('admin', '$2b$12$F4o6DYH/bVt8xVJ4XaxIx.DxyxSap3PG75ppawjtcBx6CLrC6KoSC');

-- ------------------------------------------------------------
-- Liste de lecture (exemples d'emprunts)
-- ------------------------------------------------------------
INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES
(1, 1, '2026-05-02', '2026-05-20'),
(5, 1, '2026-06-10', NULL),
(2, 2, '2026-06-15', NULL),
(9, 3, '2026-06-20', NULL);
