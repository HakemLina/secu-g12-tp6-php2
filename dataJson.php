<?php
// Slide 125 : démarrage de la session
session_start();

// Récupération du tableau des personnes stocké dans la session
// Slide 76 : variable superglobale $_SESSION
$persons = isset($_SESSION['persons']) ? $_SESSION['persons'] : [];

// Calcul du nombre de lignes et du total des points
// Slide 65 : fonction native count
$lignes = count($persons);

// Slide 69 : boucle foreach
$points = 0;
foreach ($persons as $personne) {
    $points += (int)$personne['points'];
}

// Slide 61 : fonction echo (la réponse est ici au format JSON)
// Définition du type de contenu envoyé au navigateur
header('Content-Type: application/json; charset=utf-8');

// Encodage des trois variables au format JSON
// JSON_PRETTY_PRINT rend le résultat plus lisible
echo json_encode(
    [
        'persons' => $persons,
        'lignes' => $lignes,
        'points' => $points
    ],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);
?>