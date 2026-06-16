<?php
// Récupère les erreurs et anciennes valeurs depuis la session.
$erreursValidation = $_SESSION['errors'] ?? [];
$anciennesValeurs = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<h2>Ajouter un patient</h2>
<form method="post" action="/CONTROLLER/patient_controller.php">
    <input type="hidden" name="action" value="create">

    <label>Nom *</label>
    <input type="text" name="nom" value="<?= escapeHTML($anciennesValeurs['nom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['nom'] ?? '') ?></p>

    <label>Prénom *</label>
    <input type="text" name="prenom" value="<?= escapeHTML($anciennesValeurs['prenom'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['prenom'] ?? '') ?></p>

    <label>Date de naissance</label>
    <input type="date" name="date_naissance" value="<?= escapeHTML($anciennesValeurs['date_naissance'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['date_naissance'] ?? '') ?></p>

    <label>Téléphone</label>
    <input type="text" name="telephone" value="<?= escapeHTML($anciennesValeurs['telephone'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['telephone'] ?? '') ?></p>

    <label>Email</label>
    <input type="email" name="email" value="<?= escapeHTML($anciennesValeurs['email'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['email'] ?? '') ?></p>

    <label>Adresse</label>
    <input type="text" name="adresse" value="<?= escapeHTML($anciennesValeurs['adresse'] ?? '') ?>">

    <label>Numéro de rue</label>
    <input type="text" name="numero_rue" value="<?= escapeHTML($anciennesValeurs['numero_rue'] ?? '') ?>">

    <label>Code postal</label>
    <input type="text" name="code_postal" value="<?= escapeHTML($anciennesValeurs['code_postal'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['code_postal'] ?? '') ?></p>

    <label>Ville</label>
    <input type="text" name="ville" value="<?= escapeHTML($anciennesValeurs['ville'] ?? '') ?>">

    <label>Registre national</label>
    <input type="text" name="registre_national" value="<?= escapeHTML($anciennesValeurs['registre_national'] ?? '') ?>">
    <p><?= escapeHTML($erreursValidation['registre_national'] ?? '') ?></p>

    <button type="submit">Ajouter</button>
</form>
