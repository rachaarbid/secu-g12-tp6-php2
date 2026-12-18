<?php
// Script PHP mélangé avec du HTML (slide 58). Commentaires : // ou /* */ (slide 59)
// Démarrage de la session AVANT tout code HTML (slide 125)
session_start();
// Condition if (slide 67) et fonction native isset (slide 130)
if (!isset($_SESSION['persons'])) {
    // Tableau associatif $persons (slide 64)
    $persons = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
    // Stockage dans la session pour le partager entre les pages (slide 125)
    $_SESSION['persons'] = $persons;
}
$persons = $_SESSION['persons'];
$lignes = count($persons); // fonction essentielle des tableaux (slide 65)
$points = 0;
foreach ($persons as $p) { // boucle foreach (slide 69)
    $points += $p['points']; // opérateur arithmétique (slide 66)
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <table>
        <thead>
            <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr>
        </thead>
        <tbody>
        <?php foreach ($persons as $i => $p): // une ligne <tr> par personne (slides 69 et 64) ?>
            <tr class="row">
                <!-- Numéro calculé dynamiquement : indice + 1 (slide 66) -->
                <td class="col_number"><?php echo $i + 1; // echo (slide 61) ?></td>
                <td class="col_text"><?php echo htmlspecialchars($p['nom']); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($p['prenom']); ?></td>
                <td class="col_number"><?php echo $p['points']; ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="summary">
        <span id="p1"><?php echo $lignes; ?> ligne(s)</span>
        <span id="p3">Total point(s)= <?php echo $points; ?></span>
    </div>
    <div class="actions">
        <a class="btn console" href="dataJson.php">Console Tableau</a>
        <a class="btn delete" href="formDelete.php">Supprimer</a>
        <a class="btn add" href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>