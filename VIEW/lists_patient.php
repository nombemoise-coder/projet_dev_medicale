<?php
function e($v)
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

    <h1>Liste des patients</h1>

<?php if (!empty($_SESSION['success'])): ?>
    <p style="color:green;">
        <?= e($_SESSION['success']) ?>
    </p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

    <form method="GET" action="/CONTROLLER/patient_controller.php">
        <label for="rechercher">Rechercher Patient :</label>

        <input
                type="text"
                id="rechercher"
                name="search"
                placeholder="Nom, prénom, RN, ville..."
                value="<?= e($search ?? '') ?>"
        >

        <button type="submit">Rechercher</button>

        <a href="/CONTROLLER/patient_controller.php">Reset</a>
        <a href="/index.php">Retour à l'accueil</a>
    </form>

    <br>

    <p>
        Nombre de résultats :
        <span id="resultCount">
        <?= count($patients ?? []) ?>
    </span>
    </p>

    <a href="/CONTROLLER/patient_controller.php?action=create_form">
        + Ajouter patient(e)
    </a>

<?php if (empty($patients)): ?>

    <p>Aucun patient trouvé.</p>

<?php else: ?>

    <table border="1">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Adresse</th>
            <th>N° rue</th>
            <th>Code postal</th>
            <th>Ville</th>
            <th>RN</th>
            <th>N° patient</th>
            <th>Action</th>
        </tr>
        </thead>

        <tbody id="patientsTableBody">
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
                    <a href="/CONTROLLER/patient_controller.php?action=edit_form&id=<?= e($p['id']) ?>">
                        Modifier
                    </a>

                    <a href="/CONTROLLER/patient_controller.php?action=delete&id=<?= e($p['id']) ?>"
                       onclick="return confirm('Supprimer ce patient ?')">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<script>

    const searchInput = document.getElementById('rechercher');
    const tableBody = document.getElementById('patientsTableBody');
    const resultCount = document.getElementById('resultCount');

    searchInput.addEventListener('keyup', async function () {

        const search = this.value;

        try {

            const response = await fetch(
                '/CONTROLLER/patient_controller.php?action=search_ajax&search='
                + encodeURIComponent(search)
            );

            const patients = await response.json();

            tableBody.innerHTML = '';

            resultCount.textContent = patients.length;

            if (patients.length === 0) {

                tableBody.innerHTML =
                    '<tr><td colspan="13">Aucun patient trouvé</td></tr>';

                return;
            }

            patients.forEach(patient => {

                tableBody.innerHTML += `
                <tr>
                    <td>${patient.id ?? ''}</td>
                    <td>${patient.nom ?? ''}</td>
                    <td>${patient.prenom ?? ''}</td>
                    <td>${patient.date_de_naissance ?? ''}</td>
                    <td>${patient.numero_de_telephone ?? ''}</td>
                    <td>${patient.adresse_email ?? ''}</td>
                    <td>${patient.adresse ?? ''}</td>
                    <td>${patient.numero_rue ?? ''}</td>
                    <td>${patient.zip_code ?? ''}</td>
                    <td>${patient.ville ?? ''}</td>
                    <td>${patient.registre_nationale ?? ''}</td>
                    <td>${patient.numero_patient_interne ?? ''}</td>
                    <td>
                        <a href="/CONTROLLER/patient_controller.php?action=edit_form&id=${patient.id}">
                            Modifier
                        </a>
                    </td>
                    <td>
                        <a href="/CONTROLLER/patient_controller.php?action=delete&id=<?= e($p['id']) ?>"
                       onclick="return confirm('Supprimer ce patient ?')">
                        Supprimer
                        </a>
                    </td>
                </tr>
            `;
            });

        }
        catch(error) {

            console.error(error);

            alert('Erreur lors de la recherche');
        }
    });

</script>
