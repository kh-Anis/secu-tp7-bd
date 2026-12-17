<?php
/* =====================================================================
 * formDelete.php : formulaire de suppression d'une personne par son id
 * index.php --Supprimer--> formDelete.php --Supprimer--> deletePerson.php --> index.php
 *                                         --Annuler--> index.php
 * ===================================================================== */

session_start();
$errors = $_SESSION["errors"] ?? [];
unset($_SESSION["errors"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">formDelete.php</h2>
        <?php if (count($errors) > 0) { ?>
            <ul class="msg_error">
                <?php foreach ($errors as $error) { ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <!-- L'id (colonne N° de index.php) de la ligne à supprimer ;
             envoi en POST vers deletePerson.php (voir slide 102) -->
        <form action="deletePerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_id">ID:</label>
                <input type="number" name="valId" id="form_id" class="form_field" min="1" required>
            </div>
            <div class="form_actions">
                <button type="submit" class="btn-primary">Supprimer</button>
                <a href="index.php" class="btn-primary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
