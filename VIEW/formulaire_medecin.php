<?php require __DIR__ . '/header.php'; ?>
<h2><?= $modeModification ? 'Modifier un médecin' : 'Ajouter un médecin' ?></h2>

<?php if (!empty($messageUtilisateur)): ?>
    <p><?= escapeHTML($messageUtilisateur) ?></p>
<?php endif; ?>

<form method="post" action="/CONTROLLER/medecin_controller.php">
    <?php if ($modeModification): ?>
        <input type="hidden" name="id_medecin" value="<?= escapeHTML($medecinAModifier['id']) ?>">
    <?php endif; ?>

    <label>Nom</label>
    <input type="text" name="nom" value="<?= escapeHTML($medecinAModifier['nom'] ?? '') ?>" required>

    <label>Prénom</label>
    <input type="text" name="prenom" value="<?= escapeHTML($medecinAModifier['prenom'] ?? '') ?>" required>

    <label>Spécialité</label>
    <input type="text" name="specialite" value="<?= escapeHTML($medecinAModifier['specialite'] ?? '') ?>" required>

    <label>Jours de consultation</label>
    <input type="text" name="jours_consultation" value="<?= escapeHTML($medecinAModifier['jours_consultation'] ?? $joursConsultation) ?>">

    <label>Heure début</label>
    <input type="time" name="heure_debut" value="<?= escapeHTML($medecinAModifier['heure_debut'] ?? $heureDebut) ?>">

    <label>Heure fin</label>
    <input type="time" name="heure_fin" value="<?= escapeHTML($medecinAModifier['heure_fin'] ?? $heureFin) ?>">

    <button type="submit"><?= $modeModification ? 'Modifier' : 'Ajouter' ?></button>
</form>

<h2>Liste des médecins</h2>
<table border="1">
    <thead>
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Spécialité</th>
        <th>Horaires</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($listeMedecins as $medecin): ?>
        <tr>
            <td><?= escapeHTML($medecin['nom']) ?></td>
            <td><?= escapeHTML($medecin['prenom']) ?></td>
            <td><?= escapeHTML($medecin['specialite']) ?></td>
            <td><?= escapeHTML($medecin['heure_debut']) ?> - <?= escapeHTML($medecin['heure_fin']) ?></td>
            <td>
                <a href="/CONTROLLER/medecin_controller.php?action=editer&id=<?= escapeHTML($medecin['id']) ?>">Modifier</a>
                <a href="/CONTROLLER/medecin_controller.php?action=supprimer&id=<?= escapeHTML($medecin['id']) ?>" onclick="return confirm('Archiver ce médecin ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/footer.php'; ?>
