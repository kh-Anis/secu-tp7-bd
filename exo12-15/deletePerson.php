<?php
/* =====================================================================
 * TP7 - Exo 15 : suppression d'une ligne de la table PERSON
 * Reçoit l'id envoyé par formDelete.php
 * ===================================================================== */

// Récupération de l'id envoyé par le formulaire (voir slide 103)
$id = $_POST["valId"];

// Configuration de la connexion au SGBD (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) (voir slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d'une instance de la classe PDO (voir slide 82)
$pdo = new PDO($dsn, $user, $password);

// Requête paramétrée DELETE : supprime la ligne dont l'id correspond (voir slides 43 et 103)
$sql  = "DELETE FROM person WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir slide 103)
$stmt->execute(["id" => $id]);

// Redirection vers persons.php (voir slide 93)
header("Location: persons.php");
exit;
