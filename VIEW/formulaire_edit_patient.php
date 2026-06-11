<?php
require_once __DIR__ . "/../MODEL/Patient.php";

$model = new Patient();
$p = $model->findById($_GET['id']);

function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<h1>Modifier patient</h1>

<form action="/CONTROLLER/patient_controller.php" method="POST">

    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= e($p['id']) ?>">

    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= e($p['nom']) ?>">

    <label for="preNom">Prénom :</label>
    <input type="text" id="preNom" name="prenom" value="<?= e($p['prenom']) ?>">

    <label for="dateDeNaissance">Date de naissance :</label>
    <input type="date" id="dateDeNaissance" name="date_de_naissance" value="<?= e($p['date_de_naissance']) ?>">

    <label for="telephone">Téléphone :</label>
    <input type="text" id="telephone" name="numero_de_telephone" value="<?= e($p['numero_de_telephone']) ?>">

    <label for="email">Email :</label>
    <input type="email" id="email" name="adresse_email" value="<?= e($p['adresse_email']) ?>">

    <label for="adresse">Adresse :</label>
    <input type="text" id="adresse" name="adresse" value="<?= e($p['adresse']) ?>">

    <label for="numeroRue">Numéro rue :</label>
    <input type="text" id="numeroRue" name="numero_rue" value="<?= e($p['numero_rue']) ?>">

    <label for="codePostal">Code postal :</label>
    <input type="number" id="codePostal" name="zip_code" value="<?= e($p['zip_code']) ?>">

    <label for="ville">Ville :</label>
    <input type="text" id="ville" name="ville" value="<?= e($p['ville']) ?>">

    <label for="registre-nationale">Registre Nationale :</label>
    <input type="text" id="registre-nationale" value="<?= e($p['registre_nationale']) ?>" disabled>
    <input type="hidden" id="registre-nationale" name="registre_nationale" value="<?= e($p['registre_nationale']) ?>">

    <label for="numeroPatient">Numéro patient interne :</label>
    <input type="text" id="numeroPatient" value="<?= e($p['numero_patient_interne']) ?>" disabled>

    <button type="submit">Modifier</button>

</form>
