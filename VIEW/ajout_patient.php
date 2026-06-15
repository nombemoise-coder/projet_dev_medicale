<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

function e($v)
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<h1>Ajouter un patient</h1>

<a href="/CONTROLLER/patient_controller.php">
    Retour à la liste
</a>

<form action="/CONTROLLER/patient_controller.php" method="POST">

    <input type="hidden" name="action" value="create">

    <label for="nom">Nom</label>
    <input id="nom" name="nom" value="<?= e($old['nom'] ?? '') ?>">
    <?php if (!empty($errors['nom'])): ?><div style="color:red"><?= e($errors['nom']) ?></div><?php endif; ?>

    <label for="prenom">Prénom</label>
    <input id="prenom" name="prenom" value="<?= e($old['prenom'] ?? '') ?>">
    <?php if (!empty($errors['prenom'])): ?><div style="color:red"><?= e($errors['prenom']) ?></div><?php endif; ?>

    <label for="date">Date de naissance</label>
    <input id="date" type="date" name="date_de_naissance" value="<?= e($old['date_de_naissance'] ?? '') ?>">
    <?php if (!empty($errors['date_de_naissance'])): ?><div style="color:red"><?= e($errors['date_de_naissance']) ?></div><?php endif; ?>

    <label for="tel">Téléphone</label>
    <input id="tel" name="numero_de_telephone" value="<?= e($old['numero_de_telephone'] ?? '') ?>">
    <?php if (!empty($errors['numero_de_telephone'])): ?><div style="color:red"><?= e($errors['numero_de_telephone']) ?></div><?php endif; ?>

    <label for="email">Email</label>
    <input id="email" name="adresse_email" value="<?= e($old['adresse_email'] ?? '') ?>">
    <?php if (!empty($errors['adresse_email'])): ?><div style="color:red"><?= e($errors['adresse_email']) ?></div><?php endif; ?>

    <label for="adresse">Adresse</label>
    <input id="adresse" name="adresse" value="<?= e($old['adresse'] ?? '') ?>">

    <label for="rue">Numéro rue</label>
    <input id="rue" name="numero_rue" value="<?= e($old['numero_rue'] ?? '') ?>">

    <label for="zip">Code postal</label>
    <input id="zip" name="zip_code" value="<?= e($old['zip_code'] ?? '') ?>">
    <?php if (!empty($errors['zip_code'])): ?><div style="color:red"><?= e($errors['zip_code']) ?></div><?php endif; ?>

    <label for="ville">Ville</label>
    <input id="ville" name="ville" value="<?= e($old['ville'] ?? '') ?>">

    <label for="rn">Registre national</label>
    <input id="rn" name="registre_nationale" value="<?= e($old['registre_nationale'] ?? '') ?>">
    <?php if (!empty($errors['registre_nationale'])): ?><div style="color:red"><?= e($errors['registre_nationale']) ?></div><?php endif; ?>

    <button type="submit">Ajouter</button>

</form>