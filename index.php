<?php
/* =====================================================================
 * TP7 - Exo 16 : Mini-App CRUD-Persons avec persistance MySQL
 * index.php : lecture de la table person et affichage du tableau
 * Les données ne sont plus dans la session (TP6) mais dans la base
 * db_persons : elles persistent après fermeture du navigateur (voir slide 67).
 * ===================================================================== */

// La session ne sert plus qu'à transmettre les messages entre les pages
session_start();

// Configuration de la connexion au SGBD MySQL (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) (voir slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

$persons = [];
$erreurConnexion = "";
try {
    // Création d'une instance de la classe PDO : connexion au SGBD (voir slide 82)
    $pdo = new PDO($dsn, $user, $password);
    // En cas d'erreur SQL, PDO lève une exception (attrapée par le catch)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Construction de la requête de lecture SELECT, triée par id (voir slides 41 et 83)
    $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

    // fetch(PDO::FETCH_ASSOC) : une ligne = un tableau associatif ; la boucle while
    // récupère toutes les lignes (voir slide 84)
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $persons[] = $row;
    }
} catch (PDOException $e) {
    // SGBD arrêté, base ou table manquante : on l'affiche au lieu d'une page blanche
    $erreurConnexion = "Connexion à la base db_persons impossible : " . $e->getMessage();
}

// Nombre de lignes et total des points, recalculés à chaque affichage
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

// Message de confirmation laissé par addPerson / updatePerson / deletePerson
$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD-Persons (PHP + MySQL)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <?php if ($erreurConnexion !== "") { ?>
            <p class="msg_error"><?= htmlspecialchars($erreurConnexion) ?></p>
        <?php } ?>
        <?php if ($message !== "") { ?>
            <p class="msg_success"><?= htmlspecialchars($message) ?></p>
        <?php } ?>

        <table id="table_persons">
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Affichage des lignes sous forme de tableau HTML (voir slide 85).
                // Le N° affiché est l'id de la ligne dans la table person : c'est lui
                // qu'on saisit dans les formulaires Modifier et Supprimer.
                foreach ($persons as $person) {
                ?>
                <tr class="row">
                    <td class="col_number"><?= $person["id"] ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
                    <td class="col_number"><?= $person["points"] ?></td>
                    <td class="col_chkbox"><input type="checkbox" name="select[]" value="<?= $person["id"] ?>"></td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <div id="container_summary">
            <p id="p1"><?= $lignes ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?= $points ?></p>
        </div>

        <!-- Boutons de contrôle : chaque bouton ouvre une autre page (requête GET) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>
            <form action="formUpdate.php" method="get">
                <button type="submit" class="btn-edit">Modifier</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>
