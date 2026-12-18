<?php
// Accès à la session (slide 125)
session_start();
// Accès direct sans données : retour à l'accueil (condition slide 67, isset slide 130)
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}
$persons = $_SESSION['persons']; // tableau associatif (slide 64)
$lignes  = count($persons);      // slide 65
$points  = 0;
foreach ($persons as $p) {       // boucle foreach (slide 69)
    $points += $p['points'];
}
// Encodage JSON (slides 131 et 132)
$json = json_encode(['data' => $persons, 'lignes' => $lignes, 'points' => $points]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Données JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container form-box">
    <p class="json"><?php echo htmlspecialchars($json, ENT_NOQUOTES); // echo (slide 61) ?></p>
    <div class="actions"><a class="btn primary" href="index.php">Retour</a></div>
</div>
</body>
</html>