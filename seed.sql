USE clubhub;

DELETE FROM registrations;
DELETE FROM events;
DELETE FROM users;
ALTER TABLE registrations AUTO_INCREMENT = 1;
ALTER TABLE events AUTO_INCREMENT = 1;
ALTER TABLE users AUTO_INCREMENT = 1;

INSERT INTO users (name, email, password_hash) VALUES
('Amine Ben Salah', 'amine@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Sarra Trabelsi', 'sarra@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Yasmine Jrad', 'yasmine@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Omar Khaldi', 'omar@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Ines Gharbi', 'ines@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Nadir Mejri', 'nadir@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC'),
('Leila Ayari', 'leila@campus.example', '$2y$12$9YKBycsyS2sCGQ/WyKJpn.xLOvemN5Odiw3M9.0gecBIBZaVEknuC');

INSERT INTO events (title, club, location, description, programme, starts_at, ends_at, capacity) VALUES
('Atelier Arduino pour debutants', 'Club Robotique', 'Salle B204', 'Decouvrez les bases de l''electronique et de la programmation Arduino.', 'Accueil\nPresentation\nAtelier pratique', NOW() + INTERVAL 3 DAY, NOW() + INTERVAL 3 DAY + INTERVAL 2 HOUR, 20),
('Sortie photo en ville', 'Club Photo', 'Entree principale', 'Une balade photographique guidee dans le centre-ville.', 'Briefing\nSortie terrain\nRetour photo', NOW() + INTERVAL 6 DAY, NOW() + INTERVAL 6 DAY + INTERVAL 3 HOUR, 15),
('Conference : l''IA dans l''industrie', 'Club IA', 'Amphitheatre A', 'Echanges autour des cas d''usage de l''IA dans les entreprises.', 'Introduction\nCas industriels\nQuestions', NOW() + INTERVAL 10 DAY, NOW() + INTERVAL 10 DAY + INTERVAL 90 MINUTE, 120),
('Tournoi blitz inter promo', 'Club Echecs', 'Foyer des etudiants', 'Tournoi rapide ouvert a tous les niveaux.', 'Inscription sur place\n8 rondes\nRemise des prix', NOW() + INTERVAL 13 DAY, NOW() + INTERVAL 13 DAY + INTERVAL 4 HOUR, 1),
('Hackathon impact social', 'Club Entrepreneuriat', 'Salle C101', 'Un week-end pour imaginer des solutions utiles.', 'Formation des equipes\nDeveloppement\nPresentation', NOW() + INTERVAL 20 DAY, NOW() + INTERVAL 20 DAY + INTERVAL 8 HOUR, 40),
('Soiree jeux anciens', 'Club Jeux', 'Foyer', 'Soiree conviviale autour de jeux classiques.', 'Accueil\nTournoi\nCloture', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 2 DAY + INTERVAL 3 HOUR, 25),
('Introduction a la robotique', 'Club Robotique', 'Laboratoire R1', 'Premiere initiation a la construction de robots.', 'Demonstration\nAssemblage\nTests', NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 10 DAY + INTERVAL 2 HOUR, 12);

INSERT INTO registrations (user_id, event_id, motivation) VALUES
(1, 1, 'Apprendre a programmer'),
(1, 3, 'Interet pour l''IA'),
(2, 3, 'Decouvrir les usages industriels'),
(2, 5, 'Projet social'),
(3, 4, 'Derniere place'),
(4, 6, 'Souvenir du club');

