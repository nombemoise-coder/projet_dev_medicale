<?php
session_start();

require_once __DIR__ . "/../MODEL/Patient.php";

class PatientController
{
    private function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['nom'] ?? ''))) {
            $errors['nom'] = "Le nom est obligatoire.";
        }

        if (empty(trim($data['prenom'] ?? ''))) {
            $errors['prenom'] = "Le prénom est obligatoire.";
        }

        if (!empty($data['adresse_email']) &&
            !filter_var($data['adresse_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['adresse_email'] = "Email invalide.";
        }

        if (!empty($data['numero_de_telephone']) &&
            !preg_match('/^[0-9+\s\/.-]{7,20}$/', $data['numero_de_telephone'])) {
            $errors['numero_de_telephone'] = "Téléphone invalide.";
        }

        if (!empty($data['zip_code']) &&
            !preg_match('/^[0-9]{4}$/', $data['zip_code'])) {
            $errors['zip_code'] = "Code postal invalide (4 chiffres).";
        }

        if (!empty($data['date_de_naissance'])) {
            $date = strtotime($data['date_de_naissance']);

            if ($date === false) {
                $errors['date_de_naissance'] = "Date invalide.";
            } elseif ($date > time()) {
                $errors['date_de_naissance'] = "Date de naissance impossible.";
            }
        }

        if (!empty($data['registre_nationale'])) {
            $rn = preg_replace('/\D/', '', $data['registre_nationale']);

            if (strlen($rn) !== 11) {
                $errors['registre_nationale'] = "Registre national invalide (11 chiffres).";
            }
        }

        return $errors;
    }

    public function store(): void
    {
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;

            header("Location: /CONTROLLER/patient_controller.php?action=create_form");
            exit;
        }

        $patient = new Patient();

        $patient->create(
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_de_naissance'] ?? null,
            $_POST['numero_de_telephone'] ?? null,
            $_POST['adresse_email'] ?? null,
            $_POST['adresse'] ?? null,
            $_POST['numero_rue'] ?? null,
            $_POST['zip_code'] ?? null,
            $_POST['ville'] ?? null,
            $_POST['registre_nationale'] ?? null
        );

        $_SESSION['success'] = "Patient ajouté avec succès.";

        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }

    public function update(): void
    {
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;

            header("Location: /CONTROLLER/patient_controller.php?action=edit_form&id=" . ($_POST['id'] ?? 0));
            exit;
        }

        $patient = new Patient();

        $patient->update(
            $_POST['id'],
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_de_naissance'] ?? null,
            $_POST['numero_de_telephone'] ?? null,
            $_POST['adresse_email'] ?? null,
            $_POST['adresse'] ?? null,
            $_POST['numero_rue'] ?? null,
            $_POST['zip_code'] ?? null,
            $_POST['ville'] ?? null,
            $_POST['registre_nationale'] ?? null
        );

        $_SESSION['success'] = "Patient modifié avec succès.";

        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }
}

$controller = new PatientController();

$action = $_GET['action'] ?? 'list';

/* POST */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $postAction = $_POST['action'] ?? null;

    if ($postAction === 'create') {
        $controller->store();
    }

    if ($postAction === 'update') {
        $controller->update();
    }

    exit;
}

/*RECHERCHE DYNAMIQUE*/
if ($action === 'search_ajax') {

    $model = new Patient();

    $search = trim($_GET['search'] ?? '');

    $patients = !empty($search)
        ? $model->search($search)
        : $model->getAll();

    header('Content-Type: application/json');

    echo json_encode($patients);

    exit;
}

/*SUPPRIMER*/
if ($action === 'delete') {

    $id = (int) ($_GET['id'] ?? 0);

    if ($id > 0) {

        $model = new Patient();
        $model->delete($id);

        $_SESSION['success'] = "Patient supprimé (archivé).";
    }

    header("Location: /CONTROLLER/patient_controller.php");
    exit;
}

/* EDIT */
if ($action === 'edit_form') {

    $id = (int)($_GET['id'] ?? 0);

    if ($id <= 0) {
        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }

    $model = new Patient();
    $patient = $model->findById($id);

    if (!$patient) {
        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }

    $title = "Modifier patient";

    require __DIR__ . "/../VIEW/header.php";
    require __DIR__ . "/../VIEW/formulaire_edit_patient.php";
    require __DIR__ . "/../VIEW/footer.php";
    exit;
}

/* CREATE FORM */
if ($action === 'create_form') {

    $title = "Ajouter patient";

    require __DIR__ . "/../VIEW/header.php";
    require __DIR__ . "/../VIEW/ajout_patient.php";
    require __DIR__ . "/../VIEW/footer.php";
    exit;
}

/* LIST */
$model = new Patient();
$search = $_GET['search'] ?? '';

$patients = !empty($search)
    ? $model->search(trim($search))
    : $model->getAll();

$title = "Liste patients";

require __DIR__ . "/../VIEW/header.php";
require __DIR__ . "/../VIEW/lists_patient.php";
require __DIR__ . "/../VIEW/footer.php";

exit;

/* CREATE FORM */
if ($action === 'create_form') {

    $title = "Ajouter patient";

    require __DIR__ . "/../VIEW/header.php";
    require __DIR__ . "/../VIEW/ajout_patient.php";
    require __DIR__ . "/../VIEW/footer.php";
    exit;
}

/* LIST */
$model = new Patient();
$search = $_GET['search'] ?? '';

$patients = !empty($search)
    ? $model->search(trim($search))
    : $model->getAll();

$title = "Liste patients";

require __DIR__ . "/../VIEW/header.php";
require __DIR__ . "/../VIEW/lists_patient.php";
require __DIR__ . "/../VIEW/footer.php";

exit;