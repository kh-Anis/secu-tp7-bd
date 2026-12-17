<?php
/* =====================================================================
 * updatePerson.php : mise à jour d'une personne dans la table person
 * Valide les données, vérifie que l'id existe, exécute un UPDATE avec PDO,
 * puis redirige vers index.php.
 * ===================================================================== */

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
    exit;
}

// Récupération des valeurs du formulaire (voir slide 99)
$idRaw     = trim($_POST["valId"] ?? "");
$nom       = trim($_POST["valNom"] ?? "");
$prenom    = trim($_POST["valPrenom"] ?? "");
$pointsRaw = trim($_POST["valPoints"] ?? "");

// ===== Validation côté serveur =====
$errors = [];
$id = filter_var($idRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($id === false) {
    $errors[] = "L'ID doit être un entier positif.";
}
if ($nom === "" || mb_strlen($nom) > 20) {
    $errors[] = "Le nom est obligatoire (20 caractères maximum).";
}
if ($prenom === "" || mb_strlen($prenom) > 20) {
    $errors[] = "Le prénom est obligatoire (20 caractères maximum).";
}
$points = filter_var($pointsRaw, FILTER_VALIDATE_FLOAT);
if ($points === false || $points < 0) {
    $errors[] = "Les points doivent être un nombre positif.";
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

// L'id doit correspondre à une ligne existante : requête SELECT paramétrée (voir slides 41 et 92)
if ($id !== false) {
    $check = $pdo->prepare("SELECT COUNT(*) FROM person WHERE id=:id");
    $check->execute(["id" => $id]);
    if ((int) $check->fetchColumn() === 0) {
        $errors[] = "Aucune personne avec l'ID " . $id . ".";
    }
}

if (count($errors) > 0) {
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = ["id" => $idRaw, "nom" => $nom, "prenom" => $prenom, "points" => $pointsRaw];
    header("Location: formUpdate.php");
    exit;
}

// Requête paramétrée UPDATE : WHERE id=:id ne modifie que la ligne visée (voir slides 44 et 99)
$sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir slide 99)
$stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

$_SESSION["message"] = "Personne n°" . $id . " modifiée : " . $nom . " " . $prenom . ".";

// Redirection vers index.php (voir slides 93 et 99)
header("Location: index.php");
exit;
