CREATE TABLE categorie (
id
INTEGER PRIMARY KEY AUTOINCREMENT,
nom
TEXT NOT NULL,
description TEXT,
image
TEXT
);
INSERT INTO categorie (nom, description, image) VALUES
('Femmes', 'Des détails soignés, du jour au soir.',
'women-01.jpg'),
('Hommes', 'Des basiques solides et quelques audaces.',
'men-02.jpg'),
('Enfants', 'Confortable, résistant, prêt pour la récré.',
'kid-01.jpg');

INSERT INTO categorie (nom, description, image) VALUES
('Accessoires', 'Sacs, casquettes et petits détails.',
'baner-right-image-04.jpg');