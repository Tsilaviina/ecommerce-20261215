PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

-- Étape 1 : catégories
CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

-- Étape 2 : produits (photo = photo principale, utilisée dans les listes)
CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);