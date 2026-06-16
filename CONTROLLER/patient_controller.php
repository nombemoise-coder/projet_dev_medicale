<?php
/**
 * Contrôleur des patients.
 */
session_start();
require_once __DIR__ . '/../MODEL/Patient.php';

class PatientController
{
    /**
     * Valide les données du formulaire patient.
     */
    private function validerDonneesPatient(array $donneesFormulaire): array
    {
        // Tableau contenant les erreurs détectées.
        $erreursValidation = [];

        // Vérifie le nom.
        if (trim($donneesFormulaire['nom'] ?? '') === '') {
            $erreursValidation['nom'] = 'Le nom est obligatoire.';
        }

        // Vérifie le prénom.
        if (trim($donneesFormulaire['prenom'] ?? '') === '') {
            $erreursValidation['prenom'] = 'Le prénom est obligatoire.';
        }

        // Vérifie l'adresse email si elle est remplie.
        if (!empty($donneesFormulaire['email']) && !filter_var($donneesFormulaire['email'], FILTER_VALIDATE_EMAIL)) {
            $erreursValidation['email'] = 'Adresse email invalide.';
        }

        // Vérifie le téléphone si rempli.
        if (!empty($donneesFormulaire['telephone']) && !preg_match('/^[0-9+\s\/.\-]{7,20}$/', $donneesFormulaire['telephone'])) {
            $erreursValidation['telephone'] = 'Numéro de téléphone invalide.';
        }

        // Vérifie le code postal belge si rempli.
        if (!empty($donneesFormulaire['code_postal']) && !preg_match('/^[0-9]{4}$/', $donneesFormulaire['code_postal'])) {
            $erreursValidation['code_postal'] = 'Le code postal doit contenir 4 chiffres.';
        }

        // Vérifie la date de naissance si remplie.
        if (!empty($donneesFormulaire['date_naissance'])) {
            $dateNaissance = strtotime($donneesFormulaire['date_naissance']);
            if ($dateNaissance === false || $dateNaissance > time()) {
                $erreursValidation['date_naissance'] = 'Date de naissance invalide.';
            }
        }

        // Vérifie le registre national si rempli.
        if (!empty($donneesFormulaire['registre_national'])) {
            $registreNationalNettoye = preg_replace('/\D/', '', $donneesFormulaire['registre_national']);
            if (strlen($registreNationalNettoye) !== 11) {
                $erreursValidation['registre_national'] = 'Le registre national doit contenir 11 chiffres.';
            }
        }

        // Retourne toutes les erreurs trouvées.
        return $erreursValidation;
    }

    /**
     * Enregistre un nouveau patient.
     */
    public function store(): void
    {
        // Valide les données POST.
        $erreursValidation = $this->validerDonneesPatient($_POST);

        // Si des erreurs existent, on revient au formulaire.
        if (!empty($erreursValidation)) {
            $_SESSION['errors'] = $erreursValidation;
            $_SESSION['old'] = $_POST;
            header('Location: /CONTROLLER/patient_controller.php?action=create_form');
            exit;
        }

        // Crée le modèle Patient.
        $patientModel = new Patient();

        // Demande au modèle de créer le patient.
        $patientModel->create(
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_naissance'] ?? null,
            $_POST['telephone'] ?? null,
            $_POST['email'] ?? null,
            $_POST['adresse'] ?? null,
            $_POST['numero_rue'] ?? null,
            $_POST['code_postal'] ?? null,
            $_POST['ville'] ?? null,
            $_POST['registre_national'] ?? null
        );

        // Stocke le message de succès.
        $_SESSION['success'] = 'Patient ajouté avec succès.';

        // Redirige vers la liste.
        header('Location: /CONTROLLER/patient_controller.php');
        exit;
    }

    /**
     * Modifie un patient existant.
     */
    public function update(): void
    {
        // Valide les données POST.
        $erreursValidation = $this->validerDonneesPatient($_POST);

        // Récupère l'identifiant patient.
        $identifiantPatient = (int)($_POST['id'] ?? 0);

        // Si erreur, retour au formulaire de modification.
        if (!empty($erreursValidation)) {
            $_SESSION['errors'] = $erreursValidation;
            $_SESSION['old'] = $_POST;
            header('Location: /CONTROLLER/patient_controller.php?action=edit_form&id=' . $identifiantPatient);
            exit;
        }

        // Crée le modèle Patient.
        $patientModel = new Patient();

        // Lance la modification.
        $patientModel->update(
            $identifiantPatient,
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_naissance'] ?? null,
            $_POST['telephone'] ?? null,
            $_POST['email'] ?? null,
            $_POST['adresse'] ?? null,
            $_POST['numero_rue'] ?? null,
            $_POST['code_postal'] ?? null,
            $_POST['ville'] ?? null,
            $_POST['registre_national'] ?? null
        );

        // Message de succès.
        $_SESSION['success'] = 'Patient modifié avec succès.';

        // Retour à la liste.
        header('Location: /CONTROLLER/patient_controller.php');
        exit;
    }
}

// Crée le contrôleur.
$patientController = new PatientController();

// Récupère l'action demandée dans l'URL.
$actionDemandee = $_GET['action'] ?? 'list';

// Gestion des formulaires envoyés en POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actionPost = $_POST['action'] ?? '';

    if ($actionPost === 'create') {
        $patientController->store();
    }

    if ($actionPost === 'update') {
        $patientController->update();
    }

    exit;
}

// Recherche dynamique AJAX.
if ($actionDemandee === 'search_ajax') {
    $patientModel = new Patient();
    $termeRecherche = trim($_GET['search'] ?? '');
    $listePatients = $termeRecherche !== '' ? $patientModel->search($termeRecherche) : $patientModel->getAll();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($listePatients, JSON_UNESCAPED_UNICODE);
    exit;
}

// Suppression logique d'un patient.
if ($actionDemandee === 'delete') {
    $identifiantPatient = (int)($_GET['id'] ?? 0);
    if ($identifiantPatient > 0) {
        $patientModel = new Patient();
        $patientModel->delete($identifiantPatient);
        $_SESSION['success'] = 'Patient archivé avec succès.';
    }
    header('Location: /CONTROLLER/patient_controller.php');
    exit;
}

// Affichage du formulaire de modification.
if ($actionDemandee === 'edit_form') {
    $identifiantPatient = (int)($_GET['id'] ?? 0);
    $patientModel = new Patient();
    $patient = $patientModel->findById($identifiantPatient);
    if (!$patient) {
        header('Location: /CONTROLLER/patient_controller.php');
        exit;
    }
    $title = 'Modifier patient';
    require __DIR__ . '/../VIEW/header.php';
    require __DIR__ . '/../VIEW/formulaire_edit_patient.php';
    require __DIR__ . '/../VIEW/footer.php';
    exit;
}

// Affichage du formulaire d'ajout.
if ($actionDemandee === 'create_form') {
    $title = 'Ajouter patient';
    require __DIR__ . '/../VIEW/header.php';
    require __DIR__ . '/../VIEW/ajout_patient.php';
    require __DIR__ . '/../VIEW/footer.php';
    exit;
}

// Affichage de la liste des patients.
$patientModel = new Patient();
$termeRecherche = trim($_GET['search'] ?? '');
$listePatients = $termeRecherche !== '' ? $patientModel->search($termeRecherche) : $patientModel->getAll();
$title = 'Liste patients';
require __DIR__ . '/../VIEW/header.php';
require __DIR__ . '/../VIEW/lists_patient.php';
require __DIR__ . '/../VIEW/footer.php';
exit;
