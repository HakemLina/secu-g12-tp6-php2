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

    // Vérification de l'existence des champs du formulaire
    if (isset($_POST['nom'], $_POST['prenom'], $_POST['points'])) {

        // Récupération des valeurs saisies
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $points = trim($_POST['points']);

        // Validation des données côté serveur
        if ($nom === '' || $prenom === '' || $points === '' ||
            !is_numeric($points) || (int)$points < 0) {

            // Slide 76 : utilisation de la variable superglobale $_SESSION
            $_SESSION['erreur'] = 'Veuillez saisir un nom, un prénom et un nombre de points valide.';
            header('Location: formAdd.php');
            exit;
        }

        // Initialisation du tableau si nécessaire
        if (!isset($_SESSION['persons'])) {
            $_SESSION['persons'] = [];
        }

        // Ajout d'un tableau associatif à la fin du tableau persons
        $_SESSION['persons'][] = [
            'nom' => $nom,
            'prenom' => $prenom,
            'points' => (int)$points
        ];

        // Redirection vers la page principale
        header('Location: index.php');
        exit;
    }
}

// Si la requête est incorrecte, retour à la page principale
header('Location: index.php');
exit;
?>