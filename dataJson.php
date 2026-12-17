<?php
/* =====================================================================
 * dataJson.php : contenu de la table person au format JSON
 * (équivalent du bouton "Console Tableau")
 * index.php --Console--> dataJson.php --Retour--> index.php
 * ===================================================================== */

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

// Lecture de toute la table (voir slides 41 et 83)
$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

// fetchAll(PDO::FETCH_ASSOC) : toutes les lignes d'un coup, en tableaux associatifs (voir slide 84)
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Les valeurs numériques arrivent sous forme de texte : on les convertit
foreach ($persons as $i => $person) {
    $persons[$i]["id"]     = (int) $person["id"];
    $persons[$i]["points"] = (float) $person["points"];
}

$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

// json_encode() : conversion du tableau PHP en texte JSON
$json = json_encode(
    ["data" => $persons, "lignes" => $lignes, "points" => $points],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenu de la table person (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">dataJson.php</h2>
        <pre id="json_data"><?= htmlspecialchars($json) ?></pre>
        <div class="form_actions">
            <a href="index.php" class="btn-primary">Retour</a>
        </div>
    </div>
</body>
</html>
