<?php
/* =====================================================================
 * TP7 - Exo 12 : Sélection
 * persons.php affiche le contenu de la table PERSON de la base db_persons
 * ===================================================================== */

// Configuration de la connexion au SGBD MySQL (voir slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) : décrit où se trouve la base (voir slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

// Création d'une instance de la classe PDO : connexion au SGBD (voir slide 82)
$pdo = new PDO($dsn, $user, $password);

// Construction et exécution de la requête de lecture SELECT (voir slides 41 et 83)
$stmt = $pdo->query("SELECT * FROM person");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <!-- Affichage des résultats sous forme de tableau HTML (voir slide 85) -->
    <table border="1">
        <?php
        // fetch(PDO::FETCH_ASSOC) récupère une ligne sous forme de tableau associatif,
        // la boucle while parcourt toutes les lignes (voir slide 84)
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo htmlspecialchars($row["nom"]); ?></td>
            <td><?php echo htmlspecialchars($row["prenom"]); ?></td>
            <td><?php echo $row["points"]; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>
    <p>
        <a href="formAdd.php">Insérer</a> |
        <a href="formUpdate.php">Modifier</a> |
        <a href="formDelete.php">Supprimer</a>
    </p>
</body>
</html>
