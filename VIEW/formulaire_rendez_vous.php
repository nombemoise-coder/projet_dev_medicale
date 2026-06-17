<!-- Titre h2 -->
<h2>Créer un rendez-vous</h2>

<!-- Affiche le message de succès s'il existe dans la session, puis le supprime pour ne pas le réafficher au rechargement -->
<?php if (!empty($_SESSION['success'])): ?>
    <p><?= escapeHTML($_SESSION['success']) ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Formulaire d'envoi pour créer un nouveau rendez-vous via le contrôleur -->
<form method="post" action="/CONTROLLER/rendez_vous_controller.php">
    <!-- Action cachée pour dire au fichier PHP de lancer la création -->
    <input type="hidden" name="action" value="create">

    <label>Patient</label>
    <!-- Le champ de saisie textuelle lié à la datalist -->
    <input type="text" name="patient_recherche" id="patient_recherche" list="patients_list" placeholder="Tapez le nom du patient..." required>

    <!-- L'identifiant réel envoyé au serveur caché ici -->
    <input type="hidden" name="patient_id" id="patient_id">

    <!-- La liste cachée qui contient tous les patients -->
    <datalist id="patients_list">
        <?php foreach ($listePatients as $patient): ?>
        <option data-id="<?= escapeHTML($patient['id']) ?>" value="<?= escapeHTML($patient['nom'] . ' ' . $patient['prenom']) ?>">
            <?php endforeach; ?>
    </datalist>

    <!-- Liste déroulante obligatoire affichant les médecins disponibles avec leurs spécialités -->
    <label>Médecin</label>
    <select name="medecin_id" required>

        <?php
        // Boucle sur le tableau des médecins pour générer chaque option de la liste
        foreach ($listeMedecins as $medecin): ?>
            <!-- L'identifiant envoyé au serveur est sécurisé, le texte affiche le nom complet -->
            <option value="<?= escapeHTML($medecin['id']) ?>">
                Dr <?= escapeHTML($medecin['nom'] . ' ' . $medecin['prenom'] . ' - ' . $medecin['specialite']) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <!-- Formulaire pour choisir le moment et la raison du rendez-vous -->
    <label>Date</label>

    <!-- Champ date obligatoire -->
    <input type="date" name="date_rdv" required>

    <label>Heure</label>
    <!-- Champ heure obligatoire -->
    <input type="time" name="heure_rdv" required>

    <!-- Champ texte facultatif pour la raison de la visite -->
    <label>Motif</label>
    <input type="text" name="motif">

    <!-- Bouton submit pour valider et créer le rendez-vous -->
    <button type="submit">Créer</button>
</form>

<!-- Titre principal de la section d'affichage -->
<h2>Liste des rendez-vous</h2>
<!-- Tableau avec bordure contenant l'historique des rendez-vous -->
<table border="1">
    <thead>
    <!-- Ligne d'en-tête définissant le nom de chaque colonne -->
    <tr>
        <!-- Colonne réservée aux boutons (modifier, supprimer...) -->
        <th>Patient</th>
        <th>Médecin</th>
        <th>Date</th>
        <th>Heure</th>
        <th>Motif</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>

    <!-- Boucle qui parcourt chaque rendez-vous de la base de données pour générer les lignes du tableau -->
    <?php foreach ($listeRendezVous as $rendezVous): ?>
        <?php

        // Convertit le timestamp SQL en date lisible.
        $dateRdv = date('Y-m-d', strtotime($rendezVous['date_heure_rdv']));

        // Convertit le timestamp SQL en heure lisible.
        $heureRdv = date('H:i', strtotime($rendezVous['date_heure_rdv']));
        ?>
        <!-- Ligne dynamique pour un rendez-vous spécifique -->
        <tr>
            <!-- Affichage sécurisé du nom complet du patient -->
            <td><?= escapeHTML($rendezVous['patient_nom'] . ' ' . $rendezVous['patient_prenom']) ?></td>
            <!-- Affichage sécurisé du nom complet du médecin -->
            <td><?= escapeHTML($rendezVous['medecin_nom'] . ' ' . $rendezVous['medecin_prenom']) ?></td>
            <td><?= escapeHTML($dateRdv) ?></td>
            <td><?= escapeHTML($heureRdv) ?></td>

            <!-- Affichage du motif ou texte vide s'il n'y en a pas (sécurité anti-erreur) -->
            <td><?= escapeHTML($rendezVous['motif_consultation'] ?? '') ?></td>
            <td>
                <!-- Lien de suppression avec demande de confirmation en JavaScript -->
                <a href="/CONTROLLER/rendez_vous_controller.php?action=delete&id=<?= escapeHTML($rendezVous['id']) ?>" onclick="return confirm('Supprimer ce rendez-vous ?')">Supprimer</a>
            </td>
        </tr>

        <!-- Fin de la boucle de la liste des rendez-vous -->
    <?php endforeach; ?>
    </tbody>
</table>
<script>
    // Écoute en temps réel ce que l'utilisateur tape dans la barre de recherche des patients
    document.getElementById('patient_recherche').addEventListener('input', function() {
        var input = this;
        var list = document.getElementById('patients_list');
        var hiddenInput = document.getElementById('patient_id');
        var inputValue = input.value;

        // Réinitialise l'ID masqué
        hiddenInput.value = "";

        // Cherche si la valeur tapée correspond à un patient de la liste
        for (var i = 0; i < list.options.length; i++) {
            var option = list.options[i];
            if (option.value === inputValue) {
                // Assigne l'ID réel au champ masqué pour le contrôleur PHP
                hiddenInput.value = option.getAttribute('data-id');
                break;
            }
        }
    });
</script>
