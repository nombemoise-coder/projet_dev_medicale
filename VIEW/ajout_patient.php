<?php
session_start();
?>

<h1>Ajouter un patient</h1>

<!-- MESSAGE SUCCESS -->
<?php if (isset($_SESSION['success'])): ?>
    <p style="color: green;">
        <?= $_SESSION['success']; ?>
    </p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- FORMULAIRE CREATE -->
<form action="../CONTROLLER/patient_controller.php" method="POST">

    <!-- IMPORTANT : indique l'action au controller -->
    <input type="hidden" name="action" value="create">

    <div>
        <label for="nom">Nom</label>
        <input id="nom" type="text" name="nom" required>
    </div>

    <div>
        <label for="prenom">Prénom</label>
        <input id="prenom" type="text" name="prenom" required>
    </div>

    <div>
        <label for="date">Date de naissance</label>
        <input id="date" type="date" name="date_de_naissance">
    </div>

    <div>
        <label for="tel">Téléphone</label>
        <input id="tel" type="tel" name="numero_de_telephone">
    </div>

    <div>
        <label for="email">Email</label>
        <input id="email" type="email" name="adresse_email">
    </div>

    <div>
        <label for="adresse">Adresse</label>
        <input id="adresse" type="text" name="adresse">
    </div>

    <div>
        <label for="rue">Numéro rue</label>
        <input id="rue" type="text" name="numero_rue">
    </div>

    <div>
        <label for="zip">Code postal</label>
        <input id="zip" type="number" name="zip_code">
    </div>

    <div>
        <label for="ville">Ville</label>
        <input id="ville" type="text" name="ville">
    </div>

    <div>
        <label for="rn">Registre national</label>
        <input id="rn" type="text" name="registre_nationale">
    </div>

    <button type="submit">Ajouter le patient</button>

</form>