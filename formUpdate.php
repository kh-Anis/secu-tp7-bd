<?php
/* =====================================================================
 * formUpdate.php : formulaire de modification d'une personne
 * index.php --Modifier--> formUpdate.php --Modifier--> updatePerson.php --> index.php
 *                                        --Annuler--> index.php
 * ===================================================================== */

session_start();
$errors = $_SESSION["errors"] ?? [];
$old    = $_SESSION["old"] ?? ["id" => "", "nom" => "", "prenom" => "", "points" => ""];
unset($_SESSION["errors"], $_SESSION["old"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">formUpdate.php</h2>
        <?php if (count($errors) > 0) { ?>
            <ul class="msg_error">
                <?php foreach ($errors as $error) { ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <!-- L'id (colonne N° de index.php) désigne la ligne à modifier ;
             envoi en POST vers updatePerson.php (voir slides 97 et 98) -->
        <form action="updatePerson.php" method="POST">
            <div class="form_group">
                <label class="form_label" for="form_id">ID:</label>
                <input type="number" name="valId" id="form_id" class="form_field" min="1" required
                       value="<?= htmlspecialchars($old["id"]) ?>">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_nom">Nom:</label>
                <input type="text" name="valNom" id="form_nom" class="form_field" maxlength="20" required
                       value="<?= htmlspecialchars($old["nom"]) ?>">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_prenom">Prénom:</label>
                <input type="text" name="valPrenom" id="form_prenom" class="form_field" maxlength="20" required
                       value="<?= htmlspecialchars($old["prenom"]) ?>">
            </div>
            <div class="form_group">
                <label class="form_label" for="form_points">Points:</label>
                <input type="number" name="valPoints" id="form_points" class="form_field" min="0" step="any" required
                       value="<?= htmlspecialchars($old["points"]) ?>">
            </div>
            <div class="form_actions">
                <button type="submit" class="btn-primary">Modifier</button>
                <a href="index.php" class="btn-primary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
