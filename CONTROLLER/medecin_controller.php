<?php
/**
 * Contrôleur des médecins.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../MODEL/Medecin.php';

class MedecinController
{
    /**
     * Gère l'ajout, la modification, l'archivage et l'affichage des médecins.
     */
    public function gererApplication(): void
    {
        // Crée le modèle médecin.
        $medecinModel = new Medecin();

        // Message affiché à l'utilisateur.
        $messageUtilisateur = '';

        // Médecin à modifier, null par défaut.
        $medecinAModifier = null;

        // Mode modification désactivé par défaut.
        $modeModification = false;

        // Si l'utilisateur clique sur modifier.
        if (($_GET['action'] ?? '') === 'editer' && isset($_GET['id'])) {
            $medecinAModifier = $medecinModel->recupererUnMedecin((int)$_GET['id']);
            $modeModification = $medecinAModifier !== null;
        }

        // Si l'utilisateur clique sur supprimer/archiver.
        if (($_GET['action'] ?? '') === 'supprimer' && isset($_GET['id'])) {
            $medecinModel->archiverMedecin((int)$_GET['id']);
            $messageUtilisateur = $medecinModel->getMessage();
        }

        // Si le formulaire est envoyé.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Si un ID est présent, on modifie.
            if (!empty($_POST['id_medecin'])) {
                $medecinModel->modifierMedecin((int)$_POST['id_medecin'], $_POST);
            } else {
                // Sinon, on ajoute un nouveau médecin.
                $medecinModel->enregistrerMedecin($_POST);
            }

            // Récupère le message du modèle.
            $messageUtilisateur = $medecinModel->getMessage();
        }

        // Récupère les médecins actifs.
        $listeMedecins = $medecinModel->listerMedecins();

        // Valeurs par défaut pour le formulaire.
        $joursConsultation = $medecinModel->getDisponibilite();
        $heureDebut = $medecinModel->getHeureDebut();
        $heureFin = $medecinModel->getHeureFin();

        // Charge la vue.
        require __DIR__ . '/../VIEW/formulaire_medecin.php';
    }
}

// Lance le contrôleur.
$medecinController = new MedecinController();
$medecinController->gererApplication();
