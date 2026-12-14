SET NAMES utf8mb4;

DELETE FROM emprunts;
DELETE FROM membres;
DELETE FROM documents;
ALTER TABLE emprunts AUTO_INCREMENT = 1;
ALTER TABLE membres AUTO_INCREMENT = 1;
ALTER TABLE documents AUTO_INCREMENT = 1;

INSERT INTO documents (reference, type, titre, createur, isbn, duree_minutes, numero, statut) VALUES
('LIV-000001', 'livre', 'Dune', 'Frank Herbert', '9782158813992', NULL, NULL, 'disponible'),
('LIV-000002', 'livre', 'Les Misérables', 'Victor Hugo', '9782869879737', NULL, NULL, 'disponible'),
('LIV-000003', 'livre', 'Germinal', 'Émile Zola', '9782091141701', NULL, NULL, 'disponible'),
('LIV-000004', 'livre', 'Nana', 'Émile Zola', '9782753645561', NULL, NULL, 'disponible'),
('DVD-000001', 'dvd', 'Le Voyage de Chihiro', 'Hayao Miyazaki', NULL, 125, NULL, 'disponible'),
('DVD-000002', 'dvd', 'Les Choristes', 'Christophe Barratier', NULL, 97, NULL, 'disponible'),
('MAG-000001', 'magazine', 'Revue Horizons', '–', NULL, NULL, 12, 'disponible'),
('LIV-000005', 'livre_numerique', 'Initiation à PHP', 'A. Chariete', '9782815188449', NULL, NULL, 'disponible'),
('LIV-000006', 'livre', 'Le Petit Prince', 'Antoine de Saint-Exupéry', '9782729405571', NULL, NULL, 'disponible'),
('LIV-000007', 'livre', 'L''Étranger', 'Albert Camus', '9782616987166', NULL, NULL, 'disponible'),
('LIV-000008', 'livre', 'Le Rouge et le Noir', 'Stendhal', '9782897684693', NULL, NULL, 'disponible'),
('LIV-000009', 'livre', 'Madame Bovary', 'Gustave Flaubert', '9782788093207', NULL, NULL, 'disponible'),
('LIV-000010', 'livre', 'Le Comte de Monte-Cristo', 'Alexandre Dumas', '9782819672739', NULL, NULL, 'disponible'),
('LIV-000011', 'livre', 'Fondation', 'Isaac Asimov', '9782177848647', NULL, NULL, 'disponible'),
('LIV-000012', 'livre', 'Fahrenheit 451', 'Ray Bradbury', '9782887663448', NULL, NULL, 'disponible'),
('LIV-000013', 'livre_numerique', 'Apprendre JavaScript', 'M. Lenoir', '9782002978754', NULL, NULL, 'disponible'),
('LIV-000014', 'livre_numerique', 'SQL pour les débutants', 'S. Garnier', '9782347787684', NULL, NULL, 'disponible'),
('DVD-000003', 'dvd', 'Le Fabuleux Destin d''Amélie Poulain', 'Jean-Pierre Jeunet', NULL, 122, NULL, 'disponible'),
('DVD-000004', 'dvd', 'Intouchables', 'Olivier Nakache', NULL, 112, NULL, 'disponible'),
('DVD-000005', 'dvd', 'Le Grand Bleu', 'Luc Besson', NULL, 132, NULL, 'disponible'),
('DVD-000006', 'dvd', 'La Haine', 'Mathieu Kassovitz', NULL, 98, NULL, 'disponible'),
('DVD-000007', 'dvd', 'Taxi', 'Gérard Pirès', NULL, 86, NULL, 'disponible'),
('MAG-000002', 'magazine', 'Science et Vie Junior', '–', NULL, NULL, 41, 'disponible'),
('MAG-000003', 'magazine', 'Le Monde des Livres', '–', NULL, NULL, 27, 'disponible'),
('MAG-000004', 'magazine', 'Revue Horizons', '–', NULL, NULL, 13, 'disponible');

INSERT INTO membres (numero_carte, nom, email) VALUES
('CARTE-0001', 'Camille Martin', 'camille.martin@example.com'),
('CARTE-0002', 'Lucas Bernard', 'lucas.bernard@example.com'),
('CARTE-0003', 'Sofia Dubois', 'sofia.dubois@example.com'),
('CARTE-0004', 'Hugo Laurent', 'hugo.laurent@example.com'),
('CARTE-0005', 'Emma Moreau', 'emma.moreau@example.com');


INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le) VALUES
((SELECT id FROM documents WHERE reference = 'LIV-000003'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0002'), '2026-11-04', '2026-11-25'),
((SELECT id FROM documents WHERE reference = 'LIV-000001'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0001'), '2026-12-09', '2026-12-30'),
((SELECT id FROM documents WHERE reference = 'DVD-000001'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0003'), '2026-12-11', '2026-12-18');

INSERT INTO emprunts (document_id, membre_id, emprunte_le, retour_prevu_le, rendu_le) VALUES
((SELECT id FROM documents WHERE reference = 'LIV-000002'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0004'), '2026-10-15', '2026-11-05', '2026-10-30'),
((SELECT id FROM documents WHERE reference = 'LIV-000004'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0005'), '2026-11-14', '2026-12-05', '2026-11-30'),
((SELECT id FROM documents WHERE reference = 'DVD-000001'), (SELECT id FROM membres WHERE numero_carte = 'CARTE-0001'), '2026-10-25', '2026-11-01', '2026-10-30');

UPDATE documents SET statut = 'emprunte' WHERE reference IN ('LIV-000001', 'LIV-000003', 'DVD-000001');