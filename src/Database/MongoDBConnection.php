<?php

namespace App\Database;

use MongoDB\Client;
use MongoDB\Database;
use Exception;

/**
 * Classe de connexion à MongoDB
 * Utilise le pattern Singleton pour une connexion unique
 */
class MongoDBConnection
{
    private static ?MongoDBConnection $instance = null;
    private Client $client;
    private Database $database;
    private array $config;

    /**
     * Constructeur privé (Pattern Singleton)
     */
    private function __construct()
    {
        $this->config = require __DIR__ . '/../../config/database.php';
        $this->connect();
    }

    /**
     * Récupère l'instance unique de la connexion
     */
    public static function getInstance(): MongoDBConnection
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Établit la connexion à MongoDB
     */
    private function connect(): void
    {
        try {
            // Construction de l'URI de connexion
            $uri = $this->buildConnectionUri();
            
            // Options pour MongoDB Atlas
            $options = [
                'retryWrites' => true,
                'w' => 'majority',
                'tlsAllowInvalidCertificates' => true // Fix for local WAMP + Atlas connection issues
            ];
            
            // Création du client MongoDB
            $this->client = new Client($uri, $options);
            
            // Sélection de la base de données
            $this->database = $this->client->selectDatabase($this->config['database']);
            
            // Test de la connexion
            $this->database->command(['ping' => 1]);
            
            error_log("✅ Connexion MongoDB établie avec succès !");
            
        } catch (Exception $e) {
            die("❌ Erreur de connexion à MongoDB : " . $e->getMessage());
        }
    }

    /**
     * Construit l'URI de connexion MongoDB
     */
    private function buildConnectionUri(): string
    {
        // Si une URI complète est fournie (MongoDB Atlas)
        if (!empty($this->config['uri'])) {
            return $this->config['uri'];
        }
        
        // Sinon, construire l'URI pour MongoDB local
        $host = $this->config['host'];
        $port = $this->config['port'];
        $username = $this->config['username'];
        $password = $this->config['password'];

        if (!empty($username) && !empty($password)) {
            return "mongodb://{$username}:{$password}@{$host}:{$port}";
        }
        
        return "mongodb://{$host}:{$port}";
    }

    /**
     * Retourne la base de données MongoDB
     */
    public function getDatabase(): Database
    {
        return $this->database;
    }

    /**
     * Retourne le client MongoDB
     */
    public function getClient(): Client
    {
        return $this->client;
    }

    /**
     * Empêche le clonage de l'instance
     */
    private function __clone() {}

    /**
     * Empêche la désérialisation de l'instance
     */
    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
