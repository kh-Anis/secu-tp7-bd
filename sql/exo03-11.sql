-- =====================================================================
-- TP7 - Persistance des données : exercices 1 à 11 (client SQL en console)
-- Cours : ProgWeb ch5 "Persistance des données"
-- =====================================================================

-- Exo 1 et 2 : installation et démarrage du SGBD MySQL (WampServer).
-- MySQL se lance comme un service en arrière-plan et écoute sur le port 3306 (voir slide 64).
-- Le SGBD est le serveur ; les clients SQL (console MySQL et phpMyAdmin) s'y connectent
-- sur localhost:3306 (voir slides 58 et 65).

-- Exo 3 : lancement du client SQL en console ("MySQL Command Line Client").
-- Utilisateur root, mot de passe vide : il suffit d'appuyer sur Entrée (voir slide 65).

-- Exo 4 : création de la base de données (LDD : CREATE DATABASE, voir slides 33 et 39).
-- Un SGBD peut gérer plusieurs bases de données (voir slide 29).
CREATE DATABASE db_persons;

-- Exo 5 : consultation de la liste des bases de données gérées par le SGBD (voir slide 29).
SHOW DATABASES;

-- Exo 6 : sélection de la base, puis création de la table person
-- (LDD : CREATE TABLE, voir slides 34 et 39).
USE db_persons;
-- AUTO_INCREMENT : MySQL attribue lui-même l'id à chaque insertion. C'est nécessaire
-- pour les exercices 13 et 16, où le formulaire n'envoie pas d'id (modification de
-- la structure d'une table, voir slide 35).
CREATE TABLE person (id INT PRIMARY KEY AUTO_INCREMENT,
                     nom VARCHAR(20),
                     prenom VARCHAR(20),
                     points FLOAT);

-- Exo 7 : consultation des tables de la base sélectionnée.
-- Une base de données peut contenir une ou plusieurs tables (voir slides 20 à 22).
USE db_persons;
SHOW TABLES;
-- Les tables d'une autre base, par exemple la base système mysql :
USE mysql;
SHOW TABLES;

-- Exo 8 : lire le contenu d'une table (LMD : SELECT, voir slides 41 et 46).
USE information_schema;
SELECT * FROM PARTITIONS;
-- LIMIT limite le nombre de lignes affichées ; on choisit aussi les colonnes à afficher
SELECT table_catalog, table_name, avg_row_length FROM partitions LIMIT 5;
SELECT table_name FROM partitions LIMIT 5;

-- Exo 9 : afficher la structure (le schéma) d'une table :
-- colonnes, types, clé primaire (voir slides 20 à 22).
USE db_persons;
DESCRIBE person;
USE information_schema;
DESCRIBE PARTITIONS;

-- Exo 10 : CRUD sur la table person (LMD, voir slide 46).
USE db_persons;

/* Insertion de 2 lignes : INSERT (voir slide 42) */
INSERT INTO person VALUES (1, "JOHN", "DOE", 15);
INSERT INTO person VALUES (2, "BOB", "CARLTON", 9);

/* Sélection de toutes les colonnes : SELECT (voir slide 41) */
SELECT * FROM person;

/* Sélection de 2 colonnes */
SELECT nom, prenom FROM person;

/* Suppression de la ligne qui a id=2 : DELETE (voir slide 43) */
DELETE FROM person WHERE id = 2;
SELECT * FROM person;

/* Modification de la colonne points pour la ligne qui a id=1 : UPDATE (voir slide 44) */
UPDATE person SET points = 18 WHERE id = 1;
SELECT * FROM person;

-- Exo 11 : client SQL graphique phpMyAdmin (menu de Wamp > phpMyAdmin) (voir slide 65).
-- On y déplie information_schema pour voir ses tables et leur contenu.
-- Console : plus rapide et toujours disponible (même sur un serveur sans interface).
-- phpMyAdmin : plus visuel, pratique pour les colonnes trop larges.
