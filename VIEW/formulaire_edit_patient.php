<?php
require_once __DIR__ . "/../MODEL/Patient.php";

$model = new Patient();
$p = $model->findById($_GET['id']);

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>

<h1>Modifier patient</h1>

<form action="/CONTROLLER/patient_controller.php" method="POST">

    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= e($p['id']) ?>">

    <label>Nom</label>
    <input type="text" name="nom" value="<?= e($p['nom']) ?>">

    <label>Prénom</label>
    <input type="text" name="prenom" value="<?= e($p['prenom']) ?>">

    <label>Date de naissance</label>
    <input type="date" name="date_de_naissance" value="<?= e($p['date_de_naissance']) ?>">

    <label>Téléphone</label>
    <input type="text" name="numero_de_telephone" value="<?= e($p['numero_de_telephone']) ?>">

    <label>Email</label>
    <input type="email" name="adresse_email" value="<?= e($p['adresse_email']) ?>">

    <label>Adresse</label>
    <input type="text" name="adresse" value="<?= e($p['adresse']) ?>">

    <label>Numéro rue</label>
    <input type="text" name="numero_rue" value="<?= e($p['numero_rue']) ?>">

    <label>Code postal</label>
    <input type="number" name="zip_code" value="<?= e($p['zip_code']) ?>">

    <label>Ville</label>
    <input type="text" name="ville" value="<?= e($p['ville']) ?>">

    <label>Registre national</label>
    <input type="text" value="<?= e($p['registre_nationale']) ?>" disabled>

    <label>Numéro patient interne</label>
    <input type="text" value="<?= e($p['numero_patient_interne']) ?>" disabled>

    <button type="submit">Modifier</button>

</form>
