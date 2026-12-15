CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom)
VALUES
    ('Men''s'),
    ('Women''s'),
    ('Kid''s');
