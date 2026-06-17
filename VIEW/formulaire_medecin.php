<?php
// Inclusion du haut de page commun du site
require __DIR__ . '/header.php'; ?>

<!-- Titre dynamique : change selon qu'on ajoute ou qu'on modifie un médecin -->
<h2><?= $modeModification ? 'Modifier un médecin' : 'Ajouter un médecin' ?></h2>

<?php
// Affiche un message d'alerte ou de succès à l'utilisateur s'il y en a un
if (!empty($messageUtilisateur)): ?>
    <p><?= escapeHTML($messageUtilisateur) ?></p>
<?php endif; ?>

<!-- Formulaire envoyé au contrôleur pour enregistrer les données du médecin -->
<form method="post" action="/CONTROLLER/medecin_controller.php">
    <?php
    // Si on est en mode modification, on envoie l'ID caché pour savoir quel médecin mettre à jour
    if ($modeModification): ?>
        <input type="hidden" name="id_medecin" value="<?= escapeHTML($medecinAModifier['id']) ?>">
    <?php endif; ?>

    <!-- Champ obligatoire pour le nom de famille -->
    <label>Nom</label>
    <input type="text" name="nom" value="<?= escapeHTML($medecinAModifier['nom'] ?? '') ?>" required>

    <!-- Champ obligatoire pour le prénom -->
    <label>Prénom</label>
    <input type="text" name="prenom" value="<?= escapeHTML($medecinAModifier['prenom'] ?? '') ?>" required>

    <!-- Liste déroulante des spécialités avec présélection automatique en mode modification -->
    <label>Spécialité</label>
    <select name="specialite" required>
        <option value="Médecine Générale" <?= ($medecinAModifier['specialite'] ?? 'Médecine Générale') === 'Médecine Générale' ? 'selected' : '' ?>>Médecine Générale</option>
        <option value="Cardiologie" <?= ($medecinAModifier['specialite'] ?? '') === 'Cardiologie' ? 'selected' : '' ?>>Cardiologie</option>
        <option value="Pédiatrie" <?= ($medecinAModifier['specialite'] ?? '') === 'Pédiatrie' ? 'selected' : '' ?>>Pédiatrie</option>
        <option value="Dermatologie" <?= ($medecinAModifier['specialite'] ?? '') === 'Dermatologie' ? 'selected' : '' ?>>Dermatologie</option>
        <option value="Gynécologie" <?= ($medecinAModifier['specialite'] ?? '') === 'Gynécologie' ? 'selected' : '' ?>>Gynécologie</option>
    </select>

    <!-- Jours travaillés par le médecin (ex: Lundi, Mardi) -->
    <label>Jours de consultation</label>
    <input type="text" name="jours_consultation" value="<?= escapeHTML($medecinAModifier['jours_consultation'] ?? $joursConsultation) ?>">

    <!-- Heure de début de service -->
    <label>Heure début</label>
    <input type="time" name="heure_debut" value="<?= escapeHTML($medecinAModifier['heure_debut'] ?? $heureDebut) ?>">

    <!-- Heure de fin de service -->
    <label>Heure fin</label>
    <input type="time" name="heure_fin" value="<?= escapeHTML($medecinAModifier['heure_fin'] ?? $heureFin) ?>">

    <!-- Bouton dont le texte s'adapte à l'action en cours -->
    <button type="submit"><?= $modeModification ? 'Modifier' : 'Ajouter' ?></button>
</form>

<h2>Liste des médecins</h2>
<!-- Tableau d'affichage avec bordures pour lister les médecins de la base -->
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
    <?php
    // Boucle pour afficher chaque médecin trouvé dans la base de données
    foreach ($listeMedecins as $medecin): ?>
        <tr>
            <td><?= escapeHTML($medecin['nom']) ?></td>
            <td><?= escapeHTML($medecin['prenom']) ?></td>
            <td><?= escapeHTML($medecin['specialite']) ?></td>
            <!-- Fusion de l'heure de début et de fin pour l'affichage du planning -->
            <td><?= escapeHTML($medecin['heure_debut']) ?> - <?= escapeHTML($medecin['heure_fin']) ?></td>
            <td>
                <!-- Liens pour charger le médecin dans le formulaire ou pour le supprimer définitivement -->
                <a href="/CONTROLLER/medecin_controller.php?action=editer&id=<?= escapeHTML($medecin['id']) ?>">Modifier</a>
                <a href="/CONTROLLER/medecin_controller.php?action=supprimer&id=<?= escapeHTML($medecin['id']) ?>" onclick="return confirm('Archiver ce médecin ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?> <!-- Fin de la liste de génération des lignes -->
    </tbody>
</table>

<?php
// Inclusion du bas de page commun du site
require __DIR__ . '/footer.php'; ?>
