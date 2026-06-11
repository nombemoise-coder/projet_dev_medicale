<?php
session_start();

require_once __DIR__ . "/../MODEL/Patient.php";
require_once __DIR__ . "/../MODEL/Data_base.php";

class PatientController
{
    public function store(): void
    {
        $patient = new Patient();

        $patient->create(
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_de_naissance'],
            $_POST['numero_de_telephone'],
            $_POST['adresse_email'],
            $_POST['adresse'],
            $_POST['numero_rue'],
            $_POST['zip_code'],
            $_POST['ville'],
            $_POST['registre_nationale'] ?? null
        );

        $_SESSION['success'] = "Patient ajouté avec succès.";

        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }

    public function update(): void
    {
        $patient = new Patient();

        $patient->update(
            $_POST['id'],
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['date_de_naissance'],
            $_POST['numero_de_telephone'],
            $_POST['adresse_email'],
            $_POST['adresse'],
            $_POST['numero_rue'],
            $_POST['zip_code'],
            $_POST['ville'],
            $_POST['registre_nationale'] ?? null
        );

        $_SESSION['success'] = "Patient modifié avec succès.";

        header("Location: /CONTROLLER/patient_controller.php");
        exit;
    }
}

// ROUTING
$controller = new PatientController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($_POST['action'] === 'create') {
        $controller->store();
    }

    if ($_POST['action'] === 'update') {
        $controller->update();
    }

    exit;
}

// =========================
// AFFICHAGE VIEW
// =========================

$title = "Cabinet Médical";

require_once __DIR__ . "/../VIEW/header.php";
require_once __DIR__ . "/../VIEW/lists_patient.php";
require_once __DIR__ . "/../VIEW/footer.php";
