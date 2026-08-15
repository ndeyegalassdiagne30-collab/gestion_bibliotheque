<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\View;

/**
 * Fournit les middlewares de contrôle d'accès de l'application.
 *
 * Cette classe permet de vérifier :
 * - si un utilisateur est authentifié ;
 * - si un utilisateur est un visiteur non connecté ;
 * - si un utilisateur possède un rôle autorisé.
 */
class Middleware
{
    /**
     * Vérifie que l'utilisateur est authentifié.
     *
     * Si aucune session utilisateur n'est active, l'utilisateur
     * est redirigé vers la page de connexion.
     *
     * @return void
     */
    public static function auth(): void
    {
        if (empty($_SESSION['user'])) {
            View::redirect('/login');
        }
    }

    /**
     * Vérifie que l'utilisateur n'est pas déjà authentifié.
     *
     * Si une session utilisateur existe, l'utilisateur est redirigé
     * vers la page d'accueil.
     *
     * Cette méthode est notamment utilisée pour protéger les pages
     * destinées uniquement aux visiteurs non connectés.
     *
     * @return void
     */
    public static function guest(): void
    {
        if (!empty($_SESSION['user'])) {
            View::redirect('/');
        }
    }

    /**
     * Vérifie que l'utilisateur possède l'un des rôles autorisés.
     *
     * L'authentification est d'abord vérifiée. Si l'utilisateur est
     * connecté mais que son rôle ne fait pas partie des rôles autorisés,
     * une réponse HTTP 403 est retournée.
     *
     * @param string ...$roles Liste des rôles autorisés.
     *
     * @return void
     */
    public static function role(string ...$roles): void
    {
        // Vérifie que l'utilisateur est bien connecté.
        self::auth();

        $role = $_SESSION['user']['role'] ?? null;

        // Refuse l'accès si le rôle de l'utilisateur n'est pas autorisé.
        if (!in_array($role, $roles, true)) {
            http_response_code(403);

            echo View::render(
                'errors/403',
                ['title' => 'Accès refusé'],
                null
            );

            exit;
        }
    }
}