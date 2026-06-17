<?php
// Récupère les erreurs et anciennes valeurs depuis la session pour le système de message "flash"
$erreursValidation = $_SESSION['errors'] ?? []; // Contient les messages d'erreur par champ
$anciennesValeurs = $_SESSION['old'] ?? [];     // Contient ce que l'utilisateur avait tapé pour lui éviter de tout réécrire
// Nettoie la session immédiatement après lecture pour ne pas encombrer la mémoire
unset($_SESSION['errors'], $_SESSION['old']);
?>
<h2>Ajouter un patient</h2>
<!-- Formulaire d'envoi des coordonnées du patient vers son contrôleur dédié -->
<form method="post" action="/CONTROLLER/patient_controller.php">
    <!-- Action cachée pour indiquer au fichier PHP qu'il s'agit d'une création de fiche -->
    <input type="hidden" name="action" value="create">

    <!-- Zone Nom : champ de texte avec réaffichage de l'ancienne valeur et message d'erreur s'il y en a un -->
    <label>Nom *</label>
    <input type="text" name="nom" value="<?= escapeHTML($anciennesValeurs['nom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['nom'] ?? '') ?></p>

    <!-- Zone Prénom : avec astérisque pour indiquer un champ important au niveau logique -->
    <label>Prénom *</label>
    <input type="text" name="prenom" value="<?= escapeHTML($anciennesValeurs['prenom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['prenom'] ?? '') ?></p>

    <!-- Sélection de la date de naissance -->
    <label>Date de naissance</label>
    <input type="date" name="date_naissance" value="<?= escapeHTML($anciennesValeurs['date_naissance'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['date_naissance'] ?? '') ?></p>

    <!-- Coordonnées téléphoniques -->
    <label>Téléphone</label>
    <input type="text" name="telephone" value="<?= escapeHTML($anciennesValeurs['telephone'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['telephone'] ?? '') ?></p>

    <!-- Adresse e-mail avec vérification de format native par le navigateur -->
    <label>Email</label>
    <input type="email" name="email" value="<?= escapeHTML($anciennesValeurs['email'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['email'] ?? '') ?></p>

    <!-- Éléments de l'adresse postale (sans bloc d'erreur car facultatifs ou gérés globalement) -->
    <label>Adresse</label>
    <input type="text" name="adresse" value="<?= escapeHTML($anciennesValeurs['adresse'] ?? '') ?>">

    <label>Numéro de rue</label>
    <input type="text" name="numero_rue" value="<?= escapeHTML($anciennesValeurs['numero_rue'] ?? '') ?>">

    <!-- Code postal : possède son propre message d'erreur pour valider le format numérique -->
    <label>Code postal</label>
    <input type="text" name="code_postal" value="<?= escapeHTML($anciennesValeurs['code_postal'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['code_postal'] ?? '') ?></p>

    <label>Ville</label>
    <input type="text" name="ville" value="<?= escapeHTML($anciennesValeurs['ville'] ?? '') ?>">

    <!-- Identifiant unique légal du patient avec message d'erreur si le format est faux -->
    <label>Registre national</label>
    <input type="text" name="registre_national" value="<?= escapeHTML($anciennesValeurs['registre_national'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['registre_national'] ?? '') ?></p>

    <!-- Bouton de soumission pour valider les informations saisies -->
    <button type="submit">Ajouter</button>
</form>
