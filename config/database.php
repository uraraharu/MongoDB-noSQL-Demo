<?php

return [
    // Pour MongoDB Atlas (URI complète)
    'uri' => $_ENV['MONGODB_URI'] ?? null,
    
    // Pour MongoDB local (si MONGODB_URI n'est pas défini)
    'host' => $_ENV['MONGODB_HOST'] ?? 'localhost',
    'port' => $_ENV['MONGODB_PORT'] ?? 27017,
    'username' => $_ENV['MONGODB_USERNAME'] ?? '',
    'password' => $_ENV['MONGODB_PASSWORD'] ?? '',
    
    // Base de données
    'database' => $_ENV['MONGODB_DATABASE'] ?? 'nosql_etudiant',
];
