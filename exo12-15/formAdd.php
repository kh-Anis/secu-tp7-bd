<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Insertion</title>
</head>
<body>
    <!-- TP7 - Exo 13 : formulaire d'insertion (sans CSS ni JavaScript)
         Les données sont envoyées en POST à addPerson.php (voir slides 90 et 91).
         L'attribut name devient la clé dans $_POST. -->
    <form action="addPerson.php" method="POST">
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom">
        </p>
        <p>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom">
        </p>
        <p>
            <label for="form_points">Points:</label>
            <input type="text" name="valPoints" id="form_points">
        </p>
        <input type="submit" value="Insérer">
    </form>
</body>
</html>
