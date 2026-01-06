<?php

/**
 * Classe Database - Gestion de la connexion à la base de données
 * Pattern Singleton : une seule instance de connexion PDO pour toute l'application
 */
class Database
{
    // Instance unique de la classe (Singleton)
    private static $instance = null;

    // Objet PDO pour la connexion à la base de données
    private $pdo;

    /**
     * Constructeur privé (empêche l'instanciation directe)
     * Initialise la connexion PDO avec les paramètres de la base de données
     */
    private function __construct()
    {
        // Récupération des paramètres depuis les variables d'environnement ou valeurs par défaut
        $host = getenv('DB_HOST') ?: "localhost";
        $dbname = getenv('DB_NAME') ?: "mon_blog";
        $user = getenv('DB_USER') ?: "root";
        $pass = getenv('DB_PASS') ?: "";

        try {
            // Création de la connexion PDO
            $this->pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (Exception $e) {
            // Gestion des erreurs de connexion
            $messageErreur = "Erreur de connexion à la base de données : " . $e->getMessage();
            require "views/vueError.php";
            die();
        }
    }

    /**
     * Récupère l'instance unique de Database (Singleton)
     * @return Database L'instance unique de la classe
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retourne l'objet PDO pour effectuer des requêtes
     * @return PDO L'objet de connexion PDO
     */
    public function getPdo()
    {
        return $this->pdo;
    }

    /**
     * Empêche le clonage de l'instance (protection du Singleton)
     */
    private function __clone()
    {
    }

    /**
     * Empêche la désérialisation de l'instance (protection du Singleton)
     */
    public function __wakeup()
    {
        throw new Exception("Un singleton ne peut pas être désérialisé.");
    }
}
