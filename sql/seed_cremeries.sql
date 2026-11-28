-- Données de base du site : provinces, villes et catégories.
USE cremeries;

-- Provinces du Canada.
INSERT INTO provinces (name, code) VALUES ('Alberta', 'AB'), ('Colombie-Britannique', 'BC'), ('Île-du-Prince-Édouard', 'PE'), ('Manitoba', 'MB'), ('Nouveau-Brunswick', 'NB'), ('Nouvelle-Écosse', 'NS'), ('Ontario', 'ON'), ('Québec', 'QC'), ('Saskatchewan', 'SK'), ('Terre-Neuve-et-Labrador', 'NL'), ('Nunavut', 'NU'), ('Territoires du Nord-Ouest', 'NT'), ('Yukon', 'YT');

-- Villes avec l'id de leur province.
INSERT INTO cities (province_id, name) VALUES (8, 'Montréal'), (8, 'Québec'), (8, 'Sherbrooke'), (8, 'Magog'), (7, 'Toronto'), (7, 'Ottawa'), (2, 'Vancouver'), (1, 'Calgary'), (1, 'Edmonton'), (9, 'Regina'), (4, 'Winnipeg'), (6, 'Halifax');

-- Catégories par sorte ou restrictions.
INSERT INTO categories (name, type) VALUES ('Crème glacée', 'sorte'), ('Gelato', 'sorte'), ('Molle', 'sorte'), ('Yogourt glacé', 'sorte'), ('Sorbet', 'sorte'), ('Roulée', 'sorte'), ('Kulfi', 'sorte'), ('Paletas', 'sorte'), ('Granita', 'sorte'), ('Végane', 'restriction'), ('Sans produits laitiers', 'restriction'), ('Sans gluten', 'restriction'), ('Sans noix', 'restriction');