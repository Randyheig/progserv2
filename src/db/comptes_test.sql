-- Comptes de test pour essayer la connexion.
-- À importer APRÈS script.sql et donnees_test.sql (phpMyAdmin, onglet Importer).
--
-- Mot de passe des deux comptes : password123
-- (dans la base, il est stocké haché avec password_hash(), jamais en clair)
--
-- - Admin       : equipe@skatearth.ch
-- - Utilisateur : user@skatearth.ch

-- Le compte admin "Equipe" existe déjà (donnees_test.sql) : on lui donne un vrai mot de passe haché
UPDATE utilisateur
SET mot_de_passe = '$2y$10$seHIRgDjnHD/2N/jPOZuN.x2nzqhdJDxDuY.fDT9ODv2kKfbMg8gi'
WHERE mail_telephone = 'equipe@skatearth.ch';

-- Un compte utilisateur normal, créé une seule fois
INSERT INTO utilisateur (nom, prenom, mail_telephone, npa, mot_de_passe, role)
SELECT 'Test', 'User', 'user@skatearth.ch', '1000', '$2y$10$seHIRgDjnHD/2N/jPOZuN.x2nzqhdJDxDuY.fDT9ODv2kKfbMg8gi', 'user'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM utilisateur WHERE mail_telephone = 'user@skatearth.ch');
