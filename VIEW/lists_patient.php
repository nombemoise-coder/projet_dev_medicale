<?php
require_once __DIR__ . "/../MODEL/Patient.php";

$model = new Patient();
$patients = $model->getAll();

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>

<h1>Liste des patients</h1>

<a href="/CONTROLLER/patient_controller.php">+ Ajouter patient</a>

<table border="1">
    <a>JJJ</a>

    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date naissance</th>
        <th>Téléphone</th>
        <th>Email</th>
        <th>Adresse</th>
        <th>Numéro rue</th>
        <th>Code postal</th>
        <th>Ville</th>
        <th>Registre national</th>
        <th>Numéro interne</th>
        <th>Action</th>
    </tr>

    <?php foreach ($patients as $p): ?>
        <tr>
            <td><?= e($p['id']) ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= e($p['prenom']) ?></td>
            <td><?= e($p['date_de_naissance']) ?></td>
            <td><?= e($p['numero_de_telephone']) ?></td>
            <td><?= e($p['adresse_email']) ?></td>
            <td><?= e($p['adresse']) ?></td>
            <td><?= e($p['numero_rue']) ?></td>
            <td><?= e($p['zip_code']) ?></td>
            <td><?= e($p['ville']) ?></td>
            <td><?= e($p['registre_nationale']) ?></td>
            <td><?= e($p['numero_patient_interne']) ?></td>

            <td>
                <a href="/VIEW/formulaire_edit_patient.php?id=<?= e($p['id']) ?>">Modifier</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>
