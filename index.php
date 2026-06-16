<?php
// Démarre la session pour les messages temporaires.
session_start();

// Titre de la page d'accueil.
$title = 'Accueil';

// Charge le haut de page.
require __DIR__ . '/VIEW/header.php';

// Charge le contenu d'accueil.
require __DIR__ . '/VIEW/accueil.php';

// Charge le bas de page.
require __DIR__ . '/VIEW/footer.php';
