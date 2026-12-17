-- =====================================================================
-- TP7 - Exo 16 : script d'initialisation de la base de la mini-application
-- À exécuter dans le client SQL (console ou phpMyAdmin) avant d'ouvrir index.php
-- =====================================================================

-- Création de la base si elle n'existe pas encore (CREATE DATABASE, voir slides 33 et 39)
CREATE DATABASE IF NOT EXISTS db_persons;
USE db_persons;

-- Table person : id attribué automatiquement par MySQL (AUTO_INCREMENT)
-- (CREATE TABLE, voir slides 34 et 39)
CREATE TABLE IF NOT EXISTS person (id INT PRIMARY KEY AUTO_INCREMENT,
                                   nom VARCHAR(20),
                                   prenom VARCHAR(20),
                                   points FLOAT);

-- Contenu initial affiché dans la capture de l'exercice 16 (INSERT, voir slide 42)
INSERT INTO person (nom, prenom, points) VALUES ("nom1", "prenom1", 5),
                                                ("nom2", "prenom2", 10),
                                                ("nom3", "prenom3", 15);

-- Vérification (SELECT, voir slide 41)
SELECT * FROM person;
