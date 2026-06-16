<?php
// Récupère les erreurs éventuelles.
$erreursValidation = $_SESSION['errors'] ?? [];
$anciennesValeurs = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Si le formulaire a été refusé, on réaffiche les anciennes valeurs.
$patientAffiche = array_merge($patient, $anciennesValeurs);
?>
<h2>Modifier un patient</h2>
<form method="post" action="/CONTROLLER/patient_controller.php">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= escapeHTML($patientAffiche['id']) ?>">

    <label>Nom *</label>
    <input type="text" name="nom" value="<?= escapeHTML($patientAffiche['nom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['nom'] ?? '') ?></p>

    <label>Prénom *</label>
    <input type="text" name="prenom" value="<?= escapeHTML($patientAffiche['prenom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['prenom'] ?? '') ?></p>

    <label>Date de naissance</label>
    <input type="date" name="date_naissance" value="<?= escapeHTML($patientAffiche['date_naissance'] ?? '') ?>">

    <label>Téléphone</label>
    <input type="text" name="telephone" value="<?= escapeHTML($patientAffiche['telephone'] ?? '') ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= escapeHTML($patientAffiche['email'] ?? '') ?>">

    <label>Adresse</label>
    <input type="text" name="adresse" value="<?= escapeHTML($patientAffiche['adresse'] ?? '') ?>">

    <label>Numéro de rue</label>
    <input type="text" name="numero_rue" value="<?= escapeHTML($patientAffiche['numero_rue'] ?? '') ?>">

    <label>Code postal</label>
    <input type="text" name="code_postal" value="<?= escapeHTML($patientAffiche['code_postal'] ?? '') ?>">

    <label>Ville</label>
    <input type="text" name="ville" value="<?= escapeHTML($patientAffiche['ville'] ?? '') ?>">

    <label>Registre national</label>
    <input type="text" name="registre_national" value="<?= escapeHTML($patientAffiche['registre_national'] ?? '') ?>">

    <button type="submit">Modifier</button>
</form>
