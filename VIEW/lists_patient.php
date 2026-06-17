<h2>Liste des patients</h2>

<?php if (!empty($_SESSION['success'])): ?>
    <p><?= escapeHTML($_SESSION['success']) ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Formulaire de recherche sans rechargement de page -->
<form onsubmit="return false;">
    <input type="text" id="input_recherche" placeholder="Rechercher un patient (nom ou prénom)..." autocomplete="off" value="<?= escapeHTML($termeRecherche ?? '') ?>">
    <button type="button" id="btn_reset">Reset</button>
</form>

<p>Nombre de résultats : <span id="compteur_resultats"><?= count($listePatients ?? []) ?></span></p>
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
    <!-- L'identifiant id="corps_tableau_patients" permet au JavaScript de cibler cette zone -->
    <tbody id="corps_tableau_patients">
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

<!-- Script JavaScript pour la recherche AJAX instantanée -->
<script>
    // Fonction pour échapper les caractères spéciaux HTML en JavaScript (sécurité)
    function escapeHTMLJS(str) {
        if (!str) return '';
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Fonction principale qui récupère les données et reconstruit le tableau
    function chargerPatients(termeRecherche = '') {
        var url = '/CONTROLLER/patient_controller.php?action=search_ajax&search=' + encodeURIComponent(termeRecherche);

        fetch(url)
            .then(response => response.json())
            .then(patients => {
                var tbody = document.getElementById('corps_tableau_patients');
                var compteur = document.getElementById('compteur_resultats');

                // 1. Mise à jour instantanée du compteur de lignes
                compteur.textContent = patients.length;

                // 2. Nettoyage des anciennes lignes du tableau
                tbody.innerHTML = '';

                // 3. Gestion du cas où aucun patient ne correspond
                if (patients.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="9" style="text-align:center;">Aucun patient trouvé</td></tr>';
                    return;
                }

                // 4. Génération dynamique des nouvelles lignes
                patients.forEach(function(patient) {
                    var row = document.createElement('tr');

                    // Récupération sécurisée des valeurs ou texte vide par défaut
                    var id = escapeHTMLJS(patient.id ? patient.id.toString() : '');
                    var numero = escapeHTMLJS(patient.numero_patient_interne || '');
                    var nom = escapeHTMLJS(patient.nom || '');
                    var prenom = escapeHTMLJS(patient.prenom || '');
                    var naissance = escapeHTMLJS(patient.date_naissance || '');
                    var telephone = escapeHTMLJS(patient.telephone || '');
                    var email = escapeHTMLJS(patient.email || '');
                    var ville = escapeHTMLJS(patient.ville || '');

                    // Remplit la ligne avec les données du patient en utilisant des variables dynamiques (${})
                    row.innerHTML = `
                    <!-- Affichage des informations personnelles et uniques du patient -->
                    <td>${id}</td>
                    <td>${numero}</td>
                    <td>${nom}</td>
                    <td>${prenom}</td>
                    <td>${naissance}</td>
                    <td>${telephone}</td>
                    <td>${email}</td>
                    <td>${ville}</td>
                    <td>
                        <!-- Lien vers le formulaire pour modifier les informations du patient grâce à son identifiant -->
                        <a href="/CONTROLLER/patient_controller.php?action=edit_form&id=${id}">Modifier</a>

                        <!-- Lien de suppression avec une boîte de dialogue pour confirmer l'archivage et éviter les erreurs -->
                        <a href="/CONTROLLER/patient_controller.php?action=delete&id=${id}" onclick="return confirm('Archiver ce patient ?')">Supprimer</a>
                    </td>
                `;
                    // Ajoute la nouvelle ligne créée dans le corps du tableau HTML
                    tbody.appendChild(row);
                });
            })
            // Attrape et affiche dans la console du navigateur les erreurs de connexion ou de script
            .catch(error => console.error('Erreur lors de la recherche des patients :', error));
    }

    // Déclenche la recherche à chaque fois que l'utilisateur écrit une lettre
    document.getElementById('input_recherche').addEventListener('input', function() {
        chargerPatients(this.value.trim());
    });

    // Réinitialise le champ de recherche et réaffiche toute la liste
    document.getElementById('btn_reset').addEventListener('click', function() {
        var input = document.getElementById('input_recherche');
        input.value = '';
        chargerPatients('');
    });
</script>
