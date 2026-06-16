<?php
/**
 * Fichier : MODEL/Rendez_vous.php
 * Rôle : gérer les rendez-vous médicaux.
 */
require_once __DIR__ . '/Data_base.php';

class RendezVous
{
    // Connexion PDO à la base de données.
    private PDO $connexionBaseDonnees;

    // Message affiché à l'utilisateur après une action.
    private string $messageUtilisateur = '';

    public function __construct()
    {
        // Récupère la connexion unique à la base de données.
        $this->connexionBaseDonnees = Database::getInstance();
    }

    /**
     * Crée un rendez-vous.
     */
    public function create(int $identifiantPatient, int $identifiantMedecin, string $dateRdv, string $heureRdv, ?string $motifConsultation): bool
    {
        // Construit le timestamp attendu par PostgreSQL.
        $dateHeureRdv = $dateRdv . ' ' . $heureRdv . ':00';

        // Requête SQL d'insertion.
        $requeteSql = "
            INSERT INTO rendez_vous (id_patient, id_medecin, date_heure_rdv, motif_consultation)
            VALUES (:id_patient, :id_medecin, :date_heure_rdv, :motif_consultation)
        ";

        try {
            // Prépare la requête.
            $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

            // Exécute la création du rendez-vous.
            $requetePreparee->execute([
                ':id_patient' => $identifiantPatient,
                ':id_medecin' => $identifiantMedecin,
                ':date_heure_rdv' => $dateHeureRdv,
                ':motif_consultation' => $motifConsultation ?: null,
            ]);

            // Message de succès.
            $this->messageUtilisateur = 'Rendez-vous créé avec succès.';
            return true;
        } catch (PDOException $exception) {
            // Message d'erreur SQL.
            $this->messageUtilisateur = 'Erreur lors de la création du rendez-vous : ' . $exception->getMessage();
            return false;
        }
    }

    /**
     * Récupère tous les rendez-vous avec les noms patient/médecin.
     */
    public function getAll(): array
    {
        // Requête avec jointures pour afficher les informations lisibles.
        $requeteSql = "
            SELECT r.*,
                   p.nom AS patient_nom,
                   p.prenom AS patient_prenom,
                   m.nom AS medecin_nom,
                   m.prenom AS medecin_prenom
            FROM rendez_vous r
            INNER JOIN patient p ON p.id = r.id_patient
            INNER JOIN medecin m ON m.id = r.id_medecin
            ORDER BY r.date_heure_rdv DESC
        ";

        // Exécute et retourne les rendez-vous.
        return $this->connexionBaseDonnees->query($requeteSql)->fetchAll();
    }

    /**
     * Supprime définitivement un rendez-vous.
     */
    public function delete(int $identifiantRendezVous): bool
    {
        // Requête SQL de suppression.
        $requeteSql = "DELETE FROM rendez_vous WHERE id = :id";

        // Prépare la requête.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute la suppression.
        return $requetePreparee->execute([':id' => $identifiantRendezVous]);
    }

    // Retourne le message utilisateur.
    public function getMessage(): string
    {
        return $this->messageUtilisateur;
    }
}
