<?php
// Accès à la session (slide 125)
session_start();
// On n'accepte que l'envoi POST du formulaire ($_SERVER, slide 77)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php'); // redirection demandée par l'énoncé du TP
    exit;
}
// Récupération de l'ID avec $_POST (slides 90 à 93), trim et isset (slide 130)
$id = isset($_POST['id']) ? trim($_POST['id']) : '';
// Validation côté serveur : l'ID doit correspondre à un numéro de ligne existant
// Conditions (slide 67), opérateurs logiques (slide 66), count (slide 65)
if (!ctype_digit($id) || $id < 1 || $id > count($_SESSION['persons'])) {
    $_SESSION['error'] = 'ID invalide : aucune ligne avec ce numéro.';
    header('Location: formDelete.php');
    exit;
}
// array_splice (slide 65) supprime la ligne et réindexe le tableau,
// les numéros restent donc consécutifs. Indice = numéro - 1
array_splice($_SESSION['persons'], (int) $id - 1, 1); // casting (slide 62)
header('Location: index.php');
exit;