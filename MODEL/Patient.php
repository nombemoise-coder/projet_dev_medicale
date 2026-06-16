<?php
/**
 * Fichier : MODEL/Patient.php
 * Rôle : gérer les requêtes SQL liées aux patients.
 */
require_once __DIR__ . '/Data_base.php';

class Patient
{
    // Connexion PDO utilisée dans toutes les méthodes du modèle.
    private PDO $connexionBaseDonnees;

    public function __construct()
    {
        // Récupère l'unique connexion à la base de données.
        $this->connexionBaseDonnees = Database::getInstance();
    }

    /**
     * Crée un nouveau patient.
     */
    public function create(
        string $nomPatient,
        string $prenomPatient,
        ?string $dateNaissance,
        ?string $telephonePatient,
        ?string $emailPatient,
        ?string $adressePatient,
        ?string $numeroRue,
        ?string $codePostal,
        ?string $villePatient,
        ?string $registreNational
    ): bool {
        // Génère un numéro interne unique pour le patient.
        $numeroPatientInterne = 'PAT' . strtoupper(uniqid());

        // Requête SQL d'insertion avec paramètres nommés.
        $requeteSql = "
            INSERT INTO patient
            (nom, prenom, date_naissance, telephone, email, adresse, numero_rue, code_postal, ville, registre_national, numero_patient_interne)
            VALUES
            (:nom, :prenom, :date_naissance, :telephone, :email, :adresse, :numero_rue, :code_postal, :ville, :registre_national, :numero_patient_interne)
        ";

        // Prépare la requête pour éviter les injections SQL.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute la requête avec les valeurs reçues du contrôleur.
        return $requetePreparee->execute([
            ':nom' => trim($nomPatient),
            ':prenom' => trim($prenomPatient),
            ':date_naissance' => $dateNaissance ?: null,
            ':telephone' => $telephonePatient ?: null,
            ':email' => $emailPatient ?: null,
            ':adresse' => $adressePatient ?: null,
            ':numero_rue' => $numeroRue ?: null,
            ':code_postal' => $codePostal ?: null,
            ':ville' => $villePatient ?: null,
            ':registre_national' => $registreNational ?: null,
            ':numero_patient_interne' => $numeroPatientInterne,
        ]);
    }

    /**
     * Modifie un patient existant.
     */
    public function update(
        int $identifiantPatient,
        string $nomPatient,
        string $prenomPatient,
        ?string $dateNaissance,
        ?string $telephonePatient,
        ?string $emailPatient,
        ?string $adressePatient,
        ?string $numeroRue,
        ?string $codePostal,
        ?string $villePatient,
        ?string $registreNational
    ): bool {
        // Requête SQL de mise à jour.
        $requeteSql = "
            UPDATE patient
            SET nom = :nom,
                prenom = :prenom,
                date_naissance = :date_naissance,
                telephone = :telephone,
                email = :email,
                adresse = :adresse,
                numero_rue = :numero_rue,
                code_postal = :code_postal,
                ville = :ville,
                registre_national = :registre_national
            WHERE id = :id
        ";

        // Prépare la requête SQL.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute la modification.
        return $requetePreparee->execute([
            ':id' => $identifiantPatient,
            ':nom' => trim($nomPatient),
            ':prenom' => trim($prenomPatient),
            ':date_naissance' => $dateNaissance ?: null,
            ':telephone' => $telephonePatient ?: null,
            ':email' => $emailPatient ?: null,
            ':adresse' => $adressePatient ?: null,
            ':numero_rue' => $numeroRue ?: null,
            ':code_postal' => $codePostal ?: null,
            ':ville' => $villePatient ?: null,
            ':registre_national' => $registreNational ?: null,
        ]);
    }

    /**
     * Archive un patient au lieu de le supprimer définitivement.
     */
    public function delete(int $identifiantPatient): bool
    {
        // Requête SQL d'archivage logique.
        $requeteSql = "UPDATE patient SET est_archive = TRUE WHERE id = :id";

        // Prépare la requête.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute l'archivage.
        return $requetePreparee->execute([':id' => $identifiantPatient]);
    }

    /**
     * Récupère tous les patients non archivés.
     */
    public function getAll(): array
    {
        // Sélectionne uniquement les patients actifs.
        $requeteSql = "SELECT * FROM patient WHERE est_archive = FALSE ORDER BY id DESC";

        // Exécute la requête et retourne tous les résultats.
        return $this->connexionBaseDonnees->query($requeteSql)->fetchAll();
    }

    /**
     * Récupère un patient précis par son identifiant.
     */
    public function findById(int $identifiantPatient): ?array
    {
        // Requête SQL de recherche par ID.
        $requeteSql = "SELECT * FROM patient WHERE id = :id AND est_archive = FALSE";

        // Prépare la requête.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute la requête avec l'identifiant demandé.
        $requetePreparee->execute([':id' => $identifiantPatient]);

        // Récupère le patient trouvé ou false.
        $patient = $requetePreparee->fetch();

        // Retourne null si aucun patient n'est trouvé.
        return $patient ?: null;
    }

    /**
     * Recherche un patient selon plusieurs champs.
     */
    public function search(string $termeRecherche): array
    {
        // Requête SQL de recherche insensible à la casse avec ILIKE.
        $requeteSql = "
            SELECT *
            FROM patient
            WHERE est_archive = FALSE
              AND (
                nom ILIKE :terme
                OR prenom ILIKE :terme
                OR registre_national ILIKE :terme
                OR numero_patient_interne ILIKE :terme
                OR telephone ILIKE :terme
                OR ville ILIKE :terme
              )
            ORDER BY id DESC
        ";

        // Prépare la recherche.
        $requetePreparee = $this->connexionBaseDonnees->prepare($requeteSql);

        // Exécute la recherche avec des jokers autour du terme.
        $requetePreparee->execute([':terme' => '%' . trim($termeRecherche) . '%']);

        // Retourne la liste des patients trouvés.
        return $requetePreparee->fetchAll();
    }
}
