<?php
/**
 * Fichier : MODEL/Data_base.php
 * Rôle : créer et réutiliser une seule connexion PDO à PostgreSQL.
 */
class Database
{
    // Contient l'unique connexion PDO de l'application.
    private static ?PDO $instanceConnexion = null;

    /**
     * Retourne la connexion PDO unique.
     */
    public static function getInstance(): PDO
    {
        // Si aucune connexion n'existe encore, on la crée.
        if (self::$instanceConnexion === null) {
            // Paramètres de connexion à PostgreSQL.
            $nomServeur = 'localhost';
            $portPostgreSQL = '5432';
            $nomBaseDonnees = 'rendez_vous_medical';
            $nomUtilisateur = 'postgres';
            $motDePasse = 'root';

            // DSN utilisé par PDO pour savoir à quelle base se connecter.
            $dsn = "pgsql:host={$nomServeur};port={$portPostgreSQL};dbname={$nomBaseDonnees}";

            // Création de la connexion PDO avec gestion des erreurs en exceptions.
            self::$instanceConnexion = new PDO($dsn, $nomUtilisateur, $motDePasse, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        // Retourne la connexion existante.
        return self::$instanceConnexion;
    }
}
