<?php

class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {

        if (self::$instance === null) {

            self::$instance = new PDO(
                "pgsql:host=localhost;port=5432;dbname=rendez_vous_medical",
                "postgres",
                "root",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return self::$instance;
    }
}