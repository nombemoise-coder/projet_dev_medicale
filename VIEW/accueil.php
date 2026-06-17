<section class="dashboard-container">

    <!-- Message de bienvenue personnalisé selon l'heure -->
    <?php
    date_default_timezone_set('Europe/Paris');
    $heure = date('H');
    if ($heure >= 6 && $heure < 15) {
        $bonjour = "☀️ Bon réveil et bonne journée";
    } else {
        $bonjour = "🌙 Bon courage pour la fin de journée";
    }
    ?>
    <!-- Une bannière pour la page d'accueil -->
    <div class="welcome-banner">
        <h2><?= $bonjour ?>, Super Secrétaire ! 👋</h2>
        <p>Prête à gérer le cabinet aujourd'hui ? Voici vos outils indispensables.</p>
    </div>

    <!-- Les Actions Rapides -->
    <h3>⚡ Actions rapides</h3>
    <div class="quick-actions-grid">
        <a href="/CONTROLLER/patient_controller.php?action=create_form" class="btn-action btn-patient">
            ➕ Ajouter un Patient
        </a>
        <a href="/CONTROLLER/rendez_vous_controller.php" class="btn-action btn-rdv">
            📅 Prendre un RDV
        </a>
    </div>

    <!-- Le Tableau de bord -->
    <h3>📊 L'état du cabinet aujourd'hui</h3>
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-icon">👥</span>
            <h4>Patients totaux</h4>
            <p class="stat-number">1 520</p>
        </div>

        <div class="stat-card">
            <span class="stat-icon">🩺</span>
            <h4>Médecins actifs</h4>
            <p class="stat-number">6</p>
        </div>

        <div class="stat-card stat-card-highlight">
            <span class="stat-icon">✅</span>
            <h4>RDV prévus ce jour</h4>
            <p class="stat-number text-highlight">24</p>
        </div>
    </div>

    <!-- Les Liens de Gestion Classiques -->
    <h3>📂 Menus de gestion</h3>
    <ul class="management-list">
        <!-- Bouton "gérer les patients -->
        <li>
            <a href="/CONTROLLER/patient_controller.php">
                👥 Gérer les patients <span class="arrow-right">➔</span>
            </a>
        </li>
        <!-- Bouton "gérer les médecins -->
        <li>
            <a href="/CONTROLLER/medecin_controller.php">
                👨‍⚕️ Gérer les médecins <span class="arrow-right">➔</span>
            </a>
        </li>
        <!-- Bouton "gérer les R.DV -->
        <li>
            <a href="/CONTROLLER/rendez_vous_controller.php">
                📅 Gérer les rendez-vous <span class="arrow-right">➔</span>
            </a>
        </li>
    </ul>

</section>
