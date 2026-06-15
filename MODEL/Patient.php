<?php

require_once __DIR__ . "/Data_base.php";

class Patient
{
    // =====================
    // CREATE
    // =====================
    public function create(
        string $nom,
        string $prenom,
        ?string $dateNaissance,
        ?string $telephone,
        ?string $email,
        ?string $adresse,
        ?string $numeroRue,
        ?int $zipCode,
        ?string $ville,
        ?string $registreNational
    ): bool {

        $numeroPatientInterne = 'PAT' . uniqid();

        $sql = "
            INSERT INTO patient (
                nom,
                prenom,
                date_de_naissance,
                numero_de_telephone,
                adresse_email,
                adresse,
                numero_rue,
                zip_code,
                ville,
                registre_nationale,
                numero_patient_interne
            )
            VALUES (
                :nom,
                :prenom,
                :date_de_naissance,
                :numero_de_telephone,
                :adresse_email,
                :adresse,
                :numero_rue,
                :zip_code,
                :ville,
                :registre_nationale,
                :numero_patient_interne
            )
        ";

        $stmt = Database::getInstance()->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'date_de_naissance' => $dateNaissance,
            'numero_de_telephone' => $telephone,
            'adresse_email' => $email,
            'adresse' => $adresse,
            'numero_rue' => $numeroRue,
            'zip_code' => $zipCode,
            'ville' => $ville,
            'registre_nationale' => $registreNational,
            'numero_patient_interne' => $numeroPatientInterne
        ]);
    }

    // =====================
    // UPDATE
    // =====================
    public function update(
        int $id,
        string $nom,
        string $prenom,
        ?string $dateNaissance,
        ?string $telephone,
        ?string $email,
        ?string $adresse,
        ?string $numeroRue,
        ?int $zipCode,
        ?string $ville,
        ?string $registreNational
    ): bool {

        $sql = "
            UPDATE patient
            SET
                nom = :nom,
                prenom = :prenom,
                date_de_naissance = :date_de_naissance,
                numero_de_telephone = :numero_de_telephone,
                adresse_email = :adresse_email,
                adresse = :adresse,
                numero_rue = :numero_rue,
                zip_code = :zip_code,
                ville = :ville,
                registre_nationale = :registre_nationale
            WHERE id = :id
        ";

        $stmt = Database::getInstance()->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'date_de_naissance' => $dateNaissance,
            'numero_de_telephone' => $telephone,
            'adresse_email' => $email,
            'adresse' => $adresse,
            'numero_rue' => $numeroRue,
            'zip_code' => $zipCode,
            'ville' => $ville,
            'registre_nationale' => $registreNational
        ]);
    }
    // =====================
    // SUPPRIMER PATIENT
    // =====================
    public function delete(int $id): bool
    {
        $sql = "
        UPDATE patient
        SET is_deleted = TRUE
        WHERE id = :id
    ";

        $stmt = Database::getInstance()->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }

    // =====================
    // LIST (important pour ta secrétaire)
    // =====================
    public function getAll(): array
    {
        $sql = "
        SELECT *
        FROM patient
        WHERE is_deleted = FALSE OR is_deleted IS NULL
        ORDER BY id DESC
    ";

        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // =====================
    // FIND BY ID
    // =====================
    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM patient WHERE id = :id";

        $stmt = Database::getInstance()->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // =====================
    // RECHERCHE DES PATIENTS
    // =====================
    public function search(string $term): array
    {
        $sql = "
            SELECT *
            FROM patient
            WHERE
                nom ILIKE :term
                OR prenom ILIKE :term
                OR registre_nationale ILIKE :term
                OR numero_patient_interne ILIKE :term
                OR numero_de_telephone ILIKE :term
                OR ville ILIKE :term
            ORDER BY id DESC
        ";

        $stmt = Database::getInstance()->prepare($sql);

        $stmt->execute([
            'term' => '%' . $term . '%'
        ]);

        return $stmt->fetchAll();
    }

}

