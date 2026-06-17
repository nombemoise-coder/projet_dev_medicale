<?php
// Récupère les erreurs éventuelles.
$erreursValidation = $_SESSION['errors'] ?? [];
$anciennesValeurs = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Si le formulaire a été refusé, on réaffiche les anciennes valeurs.
$patientAffiche = array_merge($patient, $anciennesValeurs);
?>
<!-- Titre au dessus du formulaire -->
<h2>Modifier un patient</h2>

<!-- Formulaire modification patient via la method post -->
<form method="post" action="/CONTROLLER/patient_controller.php">
    <!-- -->
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= escapeHTML($patientAffiche['id']) ?>">

    <!-- Le champs "nom" dans le formulaire -->
    <label>Nom *</label>
    <input type="text" name="nom" value="<?= escapeHTML($patientAffiche['nom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['nom'] ?? '') ?></p>

    <!-- Le champs "prénom" dans le formulaire -->
    <label>Prénom *</label>
    <input type="text" name="prenom" value="<?= escapeHTML($patientAffiche['prenom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['prenom'] ?? '') ?></p>

    <!-- Le champs "date de naissance" dans le formulaire -->
    <label>Date de naissance</label>
    <input type="date" name="date_naissance" value="<?= escapeHTML($patientAffiche['date_naissance'] ?? '') ?>">

    <!-- Le champs "téléphone" dans le formulaire -->
    <label>Téléphone</label>
    <input type="text" name="telephone" value="<?= escapeHTML($patientAffiche['telephone'] ?? '') ?>">

    <!-- Le champs "email" dans le formulaire -->
    <label>Email</label>
    <input type="email" name="email" value="<?= escapeHTML($patientAffiche['email'] ?? '') ?>">

    <!-- Le champs "adresse" dans le formulaire -->
    <label>Adresse</label>
    <input type="text" name="adresse" value="<?= escapeHTML($patientAffiche['adresse'] ?? '') ?>">

    <!-- Le champs "numéro rue" dans le formulaire -->
    <label>Numéro de rue</label>
    <input type="text" name="numero_rue" value="<?= escapeHTML($patientAffiche['numero_rue'] ?? '') ?>">

    <!-- Le champs "code postal" dans le formulaire -->
    <label>Code postal</label>
    <input type="text" name="code_postal" value="<?= escapeHTML($patientAffiche['code_postal'] ?? '') ?>">

    <!-- Le champs "ville" dans le formulaire -->
    <label>Ville</label>
    <input type="text" name="ville" value="<?= escapeHTML($patientAffiche['ville'] ?? '') ?>">

    <!-- Le champs "registre national" dans le formulaire -->
    <label>Registre national</label>
    <input type="text" name="registre_national" value="<?= escapeHTML($patientAffiche['registre_national'] ?? '') ?>">

    <!-- Le bouton submit dans le formulaire -->
    <button type="submit">Modifier</button>
</form>
