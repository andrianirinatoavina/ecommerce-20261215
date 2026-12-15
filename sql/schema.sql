PRAGMA foreign_keys = ON;
DROP TABLE IF EXISTS photo_produit;
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
CREATE TABLE categorie (id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT NOT NULL UNIQUE);
CREATE TABLE produit (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nom TEXT NOT NULL,
 prix REAL NOT NULL CHECK(prix > 0),
 description TEXT NOT NULL DEFAULT '',
 note INTEGER NOT NULL DEFAULT 5 CHECK(note BETWEEN 1 AND 5),
 photo TEXT NOT NULL DEFAULT '',
 categorie_id INTEGER NOT NULL,
 FOREIGN KEY(categorie_id) REFERENCES categorie(id) ON DELETE RESTRICT
);
CREATE TABLE photo_produit (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 produit_id INTEGER NOT NULL,
 fichier TEXT NOT NULL,
 FOREIGN KEY(produit_id) REFERENCES produit(id) ON DELETE CASCADE
);
INSERT INTO categorie(nom) VALUES ('Men''s'),('Women''s'),('Kid''s');
INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES
('Classic Spring',120000,'Chemise légère et élégante pour le quotidien.',5,'men-01.jpg',1),
('Air Force 1 X',180000,'Sneakers confortables au style intemporel.',4,'men-02.jpg',1),
('Love Nana 20',95000,'T-shirt moderne en coton doux.',5,'men-03.jpg',1),
('New Green Jacket',155000,'Veste casual pour un look contemporain.',5,'women-01.jpg',2),
('Classic Dress',145000,'Robe élégante adaptée à toutes les occasions.',4,'women-02.jpg',2),
('Spring Collection',110000,'Tenue légère et confortable.',5,'women-03.jpg',2),
('School Collection',85000,'Ensemble pratique pour les enfants.',5,'kid-01.jpg',3),
('Summer Cap',35000,'Casquette légère pour les journées ensoleillées.',4,'kid-02.jpg',3),
('Classic Kid',70000,'Vêtement confortable pour tous les jours.',5,'kid-03.jpg',3);

INSERT INTO photo_produit(produit_id,fichier) VALUES (1,'men-02.jpg'),(2,'men-03.jpg'),(3,'men-01.jpg'),(4,'women-02.jpg'),(5,'women-03.jpg'),(6,'women-01.jpg'),(7,'kid-02.jpg'),(8,'kid-03.jpg'),(9,'kid-01.jpg');
