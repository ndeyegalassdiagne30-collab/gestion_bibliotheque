<?php

declare(strict_types=1);

namespace Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        // Réutilise la connexion existante si elle a déjà été créée.
        if (self::$pdo === null) {

            // Charge la configuration de la base de données.
            $config = require dirname(__DIR__) . '/config/database.php';

            // Crée la connexion PDO vers PostgreSQL.
            self::$pdo = new PDO(
                sprintf(
                    'pgsql:host=%s;port=%s;dbname=%s',
                    $config['host'],
                    $config['port'],
                    $config['dbname']
                ),
                $config['user'],
                $config['password'],
                [
                    // Transforme les erreurs PDO en exceptions.
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Retourne les résultats sous forme de tableaux associatifs.
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                    // Désactive l'émulation des requêtes préparées.
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        }

        return self::$pdo;
    }
}