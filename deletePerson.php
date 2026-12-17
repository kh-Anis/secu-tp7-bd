<?php
/* =====================================================================
 * deletePerson.php : suppression d'une personne de la table person
 * Valide l'id, vérifie qu'il existe, exécute un DELETE avec PDO,
 * puis redirige vers index.php.
 * ===================================================================== */

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

// Récupération de l'id envoyé par le formulaire (voir slide 103)
$id = filter_var(trim($_POST["valId"] ?? ""), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($id === false) {
    $_SESSION["errors"] = ["L'ID doit être un entier positif."];
    header("Location: formDelete.php");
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

// Requête paramétrée DELETE (voir slides 43 et 103)
$sql  = "DELETE FROM person WHERE id=:id";
$stmt = $pdo->prepare($sql);

// Exécution de la requête (voir slide 103)
$stmt->execute(["id" => $id]);

// rowCount() : nombre de lignes supprimées ; 0 signifie que l'id n'existait pas
if ($stmt->rowCount() === 0) {
    $_SESSION["errors"] = ["Aucune personne avec l'ID " . $id . "."];
    header("Location: formDelete.php");
    exit;
}

$_SESSION["message"] = "Personne n°" . $id . " supprimée.";

// Redirection vers index.php (voir slides 93 et 103)
header("Location: index.php");
exit;
