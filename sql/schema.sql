CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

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

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Veste classique pour le printemps.', 5, 'men-01-thumb.jpg', 1),
('Air Force 1 X', 90.00, 'Chaussures confortables pour tous les jours.', 4, 'men-02-thumb.jpg', 1),
('Love Nana ''20', 75.00, 'T-shirt léger en coton.', 3, 'men-03-thumb.jpg', 1),
('Summer Dress', 80.00, 'Robe légère pour l''été.', 5, 'women-01-thumb.jpg', 2),
('Elegant Bag', 110.00, 'Sac à main élégant.', 4, 'women-02-thumb.jpg', 2),
('Casual Shoes', 95.00, 'Chaussures décontractées.', 4, 'women-03-thumb.jpg', 2),
('Kids Hoodie', 45.00, 'Sweat à capuche pour enfant.', 5, 'kid-01-thumb.jpg', 3),
('Kids Sneakers', 50.00, 'Baskets légères pour enfant.', 4, 'kid-02-thumb.jpg', 3),
('Kids T-shirt', 25.00, 'T-shirt coloré pour enfant.', 3, 'kid-03-thumb.jpg', 3);
