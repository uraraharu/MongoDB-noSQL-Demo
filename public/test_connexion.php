<?php
require_once __DIR__ . '/../vendor/autoload.php';
 
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
 
require_once __DIR__ . '/../vendor/autoload.php';
 
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
 
use App\Database\MongoDBConnection;
 
try {
    $db = MongoDBConnection::getInstance();
    echo "✅ Connexion réussie à MongoDB !<br/>";
 
    // Test d'insertion
    $collection = $db->getDatabase()->selectCollection('test');
    $result = $collection->insertOne(['message' => 'Test de connexion']);
    echo "✅ Document inséré avec l'ID : " . $result->getInsertedId() . "<br/>";
 
} catch (Exception $e) {
    echo "❌ Erreur : " . $e->getMessage() . "<br/>";
}