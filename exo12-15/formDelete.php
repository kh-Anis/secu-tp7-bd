<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
</head>
<body>
    <!-- TP7 - Exo 15 : formulaire de suppression (sans CSS ni JavaScript)
         On indique l'id de la ligne à supprimer ; envoi en POST à deletePerson.php (voir slide 102). -->
    <form action="deletePerson.php" method="POST">
        <p>
            <label for="form_id">ID:</label>
            <input type="text" name="valId" id="form_id">
        </p>
        <input type="submit" value="Supprimer">
    </form>
</body>
</html>
