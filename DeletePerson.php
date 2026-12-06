<?php
// Slide 125 : démarrage de la session
session_start();

// Slide 91 et 92 : récupération des données envoyées avec la méthode POST
// Slide 67 : structure conditionnelle if
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification du bouton cliqué
    // Slide 130 : fonction native isset
    if (isset($_POST['action']) && $_POST['action'] === 'annuler') {
        header('Location: index.php');
        exit;
    }

    // Vérification de la présence de l'identifiant Slide 130
    if (isset($_POST['id'])) {
        $id = trim($_POST['id']);

        // Vérification que l'identifiant est un entier positif slide 130
        if ($id === '' || !ctype_digit($id) || (int)$id < 1) {
            $_SESSION['erreur'] = 'Veuillez saisir un numéro de ligne valide.';
            header('Location: formDelete.php');
            exit;
        }

        // Vérification de l'existence du tableau persons dans la session
        if (!isset($_SESSION['persons'])) {
            $_SESSION['erreur'] = 'Le tableau des personnes est vide.';
            header('Location: formDelete.php');
            exit;
        }

        // Conversion du numéro de ligne en indice du tableau (indice = numéro - 1)
        $indice = (int)$id - 1;

        // Vérification que la ligne existe
        if (array_key_exists($indice, $_SESSION['persons'])) {

            // Suppression d'un élément du tableau
            // array_splice réorganise automatiquement les indices du tableau
            array_splice($_SESSION['persons'], $indice, 1);

            header('Location: index.php');
            exit;
        } else {
            $_SESSION['erreur'] = 'Aucune personne ne correspond à ce numéro.';
            header('Location: formDelete.php');
            exit;
        }
    }
}

// Si la requête est incorrecte, retour à la page principale
header('Location: index.php');
exit;
?>