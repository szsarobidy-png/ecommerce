PRAGMA foreign_keys = ON;

-- ==================================
-- TABLE CATEGORIE
-- ==================================

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

-- Insertion des catégories sans doublons

INSERT INTO categorie (nom)
SELECT 'Men''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Men''s'
);

INSERT INTO categorie (nom)
SELECT 'Women''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Women''s'
);

INSERT INTO categorie (nom)
SELECT 'Kid''s'
WHERE NOT EXISTS (
    SELECT 1 FROM categorie WHERE nom = 'Kid''s'
);


-- ==================================
-- TABLE PRODUIT
-- ==================================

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


-- ==================================
-- PRODUITS MEN'S
-- ==================================

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Linen Shirt', 45000, 'Chemise elegante en lin.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Men''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Linen Shirt'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Men''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Knit Polo', 55000, 'Polo confortable et moderne.', 4, '',
       (SELECT id FROM categorie WHERE nom = 'Men''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Knit Polo'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Men''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Suede Jacket', 120000, 'Veste classique en style suede.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Men''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Suede Jacket'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Men''s')
);


-- ==================================
-- PRODUITS WOMEN'S
-- ==================================

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Satin Dress', 85000, 'Robe elegante en satin.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Women''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Satin Dress'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Women''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Soft Knit Cardigan', 65000, 'Cardigan doux et confortable.', 4, '',
       (SELECT id FROM categorie WHERE nom = 'Women''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Soft Knit Cardigan'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Women''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Classic Shoulder Bag', 75000, 'Sac a epaule au design classique.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Women''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Classic Shoulder Bag'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Women''s')
);


-- ==================================
-- PRODUITS KID'S
-- ==================================

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Linen Overalls', 40000, 'Salopette confortable pour enfant.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Kid''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Linen Overalls'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Kid''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Mini Knit Cardigan', 35000, 'Petit cardigan doux pour enfant.', 4, '',
       (SELECT id FROM categorie WHERE nom = 'Kid''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Mini Knit Cardigan'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Kid''s')
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
SELECT 'Pastel Cotton Dress', 45000, 'Robe en coton aux couleurs pastel.', 5, '',
       (SELECT id FROM categorie WHERE nom = 'Kid''s')
WHERE NOT EXISTS (
    SELECT 1 FROM produit
    WHERE nom = 'Pastel Cotton Dress'
    AND categorie_id = (SELECT id FROM categorie WHERE nom = 'Kid''s')
);

