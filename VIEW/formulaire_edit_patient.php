<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

function e($v)
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

if (!isset($patient) || !is_array($patient)) {
    echo "Patient introuvable";
    exit;
}
?>

<h1>Modifier patient(e)</h1>
<a href="/CONTROLLER/patient_controller.php">
    Retour à la liste
</a>

<form action="/CONTROLLER/patient_controller.php" method="POST">

    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= e($patient['id']) ?>">

    <!-- NOM -->
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom"
           value="<?= e($old['nom'] ?? $patient['nom']) ?>">
    <?php if (!empty($errors['nom'])): ?>
        <div style="color:red"><?= e($errors['nom']) ?></div>
    <?php endif; ?>

    <!-- PRENOM -->
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom"
           value="<?= e($old['prenom'] ?? $patient['prenom']) ?>">
    <?php if (!empty($errors['prenom'])): ?>
        <div style="color:red"><?= e($errors['prenom']) ?></div>
    <?php endif; ?>

    <!-- DATE NAISSANCE -->
    <label for="dateDeNaissance">Date de naissance :</label>
    <input type="date" id="dateDeNaissance" name="date_de_naissance"
           value="<?= e($old['date_de_naissance'] ?? $patient['date_de_naissance']) ?>">
    <?php if (!empty($errors['date_de_naissance'])): ?>
        <div style="color:red"><?= e($errors['date_de_naissance']) ?></div>
    <?php endif; ?>

    <!-- TELEPHONE -->
    <label for="telephone">Téléphone :</label>
    <input type="text" id="telephone" name="numero_de_telephone"
           value="<?= e($old['numero_de_telephone'] ?? $patient['numero_de_telephone']) ?>">
    <?php if (!empty($errors['numero_de_telephone'])): ?>
        <div style="color:red"><?= e($errors['numero_de_telephone']) ?></div>
    <?php endif; ?>

    <!-- EMAIL -->
    <label for="email">Email :</label>
    <input type="email" id="email" name="adresse_email"
           value="<?= e($old['adresse_email'] ?? $patient['adresse_email']) ?>">
    <?php if (!empty($errors['adresse_email'])): ?>
        <div style="color:red"><?= e($errors['adresse_email']) ?></div>
    <?php endif; ?>

    <!-- ADRESSE -->
    <label for="adresse">Adresse :</label>
    <input type="text" id="adresse" name="adresse"
           value="<?= e($old['adresse'] ?? $patient['adresse']) ?>">

    <!-- NUMERO RUE -->
    <label for="numero_rue">Numéro rue :</label>
    <input type="text" id="numero_rue" name="numero_rue"
           value="<?= e($old['numero_rue'] ?? $patient['numero_rue']) ?>">

    <!-- CODE POSTAL -->
    <label for="zip_code">Code postal :</label>
    <input type="number" id="zip_code" name="zip_code"
           value="<?= e($old['zip_code'] ?? $patient['zip_code']) ?>">
    <?php if (!empty($errors['zip_code'])): ?>
        <div style="color:red"><?= e($errors['zip_code']) ?></div>
    <?php endif; ?>

    <!-- VILLE -->
    <label for="ville">Ville :</label>
    <input type="text" id="ville" name="ville"
           value="<?= e($old['ville'] ?? $patient['ville']) ?>">

    <!-- REGISTRE NATIONAL -->
    <label for="rn">Registre national :</label>

    <input type="text" id="rn"
           value="<?= e($patient['registre_nationale']) ?>" disabled>

    <input type="hidden" name="registre_nationale"
           value="<?= e($old['registre_nationale'] ?? $patient['registre_nationale']) ?>">

    <?php if (!empty($errors['registre_nationale'])): ?>
        <div style="color:red"><?= e($errors['registre_nationale']) ?></div>
    <?php endif; ?>

    <br><br>

    <button type="submit">Modifier</button>

</form>