-- Schéma initial du TD E-commerce FlightPHP
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom)
SELECT 'Men''s' WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Men''s');
INSERT INTO categorie (nom)
SELECT 'Women''s' WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Women''s');
INSERT INTO categorie (nom)
SELECT 'Kid''s' WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Kid''s');

-- Table des produits
CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER CHECK (note BETWEEN 1 AND 5),
    photo TEXT DEFAULT '',
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

-- Produits Men's
INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
VALUES
('Linen Shirt', 45000, 'Chemise elegante en lin.', 5, '', (SELECT id FROM categorie WHERE nom = 'Men''s')),
('Knit Polo', 55000, 'Polo confortable et moderne.', 4, '', (SELECT id FROM categorie WHERE nom = 'Men''s')),
('Suede Jacket', 120000, 'Veste classique en style suede.', 5, '', (SELECT id FROM categorie WHERE nom = 'Men''s'));

-- Produits Women's
INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
VALUES
('Satin Dress', 85000, 'Robe elegante en satin.', 5, '', (SELECT id FROM categorie WHERE nom = 'Women''s')),
('Soft Knit Cardigan', 65000, 'Cardigan doux et confortable.', 4, '', (SELECT id FROM categorie WHERE nom = 'Women''s')),
('Classic Shoulder Bag', 75000, 'Sac a epaule au design classique.', 5, '', (SELECT id FROM categorie WHERE nom = 'Women''s'));

-- Produits Kid's
INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
VALUES
('Linen Overalls', 40000, 'Salopette confortable pour enfant.', 5, '', (SELECT id FROM categorie WHERE nom = 'Kid''s')),
('Mini Knit Cardigan', 35000, 'Petit cardigan doux pour enfant.', 4, '', (SELECT id FROM categorie WHERE nom = 'Kid''s')),
('Pastel Cotton Dress', 45000, 'Robe en coton aux couleurs pastel.', 5, '', (SELECT id FROM categorie WHERE nom = 'Kid''s'));

