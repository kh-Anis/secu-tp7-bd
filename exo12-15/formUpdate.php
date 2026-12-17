<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mise à jour</title>
</head>
<body>
    <!-- TP7 - Exo 14 : formulaire de mise à jour (sans CSS ni JavaScript)
         L'id désigne la ligne à modifier ; les autres champs sont les nouvelles valeurs.
         Envoi en POST à updatePerson.php (voir slides 97 et 98). -->
    <form action="updatePerson.php" method="POST">
        <p>
            <label for="form_id">ID:</label>
            <input type="text" name="valId" id="form_id">
        </p>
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
        <input type="submit" value="Modifier">
    </form>
</body>
</html>
