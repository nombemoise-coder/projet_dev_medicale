<?php
/**
 * Fichier : MODEL/Medecin.php
 * Rôle : gérer les médecins dans la base de données.
 */
require_once __DIR__ . '/Data_base.php';

class Medecin
{
    // Connexion PDO à la base de données.
    private PDO $connexionBaseDonnees;

    // Message de retour affiché dans la vue.
    private string $messageUtilisateur = '';

    public function __construct()
    {
        // Récupère la connexion unique à PostgreSQL.
        $this->connexionBaseDonnees = Database::getInstance();
    }

    /**
     * Ajoute un médecin.
     */
    public function enregistrerMedecin(array $donneesFormulaire): bool
    {
        // Nettoie les champs du formulaire.
        $nomMedecin = trim($donneesFormulaire['nom'] ?? '');
        $prenomMedecin = trim($donneesFormulaire['prenom'] ?? '');
        $specialiteMedecin = trim($donneesFormulaire['specialite'] ?? '');
        $joursConsultation = trim($donneesFormulaire['jours_consultation'] ?? 'Lundi au vendredi');
        $heureDebut = trim($donneesFormulaire['heure_debut'] ?? '08:00');
        $heureFin = trim($donneesFormulaire['heure_fin'] ?? '17:00');

        // Vérifie les champs obligatoires.
        if ($nomMedecin === '' || $prenomMedecin === '' || $specialiteMedecin === '') {
            $this->messageUtilisateur = 'Veuillez remplir tous les champs obligatoires.';
            return false;
        }

        // Requête SQL d'insertion.
        $requeteSql = "
            INSERT INTO medecin (nom, prenom, specialite, jours_consultation, heure_debut, heure_fin)
            VALUES (:nom, :prenom, :specialite, :jours_consultation, :heure_debut, :heure_fin)
        ";

        try {
            // Prépare la requête.
            $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

            // Exécute l'insertion.
            $requetePreparee->execute([
                ':nom' => $nomMedecin,
                ':prenom' => $prenomMedecin,
                ':specialite' => $specialiteMedecin,
                ':jours_consultation' => $joursConsultation,
                ':heure_debut' => $heureDebut,
                ':heure_fin' => $heureFin,
            ]);

            // Message de succès.
            $this->messageUtilisateur = 'Médecin ajouté avec succès.';
            return true;
        } catch (PDOException $exception) {
            // Message d'erreur SQL.
            $this->messageUtilisateur = 'Erreur lors de l’ajout du médecin : ' . $exception->getMessage();
            return false;
        }
    }

    /**
     * Liste les médecins actifs.
     */
    public function listerMedecins(): array
    {
        // Requête de sélection des médecins non archivés.
        $requeteSql = "SELECT * FROM medecin WHERE actif = TRUE ORDER BY nom, prenom";

        // Exécute et retourne les résultats.
        return $this->connexionBaseDonnees->query($requeteSql)->fetchAll();
    }

    /**
     * Récupère un médecin actif par ID.
     */
    public function recupererUnMedecin(int $identifiantMedecin): ?array
    {
        // Requête SQL avec paramètre nommé.
        $requeteSql = "SELECT * FROM medecin WHERE id = :id AND actif = TRUE";

        // Prépare la requête.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute avec l'identifiant du médecin.
        $requetePreparee->execute([':id' => $identifiantMedecin]);

        // Récupère le médecin ou false.
        $medecin = $requetePreparee->fetch();

        // Retourne null si aucun médecin n'est trouvé.
        return $medecin ?: null;
    }

    /**
     * Modifie un médecin.
     */
    public function modifierMedecin(int $identifiantMedecin, array $donneesFormulaire): bool
    {
        // Nettoie les champs reçus.
        $nomMedecin = trim($donneesFormulaire['nom'] ?? '');
        $prenomMedecin = trim($donneesFormulaire['prenom'] ?? '');
        $specialiteMedecin = trim($donneesFormulaire['specialite'] ?? '');
        $heureDebut = trim($donneesFormulaire['heure_debut'] ?? '08:00');
        $heureFin = trim($donneesFormulaire['heure_fin'] ?? '17:00');
        $joursConsultation = trim($donneesFormulaire['jours_consultation'] ?? 'Lundi au vendredi');

        // Vérifie les champs obligatoires.
        if ($nomMedecin === '' || $prenomMedecin === '' || $specialiteMedecin === '') {
            $this->messageUtilisateur = 'Veuillez remplir tous les champs obligatoires.';
            return false;
        }

        // Requête SQL de modification.
        $requeteSql = "
            UPDATE medecin
            SET nom = :nom,
                prenom = :prenom,
                specialite = :specialite,
                jours_consultation = :jours_consultation,
                heure_debut = :heure_debut,
                heure_fin = :heure_fin
            WHERE id = :id
        ";

        try {
            // Prépare la requête.
            $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

            // Exécute la mise à jour.
            $requetePreparee->execute([
                ':id' => $identifiantMedecin,
                ':nom' => $nomMedecin,
                ':prenom' => $prenomMedecin,
                ':specialite' => $specialiteMedecin,
                ':jours_consultation' => $joursConsultation,
                ':heure_debut' => $heureDebut,
                ':heure_fin' => $heureFin,
            ]);

            // Message de succès.
            $this->messageUtilisateur = 'Médecin modifié avec succès.';
            return true;
        } catch (PDOException $exception) {
            // Message d'erreur SQL.
            $this->messageUtilisateur = 'Erreur lors de la modification : ' . $exception->getMessage();
            return false;
        }
    }

    /**
     * Archive un médecin.
     */
    public function archiverMedecin(int $identifiantMedecin): bool
    {
        // Requête SQL d'archivage logique.
        $requeteSql = "UPDATE medecin SET actif = FALSE WHERE id = :id";

        // Prépare la requête.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute l'archivage.
        $resultat = $requetePreparee->execute([':id' => $identifiantMedecin]);

        // Stocke le message utilisateur.
        $this->messageUtilisateur = $resultat ? 'Médecin archivé avec succès.' : 'Erreur lors de l’archivage.';

        // Retourne le résultat.
        return $resultat;
    }

    // Retourne le message de succès ou d'erreur.
    public function getMessage(): string { return $this->messageUtilisateur; }

    // Retourne la disponibilité par défaut.
    public function getDisponibilite(): string { return 'Lundi au vendredi'; }

    // Retourne l'heure de début par défaut.
    public function getHeureDebut(): string { return '08:00'; }

    // Retourne l'heure de fin par défaut.
    public function getHeureFin(): string { return '17:00'; }
}
