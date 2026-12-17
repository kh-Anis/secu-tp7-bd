<?php
/* =====================================================================
 * TP7 - Exo 14 : mise à jour d'une ligne de la table PERSON
 * Reçoit les données de formUpdate.php
 * ===================================================================== */

// Récupération des valeurs du formulaire (voir slide 99)
$id     = $_POST["valId"];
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

// Requête paramétrée UPDATE : la clause WHERE id=:id cible une seule ligne (voir slides 44 et 99)
$sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir slide 99)
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

// Redirection vers persons.php (voir slide 93)
header("Location: persons.php");
exit;
