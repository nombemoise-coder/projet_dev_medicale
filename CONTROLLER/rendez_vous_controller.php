<?php
/**
 * Contrôleur des rendez-vous.
 */
session_start();
require_once __DIR__ . '/../MODEL/Rendez_vous.php';
require_once __DIR__ . '/../MODEL/Patient.php';
require_once __DIR__ . '/../MODEL/Medecin.php';

class RendezVousController
{
    /**
     * Gère la création, la suppression et l'affichage des rendez-vous.
     */
    public function handle(): void
    {
        // Crée le modèle rendez-vous.
        $rendezVousModel = new RendezVous();

        // Si le formulaire de création est envoyé.
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
            $rendezVousModel->create(
                (int)$_POST['patient_id'],
                (int)$_POST['medecin_id'],
                $_POST['date_rdv'],
                $_POST['heure_rdv'],
                $_POST['motif'] ?? null
            );
            $_SESSION['success'] = $rendezVousModel->getMessage();
            header('Location: /CONTROLLER/rendez_vous_controller.php');
            exit;
        }

        // Si l'utilisateur demande une suppression.
        if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
            $rendezVousModel->delete((int)$_GET['id']);
            $_SESSION['success'] = 'Rendez-vous supprimé.';
            header('Location: /CONTROLLER/rendez_vous_controller.php');
            exit;
        }

        // Récupère les patients pour la liste déroulante.
        $listePatients = (new Patient())->getAll();

        // Récupère les médecins pour la liste déroulante.
        $listeMedecins = (new Medecin())->listerMedecins();

        // Récupère les rendez-vous à afficher.
        $listeRendezVous = $rendezVousModel->getAll();

        // Titre de la page.
        $title = 'Gestion des rendez-vous';

        // Charge les vues.
        require __DIR__ . '/../VIEW/header.php';
        require __DIR__ . '/../VIEW/formulaire_rendez_vous.php';
        require __DIR__ . '/../VIEW/footer.php';
    }
}

// Lance le contrôleur.
(new RendezVousController())->handle();
