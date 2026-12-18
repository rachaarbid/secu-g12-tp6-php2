<?php
// Accès à la session (slide 125)
session_start();
// On n'accepte que l'envoi POST du formulaire ($_SERVER, slide 77)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php'); // redirection demandée par l'énoncé du TP
    exit; // arrête le script après la redirection
}
// Récupération des données avec $_POST (slides 90 à 93)
// trim supprime les espaces inutiles, isset vérifie l'existence (slide 130)
$nom    = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$points = isset($_POST['points']) ? trim($_POST['points']) : '';
// Validation côté serveur : conditions (slide 67) et opérateurs logiques (slide 66)
// ctype_digit (hors cours) : uniquement des chiffres, donc un entier positif ou nul
if ($nom === '' || $prenom === '' || !ctype_digit($points)) {
    $_SESSION['error'] = 'Nom et prénom obligatoires, points = entier positif ou nul.';
    header('Location: formAdd.php');
    exit;
}
// Ajout d'un élément à la fin du tableau (slide 63), tableau associatif (slide 64)
$_SESSION['persons'][] = [
    'nom'    => $nom,
    'prenom' => $prenom,
    'points' => (int) $points, // casting en entier (slide 62)
];
header('Location: index.php');
exit;