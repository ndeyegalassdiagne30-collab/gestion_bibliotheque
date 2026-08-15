<?php

declare(strict_types=1);

return [

    // Adresse du serveur PostgreSQL.
    'host' => env('DB_HOST', 'localhost'),

    // Port par défaut de PostgreSQL.
    'port' => env('DB_PORT', 5432),

    // Nom de la base de données.
    'dbname' => env('DB_DATABASE', 'bibliotheque'),

    // Utilisateur PostgreSQL.
    'user' => env('DB_USERNAME', 'postgres'),

    // Mot de passe PostgreSQL.
    'password' => env('DB_PASSWORD', ''),

];