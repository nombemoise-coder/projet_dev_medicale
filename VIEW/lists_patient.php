<h2>Liste des patients</h2>

<?php if (!empty($_SESSION['success'])): ?>
    <p><?= escapeHTML($_SESSION['success']) ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<form method="get" action="/CONTROLLER/patient_controller.php">
    <input type="text" name="search" placeholder="Rechercher un patient" value="<?= escapeHTML($termeRecherche ?? '') ?>">
    <button type="submit">Rechercher</button>
    <a href="/CONTROLLER/patient_controller.php">Reset</a>
</form>

<p>Nombre de résultats : <?= count($listePatients ?? []) ?></p>
<p><a href="/CONTROLLER/patient_controller.php?action=create_form">Ajouter un patient</a></p>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>N° patient</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de naissance</th>
        <th>Téléphone</th>
        <th>Email</th>
        <th>Ville</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($listePatients as $patient): ?>
        <tr>
            <td><?= escapeHTML($patient['id']) ?></td>
            <td><?= escapeHTML($patient['numero_patient_interne'] ?? '') ?></td>
            <td><?= escapeHTML($patient['nom']) ?></td>
            <td><?= escapeHTML($patient['prenom']) ?></td>
            <td><?= escapeHTML($patient['date_naissance'] ?? '') ?></td>
            <td><?= escapeHTML($patient['telephone'] ?? '') ?></td>
            <td><?= escapeHTML($patient['email'] ?? '') ?></td>
            <td><?= escapeHTML($patient['ville'] ?? '') ?></td>
            <td>
                <a href="/CONTROLLER/patient_controller.php?action=edit_form&id=<?= escapeHTML($patient['id']) ?>">Modifier</a>
                <a href="/CONTROLLER/patient_controller.php?action=delete&id=<?= escapeHTML($patient['id']) ?>" onclick="return confirm('Archiver ce patient ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
