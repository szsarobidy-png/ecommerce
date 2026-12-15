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
