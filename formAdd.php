<?php
// Ouverture de la session avant le HTML (slide 125)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-box">
    <?php
    // Message d'erreur envoyé par addPerson.php via la session (slide 125)
    if (isset($_SESSION['error'])) { // condition (slide 67), isset (slide 130)
        echo '<p class="error">' . $_SESSION['error'] . '</p>'; // echo (slide 61)
        unset($_SESSION['error']);
    }
    ?>
    <!-- Structure d'un formulaire (slide 6), envoi avec la méthode POST (slides 90 à 93) -->
    <form action="addPerson.php" method="POST">
        <label>Nom: <input type="text" name="nom" required></label>
        <label>Prénom: <input type="text" name="prenom" required></label>
        <label>Points: <input type="number" name="points" min="0" step="1" required></label>
        <div class="actions">
            <button type="submit" class="btn primary">Ajouter</button>
            <a class="btn primary" href="index.php">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>