<h2>Créer un rendez-vous</h2>

<?php if (!empty($_SESSION['success'])): ?>
    <p><?= escapeHTML($_SESSION['success']) ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<form method="post" action="/CONTROLLER/rendez_vous_controller.php">
    <input type="hidden" name="action" value="create">

    <label>Patient</label>
    <select name="patient_id" required>
        <?php foreach ($listePatients as $patient): ?>
            <option value="<?= escapeHTML($patient['id']) ?>">
                <?= escapeHTML($patient['nom'] . ' ' . $patient['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Médecin</label>
    <select name="medecin_id" required>
        <?php foreach ($listeMedecins as $medecin): ?>
            <option value="<?= escapeHTML($medecin['id']) ?>">
                Dr <?= escapeHTML($medecin['nom'] . ' ' . $medecin['prenom'] . ' - ' . $medecin['specialite']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Date</label>
    <input type="date" name="date_rdv" required>

    <label>Heure</label>
    <input type="time" name="heure_rdv" required>

    <label>Motif</label>
    <input type="text" name="motif">

    <button type="submit">Créer</button>
</form>

<h2>Liste des rendez-vous</h2>
<table border="1">
    <thead>
    <tr>
        <th>Patient</th>
        <th>Médecin</th>
        <th>Date</th>
        <th>Heure</th>
        <th>Motif</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($listeRendezVous as $rendezVous): ?>
        <?php
        // Convertit le timestamp SQL en date lisible.
        $dateRdv = date('Y-m-d', strtotime($rendezVous['date_heure_rdv']));
        // Convertit le timestamp SQL en heure lisible.
        $heureRdv = date('H:i', strtotime($rendezVous['date_heure_rdv']));
        ?>
        <tr>
            <td><?= escapeHTML($rendezVous['patient_nom'] . ' ' . $rendezVous['patient_prenom']) ?></td>
            <td><?= escapeHTML($rendezVous['medecin_nom'] . ' ' . $rendezVous['medecin_prenom']) ?></td>
            <td><?= escapeHTML($dateRdv) ?></td>
            <td><?= escapeHTML($heureRdv) ?></td>
            <td><?= escapeHTML($rendezVous['motif_consultation'] ?? '') ?></td>
            <td>
                <a href="/CONTROLLER/rendez_vous_controller.php?action=delete&id=<?= escapeHTML($rendezVous['id']) ?>" onclick="return confirm('Supprimer ce rendez-vous ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
