<?php
/* =====================================================================
 * addPerson.php : insertion d'une personne dans la table person
 * Valide les données côté serveur, exécute un INSERT avec PDO, puis
 * redirige vers index.php. Ce script n'affiche rien.
 * ===================================================================== */

session_start();

// On n'accepte que la méthode POST (accès direct par l'URL : retour au formulaire)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// Récupération des valeurs du formulaire (voir slide 92)
$nom       = trim($_POST["valNom"] ?? "");
$prenom    = trim($_POST["valPrenom"] ?? "");
$pointsRaw = trim($_POST["valPoints"] ?? "");

// ===== Validation côté serveur (on ne fait jamais confiance au client) =====
$errors = [];
if ($nom === "" || mb_strlen($nom) > 20) {
    // VARCHAR(20) dans la table : au-delà, MySQL refuserait ou couperait la valeur
    $errors[] = "Le nom est obligatoire (20 caractères maximum).";
}
if ($prenom === "" || mb_strlen($prenom) > 20) {
    $errors[] = "Le prénom est obligatoire (20 caractères maximum).";
}
// La colonne points est de type FLOAT : on accepte un nombre positif
$points = filter_var($pointsRaw, FILTER_VALIDATE_FLOAT);
if ($points === false || $points < 0) {
    $errors[] = "Les points doivent être un nombre positif.";
}
if (count($errors) > 0) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = ["nom" => $nom, "prenom" => $prenom, "points" => $pointsRaw];
    header("Location: formAdd.php");
    exit;
}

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
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Requête paramétrée INSERT : l'id est attribué par MySQL (AUTO_INCREMENT).
// Les paramètres :nom, :prenom, :points protègent contre l'injection SQL (voir slides 42 et 92)
$sql  = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir slide 92)
$stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

$_SESSION["message"] = "Personne ajoutée : " . $nom . " " . $prenom . " (id " . $pdo->lastInsertId() . ").";

// Redirection vers index.php (voir slide 93)
header("Location: index.php");
exit;
