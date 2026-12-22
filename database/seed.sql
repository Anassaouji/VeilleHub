
use veillehub;
INSERT INTO formateurs (nom, prenom, email) VALUES
('Amrani', 'Youssef', 'youssef.amrani@example.com'),
('Bennani', 'Salma', 'salma.bennani@example.com'),
('Idrissi', 'Omar', 'omar.idrissi@example.com');

INSERT INTO sujets
(titre, categorie, difficulte, description, formateur_id)
VALUES ('Flexbox et CSS Grid', 'front', 1,'Les techniques de mise en page CSS', 1),
('JavaScript DOM', 'front', 2,'Manipulation dynamique du DOM', 1),
('Les Promises en JavaScript', 'front', 3,'Gestion des opérations asynchrones', 1),
('PHP et PDO', 'back', 2,'Connexion PHP à une base de données', 2),
('Les API REST', 'back', 3,'Principes et fonctionnement des API REST', 2),
('Les jointures SQL', 'bdd', 2,'Comprendre INNER JOIN et LEFT JOIN', 2),
('Docker et les conteneurs', 'outils', 2,'Introduction à la conteneurisation', 3),
('Git et Git Flow', 'outils', 1,'Gestion des versions et des branches', 3),
('La communication en équipe', 'soft_skills', 1,'Améliorer la communication professionnelle', 3),
('Les transactions SQL', 'bdd', 3,'Comprendre les transactions et les propriétés ACID', 2);


INSERT INTO apprenants (nom, prenom, email) VALUES
('Alami', 'Anass', 'anass.alami@example.com'),
('Berrada', 'Mohamed', 'mohamed.berrada@example.com'),
('Alaoui', 'Sara', 'sara.alaoui@example.com'),
('Tazi', 'Hamza', 'hamza.tazi@example.com'),
('Fassi', 'Imane', 'imane.fassi@example.com'),
('Mansouri', 'Yassine', 'yassine.mansouri@example.com'),
('Naciri', 'Aya', 'aya.naciri@example.com'),
('Chafai', 'Mehdi', 'mehdi.chafai@example.com'),
('Bouzid', 'Oumaima', 'oumaima.bouzid@example.com'),
('Karimi', 'Amine', 'amine.karimi@example.com'),
('Rami', 'Hajar', 'hajar.rami@example.com'),
('Sabri', 'Zakaria', 'zakaria.sabri@example.com');

INSERT INTO presentations (apprenant_id, sujet_id, date_presentation, note, feedback)
VALUES (1, 1, '2026-12-01', 16, 'Bonne présentation'),
(2, 2, '2026-12-02', 14, 'Exemples à améliorer'),
(3, 3, '2026-12-03', 18, 'Excellente maîtrise'),
(4, 4, '2026-12-04', 15, 'Explication claire'),
(5, 5, '2026-12-07', 17, 'Très bonne préparation'),
(6, 6, '2026-12-08', 13, 'Manque de pratique'),
(7, 7, '2026-12-09', 19, 'Excellent travail'),
(8, 8, '2026-12-10', 12, 'Sujet à approfondir'),
(9, 1, '2026-12-11', 16.50, 'Bonne démonstration'),
(10, 2, '2026-12-14', 15.50, 'Présentation structurée'),
(11, 3, '2026-12-15', 18.50, 'Très bonne maîtrise'),
(1, 6, '2026-12-16', 17, 'Exemples pertinents'),
(2, 7, '2026-12-22', NULL, NULL),
(3, 8, '2026-12-23', NULL, NULL),
(4, 5, '2026-12-24', NULL, NULL);


