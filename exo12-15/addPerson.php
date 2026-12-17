<?php
/* =====================================================================
 * TP7 - Exo 13 : insertion dans la table PERSON
 * Reçoit les données de formAdd.php et les insère dans db_persons
 * ===================================================================== */

// Récupération des valeurs du formulaire envoyées en POST (voir slide 92)
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = $_POST["valPoints"];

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

// Construction de la requête paramétrée INSERT : les :nom, :prenom, :points sont
// remplacés au moment de l'exécution, ce qui protège contre l'injection SQL (voir slides 42 et 92)
$sql  = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Exécution de la requête avec les valeurs reçues (voir slide 92)
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

// Redirection vers persons.php pour voir le résultat (voir slide 93)
header("Location: persons.php");
exit;
