<?php

/**
 * Point d'entrée de l'application
 * Gère le routing et initialise l'application
 */

// Démarrer la session
session_start();

// Autoloader Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Charger les variables d'environnement
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Importer les contrôleurs
use App\Controllers\EtudiantController;

// Récupérer l'URI et la méthode HTTP
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Supprimer les paramètres de requête de l'URI
$uri = strtok($requestUri, '?');
// Routing simple
try {
    $controller = new EtudiantController();

    switch ($uri) {
        // Page d'accueil - Liste des étudiants
        case '/':
        case '/index.php':
            $controller->index();
            break;

        // Afficher le formulaire de création
        case '/etudiants/creer':
            $controller->creer();
            break;

        // Créer un étudiant (POST)
        case '/etudiants/enregistrer':
            $controller->enregistrer();
            break;

        // Afficher le formulaire d'édition
        case '/etudiants/editer':
            $controller->editer();
            break;

        // Mettre à jour un étudiant (POST)
        case '/etudiants/modifier':
            $controller->modifier();
            break;

        // Supprimer un étudiant
        case '/etudiants/supprimer':
            $controller->supprimer();
            break;

        // Rechercher des étudiants
        case '/etudiants/rechercher':
            $controller->rechercher();
            break;

        // Route 404
        default:
            http_response_code(404);
            echo "<h1>404 - Page non trouvée</h1>";
            echo "<p><a href='/'>Retour à l'accueil</a></p>";
            break;
    }
} catch (Exception $e) {
    // Gestion des erreurs
    http_response_code(500);
    
    if ($_ENV['APP_DEBUG'] === 'true') {
        echo "<h1>Erreur serveur</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        echo "<h1>Une erreur s'est produite</h1>";
        echo "<p>Veuillez réessayer plus tard.</p>";
    }
}

