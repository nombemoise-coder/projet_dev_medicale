<?php
// Fonction de sécurité pour afficher du texte HTML sans risque XSS.
function escapeHTML($valeur): string
{
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= escapeHTML($title ?? 'Projet médical') ?></title>

    <!-- le lien vers le CSS  -->
    <link rel="stylesheet" href="../CSS/main_style.css">
</head>
<body>
<header>
    <!-- Le titre -->
    <h1>Projet rendez-vous médical</h1>
    <!-- Les boutons de navigation -->
    <nav>
        <a href="/index.php">Accueil</a> |
        <a href="/CONTROLLER/patient_controller.php">Patients</a> |
        <a href="/CONTROLLER/medecin_controller.php">Médecins</a> |
        <a href="/CONTROLLER/rendez_vous_controller.php">Rendez-vous</a>
    </nav>
</header>
<main>
