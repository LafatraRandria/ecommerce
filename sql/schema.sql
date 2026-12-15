-- sql/schema.sql
-- Création de la base : sqlite3 data/shop.db < sql/schema.sql
-- (attention : les DROP effacent les données existantes)

PRAGMA foreign_keys = OFF;
DROP TABLE IF EXISTS photo_produit;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
PRAGMA foreign_keys = ON;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');


CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);


INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring',    120.00, 'Veste légère pour le printemps, coupe classique et tissu confortable.', 5, 'men-01.jpg',   1),
('Air Force 1 X',      90.00, 'Baskets montantes très confortables, parfaites pour tous les jours.',  4, 'men-02.jpg',   1),
('Love Nana ‘20',     150.00, 'Pièce de la collection 2020, finitions soignées et look moderne.',     5, 'men-03.jpg',   1),
('New Green Jacket',   75.00, 'Veste verte pour la mi-saison, doublure douce et deux poches.',        5, 'women-01.jpg', 2),
('Classic Dress',      45.00, 'Robe simple et élégante, à porter en toute occasion.',                 4, 'women-02.jpg', 2),
('Spring Collection', 130.00, 'Ensemble de la collection de printemps, tissu léger et respirant.',    3, 'women-03.jpg', 2),
('School Collection',  80.00, 'Tenue complète pour la rentrée, solide et facile à laver.',            5, 'kid-01.jpg',   3),
('Summer Cap',         12.00, 'Casquette légère pour protéger les enfants du soleil en été.',         4, 'kid-02.jpg',   3),
('Classic Kid',        30.00, 'Tee-shirt confortable aux couleurs vives pour les petits.',            4, 'kid-03.jpg',   3);


CREATE TABLE photo_produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    produit_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produit(id)
);


INSERT INTO photo_produit (produit_id, fichier) VALUES
(1, 'men-01.jpg'),   (1, 'single-product-01.jpg'),
(2, 'men-02.jpg'),   (2, 'single-product-02.jpg'),
(3, 'men-03.jpg'),   (3, 'single-product-01.jpg'),
(4, 'women-01.jpg'), (4, 'single-product-02.jpg'),
(5, 'women-02.jpg'), (5, 'single-product-01.jpg'),
(6, 'women-03.jpg'), (6, 'single-product-02.jpg'),
(7, 'kid-01.jpg'),   (7, 'single-product-01.jpg'),
(8, 'kid-02.jpg'),   (8, 'single-product-02.jpg'),
(9, 'kid-03.jpg'),   (9, 'single-product-01.jpg');